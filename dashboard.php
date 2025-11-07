<?php
include 'includes/config.php';
requireLogin();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Klinik Sehat</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            padding: 20px;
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
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 25px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            animation: slideUp 0.6s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: var(--primary);
        }

        .stat-card:nth-child(2)::before {
            background: var(--info);
        }

        .stat-card:nth-child(3)::before {
            background: var(--success);
        }

        .stat-card h3 {
            font-size: 1rem;
            color: var(--gray);
            margin-bottom: 10px;
            font-weight: 500;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0;
        }

        .stat-card:nth-child(2) .stat-number {
            color: var(--info);
        }

        .stat-card:nth-child(3) .stat-number {
            color: var(--success);
        }

        .stat-icon {
            position: absolute;
            right: 20px;
            top: 25px;
            font-size: 2.2rem;
            opacity: 0.2;
            color: var(--primary);
        }

        .stat-card:nth-child(2) .stat-icon {
            color: var(--info);
        }

        .stat-card:nth-child(3) .stat-icon {
            color: var(--success);
        }

        .dashboard-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        .chart-container {
            background: var(--white);
            border-radius: var(--radius);
            padding: 25px;
            box-shadow: var(--shadow);
            animation: slideUp 0.8s ease;
        }

        .chart-container h2 {
            margin-bottom: 20px;
            color: var(--dark);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chart-container h2 i {
            color: var(--primary);
        }

        .chart-wrapper {
            position: relative;
            height: 300px;
        }

        .quick-actions {
            background: var(--white);
            border-radius: var(--radius);
            padding: 25px;
            box-shadow: var(--shadow);
            animation: slideUp 1s ease;
        }

        .quick-actions h2 {
            margin-bottom: 20px;
            color: var(--dark);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quick-actions h2 i {
            color: var(--primary);
        }

        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .action-card {
            background: var(--light);
            border-radius: var(--radius);
            padding: 20px;
            text-decoration: none;
            color: var(--dark);
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .action-card:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.3);
        }

        .action-card h3 {
            font-size: 1.1rem;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .action-card p {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .action-card i {
            font-size: 2rem;
            margin-bottom: 15px;
            color: var(--primary);
        }

        .action-card:hover i {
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

        @media (max-width: 992px) {
            .dashboard-content {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .dashboard-header {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .action-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="dashboard-header">
            <div>
                <h1>Dashboard</h1>
                <p>Selamat datang, <?php echo $_SESSION['admin_nama']; ?></p>
            </div>
            <div id="current-time" style="font-size: 1.2rem; font-weight: 500;"></div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-users stat-icon"></i>
                <h3>Total Pasien</h3>
                <p class="stat-number">
                    <?php
                    $stmt = $pdo->query("SELECT COUNT(*) FROM pasien");
                    echo $stmt->fetchColumn();
                    ?>
                </p>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-calendar-day stat-icon"></i>
                <h3>Pendaftaran Hari Ini</h3>
                <p class="stat-number">
                    <?php
                    $stmt = $pdo->query("SELECT COUNT(*) FROM pendaftaran WHERE DATE(created_at) = CURDATE()");
                    echo $stmt->fetchColumn();
                    ?>
                </p>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-file-medical stat-icon"></i>
                <h3>Rekam Medis</h3>
                <p class="stat-number">
                    <?php
                    $stmt = $pdo->query("SELECT COUNT(*) FROM rekam_medis");
                    echo $stmt->fetchColumn();
                    ?>
                </p>
            </div>
        </div>
        
        <div class="dashboard-content">
            <div class="chart-container">
                <h2><i class="fas fa-chart-line"></i> Statistik Kunjungan Pasien</h2>
                <div class="chart-wrapper">
                    <canvas id="patientChart"></canvas>
                </div>
            </div>
            
            <div class="chart-container">
                <h2><i class="fas fa-chart-pie"></i> Distribusi Layanan</h2>
                <div class="chart-wrapper">
                    <canvas id="serviceChart"></canvas>
                </div>
            </div>
        </div>
        
        <div class="quick-actions">
            <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
            <div class="action-grid">
                <a href="modules/pasien.php" class="action-card">
                    <i class="fas fa-user-plus"></i>
                    <h3>Input Data Pasien</h3>
                    <p>Tambahkan data pasien baru</p>
                </a>
                
                <a href="modules/pendaftaran.php" class="action-card">
                    <i class="fas fa-clipboard-list"></i>
                    <h3>Pendaftaran Layanan</h3>
                    <p>Daftarkan pasien untuk kunjungan</p>
                </a>
                
                <a href="modules/rekam_medis.php" class="action-card">
                    <i class="fas fa-file-medical-alt"></i>
                    <h3>Rekam Medis</h3>
                    <p>Input data rekam medis pasien</p>
                </a>
                
                <a href="reports/generate_pdf.php" class="action-card">
                    <i class="fas fa-file-pdf"></i>
                    <h3>Generate Laporan</h3>
                    <p>Buat laporan dalam format PDF</p>
                </a>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
        // Update waktu real-time
        function updateTime() {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            document.getElementById('current-time').textContent = now.toLocaleDateString('id-ID', options);
        }
        
        setInterval(updateTime, 1000);
        updateTime();
        
        // Grafik statistik kunjungan pasien
        const patientCtx = document.getElementById('patientChart').getContext('2d');
        const patientChart = new Chart(patientCtx, {
            type: 'line',
            data: {
                labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                datasets: [{
                    label: 'Kunjungan Pasien',
                    data: [12, 19, 15, 22, 18, 25, 20],
                    backgroundColor: 'rgba(67, 97, 238, 0.1)',
                    borderColor: 'rgba(67, 97, 238, 1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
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
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
        
        // Grafik distribusi layanan
        const serviceCtx = document.getElementById('serviceChart').getContext('2d');
        const serviceChart = new Chart(serviceCtx, {
            type: 'doughnut',
            data: {
                labels: ['Konsultasi Umum', 'Pemeriksaan Darah', 'Rontgen', 'USG', 'Fisioterapi'],
                datasets: [{
                    data: [35, 20, 15, 10, 20],
                    backgroundColor: [
                        'rgba(67, 97, 238, 0.8)',
                        'rgba(76, 201, 240, 0.8)',
                        'rgba(114, 9, 183, 0.8)',
                        'rgba(247, 37, 133, 0.8)',
                        'rgba(63, 55, 201, 0.8)'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                cutout: '65%'
            }
        });
        
        // Animasi untuk statistik card
        document.addEventListener('DOMContentLoaded', function() {
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
        });
    </script>
</body>
</html>