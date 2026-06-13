<nav class="navbar navbar-default">
  <div class="container-fluid">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="index.php">MyPokemonShop</a>
    </div>

    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
    <ul class="nav navbar-nav">
      <li><a href="index.php">Home</a></li>
    </ul>
      <ul class="nav navbar-nav navbar-right">
        <li>
            <p class="navbar-text">
                Welcome, <?php echo isset($_SESSION['user']['fld_staff_fname']) ? $_SESSION['user']['fld_staff_fname'] : 'Guest'; ?>
            </p>
        </li>

        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Menu <span class="caret"></span></a>
          <ul class="dropdown-menu">
            
            <li><a href="products.php">Products</a></li>
            
            <?php if(isset($_SESSION['user_level']) && $_SESSION['user_level'] == 'Admin') { ?>
                <li><a href="customers.php">Customers</a></li>
                <li><a href="staffs.php">Staffs</a></li>
            <?php } ?>
            
            <li><a href="orders.php">Orders</a></li>
            
            <li role="separator" class="divider"></li>
            
            <li><a href="logout.php">Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>