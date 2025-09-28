<?php
require_once __DIR__ . '/auth.php';
session_unset();
session_destroy();
header("Location: /hr-system/login.php");
exit;
