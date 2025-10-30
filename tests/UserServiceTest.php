<?php

namespace Tests;

use App\EmailServiceInterface;
use App\UserService;
use PHPUnit\Framework\TestCase;

class UserServiceTest extends TestCase
{
    private UserService $userService;
    private EmailServiceInterface $emailServiceMock;

    protected function setUp(): void
    {
        // Cria um mock da interface EmailServiceInterface
        $this->emailServiceMock = $this->createMock(EmailServiceInterface::class);
        
        // Injeta o mock no UserService
        $this->userService = new UserService($this->emailServiceMock);
    }

    public function testRegisterUserWithValidDataShouldSendEmail(): void
    {
        // Arrange - Configuração do teste
        $email = 'usuario@exemplo.com';
        $name = 'João Silva';

        // Configura o mock para esperar que o método send seja chamado
        // exatamente uma vez com os parâmetros específicos
        $this->emailServiceMock
            ->expects($this->once())
            ->method('send')
            ->with(
                $this->equalTo($email),
                $this->equalTo("Bem-vindo, {$name}!"),
                $this->equalTo("Olá {$name}, seja bem-vindo ao nosso sistema!")
            )
            ->willReturn(true); // Simula que o email foi enviado com sucesso

        // Act - Execução do método a ser testado
        $result = $this->userService->registerUser($email, $name);

        // Assert - Verificação do resultado
        $this->assertTrue($result);
    }

    public function testRegisterUserWithEmptyEmailShouldReturnFalse(): void
    {
        // Arrange
        $email = '';
        $name = 'João Silva';

        // Configura o mock para NÃO esperar nenhuma chamada ao método send
        $this->emailServiceMock
            ->expects($this->never())
            ->method('send');

        // Act
        $result = $this->userService->registerUser($email, $name);

        // Assert
        $this->assertFalse($result);
    }

    public function testRegisterUserWithEmptyNameShouldReturnFalse(): void
    {
        // Arrange
        $email = 'usuario@exemplo.com';
        $name = '';

        // Configura o mock para NÃO esperar nenhuma chamada ao método send
        $this->emailServiceMock
            ->expects($this->never())
            ->method('send');

        // Act
        $result = $this->userService->registerUser($email, $name);

        // Assert
        $this->assertFalse($result);
    }

    public function testRegisterUserWhenEmailFailsShouldReturnFalse(): void
    {
        // Arrange
        $email = 'usuario@exemplo.com';
        $name = 'João Silva';

        // Configura o mock para simular falha no envio do email
        $this->emailServiceMock
            ->expects($this->once())
            ->method('send')
            ->willReturn(false); // Simula falha no envio

        // Act
        $result = $this->userService->registerUser($email, $name);

        // Assert
        $this->assertFalse($result);
    }

    public function testRegisterUserWithDifferentParameters(): void
    {
        // Arrange
        $email = 'maria@teste.com';
        $name = 'Maria Santos';

        // Demonstra uso de argumentos dinâmicos no mock
        $this->emailServiceMock
            ->expects($this->once())
            ->method('send')
            ->with(
                $this->stringContains('@'),  // Email deve conter @
                $this->stringContains($name), // Subject deve conter o nome
                $this->isType('string')       // Body deve ser uma string
            )
            ->willReturn(true);

        // Act
        $result = $this->userService->registerUser($email, $name);

        // Assert
        $this->assertTrue($result);
    }
}
