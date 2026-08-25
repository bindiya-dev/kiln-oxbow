<?php
/** create/open an SQLite database using SQLite3
 * enable WAL mode
 * create the required tables
 * provide access to the database for later operations
 */

declare(strict_types=1);

namespace Kiln;

use SQLite3;

final class Storage
{
    private SQLite3 $db;

    public function __construct(string $databasePath)
    {
        $this->db = new SQLite3($databasePath);
        $this->db->exec('PRAGMA foreign_keys = ON');
         $this->createSchema();
    }

    private function createSchema(): void
    {

        $this->db->exec('CREATE TABLE IF NOT EXISTS oxbows (id INTEGER PRIMARY KEY AUTOINCREMENT,
        order_id TEXT NOT NULL, priority TEXT NOT NULL, created_at INTEGER  NOT NULL) SQL;');

        $this->db->exec('CREATE TABLE IF NOT EXISTS oxbow_items 
        (oxbow_id INTEGER NOT NULL PRIMARY KEY,  sku TEXT NOT NULL, quantity INTEGER NOT NULL,
        splice_order INTEGER NOT NULL, 
        FORIGN KEY (oxbow_id) REFERENCES oxbows(id) on DELETE CASCADE) SQL; ');

        $this->db->exec('CREATE TABLE IF NOT EXISTS events 
        (id INTEGER PRIMARY KEY AUTOINCREMENT, type TEXT NOT NULL, timestamp INTEGER NOT NULL, payload TEXT NOT NULL ) SQL; ');
    }

    public function connection(): SQLite3
    {
        return $this->db;
    }
}