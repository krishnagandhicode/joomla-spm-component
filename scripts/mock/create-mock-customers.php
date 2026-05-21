<?php
// 1. Load the Faker library we downloaded via Composer
require_once 'vendor/autoload.php';

// 2. Set up our CSV headers (Row 0)
$headers = ['Firstname', 'Lastname', 'Email', 'Company name', 'Company ID', 'Company Address', 'Phone'];

// 3. Define how many rows we want
$numberOfLines = 30;

$filepath = './data/customer.csv';

$faker = Faker\Factory::create('en_US');

$csv[0] = $headers;
for ($line = 1; $line <= $numberOfLines; $line++) {
    $data = [];
    $data[] = $faker->firstName();
    $data[] = $faker->lastName();
    $data[] = $faker->email();
    $data[] = $faker->company();
    $data[] = $faker->ein();
    $data[] = $faker->address();
    $data[] = $faker->phoneNumber();

    $csv[$line] = $data;
}

if (!file_exists(dirname($filepath))) {
    mkdir(dirname($filepath), 0755);
}

$file = fopen($filepath, 'w');

foreach ($csv as $row) {
    fputcsv($file, $row);
}

fclose($file);