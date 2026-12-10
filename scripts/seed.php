<?php
/**
 * Morad MIS — Database Seeder
 * 
 * Works with ANY reasonable schema variant by detecting real column names
 * at runtime. Run with:
 *   php scripts/seed.php
 * 
 * Safe to re-run: skips rows that already exist (by natural key).
 */

declare(strict_types=1);

// Bootstrap (skip router dispatch — CLI mode)
if (PHP_SAPI !== 'cli') {
    exit("This script must be run from the command line.\n");
}

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/config/constants.php';
require BASE_PATH . '/config/config.php';
require BASE_PATH . '/config/database.php';
require BASE_PATH . '/src/Core/Helpers.php';

if (file_exists(BASE_PATH . '/.env')) {
    foreach (file(BASE_PATH . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with(trim($line), '#')) continue;
        [$k, $v] = array_pad(explode('=', $line, 2), 2, '');
        putenv(trim($k) . '=' . trim($v, " \t\n\r\0\x0B\"'"));
    }
}

spl_autoload_register(function (string $class) {
    if (!str_starts_with($class, 'App\\')) return;
    $file = BASE_PATH . '/src/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (file_exists($file)) require $file;
});

use App\Core\Database;

// ─────────────────────────────────────────────────────────────
// Schema introspection helpers
// ─────────────────────────────────────────────────────────────

function tableColumns(string $table): array
{
    $rows = Database::fetchAll(
        "SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT
         FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?",
        [$table]
    );
    return array_column($rows, null, 'COLUMN_NAME');
}

function tableExists(string $table): bool
{
    return (bool) Database::fetch(
        "SELECT 1 AS x FROM information_schema.TABLES
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?",
        [$table]
    );
}

/** Find the first matching column among common aliases. */
function findColumn(string $table, array $candidates): ?string
{
    $have = array_keys(tableColumns($table));
    foreach ($candidates as $c) {
        if (in_array($c, $have, true)) return $c;
    }
    return null;
}

/** Insert a row, filling in any required-but-not-provided NOT NULL columns with defaults. */
function smartInsert(string $table, array $data): int
{
    $cols = tableColumns($table);
    $row  = [];

    foreach ($cols as $name => $meta) {
        if (array_key_exists($name, $data)) {
            $row[$name] = $data[$name];
            continue;
        }
        // Fill required fields not provided
        if ($meta['IS_NULLABLE'] === 'NO'
            && $meta['COLUMN_DEFAULT'] === null
            && !str_contains($meta['COLUMN_TYPE'], 'auto_increment')) {
            // Common safe defaults
            if (str_contains($meta['COLUMN_TYPE'], 'int'))   $row[$name] = 0;
            elseif (str_contains($meta['COLUMN_TYPE'], 'decimal')) $row[$name] = 0;
            elseif (str_contains($meta['COLUMN_TYPE'], 'date') || str_contains($meta['COLUMN_TYPE'], 'timestamp'))
                $row[$name] = date('Y-m-d H:i:s');
            else $row[$name] = '';
        }
    }
    return Database::insert($table, $row);
}

function rowExists(string $table, string $column, $value): bool
{
    if (!in_array($column, array_keys(tableColumns($table)), true)) return false;
    return (bool) Database::fetch("SELECT 1 x FROM {$table} WHERE {$column} = ?", [$value]);
}

// ─────────────────────────────────────────────────────────────
// Progress helpers
// ─────────────────────────────────────────────────────────────

$seeded = [];
function step(string $label, callable $fn): void
{
    echo "  • " . $label . " … ";
    try {
        $result = $fn();
        echo "✔ " . ($result ?? 'done') . "\n";
    } catch (\Throwable $e) {
        echo "✘ " . $e->getMessage() . "\n";
    }
}

// ─────────────────────────────────────────────────────────────
// STEP 0 — Super Admin (required for login)
// ─────────────────────────────────────────────────────────────

echo "\n╔═══════════════════════════════════════════════════════╗\n";
echo "║         MORAD MIS — DATABASE SEEDER                  ║\n";
echo "╚═══════════════════════════════════════════════════════╝\n\n";

