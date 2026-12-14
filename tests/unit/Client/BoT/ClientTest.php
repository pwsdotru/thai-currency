<?php

declare(strict_types=1);

namespace tests\unit\Client\BoT;

use PHPUnit\Framework\Attributes\DataProvider;
use tests\unit\Client\Common;
use ThaiCurrency\Client\BoT\Client;

final class ClientTest extends Common
{
    public function testUrl(): void
    {
        $client = new Client();
        $url = $this->callProtectedMethod($client, "url");
        $this->assertStringEndsWith(".json", $url);
        $this->assertStringStartsWith("https://www.bot.or.th/content/bot/en/statistics/exchange-rate/jcr:content/root/container/statisticstable2.results.level3cache.", $url);
    }
}
