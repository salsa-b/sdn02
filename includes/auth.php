<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function str_limit(?string $value, int $limit = 140): string
{
    $text = (string)$value;
    if (function_exists('mb_strimwidth')) {
        return mb_strimwidth($text, 0, $limit, '...');
    }
    return strlen($text) > $limit ? substr($text, 0, $limit - 3) . '...' : $text;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return isset($_SESSION['user']);
}

function require_login(string $loginUrl = 'login.php'): void
{
    if (!is_logged_in()) {
        header('Location: ' . $loginUrl);
        exit;
    }
}

function require_admin(string $loginUrl = 'login.php'): void
{
    $user = current_user();
    if (!$user || ($user['role'] ?? '') !== 'admin') {
        header('Location: ' . $loginUrl);
        exit;
    }
}

function role_label(string $role): string
{
    return 'Admin Sekolah';
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function get_pengaturan(PDO $pdo): array
{
    $default = [
        'nama_sekolah' => 'SD Negeri 02 Bandar Putih',
        'npsn' => '10803393',
        'akreditasi' => 'C',
        'tahun_ajaran' => '2026/2027',
        'alamat' => 'Talang Surabaya, RT 02 / RW 04, Desa Bandar Putih, Kec. Kotabumi Selatan, Kab. Lampung Utara 34511',
        'telepon' => '085279494647',
        'email' => 'sdbpbandarputih@gmail.com',
        'kepala_sekolah' => 'Erta Yulita, S.Pd., M.Pd.',
        'sambutan' => 'Kami berkomitmen menghadirkan lingkungan belajar yang aman, ramah anak, dan literat—serta layanan sistem informasi yang transparan bagi orang tua dan masyarakat.',
        'visi' => 'Membina Akhlak, Meraih Prestasi, Berwawasan Global yang Dilandasi Nilai-Nilai Budaya Luhur dengan Ajaran Agama.',
        'misi' => "Menanamkan keyakinan/akidah melalui pengamalan ajaran agama.\nMengoptimalkan proses pembelajaran dan bimbingan.\nMengembangkan pengetahuan di bidang IPTEK, Bahasa, Olahraga, dan Seni Budaya sesuai bakat, minat, dan potensi siswa.\nMenjalin kerja sama yang harmonis antara warga sekolah dan lingkungan.",
        'foto_beranda_1' => 'gedung-papan-nama.jpg',
        'foto_beranda_2' => 'guru-pgri-1.jpg',
        'foto_beranda_3' => 'lomba-tingkat-piala.jpg',
        'hero_judul' => 'Membina Akhlak, Meraih Prestasi, Berwawasan Global',
        'hero_deskripsi' => 'Menyajikan informasi profil sekolah, program pembelajaran, berita, dan dokumentasi kegiatan bagi masyarakat umum.',
        'sekilas_judul' => 'Lingkungan Belajar Aman, Nyaman, dan Terintegrasi',
        'sekilas_deskripsi' => 'Menggabungkan pembelajaran aktif dengan pembiasaan karakter sehari-hari.',
        'keunggulan_1_judul' => 'Kurikulum Merdeka & P5',
        'keunggulan_1_ket' => 'Pembelajaran aktif + Mulok Bahasa Lampung',
        'keunggulan_2_judul' => 'Pojok Baca & Karya',
        'keunggulan_2_ket' => 'Budaya literasi di setiap ruang kelas',
        'keunggulan_3_judul' => 'Pembiasaan 5S & Dhuha',
        'keunggulan_3_ket' => 'Karakter religius, senam GGB & sarapan sehat',
        'keunggulan_4_judul' => 'Program Inklusif',
        'keunggulan_4_ket' => 'Terbuka dan ramah bagi seluruh peserta didik',
    ];
    try {
        $row = $pdo->query('SELECT * FROM pengaturan WHERE id_pengaturan = 1 LIMIT 1')->fetch();
        return $row ? array_merge($default, $row) : $default;
    } catch (Throwable $e) {
        return $default;
    }
}
