<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use PDO;

class Testمواعيد extends TestCase
{
    private $mockPdo;
    private $request;
    private $response;

    protected function setUp(): void
    {
        $this->mockPdo = $this->createMock(PDO::class);
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
    }

    public function testGetمواعيد()
    {
        $this->mockPdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM مواعيد')
            ->willReturn($this->createMock(PDOStatement::class));

        $controller = new مواعيدController($this->mockPdo);
        $response = $controller->getمواعيد($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
    }

    public function testPostمواعيد()
    {
        $data = ['name' => 'Test مواعيد', 'description' => 'Test description'];
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $this->mockPdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO مواعيد (name, description) VALUES (:name, :description)')
            ->willReturn($this->createMock(PDOStatement::class));

        $controller = new مواعيدController($this->mockPdo);
        $response = $controller->postمواعيد($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
    }

    public function testPutمواعيد()
    {
        $data = ['name' => 'Test مواعيد', 'description' => 'Test description'];
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $this->mockPdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE مواعيد SET name = :name, description = :description WHERE id = :id')
            ->willReturn($this->createMock(PDOStatement::class));

        $controller = new مواعيدController($this->mockPdo);
        $response = $controller->putمواعيد($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
    }

    public function testDeleteمواعيد()
    {
        $this->mockPdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM مواعيد WHERE id = :id')
            ->willReturn($this->createMock(PDOStatement::class));

        $controller = new مواعيدController($this->mockPdo);
        $response = $controller->deleteمواعيد($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
    }
}