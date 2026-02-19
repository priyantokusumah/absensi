<?php
require_once '../layout/_topkaryawan.php';
require_once '../helper/connection.php';
require_once '../helper/log.php';

session_start(); // pastikan session dimulai
$id_pegawai = $_SESSION['id_pegawai'] ?? null;

if (!$id_pegawai) {
    die("<script>Swal.fire('Error', 'Session id_pegawai tidak ditemukan. Silakan login ulang!', 'error');</script>");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['tanggal_mulai'])) {
        die("<script>Swal.fire('Error', 'Tanggal lembur wajib diisi!', 'error');</script>");
    }

    $tanggal_mulai = date("Y-m-d H:i:s", strtotime($_POST['tanggal_mulai']));
    $keterangan    = $_POST['keterangan'] ?? '';

    // folder upload
    $upload_dir = '../uploads/lembur/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    if (!is_writable($upload_dir)) {
        die("<script>Swal.fire('Error', 'Folder upload tidak bisa ditulis!', 'error');</script>");
    }

    // handle file upload
    $file_lembur = null;
    if (!empty($_FILES['file_lembur']['name'])) {
        $allowed_extensions = ['pdf', 'jpg', 'jpeg', 'png'];
        $file_extension = strtolower(pathinfo($_FILES['file_lembur']['name'], PATHINFO_EXTENSION));

        if (!in_array($file_extension, $allowed_extensions)) {
            die("<script>Swal.fire('Error', 'Format file tidak didukung! (PDF/JPG/PNG)', 'error');</script>");
        }

        $max_size = 10 * 1024 * 1024; // 10 MB
        if ($_FILES['file_lembur']['size'] > $max_size) {
            die("<script>Swal.fire('Error', 'Ukuran file maksimal 10 MB!', 'error');</script>");
        }

        $file_name = time() . '_' . preg_replace("/[^a-zA-Z0-9.\-_]/", "", basename($_FILES['file_lembur']['name']));
        $file_path = $upload_dir . $file_name;

        if (move_uploaded_file($_FILES['file_lembur']['tmp_name'], $file_path)) {
            $file_lembur = $file_name;
        } else {
            die("<script>Swal.fire('Error', 'Gagal mengunggah file!', 'error');</script>");
        }
    }

    if (!$file_lembur) {
        die("<script>Swal.fire('Error', 'File bukti lembur wajib diunggah!', 'error');</script>");
    }

    // query insert
    $query = "INSERT INTO lembur (id_pegawai, tanggal_lembur, keterangan, file_lembur, status) 
              VALUES (?, ?, ?, ?, 'Menunggu')";
    $stmt = $connection->prepare($query);

    if (!$stmt) {
        die("<script>Swal.fire('Error', 'Prepare gagal: " . addslashes($connection->error) . "', 'error');</script>");
    }

    $stmt->bind_param("isss", $id_pegawai, $tanggal_mulai, $keterangan, $file_lembur);

    if ($stmt->execute()) {
	logActivity("Melakukan Pengajuan Lembur", "Lembur");
        echo "<script>
            Swal.fire('Sukses', 'Lembur berhasil diajukan', 'success').then(() => {
                window.location.href = 'lembur.php';
            });
        </script>";
    } else {
        die("<script>Swal.fire('Error', 'Execute gagal: " . addslashes($stmt->error) . "', 'error');</script>");
    }

    $stmt->close();
}
?>

<section class="section">
    <div class="section-header">
        <h1>Form Lembur Pegawai</h1>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="tanggal_mulai">Tanggal & Jam Lembur</label>
                            <input type="datetime-local" class="form-control" name="tanggal_mulai" required>
                        </div>
                        <div class="form-group">
                            <label for="keterangan">Keterangan Lembur</label>
                            <textarea class="form-control" name="keterangan" rows="3" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="file_lembur" class="font-weight-bold">
                                Upload Bukti Lembur
                                <small class="text-muted">(PDF/JPG/PNG max 10 MB)</small>
                            </label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="file_lembur" name="file_lembur" required>
                                <label class="custom-file-label" for="file_lembur">Pilih file...</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Ajukan Lembur</button>
                        <button type="reset" class="btn btn-danger">Batal</button>
                        <button type="button" class="btn btn-light float-right" onclick="window.location.href='lembur.php'">Kembali</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.querySelector("#file_lembur").addEventListener("change", function(event) {
    let file = event.target.files[0];
    if (file) {
        let allowedExtensions = ["pdf", "jpg", "jpeg", "png"];
        let fileExtension = file.name.split('.').pop().toLowerCase();
        if (!allowedExtensions.includes(fileExtension)) {
            Swal.fire("Error", "Format file tidak didukung!", "error");
            event.target.value = "";
        } else if (file.size > 10 * 1024 * 1024) {
            Swal.fire("Error", "Ukuran file maksimal 10 MB!", "error");
            event.target.value = "";
        } else {
            this.nextElementSibling.innerText = file.name;
        }
    }
});
</script>

<?php require_once '../layout/_bottom.php'; ?>
