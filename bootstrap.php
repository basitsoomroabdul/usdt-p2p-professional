<?php
session_start(); header('Content-Type: application/json; charset=utf-8');
require_once __DIR__.'/../config/db.php';
function out($data,$code=200){http_response_code($code);echo json_encode($data);exit;}
function admin(){if(empty($_SESSION['admin_id'])) out(['error'=>'Authentication required'],401);}
function body(){return json_decode(file_get_contents('php://input'),true)??[];}
