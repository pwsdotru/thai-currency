<?php

declare(strict_types=1);

namespace tests\unit;

use tests\unit\Client\Common;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ThaiCurrency\Exceptions\ParserException;
use ThaiCurrency\Parser;

final class ParserTest extends Common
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

    #[DataProvider('getJsonDataProvider')]
    public function testGetCurrencyDataFail(string $json): void
    {
        $client = $this->getClientMock();
        $this->expectException(ParserException::class);
        $this->callProtectedMethod($client, "getJsonData", [$json, "test"]);
    }

    /**
     * @return array <int, array<int, string>>
     */
    public static function getJsonDataProvider(): array
    {
        return [
            ["wrong json"],
            ["{}"],
            ["{\"data\":\"2\"}"],
        ];
    }
}
