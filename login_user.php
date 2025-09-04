<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome</title>
  <link rel="stylesheet" href="Assets/login_user.css">
  <link rel="website icon" type="png" href="Assets/logodok.svg">
</head>
<body>
  <div class="container">
    <h2>Please Login</h2>
    <form action="login_userpros.php" method="POST">
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
      </div>
      <button type="submit">Login</button>
      <!-- Button to go to login.php -->
      <button type="submit" id="redirect-button">Jika Anda Admin Login Disini</button>
    </form>
  </div>
  <!-- Add JavaScript here -->
  <script>
    document.getElementById('redirect-button').onclick = function() {
      window.location.href = 'login.php';
    };
  </script>
</body>
</html>
