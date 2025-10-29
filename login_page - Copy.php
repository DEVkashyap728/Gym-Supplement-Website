<!DOCTYPE html>
<html lang="en">
<head>
    <title>FITNESS 14</title>
    <link rel="stylesheet" href="login_page.css">
</head>
<body>

    <div class="main">
        <div class="navbar">
            <div class="icon">
                 <div class ="photo">
			<img width="150" height="160" src="gym.png">
		</div>
				
				
            </div>
			

            <div class="menu">
                <ul>
					<li><a href="#">OFFERS</a></li>
					<li><a href="#">ABOUT</a></li>
                   <li><a href="#">CONTACT</a></li>
				   <li><a href="#">NEAR GYM</a></li>
				   
                </ul>
            </div>

            

        </div>
		
        <div class="content">
            <h1>Whey <br><span></span> <br></h1>
            <p class="par">Unlock your potential and ignite your fitness journey by taking that first step into the gym.<BR> Embrace the challenge, feel the energy, and embark on a transformative path toward a <BR>stronger, healthier you. Let's start this empowering journey together, one workout at a time!</p>

        
		</div>	

                <div class="form">
					<form action="#" method="POST">
                    <h2>Login Here</h2>
                    <input type="text" name="ephone" placeholder="Enter Email or Phone no. Here">
                    <input type="password" name="Password" placeholder="Enter Password Here">
                    
                    
					<?php
					session_start();
					
									
					//===============================================================
					
						if(isset($_REQUEST["ephone"])  && isset($_REQUEST["Password"]))
						{
							
							$ephone=$_REQUEST["ephone"];
							$pwd=$_REQUEST["Password"];
							
							$qry="select * from Add_customer where (Email='$ephone' or Phone='$ephone') and Password='$pwd'";
							
							$con=new mysqli("localhost","root","","devdb");
							$result=$con->query($qry);
							
							if($result->num_rows > 0 )
							{
								$row=$result->fetch_assoc();
								
								$_SESSION["email"]=$row["Email"];
								$_SESSION["phone"]=$row["Phone"];
								$_SESSION["name"]=$row["Name"];
								$_SESSION["role"]=$row["Role"];
								
								if($_SESSION["role"]=="customer")
									header("location:home_page.php");
								else if($_SESSION["role"]=="admin")
									header("location:home_page.php");
								
								
							}
							else 
								echo '<span style="color:white;">Invalid username</span>';
							$con->close();
						}
					
					
					
					?>
					
					<a ><button class="btnn">Login</button></a>

                    <p class="link">Don't have an account<br>
                    <a href="sign_page.php">Sign up </a> here</a></p>
                    
					
					</form>

                    

                </div>
        
                
        
    </div>

</body>
</html>