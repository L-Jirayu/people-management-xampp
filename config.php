<?php
define("DB_HOST", "127.0.0.1");
define("DB_NAME", "hr_demo");
define("DB_USER", "root");
define("DB_PASS", "");

$MOCK_USER = [
  "username" => "admin",
  "password" => "1234",
  "role"     => "admin"
];

ini_set('display_errors', 1);
error_reporting(E_ALL);

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
