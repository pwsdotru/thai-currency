<?php

declare(strict_types=1);

namespace ThaiCurrency;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use ThaiCurrency\Exceptions\ParserException;

abstract class Parser
{
    protected Client $client;

    public function __construct()
    {
        $this->client = new Client();
    }

    /**
     * Return array with rates for THB.
     * Like
     * [
     *  "USD" => ["BUY" => 33.4, "SELL" => 33.6, "DATE" => "2026-12-17"],
     *  "EUR" => ["BUY" => 36.1, "SELL" => 37.0, "DATE" => "2026-12-17"],
     * ]
     * @return array <string, array <string, float|string>>
     */
    public function get(): ?array
    {
        try {
            $response = $this->client->request(
                $this->method(),
                $this->url(),
                $this->options()
            );
            if ($response->getStatusCode() === 200) {
                return $this->parse($response->getBody()->getContents());
            }
        } catch (ClientException $e) {
            throw new ParserException(sprintf("Error with HTTP: %s", $e->getMessage()), $e->getCode(), $e);
        }
        throw new ParserException(sprintf("Can't open URL. Status code: %d", $response->getStatusCode()));
    }

    /**
     * Return method for Request
     * Default "GET". Child class can override.
     * @return string
     */
    protected function method(): string
    {
        return "GET";
    }

    /**
     * Return extra params for Request
     * Default empty array. Child class can override.
     * @return array <string, mixed>
     */
    protected function options(): array
    {
        return [];
    }

    /**
     * @return array <int, array<string, mixed>>
     * @throws ParserException
     */
    protected function getJsonData(string $data, string $key): array
    {
        if (false === json_validate($data)) {
            throw new ParserException("Error parse result: Invalid JSON");
        }
        $array = json_decode($data, true);
        if (false === is_array($array) && empty($array)) {
            throw new ParserException("Error parse result: Can't decode response");
        }
        if (array_key_exists($key, $array) && is_array($array[$key])) {
            return $array[$key];
        }
        throw new ParserException("Error parse result: Not found currency data");
    }
    /**
     * Return URL for request
     * @return string
     */
    abstract protected function url(): string;


    /**
     * @param string $data
     * @return array <string, array <string, float|string>>
     */
    abstract protected function parse(string $data): array;
}
