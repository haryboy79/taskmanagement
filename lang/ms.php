<?php
/**
 * Bahasa Melayu language file.
 * Also defines the global __() translation helper function.
 */
function __(string $key, array $replace = []): string
{
    global $LANG;
    $text = $LANG[$key] ?? $key;
    foreach ($replace as $k => $v) {
        $text = str_replace(':' . $k, $v, $text);
    }
    return $text;
}

$LANG = [
    // ---- Auth -----------------------------------------------
    'auth.login'               => 'Log Masuk',
    'auth.register'            => 'Daftar',
    'auth.logout'              => 'Log Keluar',
    'auth.email'               => 'Alamat E-mel',
    'auth.password'            => 'Kata Laluan',
    'auth.full_name'           => 'Nama Penuh',
    'auth.whatsapp'            => 'Nombor WhatsApp',
    'auth.role'                => 'Peranan',
    'auth.role_admin'          => 'Pentadbir',
    'auth.role_team'           => 'Ahli Pasukan',
    'auth.role_client'         => 'Pelanggan',
    'auth.invalid_credentials' => 'E-mel atau kata laluan tidak sah. Sila cuba lagi.',
    'auth.register_success'    => 'Akaun berjaya dicipta! Sila log masuk.',
    'auth.no_account'          => 'Tiada akaun?',
    'auth.have_account'        => 'Sudah mempunyai akaun?',
    'auth.confirm_password'    => 'Sahkan Kata Laluan',
    'auth.login_title'         => 'Selamat Kembali',
    'auth.register_title'      => 'Cipta Akaun Anda',
    'auth.login_subtitle'      => 'Log masuk ke akaun anda untuk meneruskan.',
    'auth.register_subtitle'   => 'Isi maklumat di bawah untuk bermula.',

    // ---- Navigation -----------------------------------------
    'nav.dashboard'            => 'Papan Pemuka',
    'nav.profile'              => 'Profil Saya',
    'nav.tasks'                => 'Tugasan',
    'nav.language'             => 'Bahasa',
    'nav.toggle_menu'          => 'Togol menu',

    // ---- Dashboard ------------------------------------------
    'dashboard.welcome'        => 'Selamat kembali, :name!',
    'dashboard.total_tasks'    => 'Jumlah Tugasan',
    'dashboard.completed'      => 'Selesai',
    'dashboard.pending'        => 'Tertunda',
    'dashboard.recent'         => 'Aktiviti Terkini',
    'dashboard.no_tasks'       => 'Tiada tugasan lagi. Tugasan akan muncul di sini apabila ditetapkan.',
    'dashboard.your_role'      => 'Peranan Anda',
    'dashboard.title'          => 'Tajuk',
    'dashboard.assigned_to'    => 'Ditugaskan Kepada',

    // ---- Profile --------------------------------------------
    'profile.title'                  => 'Profil Saya',
    'profile.update_profile'         => 'Kemaskini Profil',
    'profile.change_password'        => 'Tukar Kata Laluan',
    'profile.current_password'       => 'Kata Laluan Semasa',
    'profile.new_password'           => 'Kata Laluan Baharu',
    'profile.confirm_new_password'   => 'Sahkan Kata Laluan Baharu',
    'profile.update_success'         => 'Profil berjaya dikemaskini.',
    'profile.password_changed'       => 'Kata laluan berjaya ditukar.',
    'profile.wrong_current_password' => 'Kata laluan semasa tidak betul.',
    'profile.dark_mode'              => 'Mod Gelap',
    'profile.light_mode'             => 'Mod Terang',
    'profile.language'               => 'Bahasa',
    'profile.preferences'            => 'Keutamaan',
    'profile.account_info'           => 'Maklumat Akaun',
    'profile.member_since'           => 'Ahli sejak',

    // ---- Validation -----------------------------------------
    'validation.invalid_email'     => 'Sila masukkan alamat e-mel yang sah.',
    'validation.password_required' => 'Kata laluan diperlukan.',
    'validation.password_min'      => 'Kata laluan mesti sekurang-kurangnya 6 aksara.',
    'validation.password_mismatch' => 'Kata laluan tidak sepadan.',
    'validation.fullname_required' => 'Nama penuh mesti sekurang-kurangnya 2 aksara.',
    'validation.email_taken'       => 'Alamat e-mel ini sudah didaftarkan.',

    // ---- General --------------------------------------------
    'general.save'             => 'Simpan Perubahan',
    'general.cancel'           => 'Batal',
    'general.submit'           => 'Hantar',
    'general.loading'          => 'Memuatkan...',
    'general.yes'              => 'Ya',
    'general.no'               => 'Tidak',
    'general.status'           => 'Status',
    'general.actions'          => 'Tindakan',
    'general.search'           => 'Cari',
    'general.back'             => 'Kembali',

    // ---- Footer ---------------------------------------------
    'footer.contact'           => 'Hubungi Kami',
    'footer.rights'            => 'Hak cipta terpelihara.',

    // ---- Task statuses --------------------------------------
    'task.status.pending'      => 'Tertunda',
    'task.status.in_progress'  => 'Sedang Berjalan',
    'task.status.completed'    => 'Selesai',
    'task.status.cancelled'    => 'Dibatalkan',

    // ---- Task priorities ------------------------------------
    'task.priority.low'        => 'Rendah',
    'task.priority.medium'     => 'Sederhana',
    'task.priority.high'       => 'Tinggi',
];
