<?php

declare(strict_types=1);

namespace ThaiCurrency\Client\BoT;

use ThaiCurrency\Parser;
use ThaiCurrency\Exceptions\ParserException;

class Client extends Parser
{
    /**
     * @const string $url
     */
    private const URL = "https://www.bot.or.th/content/bot/en/statistics/exchange-rate/jcr:content/root/container/statisticstable2.results.level3cache.%s.json";

    protected function url(): string
    {
        return sprintf(self::URL, date('Y-m-d'));
    }

    /**
     * @param string $data
     * @return array <string, array <string, float>>
     */
    protected function parse(string $data): array
    {
        $res = [];
        $currency = $this->getCurrencyData($data);
        foreach ($currency as $c) {
            $res[$c["currency_id"]] = [
                "DATE" => $c["period"],
                "BUY" => $c["buying_sight"] !== "-" ? (float)$c["buying_sight"] : $c["buying_transfer"],
                "SELL" => (float)$c["selling"],
            ];
        }
        return $res;
    }

    /**
     * @param string  $data
     * @return array <int, array<string, mixed>>
     */
    protected function getCurrencyData(string $data): array
    {
        if (false === json_validate($data)) {
            throw new ParserException("Error parse result: Invalid JSON");
        }
        $array = json_decode($data, true);
        if (false === is_array($array) && empty($array)) {
            throw new ParserException("Error parse result: Can't decode response");
        }
        if (array_key_exists("responseContent", $array) && is_array($array["responseContent"])) {
            return $array["responseContent"];
        }
        throw new ParserException("Error parse result: Not found currency data");
    }
}
