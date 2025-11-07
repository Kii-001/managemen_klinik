<?php
include '../includes/config.php';
requireLogin();

// Include TCPDF library
require_once('../vendor/autoload.php');

if (isset($_GET['type'])) {
    $type = $_GET['type'];
    $start_date = $_GET['start_date'] ?? '';
    $end_date = $_GET['end_date'] ?? '';
    
    // Create new PDF document
    $pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
    
    // Set document information
    $pdf->SetCreator('Klinik Sehat');
    $pdf->SetAuthor('Klinik Sehat');
    $pdf->SetTitle('Laporan ' . ucfirst($type));
    $pdf->SetSubject('Laporan Klinik');
    
    // Remove default header/footer
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    
    // Set margins
    $pdf->SetMargins(15, 15, 15);
    $pdf->SetAutoPageBreak(TRUE, 15);
    
    // Add a page
    $pdf->AddPage();
    
    // Set content
$html = '
    <style>
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #2563eb; padding-bottom: 15px; }
        .title { font-size: 22px; font-weight: bold; color: #2563eb; margin-bottom: 5px; }
        .subtitle { font-size: 14px; color: #666; margin-bottom: 8px; }
        .period { font-size: 12px; color: #888; margin-bottom: 15px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 10px; }
        .table th { background-color: #2563eb; color: white; font-weight: bold; padding: 10px; border: 1px solid #1e40af; }
        .table td { padding: 8px; border: 1px solid #e5e7eb; }
        .table tr:nth-child(even) { background-color: #f8fafc; }
        .footer { margin-top: 20px; text-align: center; font-size: 11px; color: #666; border-top: 1px solid #e5e7eb; padding-top: 10px; }
        .summary { background-color: #f0f9ff; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 12px; }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
    </style>
    
    <div class="header">
        <div class="title">KLINIK SEHAT</div>
        <div class="subtitle">Laporan ' . ucfirst($type) . '</div>
        <div class="subtitle">Jl. Kesehatan No. 123, Medan - Telp: (021) 1234-5678</div>';
    
    if ($start_date && $end_date) {
        $html .= '<div class="period">Periode: ' . date('d/m/Y', strtotime($start_date)) . ' - ' . date('d/m/Y', strtotime($end_date)) . '</div>';
    }
    
    $html .= '<div class="period">Dicetak pada: ' . date('d/m/Y H:i') . '</div>
    </div>
    ';
    
    switch ($type) {
        case 'pasien':
            $query = "SELECT * FROM pasien WHERE 1=1";
            if ($start_date) {
                $query .= " AND DATE(created_at) >= '" . $start_date . "'";
            }
            if ($end_date) {
                $query .= " AND DATE(created_at) <= '" . $end_date . "'";
            }
            $query .= " ORDER BY created_at DESC";
            
            $stmt = $pdo->query($query);
            $data = $stmt->fetchAll();
            
            $html .= '
            <div class="summary">
                <strong>Ringkasan:</strong> Total ' . count($data) . ' pasien' . 
                ($start_date ? ' dalam periode yang dipilih' : '') . '
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 5%;" class="text-center">No</th>
                        <th style="width: 20%;" class="text-left">Nama Lengkap</th>
                        <th style="width: 12%;" class="text-center">Tanggal Lahir</th>
                        <th style="width: 15%;" class="text-center">NIK</th>
                        <th style="width: 25%;" class="text-left">Alamat</th>
                        <th style="width: 15%;" class="text-left">Diagnosa</th>
                        <th style="width: 8%;" class="text-center">Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody>';
            
            $no = 1;
            foreach ($data as $row) {
                $html .= '
                    <tr>
                        <td class="text-center">' . $no++ . '</td>
                        <td class="text-left">' . htmlspecialchars($row['nama']) . '</td>
                        <td class="text-center">' . date('d/m/Y', strtotime($row['tanggal_lahir'])) . '</td>
                        <td class="text-center">' . htmlspecialchars($row['nik']) . '</td>
                        <td class="text-left">' . htmlspecialchars(substr($row['alamat'], 0, 50)) . (strlen($row['alamat']) > 50 ? '...' : '') . '</td>
                        <td class="text-left">' . htmlspecialchars($row['diagnosa'] ?: '-') . '</td>
                        <td class="text-center">' . date('d/m/Y', strtotime($row['created_at'])) . '</td>
                    </tr>';
            }
            
            $html .= '
                </tbody>
            </table>
            <div class="footer">Laporan Data Pasien - Klinik Sehat - Halaman {PAGENO}</div>';
            break;
            
        case 'pendaftaran':
            $query = "
                SELECT p.*, ps.nama as nama_pasien, ps.nik 
                FROM pendaftaran p 
                LEFT JOIN pasien ps ON p.pasien_id = ps.id 
                WHERE 1=1
            ";
            if ($start_date) {
                $query .= " AND DATE(p.created_at) >= '" . $start_date . "'";
            }
            if ($end_date) {
                $query .= " AND DATE(p.created_at) <= '" . $end_date . "'";
            }
            $query .= " ORDER BY p.tanggal_rencana_kunjungan DESC";
            
            $stmt = $pdo->query($query);
            $data = $stmt->fetchAll();
            
            $html .= '
            <div class="summary">
                <strong>Ringkasan:</strong> Total ' . count($data) . ' pendaftaran' . 
                ($start_date ? ' dalam periode yang dipilih' : '') . '
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 4%;" class="text-center">No</th>
                        <th style="width: 12%;" class="text-center">No. Rujukan</th>
                        <th style="width: 18%;" class="text-left">Nama Pasien</th>
                        <th style="width: 12%;" class="text-center">NIK</th>
                        <th style="width: 12%;" class="text-center">Tanggal Kunjungan</th>
                        <th style="width: 15%;" class="text-center">Poli/Klinik</th>
                        <th style="width: 15%;" class="text-center">Dokter</th>
                        <th style="width: 8%;" class="text-center">Status</th>
                        <th style="width: 4%;" class="text-center">Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody>';
            
            $no = 1;
            foreach ($data as $row) {
                $status_color = $row['status'] == 'selesai' ? '#10b981' : '#f59e0b';
                $html .= '
                    <tr>
                        <td class="text-center">' . $no++ . '</td>
                        <td class="text-center">' . htmlspecialchars($row['no_rujukan']) . '</td>
                        <td class="text-left">' . htmlspecialchars($row['nama_pasien']) . '</td>
                        <td class="text-center">' . htmlspecialchars($row['nik']) . '</td>
                        <td class="text-center">' . date('d/m/Y H:i', strtotime($row['tanggal_rencana_kunjungan'])) . '</td>
                        <td class="text-center">' . htmlspecialchars($row['poli_klinik']) . '</td>
                        <td class="text-center">' . htmlspecialchars($row['dokter']) . '</td>
                        <td class="text-center" style="color: ' . $status_color . '; font-weight: bold;">' . ucfirst($row['status']) . '</td>
                        <td class="text-center">' . date('d/m/Y', strtotime($row['created_at'])) . '</td>
                    </tr>';
            }
            
            $html .= '
                </tbody>
            </table>
            <div class="footer">Laporan Pendaftaran - Klinik Sehat - Halaman {PAGENO}</div>';
            break;
            
        case 'rekam_medis':
            $query = "
                SELECT rm.*, ps.nama as nama_pasien, ps.nik 
                FROM rekam_medis rm 
                LEFT JOIN pasien ps ON rm.pasien_id = ps.id 
                WHERE 1=1
            ";
            if ($start_date) {
                $query .= " AND DATE(rm.created_at) >= '" . $start_date . "'";
            }
            if ($end_date) {
                $query .= " AND DATE(rm.created_at) <= '" . $end_date . "'";
            }
            $query .= " ORDER BY rm.created_at DESC";
            
            $stmt = $pdo->query($query);
            $data = $stmt->fetchAll();
            
            $html .= '
            <div class="summary">
                <strong>Ringkasan:</strong> Total ' . count($data) . ' rekam medis' . 
                ($start_date ? ' dalam periode yang dipilih' : '') . '
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 4%;" class="text-center">No</th>
                        <th style="width: 15%;" class="text-left">Nama Pasien</th>
                        <th style="width: 12%;" class="text-center">NIK</th>
                        <th style="width: 18%;" class="text-left">Riwayat Penyakit</th>
                        <th style="width: 12%;" class="text-center">Klinik</th>
                        <th style="width: 12%;" class="text-center">Dokter</th>
                        <th style="width: 15%;" class="text-left">Catatan Obat</th>
                        <th style="width: 12%;" class="text-center">Rujukan Kembali</th>
                    </tr>
                </thead>
                <tbody>';
            
            $no = 1;
            foreach ($data as $row) {
                $html .= '
                    <tr>
                        <td class="text-center">' . $no++ . '</td>
                        <td class="text-left">' . htmlspecialchars($row['nama_pasien']) . '</td>
                        <td class="text-center">' . htmlspecialchars($row['nik']) . '</td>
                        <td class="text-left">' . htmlspecialchars(substr($row['riwayat_penyakit'], 0, 40)) . (strlen($row['riwayat_penyakit']) > 40 ? '...' : '') . '</td>
                        <td class="text-center">' . htmlspecialchars($row['nama_klinik']) . '</td>
                        <td class="text-center">' . htmlspecialchars($row['dokter']) . '</td>
                        <td class="text-left">' . htmlspecialchars(substr($row['catatan_obat'], 0, 40)) . (strlen($row['catatan_obat']) > 40 ? '...' : '') . '</td>
                        <td class="text-center">' . ($row['tanggal_rujukan_kembali'] ? date('d/m/Y', strtotime($row['tanggal_rujukan_kembali'])) : '-') . '</td>
                    </tr>';
            }
            
            $html .= '
                </tbody>
            </table>
            <div class="footer">Laporan Rekam Medis - Klinik Sehat - Halaman {PAGENO}</div>';
            break;
            
        default:
            $html .= '<div class="summary" style="background-color: #fef2f2; color: #dc2626;">
                <strong>Error:</strong> Jenis laporan tidak valid.
            </div>';
            break;
    }
    
    // Output HTML content
    $pdf->writeHTML($html, true, false, true, false, '');
    
    // Close and output PDF
    $pdf->Output('laporan_' . $type . '_' . date('Y-m-d_His') . '.pdf', 'D');
    exit;
}

// Hitung statistik untuk dashboard
$total_pasien = $pdo->query("SELECT COUNT(*) FROM pasien")->fetchColumn();
$total_pendaftaran = $pdo->query("SELECT COUNT(*) FROM pendaftaran")->fetchColumn();
$total_rekam_medis = $pdo->query("SELECT COUNT(*) FROM rekam_medis")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Laporan - Klinik Sehat</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --info: #7209b7;
            --warning: #f72585;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --white: #ffffff;
            --shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            --radius: 12px;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fb 0%, #e3e8f0 100%);
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .dashboard-header {
            text-align: center;
            margin-bottom: 40px;
            padding: 40px 30px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: var(--radius);
            color: white;
            box-shadow: var(--shadow);
            animation: fadeIn 0.8s ease;
            position: relative;
            overflow: hidden;
        }

        .dashboard-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="rgba(255,255,255,0.1)"><polygon points="0,0 1000,50 1000,100 0,100"/></svg>');
            background-size: cover;
        }

        .dashboard-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 10px;
            position: relative;
        }

        .dashboard-header p {
            font-size: 1.2rem;
            opacity: 0.9;
            position: relative;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 25px;
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
            animation: slideUp 0.6s ease;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--success));
        }

        .stat-card:nth-child(2)::before {
            background: linear-gradient(90deg, var(--info), var(--primary-light));
        }

        .stat-card:nth-child(3)::before {
            background: linear-gradient(90deg, var(--warning), var(--info));
        }

        .stat-card h3 {
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-number {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .stat-card:nth-child(2) .stat-number {
            color: var(--info);
        }

        .stat-card:nth-child(3) .stat-number {
            color: var(--warning);
        }

        .stat-icon {
            font-size: 2.8rem;
            margin-bottom: 15px;
            opacity: 0.8;
        }

        .quick-actions {
            margin-bottom: 40px;
        }

        .quick-actions h2 {
            font-size: 1.8rem;
            margin-bottom: 25px;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .action-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 30px 25px;
            text-decoration: none;
            color: var(--dark);
            transition: var(--transition);
            box-shadow: var(--shadow);
            border: 1px solid rgba(0, 0, 0, 0.05);
            text-align: center;
            animation: slideUp 0.8s ease;
        }

        .action-card:hover {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(67, 97, 238, 0.3);
        }

        .action-card h3 {
            font-size: 1.3rem;
            margin-bottom: 12px;
            font-weight: 700;
        }

        .action-card p {
            font-size: 0.95rem;
            opacity: 0.8;
            margin-bottom: 0;
        }

        .action-card i {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: var(--primary);
        }

        .action-card:hover i {
            color: white;
        }

        .form-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 0;
            box-shadow: var(--shadow);
            margin-bottom: 40px;
            overflow: hidden;
            animation: slideUp 1s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .form-card h2 {
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            color: white;
            padding: 25px 30px;
            margin: 0;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
        }

        .form-card h2 i {
            font-size: 1.3rem;
        }

        .form-card form {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1rem;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
            background: var(--white);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .form-grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 25px;
        }

        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.3);
        }

        .btn-download {
            background: linear-gradient(135deg, var(--success), #3a86ff);
            color: white;
        }

        .btn-download:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(76, 201, 240, 0.3);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { 
                opacity: 0;
                transform: translateY(30px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .dashboard-header {
                padding: 30px 20px;
            }
            
            .dashboard-header h1 {
                font-size: 2rem;
            }
            
            .form-grid-3 {
                grid-template-columns: 1fr;
            }
            
            .action-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container">
        <div class="dashboard-header">
            <h1><i class="fas fa-file-pdf"></i> Generate Laporan PDF</h1>
            <p>Pilih jenis laporan yang ingin di-generate dalam format PDF</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-users stat-icon" style="color: var(--primary);"></i>
                <h3>Total Pasien</h3>
                <div class="stat-number"><?php echo $total_pasien; ?></div>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-clipboard-list stat-icon" style="color: var(--info);"></i>
                <h3>Total Pendaftaran</h3>
                <div class="stat-number"><?php echo $total_pendaftaran; ?></div>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-file-medical stat-icon" style="color: var(--warning);"></i>
                <h3>Total Rekam Medis</h3>
                <div class="stat-number"><?php echo $total_rekam_medis; ?></div>
            </div>
        </div>
        
        <div class="quick-actions">
            <h2><i class="fas fa-bolt"></i> Quick Download</h2>
            <div class="action-grid">
                <a href="?type=pasien" class="action-card">
                    <i class="fas fa-user-injured"></i>
                    <h3>Laporan Data Pasien</h3>
                    <p>Generate laporan semua data pasien dalam format PDF</p>
                </a>
                
                <a href="?type=pendaftaran" class="action-card">
                    <i class="fas fa-clipboard-check"></i>
                    <h3>Laporan Pendaftaran</h3>
                    <p>Generate laporan data pendaftaran kunjungan pasien</p>
                </a>
                
                <a href="?type=rekam_medis" class="action-card">
                    <i class="fas fa-file-medical-alt"></i>
                    <h3>Laporan Rekam Medis</h3>
                    <p>Generate laporan rekam medis dan riwayat kesehatan</p>
                </a>
            </div>
        </div>
        
        <div class="form-card">
            <h2><i class="fas fa-filter"></i> Filter Laporan Lanjutan</h2>
            <form method="GET" action="">
                <div class="form-grid-3">
                    <div class="form-group">
                        <label for="start_date"><i class="fas fa-calendar-day"></i> Tanggal Mulai</label>
                        <input type="date" id="start_date" name="start_date" value="<?php echo date('Y-m-d', strtotime('-1 month')); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="end_date"><i class="fas fa-calendar-day"></i> Tanggal Selesai</label>
                        <input type="date" id="end_date" name="end_date" value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="report_type"><i class="fas fa-file-alt"></i> Jenis Laporan</label>
                        <select id="report_type" name="type" required>
                            <option value="pasien">Data Pasien</option>
                            <option value="pendaftaran">Pendaftaran</option>
                            <option value="rekam_medis">Rekam Medis</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-download">
                    <i class="fas fa-download"></i> Generate Laporan dengan Filter
                </button>
            </form>
        </div>
    </div>
    
    <?php include '../includes/footer.php'; ?>
    
    <script>
        // Set default dates
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date();
            const oneMonthAgo = new Date();
            oneMonthAgo.setMonth(today.getMonth() - 1);
            
            // Format dates to YYYY-MM-DD
            const formatDate = (date) => {
                return date.toISOString().split('T')[0];
            };
            
            // Set default values if not already set
            if (!document.getElementById('start_date').value) {
                document.getElementById('start_date').value = formatDate(oneMonthAgo);
            }
            if (!document.getElementById('end_date').value) {
                document.getElementById('end_date').value = formatDate(today);
            }
            
            // Validate date range
            document.querySelector('form').addEventListener('submit', function(e) {
                const startDate = new Date(document.getElementById('start_date').value);
                const endDate = new Date(document.getElementById('end_date').value);
                
                if (startDate > endDate) {
                    e.preventDefault();
                    alert('Tanggal mulai tidak boleh lebih besar dari tanggal selesai!');
                    return false;
                }
            });
            
            // Add animation delays
            const cards = document.querySelectorAll('.stat-card, .action-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
        });
    </script>
</body>
</html>