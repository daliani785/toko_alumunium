<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
require_once '../config/koneksi.php';

$jml_produk = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM produk"))['total'];
$jml_galeri = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM galeri"))['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Admin Aluminium Jaya</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f8fafc; }
        .header { 
            background: #2563eb; 
            color: white; 
            padding: 1rem 2rem; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            position: fixed; 
            top: 0; 
            left: 0; 
            right: 0; 
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .sidebar { 
            position: fixed; 
            left: 0; 
            top: 70px; 
            width: 250px; 
            height: calc(100vh - 70px); 
            background: white; 
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            overflow-y: auto;
        }
        .sidebar ul { list-style: none; padding: 2rem 0; }
        .sidebar li { 
            padding: 1rem 2rem; 
            cursor: pointer; 
            transition: background 0.3s; 
            border-left: 4px solid transparent;
        }
        .sidebar li:hover, .sidebar li.active { 
            background: #eff6ff; 
            color: #2563eb; 
            border-left-color: #2563eb;
        }
        .sidebar a { color: inherit; text-decoration: none; display: block; }
        .main { 
            margin-left: 250px; 
            padding: 100px 2rem 2rem; 
            min-height: calc(100vh - 70px); 
        }
        .stats { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
            gap: 2rem; 
            margin-bottom: 2rem; 
        }
        .stat-card { 
            background: white; 
            padding: 2rem; 
            border-radius: 15px; 
            text-align: center; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .stat-number { 
            font-size: 2.5rem; 
            font-weight: bold; 
            color: #2563eb; 
            margin-bottom: 0.5rem;
        }
        .btn { 
            display: inline-block; 
            padding: 12px 24px; 
            background: #10b981; 
            color: white; 
            text-decoration: none; 
            border-radius: 8px; 
            margin: 0.5rem 0.25rem 0 0;
            transition: all 0.3s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(16,185,129,0.4);
        }
        .btn-danger { background: #ef4444; }
        .btn-danger:hover {
            box-shadow: 0 5px 15px rgba(239,68,68,0.4);
        }
        .welcome-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        @media (max-width: 768px) { 
            .sidebar { left: -250px; transform: translateX(0); }
            .main { margin-left: 0; padding-top: 80px; } 
        }
    </style>
</head>
<body>
    <div class="header">
        <h2><i class="fas fa-tachometer-alt"></i> Dashboard Admin</h2>
        <div>
            <span>Halo, <strong>Admin</strong></span>
            <a href="logout.php" style="color: white; text-decoration: none; margin-left: 1rem;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
    
    <div class="sidebar">
        <ul>
            <li class="active">
                <i class="fas fa-chart-bar"></i> Dashboard
            </li>
            <li>
                <a href="produk.php">
                    <i class="fas fa-box"></i> Kelola Produk
                </a>
            </li>
            <li>
                <a href="galeri.php">
                    <i class="fas fa-images"></i> Kelola Galeri
                </a>
            </li>
        </ul>
    </div>
    
    <div class="main">
        <!-- Welcome Card -->
        <div class="welcome-card">
            <h3><i class="fas fa-user-circle"></i> Selamat Datang, Admin!</h3>
            <p style="margin-top: 1rem; color: #6b7280;">
                Website Toko Aluminium Jaya berjalan normal. Kelola produk dan galeri dengan mudah.
            </p>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats">
            <div class="stat-card">
                <div class="stat-icon" style="color: #2563eb;">
                    <i class="fas fa-box-open"></i>
                </div>
                <div class="stat-number"><?php echo $jml_produk; ?></div>
                <div style="color: #6b7280; font-size: 1.1rem; margin-bottom: 1rem;">Total Produk</div>
                <a href="produk.php" class="btn">
                    <i class="fas fa-edit"></i> Kelola
                </a>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="color: #10b981;">
                    <i class="fas fa-images"></i>
                </div>
                <div class="stat-number"><?php echo $jml_galeri; ?></div>
                <div style="color: #6b7280; font-size: 1.1rem; margin-bottom: 1rem;">Total Galeri</div>
                <a href="galeri.php" class="btn">
                    <i class="fas fa-plus"></i> Kelola
                </a>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="welcome-card">
            <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
            <div style="margin-top: 1.5rem; display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="tambah_produk.php" class="btn">
                    <i class="fas fa-plus-circle"></i> Tambah Produk Baru
                </a>
                <a href="galeri.php" class="btn">
                    <i class="fas fa-upload"></i> Upload Galeri
                </a>
            </div>
        </div>
    </div>

    <script>
        // Mobile menu toggle (optional)
        document.querySelector('.header h2').addEventListener('click', function() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.style.left = sidebar.style.left === '-250px' ? '0' : '-250px';
        });
    </script>
</body>
</html>