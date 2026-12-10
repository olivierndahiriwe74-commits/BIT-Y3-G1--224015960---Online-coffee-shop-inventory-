<?php
class DashboardController {
    public static function stats(): array {
        global $pdo;
        return [
            'products'=>(int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn(),
            'suppliers'=>(int)$pdo->query('SELECT COUNT(*) FROM suppliers')->fetchColumn(),
            'low_stock'=>(int)$pdo->query('SELECT COUNT(*) FROM products WHERE stock <= reorder_level')->fetchColumn(),
            'units'=>(int)$pdo->query('SELECT COALESCE(SUM(stock),0) FROM products')->fetchColumn(),
        ];
    }
}
