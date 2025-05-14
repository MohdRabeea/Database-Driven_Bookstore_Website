<?php
//require("CheckAdminLoggedIn.php");
    if (isset($_POST['update'])){
        $ISPN = $_POST['ISPN'];
        ?>
    <form method="post">
        <p>Update book with ISPN: <?php echo $ISPN; ?></p>
        <label for="ispn">ISPN: </label>
        <input type="text" name="n_ispn">
        <label for=""></label>
        <input type="text">
        <label for=""></label>
        <input type="text">
        <label for=""></label>
        <input type="text">
        <label for=""></label>
        <input type="text">
        <label for=""></label>
        <input type="text">
        <label for=""></label>
        <input type="text">
    </form>
        <?php
    }
?>