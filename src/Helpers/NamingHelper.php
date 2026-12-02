<?php

declare(strict_types=1);

namespace GiacomoMasseroni\LaravelModelsGenerator\Helpers;

use GiacomoMasseroni\LaravelModelsGenerator\Enums\RelationshipsNameCaseTypeEnum;
use Illuminate\Support\Str;

class NamingHelper
{
    public static function caseRelationName(string $name): string
    {
        return match (config('models-generator.relationships_name_case_type')) {
            RelationshipsNameCaseTypeEnum::SNAKE_CASE => Str::snake($name),
            default => Str::camel($name),
        };
    }

    /**
     * Removes a key column name used as a "_key" suffix or "key_" prefix of a column name,
     * e.g. ('video_id', 'id') => 'video' and ('id_author', 'id') => 'author'.
     * Returns null when the column name is not built that way.
     */
    public static function stripKeyFromColumnName(string $columnName, string $keyName): ?string
    {
        if ($keyName === '') {
            return null;
        }

        if (str_ends_with($columnName, '_'.$keyName)) {
            $stripped = substr($columnName, 0, -strlen('_'.$keyName));
        } elseif (str_starts_with($columnName, $keyName.'_')) {
            $stripped = substr($columnName, strlen($keyName.'_'));
        } else {
            return null;
        }

        return $stripped !== '' ? $stripped : null;
    }
}
