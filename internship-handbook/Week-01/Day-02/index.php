<?php
require_once 'vendor/autoload.php';

$faker = Faker\Factory::create('fr_FR');
$database = fopen('data.csv', 'w');

for($i = 0; $i < 10; $i++) {
    fputcsv($database, [
        $faker->name,
        $faker->address,
        $faker->text,
        $faker->email
    ]);
}
fclose($database);
