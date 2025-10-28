<?php
namespace Controllers;

class ToastController
{
    public static function show($message, $type = 'info')
    {
        if (!session_id()) session_start();

        $_SESSION['flash'] = [
            'message' => $message,
            'type' => $type
        ];
    }

    public static function get()
    {
        if (!session_id()) session_start();

        $flash = $_SESSION['flash'] ?? null;

        // Remove flash message after one use
        unset($_SESSION['flash']);

        return $flash;
    }
}
