<?php
	session_start();
	
	require_once "./functions/database_functions.php";
	// print out header here
	$title = "Purchase";
	require "./template/header.php";
	// connect database
	if(isset($_SESSION['cart']) && (array_count_values($_SESSION['cart']))){
		$customer = getCustomerIdbyEmail($_SESSION['email']);
    ?>
<style>
  .purchase-container {
    max-width: 1000px;
    margin: 100px auto 50px;
  }
  .purchase-header {
    background: linear-gradient(135deg, #5bc0de 0%, #46b8da 100%);
    color: white;
    padding: 30px;
    text-align: center;
    border-radius: 8px 8px 0 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  }
  .purchase-header h2 {
    margin: 0;
    font-size: 32px;
    font-weight: 300;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
  }
  .purchase-header .glyphicon {
    font-size: 48px;
    margin-bottom: 10px;
    opacity: 0.9;
  }
  .purchase-body {
    background: #fff;
    padding: 40px;
    border-radius: 0 0 8px 8px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
  }
  .purchase-table {
    width: 100%;
    margin-bottom: 30px;
  }
  .purchase-table thead {
    background: linear-gradient(135deg, #5bc0de 0%, #46b8da 100%);
    color: white;
  }
  .purchase-table th {
    padding: 15px;
    font-weight: 500;
    text-transform: uppercase;
    font-size: 13px;
    letter-spacing: 0.5px;
    border: none;
  }
  .purchase-table td {
    padding: 15px;
    border-bottom: 1px solid #eee;
  }
  .purchase-table tbody tr:hover {
    background: #f9f9f9;
  }
  .purchase-form {
    margin-top: 40px;
    padding-top: 30px;
    border-top: 2px solid #eee;
  }
  .purchase-form h4 {
    color: #333;
    margin-bottom: 25px;
    font-size: 24px;
    padding-bottom: 10px;
    border-bottom: 2px solid #5bc0de;
  }
  .purchase-form .form-group {
    margin-bottom: 25px;
  }
  .purchase-form label {
    display: block;
    margin-bottom: 8px;
    color: #555;
    font-weight: 500;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .purchase-form .form-control {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 15px;
    transition: border-color 0.3s, box-shadow 0.3s;
  }
  .purchase-form .form-control:focus {
    outline: none;
    border-color: #5bc0de;
    box-shadow: 0 0 0 3px rgba(91, 192, 222, 0.1);
  }
  .form-row-purchase {
    display: flex;
    gap: 20px;
    margin-bottom: 25px;
  }
  .form-row-purchase .form-group {
    flex: 1;
    margin-bottom: 0;
  }
  .purchase-actions {
    margin-top: 30px;
    padding-top: 30px;
    border-top: 1px solid #eee;
    text-align: right;
  }
  .purchase-actions .btn {
    padding: 12px 30px;
    font-size: 15px;
    font-weight: 500;
    border-radius: 4px;
    transition: all 0.3s;
    margin-left: 10px;
  }
  .purchase-info {
    background: #f9f9f9;
    padding: 20px;
    border-radius: 4px;
    margin-top: 20px;
    border-left: 4px solid #5bc0de;
  }
  @media (max-width: 768px) {
    .purchase-container {
      margin: 80px 15px 30px;
    }
    .purchase-body {
      padding: 25px;
    }
    .form-row-purchase {
      flex-direction: column;
      gap: 0;
    }
    .purchase-actions {
      text-align: center;
    }
    .purchase-actions .btn {
      display: block;
      width: 100%;
      margin: 10px 0;
    }
  }
</style>

<div class="purchase-container">
  <div class="purchase-header">
    <span class="glyphicon glyphicon-credit-card"></span>
    <h2>Complete Purchase</h2>
    <p style="margin: 10px 0 0; opacity: 0.9; font-size: 16px;">Review order and enter payment information</p>
  </div>
  
  <div class="purchase-body">
	<table class="table purchase-table">
		<thead>
			<tr>
				<th>Item</th>
				<th>Price</th>
		    	<th>Quantity</th>
		    	<th>Total</th>
		    </tr>
		</thead>
		<tbody>
	    	<?php
			    foreach($_SESSION['cart'] as $isbn => $qty){
					$conn = db_connect();
					$book = mysqli_fetch_assoc(getBookByIsbn($conn, $isbn));
			?>
		<tr>
			<td><strong><?php echo htmlspecialchars($book['book_title']); ?></strong><br><small class="text-muted">by <?php echo htmlspecialchars($book['book_author']); ?></small></td>
			<td>$<?php echo number_format((float)$book['book_price'], 2); ?></td>
			<td><?php echo $qty; ?></td>
			<td><strong>$<?php echo number_format((int)$qty * (float)$book['book_price'], 2); ?></strong></td>
		</tr>
		<?php } ?>
		<tr style="background: #f9f9f9; font-weight: bold;">
			<td colspan="2"><strong>Subtotal</strong></td>
			<td><?php echo $_SESSION['total_items']; ?> item(s)</td>
			<td>$<?php echo number_format($_SESSION['total_price'], 2); ?></td>
		</tr>
		<tr>
			<td colspan="3"><strong>Shipping</strong></td>
			<td>$20.00</td>
		</tr>
		<tr style="background: #5bc0de; color: white; font-weight: bold; font-size: 16px;">
			<td colspan="3"><strong>Total Including Shipping</strong></td>
			<td>$<?php echo number_format((float)$_SESSION['total_price'] + 20, 2); ?></td>
		</tr>
		</tbody>
	</table>
	
	<form method="post" action="process.php" class="purchase-form">
		<h4><span class="glyphicon glyphicon-user"></span> Your Information</h4>
		
		<div class="form-group">
			<label for="firstname">First Name</label>
			<input type="text" class="form-control" id="firstname" value="<?php echo htmlspecialchars($customer['firstname']); ?>" name="firstname" required>
		</div>
		
		<div class="form-group">
			<label for="lastname">Last Name</label>
			<input type="text" class="form-control" id="lastname" value="<?php echo htmlspecialchars($customer['lastname']); ?>" name="lastname" required>
		</div>

		<div class="form-group">
			<label for="address">Address</label>
			<input type="text" class="form-control" id="address" value="<?php echo htmlspecialchars($customer['address']); ?>" name="address" required>
		</div>
		
		<div class="form-row-purchase">
			<div class="form-group">
				<label for="city">City</label>
				<input type="text" class="form-control" id="city" name="city" value="<?php echo htmlspecialchars($customer['city']); ?>" required>
			</div>
			<div class="form-group">
				<label for="zipcode">Zip Code</label>
				<input type="text" class="form-control" id="zipcode" name="zipcode" value="<?php echo htmlspecialchars($customer['zipcode']); ?>" required>
			</div>
		</div>
		
		<div class="purchase-actions">
			<button type="reset" class="btn btn-default">
				<span class="glyphicon glyphicon-remove"></span> Cancel
			</button>
			<button type="button" id="pay-btn" class="btn btn-primary">
				<span class="glyphicon glyphicon-credit-card"></span> Pay with Razorpay
			</button>
		</div>
	</form>
	
	<div class="purchase-info">
		<p><strong><span class="glyphicon glyphicon-info-sign"></span> Note:</strong> Please fill in your information and click "Pay with Razorpay" to complete your purchase.</p>
	</div>
  </div>
</div>
	
	<!-- Razorpay Payment Integration -->
	<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
	<script>
	document.getElementById('pay-btn').onclick = function(e){
		e.preventDefault();
		
		// Get form values
		var firstname = document.querySelector('input[name="firstname"]').value;
		var lastname = document.querySelector('input[name="lastname"]').value;
		var address = document.querySelector('input[name="address"]').value;
		var city = document.querySelector('input[name="city"]').value;
		var zipcode = document.querySelector('input[name="zipcode"]').value;
		
		// Validate form
		if(!firstname || !lastname || !address || !city || !zipcode){
			alert('Please fill in all required fields');
			return;
		}
		
		// Calculate total amount (in paise - multiply by 100)
		var totalAmount = <?php echo ((float)$_SESSION['total_price'] + 20) * 100; ?>;
		
		// Simple Razorpay integration (direct payment without server-side order)
		var options = {
			"key": "rzp_test_9ADOfemJ9hcVKe",
			"amount": totalAmount,
			"currency": "INR",
			"name": "Bookland Bookstore",
			"description": "Book Purchase Order",
			"handler": function (response){
				// On successful payment, submit form to process payment
				var form = document.createElement('form');
				form.method = 'POST';
				form.action = 'razorpay_verify.php';
				
				// Add form fields
				var fields = {
					'razorpay_payment_id': response.razorpay_payment_id,
					'razorpay_order_id': response.razorpay_order_id || '',
					'razorpay_signature': response.razorpay_signature,
					'firstname': firstname,
					'lastname': lastname,
					'address': address,
					'city': city,
					'zipcode': zipcode
				};
				
				for(var key in fields){
					var input = document.createElement('input');
					input.type = 'hidden';
					input.name = key;
					input.value = fields[key];
					form.appendChild(input);
				}
				
				document.body.appendChild(form);
				form.submit();
			},
			"prefill": {
				"name": firstname + ' ' + lastname,
				"email": "<?php echo isset($_SESSION['email']) ? $_SESSION['email'] : ''; ?>",
				"contact": ""
			},
			"notes": {
				"address": address + ', ' + city + ', ' + zipcode
			},
			"theme": {
				"color": "#667eea"
			}
		};
		
		var rzp = new Razorpay(options);
		
		rzp.on('payment.failed', function (response){
			alert('Payment failed: ' + (response.error.description || 'Unknown error'));
			console.error('Payment Error:', response.error);
		});
		
		rzp.open();
	}
	</script>
<?php
	} else {
?>
<div class="purchase-container">
  <div class="alert alert-warning" style="text-align: center; padding: 40px;">
    <span class="glyphicon glyphicon-shopping-cart" style="font-size: 48px; color: #ffc107; display: block; margin-bottom: 15px;"></span>
    <h4>Your cart is empty!</h4>
    <p>Please make sure you add some books in it!</p>
    <a href="books.php" class="btn btn-primary" style="margin-top: 15px;">
      <span class="glyphicon glyphicon-book"></span> Browse Books
    </a>
  </div>
</div>
<?php
	}
	if(isset($conn)){ mysqli_close($conn); }
	require_once "./template/footer.php";
?>