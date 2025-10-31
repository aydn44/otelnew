<?php
/**
 * Dili Türkçe'ye Zorla Değiştir
 */
session_start();

// Dili TR yap
$_SESSION['language'] = 'tr';
setcookie('language', 'tr', time() + (86400 * 365), '/');

// Ana sayfaya yönlendir
header('Location: /?lang=tr');
exit;


