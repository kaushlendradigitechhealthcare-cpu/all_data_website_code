<?php
/**
 * auth.php
 * Session/login state, brute-force lockout tracking, and OTP (2FA) handling.
 * Requires config.php, database.php and functions.php to already be loaded.
 */

// -----------------------------------------------------------------
// Session / login state
// -----------------------------------------------------------------

function is_logged_in(): bool
{
    if (empty($_SESSION['admin_id'])) {
        return false;
    }

    $timeoutSeconds = (int) get_setting('security', 'session_timeout_minutes', '0') * 60;
    if ($timeoutSeconds <= 0) {
        $timeoutSeconds = SESSION_TIMEOUT_SECONDS;
    }

    if (!empty($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeoutSeconds) {
        session_unset();
        session_destroy();
        return false;
    }

    $_SESSION['last_activity'] = time();
    return true;
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: ' . ADMIN_URL . '/login.php');
        exit;
    }
}

/** Return the currently logged-in admin row (cached per request), or null. */
function current_admin(): ?array
{
    static $admin = null;

    if ($admin !== null) {
        return $admin;
    }
    if (empty($_SESSION['admin_id'])) {
        return null;
    }

    $stmt = db()->prepare("SELECT * FROM admins WHERE id = :id LIMIT 1");
    $stmt->execute(['id' => $_SESSION['admin_id']]);
    $row = $stmt->fetch();

    $admin = $row ?: null;
    return $admin;
}

/** Log an admin in (sets session) after credentials/OTP have already been verified. */
function log_admin_in(array $admin): void
{
    session_regenerate_id(true);
    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_username'] = $admin['username'] ?? $admin['email'] ?? '';
    $_SESSION['last_activity'] = time();
}

// -----------------------------------------------------------------
// Brute-force protection
// -----------------------------------------------------------------

/** Record a login attempt for rate limiting/lockout purposes. */
function record_login_attempt(string $identifier, bool $success): void
{
    $stmt = db()->prepare(
        "INSERT INTO login_attempts (identifier, ip_address, success, created_at)
         VALUES (:id, :ip, :success, NOW())"
    );
    $stmt->execute([
        'id'      => $identifier,
        'ip'      => $_SERVER['REMOTE_ADDR'] ?? null,
        'success' => $success ? 1 : 0,
    ]);
}

/** How many minutes remain before this identifier/IP can try again, or 0 if not locked out. */
function login_lockout_remaining_minutes(string $identifier): int
{
    $lockoutMinutes = LOGIN_LOCKOUT_MINUTES;
    $maxAttempts = MAX_LOGIN_ATTEMPTS;

    $stmt = db()->prepare(
        "SELECT created_at FROM login_attempts
         WHERE identifier = :id AND success = 0
           AND created_at > (NOW() - INTERVAL :mins MINUTE)
         ORDER BY created_at DESC"
    );
    $stmt->bindValue('id', $identifier);
    $stmt->bindValue('mins', $lockoutMinutes, PDO::PARAM_INT);
    $stmt->execute();
    $recentFailures = $stmt->fetchAll();

    if (count($recentFailures) < $maxAttempts) {
        return 0;
    }

    // Locked out until lockoutMinutes have passed since the most recent failed attempt.
    $mostRecent = strtotime($recentFailures[0]['created_at']);
    $unlockAt = $mostRecent + ($lockoutMinutes * 60);
    $remaining = $unlockAt - time();

    return $remaining > 0 ? (int) ceil($remaining / 60) : 0;
}

// -----------------------------------------------------------------
// OTP / Two-factor authentication
// -----------------------------------------------------------------

/** Generate a new OTP for the given admin, store its hash, and return the plain code to send by email. */
function generate_otp(int $adminId): string
{
    $code = str_pad((string) random_int(0, (10 ** OTP_LENGTH) - 1), OTP_LENGTH, '0', STR_PAD_LEFT);

    $stmt = db()->prepare(
        "INSERT INTO otp_codes (admin_id, code_hash, expires_at, attempts, created_at)
         VALUES (:admin_id, :hash, DATE_ADD(NOW(), INTERVAL :mins MINUTE), 0, NOW())"
    );
    $stmt->bindValue('admin_id', $adminId, PDO::PARAM_INT);
    $stmt->bindValue('hash', password_hash($code, PASSWORD_DEFAULT));
    $stmt->bindValue('mins', (int) get_setting('security', 'otp_expiry_minutes', (string) OTP_EXPIRY_MINUTES), PDO::PARAM_INT);
    $stmt->execute();

    return $code;
}

/** Verify a submitted OTP code for the given admin. Returns true/false; increments attempt counter on failure. */
function verify_otp(int $adminId, string $submittedCode): bool
{
    $stmt = db()->prepare(
        "SELECT id, code_hash, attempts FROM otp_codes
         WHERE admin_id = :admin_id AND expires_at > NOW()
         ORDER BY created_at DESC LIMIT 1"
    );
    $stmt->execute(['admin_id' => $adminId]);
    $row = $stmt->fetch();

    if (!$row) {
        return false; // No active OTP (expired or never issued).
    }
    if ((int) $row['attempts'] >= OTP_MAX_ATTEMPTS) {
        return false; // Too many attempts on this code.
    }

    if (password_verify($submittedCode, $row['code_hash'])) {
        // Invalidate this code so it can't be reused.
        db()->prepare("DELETE FROM otp_codes WHERE id = :id")->execute(['id' => $row['id']]);
        return true;
    }

    db()->prepare("UPDATE otp_codes SET attempts = attempts + 1 WHERE id = :id")->execute(['id' => $row['id']]);
    return false;
}

/** Whether 2FA/OTP is required for this admin (per-admin flag). */
function admin_requires_otp(array $admin): bool
{
    return (int) ($admin['is_2fa_enabled'] ?? 0) === 1;
}
