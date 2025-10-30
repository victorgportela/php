<?php

namespace App;

interface EmailServiceInterface
{
    public function send(string $to, string $subject, string $body): bool;
}
