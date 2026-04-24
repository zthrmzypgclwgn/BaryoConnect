<?php
// session_handler.php
session_set_cookie_params(0, '/BaryoConnect/');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>