<?php

declare(strict_types=1);

namespace tests\unit\Client\Valueplus;

use tests\unit\Client\Common;
use ThaiCurrency\Client\Valueplus\Client;

final class ClientTest extends Common
{
    public function testUrl(): void
    {
        $client = new Client();
        $url = $this->callProtectedMethod($client, "url");
        $this->assertEquals("https://centralworld.valueplusexchange.com/api/index.php?route=currency", $url);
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
