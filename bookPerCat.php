<?php
	session_start();
	require_once "./functions/database_functions.php";
	// get pubid
	if(isset($_GET['catid'])){
		$catid = $_GET['catid'];
	} else {
		echo "Wrong query! Check again!";
		exit;
	}

	// connect database
	$conn = db_connect();
	$catName = getCatName($conn, $catid);

	$query = "SELECT book_isbn, book_title, book_image FROM books WHERE categoryid = '$catid'";
	$result = mysqli_query($conn, $query);
	if(!$result){
		echo "Can't retrieve data " . mysqli_error($conn);
		exit;
	}
	if(mysqli_num_rows($result) == 0){
		echo "Empty books ! Please wait until new books coming!";
		exit;
	}

	$title = "Books Per Category";
	require "./template/header.php";
?>
<style>
  .books-category-container {
    max-width: 1200px;
    margin: 100px auto 50px;
    padding: 0 15px;
  }
  .books-category-header {
    background: linear-gradient(135deg, #5bc0de 0%, #46b8da 100%);
    color: white;
    padding: 30px;
    text-align: center;
    border-radius: 8px 8px 0 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 0;
  }
  .books-category-header h2 {
    margin: 0;
    font-size: 32px;
    font-weight: 300;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
  }
  .books-category-body {
    background: #fff;
    padding: 40px;
    border-radius: 0 0 8px 8px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
  }
  .book-category-item {
    display: flex;
    padding: 20px;
    margin-bottom: 20px;
    border: 1px solid #eee;
    border-radius: 8px;
    transition: all 0.3s;
    background: #fff;
  }
  .book-category-item:hover {
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transform: translateX(5px);
  }
  .book-category-item img {
    border-radius: 4px;
    margin-right: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  }
  .book-category-info {
    flex: 1;
  }
  .book-category-info h4 {
    color: #333;
    margin-bottom: 15px;
    font-size: 20px;
  }
  @media (max-width: 768px) {
    .books-category-container {
      margin: 80px 15px 30px;
    }
    .books-category-body {
      padding: 25px;
    }
    .book-category-item {
      flex-direction: column;
    }
    .book-category-item img {
      margin-right: 0;
      margin-bottom: 15px;
      width: 100%;
    }
  }
</style>

<div class="books-category-container">
  <div class="books-category-header">
    <span class="glyphicon glyphicon-tag"></span>
    <h2><?php echo htmlspecialchars($catName); ?></h2>
    <p style="margin: 10px 0 0; opacity: 0.9; font-size: 16px;">
      <a href="category_list.php" style="color: white; text-decoration: underline;">Categories</a> > <?php echo htmlspecialchars($catName); ?>
    </p>
  </div>
  
  <div class="books-category-body">
    <?php while($row = mysqli_fetch_assoc($result)){ ?>
    <div class="book-category-item">
      <div>
        <img class="img-responsive img-thumbnail" src="./bootstrap/img/<?php echo htmlspecialchars($row['book_image']);?>" alt="<?php echo htmlspecialchars($row['book_title']);?>" style="width: 120px; height: auto;">
      </div>
      <div class="book-category-info">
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