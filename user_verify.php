<?php
	session_start();
	require_once "./functions/database_functions.php";
	$conn = db_connect();

	$name = trim($_POST['username']);
	$pass = trim($_POST['password']);

	if(empty($name) || empty($pass)){
		header("Location: signin.php?signin=empty");
		exit();
	}else{ 
		//check if it is manager
		$query = "SELECT name,pass from manager";
		$result = mysqli_query($conn, $query);
		if($result && mysqli_num_rows($result) > 0){
			$row = mysqli_fetch_assoc($result);
			if($name == $row['name'] && $pass == $row['pass'] ){
				$_SESSION['manager'] = true;
				unset($_SESSION['expert']);
				unset($_SESSION['user']);
				unset($_SESSION['email']);
				header("Location: admin_dashboard.php");
				exit();
			}
		}
		
		//check if it is expert
		$query = "SELECT name,pass from expert";
		$result = mysqli_query($conn, $query);
		if($result && mysqli_num_rows($result) > 0){
			$row = mysqli_fetch_assoc($result);
			if($name == $row['name'] && $pass == $row['pass'] ){
				$_SESSION['expert'] = true;
				unset($_SESSION['manager']);
				unset($_SESSION['user']);
				unset($_SESSION['email']);
				header("Location: admin_dashboard.php");
				exit();
			}
		}
		
		//check if it is customer
		$name = mysqli_real_escape_string($conn, $name);
		$pass = mysqli_real_escape_string($conn, $pass);

		$query = "SELECT email,password from customers";
		$result = mysqli_query($conn, $query);
		if($result && mysqli_num_rows($result) > 0){
			while($row = mysqli_fetch_assoc($result)){
				if($name == $row['email'] && $pass == $row['password'] ){ 
					$_SESSION['user'] = true;	
					$_SESSION['email'] = $name;
					unset($_SESSION['manager']);
					unset($_SESSION['expert']);
					header("Location: index.php");
					exit();
				}
			}
		}
		
		// If we get here, login failed
		header("Location: signin.php?signin=invalidusername");
		exit();
	}

	if(isset($conn)) {mysqli_close($conn);}
	
?>