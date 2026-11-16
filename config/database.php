<?php
/**
 * Adzo - Database Connection (PDO)
 * Singleton PDO wrapper.
 */

require_once __DIR__ . '/config.php';

/**
 * Get the shared PDO instance.
 *
 * @return PDO
 */
function db() {
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_PERSISTENT         => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Show a friendly error so the user knows to import the SQL
            http_response_code(500);
            $msg = htmlspecialchars($e->getMessage());
            die(
                "<!doctype html><html><head><meta charset='utf-8'><title>Database Error</title>" .
                "<style>body{font-family:system-ui,Arial,sans-serif;background:#0a0a0a;color:#fff;" .
                "padding:3rem;line-height:1.6;max-width:700px;margin:0 auto}" .
                "h1{color:#f97316;font-size:1.5rem;margin-bottom:1rem}" .
                "p{color:#9ca3af}.code{background:#1a1a1a;padding:1rem;border-radius:8px;color:#fb923c;" .
                "font-family:monospace;margin:1rem 0;word-break:break-all}.step{background:#111;padding:1rem 1.2rem;border-radius:10px;margin:0.6rem 0;border-left:3px solid #f97316}</style></head>" .
                "<body><h1>Adzo - Database Connection Failed</h1>" .
                "<p>The app could not connect to MySQL. Please follow the steps below:</p>" .
                "<div class='step'><strong>1.</strong> Open phpMyAdmin (http://localhost/phpmyadmin) or MySQL command line.</div>" .
                "<div class='step'><strong>2.</strong> Import the SQL file located at <span class='code'>adzo/database/adzo.sql</span>.</div>" .
                "<div class='step'><strong>3.</strong> Check credentials in <span class='code'>adzo/config/config.php</span> (default XAMPP: user=root, password=empty).</div>" .
                "<div class='step'><strong>4.</strong> Make sure Apache + MySQL are running in XAMPP control panel.</div>" .
                "<p><strong>Driver error:</strong></p><div class='code'>" . $msg . "</div></body></html>"
            );
        }
    }

    return $pdo;
}
