<?php
require '../includes/init.php';
if (empty($_SESSION['admin'])) redirect('login.php');

$pages = ['insert_product'=>'Insert Product','products'=>'View Products','categories'=>'Categories','brands'=>'Brands',
          'orders'=>'All Orders','payments'=>'All Payments','users'=>'List Users'];
$page = is_string($_GET['page'] ?? null) && isset($pages[$_GET['page']]) ? $_GET['page'] : 'products';
// categories and brands share one screen; names come from this fixed list only
$lookup = ['categories'=>['category_id','category_title'], 'brands'=>['brand_id','brand_title']];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('action'); $id = (int)post('id');
    if ($action === 'logout') { unset($_SESSION['admin']); redirect('login.php'); }
    try {
        if ($action === 'save_product') {
            $old = $id ? row('SELECT * FROM products WHERE product_id=?', [$id]) : null;
            $v = [(int)post('category'), (int)post('brand'), post('title'), post('description'), post('keywords')];
            foreach ([1,2,3] as $n) $v[] = upload_image("image$n") ?: ($old["product_image$n"] ?? '');
            $price = (float)post('price');
            if ($v[2] === '' || $v[3] === '' || $price <= 0 || $v[5] === '') {
                flash('Fill all fields, give a positive price and at least the first image (JPG, PNG, GIF or WEBP, max 2 MB).');
                redirect('index.php?page=insert_product' . ($id ? "&id=$id" : ''));
            }
            $v[] = $price;
            if ($old) { $v[] = $id; q('UPDATE products SET category_id=?,brand_id=?,product_title=?,product_description=?,product_keywords=?,product_image1=?,product_image2=?,product_image3=?,product_price=? WHERE product_id=?', $v); }
            else q('INSERT INTO products (category_id,brand_id,product_title,product_description,product_keywords,product_image1,product_image2,product_image3,product_price) VALUES (?,?,?,?,?,?,?,?,?)', $v);
            flash('Product saved.'); redirect('index.php?page=products');
        }
        if (isset($lookup[$page])) {
            [$pk, $col] = $lookup[$page]; $t = post('title');
            if ($action === 'add' && $t !== '') q("INSERT INTO $page ($col) VALUES (?)", [$t]);
            if ($action === 'rename' && $t !== '') q("UPDATE $page SET $col=? WHERE $pk=?", [$t, $id]);
            if ($action === 'delete') q("DELETE FROM $page WHERE $pk=?", [$id]);
        } elseif ($action === 'delete') {
            if ($page === 'products') q('DELETE FROM products WHERE product_id=?', [$id]);
            if ($page === 'orders')   q('DELETE FROM user_orders WHERE order_id=?', [$id]);
            if ($page === 'payments') {
                $pay = row('SELECT order_id FROM user_payments WHERE payment_id=?', [$id]);
                if ($pay) { q('DELETE FROM user_payments WHERE payment_id=?', [$id]); q("UPDATE user_orders SET order_status='Pending' WHERE order_id=?", [$pay['order_id']]); }
            }
            if ($page === 'users') q('DELETE FROM user_table WHERE user_id=?', [$id]);
        }
        flash('Done.');
    } catch (mysqli_sql_exception $ex) {
        flash($ex->getCode() === 1451 ? 'Cannot delete: products still use it.'
            : ($ex->getCode() === 1062 ? 'That name already exists.' : 'Database error.'));
    }
    redirect("index.php?page=$page");
}

function del(int $id): string {
    return '<form method="post" onsubmit="return confirm(\'Delete this?\')">' . csrf() . '<input type="hidden" name="id" value="' . $id . '"><button class="danger" name="action" value="delete">Delete</button></form>';
}
function img(string $f): string { return $f ? '<img class="thumb" src="../uploads/' . e($f) . '" alt="">' : '—'; }
function table(array $head, array $body): void {
    echo '<div class="scroll"><table><tr><th>' . implode('</th><th>', $head) . '</th></tr>';
    foreach ($body as $r) echo '<tr><td>' . implode('</td><td>', $r) . '</td></tr>';
    if (!$body) echo '<tr><td colspan="' . count($head) . '">Nothing here yet.</td></tr>';
    echo '</table></div>';
}
?>
<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin | <?= e(SITE_NAME) ?></title><link rel="stylesheet" href="../assets/style.css">
<header class="top"><a class="logo" href="index.php">🧺 <?= e(SITE_NAME) ?> Admin</a>
<nav><span>Welcome <?= e($_SESSION['admin']) ?></span><a href="../index.php">View shop</a></nav></header>
<div class="adminbar">
<?php foreach ($pages as $k => $label): ?><a class="<?= $k === $page ? 'on' : '' ?>" href="?page=<?= $k ?>"><?= $label ?></a><?php endforeach; ?>
<form method="post"><?= csrf() ?><button name="action" value="logout">Logout</button></form>
</div>
<main>
<?php if ($m = flash()): ?><p class="flash"><?= e($m) ?></p><?php endif; ?>
<h1><?= $pages[$page] ?></h1>
<?php
if ($page === 'insert_product'):
    $p = row('SELECT * FROM products WHERE product_id=?', [(int)($_GET['id'] ?? 0)]) ?? []; ?>
