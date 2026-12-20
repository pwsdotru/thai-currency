<?php

declare(strict_types=1);

require_once(__DIR__ . "/vendor/autoload.php");

use ThaiCurrency\Factory;

global $argv;

$name = "bot";
if (array_key_exists(1, $argv)) {
    $name = trim($argv[1]);
}

try {
    $parser = Factory::create($name);
    $data = $parser->get();
    print_r($data);
} catch (Exception $e) {
    printf("Error: %s\n", $e->getMessage());
}
