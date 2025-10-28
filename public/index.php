<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include helper first
require_once __DIR__ . '/../src/includes/helper.php';

// Then include router and controllers
require_once __DIR__ . '/../src/includes/Router.php';
require_once __DIR__ . '/../src/controllers/TicketController.php';

use Includes\Router;
use Controllers\TicketController;

// Instantiate router
$router = new Router();

// Example route
$router->get('/', function() {
    render('pages/landing.twig', []); // render() must exist here
});

// Dispatch
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
