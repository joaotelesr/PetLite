<?php
// admin/logout.php
session_start();

// 1) apaga os dados guardados na sessão
$_SESSION = [];

// 2) apaga o cookie da sessão no navegador
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}

// 3) destrói a sessão no servidor e volta para o login
session_destroy();
header('Location: login.php');
exit;
