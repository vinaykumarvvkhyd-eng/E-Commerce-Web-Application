<?php
require 'includes/init.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $key = $_SESSION['cart_key']; $id = (int)post('id'); $action = post('action');
    if ($action === 'add' && row('SELECT 1 FROM products WHERE product_id=?', [$id])) {
        q('INSERT INTO cart_details (cart_key,product_id) VALUES (?,?) ON DUPLICATE KEY UPDATE quantity=LEAST(quantity+1,99)', [$key, $id]);
        flash('Added to cart.');
    } elseif ($action === 'update') {
        q('UPDATE cart_details SET quantity=? WHERE cart_key=? AND product_id=?', [max(1, min(99, (int)post('quantity'))), $key, $id]);
    } elseif ($action === 'remove') {
        q('DELETE FROM cart_details WHERE cart_key=? AND product_id=?', [$key, $id]);
    }
    redirect('cart.php');
}
$items = cart_items(); $total = 0;
$title = 'Cart';
require 'includes/header.php';
?>
<h1>Your cart</h1>
<?php if (!$items): ?><p>Your cart is empty. <a href="index.php">Continue shopping</a></p>
<?php else: ?>
<div class="scroll"><table>
  <tr><th>Product</th><th>Image</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th></th></tr>
  <?php foreach ($items as $i): $sub = $i['product_price'] * $i['quantity']; $total += $sub; ?>
  <tr>
    <td><?= e($i['product_title']) ?></td>
    <td><img class="thumb" src="uploads/<?= e($i['product_image1']) ?>" alt=""></td>
    <td><?= money($i['product_price']) ?></td>
    <td><form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $i['product_id'] ?>"><input class="qty" type="number" name="quantity" min="1" max="99" value="<?= $i['quantity'] ?>"> <button name="action" value="update">Update</button></form></td>
    <td><?= money($sub) ?></td>
    <td><form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $i['product_id'] ?>"><button class="danger" name="action" value="remove">Remove</button></form></td>
  </tr>
  <?php endforeach; ?>
</table></div>
<h2>Total: <?= money($total) ?></h2>
<form method="post" action="checkout.php"><?= csrf() ?><button>Place order</button></form>
<?php endif; require 'includes/footer.php';
