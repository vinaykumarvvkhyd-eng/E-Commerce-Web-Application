<?php
require 'includes/init.php';
require_user();
$uid = $_SESSION['user_id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post('action') === 'pay') {
        $mode = post('mode');
        $o = row("SELECT * FROM user_orders WHERE order_id=? AND user_id=? AND order_status='Pending'", [(int)post('order'), $uid]);
        if ($o && in_array($mode, ['UPI', 'Net Banking', 'Cash on Delivery'], true)) {
            $db->begin_transaction();
            q('INSERT INTO user_payments (order_id,amount,payment_mode) VALUES (?,?,?)', [$o['order_id'], $o['amount_due'], $mode]);
            q("UPDATE user_orders SET order_status='Paid' WHERE order_id=?", [$o['order_id']]);
            $db->commit();
            flash('Payment recorded (demo, no real money moved).');
        }
    } elseif (post('action') === 'profile') {
        $addr = post('address'); $mob = post('mobile');
        if ($addr !== '' && preg_match('/^[0-9]{10}$/', $mob)) {
            q('UPDATE user_table SET user_address=?, user_mobile=? WHERE user_id=?', [$addr, $mob, $uid]);
            flash('Profile updated.');
        } else flash('Enter an address and a 10-digit mobile number.');
    }
    redirect('account.php');
}
$u = row('SELECT * FROM user_table WHERE user_id=?', [$uid]);
if (!$u) { session_destroy(); redirect('login.php'); }
$title = 'My account';
require 'includes/header.php';
?>
<h1>My orders</h1>
<div class="scroll"><table>
<tr><th>Invoice</th><th>Items</th><th>Amount</th><th>Date</th><th>Status</th></tr>
<?php foreach (rows('SELECT * FROM user_orders WHERE user_id=? ORDER BY order_id DESC', [$uid]) as $o): ?>
<tr><td><?= e($o['invoice_number']) ?></td>
<td><?php foreach (rows('SELECT * FROM orders_pending WHERE order_id=?', [$o['order_id']]) as $i) echo e($i['product_title']) . ' × ' . $i['quantity'] . '<br>'; ?></td>
<td><?= money($o['amount_due']) ?></td><td><?= e($o['order_date']) ?></td>
<td><?php if ($o['order_status'] === 'Paid'): ?>Paid<?php else: ?>
<form method="post"><?= csrf() ?><input type="hidden" name="order" value="<?= $o['order_id'] ?>">
<select name="mode"><option>UPI</option><option>Net Banking</option><option>Cash on Delivery</option></select> <button name="action" value="pay">Pay (demo)</button></form><?php endif; ?></td></tr>
<?php endforeach; ?>
</table></div>
<form method="post" class="panel narrow"><?= csrf() ?>
<h2>My details</h2>
<label>Address <input name="address" value="<?= e($u['user_address']) ?>" required></label>
<label>Mobile <input name="mobile" value="<?= e($u['user_mobile']) ?>" pattern="[0-9]{10}" required></label>
<button name="action" value="profile">Save</button></form>
<?php require 'includes/footer.php';
