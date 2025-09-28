<?php
require_once __DIR__ . '/config.php';
session_start();

function current_user(){ return $_SESSION['user'] ?? null; }
function require_login(){
  if (!isset($_SESSION['user'])) {
    header("Location: /hr-system/login.php");
    exit;
  }
}
