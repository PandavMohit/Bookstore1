<?php
	session_start();
	if((!isset($_SESSION['manager'])  && !isset($_SESSION['expert']))){
		header("Location:index.php");
	}
	$title = "List book";
	require_once "./template/header.php";
	require_once "./functions/database_functions.php";
	$conn = db_connect();
	$result = getAll($conn);
	
	// Handle order confirmation and cancellation
	if(isset($_GET['action']) && isset($_GET['cartid'])){
		$cartId = intval($_GET['cartid']);
		$action = $_GET['action'];
		
		if($action == 'confirm'){
			// Check if status column exists, if not add it
			$checkColumn = "SHOW COLUMNS FROM cart LIKE 'status'";
			$columnCheck = mysqli_query($conn, $checkColumn);
			if(mysqli_num_rows($columnCheck) == 0){
				$alterQuery = "ALTER TABLE cart ADD COLUMN status VARCHAR(20) DEFAULT 'pending'";
				mysqli_query($conn, $alterQuery);
			}
			
			$updateQuery = "UPDATE cart SET status = 'confirmed' WHERE id = '$cartId'";
			$updateResult = mysqli_query($conn, $updateQuery);
			if($updateResult){
				$successMessage = "Order #$cartId has been confirmed successfully!";
			}
		} elseif($action == 'cancel'){
			// Check if status column exists, if not add it
			$checkColumn = "SHOW COLUMNS FROM cart LIKE 'status'";
			$columnCheck = mysqli_query($conn, $checkColumn);
			if(mysqli_num_rows($columnCheck) == 0){
				$alterQuery = "ALTER TABLE cart ADD COLUMN status VARCHAR(20) DEFAULT 'pending'";
				mysqli_query($conn, $alterQuery);
			}
			
			$updateQuery = "UPDATE cart SET status = 'cancelled' WHERE id = '$cartId'";
			$updateResult = mysqli_query($conn, $updateQuery);
			if($updateResult){
				$successMessage = "Order #$cartId has been cancelled successfully!";
			}
		} elseif($action == 'delete'){
			// Delete order - first delete cart items, then delete cart
			$deleteItemsQuery = "DELETE FROM cartitems WHERE cartid = '$cartId'";
			$deleteItemsResult = mysqli_query($conn, $deleteItemsQuery);
			
			if($deleteItemsResult){
				$deleteCartQuery = "DELETE FROM cart WHERE id = '$cartId'";
				$deleteCartResult = mysqli_query($conn, $deleteCartQuery);
				if($deleteCartResult){
					$successMessage = "Order #$cartId has been deleted successfully!";
				}
			}
		}
	}
	
	// Check if status column exists
	$checkColumn = "SHOW COLUMNS FROM cart LIKE 'status'";
	$columnCheck = mysqli_query($conn, $checkColumn);
	$hasStatusColumn = (mysqli_num_rows($columnCheck) > 0);
	
	// Check if payment_id column exists
	$checkPaymentColumn = "SHOW COLUMNS FROM cart LIKE 'payment_id'";
	$paymentColumnExists = mysqli_query($conn, $checkPaymentColumn);
	$hasPaymentColumn = (mysqli_num_rows($paymentColumnExists) > 0);
	
	// Get purchase history with status
	$purchaseQuery = "SELECT 
		cart.id as cart_id,
		cart.date as purchase_date,
		" . ($hasStatusColumn ? "COALESCE(cart.status, 'pending')" : "'pending'") . " as order_status,
		" . ($hasPaymentColumn ? "cart.payment_id" : "NULL as payment_id") . ",
		customers.id as customer_id,
		customers.firstname,
		customers.lastname,
		customers.email,
		customers.address,
		customers.city,
		customers.zipcode,
		cartitems.productid as book_isbn,
		cartitems.quantity,
		books.book_title,
		books.book_author,
		books.book_price,
		books.book_image
		FROM cart 
		JOIN cartitems ON cart.id = cartitems.cartid
		JOIN books ON cartitems.productid = books.book_isbn
		JOIN customers ON cart.customerid = customers.id
		ORDER BY cart.date DESC";
	$purchaseResult = mysqli_query($conn, $purchaseQuery);
	
	// Group orders by cart_id
	$orders = array();
	if($purchaseResult && mysqli_num_rows($purchaseResult) > 0){
		while($row = mysqli_fetch_assoc($purchaseResult)){
			$cartId = $row['cart_id'];
			if(!isset($orders[$cartId])){
				$orders[$cartId] = array(
					'cart_id' => $cartId,
					'date' => $row['purchase_date'],
					'status' => $row['order_status'],
					'payment_id' => isset($row['payment_id']) ? $row['payment_id'] : '',
					'customer' => array(
						'id' => $row['customer_id'],
						'name' => $row['firstname'] . ' ' . $row['lastname'],
						'email' => $row['email'],
						'address' => $row['address'],
						'city' => $row['city'],
						'zipcode' => $row['zipcode']
					),
					'items' => array()
				);
			}
			$orders[$cartId]['items'][] = $row;
		}
	}

	// Pagination: show one order per page
	$ordersToShow = array();
	$totalOrders = count($orders);
	$perPage = 1;
	$totalPages = $totalOrders > 0 ? (int)ceil($totalOrders / $perPage) : 1;
	$currentPage = isset($_GET['opage']) ? max(1, (int)$_GET['opage']) : 1;
	if ($currentPage > $totalPages) { $currentPage = $totalPages; }
	if ($totalOrders > 0) {
		$orderValues = array_values($orders);
		$startIndex = ($currentPage - 1) * $perPage;
		$ordersToShow = array_slice($orderValues, $startIndex, $perPage);
	}
