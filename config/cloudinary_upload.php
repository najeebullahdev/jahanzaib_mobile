<?php
/**
 * Cloudinary Upload Helper
 * Handles image uploads to Cloudinary via REST API (no Composer needed)
 */

require_once __DIR__ . '/cloudinary.php';

/**
 * Upload an image file to Cloudinary
 * @param array $file $_FILES array element
 * @param string $folder Cloudinary folder name
 * @return array ['success'=>bool, 'url'=>string, 'public_id'=>string, 'error'=>string]
 */
function cloudinary_upload($file, $folder = 'jahanzaib_mobile') {
    if (CLOUDINARY_API_KEY === 'YOUR_API_KEY_HERE') {
        return ['success' => false, 'error' => 'Cloudinary credentials not configured. Please edit config/cloudinary.php'];
    }

    $validation = cloudinary_validate_image($file);
    if (!$validation['valid']) {
        return ['success' => false, 'error' => $validation['error']];
    }

    $auth = base64_encode(CLOUDINARY_API_KEY . ':' . CLOUDINARY_API_SECRET);

    $data = [
        'file' => new CURLFile($file['tmp_name'], $file['type'], $file['name']),
        'folder' => $folder,
    ];

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => "https://api.cloudinary.com/v1_1/" . CLOUDINARY_CLOUD_NAME . "/image/upload",
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $data,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_HTTPHEADER => ['Authorization: Basic ' . $auth],
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    $curlErrno = curl_errno($ch);
    curl_close($ch);

    if ($curlError) {
        error_log('[Cloudinary Upload] cURL error ' . $curlErrno . ': ' . $curlError);
        return ['success' => false, 'error' => 'Upload failed: ' . $curlError];
    }

    $result = json_decode($response, true);

    if ($httpCode !== 200 || !isset($result['secure_url'])) {
        $msg = $result['error']['message'] ?? 'Unknown error (HTTP ' . $httpCode . ')';
        error_log('[Cloudinary Upload] API error HTTP ' . $httpCode . ': ' . $msg . ' | Response: ' . substr($response, 0, 500));
        return ['success' => false, 'error' => 'Cloudinary error: ' . $msg];
    }

    error_log('[Cloudinary Upload] Success: ' . $result['secure_url']);
    return [
        'success' => true,
        'url' => $result['secure_url'],
        'public_id' => $result['public_id'],
    ];
}

/**
 * Delete an image from Cloudinary by public_id
 * @param string $public_id The Cloudinary public_id
 * @return bool
 */
function cloudinary_delete($public_id) {
    if (empty($public_id) || CLOUDINARY_API_KEY === 'YOUR_API_KEY_HERE') {
        return false;
    }

    $auth = base64_encode(CLOUDINARY_API_KEY . ':' . CLOUDINARY_API_SECRET);

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => "https://api.cloudinary.com/v1_1/" . CLOUDINARY_CLOUD_NAME . "/image/destroy",
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => [
            'public_id' => $public_id,
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_HTTPHEADER => ['Authorization: Basic ' . $auth],
    ]);

    $response = curl_exec($ch);
    curl_close($ch);
    $result = json_decode($response, true);

    return isset($result['result']) && $result['result'] === 'ok';
}

/**
 * Extract Cloudinary public_id from a URL
 * @param string $url The Cloudinary URL
 * @return string|null The public_id or null
 */
function cloudinary_extract_public_id($url) {
    if (empty($url)) return null;
    if (strpos($url, 'cloudinary.com') === false) return null;

    // URL format: https://res.cloudinary.com/CloudName/image/upload/v1234/folder/public_id.ext
    // or: https://res.cloudinary.com/CloudName/image/upload/folder/public_id.ext
    $parts = parse_url($url);
    if (!isset($parts['path'])) return null;

    $path = $parts['path'];
    // Remove leading slash
    $path = ltrim($path, '/');

    // Find the segment after "upload"
    $uploadPos = strpos($path, 'upload/');
    if ($uploadPos === false) return null;

    $after = substr($path, $uploadPos + 7); // skip "upload/"

    // Skip version segment (v1234567890/)
    if (preg_match('/^v\d+\//', $after)) {
        $after = preg_replace('/^v\d+\//', '', $after);
    }

    // Remove file extension
    $public_id = preg_replace('/\.[^.]+$/', '', $after);

    return $public_id ?: null;
}

/**
 * Validate an image file for upload
 */
function cloudinary_validate_image($file) {
    $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $maxSize = 10 * 1024 * 1024; // 10MB

    if (!isset($file) || !is_array($file)) {
        return ['valid' => false, 'error' => 'No file provided.'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors = [
            UPLOAD_ERR_INI_SIZE   => 'File exceeds server upload limit.',
            UPLOAD_ERR_FORM_SIZE  => 'File exceeds form upload limit.',
            UPLOAD_ERR_PARTIAL    => 'File was only partially uploaded.',
            UPLOAD_ERR_NO_FILE    => 'No file was uploaded.',
            UPLOAD_ERR_NO_TMP_DIR => 'Server missing temporary folder.',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
            UPLOAD_ERR_EXTENSION  => 'Upload blocked by extension.',
        ];
        return ['valid' => false, 'error' => $errors[$file['error']] ?? 'Upload error #' . $file['error']];
    }

    if ($file['size'] > $maxSize) {
        return ['valid' => false, 'error' => 'File size must be less than 10MB.'];
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts)) {
        return ['valid' => false, 'error' => 'Only JPG, PNG, GIF, and WebP files are allowed.'];
    }

    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, $allowedMimes)) {
            return ['valid' => false, 'error' => 'Invalid file type detected.'];
        }
    }

    return ['valid' => true];
}

/**
 * Check if a URL is a Cloudinary URL
 */
function is_cloudinary_url($url) {
    return !empty($url) && strpos($url, 'cloudinary.com') !== false;
}

/**
 * Check if a value is a legacy local filename (not a URL)
 */
function is_local_filename($val) {
    return !empty($val) && !is_cloudinary_url($val) && filter_var($val, FILTER_VALIDATE_URL) === false;
}
