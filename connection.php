<?php

	$db=mysqli_connect("localhost","root","",'LBMS');
	/* server name,username,password,database name*/

	if(!$db)
	{
		die("Connection failed: " .mysqli_connect_error());
	}

	/*echo "Connected successfully.";*/	

?>
<?php

$sname= "localhost";
$unmae= "root";
$password = "";

$db_name = "LBMS";

$conn = mysqli_connect($sname, $unmae, $password, $db_name);

if (!$conn) {
	echo "Connection failed!";
}