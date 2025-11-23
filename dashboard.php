<?php
session_start();
if(!isset($_SESSION['id'])){
    header("location: signin.php");
    exit;
}
?>

<h1>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></h1>
<p>This is your dashboard. You can integrate your CRUD here.</p>
<a href="logout.php">Logout</a>
