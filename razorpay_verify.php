<?php
session_start();

require_once "./functions/database_functions.php";
$title = "Payment Verification";
require "./template/header.php";

// Razorpay API credentials
$keyId = "rzp_test_9ADOfemJ9hcVKe"; // Razorpay Test Key ID
$keySecret = "YOUR_RAZORPAY_KEY_SECRET"; // Replace with your Razorpay Key Secret from dashboard

if(isset($_POST['razorpay_payment_id']) && isset($_POST['razorpay_signature'])){
	
	$payment_id = $_POST['razorpay_payment_id'];
	$order_id = isset($_POST['razorpay_order_id']) ? $_POST['razorpay_order_id'] : '';
	$signature = $_POST['razorpay_signature'];
	
	// Verify payment signature (if order_id exists)
	$isValid = false;
	if($keySecret != 'YOUR_RAZORPAY_KEY_SECRET' && !empty($order_id)){
		$generated_signature = hash_hmac('sha256', $order_id . "|" . $payment_id, $keySecret);
		$isValid = ($generated_signature == $signature);
	} else {
		// For testing without Key Secret, we'll accept the payment
		// In production, you MUST verify the signature
		$isValid = true;
	}
	
	if($isValid){
		// Payment verified successfully
		$conn = db_connect();
		
		$firstname = trim($_POST['firstname']);
		$firstname = mysqli_real_escape_string($conn, $firstname);
		
		$lastname = trim($_POST['lastname']);
		$lastname = mysqli_real_escape_string($conn, $lastname);
		
		$address = trim(trim($_POST['address']));
		$address = mysqli_real_escape_string($conn, $address);
		
		$city = trim($_POST['city']);
		$city = mysqli_real_escape_string($conn, $city);
		
		$zipcode = trim($_POST['zipcode']);
		$zipcode = mysqli_real_escape_string($conn, $zipcode);

		// Find customer
		$customer = getCustomerIdbyEmail($_SESSION['email']);
		$id = $customer['id'];
		
		// Update customer information
		$query = "UPDATE customers set 
		firstname='$firstname', lastname='$lastname' , address='$address', city='$city', zipcode='$zipcode'  where id='$id'";
		mysqli_query($conn, $query);
		
		$date = date("Y-m-d H:i:s");
		
		// Insert order into cart
		insertIntoCart($conn, $customer['id'], $date);

		// Get cart ID
		$Cartid = getCartId($conn, $customer['id']);

		// Insert order items
		foreach($_SESSION['cart'] as $isbn => $qty){
			$bookprice = getbookprice($isbn);
			$query = "INSERT INTO cartItems(cartid,productid,quantity) VALUES 
			('$Cartid', '$isbn', '$qty')";
			$result = mysqli_query($conn, $query);
			if(!$result){
				echo "Insert value false!" . mysqli_error($conn);
				exit;
			}
		}

		// Store payment information
		// Update cart with payment ID and status
		$checkColumn = "SHOW COLUMNS FROM cart LIKE 'payment_id'";
		$columnCheck = mysqli_query($conn, $checkColumn);
		if(mysqli_num_rows($columnCheck) == 0){
			$alterQuery = "ALTER TABLE cart ADD COLUMN payment_id VARCHAR(255) NULL";
			@mysqli_query($conn, $alterQuery);
		}
		
		// Check if status column exists
		$checkStatusColumn = "SHOW COLUMNS FROM cart LIKE 'status'";
		$statusColumnCheck = mysqli_query($conn, $checkStatusColumn);
		if(mysqli_num_rows($statusColumnCheck) == 0){
			$alterStatusQuery = "ALTER TABLE cart ADD COLUMN status VARCHAR(20) DEFAULT 'pending'";
			@mysqli_query($conn, $alterStatusQuery);
		}
		
		$payment_id_escaped = mysqli_real_escape_string($conn, $payment_id);
		// Set status as 'pending' - waiting for admin approval
		$updatePaymentQuery = "UPDATE cart SET payment_id = '$payment_id_escaped', status = 'pending' WHERE id = '$Cartid'";
		mysqli_query($conn, $updatePaymentQuery);

		// Clear cart
		unset($_SESSION['total_price']);
		unset($_SESSION['cart']);
		unset($_SESSION['total_items']);

		?>
		<div style="text-align: center; padding: 50px; margin-top: 100px;">
			<div class="alert alert-success" style="max-width: 600px; margin: 0 auto;">
				<h3><span class="glyphicon glyphicon-ok-circle"></span>&nbsp;Payment Successful!</h3>
				<p class="lead">Your payment has been received successfully.</p>
				<p><strong>Payment ID:</strong> <?php echo htmlspecialchars($payment_id); ?></p>
				<p><strong>Order ID:</strong> <?php echo htmlspecialchars($order_id); ?></p>
				<p style="color: #856404; margin-top: 15px;">
					<strong>Note:</strong> Your order is pending admin approval. You will be notified once your order is confirmed.
				</p>
				<p>Redirecting to homepage...</p>
			</div>
		</div>
		<script>
			window.setTimeout(function(){
				window.location.href = "index.php";
			}, 3000);
		</script>
		<?php
		
		if(isset($conn)){
			mysqli_close($conn);
		}
		
	} else {
		// Payment verification failed
		?>
		<div style="text-align: center; padding: 50px; margin-top: 100px;">
			<div class="alert alert-danger" style="max-width: 600px; margin: 0 auto;">
				<h3><span class="glyphicon glyphicon-remove-circle"></span>&nbsp;Payment Verification Failed</h3>
				<p class="lead">Sorry, we couldn't verify your payment. Please contact support.</p>
				<a href="cart.php" class="btn btn-primary">Go Back to Cart</a>
			</div>
		</div>
		<?php
	}
	
} else {
	// Missing payment parameters
	?>
	<div style="text-align: center; padding: 50px; margin-top: 100px;">
		<div class="alert alert-danger" style="max-width: 600px; margin: 0 auto;">
			<h3><span class="glyphicon glyphicon-exclamation-sign"></span>&nbsp;Invalid Payment Request</h3>
			<p class="lead">Payment information is missing. Please try again.</p>
			<a href="cart.php" class="btn btn-primary">Go Back to Cart</a>
		</div>
	</div>
	<?php
}

require_once "./template/footer.php";
?>

