

<html>

<head>
</head>

<body>


<?php


			$qry = "Select * From ProductTB";
			$con  = new mysqli("localhost" , "root" , "" , "devdb");
			$result = $con->query( $qry );
			if($result->num_rows > 0)
			{

				echo("<table width='50%' cellpadding=5 cellspacing=0 border=2 align=center >");
				echo("<tr><th>Product ID</th><th>Name</th><th>Description</th><th>Company</th><th>Price</th><th>Quantity</th><th>Update</th><th>Delete</th></tr>");

				while( $row = $result->fetch_assoc() )
				echo( "<tr><td>" . $row["Pid"] . "</td><td>" .  $row["Name"] . "</td><td>" .  $row["Description"]  . "</td><td>" .     $row["Company"]   . "</td><td>" .    $row["Price"] . "</td><td>" .    $row["Quantity"] . "</td> <td><a href='UpdateProduct.php?Pid=". $row["Pid"]  ."'> Update </a></td><td><a href='DeleteProduct.php?Pid=". $row["Pid"]  ."'> Delete </a></td>   </tr>" );

				echo("</table>");

			}
			else
			echo("No product found.");

			$con->close();





?>


</form>

</body>


