<?php
  include_once 'database.php';
?>
<?php
try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $conn->prepare("SELECT * FROM tbl_orders_a199589, tbl_staffs_a199589,
      tbl_customers_a199589, tbl_orders_details_a199589 WHERE
      tbl_orders_a199589.fld_staff_num = tbl_staffs_a199589.fld_staff_num AND
      tbl_orders_a199589.fld_customer_num = tbl_customers_a199589.fld_customer_num AND
      tbl_orders_a199589.fld_order_num = tbl_orders_details_a199589.fld_order_num AND
      tbl_orders_a199589.fld_order_num = :oid");
  $stmt->bindParam(':oid', $oid, PDO::PARAM_STR);
    $oid = $_GET['oid'];
  $stmt->execute();
  $readrow = $stmt->fetch(PDO::FETCH_ASSOC);
  }
catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
$conn = null;
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
  <title>My Pokemon Collectibles Shop : Invoice</title>
  <!-- Bootstrap -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
 
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->  
</head>
<body>

<div class="row">
<div class="col-xs-6 text-center">
  <br>
    <img src="logo.png" width="60%" height="60%">
</div>
<div class="col-xs-6 text-right">
  <h1>INVOICE</h1>
  <h5>Order: <?php echo $readrow['fld_order_num'] ?></h5>
  <h5>Date: <?php echo $readrow['fld_order_date'] ?></h5>
</div>
</div>

<hr>
<div class="row">
  <div class="col-xs-5">
    <div class="panel panel-default">
      <div class="panel-heading">
        <h4>From: My Pokemon Collectibles Shop Sdn. Bhd.</h4>
      </div>
      <div class="panel-body">
        <p>
        Pokemon Collectibles Shop Sdn. Bhd. <br>
        123 Elm Street <br>
        Green Valley Plaza, Lot5, 56000 <br>
        State: open <br>
        </p>
      </div>
    </div>
  </div>

<div class="row">
  <div class="col-xs-10 col-xs-offset-1">

    <table class="table table-bordered table-striped" style="width:100%;">
      <tr>
        <th>No</th>
        <th>Product</th>
        <th>Quantity</th>
        <th>Price(RM)/Unit</th>
        <th>Total(RM)</th>
      </tr>
      <?php
      $grandtotal = 0;
      $counter = 1;
      try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
          $stmt = $conn->prepare("SELECT * FROM tbl_orders_details_a199589,
            tbl_products_a199589 where 
            tbl_orders_details_a199589.fld_product_num = tbl_products_a199589.fld_product_num AND
            fld_order_num = :oid");
        $stmt->bindParam(':oid', $oid, PDO::PARAM_STR);
          $oid = $_GET['oid'];
        $stmt->execute();
        $result = $stmt->fetchAll();
      }
      catch(PDOException $e){
            echo "Error: " . $e->getMessage();
      }
      foreach($result as $detailrow) {
      ?>
      <tr>
        <td><?php echo $counter; ?></td>
        <td><?php echo $detailrow['fld_product_name']; ?></td>
        <td class="text-right"><?php echo $detailrow['fld_order_detail_quantity']; ?></td>
        <td class="text-right"><?php echo $detailrow['fld_product_price']; ?></td>
        <td class="text-right"><?php echo (float)$detailrow['fld_product_price']* (int)$detailrow['fld_order_detail_quantity']; ?></td>
      </tr>
      <?php
        $grandtotal = $grandtotal + (float)$detailrow['fld_product_price']*(int)$detailrow['fld_order_detail_quantity'];
        $counter++;
      } // while
      ?>
      <tr>
        <td colspan="4" class="text-right">Grand Total</td>
        <td class="text-right"><?php echo $grandtotal ?></td>
      </tr>
    </table>
  </div>
</div>

<div class="row">
  <div class="col-xs-5">
    <div class="panel panel-default">
      <div class="panel-heading">
        <h4>Bank Details</h4>
      </div>
      <div class="panel-body">
        <p>Your Name</p>
        <p>Bank Name</p>
        <p>SWIFT : </p>
        <p>Account Number : </p>
        <p>IBAN : </p>
      </div>
    </div>
    </div>
  <div class="col-xs-7">
    <div class="span7">
      <div class="panel panel-default">
        <div class="panel-heading">
          <h4>Contact Details</h4>
        </div>
        <div class="panel-body">
          <p> Staff: <?php echo $readrow['fld_staff_fname']." ".$readrow['fld_staff_lname'] ?> </p>
          <p> Email: <?php echo $readrow['fld_staff_email'] ?> </p>
          <p><br></p>
          <p><br></p>
          <p>Computer-generated invoice. No signature is required.</p>
        </div>
      </div>
    </div>
  </div>
</div>
 

</body>
</html>