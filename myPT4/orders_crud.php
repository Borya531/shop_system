<?php
 
include_once 'database.php';
 
$conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 
//Create
if (isset($_POST['create'])) {
 
  try {
 
    // 【修改 1】加入了 fld_order_date 字段
    $stmt = $conn->prepare("INSERT INTO tbl_orders_a199589(fld_order_num, fld_staff_num,
      fld_customer_num, fld_order_date) VALUES(:oid, :sid, :cid, :odate)");
   
    $stmt->bindParam(':oid', $oid, PDO::PARAM_STR);
    $stmt->bindParam(':sid', $sid, PDO::PARAM_STR);
    $stmt->bindParam(':cid', $cid, PDO::PARAM_STR);
    $stmt->bindParam(':odate', $odate, PDO::PARAM_STR);
       
    // 使用 uniqid 生成唯一ID
    $oid = uniqid('O', true);
    $sid = $_POST['sid'];
    $cid = $_POST['cid'];
    // 【修改 2】自动获取当前日期
    $odate = date("Y-m-d");
     
    $stmt->execute();

    // 【修改 3】添加跳转，创建成功后回到订单页
    header("Location: orders.php");
    }
 
  catch(PDOException $e)
  {
      echo "Error: " . $e->getMessage();
  }
}
 
//Update
if (isset($_POST['update'])) {
   
  try {
      // 【安全检查】防止 Non-admin 通过 URL 强行提交 Update 请求
      if (!isset($_SESSION['user_level']) || $_SESSION['user_level'] != 'Admin') {
          die("Access Denied: You do not have permission to update orders.");
      }
 
    $stmt = $conn->prepare("UPDATE tbl_orders_a199589 SET fld_staff_num = :sid,
      fld_customer_num = :cid WHERE fld_order_num = :oid");
   
    $stmt->bindParam(':oid', $oid, PDO::PARAM_STR);
    $stmt->bindParam(':sid', $sid, PDO::PARAM_STR);
    $stmt->bindParam(':cid', $cid, PDO::PARAM_STR);
       
    $oid = $_POST['oid'];
    $sid = $_POST['sid'];
    $cid = $_POST['cid'];
     
    $stmt->execute();
 
    header("Location: orders.php");
    }
 
  catch(PDOException $e)
  {
      echo "Error: " . $e->getMessage();
  }
}
 

//Delete
if (isset($_GET['delete'])) {
 
  try {
    // 【安全检查】防止 Non-admin 通过 URL 强行删除
    // 注意：orders.php 顶部已经开启了 session_start()
    if (!isset($_SESSION['user_level']) || $_SESSION['user_level'] != 'Admin') {
        die("Access Denied: You do not have permission to delete orders.");
    }
 
    $oid = $_GET['delete'];

    // 步骤 1: 先删除该订单下的所有详情 (Order Details)
    $stmt = $conn->prepare("DELETE FROM tbl_orders_details_a199589 WHERE fld_order_num = :oid");
    $stmt->bindParam(':oid', $oid, PDO::PARAM_STR);
    $stmt->execute();
 
    // 步骤 2: 详情删干净后，再删除订单本身 (Order)
    $stmt = $conn->prepare("DELETE FROM tbl_orders_a199589 WHERE fld_order_num = :oid");
    $stmt->bindParam(':oid', $oid, PDO::PARAM_STR);
    $stmt->execute();
 
    header("Location: orders.php");
    
  }
  catch(PDOException $e)
  {
      echo "Error: " . $e->getMessage();
  }
}

 
//Edit
if (isset($_GET['edit'])) {
   
    try {
        // 【安全检查】防止 Non-admin 进入编辑模式
        if (!isset($_SESSION['user_level']) || $_SESSION['user_level'] != 'Admin') {
            die("Access Denied.");
        }
 
    $stmt = $conn->prepare("SELECT * FROM tbl_orders_a199589 WHERE fld_order_num = :oid");
   
    $stmt->bindParam(':oid', $oid, PDO::PARAM_STR);
       
    $oid = $_GET['edit'];
     
    $stmt->execute();
 
    $editrow = $stmt->fetch(PDO::FETCH_ASSOC);
    }
 
  catch(PDOException $e)
  {
      echo "Error: " . $e->getMessage();
  }
}
 
  $conn = null;
?>