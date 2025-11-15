<?php
	session_start();
	if((!isset($_SESSION['manager']) && !isset($_SESSION['expert']))){
		header("Location:index.php");
	}
	$title = "Admin Dashboard";
	require_once "./template/header.php";
	require_once "./functions/database_functions.php";
	$conn = db_connect();
	
	// Get statistics
	$totalBooks = mysqli_query($conn, "SELECT COUNT(*) as count FROM books");
	$booksCount = mysqli_fetch_assoc($totalBooks)['count'];
	
	$totalCustomers = mysqli_query($conn, "SELECT COUNT(*) as count FROM customers");
	$customersCount = mysqli_fetch_assoc($totalCustomers)['count'];
	
	$totalOrders = mysqli_query($conn, "SELECT COUNT(*) as count FROM cart");
	$ordersCount = mysqli_fetch_assoc($totalOrders)['count'];
	
	// Get pending orders
	$checkColumn = "SHOW COLUMNS FROM cart LIKE 'status'";
	$columnCheck = mysqli_query($conn, $checkColumn);
	$hasStatusColumn = (mysqli_num_rows($columnCheck) > 0);
	
	if($hasStatusColumn){
		$pendingOrders = mysqli_query($conn, "SELECT COUNT(*) as count FROM cart WHERE status = 'pending' OR status IS NULL");
		$pendingCount = mysqli_fetch_assoc($pendingOrders)['count'];
		
		$confirmedOrders = mysqli_query($conn, "SELECT COUNT(*) as count FROM cart WHERE status = 'confirmed'");
		$confirmedCount = mysqli_fetch_assoc($confirmedOrders)['count'];
	} else {
		$pendingCount = $ordersCount;
		$confirmedCount = 0;
	}
	
	// Get total revenue
	$revenueQuery = "SELECT SUM(books.book_price * cartitems.quantity) as total 
					 FROM cartitems 
					 JOIN books ON cartitems.productid = books.book_isbn 
					 JOIN cart ON cartitems.cartid = cart.id";
	if($hasStatusColumn){
		$revenueQuery .= " WHERE cart.status = 'confirmed'";
	}
	$revenueResult = mysqli_query($conn, $revenueQuery);
	$revenue = mysqli_fetch_assoc($revenueResult);
	$totalRevenue = $revenue['total'] ? number_format($revenue['total'], 2) : '0.00';
	
	// Get total categories and publishers
	$totalCategories = mysqli_query($conn, "SELECT COUNT(*) as count FROM category");
	$categoriesCount = mysqli_fetch_assoc($totalCategories)['count'];
	
	$totalPublishers = mysqli_query($conn, "SELECT COUNT(*) as count FROM publisher");
	$publishersCount = mysqli_fetch_assoc($totalPublishers)['count'];
	
	$userRole = isset($_SESSION['manager']) && $_SESSION['manager']==true ? 'Manager' : 'Expert';
?>

