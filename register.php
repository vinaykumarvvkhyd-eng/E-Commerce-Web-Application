<?php
require 'includes/init.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = post('username'); $email = post('email'); $pass = (string)($_POST['password'] ?? '');
    $addr = post('address'); $mob = post('mobile');
    if ($name === '' || $addr === '') $error = 'Name and address are required.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Enter a valid email.';
    elseif (strlen($pass) < 8) $error = 'Password must be at least 8 characters.';
    elseif (!preg_match('/^[0-9]{10}$/', $mob)) $error = 'Mobile must be 10 digits.';
    elseif (row('SELECT 1 FROM user_table WHERE username=? OR user_email=?', [$name, $email])) $error = 'Username or email already taken.';
    else {
        q('INSERT INTO user_table (username,user_email,user_password,user_image,user_address,user_mobile) VALUES (?,?,?,?,?,?)',
          [$name, $email, password_hash($pass, PASSWORD_DEFAULT), upload_image('image'), $addr, $mob]);
        flash('Account created. Please log in.');
        redirect('login.php');
    }
}
$title = 'Register';
require 'includes/header.php';
?>
<form method="post" enctype="multipart/form-data" class="panel narrow"><?= csrf() ?>
<h1>Create account</h1><?php if ($error): ?><p class="flash"><?= e($error) ?></p><?php endif; ?>
<label>Username <input name="username" required value="<?= e(post('username')) ?>"></label>
<label>Email <input type="email" name="email" required value="<?= e(post('email')) ?>"></label>
<label>Password <input type="password" name="password" minlength="8" required></label>
<label>Profile image (optional, max 2 MB) <input type="file" name="image" accept="image/*"></label>
<label>Address <input name="address" required value="<?= e(post('address')) ?>"></label>
<label>Mobile <input name="mobile" pattern="[0-9]{10}" required value="<?= e(post('mobile')) ?>"></label>
<button>Register</button></form>
<?php require 'includes/footer.php';
