<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
require_once '../config/koneksi.php';

$produk = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Produk - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* CSS sama seperti dashboard + tambahan table */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f8fafc; }
        .header, .sidebar { /* sama seperti dashboard */ }
        .main { margin-left: 250px; padding: 2rem; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; font-weight: 600; color: #374151; }
        .btn { padding: 8px 16px; border-radius: 6px; text-decoration: none; margin: 0 5px; font-size: 0.9rem; }
        .btn-primary { background: #2563eb; color: white; }
        .btn-success { background: #10b981; color: white; }
        .btn-danger { background: #ef4444; color: white; }
        .img-thumb { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
        @media (max-width: 768px) { .main { margin-left: 0; } table { font-size: 0.9rem; } }
    </style>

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
        <h2><i class="fas fa-box"></i> Kelola Produk</h2>
        <a href="index.php"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="sidebar">
        <ul>
            <li href="index.php">
                <a href="index.php">
                    <i class="fas fa-chart-bar"></i> Dashboard
                </a>
                
            </li>
            <li class="active">
                
                <i class="fas fa-box"></i> Kelola Produk
                
            </li>
            <li>
                <a href="galeri.php">
                    <i class="fas fa-images"></i> Kelola Galeri
                </a>
            </li>
        </ul>
    </div>
    <div class="main">
        <div style="margin-bottom: 2rem;">
            <a href="tambah_produk.php" class="btn btn-success"><i class="fas fa-plus"></i> Tambah Produk</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($p = mysqli_fetch_assoc($produk)): ?>
                <tr>
                    <td><img src="../uploads/<?php echo $p['gambar']; ?>" class="img-thumb" onerror="this.src='../assets/images/no-image.png'"></td>
                    <td><?php echo $p['nama_produk']; ?></td>
                    <td>Rp <?php echo number_format($p['harga'],0,',','.'); ?></td>
                    <td>
                        <a href="edit_produk.php?id=<?php echo $p['id']; ?>" class="btn btn-primary">Edit</a>
                        <a href="proses.php?hapus_produk=<?php echo $p['id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>