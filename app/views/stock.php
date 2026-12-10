<?php
$rows = Model::all('stock_movements');
$edit = isset($_GET['edit']) ? Model::find('stock_movements', (int)$_GET['edit']) : null;
$products = $pdo->query('SELECT product_id,name,stock FROM products ORDER BY name')->fetchAll();
$suppliers = $pdo->query('SELECT supplier_id,name FROM suppliers ORDER BY name')->fetchAll();
$isAdmin = (current_user()['role'] ?? '') === 'admin';
?>
<div class="welcome-row"><div><h2>Stock activity</h2><p class="muted">Record purchases received and sales or stock issued.</p></div></div>
<div class="panel form-panel"><div class="panel-heading"><div><h3><?= $edit ? 'Edit stock movement' : 'Record stock movement' ?></h3><p class="muted">Incoming stock increases inventory; outgoing stock decreases it.</p></div></div>
<?php if (!$products): ?><div class="empty-state">Add a product before recording a stock movement.</div><?php else: ?>
<form method="post" action="index.php" class="form-grid" data-validate>
<input type="hidden" name="action" value="save_movement" id="movementFormAction"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)($edit['movement_id'] ?? 0) ?>">
<label>Product<select name="product_id" required><option value="">Choose product</option><?php foreach ($products as $p): ?><option value="<?= (int)$p['product_id'] ?>" <?= (int)($edit['product_id'] ?? 0) === (int)$p['product_id'] ? 'selected' : '' ?>><?= e($p['name']) ?> (stock: <?= (int)$p['stock'] ?>)</option><?php endforeach; ?></select></label>
<label>Movement type<select name="type" required><option value="IN" <?= ($edit['type'] ?? 'IN') === 'IN' ? 'selected' : '' ?>>Stock received (IN)</option><option value="OUT" <?= ($edit['type'] ?? '') === 'OUT' ? 'selected' : '' ?>>Stock issued / sale (OUT)</option></select></label>
<label>Quantity<input type="number" name="quantity" min="1" step="1" required value="<?= e($edit['quantity'] ?? '') ?>"></label>
<label id="supplierField">Supplier <small>(for stock received)</small><select name="supplier_id"><option value="">Not specified</option><?php foreach ($suppliers as $s): ?><option value="<?= (int)$s['supplier_id'] ?>" <?= (int)($edit['supplier_id'] ?? 0) === (int)$s['supplier_id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option><?php endforeach; ?></select></label>
<label>Total Amount (RWF)<input type="number" name="total_amount" min="0" step="0.01" required placeholder="Enter total amount" value="<?= e($edit['total_amount'] ?? '') ?>"></label>
<label>Movement date<input type="date" name="movement_date" required value="<?= e($edit['movement_date'] ?? date('Y-m-d')) ?>"></label>
<div class="form-actions"><button class="btn primary" type="submit"><?= $edit ? 'Update movement' : '＋ Save movement' ?></button><?php if ($edit): ?><a class="btn light" href="index.php?page=stock">Cancel</a><?php endif; ?></div>
</form><?php endif; ?></div>
<div class="panel"><div class="panel-heading"><div><h3>Movement history <span class="count"><?= count($rows) ?></span></h3><p class="muted">Stock changes recorded in the system.</p></div><input class="search-input" type="search" data-filter-table="movementsTable" placeholder="Search movements..."></div>
<div class="table-wrap"><table id="movementsTable"><thead><tr><th>Date</th><th>Product</th><th>Type</th><th>Quantity</th><th>Supplier</th><th>Total Amount (RWF)</th><th><?= $isAdmin ? 'Actions' : 'Access' ?></th></tr></thead><tbody>
<?php foreach ($rows as $m): ?><tr><td><?= e($m['movement_date']) ?></td><td><strong><?= e($m['product_name']) ?></strong></td><td><span class="pill <?= $m['type'] === 'IN' ? 'success' : 'neutral' ?>"><?= $m['type'] === 'IN' ? 'Stock received (IN)' : 'Stock issued / sale (OUT)' ?></span></td><td><?= (int)$m['quantity'] ?></td><td><?= e($m['supplier_name'] ?? '—') ?></td><td><?= number_format((float)($m['total_amount'] ?? 0), 2) ?></td>
<?php if ($isAdmin): ?><td class="actions"><a class="btn tiny light" href="index.php?page=stock&edit=<?= (int)$m['movement_id'] ?>">Edit</a><form method="post" action="index.php" data-confirm="Delete this movement and reverse its stock effect?"><input type="hidden" name="action" value="delete_movement"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$m['movement_id'] ?>"><button class="btn tiny danger-btn">Delete</button></form></td><?php else: ?><td><span class="muted">View only</span></td><?php endif; ?></tr><?php endforeach; ?>
</tbody></table></div></div>