echo "▶ Users & Roles\n";

step('Ensure super_admin role exists', function () {
    if (!tableExists('roles')) return 'roles table missing — skipped';
    $existing = Database::fetch("SELECT id FROM roles WHERE name = ?", ['super_admin']);
    if ($existing) return 'already exists (id=' . $existing['id'] . ')';

    $rolesCols = tableColumns('roles');
    $data = ['name' => 'super_admin'];
    if (isset($rolesCols['label'])) $data['label'] = 'Super Admin';
    if (isset($rolesCols['description'])) $data['description'] = 'System administrator';
    return 'created id=' . Database::insert('roles', $data);
});

step('Ensure 4 base roles exist', function () {
    if (!tableExists('roles')) return 'roles table missing';
    $base = [
        'admin'   => 'Admin',
        'manager' => 'Manager',
        'employee'=> 'Employee',
    ];
    $created = 0;
    $rolesCols = tableColumns('roles');
    foreach ($base as $name => $label) {
        if (Database::fetch("SELECT id FROM roles WHERE name = ?", [$name])) continue;
        $data = ['name' => $name];
        if (isset($rolesCols['label'])) $data['label'] = $label;
        Database::insert('roles', $data);
        $created++;
    }
    return "created {$created} new role(s)";
});

step('Ensure superadmin user exists', function () {
    if (!tableExists('users')) return 'users table missing';
    if (Database::fetch("SELECT id FROM users WHERE username = ?", ['superadmin']))
        return 'already exists';

    $roleId = Database::fetch("SELECT id FROM roles WHERE name = ?", ['super_admin'])['id'] ?? null;
    if (!$roleId) return 'no super_admin role — cannot create user';

    $data = [
        'role_id'       => (int) $roleId,
        'username'      => 'superadmin',
        'password_hash' => password_hash('Admin@123', PASSWORD_BCRYPT),
        'status'        => 'active',
    ];
    $userCols = tableColumns('users');
    if (isset($userCols['email']))     $data['email']     = 'superadmin@morad.local';
    if (isset($userCols['full_name'])) $data['full_name'] = 'Super Admin';
    return 'created id=' . Database::insert('users', $data);
});

// ─────────────────────────────────────────────────────────────
// STEP 1 — Provinces & Districts
// ─────────────────────────────────────────────────────────────

echo "\n▶ Locations\n";

step('Import provinces & districts from JSON', function () {
    $jsonPath = BASE_PATH . '/data/afghanistan_locations.json';
    if (!file_exists($jsonPath)) return 'JSON not found at data/afghanistan_locations.json';

    $json = json_decode(file_get_contents($jsonPath), true);
    if (!$json || empty($json['provinces'])) return 'JSON empty or invalid';

    $provCols = tableColumns('provinces');
    $distCols = tableColumns('districts');
    $pCount = 0; $dCount = 0;

    foreach ($json['provinces'] as $p) {
        $pid = $p['id'];
        if (!Database::fetch("SELECT id FROM provinces WHERE id = ?", [$pid])) {
            $data = ['id' => $pid];
            if (isset($provCols['name_en'])) $data['name_en'] = $p['name']['en'];
            if (isset($provCols['name_fa'])) $data['name_fa'] = $p['name']['fa'];
            if (isset($provCols['name_ps'])) $data['name_ps'] = $p['name']['ps'];
            if (isset($provCols['name']))    $data['name']    = $p['name']['en'];
            Database::insert('provinces', $data);
            $pCount++;
        }
        foreach ($p['districts'] as $d) {
            if (Database::fetch("SELECT id FROM districts WHERE id = ?", [$d['id']])) continue;
            $data = ['id' => $d['id']];
            if (isset($distCols['province_id'])) $data['province_id'] = $pid;
            if (isset($distCols['name_en']))     $data['name_en'] = $d['name']['en'];
            if (isset($distCols['name_fa']))     $data['name_fa'] = $d['name']['fa'];
            if (isset($distCols['name_ps']))     $data['name_ps'] = $d['name']['ps'];
            if (isset($distCols['name']))        $data['name']    = $d['name']['en'];
            Database::insert('districts', $data);
            $dCount++;
        }
    }
    return "{$pCount} provinces, {$dCount} districts imported";
});

