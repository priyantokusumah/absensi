<?php
require_once '../layout/_top.php';
require_once '../helper/connection.php';

// Fungsi format tanggal
function formatTanggal($tanggal)
{
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $split = explode('-', date('Y-m-d', strtotime($tanggal)));
    return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
}

$query = "SELECT lembur.id_lembur, pegawai.username, lembur.tanggal_lembur, lembur.keterangan, lembur.file_lembur, lembur.status
          FROM lembur
          JOIN pegawai ON lembur.id_pegawai = pegawai.id_pegawai
          ORDER BY lembur.id_lembur DESC";
$result = mysqli_query($connection, $query);

$res = mysqli_query($connection, "SELECT setting_value FROM settings WHERE setting_key = 'judul_lembur'");
$row = mysqli_fetch_assoc($res);
$judul = $row ? $row['setting_value'] : 'Daftar Lembur';
?>

<section class="section">
    <div class="section-header">
        <h1><?= htmlspecialchars($judul) ?></h1>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped w-100" id="table-1">
                            <thead>
                                <tr>
                                    <th>Nama Karyawan</th>
                                    <th>Tanggal Lembur</th>
                                    <th>Deskripsi</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                             <tbody>
                                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['username']) ?></td>
                                        <td><?= formatTanggal($row['tanggal_lembur']) ?></td>
                                        <td><?= htmlspecialchars($row['keterangan']) ?></td>
                                        <td>
                                            <?php if ($row['status'] == 'Menunggu') { ?>
                                                <span class="badge badge-warning">Menunggu</span>
                                            <?php } elseif ($row['status'] == 'Disetujui') { ?>
                                                <span class="badge badge-success">Disetujui</span>
                                            <?php } else { ?>
                                                <span class="badge badge-danger">Ditolak</span>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <a href="detail_lembur.php?id=<?= $row['id_lembur'] ?>" class="btn btn-sm btn-info">Detail</a>
                                        </td>
                                    </tr>
                                <?php } ?>
                                <?php if (mysqli_num_rows($result) === 0) { ?>
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada permintaan lembur</td>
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