<style>
	.dashboard-container {
		margin-top: 80px;
		padding: 30px 20px;
		background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
		min-height: calc(100vh - 200px);
	}
	.dashboard-header {
		text-align: center;
		color: white;
		margin-bottom: 40px;
	}
	.dashboard-header h1 {
		font-size: 42px;
		font-weight: 300;
		margin-bottom: 10px;
		text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
	}
	.dashboard-header p {
		font-size: 18px;
		opacity: 0.9;
	}
	.stats-grid {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
		gap: 20px;
		margin-bottom: 40px;
	}
	.stat-card {
		background: white;
		border-radius: 12px;
		padding: 25px;
		box-shadow: 0 4px 6px rgba(0,0,0,0.1);
		transition: transform 0.3s ease, box-shadow 0.3s ease;
		cursor: pointer;
	}
	.stat-card:hover {
		transform: translateY(-5px);
		box-shadow: 0 8px 12px rgba(0,0,0,0.15);
	}
	.stat-card-icon {
		font-size: 48px;
		margin-bottom: 15px;
		opacity: 0.8;
	}
	.stat-card.books .stat-card-icon { color: #667eea; }
	.stat-card.customers .stat-card-icon { color: #28a745; }
	.stat-card.orders .stat-card-icon { color: #ffc107; }
	.stat-card.revenue .stat-card-icon { color: #dc3545; }
	.stat-card.pending .stat-card-icon { color: #17a2b8; }
	.stat-card.confirmed .stat-card-icon { color: #20c997; }
	.stat-card.categories .stat-card-icon { color: #6f42c1; }
	.stat-card.publishers .stat-card-icon { color: #e83e8c; }
	
	.stat-card-value {
		font-size: 36px;
		font-weight: 700;
		color: #333;
		margin-bottom: 5px;
	}
	.stat-card-label {
		font-size: 14px;
		color: #666;
		text-transform: uppercase;
		letter-spacing: 1px;
	}
	.quick-actions {
		background: white;
		border-radius: 12px;
		padding: 30px;
		box-shadow: 0 4px 6px rgba(0,0,0,0.1);
		margin-bottom: 30px;
	}
	.quick-actions h2 {
		margin-top: 0;
		margin-bottom: 25px;
		color: #333;
		font-weight: 600;
		border-bottom: 2px solid #f0f0f0;
		padding-bottom: 15px;
	}
	.actions-grid {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
		gap: 15px;
	}
	.action-btn {
		display: flex;
		align-items: center;
		padding: 15px 20px;
		background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
		color: white;
		text-decoration: none;
		border-radius: 8px;
		transition: all 0.3s ease;
		font-weight: 500;
	}
	.action-btn:hover {
		transform: translateX(5px);
		box-shadow: 0 4px 8px rgba(102, 126, 234, 0.4);
		color: white;
		text-decoration: none;
	}
	.action-btn .glyphicon {
		margin-right: 10px;
		font-size: 20px;
	}
	.action-btn.primary {
		background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	}
	.action-btn.success {
		background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
	}
	.action-btn.warning {
		background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
	}
	.action-btn.info {
		background: linear-gradient(135deg, #17a2b8 0%, #20c997 100%);
	}
	.role-badge {
		display: inline-block;
		padding: 8px 20px;
		background: rgba(255,255,255,0.2);
		border-radius: 20px;
		color: white;
		font-weight: 600;
		margin-top: 10px;
	}
	.recent-section {
		background: white;
		border-radius: 12px;
		padding: 30px;
		box-shadow: 0 4px 6px rgba(0,0,0,0.1);
	}
	.recent-section h2 {
		margin-top: 0;
		margin-bottom: 20px;
		color: #333;
		font-weight: 600;
		border-bottom: 2px solid #f0f0f0;
		padding-bottom: 15px;
	}
	.recent-table {
		width: 100%;
		border-collapse: collapse;
	}
	.recent-table th {
		background: #f8f9fa;
		padding: 12px;
		text-align: left;
		font-weight: 600;
		color: #333;
		border-bottom: 2px solid #dee2e6;
	}
	.recent-table td {
		padding: 12px;
		border-bottom: 1px solid #f0f0f0;
	}
	.recent-table tr:hover {
		background: #f8f9fa;
	}
	@media (max-width: 768px) {
		.stats-grid {
			grid-template-columns: 1fr;
		}
		.actions-grid {
			grid-template-columns: 1fr;
		}
		.dashboard-header h1 {
			font-size: 32px;
		}
	}
</style>

<div class="dashboard-container">
	<div class="dashboard-header">
		<h1><span class="glyphicon glyphicon-dashboard"></span> Admin Dashboard</h1>
		<p>Welcome back, <?php echo $userRole; ?>! Manage your bookstore efficiently.</p>
		<span class="role-badge">
			<span class="glyphicon glyphicon-user"></span> <?php echo $userRole; ?>
		</span>
	</div>
	
	<div class="stats-grid">
		<div class="stat-card books">
			<div class="stat-card-icon">
				<span class="glyphicon glyphicon-book"></span>
			</div>
			<div class="stat-card-value"><?php echo $booksCount; ?></div>
			<div class="stat-card-label">Total Books</div>
		</div>
		
		<div class="stat-card customers">
			<div class="stat-card-icon">
				<span class="glyphicon glyphicon-user"></span>
			</div>
			<div class="stat-card-value"><?php echo $customersCount; ?></div>
			<div class="stat-card-label">Total Customers</div>
		</div>
		
		<div class="stat-card orders">
			<div class="stat-card-icon">
				<span class="glyphicon glyphicon-shopping-cart"></span>
			</div>
			<div class="stat-card-value"><?php echo $ordersCount; ?></div>
			<div class="stat-card-label">Total Orders</div>
		</div>
		
		<div class="stat-card revenue">
			<div class="stat-card-icon">
				<span class="glyphicon glyphicon-usd"></span>
			</div>
			<div class="stat-card-value">$<?php echo $totalRevenue; ?></div>
			<div class="stat-card-label">Total Revenue</div>
		</div>
		
		<div class="stat-card pending">
			<div class="stat-card-icon">
				<span class="glyphicon glyphicon-time"></span>
			</div>
			<div class="stat-card-value"><?php echo $pendingCount; ?></div>
			<div class="stat-card-label">Pending Orders</div>
		</div>
		
		<div class="stat-card confirmed">
			<div class="stat-card-icon">
				<span class="glyphicon glyphicon-ok"></span>
			</div>
			<div class="stat-card-value"><?php echo $confirmedCount; ?></div>
			<div class="stat-card-label">Confirmed Orders</div>
		</div>
		
		<div class="stat-card categories">
			<div class="stat-card-icon">
				<span class="glyphicon glyphicon-list-alt"></span>
			</div>
			<div class="stat-card-value"><?php echo $categoriesCount; ?></div>
			<div class="stat-card-label">Categories</div>
		</div>
		
		<div class="stat-card publishers">
			<div class="stat-card-icon">
				<span class="glyphicon glyphicon-paperclip"></span>
			</div>
			<div class="stat-card-value"><?php echo $publishersCount; ?></div>
			<div class="stat-card-label">Publishers</div>
		</div>
	</div>
	
	<div class="quick-actions">
		<h2><span class="glyphicon glyphicon-flash"></span> Quick Actions</h2>
		<div class="actions-grid">
			<a href="admin_book.php" class="action-btn primary">
				<span class="glyphicon glyphicon-book"></span>
				Manage Books
			</a>
			<?php if(isset($_SESSION['manager']) && $_SESSION['manager']==true){ ?>
			<a href="admin_add.php" class="action-btn success">
				<span class="glyphicon glyphicon-plus"></span>
				Add New Book
			</a>
			<?php } ?>
			<?php if(isset($_SESSION['expert']) && $_SESSION['expert']==true){ ?>
			<a href="admin_book.php" class="action-btn success">
				<span class="glyphicon glyphicon-pencil"></span>
				Edit Books
			</a>
			<?php } ?>
			<a href="admin_publishers.php" class="action-btn info">
				<span class="glyphicon glyphicon-paperclip"></span>
				Manage Publishers
			</a>
			<a href="admin_categories.php" class="action-btn info">
				<span class="glyphicon glyphicon-list-alt"></span>
				Manage Categories
			</a>
			<a href="admin_book.php?tab=history" class="action-btn warning">
				<span class="glyphicon glyphicon-shopping-cart"></span>
				View Orders
			</a>
			<?php if(isset($_SESSION['manager']) && $_SESSION['manager']==true){ ?>
			<a href="admin_addpublisher.php" class="action-btn success">
				<span class="glyphicon glyphicon-plus"></span>
				Add Publisher
			</a>
			<a href="admin_addcategory.php" class="action-btn success">
				<span class="glyphicon glyphicon-plus"></span>
				Add Category
			</a>
			<?php } ?>
		</div>
	</div>
	
	<div class="recent-section">
		<h2><span class="glyphicon glyphicon-time"></span> Recent Books</h2>
		<?php
			$recentBooks = mysqli_query($conn, "SELECT * FROM books ORDER BY book_isbn DESC LIMIT 5");
			if(mysqli_num_rows($recentBooks) > 0){
		?>
		<table class="recent-table">
			<thead>
				<tr>
					<th>ISBN</th>
					<th>Title</th>
					<th>Author</th>
					<th>Price</th>
					<th>Action</th>
				</tr>
			</thead>
			<tbody>
				<?php while($book = mysqli_fetch_assoc($recentBooks)){ ?>
				<tr>
					<td><strong><?php echo htmlspecialchars($book['book_isbn']); ?></strong></td>
					<td><?php echo htmlspecialchars($book['book_title']); ?></td>
					<td><?php echo htmlspecialchars($book['book_author']); ?></td>
					<td style="color: #28a745; font-weight: 600;">$<?php echo number_format($book['book_price'], 2); ?></td>
					<td>
						<?php if(isset($_SESSION['expert']) && $_SESSION['expert']==true){ ?>
						<a href="admin_edit.php?bookisbn=<?php echo $book['book_isbn']; ?>" style="color: #667eea;">
							<span class="glyphicon glyphicon-pencil"></span> Edit
						</a>
						<?php } ?>
						<?php if(isset($_SESSION['manager']) && $_SESSION['manager']==true){ ?>
						<a href="admin_delete.php?bookisbn=<?php echo $book['book_isbn']; ?>" style="color: #dc3545; margin-left: 10px;">
							<span class="glyphicon glyphicon-trash"></span> Delete
						</a>
						<?php } ?>
					</td>
				</tr>
				<?php } ?>
			</tbody>
		</table>
		<?php } else { ?>
		<p style="color: #999; text-align: center; padding: 20px;">No books found.</p>
		<?php } ?>
	</div>
</div>

<?php
	if(isset($conn)) {mysqli_close($conn);}
	require_once "./template/footer.php";
?>

