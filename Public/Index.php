<?php
session_start();
require_once __DIR__ . '/../App/Controllers/MemberController.php';

$controller = new MemberController();

match ($_GET['action'] ?? 'create') {
    'store' => $controller->store(),
    default => $controller->create(),
};