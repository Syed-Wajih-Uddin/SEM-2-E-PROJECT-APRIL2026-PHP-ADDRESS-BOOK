<?php
include 'includes/config.php';
include 'includes/functions.php';

// If already logged in redirect to dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: admin_dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    if ($username === ADMIN_USERNAME && $password === ADMIN_PASSWORD) {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        session_write_close();
        header('Location: admin_dashboard.php');
        exit;
    } else {
        $error = "Invalid credentials!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Admin Login | Jenny's GlamourHub</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: url('image/admin.png') no-repeat center center fixed;
            background-size: cover;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.2);
            z-index: 0;
        }

        .login-card {
            position: relative;
            z-index: 1;
            background: transparent;
            backdrop-filter: blur(12px);
            border-radius: 48px;
            padding: 2.5rem;
            max-width: 450px;
            width: 100%;
            box-shadow: 0 30px 50px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            text-align: center;
            animation: fadeUp 0.5s ease;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-card h2 {
            color: white;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            margin-bottom: 0.5rem;
            font-size: 1.9rem;
            font-weight: 600;
        }

        .login-card h2 i {
            color: #b89463;
            margin-right: 10px;
        }

        .login-card p {
            color: rgba(255, 255, 255, 0.9);
            text-shadow: 0 1px 5px rgba(0, 0, 0, 0.2);
            margin-bottom: 1.8rem;
            font-size: 0.95rem;
        }

        .login-card input {
            width: 100%;
            padding: 14px 18px;
            margin: 12px 0;
            border: none;
            border-radius: 60px;
            font-size: 0.95rem;
            outline: none;
            background: white;
            font-family: inherit;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            transition: 0.2s;
        }

        .login-card input:focus {
            box-shadow: 0 0 0 3px rgba(184, 148, 99, 0.5);
        }

        .login-card button {
            background: #2d4c3e;
            color: white;
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 60px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 15px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .login-card button:hover {
            background: #b89463;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .error {
            color: #ffb3a0;
            margin-top: 15px;
            font-size: 0.85rem;
            background: rgba(0, 0, 0, 0.5);
            padding: 8px;
            border-radius: 60px;
        }

        @media (max-width: 550px) {
            .login-card {
                padding: 1.8rem;
                margin: 0 1rem;
            }

            .login-card h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="login-card">
        <h2><i class="fas fa-user-shield"></i> Admin Access</h2>
        <p>Secure login to manage your store</p>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" autocomplete="off" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login"><i class="fas fa-sign-in-alt"></i> Login</button>
            <?php if ($error) echo "<div class='error'>$error</div>"; ?>
        </form>
    </div>
</body>

</html>