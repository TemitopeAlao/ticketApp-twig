if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Render function
function render($template, $data = []) {
    extract($data); // Makes $tickets, $ticketToEdit, etc. available in template

    // Full path to templates folder
    $templatePath = __DIR__ . '/../templates/' . $template;

    if (!file_exists($templatePath)) {
        die("Template not found: $templatePath");
    }

    include $templatePath;
}

// Auth check
function requireAuth() {
    if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
        header('Location: /auth/login');
        exit;
    }
}
