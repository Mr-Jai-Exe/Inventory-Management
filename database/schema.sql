-- Inventory Management System — SQLite schema
-- Ported from reference invsystem.sql (MySQL/MariaDB) to SQLite.
PRAGMA foreign_keys = ON;

-- Users (auth + roles)
CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  fullname VARCHAR(100),
  email VARCHAR(100),
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(20) DEFAULT 'user',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Reference data: categories (Fixed Asset / Consumable / Others)
CREATE TABLE IF NOT EXISTS category (
  category_id INTEGER PRIMARY KEY AUTOINCREMENT,
  item_type VARCHAR(20) NOT NULL CHECK (item_type IN ('Fixed Asset','Consumable','Others')),
  category_name VARCHAR(100) NOT NULL,
  min_threshold INTEGER DEFAULT 0
);

-- Master inventory
CREATE TABLE IF NOT EXISTS inventory (
  inv_id INTEGER PRIMARY KEY AUTOINCREMENT,
  name VARCHAR(150) NOT NULL,
  category_id INTEGER NOT NULL,
  quantity INTEGER NOT NULL DEFAULT 1,
  serial_number VARCHAR(100) UNIQUE,
  acquisition_date DATE NOT NULL,
  item_condition VARCHAR(20) DEFAULT 'Good' CHECK (item_condition IN ('Good','Repaired','Under Review')),
  description TEXT,
  FOREIGN KEY (category_id) REFERENCES category(category_id)
);

-- Assets assigned to departments/rooms
CREATE TABLE IF NOT EXISTS department_assets (
  dept_asset_id INTEGER PRIMARY KEY AUTOINCREMENT,
  inv_id INTEGER,
  asset_name VARCHAR(150),
  serial_number VARCHAR(100),
  department_id INTEGER,
  room_id INTEGER,
  date_assigned DATE,
  category_id INTEGER,
  status VARCHAR(20) DEFAULT 'assigned' CHECK (status IN ('assigned','disbursed')),
  disbursed_at DATETIME,
  disbursed_by INTEGER,
  FOREIGN KEY (inv_id) REFERENCES inventory(inv_id),
  FOREIGN KEY (department_id) REFERENCES departments(department_id),
  FOREIGN KEY (room_id) REFERENCES rooms(room_id),
  FOREIGN KEY (category_id) REFERENCES category(category_id),
  FOREIGN KEY (disbursed_by) REFERENCES users(id)
);

-- Admin-generated one-time codes (for registration / password reset)
CREATE TABLE IF NOT EXISTS admin_codes (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  code VARCHAR(20) NOT NULL UNIQUE,
  status VARCHAR(20) NOT NULL DEFAULT 'available' CHECK (status IN ('available','used','expired')),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  expires_at DATETIME NOT NULL,
  used_at DATETIME,
  used_by INTEGER,
  FOREIGN KEY (used_by) REFERENCES users(id)
);
CREATE INDEX IF NOT EXISTS idx_admin_codes_code ON admin_codes(code);
CREATE INDEX IF NOT EXISTS idx_admin_codes_status ON admin_codes(status);

-- Transaction history (audit log)
CREATE TABLE IF NOT EXISTS transaction_history (
  trans_id INTEGER PRIMARY KEY AUTOINCREMENT,
  inv_id INTEGER,
  item_name VARCHAR(150),
  serial_number VARCHAR(100),
  action_type VARCHAR(20) NOT NULL CHECK (action_type IN ('Received','Disbursed','Reassigned','Condemned','Serviced','Disposed')),
  quantity INTEGER DEFAULT 1,
  action_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  notes TEXT,
  user_id INTEGER,
  FOREIGN KEY (inv_id) REFERENCES inventory(inv_id),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Reference data: buildings
CREATE TABLE IF NOT EXISTS buildings (
  building_id INTEGER PRIMARY KEY AUTOINCREMENT,
  building_name VARCHAR(100) NOT NULL
);

-- Reference data: rooms
CREATE TABLE IF NOT EXISTS rooms (
  room_id INTEGER PRIMARY KEY AUTOINCREMENT,
  building_id INTEGER NOT NULL,
  floor INTEGER NOT NULL,
  room_name VARCHAR(100) NOT NULL,
  FOREIGN KEY (building_id) REFERENCES buildings(building_id) ON DELETE CASCADE
);

-- Reference data: departments
CREATE TABLE IF NOT EXISTS departments (
  department_id INTEGER PRIMARY KEY AUTOINCREMENT,
  department_name VARCHAR(100) NOT NULL
);

-- Condemned assets
CREATE TABLE IF NOT EXISTS condemned_assets (
  condemn_id INTEGER PRIMARY KEY AUTOINCREMENT,
  dept_asset_id INTEGER,
  asset_name VARCHAR(150),
  serial_number VARCHAR(100),
  department_id INTEGER,
  room_id INTEGER,
  condemn_date DATE,
  reason TEXT,
  permitted_by VARCHAR(100),
  status VARCHAR(20) DEFAULT 'Under Review' CHECK (status IN ('Under Review','Serviced','Destroyed')),
  FOREIGN KEY (dept_asset_id) REFERENCES department_assets(dept_asset_id),
  FOREIGN KEY (department_id) REFERENCES departments(department_id),
  FOREIGN KEY (room_id) REFERENCES rooms(room_id)
);

-- Indexes
CREATE INDEX IF NOT EXISTS idx_inventory_category ON inventory(category_id);
CREATE INDEX IF NOT EXISTS idx_inventory_serial ON inventory(serial_number);
CREATE INDEX IF NOT EXISTS idx_inventory_type ON inventory(category_id, item_type);
CREATE INDEX IF NOT EXISTS idx_dept_assets_department ON department_assets(department_id);
CREATE INDEX IF NOT EXISTS idx_dept_assets_room ON department_assets(room_id);
CREATE INDEX IF NOT EXISTS idx_dept_assets_inv_id ON department_assets(inv_id);
CREATE INDEX IF NOT EXISTS idx_transactions_action_date ON transaction_history(action_date);
CREATE INDEX IF NOT EXISTS idx_transactions_user ON transaction_history(user_id);
CREATE INDEX IF NOT EXISTS idx_transactions_inv_id ON transaction_history(inv_id);
CREATE INDEX IF NOT EXISTS idx_rooms_building ON rooms(building_id);
CREATE INDEX IF NOT EXISTS idx_category_item_type ON category(item_type);
