<div class="menu" style="background-color:rgb(254,188,219);">
			<!--<div class ="menu1"><a href="Categories.php" >
				<button class ="button-menu" style=" cursor: pointer;"><p class="text-menu"><B style="text-align:center;"> CATEGORIES</B></p></button>
					</a>
			</div>!-->
			
			<?php
			if(isset($_SESSION["email"]))
				{
					if($_SESSION["role"]=="customer"){
						echo"<div class ='menu1'><a href='Categories.php' >
						<button class ='button-menu' style=' cursor: pointer;'><p class='text-menu'><B style='text-align:center;'> CATEGORIES</B></p></button>
						</a>
					</div>";
						
					}		
					
					else if($_SESSION["role"]=="admin"){
						
						echo"<div class ='menu1'><a href='Categories.php' >
						<button class ='button-menu' style=' cursor: pointer;'><p class='text-menu'><B style='text-align:center;'> CATEGORIES</B></p></button>
						</a>
					</div>";
						
						echo"<div class ='menu1'><a href='AddProduct.php' >
						<button class ='button-menu' style=' cursor: pointer;'><p class='text-menu'><B style='text-align:center;'> Add Product</B></p></button>
						</a>
					</div>";
							
						echo"<div class ='menu1'><a href='showProduct.php' >
						<button class ='button-menu' style=' cursor: pointer;'><p class='text-menu'><B style='text-align:center;'> Show Product</B></p></button>
						</a>
					</div>";
						echo"<div class ='menu1'><a href='customer_details.php' >
						<button class ='button-menu' style=' cursor: pointer;'><p class='text-menu'><B style='text-align:center;'>customer info</p></button>
						</a>
						</div>";

						
						
						
					}
					
					
				}	
			
			
			
			?>
		</div>
