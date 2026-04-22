<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
require_once '../config/koneksi.php';

$id = $_GET['id'] ?? 0;
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM produk WHERE id=$id"));

if (!$data) {
    header('Location: produk.php?error=produk tidak ditemukan');
    exit;
}

if ($_POST) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $harga = $_POST['harga'];
    
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        // Validasi ukuran file (max 5MB)
        if ($_FILES['gambar']['size'] > 5000000) {
            $error = "File terlalu besar (max 5MB)";
        } else {
            // Hapus gambar lama
            if (file_exists('../uploads/' . $data['gambar'])) {
                unlink('../uploads/' . $data['gambar']);
            }
            // Upload gambar baru
            $target_dir = "../uploads/";
            $allowed_types = ['jpg', 'jpeg', 'png', 'webp'];
            $file_extension = strtolower(pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION));
            
            if (in_array($file_extension, $allowed_types)) {
                $file_name = 'produk_' . time() . '_' . rand(1000,9999) . '.' . $file_extension;
                $target_file = $target_dir . $file_name;
                
                if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                    $update = mysqli_query($koneksi, "UPDATE produk SET nama_produk='$nama', deskripsi='$deskripsi', harga='$harga', gambar='$file_name' WHERE id=$id");
                }
            } else {
                $error = "Tipe file tidak didukung (jpg, png, webp)";
            }
        }
    } else {
        // Update tanpa ganti gambar
        $update = mysqli_query($koneksi, "UPDATE produk SET nama_produk='$nama', deskripsi='$deskripsi', harga='$harga' WHERE id=$id");
    }
    
    if (isset($update) && $update) {
        header('Location: produk.php?success=1');
        exit;
    } else {
        $error = "Gagal update produk";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk - Admin Aluminium Jaya</title>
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
        .main { 
            padding: 100px 2rem 2rem; 
            max-width: 800px; 
            margin: 0 auto; 
        }
        .form-card { 
            background: white; 
            padding: 2.5rem; 
            border-radius: 20px; 
            box-shadow: 0 15px 40px rgba(0,0,0,0.1); 
            margin-bottom: 2rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #374151;
        }
        input[type="text"], input[type="number"], textarea {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: inherit;
        }
        input:focus, textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }
        textarea {
            resize: vertical;
            min-height: 120px;
        }
        .current-image {
            margin: 1rem 0;
            text-align: center;
        }
        .current-image img {
            max-width: 200px;
            max-height: 200px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .btn {
            display: inline-block;
            padding: 14px 28px;
            background: #10b981;
            color: white;
            text-decoration: none;
            border-radius: 12px;
            border: none;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-right: 1rem;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(16,185,129,0.4);
        }
        .btn-secondary {
            background: #6b7280;
        }
        .btn-secondary:hover {
            box-shadow: 0 10px 25px rgba(107,114,128,0.4);
        }
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        @media (max-width: 768px) {
            .header { padding: 1rem; }
            .main { padding: 80px 1rem 1rem; }
            .form-card { padding: 1.5rem; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h2><i class="fas fa-edit"></i> Edit Produk: <?php echo htmlspecialchars($data['nama_produk']); ?></h2>
        </div>
        <a href="produk.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>
    
    <div class="main">
        <div class="form-card">
            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="nama_produk">
                        <i class="fas fa-tag"></i> Nama Produk
                    </label>
                    <input type="text" id="nama_produk" name="nama_produk" 
                           value="<?php echo htmlspecialchars($data['nama_produk']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="deskripsi">
                        <i class="fas fa-align-left"></i> Deskripsi
                    </label>
                    <textarea id="deskripsi" name="deskripsi" required><?php echo htmlspecialchars($data['deskripsi']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="harga">
                        <i class="fas fa-money-bill-wave"></i> Harga (Rp)
                    </label>
                    <input type="number" id="harga" name="harga" 
                           value="<?php echo $data['harga']; ?>" min="0" required>
                </div>
                
                <div class="form-group">
                    <label for="gambar">
                        <i class="fas fa-image"></i> Gambar Baru (kosongkan jika tidak ingin ganti)
                    </label>
                    <input type="file" id="gambar" name="gambar" accept="image/*">
                    <small style="color: #6b7280; display: block; margin-top: 0.5rem;">
                        Format: JPG, PNG, WebP | Max: 5MB
                    </small>
                </div>
                
                <!-- Preview Gambar Saat Ini -->
                <div class="form-group">
                    <label>Gambar Saat Ini</label>
                    <div class="current-image">
                        <img src="../uploads/<?php echo htmlspecialchars($data['gambar']); ?>" 
                             alt="Gambar saat ini" onerror="this.src='../assets/images/no-image.png'">
                        <p style="margin-top: 0.5rem; color: #6b7280; font-size: 0.9rem;">
                            <?php echo htmlspecialchars($data['gambar']); ?>
                        </p>
                    </div>
                </div>
                
                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    <button type="submit" class="btn">
                        <i class="fas fa-save"></i> Update Produk
                    </button>
                    <a href="produk.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Preview gambar saat pilih file
        document.getElementById('gambar').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.querySelector('.current-image img');
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });

        // Format harga otomatis
        document.getElementById('harga').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            e.target.value = value;
        });
    </script>
</body>
</html>