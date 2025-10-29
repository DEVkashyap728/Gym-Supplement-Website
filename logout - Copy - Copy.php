<?php


				if( isset( $_SESSION["email"]))
				{


					session_unset();
					session_destroy();

					echo("<h2>Logout successfull.....</h2>");
					echo("<a href='Login.php'>Login</a>");

				}


				?>