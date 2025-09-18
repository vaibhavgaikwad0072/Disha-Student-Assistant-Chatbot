<?php
	$StudentName = $_POST['StudentName'];
	$email = $_POST['email'];
	$PhoneNumber=$_POST['PhoneNumber'];
	$username=$_POST['username'];
	$password = $_POST['password'];
	$comformpassword=$_POST['comformpassword'];
	

	// Database connection
	$conn = new mysqli('localhost','root','','resigration');
	if($conn->connect_error){
		echo "$conn->connect_error";
		die("Connection Failed : ". $conn->connect_error);
	} else {
		$stmt = $conn->prepare("insert into registration(StudentName, email, PhoneNumber, username, password, comformpassword) values(?, ?, ?, ?, ?, ?)");
		$stmt->bind_param("sssssi", $StudentName, $email, $PhoneNumber, $username, $password,$comformpasswor ,);
		$execval = $stmt->execute();
		echo $execval;
		echo "Registration successfully...";
		$stmt->close();
		$conn->close();
	}
?>