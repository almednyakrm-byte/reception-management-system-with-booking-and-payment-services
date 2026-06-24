// Testموظفون.php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use PHPUnit\Framework\MockObject\MockObject;
use App\Repository\موظفونRepository;
use App\Entity\موظفون;
use App\Controller\موظفونController;

class Testموظفون extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(MوظفونRepository::class);
        $this->pdo = $this->createMock(\PDO::class);
        $this->controller = new موظفونController($this->repository);
    }

    public function testGetAll()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);
        $response = $this->controller->getAll();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetOne()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new موظفون());
        $response = $this->controller->getOne(1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreate()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('create')
            ->with(new موظفون())
            ->willReturn(new موظفون());
        $response = $this->controller->create(new موظفون());
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdate()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('update')
            ->with(new موظفون())
            ->willReturn(new موظفون());
        $response = $this->controller->update(1, new موظفون());
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('delete')
            ->with(1)
            ->willReturn(new موظفون());
        $response = $this->controller->delete(1);
        $this->assertEquals($expectedResponse, $response);
    }
}



// موظفونController.php

namespace App\Controller;

use App\Repository\موظفونRepository;
use App\Entity\موظفون;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

class موظفونController
{
    private $repository;

    public function __construct(MوظفونRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll()
    {
        return new JsonResponse(['data' => $this->repository->findAll()]);
    }

    public function getOne($id)
    {
        return new JsonResponse(['data' => $this->repository->find($id)]);
    }

    public function create(Request $request)
    {
        $موظفون = new موظفون();
        $this->repository->create($موظفون);
        return new JsonResponse(['data' => $موظفون]);
    }

    public function update($id, Request $request)
    {
        $موظفون = new موظفون();
        $this->repository->update($موظفون);
        return new JsonResponse(['data' => $موظفون]);
    }

    public function delete($id)
    {
        $this->repository->delete($id);
        return new JsonResponse(['data' => []]);
    }
}