<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>University Login Portal</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-color: #4B0082; /* Purple */
      --accent-color: #FFD700;  /* Gold */
      --background-gradient: linear-gradient(to right, #4B0082, #7B1FA2);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }

    body {
      background: var(--background-gradient);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      animation: fadeIn 1.5s ease-in-out;
    }

    .login-wrapper {
      background: rgba(255, 255, 255, 0.07);
      backdrop-filter: blur(15px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 16px;
      padding: 3rem 2.5rem;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 420px;
      animation: slideIn 1s ease-out;
      text-align: center;
    }

    .logo {
      width: 80px;
      height: 80px;
      margin-bottom: 1.2rem;
      border-radius: 50%;
      object-fit: contain;
      box-shadow: 0 0 10px rgba(255, 255, 255, 0.2);
    }

    .login-wrapper h2 {
      color: #fff;
      margin-bottom: 2rem;
      font-weight: 600;
      font-size: 1.8rem;
    }

    .form-group {
      margin-bottom: 1.5rem;
      text-align: left;
    }

    .form-group label {
      color: #fff;
      font-size: 0.95rem;
      display: block;
      margin-bottom: 0.4rem;
    }

    .form-group input {
      width: 100%;
      padding: 0.8rem 1rem;
      border: none;
      border-radius: 10px;
      background-color: rgba(255, 255, 255, 0.9);
      font-size: 1rem;
    }

    .form-group input:focus {
      outline: none;
      box-shadow: 0 0 0 2px var(--accent-color);
    }

    .btn-login {
      width: 100%;
      padding: 0.9rem;
      background-color: var(--accent-color);
      border: none;
      border-radius: 10px;
      color: var(--primary-color);
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .btn-login:hover {
      background-color: #e6c200;
    }

    .footer-text {
      text-align: center;
      color: #ddd;
      margin-top: 1rem;
      font-size: 0.9rem;
    }

    .footer-text a {
      color: #FFD700;
      text-decoration: none;
      font-weight: 500;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes slideIn {
      from {
        transform: translateY(30px);
        opacity: 0;
      }
      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    @media (max-width: 480px) {
      .login-wrapper {
        padding: 2rem 1.5rem;
      }
    }
  </style>
</head>
<body>

  <div class="login-wrapper">
   
    <h2>Admin Login</h2>
    <form method="post" action="/auth">
      <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
      <div class="form-group">
        <label for="username">Email or ID</label>
        <input type="text" id="username" name="email" placeholder="Enter your email or ID" required>
        <?php if(isset($validation)): ?>
          <div class="error-message">
            <?= $validation->getError('email') ?>
          </div>
        <?php endif; ?>

      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>
        <?php if(isset($validation)): ?>
          <div class="error-message">
            <?= $validation->getError('password') ?>
          </div>
        <?php endif; ?>
      </div>

      <button type="submit" class="btn-login">Login</button>
    </form>

    <div class="footer-text">
      Forgot password? <a href="#">Recover</a><br/>
      Don't have an account? <a href="register.php">Register here</a>
    </div>
  </div>

</body>
</html>
