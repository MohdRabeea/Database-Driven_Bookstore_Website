<link rel="stylesheet" href="style.css">




<div class="book-container">

<?php
    session_start();
    if(isset($_POST['btn2'])){
        header('location:Home.php');
        exit();
    } else {
    if(isset($_POST['btn'])){
        if (isset($_POST['period'])){
            date_default_timezone_set('Asia/Bahrain');
            $returnOn = 0;
            $dueOn = 0;
            $dueDate = $_POST['period'];
            if ($dueDate === "oneWeek"){
                $dueOn = time() + (7 * 24 * 60 * 60);
            } elseif ($dueDate === "oneMonth"){
                $dueOn = time() + (30 * 24 * 60 * 60);
            } else {
                $dueOn = time() + (180 * 24 * 60 * 60);
            }
        } else {
            echo "You didn't specify the duration of borrowing ";
            echo "<span><a href='book.php?ISBN=".$_SESSION['ISBN']."&num=".$_SESSION['num']."'>Return the book page</a><br></span>";
            exit();
        }
        $dueOnFormatted = date('Y-m-d H:i:s', $dueOn);

        if (isset($_SESSION['CPR']) && isset($_SESSION['first_name']) && isset($_SESSION['last_name'])) {
            $userCPR = $_SESSION['CPR'];
            $Fname = $_SESSION['first_name'];
            $Lname = $_SESSION['last_name'];   

            if(isset($_SESSION['ISBN']) && !empty($_SESSION['ISBN'])){
                $ISBN = $_SESSION['ISBN'];
            }
            else {
                echo "<a href='Home.php'>No Book has been borrowed. Please back to Home page and choose book from there</a>";
            } 
        } else{
                $userName = 'Guest';
        }
    } else {
        echo "<a href='Home.php'>Please Select Book first from the home page .. Click Here</a>";

    }
}
try{
    require('connection.php');
    if(!empty($userCPR) && empty($userName)){
        $db->beginTransaction();
        
        $sql = "INSERT INTO borrow(borrow_id,CPR,ISBN,borrowed_on,due_date,returned,returned_on,late_fee,late_fee_applied) 
        VALUES (NULL,'$userCPR','$ISBN',NOW(),'$dueOnFormatted',0,$returnOn,NULL,NULL)";
        
        $result = $db->exec($sql);

        if($result > 0){
            echo "<h1>Successful Borrow</h1>";
            $sql = "UPDATE books SET qty = 0 WHERE ISBN =:ISBN";
            $stmt = $db->prepare($sql);
            $stmt->bindParam(':ISBN',$ISBN);
            $stmt->execute();
        }
        $db->commit();
        echo "<a href='Home.php' class:'button'>Back to Home Page</a><br>";
        echo "<a href='profile.php' class:'button'>See your borrowed Books</a>";
    }
}
catch(PDOException $e){
    $db->rollBack();
    die("Error :".$e->getMessage());
}

?>
</div>