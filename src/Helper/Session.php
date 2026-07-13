<?php

namespace App\Helper;

class Session
{
    public static function start(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    public static function login(int $userId, string $login, string $role): void
    {
        self::start();
        $_SESSION['user_id'] = $userId;
        $_SESSION['login'] = $login;
        $_SESSION['role'] = $role;
    }

    public static function logout(): void
    {
        self::start();
        $_SESSION = [];
        session_destroy();
    }

    public static function isAuthenticated(): bool
    {
        self::start();
        return isset($_SESSION['user_id']);
    }

    public static function role(): ?string
    {
        self::start();
        return $_SESSION['role'] ?? null;
    }

    public static function userId(): ?int
    {
        self::start();
        return $_SESSION['user_id'] ?? null;
    }

    public static function loginName(): ?string
    {
        self::start();
        return $_SESSION['login'] ?? null;
    }
}
