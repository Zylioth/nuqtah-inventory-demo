<?php
/**
 * Upload handling for asset images.
 *
 * Validates the real image type (not just the file extension) before the file
 * is moved into assets/upload/, and always generates the stored filename so a
 * crafted upload name can never control the path or the extension.
 */

const NQ_UPLOAD_MAX_BYTES = 5 * 1024 * 1024;

function nq_store_asset_image(array $file, string $assetName, string $targetDir): array
{
    $allowed = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'jfif' => 'image/jpeg',
        'png'  => 'image/png',
        'gif'  => 'image/gif',
        'webp' => 'image/webp',
    ];

    $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($error === UPLOAD_ERR_NO_FILE) {
        return ['ok' => false, 'name' => '', 'error' => 'No image was uploaded.'];
    }

    if ($error !== UPLOAD_ERR_OK || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return ['ok' => false, 'name' => '', 'error' => 'The upload did not complete.'];
    }

    if (($file['size'] ?? 0) > NQ_UPLOAD_MAX_BYTES) {
        return ['ok' => false, 'name' => '', 'error' => 'The image is larger than 5 MB.'];
    }

    $ext = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
    if (!isset($allowed[$ext])) {
        return ['ok' => false, 'name' => '', 'error' => 'Only JPG, PNG, GIF or WebP images are allowed.'];
    }

    $info = @getimagesize($file['tmp_name']);
    $mime = is_array($info) ? ($info['mime'] ?? '') : '';

    if ($mime === '' || !in_array($mime, $allowed, true)) {
        return ['ok' => false, 'name' => '', 'error' => 'That file is not a valid image.'];
    }

    // The extension must match what the bytes really are.
    if ($allowed[$ext] !== $mime) {
        return ['ok' => false, 'name' => '', 'error' => 'The file extension does not match the image.'];
    }

    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
        return ['ok' => false, 'name' => '', 'error' => 'The upload folder is not writable.'];
    }

    $slug = preg_replace('/[^A-Za-z0-9]+/', '_', $assetName);
    $slug = trim($slug, '_');
    if ($slug === '') {
        $slug = 'asset';
    }
    $slug = substr($slug, 0, 60);

    $fileName = time() . '_' . bin2hex(random_bytes(3)) . '_' . $slug . '.' . $ext;

    if (!move_uploaded_file($file['tmp_name'], rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $fileName)) {
        return ['ok' => false, 'name' => '', 'error' => 'The image could not be saved.'];
    }

    return ['ok' => true, 'name' => $fileName, 'error' => ''];
}
