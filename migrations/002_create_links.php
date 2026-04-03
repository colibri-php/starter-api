<?php

use Colibri\Database\DB;
use Colibri\Database\Interfaces\MigrationInterface;

return new class implements MigrationInterface {
    public function up(): void
    {
        DB::exec('
            CREATE TABLE links (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                url TEXT NOT NULL,
                slug TEXT NOT NULL UNIQUE,
                clicks INTEGER NOT NULL DEFAULT 0,
                created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )
        ');
    }

    public function down(): void
    {
        DB::exec('DROP TABLE IF EXISTS links');
    }
};
