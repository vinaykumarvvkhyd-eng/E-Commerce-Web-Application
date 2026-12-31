<?php
require '../includes/init.php';
// The first visit creates the only admin account. After that this page is login only.
$setup = !row('SELECT 1 FROM admin_table LIMIT 1');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = post('name'); $pass = (string)($_POST['password'] ?? '');
    if ($setup) {
        if ($name === '' || strlen($pass) < 8) $error = 'Enter a name and a password of 8+ characters.';
        else {
            q('INSERT INTO admin_table (admin_name,admin_password) VALUES (?,?)', [$name, password_hash($pass, PASSWORD_DEFAULT)]);
            flash('Admin created. Log in now.'); redirect('login.php');
        }
    } else {
        $a = row('SELECT * FROM admin_table WHERE admin_name=?', [$name]);
        if ($a && password_verify($pass, $a['admin_password'])) {
            session_regenerate_id(true);
            $_SESSION['admin'] = $a['admin_name']; redirect('index.php');
        }
        $error = 'Wrong name or password.';
    }
}
?>
<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin login</title><link rel="stylesheet" href="../assets/style.css">
<form method="post" class="panel narrow"><?= csrf() ?>
<h1><?= $setup ? 'Create admin account' : 'Admin login' ?></h1>
<?php if ($m = ($error ?: flash())): ?><p class="flash"><?= e($m) ?></p><?php endif; ?>
<label>Name <input name="name" required></label>
<label>Password <input type="password" name="password" required></label>
<button><?= $setup ? 'Create' : 'Login' ?></button> <a href="../index.php">Back to shop</a></form>
