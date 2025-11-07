<?php
include '../includes/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $no_rujukan = $_POST['no_rujukan'];
    $pasien_id = $_POST['pasien_id'];
    $tanggal_rencana_kunjungan = $_POST['tanggal_rencana_kunjungan'];
    $poli_klinik = $_POST['poli_klinik'];
    $dokter = $_POST['dokter'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO pendaftaran (no_rujukan, pasien_id, tanggal_rencana_kunjungan, poli_klinik, dokter) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$no_rujukan, $pasien_id, $tanggal_rencana_kunjungan, $poli_klinik, $dokter]);
        $success = "Pendaftaran berhasil disimpan!";
    } catch(PDOException $e) {
        $error = "Gagal menyimpan pendaftaran: " . $e->getMessage();
    }
}

// Ambil data pasien untuk dropdown
$stmt_pasien = $pdo->query("SELECT id, nama, nik FROM pasien ORDER BY nama");
$pasien_list = $stmt_pasien->fetchAll();

// Ambil data pendaftaran
$stmt = $pdo->query("
    SELECT p.*, ps.nama as nama_pasien, ps.nik 
    FROM pendaftaran p 
    LEFT JOIN pasien ps ON p.pasien_id = ps.id 
    ORDER BY p.created_at DESC
");
$pendaftaran = $stmt->fetchAll();

// Hitung statistik
$total_pendaftaran = count($pendaftaran);
$pendaftaran_hari_ini = $pdo->query("SELECT COUNT(*) FROM pendaftaran WHERE DATE(created_at) = CURDATE()")->fetchColumn();
$pendaftaran_bulan_ini = $pdo->query("SELECT COUNT(*) FROM pendaftaran WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())")->fetchColumn();

// List poli dan dokter
$poli_list = ['Poli Umum', 'Poli Gigi', 'Poli Anak', 'Poli Kandungan', 'Poli Bedah', 'Poli Jantung'];
$dokter_list = ['Dr. Sigit', 'Dr. Fathur', 'Dr. Rizky', 'Dr. Sisil', 'Dr. Fani'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Layanan - Klinik Sehat</title>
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
            background-color: #f5f7fb;
            color: var(--dark);
            line-height: 1.6;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 25px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: var(--radius);
            color: white;
            box-shadow: var(--shadow);
            animation: fadeIn 0.8s ease;
        }

        .dashboard-header h1 {
            font-size: 2.2rem;
            font-weight: 700;
        }

        .dashboard-header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
            animation: slideUp 0.6s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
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
            margin-bottom: 8px;
            font-weight: 500;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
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
            font-size: 2.5rem;
            margin-bottom: 15px;
            opacity: 0.8;
        }

        .alert {
            padding: 15px 20px;
            border-radius: var(--radius);
            margin-bottom: 25px;
            font-weight: 500;
            animation: slideUp 0.5s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: rgba(76, 201, 240, 0.15);
            color: #0c5460;
            border-left: 4px solid var(--success);
        }

        .alert-error {
            background: rgba(247, 37, 133, 0.15);
            color: #721c24;
            border-left: 4px solid var(--warning);
        }

        .form-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 0;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
            overflow: hidden;
            animation: slideUp 0.7s ease;
        }

        .form-card h2 {
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            color: white;
            padding: 20px 25px;
            margin: 0;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-card h2 i {
            font-size: 1.2rem;
        }

        .form-card form {
            padding: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
            background: var(--white);
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--secondary);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }

        .table-container {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            animation: slideUp 0.9s ease;
        }

        .table-header {
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            color: white;
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h2 {
            margin: 0;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-box {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            padding: 8px 15px;
        }

        .search-box input {
            background: transparent;
            border: none;
            color: white;
            padding: 5px;
            width: 200px;
        }

        .search-box input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .search-box input:focus {
            outline: none;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th {
            background: #f8f9fa;
            padding: 15px 20px;
            text-align: left;
            font-weight: 600;
            color: var(--dark);
            border-bottom: 1px solid #e1e5e9;
        }

        .table td {
            padding: 15px 20px;
            border-bottom: 1px solid #f1f3f4;
            color: var(--dark);
        }

        .table tbody tr {
            transition: var(--transition);
        }

        .table tbody tr:hover {
            background: #f8f9fa;
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-success {
            background: rgba(76, 201, 240, 0.15);
            color: #0c5460;
        }

        .badge-warning {
            background: rgba(247, 37, 133, 0.15);
            color: #721c24;
        }

        .badge-primary {
            background: rgba(67, 97, 238, 0.15);
            color: var(--primary);
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-icon {
            padding: 8px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-edit {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }

        .btn-edit:hover {
            background: var(--primary);
            color: white;
        }

        .btn-delete {
            background: rgba(247, 37, 133, 0.1);
            color: var(--warning);
        }

        .btn-delete:hover {
            background: var(--warning);
            color: white;
        }

        .btn-view {
            background: rgba(76, 201, 240, 0.1);
            color: var(--success);
        }

        .btn-view:hover {
            background: var(--success);
            color: white;
        }

        .poli-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { 
                opacity: 0;
                transform: translateY(20px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .dashboard-header {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .table-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .search-box {
                width: 100%;
            }
            
            .search-box input {
                width: 100%;
            }
            
            .table {
                display: block;
                overflow-x: auto;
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
            <div>
                <h1><i class="fas fa-clipboard-list"></i> Pendaftaran Layanan</h1>
                <p>Kelola pendaftaran pasien untuk kunjungan</p>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-file-medical stat-icon" style="color: var(--primary);"></i>
                <h3>Total Pendaftaran</h3>
                <div class="stat-number"><?php echo $total_pendaftaran; ?></div>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-calendar-day stat-icon" style="color: var(--info);"></i>
                <h3>Pendaftaran Hari Ini</h3>
                <div class="stat-number"><?php echo $pendaftaran_hari_ini; ?></div>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-calendar-alt stat-icon" style="color: var(--warning);"></i>
                <h3>Pendaftaran Bulan Ini</h3>
                <div class="stat-number"><?php echo $pendaftaran_bulan_ini; ?></div>
            </div>
        </div>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <div class="form-card">
            <h2><i class="fas fa-plus-circle"></i> Form Pendaftaran Baru</h2>
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="no_rujukan"><i class="fas fa-hashtag"></i> No. Rujukan</label>
                        <input type="text" id="no_rujukan" name="no_rujukan" required 
                               value="<?php echo 'RUJ-' . date('Ymd') . '-' . rand(1000,9999); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="pasien_id"><i class="fas fa-user-injured"></i> Pasien</label>
                        <select id="pasien_id" name="pasien_id" required>
                            <option value="">Pilih Pasien</option>
                            <?php foreach ($pasien_list as $pasien): ?>
                                <option value="<?php echo $pasien['id']; ?>">
                                    <?php echo htmlspecialchars($pasien['nama']) . ' - ' . htmlspecialchars($pasien['nik']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="tanggal_rencana_kunjungan"><i class="fas fa-calendar-check"></i> Tanggal Rencana Kunjungan</label>
                        <input type="datetime-local" id="tanggal_rencana_kunjungan" name="tanggal_rencana_kunjungan" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="poli_klinik"><i class="fas fa-clinic-medical"></i> Poli/Klinik</label>
                        <select id="poli_klinik" name="poli_klinik" required>
                            <option value="">Pilih Poli</option>
                            <?php foreach ($poli_list as $poli): ?>
                                <option value="<?php echo $poli; ?>"><?php echo $poli; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="dokter"><i class="fas fa-user-md"></i> Dokter</label>
                        <select id="dokter" name="dokter" required>
                            <option value="">Pilih Dokter</option>
                            <?php foreach ($dokter_list as $dokter): ?>
                                <option value="<?php echo $dokter; ?>"><?php echo $dokter; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Pendaftaran
                </button>
            </form>
        </div>
        
        <div class="table-container">
            <div class="table-header">
                <h2><i class="fas fa-list"></i> Daftar Pendaftaran</h2>
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Cari pendaftaran...">
                </div>
            </div>
            <div style="overflow-x: auto;">
                <table class="table" id="registrationsTable">
                    <thead>
                        <tr>
                            <th>No. Rujukan</th>
                            <th>Nama Pasien</th>
                            <th>Tanggal Kunjungan</th>
                            <th>Poli/Klinik</th>
                            <th>Dokter</th>
                            <th>Status</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendaftaran as $p): ?>
                        <tr>
                            <td>
                                <div style="font-weight: 600; color: var(--primary);">
                                    <?php echo htmlspecialchars($p['no_rujukan']); ?>
                                </div>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-light), var(--primary)); display: flex; align-items: center; justify-content: center; color: white; font-size: 0.8rem;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight: 600;"><?php echo htmlspecialchars($p['nama_pasien']); ?></div>
                                        <div style="font-size: 0.8rem; color: var(--gray);">NIK: <?php echo htmlspecialchars($p['nik']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600;"><?php echo date('d/m/Y', strtotime($p['tanggal_rencana_kunjungan'])); ?></div>
                                <div style="font-size: 0.8rem; color: var(--gray);"><?php echo date('H:i', strtotime($p['tanggal_rencana_kunjungan'])); ?></div>
                            </td>
                            <td>
                                <span class="poli-badge"><?php echo htmlspecialchars($p['poli_klinik']); ?></span>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <i class="fas fa-user-md" style="color: var(--info);"></i>
                                    <span><?php echo htmlspecialchars($p['dokter']); ?></span>
                                </div>
                            </td>
                            <td>
                                <?php 
                                $status = $p['status'] ?? 'terdaftar';
                                $status_class = $status == 'selesai' ? 'badge-success' : 'badge-warning';
                                $status_icon = $status == 'selesai' ? 'fa-check-circle' : 'fa-clock';
                                ?>
                                <span class="badge <?php echo $status_class; ?>">
                                    <i class="fas <?php echo $status_icon; ?>"></i>
                                    <?php echo ucfirst($status); ?>
                                </span>
                            </td>
                            <td>
                                <div style="font-size: 0.85rem;">
                                    <div><?php echo date('d/m/Y', strtotime($p['created_at'])); ?></div>
                                    <div style="color: var(--gray);"><?php echo date('H:i', strtotime($p['created_at'])); ?></div>
                                </div>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-icon btn-view" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn-icon btn-edit" title="Edit Pendaftaran">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-icon btn-delete" title="Hapus Pendaftaran">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <?php include '../includes/footer.php'; ?>
    
    <script>
        // Set default datetime to current time + 1 hour
        document.addEventListener('DOMContentLoaded', function() {
            const now = new Date();
            now.setHours(now.getHours() + 1);
            now.setMinutes(0);
            now.setSeconds(0);
            
            const datetimeLocal = now.toISOString().slice(0, 16);
            document.getElementById('tanggal_rencana_kunjungan').value = datetimeLocal;
            
            // Auto-generate referral number if empty
            const noRujukanInput = document.getElementById('no_rujukan');
            if (!noRujukanInput.value) {
                const timestamp = new Date().toISOString().replace(/[-:]/g, '').slice(0, 14);
                const random = Math.floor(1000 + Math.random() * 9000);
                noRujukanInput.value = `RUJ-${timestamp}-${random}`;
            }
        });

        // Fungsi pencarian
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('#registrationsTable tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
        
        // Animasi untuk elemen
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.form-card, .table-container, .stat-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
        });
        
        // Konfirmasi aksi
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function() {
                if (confirm('Apakah Anda yakin ingin menghapus pendaftaran ini?')) {
                    // Tambahkan logika penghapusan di sini
                    alert('Fitur penghapusan akan diimplementasikan');
                }
            });
        });
        
        document.querySelectorAll('.btn-edit, .btn-view').forEach(button => {
            button.addEventListener('click', function() {
                const action = this.classList.contains('btn-edit') ? 'edit' : 'view';
                alert(`Fitur ${action} akan diimplementasikan`);
            });
        });
    </script>
</body>
</html>