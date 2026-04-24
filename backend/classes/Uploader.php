<?php
declare(strict_types=1);

namespace App;

use RuntimeException;

final class Uploader
{
    public function __construct(private array $cfg, private string $uploadsRoot) {}

    /**
     * Move a single $_FILES entry into the given subdirectory under uploads/.
     * Returns the path relative to the uploads root (e.g. "projects/abc.jpg").
     * Returns null when no file was uploaded.
     */
    public function moveSingle(array $file, string $subdir): ?string
    {
        if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Upload failed (PHP error code ' . $file['error'] . ').');
        }
        if ($file['size'] > $this->cfg['max_bytes']) {
            throw new RuntimeException('Uploaded file is too large.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']) ?: 'application/octet-stream';
        if (!isset($this->cfg['allowed_mime'][$mime])) {
            throw new RuntimeException('Unsupported file type: ' . $mime);
        }
        $ext = $this->cfg['allowed_mime'][$mime];

        $safeSub = trim(preg_replace('#[^a-zA-Z0-9_/-]#', '', $subdir), '/');
        $destDir = rtrim($this->uploadsRoot, '/') . '/' . $safeSub;
        if (!is_dir($destDir) && !mkdir($destDir, 0775, true) && !is_dir($destDir)) {
            throw new RuntimeException('Failed to create upload directory.');
        }

        $name = bin2hex(random_bytes(8)) . '.' . $ext;
        $destPath = $destDir . '/' . $name;
        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            throw new RuntimeException('Failed to move uploaded file.');
        }
        return $safeSub . '/' . $name;
    }

    public function deleteRelative(?string $relative): void
    {
        if (!$relative) return;
        $clean = ltrim($relative, '/');
        $full = rtrim($this->uploadsRoot, '/') . '/' . $clean;
        if (is_file($full)) @unlink($full);
    }
}
