<?php include('layout/header.php'); ?>
<?php include('service/database.php'); ?>

<div class="container">
  <h3>Form Registrasi</h3>
  <form method="POST">
    <input type="text" name="username" placeholder="Masukkan Username" required><br>
    <input type="password" name="password" placeholder="Masukkan Password" required><br>
    <button type="submit" name="register">Daftar</button>
  </form>
  <p>Sudah punya akun? <a href="login.php">Login</a></p>

  <?php
  if (isset($_POST['register'])) {
    $user = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, password) VALUES ('$user', '$pass')";
    if (mysqli_query($conn, $query)) {
      echo "<p style='color:green;'>Registrasi berhasil! Silakan login.</p>";
    } else {
      echo "<p style='color:red;'>Gagal registrasi.</p>";
    }
  }
  ?>
</div>

<?php include('layout/footer.php'); ?>
