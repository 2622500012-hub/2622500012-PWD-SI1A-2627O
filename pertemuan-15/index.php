<?php
session_start();

require_once("fungsi.php");
require_once("koneksi.php");

// ========================================
// P14: MODE EDIT - MENGAMBIL DATA BERDASARKAN ID
// ========================================

$modeEdit = false;
$dataEdit = [];

if (isset($_GET["id"])) {
    $idEdit = filter_var($_GET["id"], FILTER_VALIDATE_INT);

    if ($idEdit === false || $idEdit < 1) {
        $_SESSION["form_errors"] = ["ID data tidak valid."];
        header("Location: index.php#contact");
        exit;
    }

    $sqlEdit = "SELECT * FROM tbl_kontak_2622500012 WHERE id = ?";
    $stmtEdit = mysqli_prepare($koneksi, $sqlEdit);

    if ($stmtEdit) {
        mysqli_stmt_bind_param($stmtEdit, "i", $idEdit);
        mysqli_stmt_execute($stmtEdit);

        $hasilEdit = mysqli_stmt_get_result($stmtEdit);
        $dataEdit = mysqli_fetch_assoc($hasilEdit);

        mysqli_stmt_close($stmtEdit);
    }

    if ($dataEdit) {
        $modeEdit = true;
    } else {
        $_SESSION["form_errors"] = ["Data yang ingin diedit tidak ditemukan."];
        header("Location: index.php#contact");
        exit;
    }
}

// ========================================
// P11: MENGAMBIL DATA DARI DATABASE
// ========================================

$sql = "SELECT * FROM tbl_kontak_2622500012";
$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
    die("Kueri SELECT gagal dijalankan.");
}

$dataKontak = [];

while ($baris = mysqli_fetch_assoc($hasil)) {
    $dataKontak[] = $baris;
}

