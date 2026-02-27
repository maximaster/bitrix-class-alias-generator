<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Generator.php';

use Maximaster\BitrixAliases\Generator;

if ($argc < 3) {
    echo 'Missing args: <document_root> <output_stub>' . PHP_EOL;
    exit(1);
}

$documentRoot = $argv[1];
$destinationPath = $argv[2];

$generator = new Generator();
$generator->generate($documentRoot, $destinationPath);
echo sprintf('Success: Aliases generated at %s', $destinationPath) . PHP_EOL;
