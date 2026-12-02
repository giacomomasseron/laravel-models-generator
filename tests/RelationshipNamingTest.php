<?php

declare(strict_types=1);

use GiacomoMasseroni\LaravelModelsGenerator\Drivers\SQLite\Connector;
use GiacomoMasseroni\LaravelModelsGenerator\Entities\Relationships\BelongsTo;
use GiacomoMasseroni\LaravelModelsGenerator\Entities\Relationships\BelongsToMany;
use GiacomoMasseroni\LaravelModelsGenerator\Entities\Relationships\HasMany;
use Illuminate\Support\Facades\DB;

// Table names are unique per test because the connector caches columns by table name.

beforeEach(function (): void {
    $this->databasePath = sys_get_temp_dir().DIRECTORY_SEPARATOR.'lmg_'.uniqid().'.sqlite';
    touch($this->databasePath);

    config()->set('database.connections.testing', [
        'driver' => 'sqlite',
        'database' => $this->databasePath,
        'prefix' => '',
    ]);
    DB::purge('testing');
});

afterEach(function (): void {
    DB::purge('testing');
    gc_collect_cycles();
    @unlink($this->databasePath);
});

it('strips only the foreign column suffix from belongsTo names', function (): void {
    DB::statement('CREATE TABLE videos (id INTEGER PRIMARY KEY)');
    DB::statement('CREATE TABLE providers (id INTEGER PRIMARY KEY)');
    DB::statement('CREATE TABLE clips (
        id INTEGER PRIMARY KEY,
        video_id INTEGER NOT NULL,
        provider_id INTEGER NOT NULL,
        CONSTRAINT fk_clips_video FOREIGN KEY (video_id) REFERENCES videos (id),
        CONSTRAINT fk_clips_provider FOREIGN KEY (provider_id) REFERENCES providers (id)
    )');

    $tables = (new Connector('testing'))->listTables();

    $names = array_map(fn (BelongsTo $rel): string => $rel->name, array_values($tables['clips']->belongsTo));
    sort($names);

    expect($names)->toBe(['provider', 'video']);
});

it('strips the foreign column prefix from belongsTo names', function (): void {
    DB::statement('CREATE TABLE members (id INTEGER PRIMARY KEY)');
    DB::statement('CREATE TABLE essays (
        id INTEGER PRIMARY KEY,
        id_author INTEGER NOT NULL,
        CONSTRAINT fk_essays_author FOREIGN KEY (id_author) REFERENCES members (id)
    )');

    $tables = (new Connector('testing'))->listTables();

    $names = array_map(fn (BelongsTo $rel): string => $rel->name, array_values($tables['essays']->belongsTo));

    expect($names)->toBe(['author']);
});

it('keeps belongsTo names unique when foreign keys to the same table fall back to its name', function (): void {
    DB::statement('CREATE TABLE employees (id INTEGER PRIMARY KEY)');
    DB::statement('CREATE TABLE payments (
        id INTEGER PRIMARY KEY,
        paid_by INTEGER NOT NULL,
        approved_by INTEGER NOT NULL,
        CONSTRAINT fk_payments_paid_by FOREIGN KEY (paid_by) REFERENCES employees (id),
        CONSTRAINT fk_payments_approved_by FOREIGN KEY (approved_by) REFERENCES employees (id)
    )');

    $tables = (new Connector('testing'))->listTables();

    $names = array_map(fn (BelongsTo $rel): string => $rel->name, array_values($tables['payments']->belongsTo));
    $properties = array_map(fn ($property): string => $property->field, $tables['payments']->properties);

    expect($names)->toHaveCount(2)
        ->and(array_unique($names))->toHaveCount(2)
        ->and($names)->toContain('employee')
        ->and(array_values(array_diff($names, ['employee']))[0])->toBeIn(['employeeAsPaidBy', 'employeeAsApprovedBy'])
        ->and($properties)->toContain(...array_map(fn (string $name): string => '$'.$name, $names));
});

it('keeps belongsToMany names unique when two pivots link the same tables', function (): void {
    DB::statement('CREATE TABLE songs (id INTEGER PRIMARY KEY)');
    DB::statement('CREATE TABLE genres (id INTEGER PRIMARY KEY)');
    DB::statement('CREATE TABLE song_genre (
        song_id INTEGER NOT NULL,
        genre_id INTEGER NOT NULL,
        CONSTRAINT fk_song_genre_song FOREIGN KEY (song_id) REFERENCES songs (id),
        CONSTRAINT fk_song_genre_genre FOREIGN KEY (genre_id) REFERENCES genres (id)
    )');
    DB::statement('CREATE TABLE songs_genres (
        song_id INTEGER NOT NULL,
        genre_id INTEGER NOT NULL,
        CONSTRAINT fk_songs_genres_song FOREIGN KEY (song_id) REFERENCES songs (id),
        CONSTRAINT fk_songs_genres_genre FOREIGN KEY (genre_id) REFERENCES genres (id)
    )');

    $tables = (new Connector('testing'))->listTables();

    $names = array_map(fn (BelongsToMany $rel): string => $rel->name, $tables['songs']->belongsToMany);

    expect($names)->toHaveCount(2)
        ->and(array_unique($names))->toHaveCount(2)
        ->and($names)->toContain('genres');
});

