<?php
require_once '../layout/_top.php';
require_once '../helper/connection.php';

$id_lembur = $_GET['id'] ?? 0;

// Ambil detail lembur + pegawai
$query = "SELECT lembur.*, pegawai.username FROM lembur 
          JOIN pegawai ON lembur.id_pegawai = pegawai.id_pegawai 
          WHERE lembur.id_lembur = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("i", $id_lembur);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<h3>Data tidak ditemukan.</h3>";
    exit;
}

function formatTanggal($tanggal)
{
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $split = explode('-', date('Y-m-d', strtotime($tanggal)));
    return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
}
?>

<section class="section">
    <div class="section-header">
        <h1>Detail Lembur Karyawan</h1>
    </div>

    <div class="card">
        <div class="card-body">
            <p><strong>Nama Karyawan:</strong> <?= htmlspecialchars($data['username']) ?></p>
            <p><strong>Tanggal Lembur:</strong> <?= formatTanggal($data['tanggal_lembur']) ?></p>
            <p><strong>Deskripsi:</strong> <?= nl2br(htmlspecialchars($data['keterangan'])) ?></p>
            <p><strong>Status:</strong>
                <?php if ($data['status'] == 'Menunggu') { ?>
                    <span class="badge badge-warning">Menunggu</span>
                <?php } elseif ($data['status'] == 'Disetujui') { ?>
                    <span class="badge badge-success">Disetujui</span>
                <?php } else { ?>
                    <span class="badge badge-danger">Ditolak</span>
                <?php } ?>
            </p>
            <p><strong>Bukti Lembur:</strong><br>
                <?php if (!empty($data['file_lembur'])) { ?>
                    <a href="../uploads/lembur/<?= htmlspecialchars($data['file_lembur']) ?>" target="_blank" class="btn btn-sm btn-primary">Lihat Bukti</a>
                <?php } else { ?>
                    <span class="text-muted">Tidak Ada</span>
                <?php } ?>
            </p>

            <?php if ($data['status'] == 'Menunggu') { ?>
                <button class="btn btn-success" onclick="updateStatus(<?= $id_lembur ?>, 'Disetujui')">Approve</button>
                <button class="btn btn-danger" onclick="updateStatus(<?= $id_lembur ?>, 'Ditolak')">Tolak</button>
            <?php } ?>
            <a href="./index.php" class="btn btn-primary float-right">Kembali</a>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function updateStatus(id_lembur, status) {
        Swal.fire({
            title: 'Konfirmasi',
            text: "Yakin ingin mengubah status menjadi " + status + "?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('update_lembur.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `id_lembur=${id_lembur}&status=${status}`
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('Berhasil!', 'Status diperbarui.', 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Gagal', data.message, 'error');
                    }
                });
            }
        });
    }
</script>

<?php require_once '../layout/_bottom.php'; ?>
