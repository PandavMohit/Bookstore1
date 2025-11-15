<?php
	session_start();
	require_once "./functions/database_functions.php";
	// get pubid
	if(isset($_GET['pubid'])){
		$pubid = $_GET['pubid'];
	} else {
		echo "Wrong query! Check again!";
		exit;
	}

	// connect database
	$conn = db_connect();
	$pubName = getPubName($conn, $pubid);

	$query = "SELECT book_isbn, book_title, book_image FROM books WHERE publisherid = '$pubid'";
	$result = mysqli_query($conn, $query);
	if(!$result){
		echo "Can't retrieve data " . mysqli_error($conn);
		exit;
	}
	if(mysqli_num_rows($result) == 0){
		echo "Empty books ! Please wait until new books coming!";
		exit;
	}

	$title = "Books Per Publisher";
	require "./template/header.php";
?>
<style>
  .books-publisher-container {
    max-width: 1200px;
    margin: 100px auto 50px;
    padding: 0 15px;
  }
  .books-publisher-header {
    background: linear-gradient(135deg, #5bc0de 0%, #46b8da 100%);
    color: white;
    padding: 30px;
    text-align: center;
    border-radius: 8px 8px 0 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 0;
  }
  .books-publisher-header h2 {
    margin: 0;
    font-size: 32px;
    font-weight: 300;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
  }
  .books-publisher-body {
    background: #fff;
    padding: 40px;
    border-radius: 0 0 8px 8px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
  }
  .book-publisher-item {
    display: flex;
    padding: 20px;
    margin-bottom: 20px;
    border: 1px solid #eee;
    border-radius: 8px;
    transition: all 0.3s;
    background: #fff;
  }
  .book-publisher-item:hover {
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transform: translateX(5px);
  }
  .book-publisher-item img {
    border-radius: 4px;
    margin-right: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  }
  .book-publisher-info {
    flex: 1;
  }
  .book-publisher-info h4 {
    color: #333;
    margin-bottom: 15px;
    font-size: 20px;
  }
  @media (max-width: 768px) {
    .books-publisher-container {
      margin: 80px 15px 30px;
    }
    .books-publisher-body {
      padding: 25px;
    }
    .book-publisher-item {
      flex-direction: column;
    }
    .book-publisher-item img {
      margin-right: 0;
      margin-bottom: 15px;
      width: 100%;
    }
  }
</style>

<div class="books-publisher-container">
  <div class="books-publisher-header">
    <span class="glyphicon glyphicon-bookmark"></span>
    <h2><?php echo htmlspecialchars($pubName); ?></h2>
    <p style="margin: 10px 0 0; opacity: 0.9; font-size: 16px;">
      <a href="publisher_list.php" style="color: white; text-decoration: underline;">Publishers</a> > <?php echo htmlspecialchars($pubName); ?>
    </p>
  </div>
  
  <div class="books-publisher-body">
    <?php while($row = mysqli_fetch_assoc($result)){ ?>
    <div class="book-publisher-item">
      <div>
        <img class="img-responsive img-thumbnail" src="./bootstrap/img/<?php echo htmlspecialchars($row['book_image']);?>" alt="<?php echo htmlspecialchars($row['book_title']);?>" style="width: 120px; height: auto;">
      </div>
      <div class="book-publisher-info">
        <h4><?php echo htmlspecialchars($row['book_title']);?></h4>
        <a href="book.php?bookisbn=<?php echo $row['book_isbn'];?>" class="btn btn-primary">
          <span class="glyphicon glyphicon-eye-open"></span> Get Details
        </a>
      </div>
    </div>
    <?php } ?>
  </div>
</div>
<?php
	if(isset($conn)) { mysqli_close($conn);}
	require "./template/footer.php";
?>