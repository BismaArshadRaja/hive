CREATE DATABASE IF NOT EXISTS construction_management;
USE construction_management;

CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100)  NOT NULL,
    email      VARCHAR(150)  UNIQUE NOT NULL,
    password   VARCHAR(255)  NOT NULL,
    phone      VARCHAR(20)   DEFAULT NULL,
    cnic       VARCHAR(20)   DEFAULT NULL,
    city       VARCHAR(50)   DEFAULT NULL,
    role       ENUM('admin','investor') DEFAULT 'investor',
    status     ENUM('pending','approved','rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS properties (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    title          VARCHAR(150) NOT NULL,
    location       TEXT,
    total_budget   DECIMAL(15,2),
    selling_price  DECIMAL(15,2) DEFAULT NULL,
    current_status ENUM('Planning','Construction','Sold') DEFAULT 'Planning',
    description    TEXT DEFAULT NULL,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS expenses (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    property_id  INT,
    item_name    VARCHAR(150) NOT NULL,
    description  TEXT         DEFAULT NULL,
    quantity     INT          DEFAULT 1,
    unit         VARCHAR(50)  DEFAULT NULL,
    amount       DECIMAL(10,2) NOT NULL,
    expense_date DATE,
    added_by     INT,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    FOREIGN KEY (added_by)    REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS investments (
    id                   INT AUTO_INCREMENT PRIMARY KEY,
    investor_id          INT,
    property_id          INT,
    investment_amount    DECIMAL(12,2),
    profit_share_percent DECIMAL(5,2) DEFAULT 75.00,
    investment_date      DATE,
    payment_method       VARCHAR(50) DEFAULT NULL,
    notes                TEXT DEFAULT NULL,
    status               ENUM('pending','active','pending_sale','distributed','rejected') DEFAULT 'pending',
    FOREIGN KEY (investor_id) REFERENCES users(id),
    FOREIGN KEY (property_id) REFERENCES properties(id)
);

CREATE TABLE IF NOT EXISTS messages (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    name    VARCHAR(100),
    email   VARCHAR(150),
    subject VARCHAR(150) DEFAULT NULL,
    message TEXT,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS cheques (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    investor_id   INT,
    property_id   INT,
    cheque_number VARCHAR(50),
    bank_name     VARCHAR(100),
    amount        DECIMAL(12,2),
    issue_date    DATE,
    valid_until   DATE,
    status        ENUM('Active','Redeemed','Cancelled') DEFAULT 'Active',
    FOREIGN KEY (investor_id) REFERENCES users(id),
    FOREIGN KEY (property_id) REFERENCES properties(id)
);

-- Password for both accounts is: 123456
INSERT INTO users (full_name, email, password, phone, cnic, city, role, status) VALUES
(
  'Admin',
  'admin@hive.com',
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  '+92-51-1234567',
  '61101-1234567-1',
  'Islamabad',
  'admin',
  'approved'
),
(
  'Investor Ali',
  'ali@gmail.com',
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  '+92-300-1234567',
  '35202-7654321-2',
  'Lahore',
  'investor',
  'approved'
);

INSERT INTO properties (title, location, total_budget, current_status, description) VALUES
('Hive Model House 1', 'Phase 6, DHA, Lahore',   15000000, 'Construction', 'Modern 5-marla house under active construction. Structural work at 72%.'),
('Bahria Heights 3',   'Bahria Town, Islamabad',  22000000, 'Planning',     'Premium apartment block in prime Bahria Town location. Planning phase complete.');

INSERT INTO expenses (property_id, item_name, description, amount, expense_date, added_by) VALUES
(1, 'Steel & Cement', '3rd floor construction material', 420000, CURDATE(), 1),
(1, 'Labour Cost',    'Monthly labour wages',            185000, CURDATE(), 1),
(2, 'Legal Fees',     'NOC and documentation fees',       55000, CURDATE(), 1);

INSERT INTO investments (investor_id, property_id, investment_amount, investment_date, payment_method, status) VALUES
(2, 1, 3000000, CURDATE(), 'Bank Transfer', 'active');

INSERT INTO cheques (investor_id, property_id, cheque_number, bank_name, amount, issue_date, valid_until, status) VALUES
(2, 1, 'CHQ-001', 'Bank Alfalah', 3000000, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 YEAR), 'Active');