// ─────────────────────────────────────────────────────────────
// STEP 2 — Currencies
// ─────────────────────────────────────────────────────────────

echo "\n▶ Currencies & Settings\n";

step('Seed base currencies', function () {
    if (!tableExists('currencies')) return 'currencies table not present';
    $curCols = tableColumns('currencies');
    foreach ([['AFN','Afghan Afghani','؋'], ['USD','US Dollar','$']] as [$code, $name, $sym]) {
        if (Database::fetch("SELECT 1 x FROM currencies WHERE code = ?", [$code])) continue;
        $data = ['code' => $code];
        if (isset($curCols['name']))   $data['name']   = $name;
        if (isset($curCols['symbol'])) $data['symbol'] = $sym;
        if (isset($curCols['rate']))   $data['rate']   = $code === 'USD' ? 70 : 1;
        Database::insert('currencies', $data);
    }
    return 'AFN + USD';
});

step('Seed exchange rates', function () {
    if (!tableExists('exchange_rates')) return 'exchange_rates table not present';
    $cols = tableColumns('exchange_rates');
    if (!isset($cols['from_currency']) || !isset($cols['to_currency'])) return 'schema mismatch';
    if (Database::fetch("SELECT 1 x FROM exchange_rates WHERE from_currency='USD' AND to_currency='AFN'"))
        return 'already exists';
    $data = ['from_currency' => 'USD', 'to_currency' => 'AFN'];
    if (isset($cols['rate']))         $data['rate'] = 70;
    if (isset($cols['effective_date'])) $data['effective_date'] = date('Y-m-d');
    Database::insert('exchange_rates', $data);
    return 'USD→AFN @ 70';
});

step('Seed system settings', function () {
    if (!tableExists('settings') && !tableExists('system_settings')) return 'no settings table';
    $table = tableExists('settings') ? 'settings' : 'system_settings';
    $cols = tableColumns($table);
    $keyCol = isset($cols['setting_key']) ? 'setting_key' : (isset($cols['key']) ? 'key' : null);
    $valCol = isset($cols['setting_value']) ? 'setting_value' : (isset($cols['value']) ? 'value' : null);
    if (!$keyCol || !$valCol) return 'schema mismatch';

    $defaults = [
        'primary_currency' => 'AFN',
        'usd_exchange_rate' => '70',
        'low_stock_default_alert' => '5',
        'company_name' => 'Morad MIS',
    ];
    $n = 0;
    foreach ($defaults as $k => $v) {
        if (Database::fetch("SELECT 1 x FROM {$table} WHERE {$keyCol} = ?", [$k])) continue;
        Database::insert($table, [$keyCol => $k, $valCol => $v]);
        $n++;
    }
    return "{$n} settings";
});

// ─────────────────────────────────────────────────────────────
// STEP 3 — Expense categories
// ─────────────────────────────────────────────────────────────

echo "\n▶ Reference data\n";

step('Seed expense categories', function () {
    if (!tableExists('expense_categories')) return 'table missing';
    $names = ['Rent','Utilities','Salaries','Delivery','Sponsorship','Purchases','Other'];
    $n = 0;
    foreach ($names as $name) {
        if (Database::fetch("SELECT 1 x FROM expense_categories WHERE name = ?", [$name])) continue;
        Database::insert('expense_categories', ['name' => $name]);
        $n++;
    }
    return "{$n} new categories";
});

step('Seed product categories', function () {
    if (!tableExists('product_categories')) return 'table missing';
    $names = ['Apparel','Electronics','Home','Beauty','Other'];
    $n = 0;
    foreach ($names as $name) {
        if (Database::fetch("SELECT 1 x FROM product_categories WHERE name = ?", [$name])) continue;
        Database::insert('product_categories', ['name' => $name]);
        $n++;
    }
    return "{$n} new categories";
});

