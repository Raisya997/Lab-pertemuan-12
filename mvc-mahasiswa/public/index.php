<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/../app/Core/helpers.php';
require __DIR__ . '/../app/Core/Database.php';
require __DIR__ . '/../app/Core/Router.php';
require __DIR__ . '/../app/Models/Mahasiswa.php';
require __DIR__ . '/../app/Controllers/HomeController.php';
require __DIR__ . '/../app/Controllers/MahasiswaController.php';

$router = new Router();
$router->get('/', [HomeController::class, 'index']);
$router->get('/mahasiswa', [MahasiswaController::class, 'index']);
$router->get('/mahasiswa/create', [MahasiswaController::class, 'create']);
$router->post('/mahasiswa/store', [MahasiswaController::class, 'store']);
$router->get('/mahasiswa/edit', [MahasiswaController::class, 'edit']);
$router->post('/mahasiswa/update', [MahasiswaController::class, 'update']);
$router->post('/mahasiswa/delete', [MahasiswaController::class, 'delete']);
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
