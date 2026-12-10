
-- ============================================================
-- MORAD MIS - DATABASE SCHEMA
-- Compatible with MySQL 8+ and MariaDB
-- Character Set: utf8mb4
-- Main Currency: AFN
-- ============================================================

CREATE DATABASE IF NOT EXISTS morad_mis
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE morad_mis;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================
-- 1. ROLES AND PERMISSIONS
-- ============================================================

CREATE TABLE IF NOT EXISTS roles (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    display_name VARCHAR(100) NOT NULL,
    description TEXT NULL,
    is_system BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS permissions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    display_name VARCHAR(150) NOT NULL,
    module VARCHAR(80) NOT NULL,
    description TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS role_permissions (
    role_id BIGINT UNSIGNED NOT NULL,
    permission_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (role_id, permission_id),

    CONSTRAINT fk_role_permissions_role
        FOREIGN KEY (role_id) REFERENCES roles(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_role_permissions_permission
        FOREIGN KEY (permission_id) REFERENCES permissions(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 2. USERS
-- ============================================================

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_id BIGINT UNSIGNED NOT NULL,

    username VARCHAR(80) NOT NULL UNIQUE,
    email VARCHAR(150) NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,

    status ENUM('active', 'inactive', 'suspended')
        NOT NULL DEFAULT 'active',

    last_login_at DATETIME NULL,
    password_changed_at DATETIME NULL,

    created_by BIGINT UNSIGNED NULL,
    updated_by BIGINT UNSIGNED NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_users_role (role_id),
    INDEX idx_users_status (status),

    CONSTRAINT fk_users_role
        FOREIGN KEY (role_id) REFERENCES roles(id),

    CONSTRAINT fk_users_created_by
        FOREIGN KEY (created_by) REFERENCES users(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_users_updated_by
        FOREIGN KEY (updated_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- 3. EMPLOYEES
-- ============================================================

CREATE TABLE IF NOT EXISTS employees (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL UNIQUE,

    employee_code VARCHAR(50) NOT NULL UNIQUE,

    full_name VARCHAR(150) NOT NULL,
    father_name VARCHAR(150) NULL,
    national_id VARCHAR(100) NULL,

    photo VARCHAR(255) NULL,

    phone VARCHAR(30) NOT NULL,
    whatsapp VARCHAR(30) NULL,

    facebook_page_name VARCHAR(150) NULL,
    facebook_page_url VARCHAR(255) NULL,

    address TEXT NULL,

    employment_status ENUM(
        'active',
        'inactive',
        'suspended',
        'terminated'
    ) NOT NULL DEFAULT 'active',

    description TEXT NULL,

    created_by BIGINT UNSIGNED NULL,
    updated_by BIGINT UNSIGNED NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_employees_name (full_name),
    INDEX idx_employees_status (employment_status),

    CONSTRAINT fk_employees_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_employees_created_by
        FOREIGN KEY (created_by) REFERENCES users(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_employees_updated_by
        FOREIGN KEY (updated_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS employee_contracts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_id BIGINT UNSIGNED NOT NULL,

    contract_start_date DATE NOT NULL,
    contract_end_date DATE NULL,

    base_monthly_salary DECIMAL(15,2) NOT NULL DEFAULT 0,
    currency_code VARCHAR(10) NOT NULL DEFAULT 'AFN',

    status ENUM('active', 'expired', 'terminated')
        NOT NULL DEFAULT 'active',

    document_path VARCHAR(255) NULL,
    description TEXT NULL,

    created_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_contract_employee (employee_id),
    INDEX idx_contract_dates (contract_start_date, contract_end_date),

    CONSTRAINT fk_contract_employee
        FOREIGN KEY (employee_id) REFERENCES employees(id),

    CONSTRAINT fk_contract_created_by
        FOREIGN KEY (created_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- Employees can have monthly salary, fixed commission,
-- percentage commission, or a combination.

CREATE TABLE IF NOT EXISTS employee_salary_settings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_id BIGINT UNSIGNED NOT NULL,

    salary_type ENUM(
        'monthly',
        'commission',
        'percentage_profit',
        'combined'
    ) NOT NULL DEFAULT 'monthly',

    monthly_salary DECIMAL(15,2) NOT NULL DEFAULT 0,
    fixed_per_order DECIMAL(15,2) NOT NULL DEFAULT 0,
    profit_percentage DECIMAL(8,2) NOT NULL DEFAULT 0,

    effective_from DATE NOT NULL,
    effective_until DATE NULL,

    is_active BOOLEAN NOT NULL DEFAULT TRUE,

    created_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_salary_employee (employee_id),

    CONSTRAINT fk_salary_employee
        FOREIGN KEY (employee_id) REFERENCES employees(id),

    CONSTRAINT fk_salary_created_by
        FOREIGN KEY (created_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- 4. PRODUCT CATEGORIES AND PRODUCTS
-- ============================================================

CREATE TABLE IF NOT EXISTS product_categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    parent_id BIGINT UNSIGNED NULL,

    name VARCHAR(150) NOT NULL,
    name_fa VARCHAR(150) NULL,
    name_ps VARCHAR(150) NULL,

    description TEXT NULL,
    image VARCHAR(255) NULL,

    status ENUM('active', 'inactive')
        NOT NULL DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_category_parent (parent_id),

    CONSTRAINT fk_category_parent
        FOREIGN KEY (parent_id) REFERENCES product_categories(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id BIGINT UNSIGNED NULL,

    sku VARCHAR(80) NOT NULL UNIQUE,

    name VARCHAR(200) NOT NULL,
    name_fa VARCHAR(200) NULL,
    name_ps VARCHAR(200) NULL,

    product_type VARCHAR(100) NULL,

    description TEXT NULL,
    description_fa TEXT NULL,
    description_ps TEXT NULL,

    real_price DECIMAL(15,2) NOT NULL DEFAULT 0,
    sale_price DECIMAL(15,2) NOT NULL DEFAULT 0,

    currency_code VARCHAR(10) NOT NULL DEFAULT 'AFN',

    quantity DECIMAL(15,3) NOT NULL DEFAULT 0,
    stock_alert_amount DECIMAL(15,3) NOT NULL DEFAULT 5,

    size_weight VARCHAR(100) NULL,
    use_for TEXT NULL,

    status ENUM('active', 'inactive', 'discontinued')
        NOT NULL DEFAULT 'active',

    created_by BIGINT UNSIGNED NULL,
    updated_by BIGINT UNSIGNED NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_product_name (name),
    INDEX idx_product_category (category_id),
    INDEX idx_product_status (status),

    CONSTRAINT fk_product_category
        FOREIGN KEY (category_id) REFERENCES product_categories(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_product_created_by
        FOREIGN KEY (created_by) REFERENCES users(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_product_updated_by
        FOREIGN KEY (updated_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS product_images (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT UNSIGNED NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_primary BOOLEAN NOT NULL DEFAULT FALSE,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_product_images (product_id),

    CONSTRAINT fk_product_images_product
        FOREIGN KEY (product_id) REFERENCES products(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 5. AFGHANISTAN LOCATIONS
-- ============================================================

CREATE TABLE IF NOT EXISTS provinces (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    name_fa VARCHAR(120) NULL,
    name_ps VARCHAR(120) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS districts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    province_id BIGINT UNSIGNED NOT NULL,

    name VARCHAR(120) NOT NULL,
    name_fa VARCHAR(120) NULL,
    name_ps VARCHAR(120) NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_district_province (province_id),

    CONSTRAINT fk_district_province
        FOREIGN KEY (province_id) REFERENCES provinces(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 6. CUSTOMERS
-- ============================================================

CREATE TABLE IF NOT EXISTS customers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    full_name VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    whatsapp VARCHAR(30) NULL,

    province_id BIGINT UNSIGNED NULL,
    district_id BIGINT UNSIGNED NULL,

    address TEXT NULL,
    description TEXT NULL,

    created_by BIGINT UNSIGNED NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_customer_name (full_name),
    INDEX idx_customer_phone (phone),
    INDEX idx_customer_province (province_id),

    CONSTRAINT fk_customer_province
        FOREIGN KEY (province_id) REFERENCES provinces(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_customer_district
        FOREIGN KEY (district_id) REFERENCES districts(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_customer_created_by
        FOREIGN KEY (created_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- 7. WAREHOUSE AND INVENTORY
-- ============================================================

CREATE TABLE IF NOT EXISTS warehouses (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(150) NOT NULL,
    address TEXT NULL,
    description TEXT NULL,

    is_default BOOLEAN NOT NULL DEFAULT FALSE,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS inventory_balances (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    warehouse_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,

    quantity DECIMAL(15,3) NOT NULL DEFAULT 0,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY unique_warehouse_product (warehouse_id, product_id),

    CONSTRAINT fk_inventory_warehouse
        FOREIGN KEY (warehouse_id) REFERENCES warehouses(id),

    CONSTRAINT fk_inventory_product
        FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS stock_transactions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    warehouse_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,

    transaction_type ENUM(
        'opening',
        'purchase',
        'sale',
        'sale_reversal',
        'return',
        'return_reversal',
        'adjustment',
        'damaged',
        'transfer_in',
        'transfer_out'
    ) NOT NULL,

    quantity DECIMAL(15,3) NOT NULL,
    reference_type VARCHAR(50) NULL,
    reference_id BIGINT UNSIGNED NULL,

    notes TEXT NULL,

    created_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_stock_product (product_id),
    INDEX idx_stock_reference (reference_type, reference_id),
    INDEX idx_stock_date (created_at),

    CONSTRAINT fk_stock_warehouse
        FOREIGN KEY (warehouse_id) REFERENCES warehouses(id),

    CONSTRAINT fk_stock_product
        FOREIGN KEY (product_id) REFERENCES products(id),

    CONSTRAINT fk_stock_created_by
        FOREIGN KEY (created_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- 8. DELIVERY COMPANIES AND RATES
-- ============================================================

CREATE TABLE IF NOT EXISTS delivery_companies (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(150) NOT NULL,
    contact_person VARCHAR(150) NULL,
    phone VARCHAR(30) NULL,
    whatsapp VARCHAR(30) NULL,
    address TEXT NULL,

    status ENUM('active', 'inactive')
        NOT NULL DEFAULT 'active',

    description TEXT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS delivery_company_rates (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    delivery_company_id BIGINT UNSIGNED NOT NULL,
    province_id BIGINT UNSIGNED NOT NULL,

    delivery_cost DECIMAL(15,2) NOT NULL DEFAULT 0,
    currency_code VARCHAR(10) NOT NULL DEFAULT 'AFN',

    effective_from DATE NULL,
    effective_until DATE NULL,

    is_active BOOLEAN NOT NULL DEFAULT TRUE,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_delivery_rate_province (province_id),

    CONSTRAINT fk_rate_company
        FOREIGN KEY (delivery_company_id)
        REFERENCES delivery_companies(id),

    CONSTRAINT fk_rate_province
        FOREIGN KEY (province_id) REFERENCES provinces(id)
) ENGINE=InnoDB;

-- ============================================================
-- 9. ORDERS
-- ============================================================

CREATE TABLE IF NOT EXISTS orders (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    order_number VARCHAR(50) NOT NULL UNIQUE,

    customer_id BIGINT UNSIGNED NOT NULL,
    employee_id BIGINT UNSIGNED NOT NULL,

    order_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    status ENUM(
        'pending_review',
        'confirmed',
        'preparing',
        'dispatched',
        'in_transit',
        'delivered',
        'completed',
        'cancelled',
        'return_requested',
        'returned'
    ) NOT NULL DEFAULT 'pending_review',

    subtotal DECIMAL(15,2) NOT NULL DEFAULT 0,
    discount_amount DECIMAL(15,2) NOT NULL DEFAULT 0,
    total_amount DECIMAL(15,2) NOT NULL DEFAULT 0,

    currency_code VARCHAR(10) NOT NULL DEFAULT 'AFN',

    delivery_cost DECIMAL(15,2) NOT NULL DEFAULT 0,
    delivery_customer_charge DECIMAL(15,2) NOT NULL DEFAULT 0,

    delivery_payer ENUM('customer', 'business', 'shared')
        NOT NULL DEFAULT 'customer',

    notes TEXT NULL,

    confirmed_at DATETIME NULL,
    completed_at DATETIME NULL,
    cancelled_at DATETIME NULL,

    created_by BIGINT UNSIGNED NULL,
    updated_by BIGINT UNSIGNED NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_order_customer (customer_id),
    INDEX idx_order_employee (employee_id),
    INDEX idx_order_status (status),
    INDEX idx_order_date (order_date),

    CONSTRAINT fk_order_customer
        FOREIGN KEY (customer_id) REFERENCES customers(id),

    CONSTRAINT fk_order_employee
        FOREIGN KEY (employee_id) REFERENCES employees(id),

    CONSTRAINT fk_order_created_by
        FOREIGN KEY (created_by) REFERENCES users(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_order_updated_by
        FOREIGN KEY (updated_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    order_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,

    product_name VARCHAR(200) NOT NULL,
    sku VARCHAR(80) NULL,

    quantity DECIMAL(15,3) NOT NULL,
    unit_price DECIMAL(15,2) NOT NULL,
    unit_cost DECIMAL(15,2) NOT NULL DEFAULT 0,

    discount_amount DECIMAL(15,2) NOT NULL DEFAULT 0,
    line_total DECIMAL(15,2) NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_order_items_order (order_id),
    INDEX idx_order_items_product (product_id),

    CONSTRAINT fk_order_item_order
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_order_item_product
        FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_status_history (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    order_id BIGINT UNSIGNED NOT NULL,

    old_status VARCHAR(50) NULL,
    new_status VARCHAR(50) NOT NULL,

    notes TEXT NULL,

    changed_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_order_history (order_id),

    CONSTRAINT fk_order_history_order
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_order_history_user
        FOREIGN KEY (changed_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- 10. ORDER PAYMENTS AND RETURNS
-- ============================================================

CREATE TABLE IF NOT EXISTS payments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    order_id BIGINT UNSIGNED NOT NULL,

    payment_type ENUM('customer_payment', 'refund')
        NOT NULL DEFAULT 'customer_payment',

    amount DECIMAL(15,2) NOT NULL,
    currency_code VARCHAR(10) NOT NULL DEFAULT 'AFN',

    payment_method ENUM(
        'cash',
        'bank_transfer',
        'mobile_money',
        'other'
    ) NOT NULL DEFAULT 'cash',

    reference_number VARCHAR(100) NULL,
    notes TEXT NULL,

    received_by BIGINT UNSIGNED NULL,
    payment_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_payment_order (order_id),
    INDEX idx_payment_date (payment_date),

    CONSTRAINT fk_payment_order
        FOREIGN KEY (order_id) REFERENCES orders(id),

    CONSTRAINT fk_payment_user
        FOREIGN KEY (received_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_returns (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    order_id BIGINT UNSIGNED NOT NULL,

    return_number VARCHAR(50) NOT NULL UNIQUE,

    reason TEXT NULL,

    status ENUM(
        'requested',
        'approved',
        'rejected',
        'received',
        'inspected',
        'completed'
    ) NOT NULL DEFAULT 'requested',

    refund_amount DECIMAL(15,2) NOT NULL DEFAULT 0,

    requested_by BIGINT UNSIGNED NULL,
    inspected_by BIGINT UNSIGNED NULL,

    requested_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    completed_at DATETIME NULL,

    INDEX idx_return_order (order_id),
    INDEX idx_return_status (status),

    CONSTRAINT fk_return_order
        FOREIGN KEY (order_id) REFERENCES orders(id),

    CONSTRAINT fk_return_requested_by
        FOREIGN KEY (requested_by) REFERENCES users(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_return_inspected_by
        FOREIGN KEY (inspected_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_return_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    return_id BIGINT UNSIGNED NOT NULL,
    order_item_id BIGINT UNSIGNED NOT NULL,

    quantity DECIMAL(15,3) NOT NULL,
    condition_status ENUM(
        'resalable',
        'damaged',
        'unusable'
    ) NOT NULL DEFAULT 'resalable',

    refund_amount DECIMAL(15,2) NOT NULL DEFAULT 0,

    notes TEXT NULL,

    CONSTRAINT fk_return_item_return
        FOREIGN KEY (return_id) REFERENCES order_returns(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_return_item_order_item
        FOREIGN KEY (order_item_id) REFERENCES order_items(id)
) ENGINE=InnoDB;

-- ============================================================
-- 11. ORDER DELIVERY AND COMPANY REPORTS
-- ============================================================

CREATE TABLE IF NOT EXISTS order_deliveries (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    order_id BIGINT UNSIGNED NOT NULL,
    delivery_company_id BIGINT UNSIGNED NOT NULL,

    province_id BIGINT UNSIGNED NULL,
    district_id BIGINT UNSIGNED NULL,

    tracking_number VARCHAR(100) NULL,

    actual_delivery_cost DECIMAL(15,2) NOT NULL DEFAULT 0,
    customer_delivery_charge DECIMAL(15,2) NOT NULL DEFAULT 0,

    delivery_status ENUM(
        'pending',
        'submitted_to_company',
        'in_transit',
        'delivered',
        'not_delivered',
        'returned'
    ) NOT NULL DEFAULT 'pending',

    sent_to_company_at DATETIME NULL,
    delivered_at DATETIME NULL,

    notes TEXT NULL,

    created_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_order_delivery_order (order_id),
    INDEX idx_order_delivery_status (delivery_status),

    CONSTRAINT fk_order_delivery_order
        FOREIGN KEY (order_id) REFERENCES orders(id),

    CONSTRAINT fk_order_delivery_company
        FOREIGN KEY (delivery_company_id)
        REFERENCES delivery_companies(id),

    CONSTRAINT fk_order_delivery_province
        FOREIGN KEY (province_id) REFERENCES provinces(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_order_delivery_district
        FOREIGN KEY (district_id) REFERENCES districts(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_order_delivery_created_by
        FOREIGN KEY (created_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- Each company report is stored as a new record.
-- Previous reports should not be overwritten.

CREATE TABLE IF NOT EXISTS delivery_status_updates (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    order_delivery_id BIGINT UNSIGNED NOT NULL,

    reported_status ENUM(
        'submitted',
        'in_transit',
        'delivered',
        'not_delivered',
        'returned'
    ) NOT NULL,

    company_reference VARCHAR(100) NULL,
    report_notes TEXT NULL,
    report_date DATETIME NULL,

    recorded_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_delivery_updates (order_delivery_id),

    CONSTRAINT fk_delivery_update_delivery
        FOREIGN KEY (order_delivery_id)
        REFERENCES order_deliveries(id),

    CONSTRAINT fk_delivery_update_user
        FOREIGN KEY (recorded_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- 12. COMMISSIONS AND PAYROLL
-- ============================================================

CREATE TABLE IF NOT EXISTS commission_records (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    employee_id BIGINT UNSIGNED NOT NULL,
    order_id BIGINT UNSIGNED NOT NULL,

    commission_type ENUM(
        'fixed_per_order',
        'percentage_profit'
    ) NOT NULL,

    calculation_base DECIMAL(15,2) NOT NULL DEFAULT 0,
    percentage DECIMAL(8,2) NOT NULL DEFAULT 0,
    commission_amount DECIMAL(15,2) NOT NULL DEFAULT 0,

    status ENUM('pending', 'approved', 'paid', 'cancelled')
        NOT NULL DEFAULT 'pending',

    calculated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    approved_by BIGINT UNSIGNED NULL,

    UNIQUE KEY unique_order_commission (
        employee_id,
        order_id,
        commission_type
    ),

    INDEX idx_commission_status (status),

    CONSTRAINT fk_commission_employee
        FOREIGN KEY (employee_id) REFERENCES employees(id),

    CONSTRAINT fk_commission_order
        FOREIGN KEY (order_id) REFERENCES orders(id),

    CONSTRAINT fk_commission_approved_by
        FOREIGN KEY (approved_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS payroll_periods (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    period_name VARCHAR(100) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,

    status ENUM('draft', 'approved', 'paid', 'closed')
        NOT NULL DEFAULT 'draft',

    created_by BIGINT UNSIGNED NULL,
    approved_by BIGINT UNSIGNED NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY unique_payroll_period (start_date, end_date),

    CONSTRAINT fk_payroll_period_created_by
        FOREIGN KEY (created_by) REFERENCES users(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_payroll_period_approved_by
        FOREIGN KEY (approved_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS payroll_records (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    payroll_period_id BIGINT UNSIGNED NOT NULL,
    employee_id BIGINT UNSIGNED NOT NULL,

    base_salary DECIMAL(15,2) NOT NULL DEFAULT 0,
    fixed_commission DECIMAL(15,2) NOT NULL DEFAULT 0,
    percentage_commission DECIMAL(15,2) NOT NULL DEFAULT 0,
    bonuses DECIMAL(15,2) NOT NULL DEFAULT 0,
    deductions DECIMAL(15,2) NOT NULL DEFAULT 0,

    net_salary DECIMAL(15,2) NOT NULL DEFAULT 0,
    currency_code VARCHAR(10) NOT NULL DEFAULT 'AFN',

    status ENUM('pending', 'approved', 'paid')
        NOT NULL DEFAULT 'pending',

    paid_at DATETIME NULL,
    notes TEXT NULL,

    UNIQUE KEY unique_employee_payroll (
        payroll_period_id,
        employee_id
    ),

    CONSTRAINT fk_payroll_record_period
        FOREIGN KEY (payroll_period_id) REFERENCES payroll_periods(id),

    CONSTRAINT fk_payroll_record_employee
        FOREIGN KEY (employee_id) REFERENCES employees(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS payroll_adjustments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    payroll_record_id BIGINT UNSIGNED NOT NULL,

    adjustment_type ENUM('bonus', 'deduction') NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    reason TEXT NOT NULL,

    created_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_adjustment_payroll
        FOREIGN KEY (payroll_record_id) REFERENCES payroll_records(id),

    CONSTRAINT fk_adjustment_user
        FOREIGN KEY (created_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- 13. FACEBOOK, WHATSAPP AND SPONSORSHIP
-- ============================================================

CREATE TABLE IF NOT EXISTS facebook_pages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    employee_id BIGINT UNSIGNED NOT NULL,

    page_name VARCHAR(150) NOT NULL,
    page_url VARCHAR(255) NULL,

    status ENUM('active', 'inactive')
        NOT NULL DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_facebook_employee
        FOREIGN KEY (employee_id) REFERENCES employees(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS business_whatsapp_accounts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    employee_id BIGINT UNSIGNED NOT NULL,

    account_name VARCHAR(150) NULL,
    phone_number VARCHAR(30) NOT NULL,

    status ENUM('active', 'inactive')
        NOT NULL DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_whatsapp_employee
        FOREIGN KEY (employee_id) REFERENCES employees(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sponsorship_campaigns (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    campaign_name VARCHAR(200) NOT NULL,

    employee_id BIGINT UNSIGNED NOT NULL,
    facebook_page_id BIGINT UNSIGNED NULL,
    whatsapp_account_id BIGINT UNSIGNED NULL,

    campaign_start DATE NULL,
    campaign_end DATE NULL,

    budget DECIMAL(15,2) NOT NULL DEFAULT 0,
    currency_code VARCHAR(10) NOT NULL DEFAULT 'AFN',

    status ENUM('planned', 'active', 'paused', 'completed', 'cancelled')
        NOT NULL DEFAULT 'planned',

    description TEXT NULL,

    created_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_campaign_employee (employee_id),
    INDEX idx_campaign_status (status),

    CONSTRAINT fk_campaign_employee
        FOREIGN KEY (employee_id) REFERENCES employees(id),

    CONSTRAINT fk_campaign_facebook
        FOREIGN KEY (facebook_page_id) REFERENCES facebook_pages(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_campaign_whatsapp
        FOREIGN KEY (whatsapp_account_id)
        REFERENCES business_whatsapp_accounts(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_campaign_created_by
        FOREIGN KEY (created_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sponsorship_products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    campaign_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY unique_campaign_product (campaign_id, product_id),

    CONSTRAINT fk_sponsorship_product_campaign
        FOREIGN KEY (campaign_id) REFERENCES sponsorship_campaigns(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_sponsorship_product_product
        FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sponsorship_expenses (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    campaign_id BIGINT UNSIGNED NOT NULL,

    expense_title VARCHAR(200) NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    currency_code VARCHAR(10) NOT NULL DEFAULT 'AFN',

    expense_date DATE NOT NULL,
    description TEXT NULL,
    receipt_path VARCHAR(255) NULL,

    created_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_sponsorship_expense_campaign (campaign_id),

    CONSTRAINT fk_sponsorship_expense_campaign
        FOREIGN KEY (campaign_id) REFERENCES sponsorship_campaigns(id),

    CONSTRAINT fk_sponsorship_expense_user
        FOREIGN KEY (created_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_campaign_attributions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    order_id BIGINT UNSIGNED NOT NULL,
    campaign_id BIGINT UNSIGNED NOT NULL,

    attribution_percentage DECIMAL(8,2) NOT NULL DEFAULT 100,
    attributed_revenue DECIMAL(15,2) NOT NULL DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY unique_order_campaign (order_id, campaign_id),

    CONSTRAINT fk_attribution_order
        FOREIGN KEY (order_id) REFERENCES orders(id),

    CONSTRAINT fk_attribution_campaign
        FOREIGN KEY (campaign_id) REFERENCES sponsorship_campaigns(id)
) ENGINE=InnoDB;

-- ============================================================
-- 14. GENERAL BUSINESS EXPENSES
-- ============================================================

CREATE TABLE IF NOT EXISTS expense_categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(150) NOT NULL UNIQUE,
    description TEXT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS expenses (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    category_id BIGINT UNSIGNED NULL,

    title VARCHAR(200) NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    currency_code VARCHAR(10) NOT NULL DEFAULT 'AFN',

    expense_date DATE NOT NULL,

    description TEXT NULL,
    receipt_path VARCHAR(255) NULL,

    created_by BIGINT UNSIGNED NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_expense_date (expense_date),

    CONSTRAINT fk_expense_category
        FOREIGN KEY (category_id) REFERENCES expense_categories(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_expense_user
        FOREIGN KEY (created_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- 15. CURRENCIES AND EXCHANGE RATES
-- ============================================================

CREATE TABLE IF NOT EXISTS currencies (
    code VARCHAR(10) PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    symbol VARCHAR(10) NOT NULL,
    is_default BOOLEAN NOT NULL DEFAULT FALSE,
    is_active BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS exchange_rates (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    from_currency VARCHAR(10) NOT NULL,
    to_currency VARCHAR(10) NOT NULL,

    exchange_rate DECIMAL(18,6) NOT NULL,
    effective_date DATE NOT NULL,

    created_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_exchange_date (effective_date),

    CONSTRAINT fk_exchange_from
        FOREIGN KEY (from_currency) REFERENCES currencies(code),

    CONSTRAINT fk_exchange_to
        FOREIGN KEY (to_currency) REFERENCES currencies(code),

    CONSTRAINT fk_exchange_user
        FOREIGN KEY (created_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- 16. NOTIFICATIONS
-- ============================================================

CREATE TABLE IF NOT EXISTS notifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id BIGINT UNSIGNED NOT NULL,

    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,

    notification_type VARCHAR(80) NULL,
    reference_type VARCHAR(80) NULL,
    reference_id BIGINT UNSIGNED NULL,

    is_read BOOLEAN NOT NULL DEFAULT FALSE,
    read_at DATETIME NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_notification_user_read (user_id, is_read),

    CONSTRAINT fk_notification_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 17. AUDIT LOGS
-- ============================================================

CREATE TABLE IF NOT EXISTS activity_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id BIGINT UNSIGNED NULL,

    action VARCHAR(100) NOT NULL,
    module VARCHAR(100) NOT NULL,

    reference_type VARCHAR(100) NULL,
    reference_id BIGINT UNSIGNED NULL,

    old_values LONGTEXT NULL,
    new_values LONGTEXT NULL,

    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_activity_user (user_id),
    INDEX idx_activity_module (module),
    INDEX idx_activity_date (created_at),

    CONSTRAINT fk_activity_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- 18. SYSTEM SETTINGS
-- ============================================================

CREATE TABLE IF NOT EXISTS system_settings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    setting_key VARCHAR(150) NOT NULL UNIQUE,
    setting_value LONGTEXT NULL,

    setting_group VARCHAR(100) NOT NULL DEFAULT 'general',
    description TEXT NULL,

    updated_by BIGINT UNSIGNED NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_setting_user
        FOREIGN KEY (updated_by) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- 19. DEFAULT ROLES
-- ============================================================

INSERT IGNORE INTO roles
    (name, display_name, description, is_system)
VALUES
    ('super_admin', 'Super Admin', 'Full system access', TRUE),
    ('admin', 'Admin', 'Administrative access', TRUE),
    ('manager', 'Manager', 'Operational and employee management', TRUE),
    ('employee', 'Employee', 'Order and assigned operational access', TRUE);

-- ============================================================
-- 20. DEFAULT CURRENCIES
-- ============================================================

INSERT IGNORE INTO currencies
    (code, name, symbol, is_default, is_active)
VALUES
    ('AFN', 'Afghan Afghani', '؋', TRUE, TRUE),
    ('USD', 'United States Dollar', '$', FALSE, TRUE);

-- ============================================================
-- 21. DEFAULT WAREHOUSE
-- ============================================================

INSERT INTO warehouses (name, address, is_default, status)
SELECT 'Main Warehouse', 'Main inventory location', TRUE, 'active'
WHERE NOT EXISTS (
    SELECT 1 FROM warehouses WHERE is_default = TRUE
);

-- ============================================================
-- 22. DEFAULT EXPENSE CATEGORIES
-- ============================================================

INSERT IGNORE INTO expense_categories (name, description)
VALUES
    ('Office Expenses', 'General office expenses'),
    ('Transportation', 'Transportation and travel costs'),
    ('Marketing', 'Marketing and advertising expenses'),
    ('Utilities', 'Electricity, internet and utilities'),
    ('Other', 'Other business expenses');

-- ============================================================
-- 23. DEFAULT SYSTEM SETTINGS
-- ============================================================

INSERT IGNORE INTO system_settings
    (setting_key, setting_value, setting_group, description)
VALUES
    ('app_name', 'Morad MIS', 'general', 'Application name'),
    ('default_currency', 'AFN', 'currency', 'Default business currency'),
    ('default_language', 'en', 'localization', 'Default application language'),
    ('timezone', 'Asia/Kabul', 'general', 'Application timezone'),
    ('date_format', 'Y-m-d', 'localization', 'Application date format'),
    ('stock_deduction_status', 'confirmed', 'inventory',
        'Deduct inventory when an order is confirmed');

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- DATABASE CREATION COMPLETED
-- ============================================================
