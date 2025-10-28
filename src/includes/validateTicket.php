<?php
function validateTicket(array $ticket): array {
    $errors = [];

    // Title: required, min 3 chars
    if (!isset($ticket['title']) || trim($ticket['title']) === '' || strlen(trim($ticket['title'])) < 3) {
        $errors['title'] = "Title is required and must be at least 3 characters.";
    }

    // Status: must be open, in_progress, or closed
    $allowed = ['open', 'in_progress', 'closed'];
    if (!isset($ticket['status']) || !in_array($ticket['status'], $allowed)) {
        $errors['status'] = "Status is required. Use open, in_progress, or closed.";
    }

    // Description: optional, max 1000 chars
    if (isset($ticket['description']) && strlen($ticket['description']) > 1000) {
        $errors['description'] = "Description is too long (max 1000 characters).";
    }

    return $errors;
}
