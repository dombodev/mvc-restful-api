<?php

declare(strict_types=1);

namespace Tests\Integration;

use ApiSimulatedURI\Classes\ApiController;
use ApiSimulatedURI\Classes\Authentication;
use ApiSimulatedURI\Classes\Database;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Runs against the database from the environment. Every test is wrapped in a
 * transaction that is rolled back, so no rows are left behind or lost.
 */
class ApiControllerWriteRoutesTest extends TestCase
{
    private const MISSING_ID = 999999;

    private ApiController $apiController;
    private \PDO $connection;

    protected function setUp(): void
    {
        $authentication = $this->createStub(Authentication::class);
        $authentication->method('authJWToken')->willReturn(['sub' => 1, 'type' => 'access']);

        $this->apiController = new ApiController($authentication);

        // The controller builds its own connection and shares it with the models
        $database = (new \ReflectionProperty(ApiController::class, 'database'))->getValue($this->apiController);
        $this->assertInstanceOf(Database::class, $database);
        $this->connection = $database->getConnection();
        $this->connection->beginTransaction();
    }

    protected function tearDown(): void
    {
        if (isset($this->connection) && $this->connection->inTransaction()) {
            $this->connection->rollBack();
        }
    }

    /**
     * @return array<string, array{string}>
     */
    public static function resources(): array
    {
        return ['users' => ['users'], 'movies' => ['movies']];
    }

    #[DataProvider('resources')]
    public function testPostWithoutIdCreatesRecord(string $resource): void
    {
        $before = $this->countRows($resource);

        $response = $this->request('POST', $resource, null);

        $this->assertSame(201, $response['status_code']);
        $this->assertSame($before + 1, $this->countRows($resource));
    }

    #[DataProvider('resources')]
    public function testPostWithIdIsRejected(string $resource): void
    {
        $before = $this->countRows($resource);

        $response = $this->request('POST', $resource, $this->anyId($resource));

        $this->assertSame(400, $response['status_code']);
        $this->assertSame($before, $this->countRows($resource));
    }

    #[DataProvider('resources')]
    public function testPutWithIdUpdatesRecord(string $resource): void
    {
        $id = $this->anyId($resource);
        $before = $this->findRow($resource, $id);

        $response = $this->request('PUT', $resource, $id);

        $this->assertSame(201, $response['status_code']);
        $this->assertEquals($id, $response['updated']); // the API returns it as a string
        $this->assertNotSame($before, $this->findRow($resource, $id));
    }

    #[DataProvider('resources')]
    public function testDeleteWithIdRemovesRecord(string $resource): void
    {
        $id = $this->anyId($resource);

        $response = $this->request('DELETE', $resource, $id);

        $this->assertSame(200, $response['status_code']);
        $this->assertFalse($this->findRow($resource, $id));
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function writesThatNeedAnId(): array
    {
        return [
            'PUT users' => ['PUT', 'users'],
            'PUT movies' => ['PUT', 'movies'],
            'DELETE users' => ['DELETE', 'users'],
            'DELETE movies' => ['DELETE', 'movies'],
        ];
    }

    #[DataProvider('writesThatNeedAnId')]
    public function testMissingIdIsRejected(string $method, string $resource): void
    {
        $response = $this->request($method, $resource, null);

        $this->assertSame(400, $response['status_code']);
    }

    #[DataProvider('writesThatNeedAnId')]
    public function testUnknownIdIsNotFound(string $method, string $resource): void
    {
        $response = $this->request($method, $resource, self::MISSING_ID);

        $this->assertSame(404, $response['status_code']);
    }

    /**
     * @return array<string, mixed>
     */
    private function request(string $method, string $resource, ?int $id): array
    {
        $json = $this->apiController->processRequest([
            'method' => $method,
            'resource' => $resource,
            'id' => $id,
        ]);

        return json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    }

    // $resource only ever comes from the data providers above, never from input
    private function countRows(string $resource): int
    {
        return (int) $this->connection->query("SELECT COUNT(*) FROM $resource")->fetchColumn();
    }

    private function anyId(string $resource): int
    {
        return (int) $this->connection->query("SELECT MIN(id) FROM $resource")->fetchColumn();
    }

    /**
     * @return array<string, mixed>|false
     */
    private function findRow(string $resource, int $id): array|false
    {
        $statement = $this->connection->prepare("SELECT * FROM $resource WHERE id = :id");
        $statement->execute(['id' => $id]);

        return $statement->fetch(\PDO::FETCH_ASSOC);
    }
}