<form method="post" enctype="multipart/form-data" class="panel narrow"><?= csrf() ?>
<input type="hidden" name="id" value="<?= (int)($p['product_id'] ?? 0) ?>">
<label>Title <input name="title" required value="<?= e($p['product_title'] ?? '') ?>"></label>
<label>Description <textarea name="description" required><?= e($p['product_description'] ?? '') ?></textarea></label>
<label>Keywords <input name="keywords" value="<?= e($p['product_keywords'] ?? '') ?>"></label>
<?php foreach (['category'=>'categories','brand'=>'brands'] as $f => $t): [$pk,$col] = $lookup[$t]; ?>
<label><?= ucfirst($f) ?> <select name="<?= $f ?>" required><?php foreach (rows("SELECT * FROM $t ORDER BY $col") as $o): ?>
<option value="<?= $o[$pk] ?>" <?= ($p[$pk] ?? 0) == $o[$pk] ? 'selected' : '' ?>><?= e($o[$col]) ?></option><?php endforeach; ?></select></label>
<?php endforeach; foreach ([1,2,3] as $n): ?>
<label>Image <?= $n ?><?= $p ? ' (leave empty to keep current)' : '' ?> <input type="file" name="image<?= $n ?>" accept="image/*" <?= !$p && $n === 1 ? 'required' : '' ?>></label>
<?php endforeach; ?>
<label>Price (₹) <input type="number" step="0.01" min="0.01" name="price" required value="<?= e($p['product_price'] ?? '') ?>"></label>
<button name="action" value="save_product">Save product</button></form>
<?php
elseif ($page === 'products'):
    table(['ID','Title','Image','Price','Sold','Edit','Delete'], array_map(fn($p) => [
        $p['product_id'], e($p['product_title']), img($p['product_image1']), money($p['product_price']), (int)$p['sold'],
        '<a href="?page=insert_product&id=' . $p['product_id'] . '">Edit</a>', del($p['product_id'])],
        rows('SELECT p.*, (SELECT SUM(quantity) FROM orders_pending o WHERE o.product_id=p.product_id) sold FROM products p ORDER BY product_id')));
elseif (isset($lookup[$page])):
    [$pk,$col] = $lookup[$page]; ?>
<form method="post" class="row"><?= csrf() ?><input name="title" placeholder="New name" required><button name="action" value="add">Insert</button></form>
<?php
    table(['ID','Name','Delete'], array_map(fn($r) => [$r[$pk],
        '<form method="post" class="row">' . csrf() . '<input type="hidden" name="id" value="' . $r[$pk] . '"><input name="title" value="' . e($r[$col]) . '" required><button name="action" value="rename">Save</button></form>',
        del($r[$pk])], rows("SELECT * FROM $page ORDER BY $pk")));
elseif ($page === 'orders'):
    table(['Invoice','User','Amount','Items','Date','Status','Delete'], array_map(fn($o) => [
        e($o['invoice_number']), e($o['username']), money($o['amount_due']), $o['total_products'], e($o['order_date']), e($o['order_status']), del($o['order_id'])],
        rows('SELECT o.*, u.username FROM user_orders o JOIN user_table u USING(user_id) ORDER BY order_id DESC')));
elseif ($page === 'payments'):
    table(['Invoice','Amount','Mode','Date','Delete'], array_map(fn($p) => [
        e($p['invoice_number']), money($p['amount']), e($p['payment_mode']), e($p['payment_date']), del($p['payment_id'])],
        rows('SELECT p.*, o.invoice_number FROM user_payments p JOIN user_orders o USING(order_id) ORDER BY payment_id DESC')));
else:
    $n = 0;
    table(['Sl no','Username','Email','Image','Address','Mobile','Delete'], array_map(function($u) use (&$n) {
        return [++$n, e($u['username']), e($u['user_email']), img($u['user_image']), e($u['user_address']), e($u['user_mobile']), del($u['user_id'])];
    }, rows('SELECT * FROM user_table ORDER BY user_id')));
endif; ?>
</main>