it('strips only the primary key suffix when disambiguating hasMany names', function (): void {
    DB::statement('CREATE TABLE accounts (id INTEGER PRIMARY KEY)');
    DB::statement('CREATE TABLE transfers (
        id INTEGER PRIMARY KEY,
        provider_id INTEGER NOT NULL,
        video_id INTEGER NOT NULL,
        CONSTRAINT fk_transfers_provider FOREIGN KEY (provider_id) REFERENCES accounts (id),
        CONSTRAINT fk_transfers_video FOREIGN KEY (video_id) REFERENCES accounts (id)
    )');

    $tables = (new Connector('testing'))->listTables();
    $tables['accounts']->fixRelationshipsName();

    $names = array_map(fn (HasMany $rel): string => $rel->name, $tables['accounts']->hasMany);
    sort($names);

    expect($names)->toBe(['transfersAsProvider', 'transfersAsVideo']);
});

it('names belongsToMany after the related table for a singular pivot', function (): void {
    DB::statement('CREATE TABLE posts (id INTEGER PRIMARY KEY)');
    DB::statement('CREATE TABLE tags (id INTEGER PRIMARY KEY)');
    DB::statement('CREATE TABLE post_tag (
        post_id INTEGER NOT NULL,
        tag_id INTEGER NOT NULL,
        CONSTRAINT fk_post_tag_post FOREIGN KEY (post_id) REFERENCES posts (id),
        CONSTRAINT fk_post_tag_tag FOREIGN KEY (tag_id) REFERENCES tags (id)
    )');

    $tables = (new Connector('testing'))->listTables();

    expect(array_map(fn (BelongsToMany $rel): string => $rel->name, $tables['posts']->belongsToMany))->toBe(['tags'])
        ->and(array_map(fn (BelongsToMany $rel): string => $rel->name, $tables['tags']->belongsToMany))->toBe(['posts']);
});

it('strips the pivot name from belongsToMany names only when it prefixes the related table', function (): void {
    DB::statement('CREATE TABLE users (id INTEGER PRIMARY KEY)');
    DB::statement('CREATE TABLE team_members (id INTEGER PRIMARY KEY)');
    DB::statement('CREATE TABLE team (
        user_id INTEGER NOT NULL,
        team_member_id INTEGER NOT NULL,
        CONSTRAINT fk_team_user FOREIGN KEY (user_id) REFERENCES users (id),
        CONSTRAINT fk_team_team_member FOREIGN KEY (team_member_id) REFERENCES team_members (id)
    )');

    $tables = (new Connector('testing'))->listTables();

    expect(array_map(fn (BelongsToMany $rel): string => $rel->name, $tables['users']->belongsToMany))->toBe(['teamMembers']);
});

it('keeps the pivot name inside the related table name in belongsToMany names', function (): void {
    DB::statement('CREATE TABLE voters (id INTEGER PRIMARY KEY)');
    DB::statement('CREATE TABLE poll_vote_options (id INTEGER PRIMARY KEY)');
    DB::statement('CREATE TABLE vote (
        voter_id INTEGER NOT NULL,
        poll_vote_option_id INTEGER NOT NULL,
        CONSTRAINT fk_vote_voter FOREIGN KEY (voter_id) REFERENCES voters (id),
        CONSTRAINT fk_vote_poll_vote_option FOREIGN KEY (poll_vote_option_id) REFERENCES poll_vote_options (id)
    )');

    $tables = (new Connector('testing'))->listTables();

    expect(array_map(fn (BelongsToMany $rel): string => $rel->name, $tables['voters']->belongsToMany))->toBe(['votePollVoteOptions']);
});

it('names belongsToMany after the related table for a plural pivot', function (): void {
    DB::statement('CREATE TABLE authors (id INTEGER PRIMARY KEY)');
    DB::statement('CREATE TABLE books (id INTEGER PRIMARY KEY)');
    DB::statement('CREATE TABLE authors_books (
        author_id INTEGER NOT NULL,
        book_id INTEGER NOT NULL,
        CONSTRAINT fk_authors_books_author FOREIGN KEY (author_id) REFERENCES authors (id),
        CONSTRAINT fk_authors_books_book FOREIGN KEY (book_id) REFERENCES books (id)
    )');

    $tables = (new Connector('testing'))->listTables();

    expect(array_map(fn (BelongsToMany $rel): string => $rel->name, $tables['authors']->belongsToMany))->toBe(['books'])
        ->and(array_map(fn (BelongsToMany $rel): string => $rel->name, $tables['books']->belongsToMany))->toBe(['authors']);
});