// ========================================
// P12 + P14: PROSES FORMULIR
// ========================================

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Menentukan apakah formulir tambah atau edit.
    $aksiForm = $_POST["aksi"] ?? "tambah";

    $idUpdate = filter_var(
        $_POST["id"] ?? null,
        FILTER_VALIDATE_INT
    );

    // P15: aksi yang diizinkan.
    if (!in_array($aksiForm, ["tambah", "update", "hapus"], true)) {
        $_SESSION["form_errors"] = ["Aksi formulir tidak valid."];
        header("Location: index.php#contact");
        exit;
    }

    // P15: proses DELETE.
    if ($aksiForm === "hapus") {
        $idInput = is_string($_POST["id"] ?? null) ? trim($_POST["id"]) : "";
        $idHapus = filter_var($idInput, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

        if ($idHapus === false) {
            $_SESSION["form_errors"] = ["ID data tidak valid. Penghapusan tidak dapat dilakukan."];
            unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
        } else {
            $sqlDelete = "DELETE FROM tbl_kontak_2622500012 WHERE id = ?";
            $stmtDelete = mysqli_prepare($koneksi, $sqlDelete);

            if (!$stmtDelete) {
                $_SESSION["form_errors"] = ["Kueri DELETE gagal disiapkan."];
                unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
            } else {
                mysqli_stmt_bind_param($stmtDelete, "i", $idHapus);

                if (mysqli_stmt_execute($stmtDelete)) {
                    if (mysqli_stmt_affected_rows($stmtDelete) === 1) {
                        $_SESSION["status_validasi"] = "Data berhasil dihapus.";
                        unset($_SESSION["form_errors"], $_SESSION["old_input"]);
                    } else {
                        $_SESSION["form_errors"] = ["Data tidak ditemukan atau tidak ada data yang dihapus."];
                        unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
                    }
                } else {
                    $_SESSION["form_errors"] = ["Penghapusan data gagal dijalankan."];
                    unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
                }

                mysqli_stmt_close($stmtDelete);
            }
        }

        header("Location: index.php#contact");
        exit;
    }

    // Mengambil data formulir.
    $nama = is_string($_POST["nama"] ?? null)
        ? trim($_POST["nama"]) : "";

    $email = is_string($_POST["email"] ?? null)
        ? trim($_POST["email"]) : "";

    $semesterForm = is_string($_POST["semester"] ?? null)
        ? trim($_POST["semester"]) : "";

    $tanggal = is_string($_POST["tanggal"] ?? null)
        ? trim($_POST["tanggal"]) : "";

    $jenisPesan = is_string($_POST["jenis_pesan"] ?? null)
        ? trim($_POST["jenis_pesan"]) : "";

    $prodi = is_string($_POST["prodi"] ?? null)
        ? trim($_POST["prodi"]) : "";

    $pesan = is_string($_POST["pesan"] ?? null)
        ? trim($_POST["pesan"]) : "";

    // Mengambil data checkbox.
    $minatInput = $_POST["minat"] ?? [];
    $minatValid = [];

    if (is_array($minatInput)) {
        foreach ($minatInput as $pilihan) {
            if (
                is_string($pilihan) &&
                in_array($pilihan, ["HTML", "CSS"], true)
            ) {
                $minatValid[] = $pilihan;
            }
        }
    }

    // ========================================
    // VALIDASI DATA
    // ========================================

    if (strlen($nama) < 3 || strlen($nama) > 50) {
        $errors[] = "Nama harus diisi 3 sampai 50 karakter.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Alamat email tidak valid.";
    }

    $semesterValid = filter_var(
        $semesterForm,
        FILTER_VALIDATE_INT
    );

    if (
        $semesterValid === false ||
        $semesterValid < 1 ||
        $semesterValid > 14
    ) {
        $errors[] = "Semester harus berupa angka 1 sampai 14.";
    }

    $tanggalValid = false;

    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
        $bagianTanggal = explode("-", $tanggal);

        $tanggalValid = checkdate(
            (int) $bagianTanggal[1],
            (int) $bagianTanggal[2],
            (int) $bagianTanggal[0]
        );
    }

    if (!$tanggalValid) {
        $errors[] = "Tanggal kunjungan tidak valid.";
    }

    if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) {
        $errors[] = "Jenis pesan tidak valid.";
    }

    if (count($minatValid) === 0) {
        $errors[] = "Pilih minimal satu topik yang diminati.";
    }

    if (!in_array($prodi, ["SI", "TI"], true)) {
        $errors[] = "Program studi tidak valid.";
    }

    if ($pesan === "" || strlen($pesan) > 300) {
        $errors[] = "Pesan harus diisi dan maksimal 300 karakter.";
    }

    // ID wajib valid ketika melakukan UPDATE.
    if ($aksiForm === "update" && (!$idUpdate || $idUpdate < 1)) {
        $errors[] = "ID data untuk diperbarui tidak valid.";
    }

    // Menyimpan input untuk ditampilkan kembali.
    $oldInput = [
        "nama" => $nama,
        "email" => $email,
        "semester" => $semesterForm,
        "tanggal" => $tanggal,
        "jenis_pesan" => $jenisPesan,
        "minat" => $minatValid,
        "prodi" => $prodi,
        "pesan" => $pesan
    ];

    // ========================================
    // JIKA VALIDASI GAGAL
    // ========================================

    if (count($errors) > 0) {

        $_SESSION["form_errors"] = $errors;
        $_SESSION["old_input"] = $oldInput;
        unset($_SESSION["status_validasi"]);

    } else {

        // Menggabungkan pilihan checkbox.
        $minat = implode(", ", $minatValid);

        // ========================================
        // P14: UPDATE DATA
        // ========================================

        if ($aksiForm === "update") {

            // G.1: Memeriksa apakah data masih tersedia.
            $sqlCek = "SELECT id FROM tbl_kontak_2622500012 WHERE id = ?";
            $stmtCek = mysqli_prepare($koneksi, $sqlCek);

            if ($stmtCek) {

                mysqli_stmt_bind_param($stmtCek, "i", $idUpdate);
                mysqli_stmt_execute($stmtCek);
                mysqli_stmt_store_result($stmtCek);

                $dataDitemukan = mysqli_stmt_num_rows($stmtCek) === 1;

                mysqli_stmt_close($stmtCek);

                if (!$dataDitemukan) {
                    $_SESSION["form_errors"] = [
                        "Data yang ingin diperbarui tidak ditemukan."
                    ];
                    $_SESSION["old_input"] = $oldInput;
                } else {

                    // G.2: Menyiapkan kueri UPDATE.
                    $sqlUpdate = "UPDATE tbl_kontak_2622500012
                        SET nama = ?,
                            email = ?,
                            semester = ?,
                            tanggal = ?,
                            jenis_pesan = ?,
                            minat = ?,
                            prodi = ?,
                            pesan = ?
                        WHERE id = ?";

                    // G.3: Menyiapkan statement UPDATE.
                    $stmtUpdate = mysqli_prepare($koneksi, $sqlUpdate);

                    if ($stmtUpdate) {

                        // G.4: Mengikat parameter UPDATE.
                        mysqli_stmt_bind_param(
                            $stmtUpdate,
                            "ssisssssi",
                            $nama,
                            $email,
                            $semesterValid,
                            $tanggal,
                            $jenisPesan,
                            $minat,
                            $prodi,
                            $pesan,
                            $idUpdate
                        );

                        // G.5: Menjalankan UPDATE.
                        if (mysqli_stmt_execute($stmtUpdate)) {

                            $_SESSION["status_validasi"] =
                                "Data berhasil diperbarui.";

                            unset($_SESSION["form_errors"]);
                            unset($_SESSION["old_input"]);

                        } else {

                            $_SESSION["form_errors"] = [
                                "Data gagal diperbarui."
                            ];

                            $_SESSION["old_input"] = $oldInput;
                        }

                        mysqli_stmt_close($stmtUpdate);

                    } else {

                        // G.6: Jika statement UPDATE gagal disiapkan.
                        $_SESSION["form_errors"] = [
                            "Kueri UPDATE gagal disiapkan."
                        ];

                        $_SESSION["old_input"] = $oldInput;
                    }
                }

            } else {

                $_SESSION["form_errors"] = [
                    "Kueri pemeriksaan data gagal disiapkan."
                ];

                $_SESSION["old_input"] = $oldInput;
            }

        // ========================================
        // P12: INSERT DATA BARU
        // ========================================

        } else {

            $sqlInsert = "INSERT INTO tbl_kontak_2622500012
                (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($koneksi, $sqlInsert);

            if ($stmt) {

                mysqli_stmt_bind_param(
                    $stmt,
                    "ssisssss",
                    $nama,
                    $email,
                    $semesterValid,
                    $tanggal,
                    $jenisPesan,
                    $minat,
                    $prodi,
                    $pesan
                );

                if (mysqli_stmt_execute($stmt)) {

                    $_SESSION["status_validasi"] =
                        "Data berhasil disimpan ke database.";

                    unset($_SESSION["form_errors"]);
                    unset($_SESSION["old_input"]);

                } else {

                    $_SESSION["form_errors"] = [
                        "Data gagal disimpan ke database."
                    ];

                    $_SESSION["old_input"] = $oldInput;
                }

                mysqli_stmt_close($stmt);

            } else {

                $_SESSION["form_errors"] = [
                    "Kueri penyimpanan data gagal disiapkan."
                ];

                $_SESSION["old_input"] = $oldInput;
            }
        }
    }

    // ========================================
    // P12 + P14: REDIRECT SETELAH POST
    // ========================================

    if ($aksiForm === "update" && $idUpdate && !empty($_SESSION["form_errors"])) {
        header("Location: index.php?id=" . $idUpdate . "#contact");
    } else {
        header("Location: index.php#contact");
    }

    exit;
}

