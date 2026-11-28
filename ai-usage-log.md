**ai usage log:** 

---

**milestone 1:**

tujuan:
membantu kita mengadaptasi design kasar ke dalam html dalam bentuk wireframe

prompt:
buatkan wireframe low-fidelity sederhana dalam satu file .html, 4 halaman yaitu (login,dashboard,daftar produk,form produk),
masing masing dalam tampilan desktop dan mobile.
(prompt digunakan untuk claude ai)

file yang tambahkan:
- wireframe.html

---

**milestone 2:**

tujuan:
membantu membuat front-end statis lengkap untuk aplikasi StokFlow,
mencakup layout, komponen CSS, halaman-halaman utama, dan interaksi dasar JavaScript.

prompt:
- membuat fondasi layout (TAHAP 1): style.css, header.php, sidebar.php, footer.php, app.js, dashboard.php (kerangka)
- mengisi konten lengkap (TAHAP 2): login.php, dashboard.php (isi), pages/produk/index.php, pages/produk/form.php, pages/kategori/index.php, pages/transaksi/index.php, logout.php, index.php
(prompt digunakan untuk claude ai)

file yang tambahkan:
- index.php — redirect ke login
- login.php — halaman login dua panel dengan validasi JS
- dashboard.php — 4 kartu ringkasan + tabel transaksi terbaru
- logout.php — redirect ke login
- includes/header.php — topbar, Google Fonts, link CSS
- includes/sidebar.php — menu navigasi dengan ikon SVG
- includes/footer.php — tutup HTML, link JS
- assets/css/style.css — layout responsif, komponen, halaman login, tabel, form
- assets/js/app.js — jam real-time, drawer sidebar mobile, validasi form login & produk
- pages/produk/index.php — daftar produk dengan toolbar, tabel 8 baris, pagination
- pages/produk/form.php — form tambah produk dengan validasi
- pages/kategori/index.php — daftar kategori
- pages/transaksi/index.php — riwayat transaksi

---

**milestone 3:**

tujuan:
menambahkan session dan proses login PHP sederhana dengan akun sementara.

prompt:
tambahkan kode berikut ke `login.php`:

```php
<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

// Daftar akun sementara — akan diganti tabel users di Milestone 4
$daftar_akun = [
    ['id' => 1, 'username' => 'bos', 'password' => 'bos123', 'nama' => 'Bos'],
    ['id' => 2, 'username' => 'kasir', 'password' => 'kasir123', 'nama' => 'Kasir'],
];

// Pola materi dosen: function menerima parameter, foreach, if/AND, return
function cekLogin(string $user, string $pass) {
    global $daftar_akun;
    foreach ($daftar_akun as $akun) {
        if ($user == $akun['username'] AND $pass == $akun['password']) {
            return $akun;
        }
    }
    return false;
}


$pesan_error   = '';
$pesan_sukses  = '';
$username_input = '';
$percobaan_salah = (int) ($_SESSION['login_attempts'] ?? 0);
if ($percobaan_salah >= 3) {
    $percobaan_salah = 0;
    $_SESSION['login_attempts'] = 0;
}

if (isset($_GET['logout']) && $_GET['logout'] === '1') {
    $pesan_sukses = 'Anda berhasil keluar';
}

// Pola materi dosen: pemrosesan hanya berjalan jika method POST
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username_input = trim($_POST['username'] ?? '');
    $password_input = $_POST['password'] ?? '';

    // var_dump($_POST); // aktifkan untuk debug

    if ($username_input === '' OR $password_input === '') {
        $pesan_error = 'Username dan password wajib diisi';
    } else {
        $hasil = cekLogin($username_input, $password_input);
        if ($hasil !== false) {
            unset($_SESSION['login_attempts']);
            session_regenerate_id(true);
            $_SESSION['user_id']  = $hasil['id'];
            $_SESSION['username'] = $hasil['username'];
            $_SESSION['nama']     = $hasil['nama'];
            $_SESSION['flash']    = 'Selamat datang, ' . $hasil['nama'] . '!';
            header('Location: dashboard.php');
            exit;
        } else {
            $percobaan_salah++;
            $_SESSION['login_attempts'] = $percobaan_salah >= 3 ? 0 : $percobaan_salah;
            $pesan_error = 'Username atau password salah';
        }
    }
}
```

file yang diubah:
- `login.php` — menambahkan session, daftar akun sementara, fungsi cek login, dan pemrosesan login.

perubahan tambahan:

tujuan:
menambahkan feedback visual saat login, transisi masuk dashboard, dan menyesuaikan tampilan login di HP.

prompt:
- pertahankan password setelah login gagal pertama dan kedua, kosongkan setelah tiga kali gagal, dan beri feedback getar/animasi saat error
- tambahkan animasi kedip dan perubahan ikon mata saat password ditampilkan atau disembunyikan
- tampilkan skeleton dashboard dengan shimmer kiri ke kanan hanya pada area konten saat transisi login berhasil
- sesuaikan tampilan login HP dengan banner sambutan di atas dan form ringkas di bawah, tanpa mengubah tampilan desktop
- sembunyikan scrollbar di form produk tanpa mematikan fungsi scroll
- pastikan form produk memakai session agar nama pengguna yang login tampil di header

file yang diubah:
- `login.php` — markup skeleton dashboard dan ikon toggle password
- `assets/js/app.js` — feedback login, toggle password, dan transisi skeleton
- `assets/css/style.css` — layout login HP, animasi feedback, shimmer, dan scrollbar khusus form produk
- `includes/header.php` — dukungan kelas halaman khusus untuk form produk
- `includes/footer.php` — pemuatan JavaScript dengan cache-busting
- `pages/produk/form.php` — proteksi session dan kelas halaman untuk scrollbar