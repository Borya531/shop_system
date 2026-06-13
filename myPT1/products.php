<!DOCTYPE html>
<html>
<head>
  <title>My Pokemon Collectibles Shop System : Products</title>
</head>
<body>
  <center>
    <a href="index.php">Home</a> |
    <a href="products.php">Products</a> |
    <a href="customers.php">Customers</a> |
    <a href="staffs.php">Staffs</a> |
    <a href="orders.php">Orders</a>
    <hr>
    <form action="products.php" method="post">
      Product ID: 
      <input name="productID" type="text"> <br>
      Name: 
      <input name="name" type="text"> <br>
      Price: 
      <input name="price" type="text"> <br>
      Series: 
      <select name="series">
        <option value="Pokemon">Pokemon</option>
        <option value="Let's go! Eevee">Let's go! Eevee</option>
        <option value="Pokemon leisure time">Pokemon leisure time</option>
      </select> <br>
      Type: 
      <input name="type" type="radio" value="Scene garage kits"> Scene garage kits
      <input name="type" type="radio" value="Blind Box garage kits"> Blind Box garage kits <br>
      Size: 
      <input name="size" type="radio" value="small"> small
      <input name="size" type="radio" value="medium"> medium 
      <input name="size" type="radio" value="large"> large <br>
      Product Height: 
      <select name="height">
        <option value="6 CM">6 CM</option>
        <option value="8 CM">8 CM</option>
        <option value="8.9 CM">8.9 CM</option>
        <option value="9.3 CM">9.3 CM</option>
        <option value="9.7 CM">9.7 CM</option>
        <option value="10 CM">10 CM</option>
        <option value="10.2 CM">10.2 CM</option>
        <option value="13 CM">13 CM</option>
        <option value="14 CM">14 CM</option>
        <option value="15 CM">15 CM</option>
        <option value="16 CM">16 CM</option>
        <option value="17 CM">17 CM</option>
        <option value="18 CM">18 CM</option>
      </select> <br>
      Quantity: 
      <input name="quantity" type="text"> <br>
      <button type="submit" name="create">Create</button>
      <button type="reset">Clear</button>
    </form>
    <hr>
    <table border="1">
      <tr>
        <td>Product ID</td>
        <td>Product Name</td>
        <td>Product Price</td>
        <td>Product Series</td>
        <td></td>
      </tr>
      <tr>
        <td>A101</td>
        <td>Bulbasaur</td>
        <td>59</td>
        <td>Pokemon</td>
        <td>
          <a href="products_details.php">Details</a>
          <a href="products.php">Edit</a>
          <a href="products.php">Delete</a>
        </td>
      </tr>
      <tr>
        <td>A102</td>
        <td>Charmander</td>
        <td>59</td>
        <td>Pokemon</td>
        <td>
          <a href="products_details_A102.php">Details</a>
          <a href="products.php">Edit</a>
          <a href="products.php">Delete</a>
        </td>
      </tr>
      <tr>
        <td>A103</td>
        <td>Piplup</td>
        <td>59</td>
        <td>Pokemon</td>
        <td>
          <a href="products_details_A103.php">Details</a>
          <a href="products.php">Edit</a>
          <a href="products.php">Delete</a>
        </td>
      </tr>
      <tr>
        <td>A104</td>
        <td>Mew</td>
        <td>59</td>
        <td>Pokemon</td>
        <td>
          <a href="products_details_A104.php">Details</a>
          <a href="products.php">Edit</a>
          <a href="products.php">Delete</a>
        </td>
      </tr>
      <tr>
        <td>A105</td>
        <td>Meowth</td>
        <td>59</td>
        <td>Pokemon</td>
        <td>
          <a href="products_details_A105.php">Details</a>
          <a href="products.php">Edit</a>
          <a href="products.php">Delete</a>
        </td>
      </tr>
      <tr>
        <td>A106</td>
        <td>Mewtwo</td>
        <td>59</td>
        <td>Pokemon</td>
        <td>
          <a href="products_details_A106.php">Details</a>
          <a href="products.php">Edit</a>
          <a href="products.php">Delete</a>
        </td>
      </tr>
      <tr>
        <td>A107</td>
        <td>Gyarados</td>
        <td>59</td>
        <td>Pokemon</td>
        <td>
          <a href="products_details_A107.php">Details</a>
          <a href="products.php">Edit</a>
          <a href="products.php">Delete</a>
        </td>
      </tr>
      <tr>
        <td>A108</td>
        <td>Sylveon</td>
        <td>59</td>
        <td>Pokemon</td>
        <td>
          <a href="products_details_A108.php">Details</a>
          <a href="products.php">Edit</a>
          <a href="products.php">Delete</a>
        </td>
      </tr>
      <tr>
        <td>A109</td>
        <td>Dragonite</td>
        <td>59</td>
        <td>Pokemon</td>
        <td>
          <a href="products_details_A109.php">Details</a>
          <a href="products.php">Edit</a>
          <a href="products.php">Delete</a>
        </td>
      </tr>
      <tr>
        <td>A110</td>
        <td>Ash-greninja</td>
        <td>59</td>
        <td>Pokemon</td>
        <td>
          <a href="products_details_A110.php">Details</a>
          <a href="products.php">Edit</a>
          <a href="products.php">Delete</a>
        </td>
      </tr>
    </table>
  </center>
</body>
</html>