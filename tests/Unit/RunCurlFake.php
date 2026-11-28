<?php

namespace Tests\Unit;

class RunCurlFake
{
    public static string $handle = 'curl-handle';

    public static mixed $execResponse = '';

    public static array $info = [];

    public static ?string $error = null;

    public static array $options = [];

    public static function reset(): void
    {
        self::$execResponse = '';
        self::$info = [];
        self::$error = null;
        self::$options = [];
    }
}
