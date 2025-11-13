<?php
session_start();
include('layout/header.php');
include('service/database.php');
?>

<div class="container">
  <h3>Form Login</h3>
  <form method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit" name="login">Login</button>
  </form>
  <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>

  <?php
  if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$user'");
    $data = mysqli_fetch_assoc($result);

    if ($data && password_verify($pass, $data['password'])) {
      $_SESSION['username'] = $user;
      header("Location: dashboard.php");
    } else {
      echo "<p style='color:red;'>Username atau Password salah!</p>";
    }
  }
  ?>
</div>

<?php include('layout/footer.php'); ?>
