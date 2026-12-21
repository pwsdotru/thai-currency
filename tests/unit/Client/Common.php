<?php

declare(strict_types=1);

namespace tests\unit\Client;

use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ThaiCurrency\Parser;

class Common extends TestCase
{
    /**
     * @param array <int, mixed>|null $params
     */
    protected function callProtectedMethod(Parser $obj, string $name, ?array $params = null): mixed
    {
        $reflectionClass = new ReflectionClass($obj);
        $method = $reflectionClass->getMethod($name);
        if (is_array($params)) {
            return $method->invokeArgs($obj, $params);
        }
        return $method->invoke($obj, $params);
    }

    protected static function getPrivateProperty(Parser $object, string $propertyName): mixed
    {
        $reflectionClass = new ReflectionClass($object);
        $property = $reflectionClass->getProperty($propertyName);
        return $property->getValue($object);
    }
}
