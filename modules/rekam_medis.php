<?php
include '../includes/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pasien_id = $_POST['pasien_id'];
    $riwayat_penyakit = $_POST['riwayat_penyakit'];
    $nama_klinik = $_POST['nama_klinik'];
    $dokter = $_POST['dokter'];
    $catatan_obat = $_POST['catatan_obat'];
    $tanggal_rujukan_kembali = $_POST['tanggal_rujukan_kembali'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO rekam_medis (pasien_id, riwayat_penyakit, nama_klinik, dokter, catatan_obat, tanggal_rujukan_kembali) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$pasien_id, $riwayat_penyakit, $nama_klinik, $dokter, $catatan_obat, $tanggal_rujukan_kembali]);
        $success = "Rekam medis berhasil disimpan!";
    } catch(PDOException $e) {
        $error = "Gagal menyimpan rekam medis: " . $e->getMessage();
    }
}

// Ambil data pasien untuk dropdown
$stmt_pasien = $pdo->query("SELECT id, nama, nik FROM pasien ORDER BY nama");
$pasien_list = $stmt_pasien->fetchAll();

// Ambil data rekam medis
$stmt = $pdo->query("
    SELECT rm.*, ps.nama as nama_pasien, ps.nik 
    FROM rekam_medis rm 
    LEFT JOIN pasien ps ON rm.pasien_id = ps.id 
    ORDER BY rm.created_at DESC
");
$rekam_medis = $stmt->fetchAll();

// Hitung statistik
$total_rekam_medis = count($rekam_medis);
$rekam_medis_bulan_ini = $pdo->query("SELECT COUNT(*) FROM rekam_medis WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())")->fetchColumn();

// List klinik dan dokter
$klinik_list = ['Klinik Sehat Pusat', 'Klinik Sehat Cabang A', 'Klinik Sehat Cabang B'];
$dokter_list = ['Dr. Sigit', 'Dr. Fathur', 'Dr. Rizky', 'Dr. Sisil', 'Dr. Fani'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekam Medis - Klinik Sehat</title>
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

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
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
            vertical-align: top;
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

        .klinik-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }

        .text-truncate {
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .medical-info {
            background: rgba(76, 201, 240, 0.05);
            border-left: 3px solid var(--success);
            padding: 10px 15px;
            border-radius: 6px;
            font-size: 0.9rem;
            margin: 5px 0;
        }

        .rujukan-date {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            color: var(--info);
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
                <h1><i class="fas fa-file-medical-alt"></i> Rekam Medis</h1>
                <p>Kelola data rekam medis pasien</p>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-file-medical stat-icon" style="color: var(--primary);"></i>
                <h3>Total Rekam Medis</h3>
                <div class="stat-number"><?php echo $total_rekam_medis; ?></div>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-calendar-alt stat-icon" style="color: var(--info);"></i>
                <h3>Rekam Medis Bulan Ini</h3>
                <div class="stat-number"><?php echo $rekam_medis_bulan_ini; ?></div>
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
            <h2><i class="fas fa-plus-circle"></i> Input Rekam Medis Baru</h2>
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="pasien_id"><i class="fas fa-user-injured"></i> Pasien</label>
                        <select id="pasien_id" name="pasien_id" required onchange="loadRiwayatPenyakit(this.value)">
                            <option value="">Pilih Pasien</option>
                            <?php foreach ($pasien_list as $pasien): ?>
                                <option value="<?php echo $pasien['id']; ?>">
                                    <?php echo htmlspecialchars($pasien['nama']) . ' - ' . htmlspecialchars($pasien['nik']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="nama_klinik"><i class="fas fa-clinic-medical"></i> Nama Klinik</label>
                        <select id="nama_klinik" name="nama_klinik" required>
                            <option value="">Pilih Klinik</option>
                            <?php foreach ($klinik_list as $klinik): ?>
                                <option value="<?php echo $klinik; ?>"><?php echo $klinik; ?></option>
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
                    
                    <div class="form-group">
                        <label for="tanggal_rujukan_kembali"><i class="fas fa-calendar-plus"></i> Tanggal Rujukan Kembali</label>
                        <input type="date" id="tanggal_rujukan_kembali" name="tanggal_rujukan_kembali">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="riwayat_penyakit"><i class="fas fa-history"></i> Riwayat Penyakit</label>
                    <textarea id="riwayat_penyakit" name="riwayat_penyakit" rows="3" placeholder="Masukkan riwayat penyakit pasien..."></textarea>
                </div>
                
                <div class="form-group">
                    <label for="catatan_obat"><i class="fas fa-pills"></i> Catatan Obat</label>
                    <textarea id="catatan_obat" name="catatan_obat" rows="3" placeholder="Masukkan catatan obat yang diberikan..."></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Rekam Medis
                </button>
            </form>
        </div>
        
        <div class="table-container">
            <div class="table-header">
                <h2><i class="fas fa-list"></i> Daftar Rekam Medis</h2>
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Cari rekam medis...">
                </div>
            </div>
            <div style="overflow-x: auto;">
                <table class="table" id="medicalRecordsTable">
                    <thead>
                        <tr>
                            <th>Pasien</th>
                            <th>Riwayat Penyakit</th>
                            <th>Klinik & Dokter</th>
                            <th>Catatan Obat</th>
                            <th>Rujukan Kembali</th>
                            <th>Tanggal Input</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rekam_medis as $rm): ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-light), var(--primary)); display: flex; align-items: center; justify-content: center; color: white;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight: 600;"><?php echo htmlspecialchars($rm['nama_pasien']); ?></div>
                                        <div style="font-size: 0.8rem; color: var(--gray);">NIK: <?php echo htmlspecialchars($rm['nik']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="medical-info">
                                    <?php echo nl2br(htmlspecialchars($rm['riwayat_penyakit'])); ?>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <span class="klinik-badge"><?php echo htmlspecialchars($rm['nama_klinik']); ?></span>
                                    <div style="margin-top: 8px; display: flex; align-items: center; gap: 8px;">
                                        <i class="fas fa-user-md" style="color: var(--info);"></i>
                                        <span style="font-size: 0.9rem;"><?php echo htmlspecialchars($rm['dokter']); ?></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="medical-info">
                                    <?php echo nl2br(htmlspecialchars($rm['catatan_obat'])); ?>
                                </div>
                            </td>
                            <td>
                                <?php if ($rm['tanggal_rujukan_kembali']): ?>
                                    <div class="rujukan-date">
                                        <i class="fas fa-calendar-check"></i>
                                        <?php echo date('d/m/Y', strtotime($rm['tanggal_rujukan_kembali'])); ?>
                                    </div>
                                <?php else: ?>
                                    <span style="color: var(--gray); font-style: italic;">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="font-size: 0.85rem;">
                                    <div><?php echo date('d/m/Y', strtotime($rm['created_at'])); ?></div>
                                    <div style="color: var(--gray);"><?php echo date('H:i', strtotime($rm['created_at'])); ?></div>
                                </div>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-icon btn-view" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn-icon btn-edit" title="Edit Rekam Medis">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-icon btn-delete" title="Hapus Rekam Medis">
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
        function loadRiwayatPenyakit(pasienId) {
            if (!pasienId) return;
            
            // Dalam implementasi nyata, ini akan melakukan AJAX request
            // Untuk demo, kita gunakan data dummy
            const riwayatDummy = {
                '1': 'Hipertensi stage 1, Diabetes tipe 2',
                '2': 'Asma bronkial, Alergi debu',
                '3': 'Gastritis kronis'
            };
            
            if (riwayatDummy[pasienId]) {
                document.getElementById('riwayat_penyakit').value = riwayatDummy[pasienId];
            } else {
                document.getElementById('riwayat_penyakit').value = '';
            }
        }
        
        // Set default date untuk rujukan kembali (7 hari dari sekarang)
        document.addEventListener('DOMContentLoaded', function() {
            const nextWeek = new Date();
            nextWeek.setDate(nextWeek.getDate() + 7);
            const dateString = nextWeek.toISOString().split('T')[0];
            document.getElementById('tanggal_rujukan_kembali').value = dateString;
            
            // Auto-focus pada field pertama
            document.getElementById('pasien_id').focus();
        });

        // Fungsi pencarian
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('#medicalRecordsTable tbody tr');
            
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
                if (confirm('Apakah Anda yakin ingin menghapus rekam medis ini?')) {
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