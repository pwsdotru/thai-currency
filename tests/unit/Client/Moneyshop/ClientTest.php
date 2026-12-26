<?php

declare(strict_types=1);

namespace tests\unit\Client\Moneyshop;

use tests\unit\Client\Common;
use ThaiCurrency\Client\Moneyshop\Client;

final class ClientTest extends Common
{
    public function testUrl(): void
    {
        $client = new Client();
        $url = $this->callProtectedMethod($client, "url");
        $this->assertStringStartsWith("https://sidkovd.ru/rates_adm/data/out.json?t=", $url);
    }

    public function testGetJsonData(): void
    {
        $json = "{\"test\":\"1\", \"result\":[{\"data\":\"1\"}]}";
        $client = new Client();
        $data = $this->callProtectedMethod($client, "getJsonData", [$json, "result"]);

        $this->assertIsArray($data);
        $this->assertSame([0 => ["data" => "1"]], $data);
    }
}
