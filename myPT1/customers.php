<!DOCTYPE html>
<html>
<head>
  <title>My Pokemon Collectibles Shop System : Customers</title>
</head>
<body>
  <center>
    <a href="index.php">Home</a> |
    <a href="products.php">Products</a> |
    <a href="customers.php">Customers</a> |
    <a href="staffs.php">Staffs</a> |
    <a href="orders.php">Orders</a>
    <hr>
    <form action="customers.php" method="post">
      Customer ID: 
      <input name="customerID" type="text"> <br>
      First Name: 
      <input name="firstName" type="text"> <br>
      Last Name: 
      <input name="lastName" type="text"> <br>
      Gender: 
      <input name="gender" type="radio" value="Male"> Male
      <input name="gender" type="radio" value="Female"> Female <br>
      Phone Number: 
      <input name="phone" type="text"> <br>
      <button type="submit" name="create">Create</button>
      <button type="reset">Clear</button>
    </form>
    <hr>
    <table border="1">
      <tr>
        <td>Customer ID</td>
        <td>First Name</td>
        <td>Last Name</td>
        <td>Gender</td>
        <td>Phone Number</td>
        <td></td>
      </tr>
      <tr>
        <td>C101</td>
        <td>Olivia</td>
        <td>Parker</td>
        <td>Female</td>
        <td>019-2849132</td>
        <td>
          <a href="customers.php">Edit</a>
          <a href="customers.php">Delete</a>
        </td>
      </tr>
      <tr>
        <td>C102</td>
        <td>Ethan</td>
        <td>Miller</td>
        <td>Male</td>
        <td>011-7226581</td>
        <td>
          <a href="customers.php">Edit</a>
          <a href="customers.php">Delete</a>
        </td>
      </tr>
    </table>
  </center>
</body>
</html>