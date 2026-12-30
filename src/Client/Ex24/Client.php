<?php

declare(strict_types=1);

namespace ThaiCurrency\Client\Ex24;

use ThaiCurrency\Parser;

class Client extends Parser
{
    /**
     * @const string $url
     */
    private const URL = "https://exchange24.pro/en";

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

        echo($data);
        $res = [];
        return $res;
    }
}
