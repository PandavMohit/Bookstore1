<?php
  $text = trim($_POST['text']);
  require_once "./functions/database_functions.php";
  $conn = db_connect();
  $query = "SELECT * FROM books join publisher on books.publisherid=publisher.publisherid where book_isbn like'%$text%' or book_author like '%$text%' or book_title like '%$text%' or publisher_name like  '%$text%' ";
  $result = mysqli_query($conn, $query);
  $title = "Search Results";
  require_once "./template/header.php";
  
  $num_rows = mysqli_num_rows($result);
?>
<style>
  .search-container {
    max-width: 1200px;
    margin: 100px auto 50px;
    padding: 0 15px;
  }
  .search-header {
    background: linear-gradient(135deg, #5bc0de 0%, #46b8da 100%);
    color: white;
    padding: 30px;
    text-align: center;
    border-radius: 8px 8px 0 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 0;
  }
  .search-header h2 {
    margin: 0;
    font-size: 32px;
    font-weight: 300;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
  }
  .search-body {
    background: #fff;
    padding: 40px;
    border-radius: 0 0 8px 8px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
  }
  .search-results-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 30px;
    margin-top: 30px;
  }
  .search-book-card {
    text-align: center;
    transition: transform 0.3s;
  }
  .search-book-card:hover {
    transform: translateY(-5px);
  }
  .search-book-card img {
    border-radius: 8px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    margin-bottom: 15px;
    transition: box-shadow 0.3s;
  }
  .search-book-card:hover img {
    box-shadow: 0 5px 20px rgba(0,0,0,0.3);
  }
  .search-book-card a {
    text-decoration: none;
    color: #333;
  }
  @media (max-width: 768px) {
    .search-container {
      margin: 80px 15px 30px;
    }
    .search-body {
      padding: 25px;
    }
    .search-results-grid {
      grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
      gap: 20px;
    }
  }
</style>

<div class="search-container">
  <div class="search-header">
    <span class="glyphicon glyphicon-search"></span>
    <h2>Search Results</h2>
    <?php if($num_rows > 0){ ?>
      <p style="margin: 10px 0 0; opacity: 0.9; font-size: 16px;"><?php echo $num_rows; ?> book(s) found</p>
    <?php } ?>
  </div>
  
  <div class="search-body">
    <?php if($num_rows == 0){ ?>
      <div class="alert alert-warning" style="text-align: center; padding: 40px;">
        <span class="glyphicon glyphicon-exclamation-sign" style="font-size: 48px; display: block; margin-bottom: 15px;"></span>
        <h4>No books found</h4>
        <p>Please try a different search term.</p>
        <a href="books.php" class="btn btn-primary" style="margin-top: 15px;">
          <span class="glyphicon glyphicon-book"></span> Browse All Books
        </a>
      </div>
    <?php } else { ?>
      <div class="search-results-grid">
        <?php while($query_row = mysqli_fetch_assoc($result)){ ?>
          <div class="search-book-card">
            <a href="book.php?bookisbn=<?php echo $query_row['book_isbn']; ?>">
              <img class="img-responsive" src="./bootstrap/img/<?php echo htmlspecialchars($query_row['book_image']); ?>" alt="<?php echo htmlspecialchars($query_row['book_title']); ?>" style="width: 100%; height: auto;">
            </a>
          </div>
        <?php } ?>
      </div>
    <?php } ?>
  </div>
</div>
<?php
  if(isset($conn)) { mysqli_close($conn); }
  require_once "./template/footer.php";
?>