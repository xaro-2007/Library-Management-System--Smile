<?php

session_start();

require_once dirname(__DIR__) . '/App/Config/Database.php';
require_once dirname(__DIR__) . '/App/Models/Book.php';
require_once dirname(__DIR__) . '/App/Controllers/BookController.php';

$page = $_GET['page'] ?? 'books';
$action = $_GET['action'] ?? 'index';

if ($page === 'books') {
    $controller = new BookController();

    if ($action === 'api_list') {
        $controller->apiList();
    } elseif ($action === 'api_store') {
        $controller->apiStore();
    } elseif ($action === 'api_update') {
        $controller->apiUpdate();
    } elseif ($action === 'api_delete') {
        $controller->apiDelete();
    } else {
        $controller->index();
    }
} else {
    http_response_code(404);
    echo 'Không tìm thấy trang.';
}
