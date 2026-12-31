<?php
require 'includes/init.php';
$p = row('SELECT p.*, c.category_title, b.brand_title FROM products p JOIN categories c USING(category_id) JOIN brands b USING(brand_id) WHERE product_id=?', [(int)($_GET['id'] ?? 0)]);
if (!$p) { flash('Product not found.'); redirect('index.php'); }
$title = $p['product_title'];
require 'includes/header.php';
?>
<div class="panel">
  <h1><?= e($p['product_title']) ?></h1>
  <p><?= e($p['category_title']) ?> · <?= e($p['brand_title']) ?></p>
  <div class="gallery">
    <?php foreach (['product_image1','product_image2','product_image3'] as $k) if ($p[$k]): ?><img src="uploads/<?= e($p[$k]) ?>" alt=""><?php endif; ?>
  </div>
  <p><?= nl2br(e($p['product_description'])) ?></p>
  <p class="price"><?= money($p['product_price']) ?></p>
  <form method="post" action="cart.php"><?= csrf() ?><input type="hidden" name="id" value="<?= $p['product_id'] ?>"><button name="action" value="add">Add to cart</button></form>
</div>
<?php require 'includes/footer.php';
