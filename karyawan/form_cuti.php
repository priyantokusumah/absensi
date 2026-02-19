<?php
require_once '../layout/_topkaryawan.php';
require_once '../helper/connection.php';
require_once '../helper/log.php';

$id_pegawai = $_SESSION['id_pegawai'];
$jatah_cuti = 12;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'];
    $alasan = $_POST['alasan'];

$start = new DateTime($tanggal_mulai);
$end = new DateTime($tanggal_selesai);
$end->modify('+1 day');

$period = new DatePeriod($start, new DateInterval('P1D'), $end);
$hari_diajukan = 0;

// Ambil semua tanggal libur dalam range sekaligus
$qHoliday = "SELECT tanggal_libur FROM holiday 
             WHERE tanggal_libur BETWEEN ? AND ?";
$stmtHoliday = $connection->prepare($qHoliday);
$stmtHoliday->bind_param("ss", $tanggal_mulai, $tanggal_selesai);
$stmtHoliday->execute();
$resultHoliday = $stmtHoliday->get_result();

$hariLibur = [];
while ($rowHoliday = $resultHoliday->fetch_assoc()) {
    $hariLibur[] = $rowHoliday['tanggal_libur'];
}

foreach ($period as $date) {
    $tgl = $date->format('Y-m-d');
    $hari = $date->format('N'); // 6 = Sabtu, 7 = Minggu

    // Skip jika Sabtu/Minggu
    if ($hari >= 6) {
        continue;
    }

    // Skip jika tanggal merah
    if (in_array($tgl, $hariLibur)) {
        continue;
    }

    $hari_diajukan++;
}

    // Hitung total cuti yang sudah disetujui (status sama dengan yang di dashboard)
    $query = "SELECT SUM(DATEDIFF(tanggal_selesai, tanggal_mulai) + 1) AS total_cuti FROM cuti WHERE id_pegawai = ? AND status = 'Disetujui'";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("i", $id_pegawai);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $total_cuti_diambil = $row['total_cuti'] ?? 0;

    $sisa_cuti = max($jatah_cuti - $total_cuti_diambil, 0);

    // Validasi sisa cuti
    if ($hari_diajukan > $sisa_cuti) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Pengajuan Gagal',
                text: 'Jatah cuti Anda tidak cukup untuk pengajuan ini. Sisa cuti: {$sisa_cuti} hari.',
                confirmButtonText: 'OK'
            });
        </script>";
    } else {
        // Proses simpan cuti dengan status Pending
        $query = "INSERT INTO cuti (id_pegawai, tanggal_mulai, tanggal_selesai, alasan, status) VALUES (?, ?, ?, ?, 'Pending')";
        $stmt = $connection->prepare($query);
        $stmt->bind_param("isss", $id_pegawai, $tanggal_mulai, $tanggal_selesai, $alasan);

        if ($stmt->execute()) {
  		 logActivity("Melakukan Pengajuan Cuti", "Cuti");
            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Pengajuan Cuti Berhasil!',
                    text: 'Harap tunggu persetujuan dari manajemen.',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = 'cuti.php';
                });
            </script>";
        } else {
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan!',
                    text: 'Gagal mengajukan cuti. Coba lagi.',
                    confirmButtonText: 'OK'
                });
            </script>";
        }
    }
}
?>



<section class="section">
    <div class="section-header">
        <h1>From Pengajuan Cuti Karyawan</h1>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <form method="POST">
                        <div class="form-group">
                            <label for="tanggal_mulai">Tanggal Mulai Cuti</label>
                            <input type="date" class="form-control" name="tanggal_mulai" required>
                        </div>
                        <div class="form-group">
                            <label for="tanggal_selesai">Tanggal Selesai Cuti</label>
                            <input type="date" class="form-control" name="tanggal_selesai" required>
                        </div>
                        <div class="form-group">
                            <label for="alasan">Alasan Cuti</label>
                            <textarea class="form-control" name="alasan" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Ajukan Cuti</button>
                        <button type="reset" class="btn btn-danger">Batal</button>
                        <button style="float: right" type="button" class="btn btn-light" onclick="window.location.href = 'cuti.php'">Kembali</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once '../layout/_bottom.php'; ?>
