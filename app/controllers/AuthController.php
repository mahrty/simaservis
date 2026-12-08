<?php
class AuthController
{
    public static function form(): void
    {
        if (user()) redirect('/');
        render('auth/login', ['title' => 'Masuk'], 'layout_public');
    }

    public static function login(): void
    {
        $username = strtolower(post('username', 50));
        $pass = (string)($_POST['password'] ?? '');
        if (throttle_blocked()) {
            flash('danger', 'Terlalu banyak percobaan login. Coba lagi dalam 15 menit.');
            redirect('/login');
        }
        $u = attempt_login($username, $pass);
        if (!$u) {
            throttle_fail($username);
            flash('danger', 'Username atau password salah.');
            redirect('/login');
        }
        throttle_clear();
        login_user($u);
        redirect('/');
    }

    public static function logout(): void
    {
        logout_user();
        redirect('/login?out=1');
    }

    public static function profil(): void
    {
        render('auth/profil', ['title' => 'Profil saya', 'nav' => '']);
    }

    public static function profilSimpan(): void
    {
        $u = user();
        $lama = (string)($_POST['lama'] ?? '');
        $baru = (string)($_POST['baru'] ?? '');
        $ulang = (string)($_POST['ulang'] ?? '');
        $r = row('SELECT password FROM users WHERE id = ?', [$u['id']]);
        $err = [];
        if (!password_verify($lama, $r['password'])) $err[] = 'Password lama salah.';
        if (strlen($baru) < 8) $err[] = 'Password baru minimal 8 karakter.';
        if ($baru !== $ulang) $err[] = 'Konfirmasi password tidak sama.';
        if ($err) { flash('danger', implode("\n", $err)); redirect('/profil'); }
        q('UPDATE users SET password = ? WHERE id = ?', [password_hash($baru, PASSWORD_DEFAULT), $u['id']]);
        q('DELETE FROM api_tokens WHERE user_id = ?', [$u['id']]);   // cabut semua token API lama
        flash('success', 'Password berhasil diubah. Token API lama dicabut.');
        redirect('/profil');
    }
}
