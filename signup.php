<?php
	$title = "User SignUp";
	require_once "./template/header.php";
?>

<style>
  .signup-container {
    max-width: 600px;
    margin: 80px auto;
    padding: 0;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    overflow: hidden;
  }
  .signup-header {
    background: linear-gradient(135deg, #5bc0de 0%, #46b8da 100%);
    color: white;
    padding: 30px;
    text-align: center;
  }
  .signup-header .glyphicon {
    font-size: 48px;
    margin-bottom: 10px;
    opacity: 0.9;
  }
  .signup-title {
    margin: 0;
    font-size: 28px;
    font-weight: 300;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
  }
  .signup-body {
    padding: 40px;
  }
  .signup-form input {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 20px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    transition: border-color 0.3s;
    box-sizing: border-box;
  }
  .signup-form input:focus {
    outline: none;
    border-color: #5bc0de;
  }
  .signup-form label {
    display: block;
    margin-bottom: 8px;
    color: #555;
    font-weight: 500;
  }
  .form-row {
    display: flex;
    gap: 15px;
  }
  .form-row .form-group {
    flex: 1;
  }
  .signup-btn {
    width: 100%;
    padding: 12px;
    background: #5bc0de;
    color: white;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s;
    margin-top: 10px;
  }
  .signup-btn:hover {
    background: #46b8da;
  }
  .error-message {
    background: #f8d7da;
    color: #721c24;
    padding: 12px;
    border-radius: 4px;
    margin-bottom: 20px;
    border-left: 4px solid #dc3545;
  }
  .signin-link {
    text-align: center;
    margin-top: 20px;
    color: #666;
  }
  .signin-link a {
    color: #5bc0de;
    text-decoration: none;
  }
  .signin-link a:hover {
    text-decoration: underline;
  }
  .form-hint {
    font-size: 12px;
    color: #999;
    margin-top: -15px;
    margin-bottom: 15px;
  }
  @media (max-width: 768px) {
    .form-row {
      flex-direction: column;
      gap: 0;
    }
    .signup-container {
      margin: 60px 20px;
      padding: 30px 20px;
    }
  }
</style>

<div class="signup-container">
  <div class="signup-header">
    <span class="glyphicon glyphicon-user"></span>
    <h2 class="signup-title">Create Account</h2>
  </div>
  
  <div class="signup-body">
    <?php
      $fullurl="http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
      if(strpos($fullurl,"signup=empty")==true){
          echo '<div class="error-message">You did not fill in all the fields.</div>';
      }
      if(strpos($fullurl,"signup=invalidemail")==true){
          echo '<div class="error-message">You did not enter a valid email address.</div>';
      }
    ?>
    
    <form class="signup-form" method="post" action="user_signup.php">
    <div class="form-row">
      <div class="form-group">
        <label for="firstname">First Name</label>
        <input type="text" id="firstname" placeholder="Enter first name" name="firstname" required>
      </div>
      <div class="form-group">
        <label for="lastname">Last Name</label>
        <input type="text" id="lastname" placeholder="Enter last name" name="lastname" required>
      </div>
    </div>
    
    <label for="email">Email Address</label>
    <input type="email" id="email" placeholder="Enter email address" name="email" required>
    <div class="form-hint">We'll never share your email with anyone else.</div>
    
    <label for="password">Password</label>
    <input type="password" id="password" placeholder="Enter password" name="password" required>
    
    <label for="address">Address</label>
    <input type="text" id="address" placeholder="1234 Main St" name="address" required>
    
    <div class="form-row">
      <div class="form-group">
        <label for="city">City</label>
        <input type="text" id="city" placeholder="Enter city" name="city" required>
      </div>
      <div class="form-group">
        <label for="zipcode">Zip Code</label>
        <input type="text" id="zipcode" placeholder="Enter zip code" name="zipcode" required>
      </div>
    </div>
    
      <button type="submit" class="signup-btn">Create Account</button>
    </form>
    
    <div class="signin-link">
      Already have an account? <a href="signin.php">Sign In</a>
    </div>
  </div>
</div>

<?php
	require_once "./template/footer.php";
?>