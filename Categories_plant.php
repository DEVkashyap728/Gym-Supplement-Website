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
    <a href="plant_pro_1.php"><img src="prd_3108491-MuscleBlaze-Plant-Protein-Rich-Chocolate-2.jpg" alt="Product 1"></a>
    <div class="title">MuscleBlaze Plant Protein, 1 kg (2.2 lb), Rich Chocolate</div>
    <div class="price">₹2,159</div>
    
  </div>
  
  <div class="card">
    <a href="plant_pro_2.php"><img src="plant_pro_1kg.jpg" alt="Product 1"></a>
    <div class="title">bGREEN Plant Protein, 1 kg (2.2 lb), Chocolate</div>
    <div class="price">₹2,229</div>
    
  </div>
 
 <div class="card">
    <a href="plant_pro_2.php"><img src="prd_2061242-bGREEN-Plant-Protein-by-MuscleBlaze-1.jpg" alt="Product 1"></a>
    <div class="title">bGREEN Plant Protein, 500 g (1.1 lb), Cafe Mocha</div>
    <div class="price">₹1,329</div>
    
  </div>

  


</div>

</body>
</html>