<?php

declare(strict_types=1);

namespace ThaiCurrency\Client\Valueplus;

use ThaiCurrency\Parser;
use ThaiCurrency\Exceptions\ParserException;

class Client extends Parser
{
    /**
     * @const string $url
     */
    private const URL = "https://centralworld.valueplusexchange.com/api/index.php?route=currency";

    protected function url(): string
    {
        return self::URL;
    }

    /**
     * @param string $data
     * @return array <string, array <string, float|string>>
     */
    protected function parse(string $data): array
    {
        $currency = $this->getJsonData($data, "result");
        $keys = [];
        $res = [];
        $date = date("Y-m-d");

        foreach ($currency as $c) {
            $k = $c["cname"];
            if (array_key_exists($k, $keys)) {
                $keys[$k]++;
            } else {
                $keys[$k] = 0;
            }
        }

        foreach ($currency as $c) {
            $k = (string) $c["cname"];
            if ($keys[$k] > 0) {
                $k .= $c["cvalue1"][0];
            }
            $res[$k] = [
                "DATE" => $date,
                "BUY" => (float)$c["crate"],
                "SELL" => (float)$c["crateb"],
            ];
        }

        return $res;
    }
}
