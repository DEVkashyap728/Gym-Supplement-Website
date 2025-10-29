<div class="container1">
		<div class="H-1">
		<img src="logo.jpg"  width="100%" height="100%" >
		</div>
		

		<div class="H-2">
		<input type="search" id="search-input" placeholder="Search..."></div>
		<div class="H-3">
			<a href="--------------------------------">
			<img src="cart.png" width="50%" height="50%">
			</a>
		</div>
		<div class="H-4">
			<?php

				session_start();
				
				if(isset($_SESSION["email"]))
				{
					if($_SESSION["role"]=="customer"){
						echo(" HELLO<br>");
						
					}		
					
					else if($_SESSION["role"]=="admin"){
						echo("admin");	
					}
					
					echo $_SESSION["name"];
					//echo("<form method='POST'><button class='button' style='cursor: pointer;'>logout</button></form></div>");
					
					echo " <form method='post' style='display:inline;'><button class='button' type='submit' name='logout' style='cursor: pointer;'>logout</button></form></div>";
					

				   if (isset($_REQUEST['logout'])) {
							session_unset();
							session_destroy();
							header("Location: home_page.php");
							exit();
					}
					
					
					
				}
				
				else{
				echo("<a href ='login_page.php'>");
				 
				echo("<button class='button' style='cursor: pointer;'>login</button></div>");
				echo("</a>");
				}
			?>
			
	</div>