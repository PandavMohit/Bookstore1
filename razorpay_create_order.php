<?php
session_start();

// Razorpay API credentials
$keyId = "rzp_test_9ADOfemJ9hcVKe"; // Razorpay Test Key ID
$keySecret = "YOUR_RAZORPAY_KEY_SECRET"; // Replace with your Razorpay Key Secret from dashboard

if(isset($_POST['amount'])){
	$amount = intval($_POST['amount']) * 100; // Convert to paise
	
	// Create order via Razorpay API
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, 'https://api.razorpay.com/v1/orders');
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(array(
		'amount' => $amount,
		'currency' => 'INR',
		'receipt' => 'receipt_' . time()
	)));
	curl_setopt($ch, CURLOPT_USERPWD, $keyId . ':' . $keySecret);
	curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
	
	$response = curl_exec($ch);
	curl_close($ch);
	
	$orderData = json_decode($response, true);
	
	if(isset($orderData['id'])){
		echo json_encode(array(
			'status' => 'success',
			'order_id' => $orderData['id'],
			'amount' => $orderData['amount'],
			'currency' => $orderData['currency']
		));
	} else {
		echo json_encode(array(
			'status' => 'error',
			'message' => 'Failed to create order'
		));
	}
} else {
	echo json_encode(array(
		'status' => 'error',
		'message' => 'Amount not provided'
	));
}
?>

