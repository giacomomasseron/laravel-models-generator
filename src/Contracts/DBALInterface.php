<?php

declare(strict_types=1);

namespace GiacomoMasseroni\LaravelModelsGenerator\Contracts;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Schema\AbstractSchemaManager;
use Doctrine\DBAL\Schema\Column;
use Doctrine\DBAL\Schema\ForeignKeyConstraint;
use Doctrine\DBAL\Schema\Index;
use Doctrine\DBAL\Schema\Table;
use Doctrine\DBAL\Types\Type;

interface DBALInterface
{
    public function getForeignTableName(ForeignKeyConstraint $foreignKeyConstraint): string;

    /**
     * @return non-empty-list<string>
     */
    public function getLocalColumns(ForeignKeyConstraint $foreignKeyConstraint): array;

    /**
     * @return non-empty-array<int, string>
     */
    public function getForeignColumns(ForeignKeyConstraint $foreignKeyConstraint): array;

    /**
     * @param  AbstractSchemaManager<AbstractPlatform>  $schemaManager
     *
     * @return list<Table>
     */
    public function listTables(AbstractSchemaManager $schemaManager): array;

    /**
     * @param  AbstractSchemaManager<AbstractPlatform>  $schemaManager
     *
     * @return array<string, Column>
     */
    public function listTableColumns(AbstractSchemaManager $schemaManager, string $table): array;

    /**
     * @param  AbstractSchemaManager<AbstractPlatform>  $schemaManager
     *
     * @return array<string, Index>
     */
    public function listTableIndexes(AbstractSchemaManager $schemaManager, string $table): array;

    /**
     * Names of the columns composing the table's primary key (empty if there is none).
     *
     * @param  AbstractSchemaManager<AbstractPlatform>  $schemaManager
     *
     * @return list<string>
     */
    public function getPrimaryKeyColumns(AbstractSchemaManager $schemaManager, string $table): array;

    public function getTableName(Table $table): string;

    public function getColumnName(Column $column): string;

    public function getColumnType(Connection $connection, Column $column): Type;

    /**
     * Builds a column definition, for columns the schema manager cannot introspect (e.g. view columns).
     *
     * @param  non-empty-string  $name
     */
    public function createColumn(string $name, string $typeName, bool $notNull): Column;

    public function getForeignKeyName(ForeignKeyConstraint $foreignKeyConstraint): string;
}
