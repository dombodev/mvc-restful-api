<?php

declare(strict_types=1);

namespace Tests\Unit;

use ApiSimulatedURI\Classes\Validator;
use PHPUnit\Framework\TestCase;

class ValidatorTest extends TestCase
{
    private const FORM = [
        'rest_form_method' => 'GET',
        'rest_form_resource' => 'movies',
        'rest_form_resource_id' => '1',
        'submit' => 'submit',
    ];

    protected function setUp(): void
    {
        $_SESSION['csrf_token'] = 'expected-token';
    }

    protected function tearDown(): void
    {
        unset($_SESSION['csrf_token']);
    }

    public function testFormWithItsCsrfTokenIsAccepted(): void
    {
        $validated = Validator::validateForm(self::FORM + ['csrf_token' => 'expected-token']);

        $this->assertNotNull($validated);
        $this->assertSame('movies', $validated['rest_form_resource']);
    }

    public function testFormWithoutCsrfTokenIsRefused(): void
    {
        $this->assertNull(Validator::validateForm(self::FORM));
    }

    public function testFormWithWrongCsrfTokenIsRefused(): void
    {
        $this->assertNull(Validator::validateForm(self::FORM + ['csrf_token' => 'other']));
    }

    public function testTokenInTheFormIsIgnored(): void
    {
        $validated = Validator::validateForm(
            self::FORM + ['csrf_token' => 'expected-token', 'jwt_token' => 'posted']
        );

        $this->assertNotNull($validated);
        $this->assertArrayNotHasKey('jwt_token', $validated);
    }

    public function testArrayInsteadOfTextIsRefused(): void
    {
        $this->assertNull(Validator::validateForm(['rest_form_method' => ['GET']]));
    }
}
