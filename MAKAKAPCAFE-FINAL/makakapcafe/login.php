<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'admin') {
            header('Location: admin_dashboard.php');
        } else {
            header('Location: cashier_menu.php');
        }
        exit();
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MAKAKAPCAFE</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #3B2F2F 0%, #654321 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #F5F5DC;
            min-height: 100vh;
        }

        .login-container {
            background: linear-gradient(135deg, #F5F5DC 0%, #DEB887 100%);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
            width: 600px;
            display: flex;
            border: 2px solid #8B4513;
        }

        .left-section {
            flex: 1;
            padding-right: 20px;
            border-right: 2px solid #8B4513;
        }

        .right-section {
            flex: 1;
            padding-left: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #3B2F2F;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
            font-weight: bold;
        }

        .user-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .user-button {
            background: linear-gradient(135deg, #F5F5DC 0%, #DEB887 100%);
            color: #3B2F2F;
            padding: 15px;
            border: 2px solid #8B4513;
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            font-weight: bold;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .user-button.selected {
            background: linear-gradient(90deg, #8B4513 0%, #A0522D 100%);
            color: #F5F5DC;
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .user-button:hover {
            background: linear-gradient(90deg, #A0522D 0%, #8B4513 100%);
            color: #F5F5DC;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .password-container {
            position: relative;
        }

        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #8B4513;
            border-radius: 6px;
            box-sizing: border-box;
            background-color: #F5F5DC;
            color: #3B2F2F;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        input[type="password"]:focus {
            outline: none;
            border-color: #A0522D;
            box-shadow: 0 0 8px rgba(139,69,19,0.3);
            background-color: #FFFFFF;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #8B4513;
            font-size: 18px;
            transition: color 0.3s ease;
        }

        .toggle-password:hover {
            color: #A0522D;
        }

        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background: linear-gradient(90deg, #8B4513 0%, #A0522D 100%);
            color: #F5F5DC;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 20px;
            font-weight: 500;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        button[type="submit"]:hover {
            background: linear-gradient(90deg, #A0522D 0%, #8B4513 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .error {
            color: #8B0000;
            text-align: center;
            margin-top: 10px;
            background-color: rgba(139,0,0,0.1);
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #8B0000;
        }

        .hidden {
            display: none;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo {
            max-width: 120px;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
    </style>
    <script>
        function selectUser(button, username) {
            const buttons = document.querySelectorAll('.user-button');
            buttons.forEach(btn => btn.classList.remove('selected'));
            button.classList.add('selected');
            document.getElementById('username').value = username;
        }

        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggle-icon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.textContent = '🙈';
            } else {
                passwordInput.type = 'password';
                toggleIcon.textContent = '👁️';
            }
        }
    </script>
</head>
<body>
    <div class="login-container">
        <div class="left-section">
            <div class="logo-container">
                <img src="LOGO.png" alt="Makakap Cafe Logo" class="logo">
            </div>
            <h2>Select a User</h2>
            <div class="user-grid">
                <div class="user-button" onclick="selectUser(this, 'admin')">Admin</div>
                <div class="user-button" onclick="selectUser(this, 'cashier')">Cashier</div>
            </div>
        </div>
        <div class="right-section">
            <h2>Enter a Password</h2>
            <form method="POST">
                <input type="hidden" name="username" id="username" required>
                <div class="password-container">
                    <input type="password" name="password" id="password" placeholder="Password" required>
                    <span class="toggle-password" onclick="togglePassword()" id="toggle-icon">👁️</span>
                </div>
                <button type="submit">Login</button>
            </form>
            <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        </div>
    </div>
</body>
</html>
