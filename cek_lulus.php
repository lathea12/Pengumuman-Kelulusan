<?php
require 'config.php';
require 'koneksi.php';

$waktu_sekarang = date("Y-m-d H:i:s");
$akses_ditolak = false;
$data_siswa = null;
$pesan_error = "";
$sudah_dicari = false;

// Perbaikan pengecekan waktu menggunakan strtotime
if (strtotime($waktu_sekarang) < strtotime($waktu_pengumuman)) {
    $akses_ditolak = true;
} else {
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['nisn'])) {
        $sudah_dicari = true;
        $nisn = trim($_POST['nisn']);

        $stmt = mysqli_prepare($koneksi, "SELECT nisn, nama_siswa, nilai_rata_rata, status_lulus FROM siswa WHERE nisn = ?");
        mysqli_stmt_bind_param($stmt, "s", $nisn);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            $data_siswa = $row;
        } else {
            $pesan_error = "NISN <strong>" . htmlspecialchars($nisn) . "</strong> tidak ditemukan.";
        }
        mysqli_stmt_close($stmt);
    } else {
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Kelulusan</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
</head>

<body>

    <div class="header-section">
        <div class="icon-circle">
            <svg viewBox="0 0 24 24">
                <path
                    d="M12 3L1 9L5 11.18V17.18L12 21L19 17.18V11.18L21 10.09V17H23V9L12 3ZM18.82 9L12 12.72L5.18 9L12 5.28L18.82 9ZM17 15.99L12 18.72L7 15.99V12.27L12 15L17 12.27V15.99Z" />
            </svg>
        </div>
        <h1>Pengumuman Kelulusan</h1>
        <p>Sistem Informasi Kelulusan Siswa</p>
    </div>

    <div class="card">
        <?php if ($akses_ditolak): ?>
            <div class="result-header animate-pop">
                <div class="icon-result icon-gagal"><svg viewBox="0 0 24 24">
                        <path
                            d="M19 6.41L17.59 5L12 10.59L6.41 5L5 6.41L10.59 12L5 17.59L6.41 19L12 13.41L17.59 19L19 17.59L13.41 12L19 6.41Z" />
                    </svg></div>
                <h2 class="title-gagal">AKSES DITOLAK</h2>
                <p class="nisn-text">Pengumuman belum dimulai.</p>
            </div>
            <a href="index.php" class="btn-secondary animate-fade delay-1">Kembali</a>

        <?php elseif ($sudah_dicari): ?>
            <?php if ($data_siswa): ?>

                <?php if ($data_siswa['status_lulus'] == 'Lulus'): ?>
                    <div class="result-header animate-pop">
                        <div class="icon-result icon-lulus"><svg viewBox="0 0 24 24">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                            </svg></div>
                        <h2 class="title-lulus">SELAMAT! ANDA LULUS</h2>
                        <p class="nisn-text">NISN: <?= htmlspecialchars($data_siswa['nisn']) ?></p>
                    </div>

                    <div class="data-box animate-fade delay-1">
                        <div class="data-row"><span class="data-label">Nama:</span><span
                                class="data-value"><?= htmlspecialchars($data_siswa['nama_siswa']) ?></span></div>
                        <div class="data-row"><span class="data-label">Nilai Rata-rata:</span><span
                                class="data-value"><?= htmlspecialchars($data_siswa['nilai_rata_rata']) ?></span></div>
                        <div class="data-row"><span class="data-label">Status:</span><span class="badge-status-lulus">LULUS</span>
                        </div>
                    </div>

                    <p class="pesan-motivasi animate-fade delay-2">Selamat atas kelulusan Anda! Teruslah berprestasi dan raih
                        cita-cita Anda.</p>

                    <a href="index.php" class="btn-secondary animate-fade delay-3">Cek NISN Lainnya</a>

                    <script>
                        window.onload = function () {
                            setTimeout(function () {
                                confetti({ particleCount: 150, spread: 80, origin: { y: 0.6 } });
                            }, 500); // Confetti meledak setelah animasi popIn selesai
                        };
                    </script>

                <?php else: ?>
                    <div class="result-header animate-pop">
                        <div class="icon-result icon-gagal"><svg viewBox="0 0 24 24">
                                <path
                                    d="M19 6.41L17.59 5L12 10.59L6.41 5L5 6.41L10.59 12L5 17.59L6.41 19L12 13.41L17.59 19L19 17.59L13.41 12L19 6.41Z" />
                            </svg></div>
                        <h2 class="title-gagal">MOHON MAAF</h2>
                        <p class="nisn-text">NISN: <?= htmlspecialchars($data_siswa['nisn']) ?></p>
                    </div>

                    <div class="data-box animate-fade delay-1">
                        <div class="data-row"><span class="data-label">Nama:</span><span
                                class="data-value"><?= htmlspecialchars($data_siswa['nama_siswa']) ?></span></div>
                        <div class="data-row"><span class="data-label">Nilai Rata-rata:</span><span
                                class="data-value"><?= htmlspecialchars($data_siswa['nilai_rata_rata']) ?></span></div>
                        <div class="data-row"><span class="data-label">Status:</span><span class="badge-status-gagal">TIDAK
                                LULUS</span></div>
                    </div>

                    <p class="pesan-motivasi animate-fade delay-2">Jangan berkecil hati. Gunakan kesempatan ini untuk belajar lebih
                        giat lagi.</p>

                    <a href="index.php" class="btn-secondary animate-fade delay-3">Cek NISN Lainnya</a>
                <?php endif; ?>

            <?php else: ?>
                <div class="result-header animate-pop">
                    <div class="icon-result icon-gagal"><svg viewBox="0 0 24 24">
                            <path
                                d="M11 15h2v2h-2zm0-8h2v6h-2zm.99-5C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z" />
                        </svg></div>
                    <h2 class="title-gagal">DATA TIDAK DITEMUKAN</h2>
                    <p class="nisn-text">NISN: <?= htmlspecialchars($nisn) ?></p>
                </div>
                <p class="pesan-motivasi animate-fade delay-1">Pastikan nomor yang dimasukkan sudah benar.</p>
                <a href="index.php" class="btn-secondary animate-fade delay-2">Kembali</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <div class="footer-text">© 2026 Sistem Pengumuman Kelulusan</div>

</body>

</html>