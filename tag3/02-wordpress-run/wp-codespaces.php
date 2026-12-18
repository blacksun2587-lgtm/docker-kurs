// Nur nötig, wenn WordPress hinter der Weiterleitung von Codespaces läuft.
// Übernimmt die öffentliche Adresse, damit WordPress nicht auf localhost umleitet.
if (!empty($_SERVER['HTTP_X_FORWARDED_HOST'])) {
    $_SERVER['HTTP_HOST'] = $_SERVER['HTTP_X_FORWARDED_HOST'];
    $_SERVER['HTTPS'] = 'on';
    define('WP_HOME', 'https://' . $_SERVER['HTTP_HOST']);
    define('WP_SITEURL', 'https://' . $_SERVER['HTTP_HOST']);
}
