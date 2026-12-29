<?php

session_start();

require_once __DIR__ . '/App/Controller/MemberController.php';

$controller = new MemberController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->store();
}

$controller->create();
