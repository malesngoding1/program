<?php
/**
 * Dashboard / Halaman Utama
 * GSP Supply Management System
 */
require_once 'config.php';
require_once 'includes/auth_check.php';

$page_title = 'Dashboard';

// Ambil statistik
$total_nota = $conn->query("SELECT COUNT(*) as total FROM nota")->fetch_assoc()['total'];
$total_nota_bulan_ini = $conn->query("SELECT COUNT(*) as total FROM nota WHERE MONTH(tanggal_pengiriman) = MONTH(CURRENT_DATE()) AND YEAR(tanggal_pengiriman) = YEAR(CURRENT_DATE())")->fetch_assoc()['total'];

$total_biaya_query = $conn->query("SELECT SUM(total_biaya) as total FROM nota");
$total_biaya = $total_biaya_query->fetch_assoc()['total'] ?? 0;

$total_biaya_bulan_ini_query = $conn->query("SELECT SUM(total_biaya) as total FROM nota WHERE MONTH(tanggal_pengiriman) = MONTH(CURRENT_DATE()) AND YEAR(tanggal_pengiriman) = YEAR(CURRENT_DATE())");
$total_biaya_bulan_ini = $total_biaya_bulan_ini_query->fetch_assoc()['total'] ?? 0;

$total_retur = $conn->query("SELECT COUNT(*) as total FROM retur")->fetch_assoc()['total'];
$total_retur_belum_bayar = $conn->query("SELECT COUNT(*) as total FROM retur WHERE status_bayar = 'belum_dibayar'")->fetch_assoc()['total'];