?>	
<style>
	.admin-container {
		margin-top: 80px;
		padding: 20px;
		background-color: #f8f9fa;
		min-height: calc(100vh - 200px);
	}
	.admin-header {
		background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
		color: white;
		padding: 20px;
		border-radius: 8px;
		margin-bottom: 30px;
		box-shadow: 0 4px 6px rgba(0,0,0,0.1);
	}
	.admin-header h2 {
		margin: 0;
		font-weight: 600;
	}
	.action-buttons {
		margin-bottom: 25px;
		padding: 15px;
		background-color: white;
		border-radius: 8px;
		box-shadow: 0 2px 4px rgba(0,0,0,0.1);
	}
	.action-buttons .btn {
		margin-right: 10px;
		margin-bottom: 10px;
		padding: 10px 20px;
		font-weight: 500;
		border-radius: 5px;
		transition: all 0.3s ease;
	}
	.action-buttons .btn:hover {
		transform: translateY(-2px);
		box-shadow: 0 4px 8px rgba(0,0,0,0.2);
	}
	.action-buttons .btn-danger {
		background-color: #dc3545;
		border-color: #dc3545;
	}
	.action-buttons .btn-primary {
		background-color: #007bff;
		border-color: #007bff;
	}
	.table-container {
		background-color: white;
		border-radius: 8px;
		box-shadow: 0 2px 4px rgba(0,0,0,0.1);
		overflow-x: auto;
		padding: 20px;
	}
	.table {
		width: 100%;
		margin-bottom: 0;
	}
	.table th {
		background-color: #667eea;
		color: white;
		padding: 15px;
		text-align: left;
		font-weight: 600;
		border-bottom: 2px solid #764ba2;
	}
	.table td {
		padding: 12px 15px;
		border-bottom: 1px solid #dee2e6;
		vertical-align: middle;
	}
	.table tr:hover {
		background-color: #f8f9fa;
		transition: background-color 0.2s ease;
	}
	.table tr:nth-child(even) {
		background-color: #f8f9fa;
	}
	.table tr:nth-child(even):hover {
		background-color: #e9ecef;
	}
	.table a {
		color: #007bff;
		text-decoration: none;
		font-weight: 500;
		padding: 5px 10px;
		border-radius: 4px;
		transition: all 0.2s ease;
	}
	.table a:hover {
		background-color: #007bff;
		color: white;
		text-decoration: none;
	}
	.table span[title] {
		opacity: 0.6;
	}
	.table .glyphicon {
		margin-right: 5px;
	}
	.price-cell {
		font-weight: 600;
		color: #28a745;
	}
	.img-cell {
		max-width: 100px;
		word-break: break-all;
		font-size: 12px;
	}
	.desc-cell {
		max-width: 200px;
		word-wrap: break-word;
		font-size: 13px;
		line-height: 1.4;
	}
	.tab-container {
		margin-bottom: 20px;
	}
	.tab-buttons {
		display: flex;
		gap: 10px;
		margin-bottom: 20px;
	}
	.tab-button {
		padding: 10px 20px;
		background-color: white;
		border: 2px solid #667eea;
		color: #667eea;
		border-radius: 5px;
		cursor: pointer;
		font-weight: 500;
		transition: all 0.3s ease;
	}
	.tab-button.active {
		background-color: #667eea;
		color: white;
	}
	.tab-button:hover {
		background-color: #5568d3;
		color: white;
		border-color: #5568d3;
	}
	.tab-content {
		display: none;
	}
	.tab-content.active {
		display: block;
	}
	.history-header {
		background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
		color: white;
		padding: 20px;
		border-radius: 8px;
		margin-bottom: 30px;
		box-shadow: 0 4px 6px rgba(0,0,0,0.1);
	}
	.history-header h2 {
		margin: 0;
		font-weight: 600;
	}
	.customer-name {
		font-weight: 600;
		color: #667eea;
	}
	.purchase-date {
		color: #6c757d;
		font-size: 13px;
	}
	.book-image-mini {
		width: 60px;
		height: 80px;
		object-fit: cover;
		border-radius: 4px;
	}
	.order-card {
		background-color: white;
		border-radius: 8px;
		box-shadow: 0 2px 4px rgba(0,0,0,0.1);
		margin-bottom: 20px;
		padding: 20px;
		border-left: 4px solid #667eea;
	}
	.order-card.confirmed {
		border-left-color: #28a745;
	}
	.order-card.cancelled {
		border-left-color: #dc3545;
	}
	.order-header {
		display: flex;
		justify-content: space-between;
		align-items: center;
		margin-bottom: 15px;
		padding-bottom: 15px;
		border-bottom: 2px solid #f0f0f0;
	}
	.order-status {
		padding: 5px 15px;
		border-radius: 20px;
		font-weight: 600;
		font-size: 12px;
		text-transform: uppercase;
	}
	.status-pending {
		background-color: #ffc107;
		color: #000;
	}
	.status-confirmed {
		background-color: #28a745;
		color: white;
	}
	.status-cancelled {
		background-color: #dc3545;
		color: white;
	}
	.order-actions {
		margin-top: 15px;
		padding-top: 15px;
		border-top: 1px solid #f0f0f0;
	}
	.order-actions .btn {
		margin-right: 10px;
	}
	.order-details {
		background-color: #f8f9fa;
		padding: 15px;
		border-radius: 5px;
		margin-bottom: 15px;
	}
	.alert-success {
		background-color: #d4edda;
		border-color: #c3e6cb;
		color: #155724;
		padding: 15px;
		border-radius: 5px;
		margin-bottom: 20px;
	}
