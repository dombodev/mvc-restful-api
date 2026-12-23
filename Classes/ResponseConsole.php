<?php

declare(strict_types=1);

namespace Classes;

/**
 * Turns a sent request and the API's answer into what the response page shows.
 * Request returns only the body, so the method and URL come from the form.
 */
class ResponseConsole
{
    private const STATUS_TEXT = [
        200 => 'OK',
        201 => 'Created',
        400 => 'Bad Request',
        401 => 'Unauthorized',
        404 => 'Not Found',
        405 => 'Method Not Allowed',
    ];

    // Positions of the stops in route()
    private const CURL = 2;
    private const FRONT_CONTROLLER = 3;
    private const JWT_CHECK = 4;
    private const MODEL = 5;

    /** @var array<string, mixed>|null */
    private ?array $response = null;

    /**
     * @param string|false $body false when cURL got no answer at all
     */
    public function __construct(
        private readonly string $method,
        private readonly string $resource,
        private readonly ?string $id,
        private readonly string|false $body
    ) {
        $decoded = is_string($body) ? json_decode($body, true) : null;

        if (is_array($decoded) && isset($decoded['status_code'])) {
            $this->response = $decoded;
        }
    }

    public function method(): string
    {
        return $this->method;
    }

    public function path(): string
    {
        return '/ApiSimulatedURI/' . $this->resource . '/' . $this->id;
    }

    public function status(): string
    {
        if ($this->response === null) {
            return $this->body === false ? 'No answer' : 'Unreadable answer';
        }

        return trim($this->statusCode() . ' ' . (self::STATUS_TEXT[$this->statusCode()] ?? ''));
    }

    public function isSuccess(): bool
    {
        return $this->statusCode() >= 200 && $this->statusCode() < 300;
    }

    /**
     * What happened, in one or two sentences
     */
    public function message(): string
    {
        if ($this->isSuccess()) {
            return $this->successMessage();
        }

        return match ($this->statusCode()) {
            0 => $this->body === false
                ? 'The app could not reach the API. Check that API_URI in .env points at this server.'
                : 'The API answered with something other than JSON, usually a PHP error. It is shown below.',
            400 => $this->method === 'POST'
                ? 'POST creates a new record, so leave the ID empty.'
                : $this->method . ' needs the ID of an existing record.',
            401 => $this->refusalReason() . ($this->method === 'GET' ? '.' : ', so nothing was changed.'),
            404 => 'There is no record with ID ' . $this->id . ' in ' . $this->resource . '.',
            default => 'The API refused the request.',
        };
    }

    /**
     * Where to go to fix a refused token
     * @return array{href: string, label: string}|null
     */
    public function nextStep(): ?array
    {
        if ($this->statusCode() !== 401) {
            return null;
        }

        return match ($this->refusalReason()) {
            'The token has expired' => ['href' => 'login.php', 'label' => 'Get a new token'],
            'The request carried no token' => ['href' => 'register.php', 'label' => 'Log in'],
            default => ['href' => 'logout.php', 'label' => 'Log out, then log in again'],
        };
    }

    /**
     * The stops of the request through the code, and how far it got
     * @return list<array{name: string, detail: string, state: string}>
     */
    public function route(): array
    {
        $model = $this->resource === 'users' ? 'User.php' : 'Movie.php';
        $stops = [
            ['Form', 'index.php'],
            ['AppController', 'checks the form and CSRF token'],
            ['cURL', 'Request.php sends real HTTP'],
            ['API front controller', 'ApiSimulatedURI/index.php'],
            ['JWT check', 'Authentication, JWTCodec'],
            ['Model', $model . ' runs the SQL'],
        ];
        $stoppedAt = $this->stoppedAt();
        $route = [];

        foreach ($stops as $position => [$name, $detail]) {
            $state = 'done';

            if ($stoppedAt !== null && $position >= $stoppedAt) {
                $state = $position === $stoppedAt ? 'stopped' : 'skipped';
                $detail = $state === 'stopped' ? $this->stopReason() : 'Not reached';
            }

            $route[] = ['name' => $name, 'detail' => $detail, 'state' => $state];
        }

        return $route;
    }

    /**
     * The response body as safe HTML, or null when there was no answer
     */
    public function bodyHtml(): ?string
    {
        if ($this->response !== null) {
            return self::jsonToHtml($this->response);
        }

        return $this->body === false ? null : htmlspecialchars($this->body, ENT_QUOTES);
    }

    /**
     * Indent JSON and wrap keys, strings, and literals in spans for colouring
     * @param array<mixed> $data
     */
    public static function jsonToHtml(array $data): string
    {
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $token = '/("(?:\\\\.|[^"\\\\])*+")(\s*:)?|-?\d+(?:\.\d+)?(?:[eE][+-]?\d+)?|true|false|null/';

        return (string) preg_replace_callback($token, static function (array $match): string {
            $class = 'json-literal';
            if (isset($match[1])) {
                $class = isset($match[2]) ? 'json-key' : 'json-string';
            }

            return '<span class="' . $class . '">' . htmlspecialchars($match[1] ?? $match[0], ENT_QUOTES) . '</span>'
                . ($match[2] ?? '');
        }, (string) $json);
    }

    private function statusCode(): int
    {
        return (int) ($this->response['status_code'] ?? 0);
    }

    private function successMessage(): string
    {
        $records = $this->response['records'] ?? [];

        return match ($this->method) {
            'POST' => 'Record ' . ($records[0]['id'] ?? '') . ' created.',
            'PUT' => 'Record ' . $this->id . ' updated. The body shows it as it was before.',
            'DELETE' => 'Record ' . $this->id . ' deleted. The body shows what it held.',
            default => count($records) . (count($records) === 1 ? ' record' : ' records') . ' returned.',
        };
    }

    private function stoppedAt(): ?int
    {
        if ($this->isSuccess()) {
            return null;
        }

        return match ($this->statusCode()) {
            0 => $this->body === false ? self::CURL : self::FRONT_CONTROLLER,
            401 => self::JWT_CHECK,
            400, 404 => self::MODEL,
            default => self::FRONT_CONTROLLER,
        };
    }

    private function stopReason(): string
    {
        return match ($this->statusCode()) {
            0 => $this->body === false ? 'No answer' : 'Did not return JSON',
            400 => 'Not called: the ID is wrong for ' . $this->method,
            401 => $this->refusalReason(),
            404 => 'No row with ID ' . $this->id,
            default => 'Refused',
        };
    }

    // The three messages come from ApiController::processRequest()
    private function refusalReason(): string
    {
        $error = (string) ($this->response['error'] ?? '');

        return match (true) {
            str_contains($error, 'expired') => 'The token has expired',
            str_contains($error, 'not authenticated') => 'The request carried no token',
            default => 'The token signature is not valid',
        };
    }
}
