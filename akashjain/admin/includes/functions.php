<?php
/**
 * functions.php
 * Shared helper functions used throughout the admin panel.
 * Requires config.php and database.php to already be loaded.
 */

// -----------------------------------------------------------------
// Output / input helpers
// -----------------------------------------------------------------

/** HTML-escape a value for safe output. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Trim and strip tags from user-supplied input. */
function clean_input(?string $value): string
{
    return trim(strip_tags((string) $value));
}

// -----------------------------------------------------------------
// Flash messages (one-time notices shown after redirect)
// -----------------------------------------------------------------

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

/** Pop and return all queued flash messages. */
function get_flash_messages(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

// -----------------------------------------------------------------
// Pagination
// -----------------------------------------------------------------

function paginate(int $totalItems, int $perPage, int $currentPage): array
{
    $totalPages = max(1, (int) ceil($totalItems / max(1, $perPage)));
    $currentPage = max(1, min($currentPage, $totalPages));

    return [
        'total'       => $totalItems,
        'per_page'    => $perPage,
        'current'     => $currentPage,
        'total_pages' => $totalPages,
        'offset'      => ($currentPage - 1) * $perPage,
    ];
}

// -----------------------------------------------------------------
// Slugs
// -----------------------------------------------------------------

function generate_slug(string $text): string
{
    $slug = strtolower(trim($text));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug !== '' ? $slug : bin2hex(random_bytes(4));
}

/** Ensure a slug is unique within a table's `slug` column, appending -2, -3, ... if needed. */
function unique_slug(string $table, string $baseSlug, ?int $excludeId = null): string
{
    $allowedTables = ['blogs', 'videos', 'services'];
    if (!in_array($table, $allowedTables, true)) {
        throw new InvalidArgumentException('Invalid table for unique_slug().');
    }

    $slug = $baseSlug;
    $suffix = 2;

    while (true) {
        $sql = "SELECT COUNT(*) c FROM `$table` WHERE slug = :slug";
        $params = ['slug' => $slug];
        if ($excludeId !== null) {
            $sql .= ' AND id != :id';
            $params['id'] = $excludeId;
        }
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        if ((int) $stmt->fetch()['c'] === 0) {
            return $slug;
        }
        $slug = $baseSlug . '-' . $suffix;
        $suffix++;
    }
}

// -----------------------------------------------------------------
// File uploads
// -----------------------------------------------------------------

/**
 * Validate and move an uploaded image into UPLOAD_ROOT/$subfolder.
 * Returns the relative path (e.g. "blogs/xxxx.jpg") to store in the DB.
 * Throws Exception with a user-friendly message on failure.
 */
function handle_image_upload(array $file, string $subfolder): string
{
    if (!isset($file['error']) || is_array($file['error'])) {
        throw new Exception('Invalid upload parameters.');
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Upload failed (error code ' . $file['error'] . ').');
    }
    if ($file['size'] > MAX_UPLOAD_SIZE_BYTES) {
        throw new Exception('File is too large. Maximum size is ' . (MAX_UPLOAD_SIZE_BYTES / 1024 / 1024) . 'MB.');
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, ALLOWED_IMAGE_MIME, true)) {
        throw new Exception('Invalid file type. Allowed: ' . implode(', ', ALLOWED_IMAGE_EXT));
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_IMAGE_EXT, true)) {
        throw new Exception('Invalid file extension. Allowed: ' . implode(', ', ALLOWED_IMAGE_EXT));
    }

    $subfolder = preg_replace('/[^a-z0-9_-]/i', '', $subfolder);
    $targetDir = UPLOAD_ROOT . '/' . $subfolder;
    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
        throw new Exception('Could not create upload directory.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $ext;
    $destination = $targetDir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new Exception('Failed to save uploaded file.');
    }

    return $subfolder . '/' . $filename;
}