// Ambil nota terbaru
$nota_terbaru = $conn->query("
    SELECT n.*, s.nama_supplier, sp.nama_sppg 
    FROM nota n
    JOIN suppliers s ON n.supplier_id = s.id
    JOIN sppg sp ON n.sppg_id = sp.id
    ORDER BY n.created_at DESC
    LIMIT 5
");

// Ambil data untuk chart (nota per supplier)
$chart_data = $conn->query("
    SELECT s.nama_supplier, COUNT(n.id) as jumlah_nota, SUM(n.total_biaya) as total_biaya
    FROM suppliers s
    LEFT JOIN nota n ON s.id = n.supplier_id
    GROUP BY s.id, s.nama_supplier
");

$suppliers = [];
$jumlah_nota = [];
$total_biaya_supplier = [];

while ($row = $chart_data->fetch_assoc()) {
    $suppliers[] = $row['nama_supplier'];
    $jumlah_nota[] = $row['jumlah_nota'];
    $total_biaya_supplier[] = $row['total_biaya'] ?? 0;
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-0">
                <i class="bi bi-speedometer2 text-primary"></i> Dashboard
            </h2>
            <p class="text-muted">Selamat datang di Sistem Manajemen Nota Supply GSP</p>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="border-left: 4px solid var(--primary-orange) !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Nota</h6>
                            <h3 class="mb-0"><?php echo number_format($total_nota); ?></h3>
                            <small class="text-success">
                                <i class="bi bi-arrow-up"></i> <?php echo $total_nota_bulan_ini; ?> bulan ini
                            </small>
                        </div>
                        <div class="text-primary" style="font-size: 3rem; opacity: 0.3;">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="border-left: 4px solid var(--primary-green) !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Biaya</h6>
                            <h3 class="mb-0"><?php echo format_rupiah($total_biaya); ?></h3>
                            <small class="text-success">
                                <i class="bi bi-arrow-up"></i> <?php echo format_rupiah($total_biaya_bulan_ini); ?> bulan ini
                            </small>
                        </div>
                        <div class="text-success" style="font-size: 3rem; opacity: 0.3;">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="border-left: 4px solid #dc3545 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Retur</h6>
                            <h3 class="mb-0"><?php echo number_format($total_retur); ?></h3>
                            <small class="text-danger">
                                <i class="bi bi-exclamation-circle"></i> <?php echo $total_retur_belum_bayar; ?> belum dibayar
                            </small>
                        </div>
                        <div class="text-danger" style="font-size: 3rem; opacity: 0.3;">
                            <i class="bi bi-arrow-return-left"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="border-left: 4px solid #6f42c1 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Periode Aktif</h6>
                            <h3 class="mb-0">
                                <?php 
                                $periode_aktif = get_periode_by_date($conn, date('Y-m-d'));
                                echo $periode_aktif ? $periode_aktif['nama_periode'] : 'N/A';
                                ?>
                            </h3>
                            <small class="text-muted">
                                <i class="bi bi-calendar-range"></i> 
                                <?php 
                                if ($periode_aktif) {
                                    echo date('d/m', strtotime($periode_aktif['tanggal_mulai'])) . ' - ' . date('d/m', strtotime($periode_aktif['tanggal_selesai']));
                                }
                                ?>
                            </small>
                        </div>
                        <div style="font-size: 3rem; opacity: 0.3; color: #6f42c1;">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts Row -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-bar-chart-fill"></i> Jumlah Nota Per Supplier
                </div>
                <div class="card-body">
                    <canvas id="chartNotaSupplier" height="250"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-pie-chart-fill"></i> Total Biaya Per Supplier
                </div>
                <div class="card-body">
                    <canvas id="chartBiayaSupplier" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Nota Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock-history"></i> Nota Terbaru</span>
                    <a href="pages/nota/tambah_nota.php" class="btn btn-sm btn-light">
                        <i class="bi bi-plus-circle"></i> Tambah Nota
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No. Nota</th>
                                    <th>Tanggal</th>
                                    <th>Supplier</th>
                                    <th>SPPG</th>
                                    <th>Total Biaya</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($nota_terbaru->num_rows > 0): ?>
                                    <?php while ($nota = $nota_terbaru->fetch_assoc()): ?>
                                        <tr>
                                            <td><strong><?php echo $nota['no_nota']; ?></strong></td>
                                            <td><?php echo format_tanggal_indonesia($nota['tanggal_pengiriman']); ?></td>
                                            <td>
                                                <span class="badge bg-primary"><?php echo $nota['nama_supplier']; ?></span>
                                            </td>
                                            <td><?php echo $nota['nama_sppg']; ?></td>
                                            <td><strong><?php echo format_rupiah($nota['total_biaya']); ?></strong></td>
                                            <td>
                                                <a href="pages/nota/cetak_nota.php?id=<?php echo $nota['id']; ?>" 
                                                   class="btn btn-sm btn-info" target="_blank">
                                                    <i class="bi bi-printer"></i>
                                                </a>
                                                <a href="pages/nota/edit_nota.php?id=<?php echo $nota['id']; ?>" 
                                                   class="btn btn-sm btn-warning">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Belum ada data nota</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$extra_js = "
<script>
    // Chart Nota Per Supplier
    const ctxNota = document.getElementById('chartNotaSupplier').getContext('2d');
    new Chart(ctxNota, {
        type: 'bar',
        data: {
            labels: " . json_encode($suppliers) . ",
            datasets: [{
                label: 'Jumlah Nota',
                data: " . json_encode($jumlah_nota) . ",
                backgroundColor: [
                    'rgba(255, 140, 0, 0.7)',
                    'rgba(40, 167, 69, 0.7)',
                    'rgba(111, 66, 193, 0.7)'
                ],
                borderColor: [
                    'rgba(255, 140, 0, 1)',
                    'rgba(40, 167, 69, 1)',
                    'rgba(111, 66, 193, 1)'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
    
    // Chart Biaya Per Supplier
    const ctxBiaya = document.getElementById('chartBiayaSupplier').getContext('2d');
    new Chart(ctxBiaya, {
        type: 'doughnut',
        data: {
            labels: " . json_encode($suppliers) . ",
            datasets: [{
                data: " . json_encode($total_biaya_supplier) . ",
                backgroundColor: [
                    'rgba(255, 140, 0, 0.7)',
                    'rgba(40, 167, 69, 0.7)',
                    'rgba(111, 66, 193, 0.7)'
                ],
                borderColor: [
                    'rgba(255, 140, 0, 1)',
                    'rgba(40, 167, 69, 1)',
                    'rgba(111, 66, 193, 1)'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
";

include 'includes/footer.php';
?>
