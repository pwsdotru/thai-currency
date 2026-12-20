<?php

declare(strict_types=1);

namespace tests\unit\Client\BoT;

use PHPUnit\Framework\Attributes\DataProvider;
use tests\unit\Client\Common;
use ThaiCurrency\Client\BoT\Client;
use ThaiCurrency\Exceptions\ParserException;

final class ClientTest extends Common
{
    public function testUrl(): void
    {
        $client = new Client();
        $url = $this->callProtectedMethod($client, "url");

        $this->assertStringEndsWith(".json", $url);
        $this->assertStringStartsWith("https://www.bot.or.th/content/bot/en/statistics/exchange-rate/jcr:content/root/container/statisticstable2.results.level3cache.", $url);
    }

    public function testGetCurrencyData(): void
    {
        $json = "{\"test\":\"1\", \"responseContent\":[{\"data\":\"1\"}]}";
        $client = new Client();
        $data = $this->callProtectedMethod($client, "getCurrencyData", $json);

        $this->assertIsArray($data);
        $this->assertSame([0 => ["data" => "1"]], $data);
    }

    #[DataProvider('getCurrencyDataProvider')]
    public function testGetCurrencyDataFail(string $json): void
    {
        $client = new Client();
        $this->expectException(ParserException::class);
        $data = $this->callProtectedMethod($client, "getCurrencyData", $json);
    }

    /**
     * @return array <int, array<int, string>>
     */
    public static function getCurrencyDataProvider(): array
    {
        return [
            ["wrong json"],
            ["{}"],
            ["{\"data\":\"2\"}"],
        ];
    }
}
