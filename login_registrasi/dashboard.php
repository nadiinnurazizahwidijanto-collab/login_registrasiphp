<?php
session_start();
include('layout/header.php');

if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}
?>

<div class="container">
  <h2>Selamat Datang, <?php echo $_SESSION['username']; ?>!</h2>
  <p>Anda berhasil login ke dashboard.</p>
  <a href="logout.php"><button>Logout</button></a>
</div>

<?php include('layout/footer.php'); ?>
