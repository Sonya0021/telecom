<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Городская телефонная сеть — Регистрация</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="../colors.css">
</head>
<body>
    <main class="auth-container">
        <div class="auth-card">
            <h1>Sign Up</h1>
            <span class="underline"></span>
            
            <form action="../php/registration.php" method="POST" class="auth-form">
                <input type="text" name="phone" placeholder="+7 (965) 432-70-17" required>
                <input type="password" name="password" placeholder="••••" required>
                <input type="password" name="password_confirm" placeholder="••••" required>
                
                <div class="auth-links">
                    <a href="#">Forgot password?</a>
                    <a href="login.php">Not login?</a>
                </div>
                
                <button type="submit" class="btn-login">Sign Up</button>
            </form>
        </div>
    </main>
</body>
</html>
