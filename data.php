<?php require 'bootstrap.php'; admin();
$type=$_GET['type']??'';
switch($type){
case 'users': $rows=$pdo->query('SELECT id,name,email,status,referral_code,created_at FROM users ORDER BY id DESC LIMIT 200')->fetchAll(); break;
case 'orders': $rows=$pdo->query('SELECT o.id,o.order_code,o.type,o.amount,o.network,o.status,o.tx_hash,o.created_at,u.name,u.email FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC LIMIT 200')->fetchAll(); break;
case 'ledger': $rows=$pdo->query('SELECT l.*,u.name,u.email FROM ledger_entries l JOIN users u ON u.id=l.user_id ORDER BY l.id DESC LIMIT 200')->fetchAll(); break;
case 'referrals': $rows=$pdo->query('SELECT r.*,a.name AS referrer,b.name AS referred FROM referrals r JOIN users a ON a.id=r.referrer_id JOIN users b ON b.id=r.referred_user_id ORDER BY r.id DESC LIMIT 200')->fetchAll(); break;
case 'admins': $rows=$pdo->query('SELECT id,name,email,role,status,created_at FROM admin_users ORDER BY id')->fetchAll(); break;
case 'reviews': $rows=$pdo->query('SELECT r.*,o.order_code,o.type,o.amount,a.name AS admin_name FROM order_reviews r JOIN orders o ON o.id=r.order_id JOIN admin_users a ON a.id=r.admin_id ORDER BY r.id DESC LIMIT 200')->fetchAll(); break;
case 'sessions': $rows=$pdo->query('SELECT s.id,u.name,u.email,s.ip_address,s.user_agent,s.logged_in_at,s.logged_out_at FROM login_sessions s JOIN users u ON u.id=s.user_id ORDER BY s.id DESC LIMIT 200')->fetchAll(); break;
case 'networks': $rows=$pdo->query('SELECT * FROM networks ORDER BY id')->fetchAll(); break;
default: out(['error'=>'Unknown data type'],400);
} out(['rows'=>$rows]);
