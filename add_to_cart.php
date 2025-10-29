<!DOCTYPE html>
<html lang="en">
<head>
    <title>SIGN UP</title>
    <link rel="stylesheet" href="add_to_cart.css">
</head>
<body>
<form action="#" method="GET">  
 
		<div class="form">
                    <h2>BUY NOW </h2>
					<input type="text" name="Name" placeholder="Enter Your Name Here">
					<input type="email" name="Email" placeholder="Enter Email Here">
                    <input type="number" name="Phone" placeholder="Enter Contact Number Here">
					<input type="text" name="address" placeholder="Enter Address Here"><br>
					<input type="number" name="pin" placeholder="Enter Pin code Here"><br>
					
					<button class="btnn" type ="submit" NAME="done"><a href="#">DONE</a></button>
					<button class="btnn" type ="submit" NAME=""><a href="home_page.php">back</a></button>
					
					<?php


		if(isset($_REQUEST["done"]))
		{
			
			$name=$_REQUEST["Name"];
			$email=$_REQUEST["Email"];
			$number=$_REQUEST["Phone"];
			$address=$_REQUEST["address"];
			$pin=$_REQUEST["pin"];
			
			
			$qry="insert into Add_customer_address(Name,Email,Phone,address,pin) values('$name','$email','$number','$address','$pin');";
			
			
			
			$con=new mysqli("localhost","root","","devdb");
			
			$result=$con->query($qry);
			
			if($result>0)
				echo(" Address added ");
			else
				echo("");
			
			$con->close();
		}


?>

                    
                    
		</div>
	





</form>


