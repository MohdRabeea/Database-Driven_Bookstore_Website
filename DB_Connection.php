<?php
try{
$db = new PDO('mysql:host=localhost;dbname=BookStore;charset=utf8', 'root', '');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

	//Your Code Here
	…
	// and now we're done; close it
	$db = null;
}
catch(PDOException $ex) {
    echo "Error occured!";  //user friendly message
    die ($ex->getMessage());
}

?>

