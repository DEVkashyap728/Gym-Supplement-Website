

<html>

<head>
</head>

<body>


<?php


			$qry = "Select * From Add_customer_address";
			$con  = new mysqli("localhost" , "root" , "" , "devdb");
			$result = $con->query( $qry );
			if($result->num_rows > 0)
			{

				echo("<table width='50%' cellpadding=5 cellspacing=0 border=2 align=center >");
				echo("<tr><th>customer  ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Address</th><th>pin code </th>");

				while( $row = $result->fetch_assoc() )
				echo( "<tr><td>" . $row["customer_id"] . "</td><td>" .  $row["Name"] . "</td><td>" .  $row["Email"]  . "</td><td>" .     $row["Phone"]   . "</td><td>" .    $row["address"] . "</td><td>" .    $row["pin"] . "</td> ");

				echo("</table>");

			}
			else
			echo("No product found.");

			$con->close();





?>


</form>

</body>


