<?php

declare(strict_types=1);

// ---------------------------------------------------------------------
// Global security helper functions. CSRF lives in App\Core\Csrf;
// these are lower-level string/input helpers used across controllers.
// ---------------------------------------------------------------------

if (!function_exists('clean_str')) {
    /** Trims and strips tags from a scalar; leaves null/arrays untouched. */
    function clean_str(mixed $value): mixed
    {
        if (!is_string($value)) {
            return $value;
        }
        return trim(strip_tags($value));
    }
}

if (!function_exists('slugify')) {
    function slugify(string $text): string
    {
        $map = [
            'à'=>'a','á'=>'a','ả'=>'a','ã'=>'a','ạ'=>'a','ă'=>'a','ằ'=>'a','ắ'=>'a','ẳ'=>'a','ẵ'=>'a','ặ'=>'a',
            'â'=>'a','ầ'=>'a','ấ'=>'a','ẩ'=>'a','ẫ'=>'a','ậ'=>'a',
            'đ'=>'d',
            'è'=>'e','é'=>'e','ẻ'=>'e','ẽ'=>'e','ẹ'=>'e','ê'=>'e','ề'=>'e','ế'=>'e','ể'=>'e','ễ'=>'e','ệ'=>'e',
            'ì'=>'i','í'=>'i','ỉ'=>'i','ĩ'=>'i','ị'=>'i',
            'ò'=>'o','ó'=>'o','ỏ'=>'o','õ'=>'o','ọ'=>'o','ô'=>'o','ồ'=>'o','ố'=>'o','ổ'=>'o','ỗ'=>'o','ộ'=>'o',
            'ơ'=>'o','ờ'=>'o','ớ'=>'o','ở'=>'o','ỡ'=>'o','ợ'=>'o',
            'ù'=>'u','ú'=>'u','ủ'=>'u','ũ'=>'u','ụ'=>'u','ư'=>'u','ừ'=>'u','ứ'=>'u','ử'=>'u','ữ'=>'u','ự'=>'u',
            'ỳ'=>'y','ý'=>'y','ỷ'=>'y','ỹ'=>'y','ỵ'=>'y',
        ];
        $text = mb_strtolower($text);
        $text = strtr($text, $map);
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text) ?? '';
        $text = preg_replace('/[\s-]+/', '-', trim($text)) ?? '';
        return trim($text, '-');
    }
}

if (!function_exists('validate_upload')) {
    /**
     * Validates an uploaded image ($_FILES-style array): type + size only.
     * Returns an error message, or null when the file is acceptable.
     */
    function validate_upload(array $file, int $maxSizeMb = 2): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null; // no file provided is fine, it's optional
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return 'Tải ảnh lên thất bại.';
        }
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        $mime = mime_content_type($file['tmp_name']);
        if (!in_array($mime, $allowed, true)) {
            return 'Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.';
        }
        if ($file['size'] > $maxSizeMb * 1024 * 1024) {
            return "Kích thước ảnh vượt quá {$maxSizeMb}MB.";
        }
        return null;
    }
}

if (!function_exists('store_upload')) {
    /** Moves a validated upload into storage/uploads/products and returns its public path. */
    function store_upload(array $file, string $destDir, string $publicPrefix): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (!is_dir($destDir)) {
            mkdir($destDir, 0775, true);
        }
        $ext = match (mime_content_type($file['tmp_name'])) {
            'image/png'  => 'png',
            'image/webp' => 'webp',
            default      => 'jpg',
        };
        $filename = bin2hex(random_bytes(16)) . '.' . $ext;
        move_uploaded_file($file['tmp_name'], $destDir . '/' . $filename);
        return $publicPrefix . '/' . $filename;
    }
}
