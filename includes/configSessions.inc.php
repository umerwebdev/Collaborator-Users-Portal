<?php


    ini_set('session.use_only_cookies', 1);
    ini_set('session.use_strict_mode', 1);

    session_set_cookie_params([
        'lifetime' => 1800,
        'domain' => 'localhost',
        'path' => '/',
        'secure' => true,
        'httponly' => true
    ]);

    session_start();


// Session regeneration logic
// if (isset($_SESSION['user_id'])) {
//     if (!isset($_SESSION['last_regeneration'])) {
//         regenerate_session_id_loggedIn();
//     } else {
//         $interval = 60 * 30;
//         if (time() - $_SESSION['last_regeneration'] >= $interval) {
//             regenerate_session_id_loggedIn();
//         }
//     }
// } else {
//     if (!isset($_SESSION['last_regeneration'])) {
//         regenerate_session_id();
//     } else {
//         $interval = 60 * 30;
//         if (time() - $_SESSION['last_regeneration'] >= $interval) {
//             regenerate_session_id();
//         }
//     }
// }

// // ✅ Function guards to prevent redeclaration
// if (!function_exists('regenerate_session_id_loggedIn')) {
//     function regenerate_session_id_loggedIn()
//     {
//         session_regenerate_id(true);
//         $userId = $_SESSION['user_id'];
//         $newSessionid = session_create_id();
//         $sessionid = $newSessionid . '_' . $userId['id'];
//         session_id($sessionid);
//         $_SESSION['last_regeneration'] = time();
//     }
// }

// if (!function_exists('regenerate_session_id')) {
//     function regenerate_session_id()
//     {
//         session_regenerate_id(true);
//         $_SESSION['last_regeneration'] = time();
//     }
// }
