<html>
<body>
<link rel="stylesheet" href="home_page.css">
<!-----------------------------------------<!-->


	<?php include("logo.php");?>


<!-----------------------------------------<!-->


<!-----------------------------------------<!-->
<table width='100%'  style="background-color:rgb(254,188,219); border-radius: 300PX; border:2px solid rgb(254, 86, 132);" >
<br>
<tr height='60'>
<td colspan=3>

<?php include("menu.php");?>

</td></tr>
</table>
<!-----------------------------------------<!-->


<!-----------------------------------------<!-->
<table width='100%' border='2' style="background-color: rgb(195, 195, 195);">
<br>
<tr height='350'>
<td colspan=3>
<style>




.mySlides {
  display: none;
}


.prev, .next {
  cursor: pointer;
  position: absolute;
  top: 50%;
  width: auto;
  margin-top: -22px;
  padding: 16px;
  color: white;
  font-weight: bold;
  font-size: 18px;
  transition: 0.6s ease;
  border-radius: 0 3px 3px 0;
}

 
.next {
  right: 0;
  border-radius: 3px 0 0 3px;
}

 
.prev:hover, .next:hover {
  background-color: rgba(0,0,0,0.8);
}

 
.text {
  color: #f2f2f2;
  font-size: 15px;
  padding: 8px 12px;
  position: absolute;
  bottom: 8px;
  width: 100%;
  text-align: center;
}

 
.numbertext {
  color: #f2f2f2;
  font-size: 12px;
  padding: 8px 12px;
  position: absolute;
  top: 0;
}

 
.dot {
  cursor: pointer;
  height: 15px;
  width: 15px;
  margin: 0 2px;
  background-color: #bbb;
  border-radius: 50%;
  display: inline-block;
  transition: background-color 0.6s ease;
}

.active, .dot:hover {
  background-color: #717171;
}

/* Fading animation */
.fade {
  -webkit-animation-name: fade;
  -webkit-animation-duration: 1.5s;
  animation-name: fade;
  animation-duration: 1.5s;
}

@-webkit-keyframes fade {
  from {opacity: .4} 
  to {opacity: 1}
}

@keyframes fade {
  from {opacity: .4} 
  to {opacity: 1}
}
</style>

<div class="mySlides fade">
		 
		  <img src="download (2).jpeg" style="width:100%;height:350px;">
		  
		</div>

		<div class="mySlides fade">
		  
		  <img src="download (3).jpeg" style="width:100%;height:350px;">
		  
		</div>

		<div class="mySlides fade">
		  
		  <img src="download (4).jpeg" style="width:100%;height:350px;">
		  
		</div>

		<div class="mySlides fade">
		  
		  <img src="download (5).jpeg" style="width:100%;height:350px;">
		  
		</div>

		<div class="mySlides fade">
		 
		  <img src="images.jpeg" style="width:100%;height:350px;">
		  
		</div>

		<!-- Next and previous buttons -->
		<a class="prev" onclick="plusSlides(-1)">❮</a>
		<a class="next" onclick="plusSlides(1)">❯</a>
</div>
<br>

<!-- The dots/circles -->
<div style="text-align:center">
  <span class="dot" onclick="currentSlide(1)"></span>
  <span class="dot" onclick="currentSlide(2)"></span>
  <span class="dot" onclick="currentSlide(3)"></span>
  <span class="dot" onclick="currentSlide(4)"></span>
  <span class="dot" onclick="currentSlide(5)"></span>
  
</div>

<script>
var slideIndex = 1;
showSlides(slideIndex);

// Next/previous controls
function plusSlides(n) {
  showSlides(slideIndex += n);
}

// Thumbnail image controls
function currentSlide(n) {
  showSlides(slideIndex = n);
}

function showSlides(n) {
  var i;
  var slides = document.getElementsByClassName("mySlides");
  var dots = document.getElementsByClassName("dot");
  if (n > slides.length) {slideIndex = 1}    
  if (n < 1) {slideIndex = slides.length}
  for (i = 0; i < slides.length; i++) {
      slides[i].style.display = "none";  
  }
  for (i = 0; i < dots.length; i++) {
      dots[i].className = dots[i].className.replace(" active", "");
  }
  slides[slideIndex-1].style.display = "block";  
  dots[slideIndex-1].className += " active";
}
</script>

</td></tr>
</table>
<!-----------------------------------------<!-->


<!-----------------------------------------<!-->
<br><br><br><br>
<h2>SHOP BY LEVEL</H2>

<table width='100%'>
	<tr height='250'><td>
		<div class="container">
			<div class ="box1"><a href="under4999.php"><img src="beginner.jpeg" class="photos"> </a></div>
			<div class ="box2"> <a href="under2999.php"><img src="intermediate.jpeg" class="photos"></a></div>
			<div class ="box3"> <a href ="under1999.php"><img src="advanced.jpeg" class="photos"></a></div>
		</div>
	</tr></td>	
</table>
<!-----------------------------------------<!-->


<!-----------------------------------------<!-->
<br><br><br><br>
<h2>FITNESS BRACKET</h2>
<table width='100%'>
	<tr height='250'><td style="background-image: url('Untitled design.jpg'); height:100%; width:100%;">
		<div class="container1">
			<div class ="box-1"><a href="under4999.php"><img src="PRICE1.jpg" CLASS="PHOTOS-PRICE"></div>
			<div class ="box-2"><a href="under3999.php"><img src="PRICE2.jpg" CLASS="PHOTOS-PRICE"></div>
			<div class ="box-3"><a href="under2999.php"><img src="PRICE3.jpg" CLASS="PHOTOS-PRICE"></div>
			<div class ="box-4"><a href="under1999.php"><img src="PRICE4.jpg" CLASS="PHOTOS-PRICE"></div>
		</div>
	</tr></td>	
</table>
<!-----------------------------------------<!-->
<!-----------------------------------------<!-->

<br><br><br><br><br><br>
<table width='100%' style="background-color:rgb(3,3,3);">
<tr height='130'><td>
<img src="lable.jpg" height="100%" width="100%">	
</td></tr>
</table>
<!-----------------------------------------<!-->

<!-----------ABOUT------------------------------<!-->



<?php include("about.php");?>






</DIV>
</td></tr>
</table>
<!-----------------------------------------<!-->
</body>
</html>