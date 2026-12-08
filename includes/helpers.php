<?php
/* Small helpers shared by every page. */

/** Escape a value for safe output in HTML. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Validate and save an uploaded image into /uploads.
 * Returns [filename, error]. No file chosen = [null, null].
 */
function save_image(array $file): array
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [null, 'The image could not be uploaded.'];
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        return [null, 'Images must be 2MB or smaller.'];
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        return [null, 'Please upload a JPG, PNG, GIF or WebP image.'];
    }

    $dir = __DIR__ . '/../uploads';
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        return [null, 'Could not create the uploads folder.'];
    }

    $name = bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
        return [null, 'Could not save the uploaded image.'];
    }
    return [$name, null];
}

/** Show an error inside the normal site layout, then stop. */
function fail_page(string $message, string $backUrl): void
{
    $pageTitle = 'Something went wrong | Artisan Alley';
    include __DIR__ . '/header.php';
    echo '<div class="alert alert-danger">' . e($message) . '</div>';
    echo '<a href="' . e($backUrl) . '" class="btn btn-outline-secondary">Go back</a>';
    include __DIR__ . '/footer.php';
    exit;
}
