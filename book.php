<?php
  session_start();
  $book_isbn = $_GET['bookisbn'];
  // connec to database
  require_once "./functions/database_functions.php";
  $conn = db_connect();

  $query = "SELECT * FROM books WHERE book_isbn = '$book_isbn'";
  $result = mysqli_query($conn, $query);
  if(!$result){
    echo "Can't retrieve data " . mysqli_error($conn);
    exit;
  }

  $row = mysqli_fetch_assoc($result);
  if(!$row){
    echo "Empty book";
    exit;
  }

  $title = $row['book_title'];
  require "./template/header.php";
?>
<style>
  .book-detail-container {
    max-width: 1200px;
    margin: 100px auto 50px;
    padding: 0 15px;
  }
  .book-breadcrumb {
    margin-bottom: 30px;
    padding: 10px 0;
  }
  .book-breadcrumb a {
    color: #5bc0de;
    text-decoration: none;
  }
  .book-breadcrumb a:hover {
    text-decoration: underline;
  }
  .book-detail-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    overflow: hidden;
    margin-bottom: 30px;
  }
  .book-detail-body {
    padding: 40px;
  }
  .book-image-container {
    text-align: center;
    margin-bottom: 30px;
  }
  .book-image-container img {
    border-radius: 8px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    max-width: 100%;
    height: auto;
  }
  .book-info h2 {
    color: #333;
    margin-bottom: 20px;
    font-size: 32px;
    font-weight: 300;
    border-bottom: 3px solid #5bc0de;
    padding-bottom: 15px;
  }
  .book-description {
    margin-bottom: 30px;
  }
  .book-description h4 {
    color: #5bc0de;
    margin-bottom: 15px;
    font-size: 20px;
    font-weight: 500;
  }
  .book-description p {
    color: #666;
    line-height: 1.8;
    font-size: 15px;
  }
  .book-details {
    margin-bottom: 30px;
  }
  .book-details h4 {
    color: #5bc0de;
    margin-bottom: 20px;
    font-size: 20px;
    font-weight: 500;
  }
  .book-details-table {
    width: 100%;
  }
  .book-details-table td {
    padding: 12px;
    border-bottom: 1px solid #eee;
  }
  .book-details-table td:first-child {
    font-weight: 600;
    color: #555;
    width: 150px;
    text-transform: uppercase;
    font-size: 13px;
    letter-spacing: 0.5px;
  }
  .book-details-table td:last-child {
    color: #333;
  }
  .book-price {
    font-size: 24px;
    color: #5bc0de;
    font-weight: bold;
  }
  .book-actions {
    margin-top: 30px;
    padding-top: 30px;
    border-top: 2px solid #eee;
  }
  .book-actions .btn {
    padding: 15px 40px;
    font-size: 16px;
    font-weight: 500;
    border-radius: 4px;
  }
  @media (max-width: 768px) {
    .book-detail-container {
      margin: 80px 15px 30px;
    }
    .book-detail-body {
      padding: 25px;
    }
    .book-info h2 {
      font-size: 24px;
    }
  }
</style>

<div class="book-detail-container">
  <div class="book-breadcrumb">
    <p class="lead" style="margin: 0;"><a href="books.php"><span class="glyphicon glyphicon-book"></span> Books</a> > <?php echo htmlspecialchars($row['book_title']); ?></p>
  </div>
  
  <div class="book-detail-card">
    <div class="book-detail-body">
      <div class="row">
        <div class="col-md-4">
          <div class="book-image-container">
            <img class="img-responsive" src="./bootstrap/img/<?php echo htmlspecialchars($row['book_image']); ?>" alt="<?php echo htmlspecialchars($row['book_title']); ?>">
          </div>
        </div>
        <div class="col-md-8">
          <div class="book-info">
            <h2><?php echo htmlspecialchars($row['book_title']); ?></h2>
            
            <div class="book-description">
              <h4><span class="glyphicon glyphicon-file"></span> Description</h4>
              <p><?php echo htmlspecialchars($row['book_descr']); ?></p>
            </div>
            
            <div class="book-details">
              <h4><span class="glyphicon glyphicon-info-sign"></span> Details</h4>
              <table class="book-details-table">
                <?php foreach($row as $key => $value){
                  if($key == "book_descr" || $key == "book_image" || $key == "publisherid" || $key == "book_title" || $key == "categoryid"){
                    continue;
                  }
                  switch($key){
                    case "book_isbn":
                      $key = "ISBN";
                      break;
                    case "book_author":
                      $key = "Author";
                      break;
                    case "book_price":
                      $key = "Price";
                      $value = "$" . number_format($value, 2);
                      break;
                  }
                ?>
                <tr>
                  <td><?php echo $key; ?></td>
                  <td class="<?php echo ($key == "Price") ? "book-price" : ""; ?>"><?php echo htmlspecialchars($value); ?></td>
                </tr>
                <?php 
                  } 
                  if(isset($conn)) {mysqli_close($conn); }
                ?>
              </table>
            </div>
            
            <div class="book-actions">
              <form method="post" action="cart.php">
                <input type="hidden" name="bookisbn" value="<?php echo htmlspecialchars($book_isbn);?>">
                <button type="submit" name="cart" class="btn btn-primary btn-lg">
                  <span class="glyphicon glyphicon-shopping-cart"></span> Add to Cart
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php
  require "./template/footer.php";
?>