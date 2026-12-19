<?php

declare(strict_types=1);

namespace tests\unit;

use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ThaiCurrency\Parser;

final class ParserTest extends TestCase
{
    public function testConstruct(): void
    {
        $client = $this->getClientMock();
        $this->assertEquals("GuzzleHttp\Client", get_class($this->getPrivateProperty($client, "client")));
    }

    /**
     * @return Parser
     */
    protected function getClientMock()
    {
        return new class () extends Parser {
            protected function parse(string $data): array
            {
                return [];
            }
            protected function url(): string
            {
                return '';
            }
        };
    }

    /**
     * @param object $object
     * @param string $propertyName
     * @return mixed
     * @throws \ReflectionException
     */
    protected static function getPrivateProperty(Parser $object, string $propertyName)
    {
        $reflectionClass = new ReflectionClass($object);
        $property = $reflectionClass->getProperty($propertyName);
        return $property->getValue($object);
    }
}
