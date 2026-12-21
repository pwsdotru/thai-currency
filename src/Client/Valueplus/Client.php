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
     * @return array <string, array <string, float>>
     */
    protected function parse(string $data): array
    {
        $currency = $this->getJsonData($data, "result");
        print_r($currency);
        return [];
    }
}
