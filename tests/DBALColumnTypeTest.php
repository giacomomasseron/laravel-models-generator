<?php

declare(strict_types=1);

use Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Types\IntegerType;
use Doctrine\DBAL\Types\StringType;
use GiacomoMasseroni\LaravelModelsGenerator\Factories\DBALVersionFactory;

// Goes through the factory so each CI job covers the DBAL layer (3 or 4) it installed.

it('resolves column types through the installed DBAL layer', function (): void {
    $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    $dbal = DBALVersionFactory::create();

    $column = $dbal->createColumn('total', 'integer', false);

    expect($dbal->getColumnType($connection, $column))->toBeInstanceOf(IntegerType::class);
});

it('creates a column with the given name, type and nullability', function (): void {
    $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    $dbal = DBALVersionFactory::create();

    $column = $dbal->createColumn('Customer Name', 'string', true);

    expect($dbal->getColumnName($column))->toBe('Customer Name')
        ->and($column->getNotnull())->toBeTrue()
        ->and($dbal->getColumnType($connection, $column))->toBeInstanceOf(StringType::class);
});
