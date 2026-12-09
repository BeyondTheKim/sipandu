<?php
final class Validate
{
    public static function text(array &$err, string $key, string $value, int $max, bool $required, string $label): void
    {
        if ($value === '') { if ($required) $err[$key] = "$label wajib diisi."; return; }
        if (!mb_check_encoding($value, 'UTF-8')) $err[$key] = "$label mengandung karakter tidak valid.";
        elseif ($max && mb_strlen($value) > $max) $err[$key] = "$label maksimal $max karakter.";
        // Kolom TEXT MySQL menampung 65.535 byte.
        elseif (!$max && strlen($value) > 65535) $err[$key] = "$label melebihi kapasitas kolom (65.535 byte).";
    }

    public static function email(array &$err, string $value): void
    {
        self::text($err, 'email', $value, 50, true, 'Email');
        if (!isset($err['email']) && !filter_var($value, FILTER_VALIDATE_EMAIL)) $err['email'] = 'Format email tidak valid.';
    }

    public static function phone(array &$err, string $value): void
    {
        if ($value !== '' && !preg_match('/^\+?[0-9]{8,14}$/', $value)) $err['no_hp'] = 'Nomor HP berisi 8–14 angka (boleh diawali +).';
    }

    public static function password(array &$err, string $pw, ?string $confirm = null): void
    {
        if (strlen($pw) < 8 || !preg_match('/[A-Za-z]/', $pw) || !preg_match('/[0-9]/', $pw)) $err['password'] = 'Password minimal 8 karakter, berisi huruf dan angka.';
        elseif (strlen($pw) > 72) $err['password'] = 'Password maksimal 72 byte.';
        elseif ($confirm !== null && $pw !== $confirm) $err['password_confirmation'] = 'Konfirmasi password tidak sama.';
    }
}

final class Upload
{
    public static function maxBytes(): int { return max(1, (int)Env::get('UPLOAD_MAX_MB', '2')) * 1048576; }

    /** Mengembalikan path relatif, null bila tidak ada berkas, atau mengisi $err. */
    public static function foto(array &$err, string $field = 'foto'): ?string
    {
        $f = $_FILES[$field] ?? null;
        if (!$f || is_array($f['error']) || $f['error'] === UPLOAD_ERR_NO_FILE) return null;
        $mb = self::maxBytes() / 1048576;
        if (in_array($f['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $f['size'] > self::maxBytes()) {
            $err[$field] = "Ukuran foto maksimal $mb MB.";
            return null;
        }
        if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) { $err[$field] = 'Foto gagal diunggah.'; return null; }

        $types = ['image/jpeg' => ['jpg', 'jpeg'], 'image/png' => ['png'], 'image/webp' => ['webp']];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        $info = @getimagesize($f['tmp_name']);
        if (!isset($types[$mime]) || !in_array($ext, $types[$mime], true) || !$info || $info['mime'] !== $mime) {
            $err[$field] = 'Foto harus berupa gambar JPG, PNG, atau WEBP yang valid.';
            return null;
        }
        if ($err) return null; // jangan simpan berkas bila isian lain salah

        $rel = 'pengaduan/' . bin2hex(random_bytes(16)) . '.' . $types[$mime][0];
        if (!move_uploaded_file($f['tmp_name'], ROOT . '/storage/uploads/' . $rel)) { $err[$field] = 'Foto tidak dapat disimpan.'; return null; }
        return $rel;
    }

    public static function delete(?string $rel): void
    {
        if ($rel && preg_match('#^pengaduan/[a-f0-9]{32}\.(jpg|png|webp)$#', $rel)) @unlink(ROOT . '/storage/uploads/' . $rel);
    }
}