// ========================================
// P12: MENGAMBIL PESAN DARI SESSION
// ========================================

$errors = $_SESSION["form_errors"] ?? [];
$statusValidasi = $_SESSION["status_validasi"] ?? "";
$oldInput = $_SESSION["old_input"] ?? [];

$adaOldInput = !empty($oldInput);

// Menentukan nilai formulir.
if ($adaOldInput) {
    $nilaiForm = $oldInput;
} elseif ($modeEdit) {
    $nilaiForm = $dataEdit;
} else {
    $nilaiForm = [];
}

// Mengubah teks minat dari database menjadi array.
if ($adaOldInput) {
    $minatForm = $oldInput["minat"] ?? [];
} elseif ($modeEdit) {
    $minatForm = array_map(
        "trim",
        explode(",", $dataEdit["minat"])
    );
} else {
    $minatForm = [];
}

// Menghapus session sementara.
unset($_SESSION["form_errors"]);
unset($_SESSION["status_validasi"]);
unset($_SESSION["old_input"]);

// ========================================
// P6: DATA PROFIL MAHASISWA
// ========================================

$nim = "2622500012";
$namaMahasiswa = "Stella LIndi Adeviani";
$programStudi = "SI";
$tahunAkademik = "2026/2027";
$semester = 4;
$ipk = 3.75;
$statusAktif = true;
$catatanTambahan = null;

