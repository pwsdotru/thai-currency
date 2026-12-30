<?php

declare(strict_types=1);

namespace ThaiCurrency;

use ThaiCurrency\Parser;

final class Factory
{
    public static function create(string $name = "bot"): Parser
    {
        switch ($name) {
            case "bot":
                return new Client\BoT\Client();
            case "valueplus":
                return new Client\Valueplus\Client();
            case "moneyshop":
                return new Client\Moneyshop\Client();
            case "ex24":
                return new Client\Ex24\Client();
        }
        throw new \Exception("Wrong client name");
    }
}
