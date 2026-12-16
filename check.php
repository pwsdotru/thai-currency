<?php

declare(strict_types=1);

require_once(__DIR__ . "/vendor/autoload.php");

use ThaiCurrency\Client\BoT\Client;

try {
    $parser = new Client();
    $data = $parser->get();
    print_r($data);
} catch (Exception $e) {
    printf("Error: %s\n", $e->getMessage());

}
