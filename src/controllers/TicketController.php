<?php
namespace Controllers;

require_once __DIR__ . 'src/../includes/helper.php';

class TicketController {

    // Get all tickets from session
    public static function getTickets() {
        return $_SESSION['tickets'] ?? [];
    }

    // Save tickets to session
    public static function saveTickets($tickets) {
        $_SESSION['tickets'] = $tickets;
    }

    // Calculate stats
    public static function calculateStats($tickets) {
        return [
            'total' => count($tickets),
            'open' => count(array_filter($tickets, fn($t) => $t['status'] === 'open')),
            'in_progress' => count(array_filter($tickets, fn($t) => $t['status'] === 'in_progress')),
            'closed' => count(array_filter($tickets, fn($t) => $t['status'] === 'closed')),
        ];
    }

    // Show ticket list
    public static function list() {
        requireAuth();
        $tickets = self::getTickets();
        $stats = self::calculateStats($tickets);

        render('tickets/tickets-list.twig', [
            'tickets' => $tickets,
            'ticketToEdit' => null,
            'stats' => $stats,
            'errors' => []
        ]);
    }

    // Show edit form
    public static function edit($id) {
        requireAuth();
        $tickets = self::getTickets();

        if (!isset($tickets[$id])) {
            header('Location: /tickets');
            exit;
        }

        render('tickets/tickets-form.twig', [
            'tickets' => $tickets,
            'ticketToEdit' => $tickets[$id],
            'errors' => []
        ]);
    }

    // Create new ticket
    public static function create() {
        requireAuth();
        $tickets = self::getTickets();

        $id = uniqid();
        $ticket = [
            'id' => $id,
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'status' => $_POST['status'] ?? 'open',
            'priority' => $_POST['priority'] ?? 'normal',
            'createdAt' => date('Y-m-d H:i:s')
        ];

        // Basic validation
        $errors = [];
        if (!$ticket['title']) $errors[] = "Title is required";

        if ($errors) {
            render('tickets/tickets-form.twig', [
                'tickets' => $tickets,
                'ticketToEdit' => $ticket,
                'errors' => $errors
            ]);
            return;
        }

        $tickets[$id] = $ticket;
        self::saveTickets($tickets);
        header('Location: /tickets');
        exit;
    }

    // Update existing ticket
    public static function update($id) {
        requireAuth();
        $tickets = self::getTickets();

        if (!isset($tickets[$id])) {
            header('Location: /tickets');
            exit;
        }

        $tickets[$id]['title'] = trim($_POST['title'] ?? '');
        $tickets[$id]['description'] = trim($_POST['description'] ?? '');
        $tickets[$id]['status'] = $_POST['status'] ?? 'open';
        $tickets[$id]['priority'] = $_POST['priority'] ?? 'normal';

        // Basic validation
        $errors = [];
        if (!$tickets[$id]['title']) $errors[] = "Title is required";

        if ($errors) {
            render('tickets/tickets-form.twig', [
                'tickets' => $tickets,
                'ticketToEdit' => $tickets[$id],
                'errors' => $errors
            ]);
            return;
        }

        self::saveTickets($tickets);
        header('Location: /tickets');
        exit;
    }

    // Delete ticket
    public static function delete($id) {
        requireAuth();
        $tickets = self::getTickets();

        if (isset($tickets[$id])) {
            unset($tickets[$id]);
            self::saveTickets($tickets);
        }

        header('Location: /tickets');
        exit;
    }
}
