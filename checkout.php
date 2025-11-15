<?php
	session_start();
	require_once "./functions/database_functions.php";
	// print out header here
	$title = "Checking out";
	require "./template/header.php";
?>
<style>
  .checkout-container {
    max-width: 1000px;
    margin: 100px auto 50px;
  }
  .checkout-header {
    background: linear-gradient(135deg, #5bc0de 0%, #46b8da 100%);
    color: white;
    padding: 30px;
    text-align: center;
    border-radius: 8px 8px 0 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  }
  .checkout-header h2 {
    margin: 0;
    font-size: 32px;
    font-weight: 300;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
  }
  .checkout-header .glyphicon {
    font-size: 48px;
    margin-bottom: 10px;
    opacity: 0.9;
  }
  .checkout-body {
    background: #fff;
    padding: 40px;
    border-radius: 0 0 8px 8px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
  }
  .checkout-table {
    width: 100%;
    margin-bottom: 30px;
  }
  .checkout-table thead {
    background: linear-gradient(135deg, #5bc0de 0%, #46b8da 100%);
    color: white;
  }
  .checkout-table th {
    padding: 15px;
    font-weight: 500;
    text-transform: uppercase;
    font-size: 13px;
    letter-spacing: 0.5px;
    border: none;
  }
  .checkout-table td {
    padding: 15px;
    border-bottom: 1px solid #eee;
  }
  .checkout-table tbody tr:hover {
    background: #f9f9f9;
  }
  .checkout-actions {
    margin-top: 30px;
    padding-top: 30px;
    border-top: 2px solid #eee;
    display: flex;
    gap: 15px;
  }
  .checkout-actions .btn {
    flex: 1;
    padding: 12px 20px;
    font-size: 15px;
  }
  .checkout-info {
    background: #f9f9f9;
    padding: 20px;
    border-radius: 4px;
    margin-top: 20px;
    border-left: 4px solid #5bc0de;
  }
  @media (max-width: 768px) {
    .checkout-container {
      margin: 80px 15px 30px;
    }
    .checkout-body {
      padding: 20px;
    }
    .checkout-actions {
      flex-direction: column;
    }
  }
</style>

<div class="checkout-container">
<?php
	if(!isset($_SESSION['user'])){
?>
  <div class="alert alert-danger" role="alert" style="margin: 100px auto; max-width: 600px; text-align: center;">
    <h4><span class="glyphicon glyphicon-exclamation-sign"></span> Sign In Required</h4>
    <p>You need to <a href="signin.php" style="color: #5bc0de; font-weight: bold;">Sign In</a> first to proceed with checkout!</p>
  </div>
<?php
	} elseif(isset($_SESSION['cart']) && (array_count_values($_SESSION['cart']))){
?>
  <div class="checkout-header">
    <span class="glyphicon glyphicon-credit-card"></span>
    <h2>Checkout</h2>
    <p style="margin: 10px 0 0; opacity: 0.9; font-size: 16px;">Review your order before proceeding</p>
  </div>
  
  <div class="checkout-body">
	<table class="table checkout-table">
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
			<td colspan="2"><strong>Total</strong></td>
			<td><?php echo $_SESSION['total_items']; ?> item(s)</td>
			<td>$<?php echo number_format($_SESSION['total_price'], 2); ?></td>
		</tr>
		</tbody>
	</table>
	
	<form method="post" action="purchase.php">
		<div class="checkout-actions">
			<button type="submit" name="submit" class="btn btn-success">
				<span class="glyphicon glyphicon-shopping-cart"></span> Proceed to Purchase
			</button>
			<a href="cart.php" class="btn btn-default">
				<span class="glyphicon glyphicon-edit"></span> Edit Cart
			</a>
		</div>
	</form>
	
	<div class="checkout-info">
		<p><strong><span class="glyphicon glyphicon-info-sign"></span> Note:</strong> Please press "Proceed to Purchase" to confirm your purchase, or "Edit Cart" to add or remove items.</p>
	</div>
  </div>
</div>
	
<?php
	} else {
?>
  <div class="checkout-container">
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