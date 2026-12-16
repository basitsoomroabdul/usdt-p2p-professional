<?php require 'bootstrap.php'; if(empty($_SESSION['admin_id'])) out(['authenticated'=>false]); out(['authenticated'=>true,'name'=>$_SESSION['admin_name']??'Admin']);
