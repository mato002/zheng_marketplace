<?php

$sourcePath = dirname(__DIR__, 2).'/resources/data/countries-source.json';
$targetPath = dirname(__DIR__, 2).'/resources/data/countries.json';

$source = json_decode(file_get_contents($sourcePath), true);

if (! is_array($source)) {
    fwrite(STDERR, "Invalid source JSON.\n");
    exit(1);
}

$countries = [];

foreach ($source as $row) {
    $countries[] = [
        'name' => $row['name'],
        'iso_code' => strtoupper($row['alpha-2']),
    ];
}

usort($countries, fn (array $a, array $b) => strnatcasecmp($a['name'], $b['name']));

file_put_contents($targetPath, json_encode($countries, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo 'Wrote '.count($countries).' countries to '.$targetPath.PHP_EOL;
