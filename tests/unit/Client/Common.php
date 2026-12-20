<?php

declare(strict_types=1);

namespace tests\unit\Client;

use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ThaiCurrency\Parser;

class Common extends TestCase
{
    protected function callProtectedMethod(Parser $obj, string $name, mixed $arg = null): mixed
    {
        $reflectionClass = new ReflectionClass($obj);
        $method = $reflectionClass->getMethod($name);
        return $method->invoke($obj, $arg);
    }
}
