<?php

declare(strict_types=1);

namespace ThaiCurrency\Client\Moneyshop;

use ThaiCurrency\Parser;
use ThaiCurrency\Exceptions\ParserException;

class Client extends Parser
{
    /**
     * @const string $url
     */
    private const URL = "https://sidkovd.ru/rates_adm/data/out.json?t=%s";

    protected function url(): string
    {
        return sprintf(self::URL, (string)time());
    }

    /**
     * @param string $data
     * @return array <string, array <string, float|string>>
     */
    protected function parse(string $data): array
    {
        $currency = $this->getJsonData($data, "result");
        print_r($currency);
        $res = [];


        return $res;
    }
}
