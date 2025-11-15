<?php
	session_start();
	if((!isset($_SESSION['manager'])  && !isset($_SESSION['expert']))){
		header("Location:index.php");
	}
	$title = "Add new book";
	require "./template/header.php";
	require "./functions/database_functions.php";
	$conn = db_connect();

	if(isset($_POST['add'])){
		$isbn = trim($_POST['isbn']);
		$isbn = mysqli_real_escape_string($conn, $isbn);
		
		$title = trim($_POST['title']);
		$title = mysqli_real_escape_string($conn, $title);

		$author = trim($_POST['author']);
		$author = mysqli_real_escape_string($conn, $author);
		
		$descr = trim($_POST['descr']);
		$descr = mysqli_real_escape_string($conn, $descr);
		
		$price = floatval(trim($_POST['price']));
		$price = mysqli_real_escape_string($conn, $price);
		
		$publisher = trim($_POST['publisher']);
		$publisher = mysqli_real_escape_string($conn, $publisher);
		
		$category = trim($_POST['category']);
		$category = mysqli_real_escape_string($conn, $category);

		// add image
		if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){
			$image = $_FILES['image']['name'];
			$directory_self = str_replace(basename($_SERVER['PHP_SELF']), '', $_SERVER['PHP_SELF']);
			$uploadDirectory = $_SERVER['DOCUMENT_ROOT'] . $directory_self . "bootstrap/img/";
			$uploadDirectory .= $image;
			move_uploaded_file($_FILES['image']['tmp_name'], $uploadDirectory);
		}

		// find publisher and return pubid
		// if publisher is not in db, create new
		$findPub = "SELECT * FROM publisher WHERE publisher_name = '$publisher'";
		$findResult = mysqli_query($conn, $findPub);
		if(mysqli_num_rows($findResult)==0){
			// insert into publisher table and return id
			$insertPub = "INSERT INTO publisher(publisher_name) VALUES ('$publisher')";
			$insertResult = mysqli_query($conn, $insertPub);
			if(!$insertResult){
				echo "Can't add new publisher " . mysqli_error($conn);
				exit;
			}
			$publisherid = mysqli_insert_id($conn);
		} else {
			$row = mysqli_fetch_assoc($findResult);
			$publisherid = $row['publisherid'];
		}
		// find category and return catid
		// if category is not in db, create new
		$findCat = "SELECT * FROM category WHERE category_name = '$category'";
		$findResult = mysqli_query($conn, $findCat);
		if(mysqli_num_rows($findResult)==0){
			// insert into category table and return id
			$insertCat = "INSERT INTO category(category_name) VALUES ('$category')";
			$insertResult = mysqli_query($conn, $insertCat);
			if(!$insertResult){
				echo "Can't add new category " . mysqli_error($conn);
				exit;
			}
			$categoryid = mysqli_insert_id($conn);
		} else {
			$row = mysqli_fetch_assoc($findResult);
			$categoryid = $row['categoryid'];
		}


		$query = "INSERT INTO books VALUES ('" . $isbn . "', '" . $title . "', '" . $author . "', '" . $image . "', '" . $descr . "', '" . $price . "', '" . $publisherid . "', '" . $categoryid . "')";
		$result = mysqli_query($conn, $query);
		if(!$result){
			echo "Can't add new data " . mysqli_error($conn);
			exit;
		} else {
			header("Location: admin_book.php");
		}
	}
