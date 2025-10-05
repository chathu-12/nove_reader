<?php
// Language initialization and helper
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Allow change via ?lang=en|si and persist in session
$supportedLanguages = ['en','si'];
if (isset($_GET['lang'])) {
    $requested = strtolower(preg_replace('/[^a-z]/i','', $_GET['lang']));
    if (in_array($requested, $supportedLanguages, true)) {
        $_SESSION['lang'] = $requested;
    }
}

$currentLang = $_SESSION['lang'] ?? 'en';
if (!in_array($currentLang, $supportedLanguages, true)) { $currentLang = 'en'; }

// Load dictionaries
$lang = [];
require_once __DIR__ . "/lang/{$currentLang}.php";

function t(string $key, string $fallback = ''): string {
    global $lang;
    if (isset($lang[$key]) && $lang[$key] !== '') { return $lang[$key]; }
    return $fallback !== '' ? $fallback : $key;
}

function current_lang(): string {
    return $_SESSION['lang'] ?? 'en';
}
?>



