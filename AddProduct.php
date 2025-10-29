

<html>

<head>
</head>

<body>


<form action="#">

<table>
<tr><td>Product Name</td>			<td><input type=text name=pname /></td></td>
<tr><td>Description</td>				<td><input type=text name=descp /></td></td>
<tr><td>Company</td>				<td><input type=text name=company /></td></td>
<tr><td>Price</td>						<td><input type=text name=price /></td></td>
<tr><td>Quantity</td>					<td><input type=text name=qty /></td></td>
<tr>	<td colspan=2><input type="submit" name="submit" value="Add Product" /><input type="reset" value="Clear" /></td></td>
</table>

<?php

		if(isset($_REQUEST["submit"]))
		{
			$name = $_REQUEST["pname"];
			$description = $_REQUEST["descp"];
			$company = $_REQUEST["company"];
			$price = $_REQUEST["price"];
			$qty = $_REQUEST["qty"];

			$qry = "insert into ProductTB(Name,Description,Company,Price,Quantity) values('$name' , '$description' , '$company' , $price , $qty );";


			echo($qry);

			$con  = new mysqli("localhost" , "root" , "" , "devdb");

			$result = $con->query( $qry );

			if($result > 0)
			echo("New product added.");
			else
			echo("Error: Product not added.");

			$con->close();

		}



?>


</form>

</body>