const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "satpamal";

$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$semesterValid = $semester >= 1 && $semester <= $batasSemester;

$statusSemester = ($semesterValid && $statusAktif)
    ? "Sesuai rentang"
    : "Perlu diperiksa";

if ($semester < 3) {
    $keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
    $keteranganSemester = "Semester menengah";
} else {
    $keteranganSemester = "Semester akhir";
}

$namaProdi = ($programStudi == "SI")
    ? "Sistem Informasi"
    : (($programStudi == "TI") ? "Teknik Informatika" : "Lainnya");

switch ($programStudi) {
    case "SI":
        $fokusProgramStudi = "Sistem informasi dan proses bisnis";
        break;

    case "TI":
        $fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
        break;

    default:
        $fokusProgramStudi = "Belum ditentukan";
}

// P9
$teknologiWeb = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"];
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Profil Mahasiswa</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>

<header>
    <div class="header-top">
        <h1>Profil Mahasiswa</h1>

        <button
            class="nav-toggle"
            id="navToggle"
            type="button"
            aria-label="Buka navigasi"
            aria-controls="navMenu"
            aria-expanded="false">
            &#9776;
        </button>
    </div>

    <nav>
        <ul id="navMenu">
            <li><a href="#home">Beranda</a></li>
            <li><a href="#about">Tentang</a></li>
            <li><a href="#contact">Kontak</a></li>
        </ul>
    </nav>
</header>

