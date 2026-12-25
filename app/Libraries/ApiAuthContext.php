<?php

namespace App\Libraries;

/**
 * Request-scoped authenticated API user context populated by ApiAuthFilter.
 */
class ApiAuthContext
{
    /** @var array<string, mixed>|null */
    private static ?array $user = null;

    private static ?int $tokenId = null;

    /**
     * @param array<string, mixed>|null $user
     */
    public static function set(?array $user, ?int $tokenId = null): void
    {
        self::$user    = $user;
        self::$tokenId = $tokenId;
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function user(): ?array
    {
        return self::$user;
    }

    public static function tokenId(): ?int
    {
        return self::$tokenId;
    }

    public static function clear(): void
    {
        self::$user    = null;
        self::$tokenId = null;
    }
}
