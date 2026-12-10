<?php
class Model {
    protected static function db(): PDO {
        global $pdo;
        return $pdo;
    }
    public static function all(string $table): array {
        $allowed = ['products','suppliers','users','stock_movements'];
        if (!in_array($table, $allowed, true)) throw new InvalidArgumentException('Invalid table');
        if ($table === 'stock_movements') {
            return self::db()->query("SELECT sm.*, p.name AS product_name, s.name AS supplier_name
                FROM stock_movements sm JOIN products p ON p.product_id=sm.product_id
                LEFT JOIN suppliers s ON s.supplier_id=sm.supplier_id
                ORDER BY sm.movement_date DESC, sm.movement_id DESC")->fetchAll();
        }
        if ($table === 'users') return self::db()->query("SELECT user_id, username, email, role, created_at FROM users ORDER BY user_id DESC")->fetchAll();
        return self::db()->query("SELECT * FROM {$table} ORDER BY " . ($table === 'products' ? 'product_id' : 'supplier_id') . " DESC")->fetchAll();
    }
    public static function find(string $table, int $id): ?array {
        $keys = ['products'=>'product_id','suppliers'=>'supplier_id','users'=>'user_id','stock_movements'=>'movement_id'];
        if (!isset($keys[$table])) throw new InvalidArgumentException('Invalid table');
        $stmt = self::db()->prepare("SELECT * FROM {$table} WHERE {$keys[$table]} = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
}