/** Delete a previously uploaded file given its relative path (e.g. "blogs/xxxx.jpg"). */
function delete_uploaded_file(?string $relativePath): void
{
    if (!$relativePath) {
        return;
    }
    $path = UPLOAD_ROOT . '/' . ltrim($relativePath, '/');
    $realUploadRoot = realpath(UPLOAD_ROOT);
    $realPath = realpath($path);
    // Only delete files that actually live inside UPLOAD_ROOT.
    if ($realPath && $realUploadRoot && str_starts_with($realPath, $realUploadRoot) && is_file($realPath)) {
        @unlink($realPath);
    }
}

// -----------------------------------------------------------------
// Settings (key/value store grouped by category)
// -----------------------------------------------------------------

function get_settings_group(string $group): array
{
    static $cache = [];
    if (isset($cache[$group])) {
        return $cache[$group];
    }

    $stmt = db()->prepare("SELECT setting_key, setting_value FROM settings WHERE setting_group = :g");
    $stmt->execute(['g' => $group]);

    $result = [];
    foreach ($stmt->fetchAll() as $row) {
        $result[$row['setting_key']] = $row['setting_value'];
    }

    $cache[$group] = $result;
    return $result;
}

function get_setting(string $group, string $key, ?string $default = null): ?string
{
    $group = get_settings_group($group);
    return $group[$key] ?? $default;
}

function set_setting(string $group, string $key, string $value): void
{
    $stmt = db()->prepare(
        "INSERT INTO settings (setting_group, setting_key, setting_value, updated_at)
         VALUES (:g, :k, :v, NOW())
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = NOW()"
    );
    $stmt->execute(['g' => $group, 'k' => $key, 'v' => $value]);
}

// -----------------------------------------------------------------
// Activity log
// -----------------------------------------------------------------

function log_activity(string $description): void
{
    try {
        $stmt = db()->prepare(
            "INSERT INTO activity_log (admin_id, description, ip_address, created_at)
             VALUES (:admin_id, :desc, :ip, NOW())"
        );
        $stmt->execute([
            'admin_id' => $_SESSION['admin_id'] ?? null,
            'desc'     => $description,
            'ip'       => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
    } catch (Throwable $e) {
        error_log('log_activity failed: ' . $e->getMessage());
    }
}

// -----------------------------------------------------------------
// Misc display helpers
// -----------------------------------------------------------------

/** Render a 1-5 star rating as Font Awesome icons. */
function star_html(int $rating): string
{
    $rating = max(0, min(5, $rating));
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        $html .= $i <= $rating
            ? '<i class="fa-solid fa-star text-warning"></i>'
            : '<i class="fa-regular fa-star text-warning"></i>';
    }
    return $html;
}

/** Extract the video ID from a full YouTube URL, or return null. */
function extract_youtube_id(string $url): ?string
{
    if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~', $url, $m)) {
        return $m[1];
    }
    return null;
}

/** Build a wa.me link to start a WhatsApp chat with a pre-filled message. */
function build_whatsapp_link(string $phoneNumber, string $message = ''): string
{
    $digits = preg_replace('/\D+/', '', $phoneNumber);
    $url = 'https://wa.me/' . $digits;
    if ($message !== '') {
        $url .= '?' . http_build_query(['text' => $message]);
    }
    return $url;
}

/** Format a contact/enquiry row into a readable message for WhatsApp follow-up. */
function format_enquiry_for_whatsapp(array $enquiry): string
{
    $lines = [
        'New enquiry from ' . ($enquiry['name'] ?? 'website visitor'),
        'Phone: ' . ($enquiry['phone'] ?? '-'),
        'Email: ' . ($enquiry['email'] ?? '-'),
        'Message: ' . ($enquiry['message'] ?? '-'),
    ];
    return implode("\n", $lines);
}


/**
 * Thumbnail URL for a video row. Custom uploads are stored as "video/xxx.jpg";
 * otherwise (or for legacy rows) fall back to the YouTube thumbnail.
 */
function video_thumb_url(array $video): string
{
    $t = $video['thumbnail'] ?? '';
    if ($t !== '' && !preg_match('#^https?://#i', $t)) {
        return UPLOAD_URL . '/' . upload_rel($t, 'video');
    }
    if ($t !== '') { return $t; }
    return 'https://img.youtube.com/vi/' . ($video['youtube_video_id'] ?? '') . '/mqdefault.jpg';
}

