<?php
/**
 * BotChallenge
 * Self-hosted bot gate for public forms. No third-party service needed.
 *
 * How it works:
 *  1. A one-time token, a random prefix and a difficulty are stored in the session.
 *  2. The browser script (assets/js/bot-challenge.js) must find a number (nonce)
 *     so that SHA-256(prefix + ":" + nonce) starts with N zero hex digits.
 *  3. The server checks the nonce, the hidden trap field, the submit delay and
 *     an IP rate limit.
 *
 * Usage in a view:  <?= BotChallenge::field('checkout') ?>
 * Usage in a controller:
 *     $err = BotChallenge::verify('checkout');
 *     if ($err !== null) { ...show $err and return... }
 *     ...only after the action succeeds: BotChallenge::consume();
 */
class BotChallenge {

    /** Number of leading zero hex digits required in the hash (3 = about 4,096 tries on average). */
    const DIFFICULTY = 3;

    /** Seconds a challenge stays valid after the page was rendered. */
    const TTL = 900;

    /** A form sent faster than this after page render is refused. */
    const MIN_SECONDS = 2;

    /** Max verification tries per IP per form inside one window. */
    const MAX_ATTEMPTS = 8;

    /** Rate-limit window in seconds. */
    const WINDOW = 600;

    private static $tableReady = false;

    /**
     * Make sure the rate-limit table exists.
     */
    private static function ensureTable() {
        if (self::$tableReady) {
            return;
        }
        self::$tableReady = true;
        try {
            $db = Database::getInstance();
            $db->execute("CREATE TABLE IF NOT EXISTS `bot_challenge_log` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `ip_hash` CHAR(64) NOT NULL,
                `form` VARCHAR(40) NOT NULL,
                `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                KEY `ip_form_time` (`ip_hash`, `form`, `created_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            // Small chance to clear old rows
            if (random_int(1, 50) === 1) {
                $db->execute("DELETE FROM `bot_challenge_log` WHERE `created_at` < (NOW() - INTERVAL 1 DAY)");
            }
        } catch (\Throwable $e) {
            error_log('BotChallenge table error: ' . $e->getMessage());
        }
    }

    /**
     * Create a new challenge in the session and return its token.
     */
    public static function issue($form) {
        if (!isset($_SESSION['bot_challenges']) || !is_array($_SESSION['bot_challenges'])) {
            $_SESSION['bot_challenges'] = [];
        }
        // Keep the session small
        if (count($_SESSION['bot_challenges']) > 20) {
            $_SESSION['bot_challenges'] = array_slice($_SESSION['bot_challenges'], -10, null, true);
        }
        $token = bin2hex(random_bytes(16));
        $_SESSION['bot_challenges'][$token] = [
            'p' => bin2hex(random_bytes(8)),
            'd' => self::DIFFICULTY,
            'f' => (string)$form,
            't' => time(),
        ];
        return $token;
    }

    /**
     * Render the hidden fields for a form. Call this inside the <form> tag.
     */
    public static function field($form) {
        $token = self::issue($form);
        $c = $_SESSION['bot_challenges'][$token] ?? ['p' => '', 'd' => self::DIFFICULTY];
        return '<div class="bc-field" aria-hidden="true" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;">'
             . '<input type="text" name="website" value="" tabindex="-1" autocomplete="off">'
             . '</div>'
             . '<input type="hidden" name="bot_token" value="' . $token . '" data-bc-prefix="' . $c['p'] . '" data-bc-diff="' . (int)$c['d'] . '">'
             . '<input type="hidden" name="bot_nonce" value="">';
    }

    /**
     * Check a submitted form. Returns null when it passes, or an error message.
     * The token is NOT consumed here; call consume() after the action succeeds.
     */
    public static function verify($form) {
        self::ensureTable();

        $ipHash = self::ipHash();
        if (self::rateLimited($ipHash, $form)) {
            return 'Too many attempts from your network. Please wait a few minutes and try again.';
        }
        self::recordAttempt($ipHash, $form);

        // 1. Hidden trap field: people never fill it.
        if (isset($_POST['website']) && trim((string)$_POST['website']) !== '') {
            return self::failMessage();
        }

        // 2. Token must exist in this session for this form.
        $token = trim((string)($_POST['bot_token'] ?? ''));
        $nonce = trim((string)($_POST['bot_nonce'] ?? ''));
        if ($token === '' || $nonce === '' || !preg_match('/^[0-9]{1,12}$/', $nonce)) {
            return self::failMessage();
        }
        $c = $_SESSION['bot_challenges'][$token] ?? null;
        if (!is_array($c) || ($c['f'] ?? '') !== (string)$form) {
            return self::failMessage();
        }

        // 3. Expiry and speed check.
        $age = time() - (int)($c['t'] ?? 0);
        if ($age > self::TTL) {
            return 'This page has expired. Please refresh the page and try again.';
        }
        if ($age < self::MIN_SECONDS) {
            return self::failMessage();
        }

        // 4. Proof-of-work check.
        $difficulty = max(1, (int)($c['d'] ?? self::DIFFICULTY));
        $hash = hash('sha256', (string)$c['p'] . ':' . $nonce);
        if (substr($hash, 0, $difficulty) !== str_repeat('0', $difficulty)) {
            return self::failMessage();
        }

        return null;
    }

    /**
     * Remove the used token. Call after the protected action succeeded.
     */
    public static function consume() {
        $token = trim((string)($_POST['bot_token'] ?? ''));
        if ($token !== '' && isset($_SESSION['bot_challenges'][$token])) {
            unset($_SESSION['bot_challenges'][$token]);
        }
    }

    private static function failMessage() {
        return 'Security check failed. Please refresh the page and try again.';
    }

    private static function ipHash() {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        return hash('sha256', $ip . '|' . date('Y-m-d'));
    }

    private static function rateLimited($ipHash, $form) {
        try {
            $db = Database::getInstance();
            $count = (int)$db->fetchColumn(
                "SELECT COUNT(*) FROM `bot_challenge_log`
                 WHERE `ip_hash` = ? AND `form` = ? AND `created_at` > (NOW() - INTERVAL ? SECOND)",
                [$ipHash, (string)$form, self::WINDOW]
            );
            return $count >= self::MAX_ATTEMPTS;
        } catch (\Throwable $e) {
            return false;
        }
    }

    private static function recordAttempt($ipHash, $form) {
        try {
            $db = Database::getInstance();
            $db->execute(
                "INSERT INTO `bot_challenge_log` (`ip_hash`, `form`) VALUES (?, ?)",
                [$ipHash, (string)$form]
            );
        } catch (\Throwable $e) {
            // Do not block forms if logging fails
        }
    }
}
