<?php
$rows=Model::all('products');
$edit=isset($_GET['edit'])?Model::find('products',(int)$_GET['edit']):null;
$isAdmin=(current_user()['role']??'')==='admin';
function product_status(array $product): array {
    $stock=(int)$product['stock']; $reorder=(int)$product['reorder_level'];
    if ($stock===0) return ['Out of stock','danger'];
    if ($stock <= $reorder) return ['Low stock','warning'];
    return ['In stock','success'];
}
?>
<div class="welcome-row"><div><h2>Product catalogue</h2><p class="muted">Manage coffee, ingredients and shop supplies.</p></div></div>
<?php if($isAdmin): ?>
<div class="panel form-panel"><div class="panel-heading"><div><h3><?= $edit?'Edit product':'Add a product' ?></h3><p class="muted">Add product details and its opening stock. Later stock changes are recorded through stock movements.</p></div></div>
<form method="post" action="index.php" class="form-grid" data-validate><input type="hidden" name="action" value="save_product"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)($edit['product_id']??0) ?>">
<label>Product name<input name="name" required maxlength="120" value="<?= e($edit['name']??'') ?>"></label>
<label>Category<input name="category" required maxlength="80" placeholder="e.g. Coffee beans" value="<?= e($edit['category']??'') ?>"></label>
<?php if(!$edit): ?><label>Opening stock<input type="number" name="initial_stock" min="0" step="1" required value="0"><small>Starting quantity available when this product is first added.</small></label><?php else: ?><label>Current stock<input type="number" value="<?= (int)$edit['stock'] ?>" disabled><small>Update stock from Stock movements.</small></label><?php endif; ?>
<label>Unit price (RWF)<input type="number" name="price" min="0" step="0.01" required value="<?= e($edit['price']??'') ?>"></label>
<div class="form-actions"><button class="btn primary" type="submit"><?= $edit?'Update product':'Save product' ?></button><?php if($edit): ?><a class="btn light" href="index.php?page=products">Cancel</a><?php endif; ?></div></form></div>
<?php else: ?>
<div class="panel"><p class="muted">You have read-only access to product details. Contact an administrator to add or change products. You can record stock received or issued from Stock movements.</p></div>
<?php endif; ?>
<div class="panel"><div class="panel-heading"><div><h3>All products <span class="count"><?= count($rows) ?></span></h3><p class="muted">Search products and check their current stock status.</p></div><input class="search-input" type="search" id="productSearch" placeholder="Search products..." aria-label="Search products"></div>
<div class="table-wrap"><table id="productsTable"><thead><tr><th>Product</th><th>Category</th><th>Stock</th><th>Unit price</th><th>Status</th><?php if($isAdmin): ?><th>Actions</th><?php endif; ?></tr></thead><tbody id="productResults">
<?php foreach($rows as $p): [$status,$statusClass]=product_status($p); ?><tr><td><strong><?= e($p['name']) ?></strong><small>#<?= (int)$p['product_id'] ?></small></td><td><?= e($p['category']) ?></td><td><?= (int)$p['stock'] ?></td><td><?= number_format((float)$p['price'],2) ?> RWF</td><td><span class="pill <?= e($statusClass) ?>"><?= e($status) ?></span></td><?php if($isAdmin): ?><td class="actions"><a class="btn tiny light" href="index.php?page=products&edit=<?= (int)$p['product_id'] ?>">Edit</a><form method="post" action="index.php" data-confirm="Delete this product?"><input type="hidden" name="action" value="delete_product"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['product_id'] ?>"><button class="btn tiny danger-btn" type="submit">Delete</button></form></td><?php endif; ?></tr><?php endforeach; ?>
</tbody></table></div><p class="empty-search" id="emptySearch" hidden>No matching products found.</p></div>
