<?php
declare(strict_types=1);

class ImageUpload
{
    private const MAX_BYTES = 2 * 1024 * 1024;
    private const TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    private string $directory;

    public function __construct(string $directory)
    {
        $this->directory = rtrim($directory, '/\\');
    }

    public function store($file): ?string
    {
        if (!is_array($file) || !isset($file['error']) || is_array($file['error'])) {
            return null;
        }
        if ((int) $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ((int) $file['error'] === UPLOAD_ERR_INI_SIZE || (int) $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            throw new InvalidArgumentException('The poster image must be 2 MB or smaller.');
        }
        if ((int) $file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new InvalidArgumentException('The poster image could not be uploaded. Please try again.');
        }
        if ((int) $file['size'] > self::MAX_BYTES) {
            throw new InvalidArgumentException('The poster image must be 2 MB or smaller.');
        }

        $mime = $this->detectMime($file['tmp_name']);
        if (!isset(self::TYPES[$mime]) || @getimagesize($file['tmp_name']) === false) {
            throw new InvalidArgumentException('The poster must be a JPEG, PNG, WebP or GIF image.');
        }

        $name = 'poster_' . bin2hex(random_bytes(10)) . '.' . self::TYPES[$mime];
        if (!move_uploaded_file($file['tmp_name'], $this->directory . DIRECTORY_SEPARATOR . $name)) {
            throw new InvalidArgumentException('The poster image could not be saved on the server.');
        }

        return $name;
    }

    public function remove(?string $fileName): void
    {
        if ($fileName === null || $fileName === '' || basename($fileName) !== $fileName) {
            return;
        }
        $path = $this->directory . DIRECTORY_SEPARATOR . $fileName;
        if (is_file($path)) {
            @unlink($path);
        }
    }

    private function detectMime(string $path): string
    {
        if (class_exists('finfo')) {
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);
            return is_string($mime) ? $mime : '';
        }
        $info = @getimagesize($path);
        return is_array($info) ? (string) $info['mime'] : '';
    }
}
