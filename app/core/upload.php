<?php
/* ---------- upload foto unit ---------- */
function simpan_foto($f): ?string
{
    if (!is_array($f) || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if ($f['error'] !== UPLOAD_ERR_OK) throw new HttpError('Upload foto gagal (kode ' . (int)$f['error'] . ').', 422);
    if ($f['size'] > cfg('upload_max', 2097152)) throw new HttpError('Ukuran foto maksimal 2 MB.', 422);
    $info = @getimagesize($f['tmp_name']);
    $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$info[2] ?? 0] ?? null;
    if (!$ext) throw new HttpError('Foto harus berformat JPG, PNG, atau WEBP.', 422);
    $dir = ROOT . '/uploads';
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    $name = bin2hex(random_bytes(10)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], "$dir/$name")) throw new HttpError('Foto tidak bisa disimpan. Cek izin folder uploads/.', 500);
    return $name;
}
function hapus_foto(?string $n): void
{
    if ($n && preg_match('/^[a-f0-9]{20}\.(jpg|png|webp)$/', $n)) @unlink(ROOT . '/uploads/' . $n);
}
