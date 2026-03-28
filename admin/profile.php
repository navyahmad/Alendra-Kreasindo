<?php
include 'auth_check.php';
include '../includes/db.php';

$admin_id = $_SESSION['admin_id'];
$error = "";
$success = "";

if (isset($_POST['update_password'])) {
    $old_pass = $_POST['old_pass'];
    $new_pass = $_POST['new_pass'];
    $confirm_pass = $_POST['confirm_pass'];

    $res = mysqli_query($conn, "SELECT password FROM users WHERE id = '$admin_id'");
    $data = mysqli_fetch_assoc($res);

    if (password_verify($old_pass, $data['password'])) {
        if ($new_pass === $confirm_pass) {
            $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
            mysqli_query($conn, "UPDATE users SET password = '$hashed_pass' WHERE id = '$admin_id'");
            $success = "Password berhasil diperbarui!";
        } else {
            $error = "Konfirmasi password baru tidak cocok.";
        }
    } else {
        $error = "Password lama salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keamanan Akun | Admin Alendra</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    <style>
        /* Mengikuti standarisasi halaman lain agar Full Width */
        .form-full { 
            width: 100%; 
            margin-top: 25px; 
        }

        .alert { 
            padding: 15px; 
            border-radius: 8px; 
            margin-bottom: 20px; 
            font-size: 0.9rem; 
        }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        
        .form-group {
            margin-bottom: 20px;
            width: 100%;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1e293b;
        }

        .password-wrapper {
            position: relative;
            width: 100%;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            padding-right: 45px; /* Ruang untuk ikon mata */
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-sizing: border-box; /* Sangat penting agar padding tidak merusak width */
        }

        .form-control:focus {
            outline: none;
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
        }

        /* Input yang di-disable agar tetap rapi */
        .form-control:disabled {
            background: #f8fafc;
            color: #64748b;
            cursor: not-allowed;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #94a3b8;
            transition: 0.3s;
        }

        .toggle-password:hover {
            color: #1e293b;
        }

        .btn-update {
            background: #22c55e;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: 0.3s;
            width: 100%; /* Tombol dibuat full width mengikuti form */
            font-size: 1rem;
        }

        .btn-update:hover {
            background: #16a34a;
        }

        @media (max-width: 600px) {
            .content { padding: 15px; }
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="content">
        <div class="header-title">
            <h1>Keamanan Akun</h1>
            <p>Kelola akses login untuk menjaga keamanan data panel admin.</p>
        </div>

        <div class="card form-full">
            <?php if($error): ?> <div class="alert alert-error"><?= $error; ?></div> <?php endif; ?>
            <?php if($success): ?> <div class="alert alert-success"><?= $success; ?></div> <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" value="<?= $_SESSION['username']; ?>" class="form-control" disabled>
                </div>
                
                <div class="form-group">
                    <label>Password Lama</label>
                    <div class="password-wrapper">
                        <input type="password" name="old_pass" id="old_pass" class="form-control" placeholder="Masukkan password saat ini" required>
                        <i class="fas fa-eye toggle-password" onclick="togglePass('old_pass', this)"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label>Password Baru</label>
                    <div class="password-wrapper">
                        <input type="password" name="new_pass" id="new_pass" class="form-control" placeholder="Minimal 6 karakter" required>
                        <i class="fas fa-eye toggle-password" onclick="togglePass('new_pass', this)"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password Baru</label>
                    <div class="password-wrapper">
                        <input type="password" name="confirm_pass" id="confirm_pass" class="form-control" placeholder="Ulangi password baru" required>
                        <i class="fas fa-eye toggle-password" onclick="togglePass('confirm_pass', this)"></i>
                    </div>
                </div>

                <button type="submit" name="update_password" class="btn-update">
                    <i class="fas fa-shield-alt"></i> Perbarui Password Sekarang
                </button>
            </form>
        </div>
    </div>

    <script>
        function togglePass(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace("fa-eye", "fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.replace("fa-eye-slash", "fa-eye");
            }
        }
    </script>
</body>
</html>