<main>

    <!-- BERANDA -->
    <section id="home">
        <h2>Selamat Datang</h2>

        <p>
            Halo, saya <?= tebal($namaMahasiswa); ?>.
            Saya sedang mempelajari mata kuliah
            <strong><?= bersihkan(NAMA_MATA_KULIAH); ?></strong>
            pada tahun akademik <?= bersihkan($tahunAkademik); ?>.
        </p>

        <img src="img/foto-profil.png" alt="Foto profil mahasiswa" />
    </section>

    <!-- TENTANG SAYA -->
    <section id="about">
        <h2>Tentang Saya</h2>

        <article>
            <h3>Profil Singkat</h3>

            <p>Program Studi: <?= bersihkan($namaProdi . " (" . $programStudi . ")"); ?></p>
            <p>Fokus program studi: <?= bersihkan($fokusProgramStudi); ?></p>
            <p>Status mahasiswa: <?= $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
            <p>Semester: <?= bersihkan($semester . " (" . $keteranganSemester . ")"); ?></p>
            <p>Sisa semester hingga batas: <?= bersihkan($sisaSemester); ?></p>
            <p>Pemeriksaan rentang semester: <?= bersihkan($statusSemester); ?></p>
            <p>IPK: <?= number_format($ipk, 2, ',', '.'); ?></p>
            <p>
                Catatan tambahan:
                <?= $catatanTambahan === null ? "Belum ada" : bersihkan($catatanTambahan); ?>
            </p>

            <h3>Target Belajar (Perulangan for)</h3>

            <ol>
                <?php
                for ($i = 1; $i <= 5; $i++) {
                    echo "<li>Target belajar ke-" . $i . ": ";

                    switch ($i) {
                        case 1:
                            echo "Memahami sintaks dasar PHP.";
                            break;
                        case 2:
                            echo "Menggunakan variabel dan konstanta.";
                            break;
                        case 3:
                            echo "Menerapkan operator dan percabangan.";
                            break;
                        case 4:
                            echo "Menggunakan perulangan for dan while.";
                            break;
                        default:
                            echo "Belum dipetakan";
                            break;
                    }

                    echo "</li>";
                }
                ?>
            </ol>

            <h3>Teknologi Web yang Dipelajari</h3>

            <p>
                Teknologi pertama yang dipelajari:
                <?= bersihkan($teknologiWeb[0]); ?>
            </p>

            <p>Daftar teknologi yang dipelajari:</p>

            <ul>
                <?php foreach ($teknologiWeb as $teknologi): ?>
                    <li><?= bersihkan($teknologi); ?></li>
                <?php endforeach; ?>
            </ul>

            <h3>Semester (Perulangan while)</h3>

            <ol>
                <?php
                $nomorSemester = 1;

                while ($nomorSemester <= 3) {
                    echo "<li>Semester " . $nomorSemester . "</li>";
                    $nomorSemester++;
                }
                ?>
            </ol>
        </article>
    </section>

    <!-- KONTAK -->
    <section id="contact">
        <h2>Kontak</h2>

        <p>
            Kunjungi
            <a target="_blank" href="https://github.com/<?= bersihkan(PROFIL_GITHUB); ?>">
                profil GitHub saya
            </a>.
        </p>

        <?php if (count($errors) > 0): ?>
            <ul class="form-feedback-error">
                <?php foreach ($errors as $error): ?>
                    <li><?= bersihkan($error); ?></li>
                <?php endforeach; ?>
            </ul>

        <?php elseif ($statusValidasi !== ""): ?>
            <p class="form-feedback-success">
                <?= bersihkan($statusValidasi); ?>
            </p>
        <?php endif; ?>

        <!-- P12 + P14: FORM TAMBAH DAN EDIT -->
        <form
            id="contactForm"
            class="js-contact-form"
            data-validation="contact"
            action="index.php"
            method="post"
            novalidate>

            <p class="form-feedback" data-form-feedback aria-live="polite"></p>

            <?php if ($modeEdit): ?>
                <input type="hidden" name="aksi" value="update" />
                <input type="hidden" name="id" value="<?= bersihkan($dataEdit["id"]); ?>" />
                <h3>Edit Data Kontak ID: <?= bersihkan($dataEdit["id"]); ?></h3>
            <?php else: ?>
                <input type="hidden" name="aksi" value="tambah" />
                <h3>Formulir Kontak</h3>
            <?php endif; ?>

            <div class="form-group">
                <label for="nama">Nama Lengkap</label><br />
                <input
                    class="input-form"
                    type="text"
                    id="nama"
                    name="nama"
                    placeholder="Masukkan nama lengkap"
                    minlength="3"
                    maxlength="50"
                    required
                    value="<?= htmlspecialchars($nilaiForm["nama"] ?? "", ENT_QUOTES, "UTF-8"); ?>" />
            </div>

            <div class="form-group">
                <label for="email">Email</label><br />
                <input
                    class="input-form"
                    type="email"
                    id="email"
                    name="email"
                    placeholder="nama@email.com"
                    required
                    value="<?= htmlspecialchars($nilaiForm["email"] ?? "", ENT_QUOTES, "UTF-8"); ?>" />
            </div>

            <div class="form-group">
                <label for="semester">Semester</label><br />
                <input
                    class="input-form"
                    type="number"
                    id="semester"
                    name="semester"
                    min="1"
                    max="14"
                    required
                    value="<?= htmlspecialchars($nilaiForm["semester"] ?? "", ENT_QUOTES, "UTF-8"); ?>" />
            </div>

            <div class="form-group">
                <label for="tanggal">Tanggal Kunjungan</label><br />
                <input
                    class="input-form"
                    type="date"
                    id="tanggal"
                    name="tanggal"
                    required
                    value="<?= htmlspecialchars($nilaiForm["tanggal"] ?? "", ENT_QUOTES, "UTF-8"); ?>" />
            </div>

            <div class="form-group">
                <p>Jenis Pesan</p>

                <input
                    type="radio"
                    id="pertanyaan"
                    name="jenis_pesan"
                    value="pertanyaan"
                    required
                    <?= ($nilaiForm["jenis_pesan"] ?? "") === "pertanyaan" ? "checked" : ""; ?> />
                <label for="pertanyaan">Pertanyaan</label>

                <input
                    type="radio"
                    id="saran"
                    name="jenis_pesan"
                    value="saran"
                    <?= ($nilaiForm["jenis_pesan"] ?? "") === "saran" ? "checked" : ""; ?> />
                <label for="saran">Saran</label>
            </div>

            <div class="form-group">
                <p>Topik yang Diminati</p>

                <input
                    type="checkbox"
                    id="minat-html"
                    name="minat[]"
                    value="HTML"
                    <?= in_array("HTML", $minatForm, true) ? "checked" : ""; ?> />
                <label for="minat-html">HTML</label>

                <input
                    type="checkbox"
                    id="minat-css"
                    name="minat[]"
                    value="CSS"
                    <?= in_array("CSS", $minatForm, true) ? "checked" : ""; ?> />
                <label for="minat-css">CSS</label>
            </div>

            <div class="form-group">
                <label for="prodi">Program Studi</label><br />

                <select class="input-form" id="prodi" name="prodi" required>
                    <option value="">-- Pilih Program Studi --</option>

                    <option
                        value="SI"
                        <?= ($nilaiForm["prodi"] ?? "") === "SI" ? "selected" : ""; ?>>
                        Sistem Informasi
                    </option>

                    <option
                        value="TI"
                        <?= ($nilaiForm["prodi"] ?? "") === "TI" ? "selected" : ""; ?>>
                        Teknik Informatika
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="pesan">Pesan</label><br />

                <textarea
                    class="input-form"
                    id="pesan"
                    name="pesan"
                    maxlength="300"
                    placeholder="Tulis pesan Anda"
                    required><?= htmlspecialchars($nilaiForm["pesan"] ?? "", ENT_QUOTES, "UTF-8"); ?></textarea>
            </div>

            <?php if ($modeEdit): ?>
                <button type="submit">Simpan Perubahan</button>
                <a href="index.php#contact">Batal Edit</a>
            <?php else: ?>
                <button type="submit">Kirim</button>
                <button type="reset">Batal</button>
            <?php endif; ?>

        </form>

        <!-- MENAMPILKAN DATA KONTAK -->
        <article id="hasilKontak" class="submission-result" aria-live="polite">
            <h3>Data Kontak dari Basis Data</h3>

            <?php if (count($dataKontak) > 0): ?>

                <?php foreach ($dataKontak as $data): ?>
                    <section>
                        <p><strong>ID:</strong> <?= bersihkan($data["id"]); ?></p>
                        <p><strong>Nama:</strong> <?= bersihkan($data["nama"]); ?></p>
                        <p><strong>Email:</strong> <?= bersihkan($data["email"]); ?></p>
                        <p><strong>Semester:</strong> <?= bersihkan($data["semester"]); ?></p>
                        <p><strong>Tanggal Kunjungan:</strong> <?= bersihkan($data["tanggal"]); ?></p>
                        <p><strong>Jenis Pesan:</strong> <?= bersihkan($data["jenis_pesan"]); ?></p>
                        <p><strong>Topik yang Diminati:</strong> <?= bersihkan($data["minat"]); ?></p>
                        <p><strong>Program Studi:</strong> <?= bersihkan($data["prodi"]); ?></p>
                        <p><strong>Pesan:</strong> <?= nl2br(bersihkan($data["pesan"])); ?></p>

                        <!-- P15: TOMBOL EDIT DAN DELETE -->
                        <div class="aksi-data">
                            <a class="btn-edit" href="index.php?id=<?= bersihkan($data["id"]); ?>#contact">Edit</a>

                            <form action="index.php" method="post"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                <input type="hidden" name="aksi" value="hapus" />
                                <input type="hidden" name="id" value="<?= bersihkan($data["id"]); ?>" />
                                <button class="btn-delete" type="submit">Delete</button>
                            </form>
                        </div>
                    </section>
                <?php endforeach; ?>

            <?php else: ?>
                <p>Belum ada data kontak yang tersimpan.</p>
            <?php endif; ?>
        </article>
    </section>

</main>

<footer>
    <p>
        &copy; <?= date("Y"); ?>
        <?= bersihkan($namaMahasiswa); ?>
        [<?= bersihkan($nim); ?>]
    </p>
</footer>

<script src="script.js"></script>

</body>
</html>