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
    <a href="Ashwagandha_1.php"><img src="prd_2915091_o.jpg" alt="Product 1"></a>
    <div class="title">MuscleBlaze Koshaveda - Ashwagandha 500mg, 60 table</div>
    <div class="price">₹309</div>
    
  </div>

  <div class="card">
   <a href="Ashwagandha_2.php"> <img src="prd_3036355-Koshaveda-Ashwagandha-by-MuscleBlaze-30-gummies-Cranberry-Mint_o.jpg" alt="Product 1"></a>
    <div class="title">Koshaveda Ashwagandha Gummies Cranberry Mint by MuscleBlaze, 30 gummies</div>
    <div class="price">₹₹499</div>
    
  </div>

  <div class="card">
    <a href="Ashwagandha_3.php"> <img src="prd_3075529-MuscleBlaze-Koshaveda-Ashwagandha-500mg-30-tablets_o.jpg" alt="Product 1"></a>
    <div class="title">MuscleBlaze Koshaveda - Ashwagandha 500mg, 30 tablet(s)</div>
    <div class="price">₹199</div>
    
  </div>
</div>

</body>
</html>