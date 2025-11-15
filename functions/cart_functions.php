<?php

	function total_price($cart){
		$price = 0.0;
		if(is_array($cart)){
		  	foreach($cart as $isbn => $qty){
		  		$bookprice = getbookprice($isbn);
		  		if($bookprice){
		  			// Convert to float to ensure numeric operations
		  			$bookprice = (float)$bookprice;
		  			$qty = (int)$qty;
		  			$price += $bookprice * $qty;
		  		}
		  	}
		}
		return $price;
	}

	function total_items($cart){
		$items = 0;
		if(is_array($cart)){
			foreach($cart as $isbn => $qty){
				// Convert to integer to ensure numeric operations
				$items += (int)$qty;
			}
		}
		return $items;
	}
?>