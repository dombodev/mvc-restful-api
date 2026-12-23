<?php

namespace Tests\Unit;

use ApiSimulatedURI\Classes\ApiController;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class ApiControllerTest extends TestCase
{
    private ApiController&MockObject $apiControllerMock;

    public function setUp(): void
    {
        $this->apiControllerMock = $this->createMock(ApiController::class);
    }

    public function tearDown(): void
    {
        unset($this->apiControllerMock);
    }

    public function testGetAjaxData(): void
    {
        $this->apiControllerMock
            ->expects($this->once())
            ->method('getAjaxData')
            ->with(['users'])
            ->willReturn([
                'id' => 1, 'first_name' => 'John', 'last_name' => 'Doe',
                'email' => 'a@a.com', 'gender' => 'male',
                'ip_address' => '127.0.0.1', 'created_at' => '2021-01-01 00:00:00'
            ]);

        $data = $this->apiControllerMock->getAjaxData(['users']);

        $this->assertIsArray($data);

        $this->assertArrayHasKey('id', $data);
    }
}
