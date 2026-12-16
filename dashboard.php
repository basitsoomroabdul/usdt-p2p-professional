<?php require 'bootstrap.php'; admin();
$users=(int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(); $active=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE status='active'")->fetchColumn(); $orders=(int)$pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(); $pending=(int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status IN ('pending','under_review')")->fetchColumn();
$recent=$pdo->query('SELECT o.order_code,o.type,o.amount,o.network,o.status,o.created_at,u.name,u.email FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC LIMIT 8')->fetchAll();
out(['stats'=>['users'=>$users,'active'=>$active,'orders'=>$orders,'pending'=>$pending],'recent'=>$recent]);
