
<?php
	session_start();
	
	require_once "./functions/database_functions.php";
	// print out header here
	$title = "Profile";
	require "./template/header.php";
	// connect database
	if(isset($_SESSION['email'])){
		$customer = getCustomerIdbyEmail($_SESSION['email']);
    ?>
<style>
  .profile-container {
    max-width: 800px;
    margin: 100px auto 50px;
    padding: 0;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    overflow: hidden;
  }
  .profile-header {
    background: linear-gradient(135deg, #5bc0de 0%, #46b8da 100%);
    color: white;
    padding: 30px;
    text-align: center;
  }
  .profile-header h2 {
    margin: 0;
    font-size: 32px;
    font-weight: 300;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
  }
  .profile-header .glyphicon {
    font-size: 48px;
    margin-bottom: 10px;
    opacity: 0.9;
  }
  .profile-body {
    padding: 40px;
  }
  .profile-form .form-group {
    margin-bottom: 25px;
  }
  .profile-form label {
    display: block;
    margin-bottom: 8px;
    color: #555;
    font-weight: 500;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .profile-form .form-control {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 15px;
    transition: border-color 0.3s, box-shadow 0.3s;
  }
  .profile-form .form-control:focus {
    outline: none;
    border-color: #5bc0de;
    box-shadow: 0 0 0 3px rgba(91, 192, 222, 0.1);
  }
  .form-row {
    display: flex;
    gap: 20px;
    margin-bottom: 25px;
  }
  .form-row .form-group {
    flex: 1;
    margin-bottom: 0;
  }
  .profile-actions {
    margin-top: 30px;
    padding-top: 30px;
    border-top: 1px solid #eee;
    text-align: right;
  }
  .profile-actions .btn {
    padding: 12px 30px;
    font-size: 15px;
    font-weight: 500;
    border-radius: 4px;
    transition: all 0.3s;
    margin-left: 10px;
  }
  .btn-cancel {
    background: #f5f5f5;
    color: #333;
    border: 1px solid #ddd;
  }
  .btn-cancel:hover {
    background: #e8e8e8;
    border-color: #bbb;
  }
  .btn-primary {
    background: #5bc0de;
    border-color: #46b8da;
  }
  .btn-primary:hover {
    background: #46b8da;
    border-color: #31b0d5;
    transform: translateY(-1px);
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
  }
  @media (max-width: 768px) {
    .profile-container {
      margin: 80px 15px 30px;
    }
    .profile-body {
      padding: 25px;
    }
    .form-row {
      flex-direction: column;
      gap: 0;
    }
    .profile-actions {
      text-align: center;
    }
    .profile-actions .btn {
      display: block;
      width: 100%;
      margin: 10px 0;
    }
  }
  .info-section {
    background: #f9f9f9;
    padding: 20px;
    border-radius: 4px;
    margin-bottom: 25px;
    border-left: 4px solid #5bc0de;
  }
  .info-section p {
    margin: 0;
    color: #666;
    font-size: 14px;
  }
</style>

<div class="profile-container">
  <div class="profile-header">
    <span class="glyphicon glyphicon-user"></span>
    <h2>My Profile</h2>
    <p style="margin: 10px 0 0; opacity: 0.9; font-size: 16px;">Manage your personal information</p>
  </div>
  
  <div class="profile-body">
    <div class="info-section">
      <p><strong>Note:</strong> Update your profile information and click "Edit" to save changes.</p>
    </div>
    
    <form method="post" action="editProfile.php" class="profile-form">
      <div class="form-group">
        <label for="firstname">First Name</label>
        <input type="text" class="form-control" id="firstname" value="<?php echo htmlspecialchars($customer['firstname']); ?>" name="firstname" required>
      </div>
      
      <div class="form-group">
        <label for="lastname">Last Name</label>
        <input type="text" class="form-control" id="lastname" value="<?php echo htmlspecialchars($customer['lastname']); ?>" name="lastname" required>
      </div>
      
      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" class="form-control" id="email" value="<?php echo htmlspecialchars($customer['email']); ?>" name="email" required>
      </div>

      <div class="form-group">
        <label for="address">Address</label>
        <input type="text" class="form-control" id="address" value="<?php echo htmlspecialchars($customer['address']); ?>" name="address">
      </div>
      
      <div class="form-row">
        <div class="form-group">
          <label for="city">City</label>
          <input type="text" class="form-control" id="city" name="city" value="<?php echo htmlspecialchars($customer['city']); ?>">
        </div>
        <div class="form-group">
          <label for="zipcode">Zip Code</label>
          <input type="text" class="form-control" id="zipcode" name="zipcode" value="<?php echo htmlspecialchars($customer['zipcode']); ?>">
        </div>
      </div>
      
      <div class="profile-actions">
        <button type="reset" class="btn btn-cancel">
          <span class="glyphicon glyphicon-remove"></span> Cancel
        </button>
        <button type="submit" class="btn btn-primary">
          <span class="glyphicon glyphicon-edit"></span> Update Profile
        </button>
      </div>
    </form>
  </div>
</div>

    <?php
	} else {
    ?>
    <div class="container" style="margin-top: 100px; text-align: center; padding: 50px;">
      <div class="alert alert-warning">
        <h3><span class="glyphicon glyphicon-exclamation-sign"></span> Access Denied</h3>
        <p>You must be logged in to view your profile.</p>
        <a href="signin.php" class="btn btn-primary">Sign In</a>
      </div>
    </div>
    <?php
  }
	if(isset($conn)){ mysqli_close($conn); }
	require_once "./template/footer.php";
?>