<?php

namespace App\Domain\User\Domain\Entity;

class AuthEntity
{
    private string $token;

    private string $message;

    private array $userInfo;

    public function __construct(string $token = '', string $message = '', array $userInfo = [])
    {
        $this->setUserInfo($userInfo);
        $this->setToken($token);
        $this->setMessage($message);
    }

    public function setUserInfo(array $userInfo): void
    {
        $this->userInfo = $userInfo;
    }

    public function getUserInfo(): array
    {
        return $this->userInfo;
    }

    public function getToken(): string
    {
        return $this->token;
    }

    public function setToken(string $token): void
    {
        $this->token = $token;
    }

    public function setMessage(string $message): void
    {
        $this->message = $message;
    }

    public function getMessage(): string
    {
        return $this->message;
    }
}
