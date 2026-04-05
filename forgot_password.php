<?php
require_once 'db.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error   = '';
$success = '';
$step    = $_SESSION['fp_step'] ?? 1;
$user_id = $_SESSION['fp_user_id'] ?? null;
$question = $_SESSION['fp_question'] ?? '';

// ── STEP 1: Enter Email ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['step1'])) {
    $email = trim($_POST['email'] ?? '');
    if (!$email) {
        $error = 'Please enter your email address!';
    } else {
        $stmt = $conn->prepare("SELECT id, username, security_question, security_answer FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if (!$user) {
            $error = 'No account found with this email!';
        } elseif (empty($user['security_question'])) {
            $error = 'This account has no security question set. Please contact admin.';
        } else {
            $_SESSION['fp_step']     = 2;
            $_SESSION['fp_user_id']  = $user['id'];
            $_SESSION['fp_question'] = $user['security_question'];
            $_SESSION['fp_answer_hash'] = $user['security_answer'];
            header('Location: forgot_password.php');
            exit;
        }
    }
}

// ── STEP 2: Verify Security Answer ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['step2'])) {
    $answer = strtolower(trim($_POST['security_answer'] ?? ''));
    $stored_hash = $_SESSION['fp_answer_hash'] ?? '';

    if (!$answer) {
        $error = 'Please enter your security answer!';
    } elseif (!password_verify($answer, $stored_hash)) {
        $error = 'Incorrect answer! Please try again.';
    } else {
        $_SESSION['fp_step'] = 3;
        header('Location: forgot_password.php');
        exit;
    }
}

// ── STEP 3: Set New Password ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['step3'])) {
    $new_pass = $_POST['new_password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (!$new_pass || !$confirm) {
        $error = 'All fields are required!';
    } elseif ($new_pass !== $confirm) {
        $error = 'Passwords do not match!';
    } elseif (strlen($new_pass) < 6) {
        $error = 'Password must be at least 6 characters!';
    } else {
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        $uid = $_SESSION['fp_user_id'];
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param('si', $hashed, $uid);
        $stmt->execute();
        $stmt->close();

        // Clear session
        unset($_SESSION['fp_step'], $_SESSION['fp_user_id'],
              $_SESSION['fp_question'], $_SESSION['fp_answer_hash']);

        $success = 'Password reset successfully! You can now login.';
        $step = 'done';
    }
}

$step = $_SESSION['fp_step'] ?? 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password — AI Tool Finder</title>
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
  h1 { text-align: center; font-size: 1.4rem; font-weight: 800; margin-bottom: 0.3rem; }
  .subtitle { text-align: center; color: #64748b; font-size: 0.85rem; margin-bottom: 1.8rem; }
  /* Steps bar */
  .steps {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
    margin-bottom: 1.8rem;
  }
  .step-dot {
    width: 32px; height: 32px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.8rem; font-weight: 700;
    background: #0d1117;
    border: 1px solid #1e2d45;
    color: #64748b;
  }
  .step-dot.active { background: #3b82f6; border-color: #3b82f6; color: white; }
  .step-dot.done   { background: #10b981; border-color: #10b981; color: white; }
  .step-line { width: 40px; height: 2px; background: #1e2d45; align-self: center; }
  .step-line.done { background: #10b981; }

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
  .question-box {
    background: #0d1117;
    border: 1px solid #1e2d45;
    border-radius: 12px;
    padding: 0.9rem 1rem;
    color: #06b6d4;
    font-size: 0.9rem;
    margin-bottom: 1rem;
    font-weight: 500;
  }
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
  .btn-success {
    background: linear-gradient(135deg, #10b981, #059669);
  }
  .alert { padding: 0.8rem 1rem; border-radius: 10px; font-size: 0.85rem; margin-bottom: 1rem; font-weight: 500; }
  .alert-error   { background: #ef444420; border: 1px solid #ef444430; color: #fc8181; }
  .alert-success { background: #10b98120; border: 1px solid #10b98130; color: #6ee7b7; }
  .link-row { text-align: center; margin-top: 1.5rem; font-size: 0.85rem; color: #64748b; }
  .link-row a { color: #3b82f6; text-decoration: none; font-weight: 600; }
  .link-row a:hover { text-decoration: underline; }
  .success-icon { text-align: center; font-size: 3rem; margin-bottom: 0.5rem; }
</style>
</head>
<body>
<div class="card">
  <div class="logo">🔐</div>
  <h1>Forgot Password</h1>
  <p class="subtitle">Reset your account password</p>

  <!-- Steps Indicator -->
  <?php if ($step !== 'done'): ?>
  <div class="steps">
    <div class="step-dot <?php echo $step >= 1 ? ($step > 1 ? 'done' : 'active') : ''; ?>">1</div>
    <div class="step-line <?php echo $step > 1 ? 'done' : ''; ?>"></div>
    <div class="step-dot <?php echo $step == 2 ? 'active' : ($step == 3 ? 'done' : ''); ?>">2</div>
    <div class="step-line <?php echo $step > 2 ? 'done' : ''; ?>"></div>
    <div class="step-dot <?php echo $step == 3 ? 'active' : ''; ?>">3</div>
  </div>
  <?php endif; ?>

  <?php if ($error): ?>
    <div class="alert alert-error">❌ <?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="success-icon">✅</div>
    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <a href="login.php" class="btn btn-success" style="display:block;text-align:center;text-decoration:none;padding:0.9rem;">
      Go to Login →
    </a>

  <?php elseif ($step == 1): ?>
    <!-- STEP 1: Email -->
    <p style="color:#94a3b8;font-size:0.88rem;margin-bottom:1.2rem;">Enter your registered email address.</p>
    <form method="POST">
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="Enter your registered email" required>
      </div>
      <button type="submit" name="step1" class="btn">Next →</button>
    </form>

  <?php elseif ($step == 2): ?>
    <!-- STEP 2: Security Answer -->
    <p style="color:#94a3b8;font-size:0.88rem;margin-bottom:1rem;">Answer your security question.</p>
    <div class="question-box">❓ <?php echo htmlspecialchars($_SESSION['fp_question']); ?></div>
    <form method="POST">
      <div class="form-group">
        <label>Your Answer</label>
        <input type="text" name="security_answer" placeholder="Enter your answer" required autocomplete="off">
      </div>
      <button type="submit" name="step2" class="btn">Verify →</button>
    </form>

  <?php elseif ($step == 3): ?>
    <!-- STEP 3: New Password -->
    <p style="color:#94a3b8;font-size:0.88rem;margin-bottom:1.2rem;">Set your new password.</p>
    <form method="POST">
      <div class="form-group">
        <label>New Password</label>
        <input type="password" name="new_password" placeholder="Minimum 6 characters" required>
      </div>
      <div class="form-group">
        <label>Confirm New Password</label>
        <input type="password" name="confirm_password" placeholder="Re-enter new password" required>
      </div>
      <button type="submit" name="step3" class="btn">Reset Password →</button>
    </form>
  <?php endif; ?>

  <?php if ($step !== 'done'): ?>
  <div class="link-row">
    Remembered? <a href="login.php">Login here</a>
  </div>
  <?php endif; ?>
</div>
</body>
</html>
