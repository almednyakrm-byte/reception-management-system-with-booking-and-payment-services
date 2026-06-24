<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Log\LoggerInterface;
use App\Auth;

class TestAuth extends TestCase
{
    private $auth;
    private $logger;

    protected function setUp(): void
    {
        $this->logger = $this->createMock(LoggerInterface::class);
        $this->auth = new Auth($this->logger);
    }

    public function testLoginSuccess()
    {
        // Mock database connection
        $dbMock = $this->createMock(\PDO::class);
        $dbMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE username = :username AND password = :password')
            ->willReturn($dbMock);

        $dbMock->expects($this->once())
            ->method('execute')
            ->with([':username' => 'testuser', ':password' => 'testpassword']);

        $dbMock->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => 1, 'username' => 'testuser', 'password' => 'testpassword']);

        $this->auth->setDatabase($dbMock);

        // Test login
        $result = $this->auth->login('testuser', 'testpassword');
        $this->assertTrue($result);
    }

    public function testLoginFailure()
    {
        // Mock database connection
        $dbMock = $this->createMock(\PDO::class);
        $dbMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE username = :username AND password = :password')
            ->willReturn($dbMock);

        $dbMock->expects($this->once())
            ->method('execute')
            ->with([':username' => 'testuser', ':password' => 'wrongpassword']);

        $dbMock->expects($this->once())
            ->method('fetch')
            ->willReturn(false);

        $this->auth->setDatabase($dbMock);

        // Test login
        $result = $this->auth->login('testuser', 'wrongpassword');
        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        // Mock database connection
        $dbMock = $this->createMock(\PDO::class);
        $dbMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO users (username, password) VALUES (:username, :password)')
            ->willReturn($dbMock);

        $dbMock->expects($this->once())
            ->method('execute')
            ->with([':username' => 'newuser', ':password' => 'newpassword']);

        $this->auth->setDatabase($dbMock);

        // Test register
        $result = $this->auth->register('newuser', 'newpassword');
        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        // Mock database connection
        $dbMock = $this->createMock(\PDO::class);
        $dbMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO users (username, password) VALUES (:username, :password)')
            ->willReturn($dbMock);

        $dbMock->expects($this->once())
            ->method('execute')
            ->with([':username' => 'existinguser', ':password' => 'newpassword'])
            ->willThrowException(new \PDOException('Username already exists'));

        $this->auth->setDatabase($dbMock);

        // Test register
        $result = $this->auth->register('existinguser', 'newpassword');
        $this->assertFalse($result);
    }
}