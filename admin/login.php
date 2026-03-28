<?php
session_start();
include '../includes/db.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username = '$username' AND role = 'admin'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role']     = $row['role'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Alendra</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-dark: #1a5d1a;
            --accent-green: #22c55e;
            --text-muted: #64748b;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
            overflow: hidden;
        }

        /* Container Animasi */
        .login-container {
            animation: fadeIn 0.8s ease-out;
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .login-card { 
            background: rgba(255, 255, 255, 0.9); 
            backdrop-filter: blur(10px);
            padding: 50px 40px; 
            border-radius: 24px; 
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
        }

        .brand-logo {
            text-align: center;
            margin-bottom: 35px;
        }

        .brand-logo h2 { 
            color: var(--primary-dark); 
            font-weight: 700;
            letter-spacing: -0.025em;
            font-size: 1.8rem;
            margin: 0;
        }

        .brand-logo p { 
            color: var(--text-muted); 
            font-size: 0.95rem; 
            margin-top: 8px;
        }

        .form-group { margin-bottom: 24px; }
        
        .form-group label { 
            display: block; 
            margin-bottom: 10px; 
            font-weight: 600; 
            font-size: 0.85rem; 
            color: var(--primary-dark);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .input-wrapper { position: relative; }

        .form-group input { 
            width: 100%; 
            padding: 14px 16px; 
            background: #ffffff;
            border: 1px solid #e2e8f0; 
            border-radius: 12px; 
            outline: none; 
            transition: all 0.3s ease; 
            box-sizing: border-box; 
            font-size: 1rem;
            color: var(--primary-dark);
        }

        .form-group input:focus { 
            border-color: var(--accent-green); 
            box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.1);
        }

        .toggle-btn { 
            position: absolute; 
            right: 16px; 
            top: 50%; 
            transform: translateY(-50%); 
            cursor: pointer; 
            color: #94a3b8;
            transition: color 0.3s;
        }

        .toggle-btn:hover { color: var(--accent-green); }
        
        .btn-login { 
            width: 100%; 
            padding: 15px; 
            background: var(--primary-dark); 
            color: white; 
            border: none; 
            border-radius: 12px; 
            font-weight: 600; 
            font-size: 1rem;
            cursor: pointer; 
            transition: all 0.3s ease; 
            margin-top: 10px;
        }

        .btn-login:hover { 
            background: #000;
            transform: translateY(-1px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .error-msg { 
            background: #fee2e2; 
            color: #ef4444; 
            padding: 12px; 
            border-radius: 10px; 
            margin-bottom: 25px; 
            text-align: center; 
            font-size: 0.85rem; 
            border: 1px solid #fecaca;
            animation: shake 0.4s;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        /* Footer simple */
        .footer-text {
            text-align: center;
            margin-top: 30px;
            font-size: 0.8rem;
            color: var(--text-muted);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="brand-logo">
                <h2>Alendra Admin</h2>
                <p>Silakan verifikasi identitas Anda.</p>
            </div>
            
            <?php if($error): ?>
                <div class="error-msg">
                    <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i> <?= $error; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <div class="input-wrapper">
                        <input type="text" name="username" required placeholder="username" autocomplete="off">
                    </div>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <div class="input-wrapper">
                        <input type="password" name="password" id="login-pass" required placeholder="password">
                        <i class="fas fa-eye toggle-btn" onclick="toggleLoginPass()"></i>
                    </div>
                </div>
                <button type="submit" name="login" class="btn-login">Masuk ke Dashboard</button>
            </form>
        </div>
        <div class="footer-text">
            &copy; 2026 CV Alendra Kreasindo. All Rights Reserved.
        </div>
    </div>

    <script>
        function toggleLoginPass() {
            const passField = document.getElementById('login-pass');
            const icon = event.currentTarget;
            if (passField.type === "password") {
                passField.type = "text";
                icon.classList.replace("fa-eye", "fa-eye-slash");
            } else {
                passField.type = "password";
                icon.classList.replace("fa-eye-slash", "fa-eye");
            }
        }
    </script>
</body>
</html>