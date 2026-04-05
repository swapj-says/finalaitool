<?php
require_once 'db.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Please enter email and password!';
    } else {
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username']  = $user['username'];
            header('Location: index.php');
            exit;
        } else {
            $error = 'Invalid email or password!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — AI Tool Finder</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Outfit', sans-serif;
    background: #080b12;
    color: #f0f4ff;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
  }

  body::before {
    content: '';
    position: fixed;
    top: -200px; left: 50%; transform: translateX(-50%);
    width: 600px; height: 600px;
    background: radial-gradient(ellipse, #3b82f615 0%, #a855f710 40%, transparent 70%);
    pointer-events: none;
  }

  .card {
    background: #13192a;
    border: 1px solid #1e2d45;
    border-radius: 24px;
    padding: 2.5rem;
    width: 100%;
    max-width: 420px;
    position: relative;
  }

  .card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, #3b82f6, #06b6d4, #a855f7);
    border-radius: 24px 24px 0 0;
  }

  .logo { text-align: center; font-size: 2rem; margin-bottom: 0.5rem; }

  h1 { text-align: center; font-size: 1.5rem; font-weight: 800; margin-bottom: 0.3rem; }

  .subtitle { text-align: center; color: #64748b; font-size: 0.85rem; margin-bottom: 2rem; }

  .form-group { margin-bottom: 1.1rem; }

  label { display: block; font-size: 0.82rem; font-weight: 600; color: #94a3b8; margin-bottom: 0.4rem; }

  input {
    width: 100%;
    padding: 0.8rem 1rem;
    background: #0d1117;
    border: 1px solid #1e2d45;
    border-radius: 12px;
    color: #f0f4ff;
    font-size: 0.95rem;
    font-family: 'Outfit', sans-serif;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
  }

  input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px #3b82f620; }

  .btn {
    width: 100%;
    padding: 0.9rem;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 1rem;
    font-weight: 700;
    font-family: 'Outfit', sans-serif;
    cursor: pointer;
    margin-top: 0.5rem;
    transition: all 0.2s;
  }

  .btn:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(59,130,246,0.4); }

  .alert { padding: 0.8rem 1rem; border-radius: 10px; font-size: 0.85rem; margin-bottom: 1rem; font-weight: 500; }
  .alert-error { background: #ef444420; border: 1px solid #ef444430; color: #fc8181; }

  .link-row { text-align: center; margin-top: 1.5rem; font-size: 0.85rem; color: #64748b; }
  .link-row a { color: #3b82f6; text-decoration: none; font-weight: 600; }
  .link-row a:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="card">
  <div class="logo">🤖</div>
  <h1>Welcome Back! 👋</h1>
  <p class="subtitle">Login to access AI Tool Finder</p>

  <?php if ($error): ?>
    <div class="alert alert-error">❌ <?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" placeholder="Enter your email" required>
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" placeholder="Enter your password" required>
    </div>
    <button type="submit" class="btn">Login →</button>
  </form>

  <div class="link-row">
    Don't have an account? <a href="register.php">Register here</a><br><br><a href="forgot_password.php" style="color:#a855f7;">Forgot Password?</a>
  </div>
</div>
</body>
</html>
