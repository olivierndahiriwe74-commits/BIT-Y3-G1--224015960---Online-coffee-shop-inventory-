<?php
class StockController {
    public static function save(): void {
        global $pdo;
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) require_admin();

        $product = (int)($_POST['product_id'] ?? 0);
        $supplier = ($_POST['supplier_id'] ?? '') === '' ? null : (int)$_POST['supplier_id'];
        $totalAmountRaw = trim((string)($_POST['total_amount'] ?? ''));
        $totalAmount = filter_var($totalAmountRaw, FILTER_VALIDATE_FLOAT);
        $type = $_POST['type'] ?? '';
        if ($type === 'OUT') $supplier = null;
        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
        $date = post_string('movement_date', 25);

        if (!$product || !in_array($type, ['IN','OUT'], true) || $quantity === false || $quantity < 1 || !$date || $totalAmount === false || $totalAmount < 0 || !preg_match('/^\d+(\.\d{1,2})?$/', $totalAmountRaw) || ($supplier !== null && $supplier < 1)) {
            flash('Enter a product, movement type, positive quantity, valid total amount and date.', 'error');
            redirect('index.php?page=stock');
        }
        if ($supplier !== null) {
            $check = $pdo->prepare('SELECT COUNT(*) FROM suppliers WHERE supplier_id=?');
            $check->execute([$supplier]);
            if (!(int)$check->fetchColumn()) { flash('Selected supplier was not found.', 'error'); redirect('index.php?page=stock'); }
        }

        try {
            $pdo->beginTransaction();
            if ($id) {
                $old = $pdo->prepare('SELECT * FROM stock_movements WHERE movement_id=? FOR UPDATE');
                $old->execute([$id]);
                $previous = $old->fetch();
                if (!$previous) throw new RuntimeException('Movement not found.');
                self::adjust((int)$previous['product_id'], $previous['type'] === 'IN' ? -(int)$previous['quantity'] : (int)$previous['quantity']);
                $stmt = $pdo->prepare('UPDATE stock_movements SET product_id=?,supplier_id=?,type=?,quantity=?,total_amount=?,movement_date=? WHERE movement_id=?');
                $stmt->execute([$product, $supplier, $type, $quantity, number_format((float)$totalAmount, 2, '.', ''), $date, $id]);
            } else {
                $stmt = $pdo->prepare('INSERT INTO stock_movements(product_id,supplier_id,type,quantity,total_amount,movement_date) VALUES(?,?,?,?,?,?)');
                $stmt->execute([$product, $supplier, $type, $quantity, number_format((float)$totalAmount, 2, '.', ''), $date]);
            }
            self::adjust($product, $type === 'IN' ? $quantity : -$quantity);
            $pdo->commit();
            flash('Stock movement saved and product stock updated.');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            flash($e instanceof RuntimeException ? $e->getMessage() : 'Stock movement failed. Check available stock and selected records.', 'error');
        }
        redirect('index.php?page=stock');
    }

    private static function adjust(int $productId, int $delta): void {
        global $pdo;
        $stmt = $pdo->prepare('SELECT stock FROM products WHERE product_id=? FOR UPDATE');
        $stmt->execute([$productId]);
        $row = $stmt->fetch();
        if (!$row) throw new RuntimeException('Selected product does not exist.');
        $new = (int)$row['stock'] + $delta;
        if ($new < 0) throw new RuntimeException('Insufficient stock. An outgoing movement cannot make stock negative.');
        $update = $pdo->prepare('UPDATE products SET stock=? WHERE product_id=?');
        $update->execute([$new, $productId]);
    }

    public static function delete(): void {
        require_admin();
        global $pdo;
        $id = (int)($_POST['id'] ?? 0);
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('SELECT * FROM stock_movements WHERE movement_id=? FOR UPDATE');
            $stmt->execute([$id]);
            $m = $stmt->fetch();
            if (!$m) throw new RuntimeException('Movement not found.');
            self::adjust((int)$m['product_id'], $m['type'] === 'IN' ? -(int)$m['quantity'] : (int)$m['quantity']);
            $del = $pdo->prepare('DELETE FROM stock_movements WHERE movement_id=?');
            $del->execute([$id]);
            $pdo->commit();
            flash('Movement deleted and stock reversed.');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            flash($e instanceof RuntimeException ? $e->getMessage() : 'Could not delete movement.', 'error');
        }
        redirect('index.php?page=stock');
    }
}
