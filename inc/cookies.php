<?php
// Cookie helpers: secure cookie set/get/delete and signed "remember me" token
// Secret is stored in a file `inc/.cookie_secret` (created automatically)

function get_cookie_secret() {
    $secretFile = __DIR__ . '/.cookie_secret';
    if (file_exists($secretFile)) {
        $s = file_get_contents($secretFile);
        if ($s !== false) return $s;
    }
    // generate and persist a secret
    $s = bin2hex(random_bytes(32));
    @file_put_contents($secretFile, $s, LOCK_EX);
    // try to restrict permissions
    @chmod($secretFile, 0600);
    return $s;
}

function set_secure_cookie($name, $value, $days = 0) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    if ($days > 0) {
        $expire = time() + ($days * 24 * 60 * 60);
    } else {
        $expire = 0; // session cookie
    }

    if (defined('PHP_VERSION_ID') && PHP_VERSION_ID >= 70300) {
        setcookie($name, $value, [
            'expires' => $expire,
            'path' => '/',
            'domain' => '',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    } else {
        setcookie($name, $value, $expire, '/', '', $secure, true);
    }
}

function delete_cookie($name) {
    // expire in the past
    if (defined('PHP_VERSION_ID') && PHP_VERSION_ID >= 70300) {
        setcookie($name, '', [
            'expires' => time() - 3600,
            'path' => '/',
            'domain' => '',
            'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    } else {
        setcookie($name, '', time() - 3600, '/', '', (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'), true);
    }
    // also unset from superglobal
    unset($_COOKIE[$name]);
}

function create_remember_cookie($user_id, $days = 30) {
    $secret = get_cookie_secret();
    $expiry = time() + ($days * 24 * 60 * 60);
    $payload = $user_id . ':' . $expiry;
    $sig = hash_hmac('sha256', $payload, $secret);
    $token = base64_encode($payload . ':' . $sig);
    set_secure_cookie('remember', $token, $days);
}

function verify_remember_cookie($token) {
    if (empty($token)) return false;
    $decoded = base64_decode($token, true);
    if ($decoded === false) return false;
    $parts = explode(':', $decoded);
    if (count($parts) < 3) return false;
    $sig = array_pop($parts);
    $expiry = array_pop($parts);
    $user_id = implode(':', $parts); // in case user ids contain ':' (unlikely)
    if (!ctype_digit(strval($user_id))) return false;
    if (!ctype_digit(strval($expiry))) return false;
    if (intval($expiry) < time()) return false;
    $secret = get_cookie_secret();
    $expected = hash_hmac('sha256', $user_id . ':' . $expiry, $secret);
    if (!hash_equals($expected, $sig)) return false;
    return intval($user_id);
}

?>
