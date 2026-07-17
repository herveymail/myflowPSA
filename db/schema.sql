-- FORGE CRM — MySQL schema (Perfex-style modules + MSP extensions)
SET NAMES utf8mb4;
SET foreign_key_checks = 0;

-- ---------- Staff, roles, permissions ----------
CREATE TABLE roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  permissions JSON NULL
) ENGINE=InnoDB;

CREATE TABLE staff (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role_id INT NULL,
  first_name VARCHAR(100), last_name VARCHAR(100),
  email VARCHAR(190) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  is_admin TINYINT(1) DEFAULT 0,
  active TINYINT(1) DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

-- ---------- Customers (clients) ----------
CREATE TABLE customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  company VARCHAR(190) NOT NULL,
  vat VARCHAR(50), phone VARCHAR(50), website VARCHAR(190),
  address VARCHAR(255), city VARCHAR(100), state VARCHAR(100),
  zip VARCHAR(30), country VARCHAR(100),
  status ENUM('prospect','active','inactive') DEFAULT 'active',
  contract_tier VARCHAR(100) NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  first_name VARCHAR(100), last_name VARCHAR(100),
  email VARCHAR(190), phone VARCHAR(50), title VARCHAR(100),
  is_primary TINYINT(1) DEFAULT 0,
  portal_password VARCHAR(255) NULL,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- Leads / pipeline ----------
CREATE TABLE lead_statuses (
  id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), color VARCHAR(20), position INT DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE leads (
  id INT AUTO_INCREMENT PRIMARY KEY,
  status_id INT NULL, assigned_staff INT NULL,
  name VARCHAR(190), company VARCHAR(190), email VARCHAR(190), phone VARCHAR(50),
  source VARCHAR(100), value_cents INT DEFAULT 0, seats INT NULL,
  notes TEXT, created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (status_id) REFERENCES lead_statuses(id),
  FOREIGN KEY (assigned_staff) REFERENCES staff(id)
) ENGINE=InnoDB;

-- ---------- Sales docs: proposals, estimates, invoices ----------
CREATE TABLE proposals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NULL, lead_id INT NULL,
  subject VARCHAR(190), total_cents INT DEFAULT 0,
  status ENUM('draft','sent','open','accepted','declined') DEFAULT 'draft',
  valid_until DATE NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE estimates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL, number INT,
  status ENUM('draft','sent','accepted','declined','expired') DEFAULT 'draft',
  total_cents INT DEFAULT 0, tax_rate DECIMAL(5,2) DEFAULT 0,
  expiry DATE NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customers(id)
) ENGINE=InnoDB;

CREATE TABLE invoices (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL, number INT,
  status ENUM('draft','sent','partially_paid','paid','overdue','void') DEFAULT 'draft',
  tax_rate DECIMAL(5,2) DEFAULT 0,
  issued_date DATE NULL, due_date DATE NULL,
  recurring ENUM('none','monthly','quarterly','yearly') DEFAULT 'none',
  stripe_link VARCHAR(255) NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customers(id)
) ENGINE=InnoDB;

CREATE TABLE invoice_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  invoice_id INT NOT NULL,
  description VARCHAR(255), qty DECIMAL(10,2) DEFAULT 1, unit_cents INT DEFAULT 0,
  FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  invoice_id INT NOT NULL, amount_cents INT, method VARCHAR(50),
  paid_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE expenses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NULL, category VARCHAR(100), amount_cents INT,
  note VARCHAR(255), billable TINYINT(1) DEFAULT 0, spent_on DATE
) ENGINE=InnoDB;

-- ---------- Projects & tasks ----------
CREATE TABLE projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NULL, name VARCHAR(190),
  status ENUM('not_started','in_progress','on_hold','finished') DEFAULT 'not_started',
  deadline DATE NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  project_id INT NULL, ticket_id INT NULL, assigned_staff INT NULL,
  title VARCHAR(190), status ENUM('todo','in_progress','review','done') DEFAULT 'todo',
  priority ENUM('low','medium','high','urgent') DEFAULT 'medium',
  due_date DATE NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- Contracts ----------
CREATE TABLE contracts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL, name VARCHAR(190),
  type ENUM('managed','co_managed','break_fix','project') DEFAULT 'managed',
  monthly_cents INT DEFAULT 0, seats INT NULL,
  starts_on DATE NULL, ends_on DATE NULL, active TINYINT(1) DEFAULT 1,
  FOREIGN KEY (customer_id) REFERENCES customers(id)
) ENGINE=InnoDB;

-- ---------- Support tickets ----------
CREATE TABLE ticket_departments (
  id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), email VARCHAR(190)
) ENGINE=InnoDB;

