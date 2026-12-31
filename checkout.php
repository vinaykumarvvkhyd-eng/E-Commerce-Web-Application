<?php
require 'includes/init.php';
require_user();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('cart.php');
$items = cart_items();
if (!$items) redirect('cart.php');
$total = 0; $count = 0;
foreach ($items as $i) { $total += $i['product_price'] * $i['quantity']; $count += $i['quantity']; }
$db->begin_transaction();
q('INSERT INTO user_orders (user_id,amount_due,invoice_number,total_products) VALUES (?,?,?,?)',
  [$_SESSION['user_id'], $total, 'INV-' . strtoupper(bin2hex(random_bytes(5))), $count]);
$order = $db->insert_id;
foreach ($items as $i)
    q('INSERT INTO orders_pending (order_id,product_id,product_title,quantity,price) VALUES (?,?,?,?,?)',
      [$order, $i['product_id'], $i['product_title'], $i['quantity'], $i['product_price']]);
q('DELETE FROM cart_details WHERE cart_key=?', [$_SESSION['cart_key']]);
$db->commit();
flash('Order placed. Complete the payment below.');
redirect('account.php');
