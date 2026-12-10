cd ~/projects/morad-mis
php -r '
require "index.php";
use App\Core\Database;
$username = "superadmin";
$password = "Admin@123@2027";
$hash = password_hash($password, PASSWORD_BCRYPT);
$roleId = (int) Database::fetch("SELECT id FROM roles WHERE name = ?", ["super_admin"])["id"];
Database::insert("users", [
    "role_id"       => $roleId,
    "username"      => $username,
    "password_hash" => $hash,
    "full_name"     => "Super Admin",
    "status"        => "active",
]);
echo "Created user: {$username} / {$password}\n";
'




mysql -u root -p <<'SQL'
CREATE USER IF NOT EXISTS 'edrees'@'127.0.0.1' IDENTIFIED BY 'edreesamini789';
CREATE USER IF NOT EXISTS 'edrees'@'localhost'  IDENTIFIED BY 'edreesamini789';
GRANT ALL PRIVILEGES ON morad_mis.* TO 'edrees'@'127.0.0.1';
GRANT ALL PRIVILEGES ON morad_mis.* TO 'Edrees'@'localhost';
FLUSH PRIVILEGES;
SQL


CREATE USER IF NOT EXISTS 'edrees'@'127.0.0.1' IDENTIFIED BY 'edreesamini789';
CREATE USER IF NOT EXISTS 'edrees'@'localhost'  IDENTIFIED BY 'edreesamini789';

GRANT ALL PRIVILEGES ON morad_mis.* TO 'edrees'@'127.0.0.1';
GRANT ALL PRIVILEGES ON morad_mis.* TO 'edrees'@'localhost';

-- Clean up the typo'd user if it exists
DROP USER IF EXISTS 'Edrees'@'localhost';

FLUSH PRIVILEGES;
EXIT;