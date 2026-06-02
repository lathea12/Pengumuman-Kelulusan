<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman Kelulusan</title>
    <link rel="stylesheet" href="style.css">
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
        <p>Masukkan NISN Anda untuk melihat hasil kelulusan</p>
    </div>

    <div class="card">
        <div id="teks-waktu">Tunggu sebentar...</div>

        <form action="cek_lulus.php" method="POST" id="form-kelulusan" style="display:none;">
            <div class="form-group">
                <label>Nomor Induk Siswa Nasional (NISN)</label>
                <div class="input-wrapper">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M15.5 14H14.71L14.43 13.73C15.41 12.59 16 11.11 16 9.5C16 5.91 13.09 3 9.5 3C5.91 3 3 5.91 3 9.5C3 13.09 5.91 16 9.5 16C11.11 16 12.59 15.41 13.73 14.43L14 14.71V15.5L19 20.49L20.49 19L15.5 14ZM9.5 14C7.01 14 5 11.99 5 9.5C5 7.01 7.01 5 9.5 5C11.99 5 14 7.01 14 9.5C14 11.99 11.99 14 9.5 14Z" />
                    </svg>
                    <input type="text" name="nisn" class="form-control" placeholder="Masukkan NISN" required
                        autocomplete="off" maxlength="20">
                </div>
            </div>
            <button type="submit" class="btn-primary">
                <svg viewBox="0 0 24 24">
                    <path
                        d="M15.5 14H14.71L14.43 13.73C15.41 12.59 16 11.11 16 9.5C16 5.91 13.09 3 9.5 3C5.91 3 3 5.91 3 9.5C3 13.09 5.91 16 9.5 16C11.11 16 12.59 15.41 13.73 14.43L14 14.71V15.5L19 20.49L20.49 19L15.5 14ZM9.5 14C7.01 14 5 11.99 5 9.5C5 7.01 7.01 5 9.5 5C11.99 5 14 7.01 14 9.5C14 11.99 11.99 14 9.5 14Z" />
                </svg>
                Cek Hasil Kelulusan
            </button>

            <!-- <div class="demo-section">
                <p>Contoh NISN untuk demo (di database):</p>
                <div class="demo-grid">
                    <div class="demo-badge">10001 (Lulus)</div>
                    <div class="demo-badge">10003 (Gagal)</div>
                    <div class="demo-badge">10010 (Lulus)</div>
                    <div class="demo-badge">10014 (Gagal)</div>
                </div>
            </div> -->
        </form>
    </div>

    <div class="footer-text">© 2026 Sistem Pengumuman Kelulusan</div>

    <script>
        // Menggunakan Unix Timestamp (Angka murni dalam milidetik) agar 100% terbaca semua browser
        var countDownDate = <?php echo strtotime($waktu_pengumuman) * 1000; ?>;
        var serverTime = <?php echo time() * 1000; ?>;

        var x = setInterval(function () {
            serverTime = serverTime + 1000;
            var distance = countDownDate - serverTime;

            var days = Math.floor(distance / (1000 * 60 * 60 * 24));
            var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById("teks-waktu").innerHTML = "Akses dibuka dalam: " + days + "h " + hours + "j " + minutes + "m " + seconds + "d";

            if (distance < 0) {
                clearInterval(x);
                document.getElementById("teks-waktu").style.display = "none";
                document.getElementById("form-kelulusan").style.display = "block";
            }
        }, 1000);
    </script>
</body>

</html>
</body>

</html>