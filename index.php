<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $remember = isset($_POST['remember']);

    $data = "$username,$email\n";
    file_put_contents('registrations.txt', $data, FILE_APPEND);

    if ($remember) {
        setcookie('remembered_user', $username, time() + (7 * 24 * 60 * 60)); // 7 days
    }

    $confirmation = "Registration submitted successfully!";
}

$remembered_user = $_COOKIE['remembered_user'] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
    <style>
        body {
            background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
        .container {
            max-width: 400px;
            margin: 60px auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(60, 100, 180, 0.12);
            padding: 32px 28px 24px 28px;
        }
        h2 {
            text-align: center;
            color: #3a6ea5;
            margin-bottom: 24px;
            font-weight: 600;
        }
        label {
            display: block;
            margin-bottom: 12px;
            color: #3a6ea5;
            font-size: 15px;
        }
        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 10px 12px;
            margin-top: 4px;
            margin-bottom: 18px;
            border: 1px solid #bcd0ee;
            border-radius: 8px;
            font-size: 15px;
            background: #f7fbff;
            transition: border-color 0.2s;
        }
        input[type="text"]:focus,
        input[type="email"]:focus {
            border-color: #3a6ea5;
            outline: none;
        }
        .remember-row {
            display: flex;
            align-items: center;
            margin-bottom: 18px;
        }
        .remember-row input[type="checkbox"] {
            margin-right: 8px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(90deg, #3a6ea5 0%, #5f9edc 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(60, 100, 180, 0.08);
            transition: background 0.2s;
        }
        button:hover {
            background: linear-gradient(90deg, #2e5d8a 0%, #4a7bbd 100%);
        }
        .confirmation {
            text-align: center;
            background: #eaf6ff;
            color: #3a6ea5;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 18px;
            font-size: 15px;
            box-shadow: 0 2px 8px rgba(60, 100, 180, 0.06);
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Register</h2>
        <?php if (!empty($confirmation)): ?>
            <div class="confirmation"><?php echo $confirmation; ?></div>
        <?php endif; ?>
        <form method="post" action="">
            <label>Username:
                <input type="text" name="username" value="<?php echo htmlspecialchars($remembered_user); ?>" required>
            </label>
            <label>Email:
                <input type="email" name="email" required>
            </label>
            <div class="remember-row">
                <input type="checkbox" name="remember" <?php if ($remembered_user) echo 'checked'; ?>>
                <span>Remember Me</span>
            </div>
            <button type="submit">Register</button>
        </form>
    </div>
</body>
</html>
