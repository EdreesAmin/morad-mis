<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Middleware\RoleMiddleware;
use App\Models\User;

class UserController
{
    public function index(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        \render('users/index', ['users' => User::all()]);
    }

    public function create(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        \render('users/form', [
            'user'  => null,
            'roles' => User::roles(),
            'errors' => get_errors(),
        ]);
    }

    public function store(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        Csrf::verify($_POST['csrf_token'] ?? null);

        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $roleId   = (int) ($_POST['role_id'] ?? 0);
        $status   = $_POST['status'] ?? 'active';

        $errors = [];
        if ($username === '') $errors[] = 'Username is required.';
        if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
        if (!$roleId) $errors[] = 'Role is required.';

        if (!empty($errors)) {
            remember_old($_POST);
            set_errors($errors);
            redirect('index.php?page=users&action=create');
        }

        // Check username unique
        $existing = Database::fetch("SELECT id FROM users WHERE username = :u LIMIT 1", [':u' => $username]);
        if ($existing) {
            remember_old($_POST);
            set_errors(['Username already exists.']);
            redirect('index.php?page=users&action=create');
        }

        $photoPath = null;
        if (!empty($_POST['photo_base64'])) {
            $photoPath = $this->saveBase64Image($_POST['photo_base64']);
        }

        User::create([
            'username'      => $username,
            'email'         => $email ?: null,
            'password_hash' => password_hash($password, PASSWORD_BCRYPT),
            'role_id'       => $roleId,
            'status'        => $status,
            'photo'         => $photoPath,
            'created_by'    => Auth::id(),
        ]);

        flash('success', 'User created successfully.');
        clear_old();
        redirect('index.php?page=users');
    }

    public function edit(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        $id = (int) ($_GET['id'] ?? 0);
        $u = User::find($id);
        if (!$u) {
            flash('error', 'User not found.');
            redirect('index.php?page=users');
        }
        \render('users/form', [
            'user'  => $u,
            'roles' => User::roles(),
            'errors' => get_errors(),
        ]);
    }

    public function update(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        Csrf::verify($_POST['csrf_token'] ?? null);

        $id       = (int) ($_POST['id'] ?? 0);
        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $roleId   = (int) ($_POST['role_id'] ?? 0);
        $status   = $_POST['status'] ?? 'active';

        if (!$id) {
            flash('error', 'Invalid user ID.');
            redirect('index.php?page=users');
        }

        $data = [
            'username' => $username,
            'email'    => $email ?: null,
            'role_id'  => $roleId,
            'status'   => $status,
        ];

        if ($password !== '') {
            if (strlen($password) < 6) {
                flash('error', 'Password must be at least 6 characters.');
                redirect('index.php?page=users&action=edit&id=' . $id);
            }
            $data['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
        }

        if (!empty($_POST['photo_base64'])) {
            $newPhoto = $this->saveBase64Image($_POST['photo_base64']);
            if ($newPhoto) $data['photo'] = $newPhoto;
        }

        User::update($id, $data);
        flash('success', 'User updated successfully.');
        redirect('index.php?page=users');
    }

    public function delete(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        Csrf::verify($_POST['csrf_token'] ?? null);

        $id = (int) ($_POST['id'] ?? 0);
        if ($id === Auth::id()) {
            flash('error', 'You cannot delete your own account.');
            redirect('index.php?page=users');
        }

        User::delete($id);
        flash('success', 'User deleted.');
        redirect('index.php?page=users');
    }

    private function saveBase64Image(string $base64Data): ?string
    {
        if (preg_match('/^data:image\/(\w+);base64,/', $base64Data, $matches)) {
            $ext = strtolower($matches[1]);
            if ($ext === 'jpeg') $ext = 'jpg';

            $data = substr($base64Data, strpos($base64Data, ',') + 1);
            $decoded = base64_decode($data);
            if ($decoded === false) return null;

            $dir = BASE_PATH . '/public/uploads/users';
            if (!is_dir($dir)) @mkdir($dir, 0775, true);

            $filename = 'users/' . bin2hex(random_bytes(8)) . '.' . $ext;
            if (file_put_contents(BASE_PATH . '/public/uploads/' . $filename, $decoded)) {
                return $filename;
            }
        }
        return null;
    }
}
