<?php
$low = $pdo->query('SELECT * FROM products WHERE stock <= reorder_level ORDER BY stock ASC LIMIT 8')->fetchAll();
$recent = $pdo->query("SELECT sm.*,p.name product_name FROM stock_movements sm JOIN products p ON p.product_id=sm.product_id ORDER BY movement_date DESC,movement_id DESC LIMIT 6")->fetchAll();
?>
<div class="welcome-row"><div><h2>Your inventory at a glance</h2><p class="muted">A clear view of what is happening in your coffee shop.</p></div><a class="btn primary" href="index.php?page=stock">＋ Record movement</a></div>
<div class="stat-grid">
<div class="stat-card"><span class="stat-icon">▤</span><p>Total products</p><strong><?= $stats['products'] ?></strong><small>Registered products</small></div>
<div class="stat-card"><span class="stat-icon">♧</span><p>Suppliers</p><strong><?= $stats['suppliers'] ?></strong><small>Business partners</small></div>
<div class="stat-card warning-card"><span class="stat-icon">!</span><p>Low-stock items</p><strong><?= $stats['low_stock'] ?></strong><small>Automatic low-stock alerts</small></div>
<div class="stat-card"><span class="stat-icon">▥</span><p>Units in stock</p><strong><?= number_format($stats['units']) ?></strong><small>Total inventory units</small></div>
</div>
<div class="content-grid">
<div class="panel"><div class="panel-heading"><div><h3>Low-stock alerts</h3><p class="muted">Products that may need restocking</p></div><a href="index.php?page=products">View all</a></div>
<?php if (!$low): ?><div class="empty-state">No products currently need restocking. Nice work!</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Product</th><th>In stock</th><th>Alert threshold</th><th>Status</th></tr></thead><tbody><?php foreach($low as $p): ?><tr><td><strong><?= e($p['name']) ?></strong><small><?= e($p['category']) ?></small></td><td><?= (int)$p['stock'] ?></td><td><?= (int)$p['reorder_level'] ?></td><td><span class="pill danger">Restock</span></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></div>
<div class="panel"><div class="panel-heading"><div><h3>Recent movements</h3><p class="muted">Latest stock activity</p></div><a href="index.php?page=stock">View all</a></div>
<?php if (!$recent): ?><div class="empty-state">No stock movements recorded yet.</div><?php else: ?><div class="activity-list"><?php foreach($recent as $m): ?><div class="activity-item"><span class="movement-dot <?= $m['type']==='IN'?'in':'out' ?>"><?= $m['type']==='IN'?'↓':'↑' ?></span><div><strong><?= e($m['product_name']) ?></strong><small><?= e($m['movement_date']) ?></small></div><b class="<?= $m['type']==='IN'?'positive':'negative' ?>"><?= $m['type']==='IN'?'+':'−' ?><?= (int)$m['quantity'] ?></b></div><?php endforeach; ?></div><?php endif; ?></div>
</div>