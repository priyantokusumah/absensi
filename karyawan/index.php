<?php
require_once '../layout/_topkaryawan.php';
require_once '../helper/connection.php';

$id_pegawai = $_SESSION['id_pegawai'];

// Total cuti tahunan
$jatah_cuti = 12;

/*
|--------------------------------------------------------------------------
| Ambil semua tanggal libur dulu (sekali saja biar ringan)
|--------------------------------------------------------------------------
*/
$holidayQuery = "SELECT tanggal_libur FROM holiday";
$holidayResult = $connection->query($holidayQuery);

$hariLibur = [];
while ($h = $holidayResult->fetch_assoc()) {
    $hariLibur[] = $h['tanggal_libur'];
}

/*
|--------------------------------------------------------------------------
| Ambil semua cuti yang sudah disetujui
|--------------------------------------------------------------------------
*/
$query = "SELECT tanggal_mulai, tanggal_selesai 
          FROM cuti 
          WHERE id_pegawai = ? AND status = 'Disetujui'";
$stmt = $connection->prepare($query);
$stmt->bind_param("i", $id_pegawai);
$stmt->execute();
$result = $stmt->get_result();

$total_cuti_diambil = 0;

/*
|--------------------------------------------------------------------------
| Hitung hari kerja saja (exclude weekend & tanggal merah)
|--------------------------------------------------------------------------
*/
while ($row = $result->fetch_assoc()) {

    $start = new DateTime($row['tanggal_mulai']);
    $end = new DateTime($row['tanggal_selesai']);
    $end->modify('+1 day');

    $period = new DatePeriod($start, new DateInterval('P1D'), $end);

    foreach ($period as $date) {
        $tgl = $date->format('Y-m-d');
        $hari = $date->format('N'); // 6=Sabtu, 7=Minggu

        // Skip weekend
        if ($hari >= 6) continue;

        // Skip tanggal merah
        if (in_array($tgl, $hariLibur)) continue;

        $total_cuti_diambil++;
    }
}

// Hitung sisa cuti
$sisa_cuti = max($jatah_cuti - $total_cuti_diambil, 0);
?>

<section class="section">
<div class="section-header" style="display: flex; justify-content: space-between; width: 100%;">
    <h1>Selamat Datang Di Dashboard Absensi Karyawan</h1>
    <h1 id="waktu-sekarang"></h1>
</div>

<div class="column">
    <div class="row">
        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-primary">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Sisa Cuti Tahunan</h4>
                    </div>
                    <div class="card-body">
                        <?= $sisa_cuti ?> Hari
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</section>

<script>
function updateTime() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('id-ID', { hour12: false });
    document.getElementById("waktu-sekarang").innerText = timeString;
}

updateTime();
setInterval(updateTime, 1000);
</script>

<?php
require_once '../layout/_bottom.php';
?>
