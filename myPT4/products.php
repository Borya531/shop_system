<?php
  session_start();
 
  // 1. 检查是否登录
  if (!isset($_SESSION['logged_in'])) {
      header("Location: login.php");
      exit();
  }
 
  include_once 'products_crud.php';
?>
 
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My Pokemon Collectibles Shop System : Products</title>
  
  <link href="css/bootstrap.min.css" rel="stylesheet">
 
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.bootstrap.min.css">
 
  <style>
      /* 稍微调整一下按钮和搜索框的间距，让它们好看点 */
      .dt-buttons { margin-bottom: 10px; }
  </style>
</head>
<body>
 
 <?php include_once 'nav_bar.php'; ?>
 
<div class="container-fluid">
  
  <div class="row">
    <div class="col-xs-12 col-sm-8 col-sm-offset-2 col-md-6 col-md-offset-3">
      <div class="page-header">
        <h2>Create New Product</h2>
      </div>
 
      <?php if (isset($_SESSION['user_level']) && $_SESSION['user_level'] == 'Admin') { ?>
 
      <form action="products.php" method="post" class="form-horizontal">
        <div class="form-group">
            <label for="productid" class="col-sm-3 control-label">ID</label>
            <div class="col-sm-9">
            <input name="pid" type="text" class="form-control" id="productid" placeholder="Product ID" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_product_num']; ?>" required> 
            </div>
        </div>
        <div class="form-group">
            <label for="productname" class="col-sm-3 control-label">Name</label>
            <div class="col-sm-9">
            <input name="name" type="text" class="form-control" id="productname" placeholder="Product Name" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_product_name']; ?>" required>      
            </div>
        </div>
        <div class="form-group">
            <label for="productprice" class="col-sm-3 control-label">Price</label>
            <div class="col-sm-9">
            <input name="price" type="number" class="form-control" id="productprice" placeholder="Product Price" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_product_price']; ?>" min="0.0" step="0.01" required> 
            </div>
        </div>
        <div class="form-group">
           <label for="productseries" class="col-sm-3 control-label">Series</label>
           <div class="col-sm-9">
             <select name="series" class="form-control" id="productseries" required>
               <option value="">Please select</option>
               <option value="Pokemon" <?php if(isset($_GET['edit'])) if($editrow['fld_product_series']=="Pokemon") echo "selected"; ?>>Pokemon</option>
               <option value="Let's go! Eevee" <?php if(isset($_GET['edit'])) if($editrow['fld_product_series']=="Let's go! Eevee") echo "selected"; ?>>Let's go! Eevee</option>
               <option value="Pokemon leisure time" <?php if(isset($_GET['edit'])) if($editrow['fld_product_series']=="Pokemon leisure time") echo "selected"; ?>>Pokemon leisure time</option>
             </select>
           </div>
       </div>    
       <div class="form-group">
        <label for="producttype" class="col-sm-3 control-label">Product Type</label>
        <div class="col-sm-9">
          <div class="radio">
            <label>
              <input name="type" type="radio" id="producttype" value="Scene garage kits" <?php if(isset($_GET['edit'])) if($editrow['fld_product_type']=="Scene garage kits") echo "checked"; ?> required> Scene garage kits
            </label>
          </div>
          <div class="radio">
            <label>
              <input name="type" type="radio" id="producttype" value="Blind Box garage kits" <?php if(isset($_GET['edit'])) if($editrow['fld_product_type']=="Blind Box garage kits") echo "checked"; ?>> Blind Box garage kits 
            </label>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label for="productsize" class="col-sm-3 control-label">Product Size</label>
        <div class="col-sm-9">
          <input name="size" type="radio" value="small" <?php if(isset($_GET['edit'])) if($editrow['fld_product_size']=="small") echo "checked"; ?>> small
          <input name="size" type="radio" value="medium" <?php if(isset($_GET['edit'])) if($editrow['fld_product_size']=="medium") echo "checked"; ?>> medium 
          <input name="size" type="radio" value="large" <?php if(isset($_GET['edit'])) if($editrow['fld_product_size']=="large") echo "checked"; ?>> large 
        </div>
      </div>
      <div class="form-group">
          <label for="productq" class="col-sm-3 control-label">Quantity</label>
          <div class="col-sm-9">
            <input name="quantity" type="number" class="form-control" id="productq" placeholder="Product Quantity" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_product_quantity']; ?>" min="0" required> 
          </div>
      </div>
      <div class="form-group">
        <label for="productheight" class="col-sm-3 control-label">Product Height</label>
        <div class="col-sm-9"> 
          <select name="height" class="form-control" id="productheight" required>
            <option value="">Please select</option>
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
          </select> 
        </div>
      </div>
      <div class="form-group">
        <div class="col-sm-offset-3 col-sm-9">
        <?php if (isset($_GET['edit'])) { ?>
          <input type="hidden" name="oldpid" value="<?php echo $editrow['fld_product_num']; ?>">
          <button class="btn btn-default" type="submit" name="update"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Update</button>
        <?php } else { ?>
          <button class="btn btn-default" type="submit" name="create"><span class="glyphicon glyphicon-plus" aria-hidden="true"></span> Create</button>
        <?php } ?>
          <button class="btn btn-default" type="reset"><span class="glyphicon glyphicon-erase" aria-hidden="true"></span> Clear</button>
        </div>
      </div>
      </form>
 
      <?php } else { ?>
        <div class="alert alert-info">
          <strong>Notice:</strong> You are logged in as Non-Admin. You can view the list but cannot create, edit or delete products.
        </div>
      <?php } ?>
      
    </div>
  </div>
  
  <hr> <div class="row">
    <div class="col-xs-12 col-sm-10 col-sm-offset-1 col-md-8 col-md-offset-2">
      <div class="page-header">
        <h2>Products List</h2>
      </div>
      
      <table id="product_table" class="table table-striped table-bordered">
        <thead>
          <tr>
            <th>Product ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Brand</th>
            <th>Options</th>
          </tr>
        </thead>
        <tbody>
        <?php
        // Read
        try {
          $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
          $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
          $stmt = $conn->prepare("SELECT * FROM tbl_products_a199589"); 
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
            <a href="javascript:void(0);" data-href="products_details.php?pid=<?php echo $readrow['fld_product_num']; ?>" class="btn btn-warning btn-xs openBtn">Details</a>
 
            <?php if (isset($_SESSION['user_level']) && $_SESSION['user_level'] == 'Admin') { ?>
              <a href="products.php?edit=<?php echo $readrow['fld_product_num']; ?>" class="btn btn-success btn-xs" role="button"> Edit</a>
              <a href="products.php?delete=<?php echo $readrow['fld_product_num']; ?>" onclick="return confirm('Are you sure to delete?');" class="btn btn-danger btn-xs" role="button">Delete</a>
            <?php } ?>
          </td>
        </tr>
        <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
 
</div>
 
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Product Details</h4>
      </div>
      <div class="modal-body">
        </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
 
<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
 
<script>
$(document).ready(function() {
    
    // 初始化 DataTable
    var table = $('#product_table').DataTable({
        "order": [[ 1, "asc" ]],
        "pageLength": 5,
        "lengthMenu": [
            [5, 10, 20, 30, -1],
            [5, 10, 20, 30, "All"]
        ],
        dom: 'Blfrtip',
        buttons: [
            {
                extend: 'excelHtml5',
                text: 'Export to Excel',
                className: 'btn btn-success btn-sm'
            },
        ]
    });

    // 【关键修改】使用事件委托
    // 不要写 $('.openBtn').on('click', ...)
    // 要写 $('body').on('click', '.openBtn', ...)
    
    $('body').on('click', '.openBtn', function(){
        var dataURL = $(this).attr('data-href');
        $('.modal-body').load(dataURL, function(){
            $('#myModal').modal({show:true});
        });
    }); 
});
</script>
 
</body>
</html>