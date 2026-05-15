<?php require_once(dirname(__DIR__, 2) . '/necsup-api/base.php');

header("Access-Control-Allow-Origin: https://necsup.com");
header("Access-Control-Allow-Methods: POST");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

$mail = $_SERVER['HTTP_2FAMAIL'] ?? '';
$action = $_SERVER['HTTP_ACTIONSTR'] ?? '';

sendOTC($mail, $action);