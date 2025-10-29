

<html>

<head>
</head>

<body>


<?php

		if(isset($_REQUEST["Pid"])      &&  !isset($_REQUEST["submit"])      )
		{
							$Pid = $_REQUEST["Pid"];

							$qry = "Select * From ProductTB where Pid=$Pid";
							$con  = new mysqli("localhost" , "root" , "" , "devdb");
							$result = $con->query( $qry );
							if($result->num_rows > 0)
							{

								if( $row = $result->fetch_assoc() )
								{
									echo"<form action='#'>";


									echo"<table>";
									echo"<tr><td>Product ID</td>				<td><input type=text name=Pid 				value='". $row["Pid"] ."' /></td></td>";
									echo"<tr><td>Product Name</td>		<td><input type=text name=pname 			value='". $row["Name"] ."' /></td></td>";
									echo"<tr><td>Description</td>				<td><input type=text name=descp  			value='". $row["Description"] ."' /></td></td>";
									echo"<tr><td>Company</td>				<td><input type=text name=company  		value='". $row["Company"] ."' /></td></td>";
									echo"<tr><td>Price</td>						<td><input type=text name=price  			value='". $row["Price"] ."' /></td></td>";
									echo"<tr><td>Quantity</td>					<td><input type=text name=qty  				value='". $row["Quantity"] ."' /></td></td>";
									echo"<tr>	<td colspan=2><input type='submit' name='submit' value='Delete Product' /><input type='reset' value='Clear' /></td></td>";
									echo"</table>";
								}
							}
							else
							echo("No product found.");

							$con->close();


		}



		else if(isset($_REQUEST["Pid"])      &&  isset($_REQUEST["submit"])      )
		{

			$Pid = $_REQUEST["Pid"];

			$name = $_REQUEST["pname"];
			$description = $_REQUEST["descp"];
			$company = $_REQUEST["company"];
			$price = $_REQUEST["price"];
			$qty = $_REQUEST["qty"];

			$qry = "Delete from ProductTB  where Pid = $Pid;";

			$con  = new mysqli("localhost" , "root" , "" , "devdb");

			$result = $con->query( $qry );

			if($result > 0)
			echo("Product deleted.<a href='ShowProduct.php'> Back </a>");
			else
			echo("Error: Product not deleted.");

			$con->close();

		}



?>


</form>

</body>


