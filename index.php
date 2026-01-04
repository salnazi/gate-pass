<?php
/**
 * Author : Salim Nazir / JA Square
 * Module : Login Portal (Material Design 3 / Android Theme)
 */
include 'db_connect.php';

// If already logged in, skip login page
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    $sql = "SELECT * FROM {$table_prefix}users WHERE username = '$user'";
    $result = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['full_name'] = $row['full_name'];
            $_SESSION['role'] = $row['role'];
            
            header("Location: dashboard.php");
            exit;
        }
    }
    $error = "Invalid username or password";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | JA Square GatePass Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Sharp" rel="stylesheet">
    <style>
        :root { 
            --m3-surface: #fef7ff; 
            --m3-primary: #6750a4; 
            --m3-on-surface: #1c1b1f;
            --m3-on-surface-variant: #49454f;
            --m3-outline: #79747e;
            --m3-error: #b3261e;
            --m3-error-container: #f9dedc;
        }

        body { 
            font-family: 'Roboto', sans-serif; 
            background: var(--m3-surface); 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            height: 100vh; 
            margin: 0; 
            padding: 20px;
            box-sizing: border-box;
        }

        .login-card { 
            background: white; 
            padding: 48px 32px; 
            border-radius: 28px; 
            width: 100%;
            max-width: 400px; 
            box-shadow: 0 1px 3px rgba(0,0,0,0.1), 0 1px 2px rgba(0,0,0,0.06);
            border: 1px solid #cac4d0;
            text-align: center;
        }

        .logo-area { margin-bottom: 40px; }
        .logo-icon { 
            background: var(--m3-primary); 
            color: white; 
            width: 56px; 
            height: 56px; 
            border-radius: 16px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            margin: 0 auto 16px;
        }

        /* Material 3 Outlined Input Field */
        .input-group {
            position: relative;
            margin-bottom: 24px;
            text-align: left;
        }

        .input-group input { 
            width: 100%; 
            padding: 16px; 
            border: 1px solid var(--m3-outline); 
            border-radius: 8px; 
            box-sizing: border-box; 
            font-size: 16px;
            outline: none;
            background: transparent;
            transition: border 0.2s, box-shadow 0.2s;
        }

        .input-group input:focus {
            border: 2px solid var(--m3-primary);
            padding: 15px; /* Adjust for border width change */
        }

        .input-group label {
            position: absolute;
            left: 12px;
            top: -10px;
            background: white;
            padding: 0 4px;
            font-size: 12px;
            color: var(--m3-primary);
            font-weight: 500;
        }

        button { 
            width: 100%; 
            padding: 14px; 
            background: var(--m3-primary); 
            color: white; 
            border: none; 
            border-radius: 100px; 
            font-weight: 500; 
            cursor: pointer; 
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 8px;
            transition: box-shadow 0.2s;
        }

        button:hover { box-shadow: 0 1px 3px rgba(0,0,0,0.3); }
        button:active { background: #4f378b; }

        .error-msg { 
            color: var(--m3-error); 
            background: var(--m3-error-container); 
            padding: 12px; 
            border-radius: 12px; 
            margin-bottom: 24px; 
            font-size: 14px; 
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 32px 24px;
                border: none;
                box-shadow: none;
                background: transparent;
            }
            body { background: white; }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo-area">
            <div class="logo-icon">
                <span class="material-icons-sharp" style="font-size: 32px;">security</span>
            </div>
            <h1 style="font-size: 24px; font-weight: 700; color: var(--m3-on-surface); margin: 0;">JA Square</h1>
            <p style="color: var(--m3-on-surface-variant); margin: 8px 0 0 0; font-size: 14px;">GatePass Pro Login</p>
        </div>

        <?php if($error): ?>
            <div class="error-msg">
                <span class="material-icons-sharp" style="font-size: 18px;">error_outline</span>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter username" value="admin" required autofocus>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter password" required value="admin123">
            </div>

            <button type="submit">
                Sign In
                <span class="material-icons-sharp" style="font-size: 18px;">arrow_forward</span>
            </button>
        </form>

        <p style="margin-top: 32px; font-size: 12px; color: var(--m3-on-surface-variant);">
            &copy; <?php echo date('Y'); ?> Salim Nazir / JA Square
        </p>
    </div>
</body>
</html>