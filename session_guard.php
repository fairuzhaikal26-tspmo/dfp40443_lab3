<?php
const TIMEOUT = 900; // This is 15 minutes in seconds. 60 * 15 = 900
date_default_timezone_set('Asia/Kuala_Lumpur');

// Secure session cookie creation
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']), // Will activate with HTTPS
]);
session_start();

/** Ends the session */
function end_session(): void
{
    session_unset();
    setcookie(session_name(), '', time() - 3600, '/'); //Delete the existing cookie
    session_destroy();
}

/** Only allows logged-in users */
function require_login(): void
{
    if(($_SESSION['authenticated'] ?? false) !== true){
        header('Location: login.php?error=login');
        exit;
    }
    if(time() - $_SESSION['last_activity'] > TIMEOUT){
        header('Location: login.php?error=timeout');
        end_session();
        exit;
    }
    $_SESSION['last_activity'] = time();

}