</style>

<div class="admin-container">
	<div class="tab-container">
		<div class="tab-buttons">
			<button class="tab-button active" onclick="showTab('books', this)">
				<span class="glyphicon glyphicon-book"></span>&nbsp;Books
			</button>
			<button class="tab-button" onclick="showTab('history', this)">
				<span class="glyphicon glyphicon-shopping-cart"></span>&nbsp;Purchase History
			</button>
		</div>
	</div>
	
	<div id="books-tab" class="tab-content active">
	<div class="admin-header">
		<h2><span class="glyphicon glyphicon-book"></span>&nbsp;Book Management</h2>
		<p style="margin: 5px 0 0 0; opacity: 0.9;">Manage your bookstore inventory</p>
	</div>
	
	<div class="action-buttons">
		<a href="admin_dashboard.php" class="btn btn-primary"><span class="glyphicon glyphicon-dashboard"></span>&nbsp;Dashboard</a>
		<a href="admin_publishers.php" class="btn btn-primary"><span class="glyphicon glyphicon-paperclip"></span>&nbsp;Publishers</a>
		<a href="admin_categories.php" class="btn btn-primary"><span class="glyphicon glyphicon-list-alt"></span>&nbsp;Categories</a>
		<?php
		if (isset($_SESSION['manager']) && $_SESSION['manager']==true){
			echo '<a class="btn btn-primary" href="admin_add.php"><span class="glyphicon glyphicon-plus"></span>&nbsp;Add Book</a>';
		}
		?>
		<?php
		$userRole = isset($_SESSION['manager']) && $_SESSION['manager']==true ? 'Manager' : 'Expert';
		echo '<span class="badge" style="background-color: #667eea; padding: 8px 15px; font-size: 14px; margin-left: 10px;">Logged in as: ' . $userRole . '</span>';
		?>
	</div>
	
	<div class="table-container">
		<table class="table table-striped">
			<thead>
				<tr>
					<th>ISBN</th>
					<th>Title</th>
					<th>Author</th>
					<th>Image</th>
					<th>Description</th>
					<th>Price</th>
					<th>Publisher</th>
					<th>Category</th>
					<th>Action</th>
				</tr>
			</thead>
			<tbody>
				<?php while($row = mysqli_fetch_assoc($result)){ ?>
				<tr>
					<td><strong><?php echo htmlspecialchars($row['book_isbn']); ?></strong></td>
					<td><?php echo htmlspecialchars($row['book_title']); ?></td>
					<td><?php echo htmlspecialchars($row['book_author']); ?></td>
					<td class="img-cell"><?php echo htmlspecialchars($row['book_image']); ?></td>
					<td class="desc-cell"><?php echo htmlspecialchars(substr($row['book_descr'], 0, 100)) . (strlen($row['book_descr']) > 100 ? '...' : ''); ?></td>
					<td class="price-cell">$<?php echo number_format($row['book_price'], 2); ?></td>
					<td><?php echo htmlspecialchars(getPubName($conn, $row['publisherid'])); ?></td>
					<td><?php echo htmlspecialchars(getCatName($conn, $row['categoryid'])); ?></td>
					<td>
						<?php
							// Show Edit link - available for experts and managers (managers can't edit, but see the interface)
							if(isset($_SESSION['expert']) && $_SESSION['expert']==true){
								echo '<a href="admin_edit.php?bookisbn=';
								echo $row['book_isbn'];
								echo'" style="margin-right: 10px;"><span class="glyphicon glyphicon-pencil"></span>Edit</a>';
							} else {
								// Managers see Edit link but it's disabled/styled differently
								echo '<span style="color: #999; margin-right: 10px; cursor: not-allowed;" title="Only Experts can edit"><span class="glyphicon glyphicon-pencil"></span>Edit</span>';
							}
							
							// Show Delete link - available for managers and experts (experts can't delete, but see the interface)
							if(isset($_SESSION['manager']) && $_SESSION['manager']==true){
								echo '<a href="admin_delete.php?bookisbn=';
								echo $row['book_isbn']; 
								echo '" style="color: #dc3545;"><span class="glyphicon glyphicon-trash"></span>Delete</a>';
							} else {
								// Experts see Delete link but it's disabled/styled differently
								echo '<span style="color: #999; cursor: not-allowed;" title="Only Managers can delete"><span class="glyphicon glyphicon-trash"></span>Delete</span>';
							}
						?>
					</td>
				</tr>
				<?php } ?>
			</tbody>
		</table>
	</div>
	</div>
	
	<div id="history-tab" class="tab-content">
	<div class="history-header">
		<h2><span class="glyphicon glyphicon-shopping-cart"></span>&nbsp;Purchase History & Order Management</h2>
		<p style="margin: 5px 0 0 0; opacity: 0.9;">View and manage all customer orders</p>
	</div>
	
	<div class="table-container">
		<?php if(isset($successMessage)){ ?>
		<div class="alert-success">
			<span class="glyphicon glyphicon-ok-circle"></span>&nbsp;<?php echo htmlspecialchars($successMessage); ?>
		</div>
		<?php } ?>
		
		<?php if(!empty($ordersToShow)){
			foreach($ordersToShow as $order){
				$totalAmount = 0;
				foreach($order['items'] as $item){
					$totalAmount += $item['book_price'] * $item['quantity'];
				}
				$statusClass = isset($order['status']) ? $order['status'] : 'pending';
		?>
		<div class="order-card <?php echo $statusClass; ?>">
			<div class="order-header">
				<div>
					<h4 style="margin: 0;">
						<span class="glyphicon glyphicon-shopping-bag"></span>&nbsp;Order #<?php echo $order['cart_id']; ?>
					</h4>
					<p style="margin: 5px 0 0 0; color: #6c757d;">
						<span class="glyphicon glyphicon-calendar"></span>&nbsp;<?php echo date('M d, Y H:i', strtotime($order['date'])); ?>
					</p>
				</div>
				<span class="order-status status-<?php echo $statusClass; ?>">
					<?php echo ucfirst($statusClass); ?>
				</span>
			</div>
			
			<div class="order-details">
				<h5 style="margin-top: 0;"><span class="glyphicon glyphicon-user"></span>&nbsp;Customer Information</h5>
				<p style="margin: 5px 0;"><strong>Name:</strong> <?php echo htmlspecialchars($order['customer']['name']); ?></p>
				<p style="margin: 5px 0;"><strong>Email:</strong> <?php echo htmlspecialchars($order['customer']['email']); ?></p>
				<?php if(!empty($order['customer']['address'])){ ?>
				<p style="margin: 5px 0;"><strong>Address:</strong> <?php echo htmlspecialchars($order['customer']['address'] . ', ' . $order['customer']['city'] . ', ' . $order['customer']['zipcode']); ?></p>
				<?php } ?>
				<?php 
				// Show payment information if available
				if(!empty($order['payment_id'])){
					echo '<p style="margin: 5px 0; color: #28a745;"><strong>Payment ID:</strong> ' . htmlspecialchars($order['payment_id']) . '</p>';
				}
				?>
			</div>
			
			<h5><span class="glyphicon glyphicon-book"></span>&nbsp;Order Items</h5>
			<table class="table table-bordered" style="margin-bottom: 15px;">
				<thead>
					<tr style="background-color: #f8f9fa;">
						<th>Book</th>
						<th>Image</th>
						<th>Quantity</th>
						<th>Unit Price</th>
						<th>Subtotal</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach($order['items'] as $item){ ?>
					<tr>
						<td>
							<strong><?php echo htmlspecialchars($item['book_title']); ?></strong><br>
							<small style="color: #6c757d;">by <?php echo htmlspecialchars($item['book_author']); ?></small><br>
							<small style="color: #999;">ISBN: <?php echo htmlspecialchars($item['book_isbn']); ?></small>
						</td>
						<td>
							<img src="./bootstrap/img/<?php echo htmlspecialchars($item['book_image']); ?>" 
								 alt="<?php echo htmlspecialchars($item['book_title']); ?>" 
								 class="book-image-mini"
								 onerror="this.src='./bootstrap/img/default-book.jpg'">
						</td>
						<td><?php echo $item['quantity']; ?></td>
						<td class="price-cell">$<?php echo number_format($item['book_price'], 2); ?></td>
						<td class="price-cell"><strong>$<?php echo number_format($item['book_price'] * $item['quantity'], 2); ?></strong></td>
					</tr>
					<?php } ?>
					<tr style="background-color: #f8f9fa;">
						<td colspan="4" style="text-align: right;"><strong>Total Amount:</strong></td>
						<td class="price-cell"><strong style="font-size: 16px;">$<?php echo number_format($totalAmount, 2); ?></strong></td>
					</tr>
				</tbody>
			</table>
			
			<?php 
			// Check if order has payment
			$hasPayment = !empty($order['payment_id']);
			$paymentId = $order['payment_id'];
			
			if(isset($_SESSION['manager']) && $_SESSION['manager']==true){ ?>
			<div class="order-actions">
				<?php if($statusClass == 'pending'){ ?>
					<?php if($hasPayment){ ?>
					<p style="color: #28a745; font-weight: 600; margin-bottom: 10px;">
						<span class="glyphicon glyphicon-credit-card"></span>&nbsp;Payment Received (ID: <?php echo htmlspecialchars($paymentId); ?>)
					</p>
					<a href="admin_book.php?action=confirm&cartid=<?php echo $order['cart_id']; ?>" 
					   class="btn btn-success"
					   onclick="return confirm('Are you sure you want to approve and confirm Order #<?php echo $order['cart_id']; ?>? Payment has been received.');">
						<span class="glyphicon glyphicon-ok"></span>&nbsp;Approve & Confirm Order
					</a>
					<a href="admin_book.php?action=cancel&cartid=<?php echo $order['cart_id']; ?>" 
					   class="btn btn-warning"
					   onclick="return confirm('Are you sure you want to cancel Order #<?php echo $order['cart_id']; ?>?');">
						<span class="glyphicon glyphicon-remove"></span>&nbsp;Cancel Order
					</a>
					<?php } else { ?>
					<p style="color: #ffc107; font-weight: 600; margin-bottom: 10px;">
						<span class="glyphicon glyphicon-exclamation-sign"></span>&nbsp;Waiting for Payment
					</p>
					<span class="btn btn-default" style="cursor: default; opacity: 0.6;">
						<span class="glyphicon glyphicon-time"></span>&nbsp;Waiting for Payment
					</span>
					<?php } ?>
				<a href="admin_book.php?action=delete&cartid=<?php echo $order['cart_id']; ?>" 
				   class="btn btn-danger"
				   onclick="return confirm('WARNING: This will permanently delete Order #<?php echo $order['cart_id']; ?> and all its items. This action cannot be undone!\n\nAre you absolutely sure you want to delete this order?');">
					<span class="glyphicon glyphicon-trash"></span>&nbsp;Delete Order
				</a>
				<?php } elseif($statusClass == 'confirmed'){ ?>
				<span class="btn btn-success" style="cursor: default;">
					<span class="glyphicon glyphicon-ok"></span>&nbsp;Order Confirmed
				</span>
				<a href="admin_book.php?action=delete&cartid=<?php echo $order['cart_id']; ?>" 
				   class="btn btn-danger"
				   onclick="return confirm('WARNING: This will permanently delete Order #<?php echo $order['cart_id']; ?> and all its items. This action cannot be undone!\n\nAre you absolutely sure you want to delete this order?');">
					<span class="glyphicon glyphicon-trash"></span>&nbsp;Delete Order
				</a>
				<?php } elseif($statusClass == 'cancelled'){ ?>
				<span class="btn btn-danger" style="cursor: default; background-color: #6c757d; border-color: #6c757d;">
					<span class="glyphicon glyphicon-remove"></span>&nbsp;Order Cancelled
				</span>
				<a href="admin_book.php?action=delete&cartid=<?php echo $order['cart_id']; ?>" 
				   class="btn btn-danger"
				   onclick="return confirm('WARNING: This will permanently delete Order #<?php echo $order['cart_id']; ?> and all its items. This action cannot be undone!\n\nAre you absolutely sure you want to delete this order?');">
					<span class="glyphicon glyphicon-trash"></span>&nbsp;Delete Order
				</a>
				<?php } else { ?>
				<a href="admin_book.php?action=delete&cartid=<?php echo $order['cart_id']; ?>" 
				   class="btn btn-danger"
				   onclick="return confirm('WARNING: This will permanently delete Order #<?php echo $order['cart_id']; ?> and all its items. This action cannot be undone!\n\nAre you absolutely sure you want to delete this order?');">
					<span class="glyphicon glyphicon-trash"></span>&nbsp;Delete Order
				</a>
				<?php } ?>
			</div>
			<?php } ?>
		</div>
		<?php } ?>

			<?php if($totalOrders > 0){ ?>
			<div style="display: flex; justify-content: space-between; align-items: center; margin-top: 10px;">
				<div>
					<strong>Order <?php echo $currentPage; ?></strong> of <strong><?php echo $totalPages; ?></strong>
				</div>
				<div>
					<?php if($currentPage > 1){ ?>
						<a class="btn btn-default" href="admin_book.php?tab=history&opage=<?php echo ($currentPage - 1); ?>">
							<span class="glyphicon glyphicon-chevron-left"></span>&nbsp;Prev
						</a>
					<?php } else { ?>
						<span class="btn btn-default" style="opacity: 0.6; cursor: default;">
							<span class="glyphicon glyphicon-chevron-left"></span>&nbsp;Prev
						</span>
					<?php } ?>

					<?php if($currentPage < $totalPages){ ?>
						<a class="btn btn-default" href="admin_book.php?tab=history&opage=<?php echo ($currentPage + 1); ?>">
							Next&nbsp;<span class="glyphicon glyphicon-chevron-right"></span>
						</a>
					<?php } else { ?>
						<span class="btn btn-default" style="opacity: 0.6; cursor: default;">
							Next&nbsp;<span class="glyphicon glyphicon-chevron-right"></span>
						</span>
					<?php } ?>
				</div>
			</div>
			<?php } ?>

		<?php } else { ?>
		<div style="text-align: center; padding: 40px;">
			<span class="glyphicon glyphicon-shopping-cart" style="font-size: 48px; color: #ddd;"></span>
			<p style="color: #999; margin-top: 20px;">No purchase history available</p>
		</div>
		<?php } ?>
	</div>
	</div>
</div>

<script>
	function showTab(tabName, clickedBtn) {
		// Hide all tab contents
		document.querySelectorAll('.tab-content').forEach(function(tab) {
			tab.classList.remove('active');
		});
		
		// Remove active class from all buttons
		document.querySelectorAll('.tab-button').forEach(function(btn) {
			btn.classList.remove('active');
		});
		
		// Show selected tab
		document.getElementById(tabName + '-tab').classList.add('active');
		
		// Add active class to clicked button if provided
		if (clickedBtn) {
			clickedBtn.classList.add('active');
		} else {
			// fallback: activate matching button by text
			document.querySelectorAll('.tab-button').forEach(function(btn){
				if ((tabName === 'books' && btn.textContent.indexOf('Books') !== -1) || (tabName === 'history' && btn.textContent.indexOf('Purchase History') !== -1)) {
					btn.classList.add('active');
				}
			});
		}
	}

	// On load, switch to history tab if requested via URL (?tab=history)
	(function(){
		var urlParams = new URLSearchParams(window.location.search);
		var tab = urlParams.get('tab');
		if (tab === 'history') {
			showTab('history');
		}
	})();
</script>

<?php
	if(isset($conn)) {mysqli_close($conn);}
	require_once "./template/footer.php";
?>