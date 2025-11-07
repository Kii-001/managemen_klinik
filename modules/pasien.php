<?php
include '../includes/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $nik = $_POST['nik'];
    $alamat = $_POST['alamat'];
    $diagnosa = $_POST['diagnosa'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO pasien (nama, tanggal_lahir, nik, alamat, diagnosa) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nama, $tanggal_lahir, $nik, $alamat, $diagnosa]);
        $success = "Data pasien berhasil disimpan!";
    } catch(PDOException $e) {
        $error = "Gagal menyimpan data: " . $e->getMessage();
    }
}

// Ambil data pasien untuk ditampilkan
$stmt = $pdo->query("SELECT * FROM pasien ORDER BY created_at DESC");
$pasien = $stmt->fetchAll();

// Hitung total pasien
$total_pasien = count($pasien);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien - Klinik Sehat</title>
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

        .stats-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: var(--shadow);
            text-align: center;
            margin-bottom: 25px;
            animation: slideUp 0.6s ease;
        }

        .stats-card h3 {
            color: var(--gray);
            font-size: 1rem;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
        }

        .alert {
            padding: 15px 20px;
            border-radius: var(--radius);
            margin-bottom: 25px;
            font-weight: 500;
            animation: slideUp 0.5s ease;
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
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
            background: var(--white);
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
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
            padding: 5px 12px;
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
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container">
        <div class="dashboard-header">
            <div>
                <h1><i class="fas fa-user-injured"></i> Data Pasien</h1>
                <p>Kelola data pasien klinik</p>
            </div>
            <div class="stats-card" style="background: rgba(255,255,255,0.2); color: white; margin: 0; padding: 15px 20px;">
                <h3 style="color: rgba(255,255,255,0.8);">Total Pasien</h3>
                <div class="stats-number" style="color: white; font-size: 2rem;"><?php echo $total_pasien; ?></div>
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
            <h2><i class="fas fa-user-plus"></i> Tambah Pasien Baru</h2>
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nama"><i class="fas fa-user"></i> Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" required placeholder="Masukkan nama lengkap pasien">
                    </div>
                    
                    <div class="form-group">
                        <label for="tanggal_lahir"><i class="fas fa-calendar-alt"></i> Tanggal Lahir</label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="nik"><i class="fas fa-id-card"></i> NIK</label>
                        <input type="text" id="nik" name="nik" required placeholder="Masukkan NIK pasien">
                    </div>
                    
                    <div class="form-group">
                        <label for="diagnosa"><i class="fas fa-stethoscope"></i> Diagnosa Awal</label>
                        <input type="text" id="diagnosa" name="diagnosa" placeholder="Masukkan diagnosa awal">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="alamat"><i class="fas fa-map-marker-alt"></i> Alamat Lengkap</label>
                    <textarea id="alamat" name="alamat" rows="3" required placeholder="Masukkan alamat lengkap pasien"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Data Pasien
                </button>
            </form>
        </div>
        
        <div class="table-container">
            <div class="table-header">
                <h2><i class="fas fa-list"></i> Daftar Pasien</h2>
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Cari pasien...">
                </div>
            </div>
            <div style="overflow-x: auto;">
                <table class="table" id="patientsTable">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Tanggal Lahir</th>
                            <th>NIK</th>
                            <th>Alamat</th>
                            <th>Diagnosa</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pasien as $p): ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-light), var(--primary)); display: flex; align-items: center; justify-content: center; color: white;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight: 600;"><?php echo htmlspecialchars($p['nama']); ?></div>
                                        <div style="font-size: 0.8rem; color: var(--gray);">ID: <?php echo $p['id']; ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($p['tanggal_lahir'])); ?></td>
                            <td><?php echo htmlspecialchars($p['nik']); ?></td>
                            <td>
                                <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis;">
                                    <?php echo htmlspecialchars($p['alamat']); ?>
                                </div>
                            </td>
                            <td>
                                <?php if (!empty($p['diagnosa'])): ?>
                                    <span class="badge badge-warning"><?php echo htmlspecialchars($p['diagnosa']); ?></span>
                                <?php else: ?>
                                    <span class="badge badge-success">Belum ada diagnosa</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($p['created_at'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-icon btn-edit" title="Edit Pasien">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-icon btn-delete" title="Hapus Pasien">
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
        // Fungsi pencarian
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('#patientsTable tbody tr');
            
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
            const cards = document.querySelectorAll('.form-card, .table-container');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
        });
        
        // Konfirmasi hapus
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function() {
                if (confirm('Apakah Anda yakin ingin menghapus data pasien ini?')) {
                    // Tambahkan logika penghapusan di sini
                    alert('Fitur penghapusan akan diimplementasikan');
                }
            });
        });
        
        // Konfirmasi edit
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function() {
                alert('Fitur edit akan diimplementasikan');
            });
        });
    </script>
</body>
</html>