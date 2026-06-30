
<?php
// oturum işlemlerini başlat
session_start();

// sepeti boşalt
session_destroy();

include "header.php";
?>

<div class="container mt-5 mb-5">
	<div class="col-md-12">
		<h2>Siparişiniz alındı!</h2>
		<hr>
		<!-- tell the user order has been placed -->
		<div class="alert alert-success">
			<strong>Bizi tercih ettiğiniz için teşekkür ederiz!</strong> Teslimatınız en kısa süre içinde belirttiğiniz adrese yapılacaktır.
		</div>
	</div>
</div>

<?php
include "footer.php";
?>

<!-- 
https://www.codeofaninja.com/2014/09/php-shopping-cart-tutorial-using-cookies.html

Add your $_POST/$_GET data into the cart array.

$cart = [];
If your moving to a new page then serialize cart array and add to the setcookie() function. 
Doing it this way you can have multiple items in your cart under one cookie.

setcookie('cart', 'serialize($cart)', time() + 60*100000, '/'); 
You can then access the cart array by using unserialize() on the cookie.

$newarray = unserialize($_COOKIE['cart']);
You can then expire the cookie after the purchase is complete.

setcookie('cart', 'serialize($cart)', time() - 60*100000, '/'); -->