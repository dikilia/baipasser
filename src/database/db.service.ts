/**
 * Database Service
 * Handles all database operations (insert, find, update, delete)
 */

export interface DbRecord {
  id?: string;
  [key: string]: any;
}

export class Database {
  private records: Map<string, DbRecord> = new Map();
  private idCounter: number = 1;

  /**
   * Insert a new record into the database
   */
  async insert(table: string, data: DbRecord): Promise<DbRecord> {
    return new Promise((resolve) => {
      const id = `${table}_${this.idCounter++}`;
      const record = { ...data, id };
      
      // In a real application, this would interact with a database
      this.records.set(id, record);
      
      console.log(`[DB] Inserted record with id: ${id}`);
      
      // Simulate database delay
      setTimeout(() => {
        resolve(record);
      }, 100);
    });
  }

  /**
   * Find a record by ID
   */
  async findById(table: string, id: string): Promise<DbRecord | null> {
    return new Promise((resolve) => {
      setTimeout(() => {
        const record = this.records.get(id) || null;
        console.log(`[DB] Retrieved record with id: ${id}`);
        resolve(record);
      }, 50);
    });
  }

  /**
   * Find all records in a table
   */
  async findAll(table: string): Promise<DbRecord[]> {
    return new Promise((resolve) => {
      setTimeout(() => {
        const records = Array.from(this.records.values());
        console.log(`[DB] Retrieved ${records.length} records from table: ${table}`);
        resolve(records);
      }, 50);
    });
  }

  /**
   * Update a record
   */
  async update(table: string, id: string, data: Partial<DbRecord>): Promise<DbRecord | null> {
    return new Promise((resolve) => {
      setTimeout(() => {
        const record = this.records.get(id);
        if (record) {
          const updated = { ...record, ...data };
          this.records.set(id, updated);
          console.log(`[DB] Updated record with id: ${id}`);
          resolve(updated);
        } else {
          resolve(null);
        }
      }, 50);
    });
  }

  /**
   * Delete a record
   */
  async delete(table: string, id: string): Promise<boolean> {
    return new Promise((resolve) => {
      setTimeout(() => {
        const deleted = this.records.delete(id);
        console.log(`[DB] Deleted record with id: ${id}`);
        resolve(deleted);
      }, 50);
    });
  }
}
