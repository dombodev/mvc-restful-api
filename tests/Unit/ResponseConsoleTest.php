<?php

declare(strict_types=1);

namespace Tests\Unit;

use Classes\ResponseConsole;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ResponseConsoleTest extends TestCase
{
    public function testShowsTheRequestThatWasSent(): void
    {
        $console = $this->console('GET', 'movies', '1', ['status_code' => 200, 'records' => [['id' => 1]]]);

        $this->assertSame('GET', $console->method());
        $this->assertSame('/ApiSimulatedURI/movies/1', $console->path());
        $this->assertSame('200 OK', $console->status());
        $this->assertTrue($console->isSuccess());
        $this->assertSame('1 record returned.', $console->message());
    }

    public function testPathWithoutAnIdEndsAtTheResource(): void
    {
        $this->assertSame('/ApiSimulatedURI/users/', $this->console('GET', 'users', null, null)->path());
    }

    public function testSuccessfulRequestReachesTheModel(): void
    {
        $console = $this->console('GET', 'users', null, ['status_code' => 200, 'records' => []]);

        $this->assertSame(['done', 'done', 'done', 'done', 'done', 'done'], $this->states($console));
        $this->assertSame('User.php runs the SQL', $console->route()[5]['detail']);
    }

    /**
     * @return array<string, array{array<string, mixed>|null, bool, list<string>}>
     */
    public static function failures(): array
    {
        $refused = ['status_code' => 401, 'error' => 'The token has expired, please logout/login again'];

        return [
            'refused token stops at the JWT check' =>
                [$refused, true, ['done', 'done', 'done', 'done', 'stopped', 'skipped']],
            'unknown ID stops at the model' =>
                [['status_code' => 404, 'error' => 'x'], true, ['done', 'done', 'done', 'done', 'done', 'stopped']],
            'no connection stops at cURL' =>
                [null, false, ['done', 'done', 'stopped', 'skipped', 'skipped', 'skipped']],
            'unreadable answer stops at the API' =>
                [null, true, ['done', 'done', 'done', 'stopped', 'skipped', 'skipped']],
        ];
    }

    /**
     * @param array<string, mixed>|null $response
     * @param list<string> $expected
     */
    #[DataProvider('failures')]
    public function testRouteStopsWhereTheRequestFailed(?array $response, bool $answered, array $expected): void
    {
        $body = $response === null ? ($answered ? '<br>Fatal error' : false) : json_encode($response);
        $console = new ResponseConsole('GET', 'movies', '1', $body);

        $this->assertSame($expected, $this->states($console));
        $this->assertFalse($console->isSuccess());
    }

    public function testExpiredTokenSaysHowToFixItAndThatNothingChanged(): void
    {
        $console = $this->console('DELETE', 'movies', '1', [
            'status_code' => 401,
            'error' => 'The token has expired, please logout/login again',
        ]);

        $this->assertSame('401 Unauthorized', $console->status());
        $this->assertSame('The token has expired, so nothing was changed.', $console->message());
        $this->assertSame(['href' => 'login.php', 'label' => 'Get a new token'], $console->nextStep());
    }

    public function testMissingTokenPointsToLogIn(): void
    {
        $console = $this->console('GET', 'movies', '1', [
            'status_code' => 401,
            'error' => 'The request is not authenticated',
        ]);

        $this->assertSame('register.php', $console->nextStep()['href'] ?? null);
    }

    public function testRejectedWriteExplainsTheId(): void
    {
        $rejected = ['status_code' => 400, 'error' => 'x'];

        $this->assertSame(
            'POST creates a new record, so leave the ID empty.',
            $this->console('POST', 'movies', '4', $rejected)->message()
        );
        $this->assertSame(
            'DELETE needs the ID of an existing record.',
            $this->console('DELETE', 'movies', null, $rejected)->message()
        );
    }

    public function testWritesNameTheRecord(): void
    {
        $record = [['id' => 25]];

        $this->assertSame('Record 25 created.', $this->console('POST', 'users', null, [
            'status_code' => 201, 'created' => 1, 'records' => $record,
        ])->message());
        $this->assertSame('Record 25 updated. The body shows it as it was before.', $this->console(
            'PUT',
            'users',
            '25',
            ['status_code' => 201, 'updated' => 25, 'records' => $record]
        )->message());
        $this->assertSame('Record 25 deleted. The body shows what it held.', $this->console(
            'DELETE',
            'users',
            '25',
            ['status_code' => 200, 'updated' => 25, 'records' => $record]
        )->message());
    }

    public function testJsonIsFormattedColouredAndEscaped(): void
    {
        $html = ResponseConsole::jsonToHtml(['name' => '<b>"Amélie" & co</b>', 'year' => 1985, 'updated_at' => null]);

        $this->assertStringContainsString("{\n    <span class=\"json-key\">&quot;name&quot;</span>:", $html);
        $this->assertStringContainsString('&lt;b&gt;\&quot;Amélie\&quot; &amp; co&lt;/b&gt;', $html);
        $this->assertStringContainsString('<span class="json-literal">1985</span>', $html);
        $this->assertStringContainsString('<span class="json-literal">null</span>', $html);
        $this->assertStringNotContainsString('<b>', $html);
    }

    /**
     * @param array<string, mixed>|null $response
     */
    private function console(string $method, string $resource, ?string $id, ?array $response): ResponseConsole
    {
        $body = $response === null ? false : (string) json_encode($response);

        return new ResponseConsole($method, $resource, $id, $body);
    }

    /**
     * @return list<string>
     */
    private function states(ResponseConsole $console): array
    {
        return array_column($console->route(), 'state');
    }
}
