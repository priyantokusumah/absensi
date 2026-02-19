<?php
require_once '../layout/_topkaryawan.php';
require_once '../helper/connection.php';

function formatTanggal($tanggal) {
    if (!$tanggal) return '-';
    return date('d-m-Y', strtotime($tanggal));
}

$id_pegawai = $_SESSION['id_pegawai'];

// Ambil daftar cuti karyawan yang sedang login
$query = "SELECT tanggal_mulai, tanggal_selesai, alasan, status FROM cuti WHERE id_pegawai = ? ORDER BY tanggal_mulai DESC";
$stmt = $connection->prepare($query);
$stmt->bind_param("i", $id_pegawai);
$stmt->execute();
$result = $stmt->get_result();
?>

<section class="section">
    <div class="section-header d-flex justify-content-between">
        <h1>Riwayat Cuti Karyawan</h1>
        <a href="./form_cuti.php" class="btn btn-primary">Tambah Cuti</a>    
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped w-100" id="table-1">
                            <thead>
                                <tr>
                                    <th>Tanggal Mulai Cuti</th>
                                    <th>Tanggal Selesai Cuti</th>
                                    <th>Alasan Cuti</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $result->fetch_assoc()) { ?>
                                    <tr>
                                        <td><?php echo formatTanggal($row['tanggal_mulai']); ?></td>
                                        <td><?php echo formatTanggal($row['tanggal_selesai']); ?></td>
                                        <td><?php echo $row['alasan']; ?></td>
                                        <td>
                                            <?php
                                            if ($row['status'] == 'Disetujui') {
                                                echo '<span class="badge badge-success">Disetujui</span>';
                                            } elseif ($row['status'] == 'Ditolak') {
                                                echo '<span class="badge badge-danger">Ditolak</span>';
                                            } else {
                                                echo '<span class="badge badge-warning">Menunggu</span>';
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                                <?php if ($result->num_rows === 0) { ?>
                                    <tr>
                                        <td colspan="4" class="text-center">Belum ada cuti</td>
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
