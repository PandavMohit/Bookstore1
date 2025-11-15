<?php
    if(!isset($_SESSION)) 
    { 
        session_start(); 
    } 
    require_once "./functions/database_functions.php";
    if(isset($_SESSION['email'])){
      $customer = getCustomerIdbyEmail($_SESSION['email']);
      $name=$customer['firstname'];
    }
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php echo $title; ?></title>

    <link href="./bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="./bootstrap/css/bootstrap-theme.min.css" rel="stylesheet">
    <link href="./bootstrap/css/jumbotron.css" rel="stylesheet">
    <link href="./bootstrap/css/custom.css" rel="stylesheet">
    
    <style>
      /* Custom styles for header */
      .navbar-brand {
        font-size: 24px;
        font-weight: bold;
        padding: 15px 15px;
        transition: color 0.3s ease;
      }
      .navbar-brand:hover {
        color: #5bc0de !important;
      }
      .navbar-nav > li > a {
        transition: background-color 0.3s ease, color 0.3s ease;
        padding: 15px 12px;
      }
      .navbar-nav > li > a:hover {
        background-color: rgba(255, 255, 255, 0.1);
        color: #5bc0de !important;
      }
      .navbar-search-form {
        margin-top: 8px;
        margin-left: 20px;
      }
      .navbar-search-form .input-group {
        width: 300px;
      }
      .navbar-search-form .form-control {
        border-radius: 4px 0 0 4px;
      }
      .navbar-search-form .btn {
        border-radius: 0 4px 4px 0;
        border-left: none;
      }
      .user-role-badge {
        color: #9d9d9d;
        padding: 15px 12px;
        display: block;
        font-weight: 500;
      }
      .jumbotron {
        background: url('https://www.econlib.org/wp-content/uploads/2018/02/LF-books-background.png') no-repeat center center;
        background-size: cover;
        height: 400px;
        margin-bottom: 0;
        position: relative;
      }
      .jumbotron::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.4);
      }
      .jumbotron .container {
        position: relative;
        z-index: 1;
      }
      .jumbotron h1 {
        text-align: center;
        margin: 5% auto;
        color: #fff;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        font-weight: bold;
      }
      .jumbotron p {
        text-align: center;
        margin: 2% auto;
        color: #fff;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        font-size: 18px;
      }
      #main {
        margin-top: 20px;
        padding-bottom: 20px;
      }
      @media (max-width: 768px) {
        .navbar-search-form {
          margin-left: 0;
          margin-top: 10px;
        }
        .navbar-search-form .input-group {
          width: 100%;
        }
      }
    </style>
    
  </head>

  <body>

    <nav class="navbar navbar-inverse navbar-fixed-top">
      <div class="container">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <?php 
          // Change navbar brand link for admin users
          $brandLink = (isset($_SESSION['manager']) || isset($_SESSION['expert'])) ? 'admin_book.php' : 'index.php';
          ?>
          <a class="navbar-brand" href="<?php echo $brandLink; ?>">
            <span class="glyphicon glyphicon-book"></span> Bookland
          </a>
        </div>

        <div id="navbar" class="navbar-collapse collapse">
          <?php 
          // Only show search form for regular users and guests
          if(!isset($_SESSION['manager']) && !isset($_SESSION['expert'])){
          ?>
          <form method="post" action="search_book.php" class="navbar-form navbar-left navbar-search-form">
            <div class="input-group">
              <input type="text" class="form-control" placeholder="Search By Keyword" name="text" required>
              <span class="input-group-btn">
                <button type="submit" class="btn btn-primary">
                  <span class="glyphicon glyphicon-search"></span>
                </button>
              </span>
            </div>
          </form>
          <?php } ?>
          
          <ul class="nav navbar-nav navbar-right">
              <?php 
               // Only show regular user links if NOT manager or expert
               if(!isset($_SESSION['manager']) && !isset($_SESSION['expert'])){
              ?>
              <li><a href="publisher_list.php"><span class="glyphicon glyphicon-paperclip"></span>&nbsp; Publishers</a></li>
              <li><a href="category_list.php"><span class="glyphicon glyphicon-list-alt"></span>&nbsp; Categories</a></li>
              <li><a href="books.php"><span class="glyphicon glyphicon-book"></span>&nbsp; Books</a></li>
              <li><a href="cart.php"><span class="glyphicon glyphicon-shopping-cart"></span>&nbsp; My Cart</a></li>
              <?php 
               } 
               
               // Check if manager or expert is logged in
               if(isset($_SESSION['manager']) || isset($_SESSION['expert'])){
                 $userRole = isset($_SESSION['manager']) && $_SESSION['manager']==true ? 'Manager' : 'Expert';
                 echo '<li><a href="admin_dashboard.php"><span class="glyphicon glyphicon-dashboard"></span>&nbsp; Admin Dashboard</a></li>';
                 echo '<li><span class="user-role-badge"><span class="glyphicon glyphicon-user"></span>&nbsp; ' . $userRole . '</span></li>';
                 echo '<li><a href="admin_signout.php"><span class="glyphicon glyphicon-log-out"></span>&nbsp; Logout</a></li>';
               }else if(isset($_SESSION['user'])){
                 echo '<li><a href="profile.php"><span class="glyphicon glyphicon-user"></span>&nbsp; ' . $name . '</a></li>';
                 echo '<li><a href="logout.php"><span class="glyphicon glyphicon-log-out"></span>&nbsp; LogOut</a></li>';
               }else{
                echo '<li><a href="signin.php"><span class="glyphicon glyphicon-log-in"></span>&nbsp; Signin</a></li>';
                echo '<li><a href="signup.php"><span class="glyphicon glyphicon-plus-sign"></span>&nbsp; Sign up</a></li>';
               }
              ?>
            </ul>
        </div>
      </div>
    </nav>
    <?php
      if(isset($title) && $title == "Index") {
    ?>
    <!-- Main jumbotron for a primary marketing message or call to action -->
    <div class="jumbotron">
      <div class="container">
        <h1>WELCOME TO THE BOOKLAND</h1>   
        <p>Here you can find your favourite books and order them online!</p>     
      </div>
    </div>
    <?php } ?>

    <div class="container" id="main">