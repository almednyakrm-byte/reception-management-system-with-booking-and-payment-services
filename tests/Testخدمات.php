<?php

namespace App\Tests\Controller;

use App\Controller\ServicesController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testخدمات extends TestCase
{
    private $servicesController;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock(PDO::class);
        $this->servicesController = new ServicesController($this->pdoMock);
    }

    public function testGetServices(): void
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM services')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->servicesController->getServices();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testPostService(): void
    {
        $request = new Request([], [], [], [], [], ['service' => 'new service']);
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO services (name) VALUES (:name)')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdoMock->expects($this->once())
            ->method('execute')
            ->with(['name' => 'new service']);

        $response = $this->servicesController->postService($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPutService(): void
    {
        $request = new Request([], [], [], [], [], ['id' => 1, 'service' => 'updated service']);
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE services SET name = :name WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdoMock->expects($this->once())
            ->method('execute')
            ->with(['name' => 'updated service', 'id' => 1]);

        $response = $this->servicesController->putService($request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteService(): void
    {
        $request = new Request([], [], [], [], [], ['id' => 1]);
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM services WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdoMock->expects($this->once())
            ->method('execute')
            ->with(['id' => 1]);

        $response = $this->servicesController->deleteService($request);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


Note: This code assumes that the `ServicesController` class has methods `getServices`, `postService`, `putService`, and `deleteService` which handle the respective CRUD operations. The `PDO` object is mocked to simulate database interactions. The tests verify that the correct HTTP status codes are returned for each operation.