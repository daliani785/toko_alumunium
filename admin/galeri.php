<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
require_once '../config/koneksi.php';

$galeri = mysqli_query($koneksi, "SELECT * FROM galeri ORDER BY id DESC");

if (isset($_POST['upload'])) {
    $target_dir = "../uploads/";
    $file_extension = pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION);
    $file_name = 'galeri_' . time() . '.' . $file_extension;
    $target_file = $target_dir . $file_name;
    
    if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
        mysqli_query($koneksi, "INSERT INTO galeri (gambar) VALUES ('$file_name')");
        header('Location: galeri.php?success=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Galeri - Admin</title>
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
        <h2><i class="fas fa-images"></i> Kelola Galeri</h2>
        <a href="index.php">Kembali</a>
    </div>
    <div class="sidebar">
        <ul>
            <li href="index.php">
                <a href="index.php">
                    <i class="fas fa-chart-bar"></i> Dashboard
                </a>
                
            </li>
            <li>

                <a href="produk.php">
                    <i class="fas fa-box"></i> Kelola Produk
                </a>
                
            </li>
            <li class="active">
                
                <i class="fas fa-images"></i> Kelola Galeri
               
            </li>
        </ul>
    </div>
    <div class="main">
        <!-- Upload Form -->
        <div style="background: white; padding: 2rem; border-radius: 15px; margin-bottom: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <h3>Tambah Gambar Galeri</h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="file" name="gambar" accept="image/*" required style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; margin-bottom: 1rem;">
                <button type="submit" name="upload" style="background: #10b981; color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer;">Upload</button>
            </form>
        </div>
        
        <!-- Galeri List -->
        <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <h3>Daftar Galeri</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 1rem; margin-top: 1rem;">
                <?php while($g = mysqli_fetch_assoc($galeri)): ?>
                <div style="text-align: center; padding: 1rem; border: 2px solid #e2e8f0; border-radius: 10px;">
                    <img src="../uploads/<?php echo $g['gambar']; ?>" style="width: 100%; height: 120px; object-fit: cover; border-radius: 8px; margin-bottom: 0.5rem;">
                    <a href="proses.php?hapus_galeri=<?php echo $g['id']; ?>" style="background: #ef4444; color: white; padding: 8px 16px; text-decoration: none; border-radius: 6px; font-size: 0.9rem;" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</body>
</html>