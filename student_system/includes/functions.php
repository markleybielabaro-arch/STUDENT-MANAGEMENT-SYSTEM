<?php
if(session_status() === PHP_SESSION_NONE) { session_start(); }

// Escape HTML
function e($str){ return htmlspecialchars($str, ENT_QUOTES, 'UTF-8'); }

// Login check
function require_login(){
    if(!isset($_SESSION['user'])){
        header('Location: login_register.php'); exit;
    }
}

// Check admin
function is_admin(){ return ($_SESSION['user']['role'] ?? '') === 'admin'; }

// Allowed blocks (this must exist!)
function allowed_blocks(){
    $blocks = $_SESSION['user']['blocks'] ?? '';
    if(is_array($blocks)) return $blocks;
    if(empty($blocks)) return [];
    return explode(',', $blocks);
}

// Average calculation
function calc_avg($prelim, $midterm, $final){
    return round((floatval($prelim) + floatval($midterm) + floatval($final)) / 3, 2);
}

// Audit log
function audit($pdo, $user_id, $action, $description){
    $stmt = $pdo->prepare("INSERT INTO audit_log (user_id, action, description, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$user_id, $action, $description]);
}
