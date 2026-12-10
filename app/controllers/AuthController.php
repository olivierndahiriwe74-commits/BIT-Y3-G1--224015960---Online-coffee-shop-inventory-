<?php
class AuthController {
    public static function register(): void {
        global $pdo;
        $username = post_string('username', 80);
        $email = post_string('email', 190);
        $password = (string)($_POST['password'] ?? '');
        if ($username === '' || !valid_email($email) || strlen($password) < 8) {
            flash('Enter a username, valid email, and password of at least 8 characters.', 'error');
            redirect('index.php?page=register');
        }
        $count = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
        $role = $count === 0 ? 'admin' : 'staff';
        try {
            $stmt = $pdo->prepare('INSERT INTO users (username,email,password_hash,role) VALUES (?,?,?,?)');
            $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
            flash($role === 'admin' ? 'Account created. You are the first administrator; please sign in.' : 'Account created. Please sign in.');
            redirect('index.php?page=login');
        } catch (PDOException $e) {
            flash('Username or email is already in use.', 'error');
            redirect('index.php?page=register');
        }
    }
    public static function login(): void {
        global $pdo;
        $email = post_string('email', 190);
        $password = (string)($_POST['password'] ?? '');
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password_hash'])) {
            flash('Incorrect email or password.', 'error');
            redirect('index.php?page=login');
        }
        session_regenerate_id(true);
        $_SESSION['user'] = ['user_id'=>(int)$user['user_id'], 'username'=>$user['username'], 'email'=>$user['email'], 'role'=>$user['role']];
        flash('Welcome back, ' . $user['username'] . '!');
        redirect('index.php?page=dashboard');
    }
    public static function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time()-42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        redirect('index.php?page=login');
    }
}
