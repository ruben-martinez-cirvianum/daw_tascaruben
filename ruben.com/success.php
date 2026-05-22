<?php

session_start();

if(!isset($_SESSION['user'])){

    header("Location:index.php");
}

?>

<h1>

Benvingut <?php echo $_SESSION['user']; ?>

</h1>

<a href="logout.php">

Logout

</a>
