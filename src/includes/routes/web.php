<?php
use Controllers\AuthController;
use Controllers\DashboardController;
use Controllers\TicketController;

require_once __DIR__ . '/../Router.php';
require_once __DIR__ . '/../../controllers/TicketController.php';
require_once __DIR__ . '/../../controllers/DashboardController.php';
require_once __DIR__ . '/../../controllers/AuthController.php';

$router = new Router();

// Landing
$router->get('/', fn() => ['template' => 'pages/landing.twig']);

// Auth
$router->get('/auth/login', [AuthController::class, 'loginPage']);
$router->post('/auth/login', [AuthController::class, 'login']);
$router->get('/auth/signup', [AuthController::class, 'signupPage']);
$router->post('/auth/signup', [AuthController::class, 'signup']);
$router->post('/logout', [AuthController::class, 'logout']);

// Dashboard
$router->get('/dashboard', [DashboardController::class, 'index']);

// Tickets
$router->get('/tickets', [TicketController::class, 'list']);
$router->post('/tickets/create', [TicketController::class, 'create']);
$router->get('/tickets/edit/{id}', [TicketController::class, 'edit']);
$router->post('/tickets/update/{id}', [TicketController::class, 'update']);
$router->post('/tickets/delete/{id}', [TicketController::class, 'delete']);

return $router;
