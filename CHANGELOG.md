# Changelog

All notable changes to `laravel-models-generator` will be documented in this file.

## v3.2.0 - 2026-12-02

### Features

- Fix relationship names that removed the key name from inside a column name: `video_id` now gives `video()` instead of `veo()`, and `provider_id` gives `provider()` instead of `prover()`
- Recognise singular pivot table names: the standard `post_tag` pivot now gives `tags()` instead of `postTagTags()`
- Only remove the pivot name from a related table name when it is a prefix of it
- Keep generated relationship names unique when two foreign keys reference the same table (`paid_by` and `approved_by` give `user()` and `userAsApprovedBy()`) or two pivots link the same tables
- Resolve column types through the connection's type provider, replacing `Type::getType()`, which DBAL v4.6 deprecates
- Raise the minimum `doctrine/dbal` v4 version to 4.6 (DBAL v3 support is unchanged)

### Upgrade notes

- Regenerating models renames the relationships affected by the fixes above, for example `veo()` → `video()` and `postTagTags()` → `tags()`. Update any code that calls the old names.

## v3.1.1 - 2026-11-11

### Features

- Fix primary key detection when the primary key is not the first column of the table

## v3.1.0 - 2026-11-11

### Features

- Replace the deprecated `Column::getType()` call for DBAL v4.5
- Raise the minimum `doctrine/dbal` v4 version to 4.5 (DBAL v3 support is unchanged)

## v3.0.1 - 2026-06-23

### Features

- Optimize MySQL code for DBAL v4.4

## v3.0.0 - 2026-06-23

### Features

- Remove DBAL deprecated functions and optimize the code

## v2.0.0 - 2026-03-29

### Features

- Use new Laravel 13 model attributes

## v1.3.2 - 2026-03-22

### Features

- Fix Laravel 13 generation

## v1.3.1 - 2026-03-21

### Features

- to Laravel 13

## v1.3.0 - 2025-12-05

### Features

- Add management of JSON columns

## v1.2.3 - 2025-11-29

### Features

- Factories creation refactor

## v1.2.2 - 2025-09-29

### Features

- Fix: remove prefix on model name in relationships

## v1.2.1 - 2025-09-15

### Features

- Pest 4.0

## v1.2.0 - 2025-09-09

### Features

- Add the `-f` parameter to create factories with fake values

## v1.1.5 - 2025-09-01

### Features

- Fix error that deleted also `App\Models\Scopes` folder when `clean_models_directory_before_generation` config param is set to true.
- Add `global_scopes` config param to manage models global scopes.

## v1.1.4 - 2025-08-27

### Features

- Remove deprecated `doctrine/dbal` v4 function calls.

## v1.1.3 - 2025-08-24

### Features

- Add `LaravelModelsGeneratorException` exception

## v1.1.2 - 2025-08-19

### Features

- Fix: remove `$` character from default values field name
- Add `uri_casting` config value to cast columns as AsUri new class (https://github.com/laravel/framework/pull/55909)

## v1.1.1 - 2025-07-25

### Features

- Fix: add $connection property to model, if config param is set to true

## v1.1.0 - 2025-07-09

### Features

- Added `query_builders` config param to use new Laravel 12.19 attribute `UseEloquentBuilder`

## v1.0.0 - 2025-06-04

### Features

- First production-ready release.

## v0.4.5 - 2025-05-24

### Features

- Added `observer` config param, to add observers to models.

## v0.4.4 - 2025-05-16

### Features

- Added `table_traits` config param to use traits in specific models

## v0.4.3 - 2025-05-15

### Features

- Added generate_children_classes config param, to avoid the generation of children classes when you generate base classes

## v0.4.2 - 2025-04-29

### Features

- Added `ulids` config value to handle ulids fields

## v0.4.1 - 2025-04-27

### Features

- Added the `uuids` config value to manage uuids columns

## v0.4.0 - 2025-04-25

### Features

- Complete refactor
- Fixed a bug that copied base class properties to child classes as well

## v0.3.6 - 2025-04-20

### Features

- Added SQLServer compatibility

## v0.3.5 - 2025-04-06

### Features

- Add Laravel 9 and 12 compatibility
- Manage correctly null primary keys

## v0.3.4 - 2025-04-06

### Features

- Fix `morph` relationship
- Add `exclude_relationships` config value to avoid the creation of relationship

## v0.3.3 - 2025-03-29

### Features

- Add `exclude_columns` config value to exclude columns from fillable array

## v0.3.2 - 2025-03-29

### Features

- Add config value to customize timestamps fields

## v0.3.1 - 2025-03-27

### Features

- Add comments to PHPDocs column property (Ex. @property int $id (comment))

## v0.3.0 - 2025-03-27

### Features

- Add PostgreSQL compatibility

## v0.2.4 - 2025-03-16

### Features

- added compatibility with Laravel 10

## v0.2.3 - 2025-03-13

### Features

- add `prefix_table` config param to remove table prefix value from generated models

## v0.2.2 - 2025-01-24

### Features

- add `relationships_name_case_type` config param to define the way relationships name are created

## v0.2.1 - 2025-01-21

### Features

- fix PHPStan errors

## v0.2.0 - 2025-01-21

### Features

- add `generate_views` config param to create views
- fix #4

## v0.1.9 - 2025-01-08

### Features

- Use `integer` instead of `int` for column casting

## v0.1.8 - 2025-01-01

### Features

- Fixes belongsTo relationship bug
- Add `base_files` config parameter to generate base model classes

## v0.1.7 - 2024-12-16

### Features

- Fixed PHPDocs for datetime fields
- Added `enums_casting` parameter to config file

## v0.1.6 - 2024-12-16

### Features

- Fix relationships names
- Add PHPDocs for relationships

## v0.1.5 - 2024-12-15

### Features

- Fix belongsTo relationships name
- add `clean_models_directory_before_generation` parameter to config file

## v0.1.4 - 2024-12-15

### Features

- Fix belongsTo relationships name
- add `strict_types` parameter to the config file
- add PHPDocs to be PHPStan level 9 compliant

## v0.1.2 - 2024-10-27

### Features

- Add SQLite support

## v0.1.1 - 2024-10-20

### Features

- Add model properties

## v0.1.0 - 2024-10-20

### Features

- Mysql support
- Polymorphic relationships support
- Add interfaces to all models
- Add tratis to all models
