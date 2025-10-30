<?php

namespace App;

class UserService
{
    private EmailServiceInterface $emailService;

    public function __construct(EmailServiceInterface $emailService)
    {
        $this->emailService = $emailService;
    }

    public function registerUser(string $email, string $name): bool
    {
        // Simula validação de dados
        if (empty($email) || empty($name)) {
            return false;
        }

        // Simula salvamento no banco de dados
        $userSaved = $this->saveUserToDatabase($email, $name);

        if ($userSaved) {
            // Envia email de boas-vindas
            $subject = "Bem-vindo, {$name}!";
            $body = "Olá {$name}, seja bem-vindo ao nosso sistema!";
            
            return $this->emailService->send($email, $subject, $body);
        }

        return false;
    }

    private function saveUserToDatabase(string $email, string $name): bool
    {
        // Simula salvamento no banco de dados
        // Em um caso real, aqui haveria a lógica de persistência
        return true;
    }
}
