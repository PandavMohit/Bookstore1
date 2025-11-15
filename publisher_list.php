<?php
	session_start();
	require_once "./functions/database_functions.php";
	$conn = db_connect();

	$query = "SELECT * FROM publisher ORDER BY publisherid";
	$result = mysqli_query($conn, $query);
	if(!$result){
		echo "Can't retrieve data " . mysqli_error($conn);
		exit;
	}
	if(mysqli_num_rows($result) == 0){
		echo "Empty publisher ! Something wrong! check again";
		exit;
	}

	$title = "List Of Publishers";
	require "./template/header.php";
?>
<style>
  .publishers-container {
    max-width: 1200px;
    margin: 100px auto 50px;
    padding: 0 15px;
  }
  .publishers-header {
    background: linear-gradient(135deg, #5bc0de 0%, #46b8da 100%);
    color: white;
    padding: 30px;
    text-align: center;
    border-radius: 8px 8px 0 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 0;
  }
  .publishers-header h1 {
    margin: 0;
    font-size: 32px;
    font-weight: 300;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
  }
  .publishers-header .glyphicon {
    font-size: 48px;
    margin-bottom: 10px;
    opacity: 0.9;
  }
  .publishers-body {
    background: #fff;
    padding: 40px;
    border-radius: 0 0 8px 8px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
  }
  .publisher-panel {
    transition: transform 0.3s, box-shadow 0.3s;
    border: none;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  }
  .publisher-panel:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
  }
  .publisher-panel .panel-heading {
    background: linear-gradient(135deg, #5bc0de 0%, #46b8da 100%) !important;
    border: none;
  }
  .publisher-panel .panel-title {
    color: white;
    font-size: 18px;
    font-weight: 500;
  }
  .view-all-section {
    margin-top: 40px;
    text-align: center;
    padding: 30px;
    background: #f9f9f9;
    border-radius: 8px;
  }
</style>

<div class="publishers-container">
	<div class="publishers-header">
		<span class="glyphicon glyphicon-paperclip"></span>
		<h1>List of Publishers</h1>
		<p style="margin: 10px 0 0; opacity: 0.9; font-size: 16px;">Browse books by publisher</p>
	</div>
	
	<div class="publishers-body">

	<div class="row">
		<?php 
			while($row = mysqli_fetch_assoc($result)){
				$count = 0; 
				$query = "SELECT publisherid FROM books";
				$result2 = mysqli_query($conn, $query);
				if(!$result2){
					echo "Can't retrieve data " . mysqli_error($conn);
					exit;
				}
				while ($pubInBook = mysqli_fetch_assoc($result2)){
					if($pubInBook['publisherid'] == $row['publisherid']){
						$count++;
					}
				}
		?>
		<div class="col-md-4 col-sm-6" style="margin-bottom: 20px;">
			<div class="panel panel-primary publisher-panel">
				<div class="panel-heading">
					<h3 class="panel-title">
						<span class="glyphicon glyphicon-bookmark"></span> <?php echo htmlspecialchars($row['publisher_name']); ?>
					</h3>
				</div>
				<div class="panel-body">
					<p style="font-size: 16px; margin-bottom: 15px;">
						<strong>Books Available:</strong> 
						<span class="badge" style="background: #5bc0de; font-size: 14px; padding: 6px 12px;"><?php echo $count; ?></span>
					</p>
					<a href="bookPerPub.php?pubid=<?php echo $row['publisherid']; ?>" class="btn btn-primary btn-block">
						<span class="glyphicon glyphicon-book"></span> View Books
					</a>
				</div>
			</div>
		</div>
		<?php } ?>
	</div>

		<div class="view-all-section">
			<a href="books.php" class="btn btn-success btn-lg">
				<span class="glyphicon glyphicon-th-list"></span> View All Books
			</a>
		</div>
	</div>
</div>
<?php
	mysqli_close($conn);
	require "./template/footer.php";
?>