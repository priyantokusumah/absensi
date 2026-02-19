<?php
require_once '../layout/_topkaryawan.php';
require_once '../helper/connection.php';

// ?? Fungsi format tanggal Indonesia
function formatTanggal($tanggal) {
    if (!$tanggal) return '-';

    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    $tgl = date('d', strtotime($tanggal));
    $bln = (int)date('m', strtotime($tanggal));
    $thn = date('Y', strtotime($tanggal));

    return $tgl . ' ' . $bulan[$bln] . ' ' . $thn;
}

$id_pegawai = $_SESSION['id_pegawai'] ?? null;


$query = "SELECT tanggal_lembur, keterangan, status, file_lembur 
          FROM lembur 
          WHERE id_pegawai = ? 
          ORDER BY tanggal_lembur DESC";
$stmt = $connection->prepare($query);
$stmt->bind_param("i", $id_pegawai);
$stmt->execute();
$result = $stmt->get_result();

$res = mysqli_query($connection, "SELECT setting_value FROM settings WHERE setting_key = 'judul_lembur_karyawan'");
$row = mysqli_fetch_assoc($res);
$judul = $row['setting_value'] ?? 'Judul Lembur Karyawan';
?>
<section class="section">
    <div class="section-header d-flex justify-content-between">
        <h1><?= htmlspecialchars($judul) ?></h1>
        <a href="./form_lembur.php" class="btn btn-primary">Tambah Data</a>    
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped w-100" id="table-1">
                            <thead>
                                <tr>
                                    <th>Tanggal Lembur</th>
                                    <th>Keterangan</th>
                                    <th>Bukti Lembur</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result->num_rows > 0) { ?>
                                    <?php while ($row = $result->fetch_assoc()) { ?>
                                        <tr>
                                            <td><?= formatTanggal($row['tanggal_lembur']) ?></td>
                                            <td><?= htmlspecialchars($row['keterangan']) ?></td>
                                            <td>
                                                <?php if (!empty($row['file_lembur'])) { ?>
                                                    <a href="../uploads/lembur/<?= htmlspecialchars($row['file_lembur']) ?>" 
                                                       target="_blank" class="btn btn-sm btn-info">
                                                        Lihat Bukti
                                                    </a>
                                                <?php } else { ?>
                                                    <span class="text-muted">Tidak ada</span>
                                                <?php } ?>
                                            </td>
                                            <td>
                                                <?php
                                                if ($row['status'] === 'Disetujui') {
                                                    echo '<span class="badge badge-success">Disetujui</span>';
                                                } elseif ($row['status'] === 'Ditolak') {
                                                    echo '<span class="badge badge-danger">Ditolak</span>';
                                                } else {
                                                    echo '<span class="badge badge-warning">Menunggu</span>';
                                                }
                                                ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                <?php } else { ?>
                                    <tr>
                                        <td colspan="4" class="text-center">Belum ada lembur</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once '../layout/_bottom.php'; ?>
<script src="../assets/js/page/modules-datatables.js"></script>