?>
<style>
	.add-book-container {
		margin-top: 80px;
		padding: 20px;
		background-color: #f8f9fa;
		min-height: calc(100vh - 200px);
	}
	.add-book-header {
		background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
		color: white;
		padding: 20px;
		border-radius: 8px;
		margin-bottom: 30px;
		box-shadow: 0 4px 6px rgba(0,0,0,0.1);
	}
	.add-book-header h2 {
		margin: 0;
		font-weight: 600;
	}
	.form-container {
		background-color: white;
		border-radius: 8px;
		box-shadow: 0 2px 4px rgba(0,0,0,0.1);
		padding: 30px;
		max-width: 800px;
		margin: 0 auto;
	}
	.form-group {
		margin-bottom: 20px;
	}
	.form-group label {
		font-weight: 600;
		color: #333;
		margin-bottom: 8px;
		display: block;
	}
	.form-control {
		width: 100%;
		padding: 10px 15px;
		border: 1px solid #ddd;
		border-radius: 5px;
		font-size: 14px;
		transition: border-color 0.3s ease;
	}
	.form-control:focus {
		border-color: #667eea;
		outline: none;
		box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
	}
	textarea.form-control {
		resize: vertical;
		min-height: 100px;
	}
	.form-actions {
		margin-top: 30px;
		text-align: center;
	}
	.form-actions .btn {
		padding: 12px 30px;
		font-size: 16px;
		font-weight: 500;
		margin: 0 10px;
		border-radius: 5px;
		transition: all 0.3s ease;
	}
	.form-actions .btn-primary {
		background-color: #667eea;
		border-color: #667eea;
	}
	.form-actions .btn-primary:hover {
		background-color: #5568d3;
		border-color: #5568d3;
		transform: translateY(-2px);
		box-shadow: 0 4px 8px rgba(0,0,0,0.2);
	}
	.form-actions .btn-default {
		background-color: #6c757d;
		border-color: #6c757d;
		color: white;
	}
	.form-actions .btn-default:hover {
		background-color: #5a6268;
		border-color: #5a6268;
		transform: translateY(-2px);
		box-shadow: 0 4px 8px rgba(0,0,0,0.2);
	}
	.back-link {
		margin-bottom: 20px;
	}
	.back-link a {
		color: #667eea;
		text-decoration: none;
		font-weight: 500;
	}
	.back-link a:hover {
		text-decoration: underline;
	}
</style>

<div class="add-book-container">
	<div class="add-book-header">
		<h2><span class="glyphicon glyphicon-plus"></span>&nbsp;Add New Book</h2>
		<p style="margin: 5px 0 0 0; opacity: 0.9;">Fill in the details below to add a new book to the inventory</p>
	</div>
	
	<div class="form-container">
		<div class="back-link">
			<a href="admin_book.php"><span class="glyphicon glyphicon-arrow-left"></span>&nbsp;Back to Book List</a>
		</div>
		
		<form method="post" action="admin_add.php" enctype="multipart/form-data">
			<div class="form-group">
				<label for="isbn">ISBN *</label>
				<input type="text" name="isbn" id="isbn" class="form-control" required placeholder="Enter ISBN">
			</div>
			
			<div class="form-group">
				<label for="title">Title *</label>
				<input type="text" name="title" id="title" class="form-control" required placeholder="Enter book title">
			</div>
			
			<div class="form-group">
				<label for="author">Author *</label>
				<input type="text" name="author" id="author" class="form-control" required placeholder="Enter author name">
			</div>
			
			<div class="form-group">
				<label for="image">Book Image</label>
				<input type="file" name="image" id="image" class="form-control" accept="image/*">
				<small class="text-muted">Upload a book cover image</small>
			</div>
			
			<div class="form-group">
				<label for="descr">Description</label>
				<textarea name="descr" id="descr" class="form-control" rows="5" placeholder="Enter book description"></textarea>
			</div>
			
			<div class="form-group">
				<label for="price">Price *</label>
				<input type="number" name="price" id="price" class="form-control" step="0.01" min="0" required placeholder="0.00">
			</div>
			
			<div class="form-group">
				<label for="publisher">Publisher *</label>
				<input type="text" name="publisher" id="publisher" class="form-control" required placeholder="Enter publisher name">
			</div>
			
			<div class="form-group">
				<label for="category">Category *</label>
				<input type="text" name="category" id="category" class="form-control" required placeholder="Enter category name">
			</div>
			
			<div class="form-actions">
				<input type="submit" name="add" value="Add New Book" class="btn btn-primary">
				<input type="reset" value="Reset" class="btn btn-default">
			</div>
		</form>
	</div>
</div>
<?php
	if(isset($conn)) {mysqli_close($conn);}
	require_once "./template/footer.php";
?>