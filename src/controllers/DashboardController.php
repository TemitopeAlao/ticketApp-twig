<?php
namespace Controllers;

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/TicketController.php';

class DashboardController {
    public static function index() {
        if (!session_id()) session_start();
        requireAuth();

        $tickets = TicketController::getTickets();

        $stats = [
            'total' => count($tickets),
            'open' => count(array_filter($tickets, fn($t) => $t['status'] === 'open')),
            'in_progress' => count(array_filter($tickets, fn($t) => $t['status'] === 'in_progress')),
            'closed' => count(array_filter($tickets, fn($t) => $t['status'] === 'closed')),
        ];

        return [
            'template' => 'pages/dashboard.twig',
            'data' => [
                'user' => $_SESSION['user'] ?? null,
                'stats' => $stats,
                'tickets' => $tickets
            ]
        ];
    }
}
