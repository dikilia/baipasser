<?php
/**
 * Database Service
 * Handles all database operations (insert, find, update, delete)
 */

class Database {
    private $records = [];
    private $idCounter = 1;

    /**
     * Insert a new record into the database
     */
    public function insert($table, $data) {
        $id = "{$table}_{$this->idCounter}";
        $this->idCounter++;

        $record = array_merge($data, ['id' => $id]);
        $this->records[$id] = $record;

        error_log("[DB] Inserted record with id: $id");

        return $record;
    }

    /**
     * Find a record by ID
     */
    public function findById($table, $id) {
        error_log("[DB] Retrieved record with id: $id");
        
        return $this->records[$id] ?? null;
    }

    /**
     * Find all records
     */
    public function findAll($table) {
        $records = array_values($this->records);
        error_log("[DB] Retrieved " . count($records) . " records from table: $table");
        
        return $records;
    }

    /**
     * Update a record
     */
    public function update($table, $id, $data) {
        if (!isset($this->records[$id])) {
            return null;
        }

        $this->records[$id] = array_merge($this->records[$id], $data);
        error_log("[DB] Updated record with id: $id");

        return $this->records[$id];
    }

    /**
     * Delete a record
     */
    public function delete($table, $id) {
        if (isset($this->records[$id])) {
            unset($this->records[$id]);
            error_log("[DB] Deleted record with id: $id");
            return true;
        }

        return false;
    }
}
?>
