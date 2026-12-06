<?php
require_once dirname(__DIR__).'/app/bootstrap.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Metode tidak diizinkan.');}
require_post();unset($_SESSION['customer']);session_regenerate_id(true);flash('success','Anda telah keluar dari akun pembeli.');go('shop.php');
