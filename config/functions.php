<?php
// Fonction pour échapper les sorties HTML
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Fonction pour générer un token CSRF
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Fonction pour vérifier le token CSRF
function csrf_verify($token) {
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }
    return true;
}

// Fonction pour formater une date
function format_date($date, $format = 'd/m/Y H:i') {
    $dateTime = new DateTime($date);
    return $dateTime->format($format);
}

// Fonction pour rediriger avec un message flash
function redirect_with_message($url, $message, $type = 'success') {
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type
    ];
    header('Location: ' . $url);
    exit;
}

// Fonction pour afficher les messages flash
function display_flash_message() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        
        $type = $flash['type'] === 'error' ? 'danger' : $flash['type'];
        $icon = $flash['type'] === 'success' ? 'check-circle' : 
               ($flash['type'] === 'error' ? 'exclamation-triangle' : 'info-circle');
        
        return sprintf(
            '<div class="alert alert-%s alert-dismissible fade show" role="alert">
                <i class="fas fa-%s me-2"></i>%s
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>',
            $type,
            $icon,
            $flash['message']
        );
    }
    return '';
}
