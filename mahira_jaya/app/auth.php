<?php
declare(strict_types=1);
function current_user(): ?array { return $_SESSION['user']??null; }
function current_customer(): ?array { return $_SESSION['customer']??null; }
function require_login(): void { if(!current_user()) { flash('error','Silakan login terlebih dahulu.'); go('login.php'); } }
function require_customer(): void { if(!current_customer()) { flash('error','Masuk atau buat akun pembeli terlebih dahulu sebelum checkout.'); go('buyer_login.php'); } }
function require_role(string ...$roles): void { require_login(); if(!in_array(current_user()['role']??'', $roles,true)){http_response_code(403);exit('403 — Hak akses tidak mencukupi.');} }
function login_attempt(string $username,string $password): bool {
 $st=db()->prepare('SELECT id,full_name,username,password_hash,role,is_active,profile_photo_url FROM users WHERE username=? LIMIT 1');$st->execute([$username]);$u=$st->fetch();
 if(!$u || (int)$u['is_active']!==1 || !password_verify($password,$u['password_hash']))return false;
 session_regenerate_id(true);$_SESSION['user']=['id'=>(int)$u['id'],'full_name'=>$u['full_name'],'username'=>$u['username'],'role'=>$u['role'],'profile_photo_url'=>$u['profile_photo_url']];unset($_SESSION['_csrf']);return true;
}
function customer_login_attempt(string $email,string $password): bool {
 $st=db()->prepare('SELECT id,full_name,email,password_hash,is_active,profile_photo_url FROM buyer_accounts WHERE email=? LIMIT 1');$st->execute([$email]);$customer=$st->fetch();
 if(!$customer||(int)$customer['is_active']!==1||!password_verify($password,$customer['password_hash']))return false;
 session_regenerate_id(true);$_SESSION['customer']=['id'=>(int)$customer['id'],'full_name'=>$customer['full_name'],'email'=>$customer['email'],'profile_photo_url'=>$customer['profile_photo_url']];unset($_SESSION['_csrf']);return true;
}
