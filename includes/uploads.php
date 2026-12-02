<?php
function save_image_upload(string $field, ?string $current = null): ?string
{
    if (empty($_FILES[$field]["name"])) {
        return $current;
    }
    if (
        $_FILES[$field]["error"] !== UPLOAD_ERR_OK ||
        $_FILES[$field]["size"] > 5 * 1024 * 1024
    ) {
        throw new RuntimeException("Choose an image smaller than 5 MB.");
    }
    $mime = new finfo(FILEINFO_MIME_TYPE)->file($_FILES[$field]["tmp_name"]);
    $extensions = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp",
        "image/gif" => "gif",
    ];
    if (
        !isset($extensions[$mime]) ||
        !getimagesize($_FILES[$field]["tmp_name"])
    ) {
        throw new RuntimeException(
            "Upload a valid JPG, PNG, WebP, or GIF image.",
        );
    }
    $name = bin2hex(random_bytes(18)) . "." . $extensions[$mime];
    $dir = dirname(__DIR__) . "/uploads";
    if (!is_dir($dir) || !is_writable($dir)) {
        throw new RuntimeException(
            "The uploads folder is not writable by the PHP server.",
        );
    }
    if (!move_uploaded_file($_FILES[$field]["tmp_name"], $dir . "/" . $name)) {
        throw new RuntimeException("The image could not be saved.");
    }
    if (
        $current &&
        preg_match('/^[a-f0-9]{36}\\.(jpg|png|webp|gif)$/', $current)
    ) {
        @unlink($dir . "/" . $current);
    }
    return $name;
}
