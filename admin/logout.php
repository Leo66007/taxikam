<?php
require dirname(__DIR__) . '/config.php';
unset($_SESSION['tk_admin']);
session_regenerate_id(true);
header('Location: index.php');
exit;