CREATE TABLE tickets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  number INT, customer_id INT NULL, contact_id INT NULL,
  department_id INT NULL, assigned_staff INT NULL, asset_id INT NULL,
  subject VARCHAR(190),
  status ENUM('new','open','pending','solved','closed') DEFAULT 'new',
  priority ENUM('low','medium','high','urgent') DEFAULT 'medium',
  type VARCHAR(50) DEFAULT 'Incident',
  sla_policy_id INT NULL, due_at DATETIME NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customers(id)
) ENGINE=InnoDB;

CREATE TABLE ticket_replies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_id INT NOT NULL, author_type ENUM('customer','staff') DEFAULT 'staff',
  author_name VARCHAR(150), body TEXT, internal TINYINT(1) DEFAULT 0,
  email_msg_id VARCHAR(255) NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE sla_policies (
  id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100),
  response_mins INT, resolution_mins INT
) ENGINE=InnoDB;

CREATE TABLE canned_responses (
  id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(150), body TEXT
) ENGINE=InnoDB;

CREATE TABLE time_entries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_id INT NULL, task_id INT NULL, staff_id INT NULL,
  minutes INT, note VARCHAR(255), billable TINYINT(1) DEFAULT 1,
  rate_cents INT NULL, invoiced_item_id INT NULL,
  started_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- MSP: assets / configurations ----------
CREATE TABLE assets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  name VARCHAR(190),
  type ENUM('server','workstation','laptop','network','printer','mobile','other') DEFAULT 'workstation',
  serial VARCHAR(100), os VARCHAR(100), notes TEXT,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- Knowledge base ----------
CREATE TABLE kb_articles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(190), slug VARCHAR(190), body MEDIUMTEXT,
  public TINYINT(1) DEFAULT 1, created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- Settings ----------
CREATE TABLE settings (
  name VARCHAR(120) PRIMARY KEY, value JSON NULL
) ENGINE=InnoDB;

SET foreign_key_checks = 1;

-- ===== Additional Perfex-style modules =====
SET foreign_key_checks = 0;

CREATE TABLE items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  description VARCHAR(255), long_description TEXT,
  rate_cents INT DEFAULT 0, unit VARCHAR(50) DEFAULT 'unit', tax_rate DECIMAL(5,2) DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE credit_notes (
  id INT AUTO_INCREMENT PRIMARY KEY, customer_id INT NOT NULL, number INT,
  amount_cents INT DEFAULT 0, status ENUM('open','closed','void') DEFAULT 'open',
  reason VARCHAR(255), created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customers(id)
) ENGINE=InnoDB;

CREATE TABLE payment_modes (
  id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE taxes (
  id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), rate DECIMAL(5,2)
) ENGINE=InnoDB;

CREATE TABLE lead_sources (
  id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100)
) ENGINE=InnoDB;

CREATE TABLE project_members (
  project_id INT NOT NULL, staff_id INT NOT NULL, PRIMARY KEY (project_id, staff_id)
) ENGINE=InnoDB;

CREATE TABLE milestones (
  id INT AUTO_INCREMENT PRIMARY KEY, project_id INT NOT NULL, name VARCHAR(190),
  due_date DATE NULL, position INT DEFAULT 0,
  FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE task_checklists (
  id INT AUTO_INCREMENT PRIMARY KEY, task_id INT NOT NULL, label VARCHAR(255), done TINYINT(1) DEFAULT 0,
  FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE goals (
  id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(190),
  type ENUM('income','invoiced','leads_converted','customers') DEFAULT 'income',
  target_cents BIGINT DEFAULT 0, achieved_cents BIGINT DEFAULT 0,
  start_date DATE, end_date DATE
) ENGINE=InnoDB;

CREATE TABLE announcements (
  id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(190), body TEXT,
  show_to_staff TINYINT(1) DEFAULT 1, show_to_customers TINYINT(1) DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE surveys (
  id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(190),
  sent INT DEFAULT 0, responses INT DEFAULT 0, active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE calendar_events (
  id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(190), start_at DATETIME, end_at DATETIME NULL,
  staff_id INT NULL, color VARCHAR(20) DEFAULT '#2f6fed'
) ENGINE=InnoDB;

CREATE TABLE custom_fields (
  id INT AUTO_INCREMENT PRIMARY KEY, belongs_to VARCHAR(50), name VARCHAR(120),
  type VARCHAR(30) DEFAULT 'input', options TEXT NULL, active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE activity_log (
  id INT AUTO_INCREMENT PRIMARY KEY, staff_id INT NULL, description VARCHAR(255),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

SET foreign_key_checks = 1;
