<?php
	$title = "User SignIn";
	require_once "./template/header.php";
?>

<style>
  .signin-container {
    max-width: 450px;
    margin: 100px auto;
    padding: 0;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    overflow: hidden;
  }
  .signin-header {
    background: linear-gradient(135deg, #5bc0de 0%, #46b8da 100%);
    color: white;
    padding: 30px;
    text-align: center;
  }
  .signin-header .glyphicon {
    font-size: 48px;
    margin-bottom: 10px;
    opacity: 0.9;
  }
  .signin-title {
    margin: 0;
    font-size: 28px;
    font-weight: 300;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
  }
  .signin-body {
    padding: 40px;
  }
  .signin-form input {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 20px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    transition: border-color 0.3s;
  }
  .signin-form input:focus {
    outline: none;
    border-color: #5bc0de;
  }
  .signin-form label {
    display: block;
    margin-bottom: 8px;
    color: #555;
    font-weight: 500;
  }
  .signin-btn {
    width: 100%;
    padding: 12px;
    background: #5bc0de;
    color: white;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s;
  }
  .signin-btn:hover {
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
  .signup-link {
    text-align: center;
    margin-top: 20px;
    color: #666;
  }
  .signup-link a {
    color: #5bc0de;
    text-decoration: none;
  }
  .signup-link a:hover {
    text-decoration: underline;
  }
</style>

<div class="signin-container">
  <div class="signin-header">
    <span class="glyphicon glyphicon-log-in"></span>
    <h2 class="signin-title">Sign In</h2>
  </div>
  
  <div class="signin-body">
    <?php
      $fullurl="http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
      if(strpos($fullurl,"signin=empty")==true){
          echo '<div class="error-message">You did not fill in all the fields.</div>';
      }
      if(strpos($fullurl,"signin=invalidusername")==true){
          echo '<div class="error-message">Username does not exist.</div>';
      }
      if(strpos($fullurl,"signin=invalidpassword")==true){
          echo '<div class="error-message">Password is not correct.</div>';
      }
    ?>
    
    <form class="signin-form" method="post" action="user_verify.php">
    <label for="username">Username</label>
    <input type="text" id="username" placeholder="Enter username" name="username" required>
    
    <label for="password">Password</label>
    <input type="password" id="password" placeholder="Enter password" name="password" required>
    
      <button type="submit" class="signin-btn">Sign In</button>
    </form>
    
    <div class="signup-link">
      Don't have an account? <a href="signup.php">Sign Up</a>
    </div>
  </div>
</div>

<?php
	require_once "./template/footer.php";
?>