<?php
	session_start();

	require_once "./functions/database_functions.php";
	// print out header here
	$title = "Edit Profile";
	require "./template/header.php";
	// connect database
	$conn = db_connect();

		$firstname = trim($_POST['firstname']);
		$firstname = mysqli_real_escape_string($conn, $firstname);
		
		$lastname = trim($_POST['lastname']);
        $lastname = mysqli_real_escape_string($conn, $lastname);
        
		$email = trim($_POST['email']);
		$email = mysqli_real_escape_string($conn, $email);
	
		
		$address = trim(trim($_POST['address']));
		$address = mysqli_real_escape_string($conn, $address);
		
		$city = trim($_POST['city']);
        $city = mysqli_real_escape_string($conn, $city);
        
		$zipcode = trim($_POST['zipcode']);
		$zipcode = mysqli_real_escape_string($conn, $zipcode);

	
	$customer = getCustomerIdbyEmail($_SESSION['email']);
    $id=$customer['id'];
	$query="UPDATE customers set 
	firstname='$firstname', lastname='$lastname' , address='$address', city='$city', zipcode='$zipcode' ,email='$email'  where id='$id'
	";
   mysqli_query($conn, $query);

    
?>
<style>
  .success-container {
    max-width: 600px;
    margin: 100px auto;
    padding: 40px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    text-align: center;
  }
  .success-icon {
    font-size: 64px;
    color: #5cb85c;
    margin-bottom: 20px;
  }
  .success-message {
    color: #5cb85c;
    font-size: 24px;
    font-weight: 300;
    margin-bottom: 20px;
  }
  .success-info {
    color: #666;
    font-size: 14px;
    margin-top: 20px;
  }
</style>

<div class="success-container">
  <span class="glyphicon glyphicon-ok-circle success-icon"></span>
  <p class="success-message">Your Profile has been updated successfully!</p>
  <p class="success-info">You will be redirected to the homepage in a few seconds...</p>
  <div class="progress" style="margin-top: 30px;">
    <div class="progress-bar progress-bar-success progress-bar-striped active" role="progressbar" style="width: 100%"></div>
  </div>
</div>

<script>
  window.setTimeout(function(){
    window.location.href = "index.php";
  }, 3000);
</script>

<?php
	if(isset($conn)){
		mysqli_close($conn);
	}
	require_once "./template/footer.php";
?>