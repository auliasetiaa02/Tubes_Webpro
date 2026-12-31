
<?php
// 1. Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "jelajah_indonesia");

if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}

$hasil = "";
$status = "";

// 2. Proses formulir kontak
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $pesan = trim($_POST["pesan"] ?? "");

    if ($nama == "" || $email == "" || $pesan == "") {
        $hasil = "Semua kolom harus diisi!";
        $status = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $hasil = "Format email tidak valid!";
        $status = "error";

    } else {
        // 3. Simpan pesan ke database
        $stmt = $koneksi->prepare(
            "INSERT INTO pesan (nama, email, pesan) VALUES (?, ?, ?)"
        );

        $stmt->bind_param("sss", $nama, $email, $pesan);

        if ($stmt->execute()) {
            $hasil = "Terima kasih, " . htmlspecialchars($nama) .
                     "! Pesan berhasil disimpan.";
            $status = "success";
        } else {
            $hasil = "Pesan gagal disimpan.";
            $status = "error";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jelajah Indonesia</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f7ed;
            color: #263b2d;
        }

        header {
            background: #285943;
            color: white;
            text-align: center;
            padding: 30px 15px;
        }

        header h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        nav {
            background: #1d4030;
            padding: 15px;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 0 18px;
            font-weight: bold;
            transition: 0.3s;
        }

        nav a:hover {
            color: #c5e8a5;
        }

        section {
            padding: 50px 8%;
        }

        .beranda {
            text-align: center;
            background: #dcebd8;
            padding: 80px 20px;
        }

        .beranda h2 {
            font-size: 30px;
            margin-bottom: 15px;
        }

        .beranda p {
            line-height: 1.7;
        }

        .judul {
            text-align: center;
            margin-bottom: 30px;
        }

        .destinasi {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
        }

        .kartu {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 10px #0002;
            transition: 0.3s;
        }

        .kartu:hover {
            transform: translateY(-7px);
        }

        .kartu img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .isi-kartu {
            padding: 18px;
        }

        .isi-kartu h3 {
            margin-bottom: 10px;
            color: #285943;
        }

        .kontak {
            background: #e3eddf;
        }

        form {
            max-width: 550px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0 18px;
            border: 1px solid #bbb;
            border-radius: 6px;
            font-size: 15px;
        }

        button {
            background: #285943;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4030;
        }

        .hasil {
            max-width: 550px;
            margin: 0 auto 20px;
            padding: 12px;
            border-radius: 6px;
            text-align: center;
        }

        .success {
            background: #d5f0d5;
            color: #205c2b;
        }

        .error {
            background: #ffdede;
            color: #a02020;
        }

        footer {
            background: #1d4030;
            color: white;
            text-align: center;
            padding: 20px;
        }

        @media (max-width: 600px) {
            nav a {
                display: inline-block;
                margin: 7px;
            }

            header h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <header>
        <h1>Jelajah Indonesia</h1>
        <p>Temukan Destinasi Wisata Favoritmu</p>
    </header>

    <nav>
        <a href="#beranda">Beranda</a>
        <a href="#destinasi">Destinasi</a>
        <a href="#kontak">Kontak</a>
    </nav>

    <section class="beranda" id="beranda">
        <h2>Selamat Datang di Jelajah Indonesia!</h2>
        <p>
            Indonesia memiliki banyak tempat wisata yang indah.
            Mari temukan destinasi favorit dan jelajahi keindahan
            alam serta budaya Indonesia.
        </p>
    </section>

    <section id="destinasi">
        <h2 class="judul">Destinasi Wisata</h2>

        <div class="destinasi">

            <div class="kartu">
                <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=600"
                     alt="Wisata Bali">
                <div class="isi-kartu">
                    <h3>Bali</h3>
                    <p>Pulau dengan pantai indah dan budaya yang menarik.</p>
                </div>
            </div>

            <div class="kartu">
                <img src="https://images.unsplash.com/photo-1516690561799-46d8f74f9abf?w=600"
                     alt="Wisata Raja Ampat">
                <div class="isi-kartu">
                    <h3>Raja Ampat</h3>
                    <p>Keindahan laut dan pulau-pulau yang menakjubkan.</p>
                </div>
            </div>

            <div class="kartu">
                <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=600"
                     alt="Wisata Gunung">
                <div class="isi-kartu">
                    <h3>Gunung Bromo</h3>
                    <p>Pemandangan pegunungan dan matahari terbit yang indah.</p>
                </div>
            </div>

        </div>
    </section>

    <section class="kontak" id="kontak">
        <h2 class="judul">Hubungi Kami</h2>

        <?php if ($hasil != ""): ?>
            <div class="hasil <?php echo $status; ?>">
                <?php echo $hasil; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="#kontak">
            <label>Nama Lengkap</label>
            <input type="text" name="nama"
                   placeholder="Masukkan nama kamu" required>

            <label>Email</label>
            <input type="email" name="email"
                   placeholder="Masukkan email kamu" required>

            <label>Pesan</label>
            <textarea name="pesan" rows="5"
                      placeholder="Tuliskan pesan kamu" required></textarea>

            <button type="submit">Kirim Pesan</button>
        </form>
    </section>

    <footer>
        <p>&copy; 2026 Jelajah Indonesia. Semua Hak Dilindungi.</p>
    </footer>

    <script>
        // Pesan sambutan
        window.addEventListener("load", function() {
            alert("Selamat datang di Website Jelajah Indonesia!");
        });
    </script>

</body>
</html>

<?php
$koneksi->close();
?>
