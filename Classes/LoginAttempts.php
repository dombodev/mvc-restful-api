<?php

declare(strict_types=1);

namespace Classes;

/**
 * Limits password guessing: five tries per email, then a 15 minute wait
 */
final class LoginAttempts
{
    private const MAX = 5;
    private const WAIT_MINUTES = 15;

    public function __construct(private readonly \PDO $connection)
    {
    }

    /**
     * Count a try before its password is checked, so tries sent at the same moment can't slip past
     * the limit. Emails without an account count too, or the block would show which ones have one.
     * @return bool false when the password must not be checked
     */
    public function count(string $email): bool
    {
        // MySQL assigns in order, so the second line sees the new count: a refused try
        // (over the limit) doesn't move the time, and can't keep an account blocked forever.
        $sql = 'INSERT INTO login_attempts (email_hash, attempts, last_attempt_at)
                VALUES (:email_hash, 1, UTC_TIMESTAMP())
                ON DUPLICATE KEY UPDATE
                    attempts = IF(
                        last_attempt_at <= UTC_TIMESTAMP() - INTERVAL ' . self::WAIT_MINUTES . ' MINUTE,
                        1,
                        LEAST(attempts + 1, ' . self::MAX . ' + 1)
                    ),
                    last_attempt_at = IF(attempts <= ' . self::MAX . ', UTC_TIMESTAMP(), last_attempt_at)';
        $this->connection->prepare($sql)->execute([':email_hash' => $this->hash($email)]);

        $stmt = $this->connection->prepare('SELECT attempts FROM login_attempts WHERE email_hash = :email_hash');
        $stmt->execute([':email_hash' => $this->hash($email)]);

        return (int) $stmt->fetchColumn() <= self::MAX;
    }

    /**
     * Forget the tries for this email, and every row whose wait is over
     */
    public function clear(string $email): void
    {
        $sql = 'DELETE FROM login_attempts
                WHERE email_hash = :email_hash
                OR last_attempt_at <= UTC_TIMESTAMP() - INTERVAL ' . self::WAIT_MINUTES . ' MINUTE';
        $this->connection->prepare($sql)->execute([':email_hash' => $this->hash($email)]);
    }

    /**
     * Lowercase, because the login table ignores capitals in emails
     */
    private function hash(string $email): string
    {
        return hash('sha256', mb_strtolower($email));
    }
}
