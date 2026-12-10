<?php
class CrudController {
    public static function save(string $entity): void {
        global $pdo;
        if ($entity === 'products') {
            require_admin();
            $id=(int)($_POST['id'] ?? 0); $name=post_string('name',120); $category=post_string('category',80);
            $price=filter_var($_POST['price'] ?? null,FILTER_VALIDATE_FLOAT);
            $initialStock=filter_var($_POST['initial_stock'] ?? 0,FILTER_VALIDATE_INT);
            if (!$name || !$category || $price===false || $price<0 || (!$id && ($initialStock===false || $initialStock<0))) {
                flash('Please enter a product name, category, valid opening stock and non-negative price.','error'); redirect('index.php?page=products');
            }
            if ($id) {
                $stmt=$pdo->prepare('UPDATE products SET name=?,category=?,price=? WHERE product_id=?');
                $stmt->execute([$name,$category,$price,$id]);
            } else {
                // The alert threshold remains at the database default (5). Opening stock is
                // also written as an IN movement so the stock audit trail stays complete.
                $pdo->beginTransaction();
                try {
                    $stmt=$pdo->prepare('INSERT INTO products(name,category,stock,reorder_level,price) VALUES(?,?,0,5,?)');
                    $stmt->execute([$name,$category,$price]);
                    $newProductId=(int)$pdo->lastInsertId();
                    if ($initialStock>0) {
                        $movement=$pdo->prepare("INSERT INTO stock_movements(product_id,type,quantity,movement_date) VALUES(?,'IN',?,CURDATE())");
                        $movement->execute([$newProductId,$initialStock]);
                        $update=$pdo->prepare('UPDATE products SET stock=? WHERE product_id=?');
                        $update->execute([$initialStock,$newProductId]);
                    }
                    $pdo->commit();
                } catch (Throwable $e) { if($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
            }
            flash('Product saved successfully.'); redirect('index.php?page=products');
        }
        if ($entity === 'suppliers') {
            require_admin();
            $id=(int)($_POST['id'] ?? 0); $name=post_string('name',120); $phone=post_string('phone',30); $email=post_string('email',190);
            if (!$name || ($email && !valid_email($email))) { flash('Enter a supplier name and a valid email address.','error'); redirect('index.php?page=suppliers'); }
            if ($id) {
                $stmt=$pdo->prepare('UPDATE suppliers SET name=?,phone=?,email=? WHERE supplier_id=?'); $stmt->execute([$name,$phone?:null,$email?:null,$id]);
            } else {
                $stmt=$pdo->prepare('INSERT INTO suppliers(name,phone,email) VALUES(?,?,?)'); $stmt->execute([$name,$phone?:null,$email?:null]);
            }
            flash('Supplier saved successfully.'); redirect('index.php?page=suppliers');
        }
        if ($entity === 'users') {
            require_admin();
            $id=(int)($_POST['id'] ?? 0); $username=post_string('username',80); $email=post_string('email',190);
            $role=($_POST['role'] ?? 'staff') === 'admin' ? 'admin' : 'staff'; $password=(string)($_POST['password'] ?? '');
            if (!$username || !valid_email($email) || (!$id && strlen($password)<8) || ($password!=='' && strlen($password)<8)) {
                flash('Enter valid user details. New passwords must contain at least 8 characters.','error'); redirect('index.php?page=users');
            }
            if ($id && $id === (int)current_user()['user_id'] && $role !== 'admin') { flash('You cannot remove your own administrator role.','error'); redirect('index.php?page=users'); }
            try {
                if ($id) {
                    if ($password!=='') {
                        $stmt=$pdo->prepare('UPDATE users SET username=?,email=?,role=?,password_hash=? WHERE user_id=?');
                        $stmt->execute([$username,$email,$role,password_hash($password,PASSWORD_DEFAULT),$id]);
                    } else {
                        $stmt=$pdo->prepare('UPDATE users SET username=?,email=?,role=? WHERE user_id=?');
                        $stmt->execute([$username,$email,$role,$id]);
                    }
                } else {
                    $stmt=$pdo->prepare('INSERT INTO users(username,email,password_hash,role) VALUES(?,?,?,?)');
                    $stmt->execute([$username,$email,password_hash($password,PASSWORD_DEFAULT),$role]);
                }
                flash('User saved successfully.');
            } catch (PDOException $e) { flash('That username or email may already exist.','error'); }
            redirect('index.php?page=users');
        }
    }
    public static function delete(string $entity): void {
        global $pdo;
        $id=(int)($_POST['id'] ?? 0);
        if ($id<1) { flash('Invalid record.','error'); redirect('index.php?page='.$entity); }
        if ($entity==='users') {
            require_admin();
            if ($id===(int)current_user()['user_id']) { flash('You cannot delete your own account while signed in.','error'); redirect('index.php?page=users'); }
            $stmt=$pdo->prepare('DELETE FROM users WHERE user_id=?'); $stmt->execute([$id]);
        } elseif ($entity==='products') {
            require_admin();
            $stmt=$pdo->prepare('DELETE FROM products WHERE product_id=?');
            try { $stmt->execute([$id]); } catch (PDOException $e) { flash('Cannot delete a product that has stock movement history.','error'); redirect('index.php?page=products'); }
        } elseif ($entity==='suppliers') {
            require_admin();
            $stmt=$pdo->prepare('DELETE FROM suppliers WHERE supplier_id=?'); $stmt->execute([$id]);
        } else { http_response_code(400); exit('Invalid entity'); }
        flash(ucfirst(rtrim($entity,'s')) . ' deleted successfully.');
        redirect('index.php?page='.$entity);
    }
}
