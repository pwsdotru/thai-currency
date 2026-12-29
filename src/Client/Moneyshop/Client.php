<?php

declare(strict_types=1);

namespace ThaiCurrency\Client\Moneyshop;

use ThaiCurrency\Parser;
use DateTimeImmutable;

class Client extends Parser
{
    /**
     * @const string URL
     */
    private const URL = "https://sidkovd.ru/rates_adm/data/out.json?t=%s";

    /**
     * @const int DAYDELAY
     */
    private const DAYDELAY = 365;

    private DateTimeImmutable $stopDate;

    public function __construct()
    {
        $dt = new DateTimeImmutable();
        $this->stopDate = $dt->modify(sprintf("-%d days", self::DAYDELAY));
        parent::__construct();
    }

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
        $res = [];
        $currency = $this->getJsonData($data, "result");
        foreach ($currency as $c) {
            $date = $this->checkDate($c["updated_at"] ?? "");
            if (null !== $date) {
                $from = $c["currencyFrom"];
                $to = $c["currencyTo"];
                if (strtoupper(substr($from, 0, 3)) === "THB") {
                    $key = $to;
                    $op = "SELL";
                    $index = "revRate";
                    if ("THB" !== $from) {
                        $key .= "_" . $from;
                    }
                } elseif (strtoupper(substr($to, 0, 3)) === "THB") {
                    $key = $from;
                    $op = "BUY";
                    $index = "rate";
                    if ("THB" !== $to) {
                        $key .= "_" . $to;
                    }
                } else {
                    continue;
                }
                if (!array_key_exists($key, $res)) {
                    $res[$key] = ["DATE" => $date];
                }
                $res[$key][$op] = (float)$c[$index];
            }
        }
        print_r($currency);
        return $res;
    }

    private function checkDate(string $date): ?string
    {
        if (!empty($date)) {
            $dt = DateTimeImmutable::createFromFormat(DateTimeImmutable::ISO8601, $date);
            if ($dt && $dt > $this->stopDate) {
                return $dt->format("Y-m-d");
            }
        }
        return null;
    }
}
