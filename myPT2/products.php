<?php
  include_once 'products_crud.php';
?>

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
      <input name="pid" type="text" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_product_num']; ?>"> <br>
      Name: 
      <input name="name" type="text" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_product_name']; ?>"> <br>
      Price: 
      <input name="price" type="text" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_product_price']; ?>"> <br>
      Series: 
      <select name="series">
        <option value="Pokemon" <?php if(isset($_GET['edit'])) if($editrow['fld_product_series']=="Pokemon") echo "selected"; ?>>Pokemon</option>
        <option value="Let's go! Eevee" <?php if(isset($_GET['edit'])) if($editrow['fld_product_series']=="Let's go! Eevee") echo "selected"; ?>>Let's go! Eevee</option>
        <option value="Pokemon leisure time" <?php if(isset($_GET['edit'])) if($editrow['fld_product_series']=="Pokemon leisure time") echo "selected"; ?>>Pokemon leisure time</option>
      </select> <br>
      Type: 
      <input name="type" type="radio" value="Scene garage kits" <?php if(isset($_GET['edit'])) if($editrow['fld_product_type']=="Scene garage kits") echo "checked"; ?>> Scene garage kits
      <input name="type" type="radio" value="Blind Box garage kits" <?php if(isset($_GET['edit'])) if($editrow['fld_product_type']=="Blind Box garage kits") echo "checked"; ?>> Blind Box garage kits <br>
      Size: 
      <input name="size" type="radio" value="small" <?php if(isset($_GET['edit'])) if($editrow['fld_product_size']=="small") echo "checked"; ?>> small
      <input name="size" type="radio" value="medium" <?php if(isset($_GET['edit'])) if($editrow['fld_product_size']=="medium") echo "checked"; ?>> medium 
      <input name="size" type="radio" value="large" <?php if(isset($_GET['edit'])) if($editrow['fld_product_size']=="large") echo "checked"; ?>> large <br>
      Product Height: 
      <select name="height">
        <option value="6 CM" <?php if(isset($_GET['edit'])) if($editrow['fld_product_height']=="6 CM") echo "selected"; ?>>6 CM</option>
        <option value="8 CM" <?php if(isset($_GET['edit'])) if($editrow['fld_product_height']=="8 CM") echo "selected"; ?>>8 CM</option>
        <option value="8.9 CM" <?php if(isset($_GET['edit'])) if($editrow['fld_product_height']=="8.9 CM") echo "selected"; ?>>8.9 CM</option>
        <option value="9.3 CM" <?php if(isset($_GET['edit'])) if($editrow['fld_product_height']=="9.3 CM") echo "selected"; ?>>9.3 CM</option>
        <option value="9.7 CM" <?php if(isset($_GET['edit'])) if($editrow['fld_product_height']=="9.7 CM") echo "selected"; ?>>9.7 CM</option>
        <option value="10 CM" <?php if(isset($_GET['edit'])) if($editrow['fld_product_height']=="10 CM") echo "selected"; ?>>10 CM</option>
        <option value="10.2 CM" <?php if(isset($_GET['edit'])) if($editrow['fld_product_height']=="10.2 CM") echo "selected"; ?>>10.2 CM</option>
        <option value="13 CM" <?php if(isset($_GET['edit'])) if($editrow['fld_product_height']=="13 CM") echo "selected"; ?>>13 CM</option>
        <option value="14 CM" <?php if(isset($_GET['edit'])) if($editrow['fld_product_height']=="14 CM") echo "selected"; ?>>14 CM</option>
        <option value="15 CM" <?php if(isset($_GET['edit'])) if($editrow['fld_product_height']=="15 CM") echo "selected"; ?>>15 CM</option>
        <option value="16 CM" <?php if(isset($_GET['edit'])) if($editrow['fld_product_height']=="16 CM") echo "selected"; ?>>16 CM</option>
        <option value="17 CM" <?php if(isset($_GET['edit'])) if($editrow['fld_product_height']=="17 CM") echo "selected"; ?>>17 CM</option>
        <option value="18 CM" <?php if(isset($_GET['edit'])) if($editrow['fld_product_height']=="18 CM") echo "selected"; ?>>18 CM</option>
      </select> <br>
      Quantity: 
      <input name="quantity" type="text" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_product_quantity']; ?>"> <br>
      <?php if (isset($_GET['edit'])) { ?>
      <input type="hidden" name="oldpid" value="<?php echo $editrow['fld_product_num']; ?>">
      <button type="submit" name="update">Update</button>
      <?php } else { ?>
      <button type="submit" name="create">Create</button>
      <?php } ?>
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
      <?php
      // Read
      try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
          $stmt = $conn->prepare("SELECT * FROM tbl_products_a199589_pt2");
        $stmt->execute();
        $result = $stmt->fetchAll();
      }
      catch(PDOException $e){
            echo "Error: " . $e->getMessage();
      }
      foreach($result as $readrow) {
      ?>   

      <tr>
       <td><?php echo $readrow['fld_product_num']; ?></td>
        <td><?php echo $readrow['fld_product_name']; ?></td>
        <td><?php echo $readrow['fld_product_price']; ?></td>
        <td><?php echo $readrow['fld_product_series']; ?></td>
        <td>
          <a href="products_details.php?pid=<?php echo $readrow['fld_product_num']; ?>">Details</a>
          <a href="products.php?edit=<?php echo $readrow['fld_product_num']; ?>">Edit</a>
          <a href="products.php?delete=<?php echo $readrow['fld_product_num']; ?>" onclick="return confirm('Are you sure to delete?');">Delete</a>
        </td>
      </tr>
      <?php
      }
      $conn = null;
      ?>
 
    </table>
  </center>
</body>
</html>