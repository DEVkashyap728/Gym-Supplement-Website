<!DOCTYPE html>
<html>
<head>
<style>
body {
  font-family: Arial, sans-serif;
}

.container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
}

.card {
  width: 300px;
  height:450px;
  margin: 10px;
  border: 1px solid #ccc;
  border-radius: 5px;
  padding: 15px;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
  background-color: #fff;
}

.card img {
  width: 100%;
  height: auto;
  margin-bottom: 10px;
}

.card .title {
  font-size: 18px;
  font-weight: bold;
  margin-bottom: 5px;
}

.card .price {
  font-size: 16px;
  color: #333;
  margin-bottom: 5px;
}

.card .discount {
  font-size: 14px;
  color: #008000;
  margin-bottom: 5px;
}

.card .button {
  display: inline-block;
  padding: 10px 20px;
  background-color: #f5c600;
  color: #fff;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

.card .button:hover {
  background-color: #e0b400;
}
</style>
</head>
<body>

<div class="container">
  <div class="card">
    <a href="Creatine_1.php"><img src="Creatine_1.jpg" alt="Product 1"></a>
    <div class="title">MuscleBlaze Creatine Monohydrate CreAMP, 250 g (0.55 lb)	 </div>
    <div class="price">₹899</div>
    
  </div>
  
  <div class="card">
    <a href="Creatine_2.php"><img src="61ZW81nrUgL.jpg" alt="Product 1"></a>
    <div class="title">MuscleBlaze Creatine Monohydrate CreAMP, 100 g (0.22 lb) </div>
    <div class="price">₹525</div>
    
  </div>

  


</div>

</body>
</html>