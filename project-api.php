<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once 'common/crud.php';

$projects = get_admin_projects();

echo json_encode($projects ?: [], JSON_UNESCAPED_UNICODE);
?>