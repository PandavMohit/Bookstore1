<?php

	session_start();
	require_once "./functions/database_functions.php";
	require_once "./functions/cart_functions.php";
	$conn = db_connect();
	// book_isbn got from form post method, change this place later.
	if(isset($_POST['bookisbn'])){
		$book_isbn = $_POST['bookisbn'];
	}

	if(isset($book_isbn)){
		// new iem selected
		if(!isset($_SESSION['cart'])){
			// $_SESSION['cart'] is associative array that bookisbn => qty
			$_SESSION['cart'] = array();

			$_SESSION['total_items'] = 0;
			$_SESSION['total_price'] = '0.00';
		}

		if(!isset($_SESSION['cart'][$book_isbn])){
			$_SESSION['cart'][$book_isbn] = 1;
		} elseif(isset($_POST['cart'])){
			$_SESSION['cart'][$book_isbn]++;
			unset($_POST);
		}
	}

	// if save change button is clicked , change the qty of each bookisbn
	if(isset($_POST['save_change'])){
		foreach($_SESSION['cart'] as $isbn =>$qty){
			if($_POST[$isbn] == '0'){
				unset($_SESSION['cart']["$isbn"]);
			} else {
				$_SESSION['cart']["$isbn"] = $_POST["$isbn"];
			}
		}
	}

	// print out header here
	$title = "Your shopping cart";
	require "./template/header.php";
?>
<style>
  .cart-container {
    max-width: 1000px;
    margin: 100px auto 50px;
  }
  .cart-header {
    background: linear-gradient(135deg, #5bc0de 0%, #46b8da 100%);
    color: white;
    padding: 30px;
    text-align: center;
    border-radius: 8px 8px 0 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  }
  .cart-header h2 {
    margin: 0;
    font-size: 32px;
    font-weight: 300;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
  }
  .cart-header .glyphicon {
    font-size: 48px;
    margin-bottom: 10px;
    opacity: 0.9;
  }
  .cart-body {
    background: #fff;
    padding: 40px;
    border-radius: 0 0 8px 8px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
  }
  .cart-table {
    width: 100%;
    margin-bottom: 30px;
  }
  .cart-table thead {
    background: linear-gradient(135deg, #5bc0de 0%, #46b8da 100%);
    color: white;
  }
  .cart-table th {
    padding: 15px;
    font-weight: 500;
    text-transform: uppercase;
    font-size: 13px;
    letter-spacing: 0.5px;
    border: none;
  }
  .cart-table td {
    padding: 15px;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
  }
  .cart-table tbody tr:hover {
    background: #f9f9f9;
  }
  .cart-table input[type="text"] {
    width: 60px;
    padding: 8px;
    text-align: center;
    border: 1px solid #ddd;
    border-radius: 4px;
  }
  .cart-table input[type="text"]:focus {
    border-color: #5bc0de;
    outline: none;
    box-shadow: 0 0 0 2px rgba(91, 192, 222, 0.1);
  }
  .cart-actions {
    margin-top: 30px;
    padding-top: 30px;
    border-top: 2px solid #eee;
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
  }
  .cart-actions .btn {
    flex: 1;
    min-width: 150px;
    padding: 12px 20px;
    font-size: 15px;
  }
  .purchase-history {
    margin-top: 50px;
    padding-top: 30px;
    border-top: 2px solid #eee;
  }
  .purchase-history h4 {
    color: #333;
    margin-bottom: 20px;
    font-size: 24px;
  }
  .empty-cart {
    text-align: center;
    padding: 60px 20px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    margin: 100px auto;
    max-width: 600px;
  }
  .empty-cart .glyphicon {
    font-size: 64px;
    color: #5bc0de;
    margin-bottom: 20px;
  }
  .empty-cart p {
    font-size: 18px;
    color: #666;
    margin-bottom: 30px;
  }
  @media (max-width: 768px) {
    .cart-container {
      margin: 80px 15px 30px;
    }
    .cart-body {
      padding: 20px;
    }
    .cart-table {
      font-size: 14px;
    }
    .cart-table th,
    .cart-table td {
      padding: 10px 5px;
    }
    .cart-actions {
      flex-direction: column;
    }
    .cart-actions .btn {
      width: 100%;
    }
  }
</style>

<div class="cart-container">
<?php
	if(isset($_SESSION['cart']) && (array_count_values($_SESSION['cart']))){
		$_SESSION['total_price'] = total_price($_SESSION['cart']);
		$_SESSION['total_items'] = total_items($_SESSION['cart']);
?>
  <div class="cart-header">
    <span class="glyphicon glyphicon-shopping-cart"></span>
    <h2>Shopping Cart</h2>
    <p style="margin: 10px 0 0; opacity: 0.9; font-size: 16px;">Review and manage your items</p>
  </div>
  
  <div class="cart-body">
   	<form action="cart.php" method="post">
	   	<table class="table cart-table">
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
				<td><input type="text" value="<?php echo $qty; ?>" name="<?php echo $isbn; ?>"></td>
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
		   
		<div class="cart-actions">
		   <button type="submit" class="btn btn-primary" name="save_change">
		     <span class="glyphicon glyphicon-ok"></span> Save Changes
		   </button>
		   <a href="checkout.php" class="btn btn-success">
		     <span class="glyphicon glyphicon-credit-card"></span> Go To Checkout
		   </a> 
		   <a href="books.php" class="btn btn-default">
		     <span class="glyphicon glyphicon-shopping-bag"></span> Continue Shopping
		   </a>
		</div>
	</form>
	
	<?php
	if(isset($_SESSION['user'])){
	$customer=getCustomerIdbyEmail($_SESSION['email']);
	$customerid=$customer['id'];
	$query="SELECT * FROM cart join cartitems join books join customers
		on customers.id='$customerid' and cart.customerid='$customerid' and cart.id=cartitems.cartid and  cartitems.productid=books.book_isbn";
	 $result=mysqli_query($conn,$query);
	 if(mysqli_num_rows($result)!=0){
	?>
	<div class="purchase-history">
		<h4><span class="glyphicon glyphicon-time"></span> Your Purchase History</h4>
		<table class="table cart-table">
			<thead>
				<tr>
					<th>Item</th>
					<th>Quantity</th>
					<th>Date</th>
				</tr>
			</thead>
			<tbody>
			<?php
			for($i = 0; $i < mysqli_num_rows($result); $i++){
				while($query_row = mysqli_fetch_assoc($result)){
			?>
				<tr>
					<td>
						<a href="book.php?bookisbn=<?php echo $query_row['book_isbn']; ?>">
							<img style="height:100px;width:80px;border-radius:4px;" class="img-responsive img-thumbnail" src="./bootstrap/img/<?php echo $query_row['book_image']; ?>" alt="<?php echo htmlspecialchars($query_row['book_title']); ?>">
						</a>
					</td>
					<td><?php echo $query_row['quantity']; ?></td>
					<td><?php echo $query_row['date']; ?></td>
				</tr>
			<?php
				}
			}
			?>
			</tbody>
		</table>
	</div>
	<?php
	}
	}
	?>
  </div>
</div>
<?php
	} else {
?>
  <div class="empty-cart">
    <span class="glyphicon glyphicon-shopping-cart"></span>
    <p>Your cart is empty! Please make sure you add some books in it!</p>
    <a href="books.php" class="btn btn-primary btn-lg">
      <span class="glyphicon glyphicon-book"></span> Browse Books
    </a>
  </div>
<?php
	}
	if(isset($conn)){ mysqli_close($conn); }
	require_once "./template/footer.php";
?>