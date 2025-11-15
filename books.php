<?php
  session_start();
  // connect to database
  require_once "./functions/database_functions.php";
  $conn = db_connect();
  
  // Get sort order (asc or desc)
  $sort_order = isset($_POST['sort_order']) ? $_POST['sort_order'] : '';
  $sort_order = ($sort_order == 'asc' || $sort_order == 'desc') ? $sort_order : '';
  
  // Build query based on sort field and order
  if(isset($_POST['title'])){
    if($sort_order == 'asc'){
      $query = "SELECT * FROM books ORDER BY book_title ASC";
    } else if($sort_order == 'desc'){
      $query = "SELECT * FROM books ORDER BY book_title DESC";
    } else {
      $query = "SELECT * FROM books ORDER BY book_title ASC";
    }
  } else if(isset($_POST['price'])){
    if($sort_order == 'asc'){
      $query = "SELECT * FROM books ORDER BY book_price ASC";
    } else if($sort_order == 'desc'){
      $query = "SELECT * FROM books ORDER BY book_price DESC";
    } else {
      $query = "SELECT * FROM books ORDER BY book_price ASC";
    }
  } else if(isset($_POST['author'])){
    if($sort_order == 'asc'){
      $query = "SELECT * FROM books ORDER BY book_author ASC";
    } else if($sort_order == 'desc'){
      $query = "SELECT * FROM books ORDER BY book_author DESC";
    } else {
      $query = "SELECT * FROM books ORDER BY book_author ASC";
    }
  } else {
    $query = "SELECT * FROM books";
  }

  $result = mysqli_query($conn, $query);
  $total_books = mysqli_num_rows($result);
  $title = "Full Catalogs of Books";
    require_once "./template/header.php";
?>

<style>
  .books-page-header {
    background: linear-gradient(135deg, #5bc0de 0%, #46b8da 100%);
    color: white;
    padding: 30px;
    text-align: center;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin: 100px 0 30px;
  }
  .books-page-header h1 {
    margin: 0;
    font-size: 32px;
    font-weight: 300;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
  }
  .books-page-header .glyphicon {
    font-size: 48px;
    margin-bottom: 10px;
    opacity: 0.9;
  }
  .books-page-header p {
    margin: 10px 0 0;
    opacity: 0.9;
    font-size: 16px;
  }
  @media (max-width: 768px) {
    .books-page-header {
      margin: 80px 15px 30px;
    }
  }
</style>

<div class="books-page-header">
  <span class="glyphicon glyphicon-book"></span>
  <h1>Full Catalogs of Books</h1>
  <p>Browse our complete collection of books</p>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading">
        <h3 class="panel-title"><span class="glyphicon glyphicon-sort"></span> Sort Books</h3>
      </div>
      <div class="panel-body">
        <form method="post" action="books.php" class="form-inline">
          <div class="form-group" style="margin-right: 20px;">
            <label class="radio-inline" style="margin-right: 15px;">
              <input type="radio" name="sort_order" value="asc" <?php echo (isset($_POST['sort_order']) && $_POST['sort_order'] == 'asc') ? 'checked' : ''; ?>> 
              <strong>Ascending</strong>
            </label>
            <label class="radio-inline">
              <input type="radio" name="sort_order" value="desc" <?php echo (isset($_POST['sort_order']) && $_POST['sort_order'] == 'desc') ? 'checked' : ''; ?>> 
              <strong>Descending</strong>
            </label>
          </div>
          <div class="form-group">
            <button type="submit" class="btn btn-primary" name="title" value="1">
              <span class="glyphicon glyphicon-sort-by-alphabet"></span> Title
            </button>
            <button type="submit" class="btn btn-primary" name="price" value="1">
              <span class="glyphicon glyphicon-usd"></span> Price
            </button>
            <button type="submit" class="btn btn-primary" name="author" value="1">
              <span class="glyphicon glyphicon-user"></span> Author
            </button>
            <a href="books.php" class="btn btn-default">
              <span class="glyphicon glyphicon-refresh"></span> Clear
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php 
  $count = 0;
  if($total_books > 0){
    while($query_row = mysqli_fetch_assoc($result)){ 
      $count++;
      // Start new row for every 4 books (1st, 5th, 9th, etc.)
      if(($count - 1) % 4 == 0){
        echo '<div class="row">';
      }
  ?>
    <div class="col-md-3 col-sm-6" style="margin-bottom: 30px;">
      <div class="thumbnail">
        <a href="book.php?bookisbn=<?php echo $query_row['book_isbn']; ?>">
          <img class="img-responsive" src="./bootstrap/img/<?php echo $query_row['book_image']; ?>" 
               alt="<?php echo htmlspecialchars($query_row['book_title']); ?>" 
               style="height: 300px; width: 100%; object-fit: cover;">
        </a>
        <div class="caption">
          <h4 style="min-height: 50px; margin-top: 10px;">
            <a href="book.php?bookisbn=<?php echo $query_row['book_isbn']; ?>" style="color: #333; text-decoration: none;">
              <?php echo htmlspecialchars($query_row['book_title']); ?>
            </a>
          </h4>
          <p style="color: #666; margin-bottom: 5px;">
            <span class="glyphicon glyphicon-user"></span> 
            <strong>Author:</strong> <?php echo htmlspecialchars($query_row['book_author']); ?>
          </p>
          <p style="margin-top: 10px;">
            <span class="label label-success" style="font-size: 18px; padding: 5px 10px;">
              <span class="glyphicon glyphicon-usd"></span> <?php echo number_format($query_row['book_price'], 2); ?>
            </span>
          </p>
          <p style="margin-top: 15px;">
            <a href="book.php?bookisbn=<?php echo $query_row['book_isbn']; ?>" class="btn btn-primary btn-block" role="button">
              <span class="glyphicon glyphicon-eye-open"></span> View Details
            </a>
          </p>
        </div>
      </div>
    </div>
  <?php 
      // Close row after every 4 books
      if($count % 4 == 0){
        echo '</div>';
      }
    } 
    // Close row if last row is incomplete
    if($count % 4 != 0){
      echo '</div>';
    }
  }
  ?>

<?php
  if($total_books == 0){
    echo '<div class="alert alert-info text-center" style="margin-top: 20px;">
            <h4><span class="glyphicon glyphicon-info-sign"></span> No Books Found</h4>
            <p>There are no books available at the moment.</p>
          </div>';
  }
  if(isset($conn)) { mysqli_close($conn); }
  require_once "./template/footer.php";
?>
