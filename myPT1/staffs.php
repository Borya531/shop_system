<!DOCTYPE html>
<html>
<head>
  <title>My Pokemon Collectibles Shop System : Staffs</title>
</head>
<body>
  <center>
    <a href="index.php">Home</a> |
    <a href="products.php">Products</a> |
    <a href="customers.php">Customers</a> |
    <a href="staffs.php">Staffs</a> |
    <a href="orders.php">Orders</a>
    <hr>
    <form action="staffs.php" method="post">
      Staff ID: 
      <input name="staffID" type="text"> <br>
      First Name: 
      <input name="firstname" type="text"> <br>
      Last Name: 
      <input name="lastname" type="text"> <br>
      Gender: 
      <input name="gender" type="radio" value="Male"> Male
      <input name="gender" type="radio" value="Female"> Female <br>
      Phone Number: 
      <input name="phone" type="text"> <br>
      Email Address: 
      <input name="email" type="text"> <br>
      <button type="submit" name="create">Create</button>
      <button type="reset">Clear</button>
    </form>
    <hr>
    <table border="1">
      <tr>
        <td>Staff ID</td>
        <td>First Name</td>
        <td>Last Name</td>
        <td>Gender</td>
        <td>Phone Number</td>
        <td>Email Address</td>
        <td></td>
      </tr>
      <tr>
        <td>S101</td>
        <td>Larry</td>
        <td>Bay</td>
        <td>Male</td>
        <td>013-3922010</td>
        <td>larry.bay@pokemon.com</td>
        <td>
          <a href="staffs.php">Edit</a>
          <a href="staffs.php">Delete</a>
        </td>
      </tr>
      <tr>
        <td>S102</td>
        <td>James</td>
        <td>Martin</td>
        <td>Male</td>
        <td>019-8321266</td>
        <td>james.martin@pokemon.com</td>
        <td>
          <a href="staffs.php">Edit</a>
          <a href="staffs.php">Delete</a>
        </td>
      </tr>
    </table>
  </center>
</body>
</html>