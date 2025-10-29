<?php
/**
 * File: index.php
 * Halaman utama (Operasi READ).
 * Menampilkan semua data siswa dari database menggunakan tabel modern.
 */

// 1. Sertakan file koneksi (sudah termasuk session_start())
require_once 'includes/db.php';

// 2. Logika untuk mengambil data
try {
    // Ambil semua data dari tabel 'siswa', urutkan dari terbaru
    $stmt = $pdo->query("SELECT * FROM siswa ORDER BY id DESC");
    $siswaList = $stmt->fetchAll();

} catch (PDOException $e) {
    // Tangani error jika kueri gagal
    die("Error mengambil data: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - CRUD PHP</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    <div class="container">

        <div class="header-area">
            <h1 class="animate__animated animate__fadeInDown">Data Siswa</h1>
            <a href="create.php" class="btn btn-primary">
                + Tambah Siswa Baru
            </a>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert 
                <?php echo strpos($_SESSION['message'], 'Gagal') !== false ? 'alert-danger' : 'alert-success'; ?>">
                <?php
                // Tampilkan pesan
                echo $_SESSION['message'];
                // Hapus pesan setelah ditampilkan agar tidak muncul lagi
                unset($_SESSION['message']);
                ?>
            </div>
        <?php endif; ?>

        <table class="content-table">
            <thead>
                <tr>
                    <th>Nama Lengkap</th>
                    <th>NISN</th>
                    <th>Email</th>
                    <th>Jurusan</th>
                    <th>No. Telepon</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($siswaList)): ?>
                    <tr>
                        <td colspan="7" class="empty-row">Belum ada data siswa.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($siswaList as $siswa): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($siswa['nama_lengkap']); ?></td>
                            <td><?php echo htmlspecialchars($siswa['nisn']); ?></td>
                            <td><?php echo htmlspecialchars($siswa['email']); ?></td>
                            <td><?php echo htmlspecialchars($siswa['jurusan']); ?></td>
                            <td><?php echo htmlspecialchars($siswa['no_telepon']); ?></td>
                            <td><?php echo htmlspecialchars($siswa['alamat']); ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $siswa['id']; ?>" class="btn btn-edit">
                                    Edit
                                </a>
                                <a href="delete.php?id=<?php echo $siswa['id']; ?>" class="btn btn-delete"
                                    onclick="konfirmasiHapus(event, '<?php echo htmlspecialchars($siswa['nama_lengkap']); ?>')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

    </div>
    <script>
        /**
         * Fungsi ini akan dipanggil oleh tombol 'Hapus'
         * 'event' dipakai untuk mencegah link berjalan
         * 'nama' dipakai untuk menampilkan nama siswa di popup
         */
        function konfirmasiHapus(event, nama) {
            // 1. Mencegah link berjalan (agar tidak pindah halaman dulu)
            event.preventDefault();

            // 2. Mengambil URL hapus dari link yang diklik
            var url = event.target.href;

            // 3. Menampilkan popup SweetAlert
            Swal.fire({
                title: 'Anda Yakin?',
                text: "Anda akan menghapus data '" + nama + "'. Data ini tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus Saja!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                // 4. Jika user klik "Ya, Hapus Saja!"
                if (result.isConfirmed) {
                    // Arahkan browser ke URL hapus
                    window.location.href = url;
                }
            });
        }
    </script>
</body>

</html>