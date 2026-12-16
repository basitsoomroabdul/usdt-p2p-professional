<?php require 'bootstrap.php';
$b=body(); $q=$pdo->prepare("SELECT * FROM admin_users WHERE email=? AND status='active' LIMIT 1"); $q->execute([trim($b['email']??'')]); $a=$q->fetch();
// For a fresh install, use the seeded admin account after replacing its hash with a known password hash.
if(!$a || !password_verify($b['password']??'', $a['password_hash'])) out(['error'=>'Invalid email or password'],401);
session_regenerate_id(true); $_SESSION['admin_id']=$a['id']; $_SESSION['admin_name']=$a['name']; out(['ok'=>true,'admin'=>['name'=>$a['name'],'role'=>$a['role']]]);