step('Ensure central warehouse exists', function () {
    if (!tableExists('warehouses')) return 'table missing';
    if (Database::fetch("SELECT 1 x FROM warehouses WHERE name = ?", ['Central Warehouse']))
        return 'already exists';
    $cols = tableColumns('warehouses');
    $data = ['name' => 'Central Warehouse'];
    if (isset($cols['status'])) $data['status'] = 'active';
    return 'created id=' . Database::insert('warehouses', $data);
});

step('Seed expense categories', function () {
    if (!tableExists('expense_categories')) return 'table missing';
    $names = ['Rent','Utilities','Salaries','Delivery','Sponsorship','Purchases','Other'];
    $created = 0;
    foreach ($names as $n) {
        if (Database::fetch("SELECT id FROM expense_categories WHERE name = ?", [$n])) continue;
        Database::insert('expense_categories', ['name' => $n]);
        $created++;
    }
    return "{$created} new";
});

// ─────────────────────────────────────────────────────────────
// STEP 4 — Demo data (optional but useful)
// ─────────────────────────────────────────────────────────────

echo "\n▶ Demo data (skip with --no-demo)\n";

$skipDemo = in_array('--no-demo', $argv, true);

if (!$skipDemo) {
    step('Seed demo employees', function () {
        if (!tableExists('employees')) return 'table missing';
        $cols = tableColumns('employees');
        $codeCol = findColumn('employees', ['employee_code', 'code', 'staff_no']);
        $nameCol = findColumn('employees', ['full_name', 'name']);

        $seed = [
            ['Ahmad Karimi', 'EMP-DEMO-001', '0700111222'],
            ['Fatima Ahmadi', 'EMP-DEMO-002', '0700333444'],
        ];
        $n = 0;
        foreach ($seed as [$name, $code, $phone]) {
            $key = $codeCol ? [$codeCol => $code] : ($nameCol ? [$nameCol => $name] : null);
            if (!$key) return 'no identifiable column';
            $exists = Database::fetch(
                "SELECT id FROM employees WHERE {$keyCol} = ? LIMIT 1",
                [$code]
            );
            if ($exists) continue;
            $data = [];
            if ($nameCol)   $data[$nameCol] = $name;
            if ($codeCol)   $data[$codeCol] = $code;
            if (in_array('phone', array_keys($cols), true)) $data['phone'] = $phone;
            if (in_array('status', array_keys($cols), true)) $data['status'] = 'active';
            smartInsert('employees', $data);
            $n++;
        }
        return "{$n} employee(s)";
    });

    step('Seed demo customers', function () {
        if (!tableExists('customers')) return 'table missing';
        $nameCol  = findColumn('customers', ['full_name', 'name']);
        $phoneCol = findColumn('customers', ['phone', 'mobile']);
        if (!$nameCol || !$phoneCol) return 'schema mismatch';

        $seed = [
            ['Mohammad Rahimi', '0770111222'],
            ['Sara Ahmadi',     '0770333444'],
        ];
        $n = 0;
        foreach ($seed as [$name, $phone]) {
            if (Database::fetch("SELECT 1 x FROM customers WHERE {$phoneCol} = ?", [$phone])) continue;
            $data = [$nameCol => $name, $phoneCol => $phone];
            smartInsert('customers', $data);
            $n++;
        }
        return "{$n} customer(s)";
    });
}

// ─────────────────────────────────────────────────────────────
// DONE
// ─────────────────────────────────────────────────────────────

echo "\n╔═══════════════════════════════════════════════════════╗\n";
echo "║  SEED COMPLETE                                       ║\n";
echo "║  Login: superadmin / Admin@123                       ║\n";
echo "╚═══════════════════════════════════════════════════════╝\n\n";

// Show final counts
echo "Table row counts:\n";
foreach (['users','roles','employees','customers','products','orders','orders_items','order_items','campaigns','expenses','provinces','districts'] as $t) {
    if (!tableExists($t)) continue;
    $n = (int) (Database::fetch("SELECT COUNT(*) c FROM {$t}")['c'] ?? 0);
    printf("  %-22s %d\n", $t, $n);
}
echo "\n";
