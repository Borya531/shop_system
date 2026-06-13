<?php
 
include_once 'database.php';
 
$conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 
//Create (添加新员工)
if (isset($_POST['create'])) {
 
  try {
 
    // 1. 修改 SQL：增加了 password 和 user_level 字段
    $stmt = $conn->prepare("INSERT INTO tbl_staffs_a199589(fld_staff_num, fld_staff_fname, fld_staff_lname,
      fld_staff_gender, fld_staff_phone, fld_staff_email, password, user_level) VALUES(:sid, :fname, :lname, :gender,
      :phone, :email, :pass, :ulevel)");
   
    $stmt->bindParam(':sid', $sid, PDO::PARAM_STR);
    $stmt->bindParam(':fname', $fname, PDO::PARAM_STR);
    $stmt->bindParam(':lname', $lname, PDO::PARAM_STR);
    $stmt->bindParam(':gender', $gender, PDO::PARAM_STR);
    $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    // 2. 绑定新参数
    $stmt->bindParam(':pass', $pass, PDO::PARAM_STR);
    $stmt->bindParam(':ulevel', $ulevel, PDO::PARAM_STR);
       
    $sid = $_POST['sid'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $gender =  $_POST['gender'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    
    // 3. 获取并处理新字段
    $pass = md5($_POST['password']); // 必须进行 MD5 加密
    $ulevel = $_POST['user_level'];
         
    $stmt->execute();
    }
 
  catch(PDOException $e)
  {
      echo "Error: " . $e->getMessage();
  }
}
 
//Update (更新员工信息)
if (isset($_POST['update'])) {
   
  try {
    // 逻辑判断：管理员是否输入了新密码？
    if (!empty($_POST['password'])) {
        // A情况：输入了新密码 -> 更新所有字段，包括密码
        $stmt = $conn->prepare("UPDATE tbl_staffs_a199589 SET
          fld_staff_num = :sid, fld_staff_fname = :fname,
          fld_staff_lname = :lname, fld_staff_gender = :gender,
          fld_staff_phone = :phone, fld_staff_email = :email,
          password = :pass, user_level = :ulevel
          WHERE fld_staff_num = :oldsid");
          
        $pass = md5($_POST['password']); // 加密新密码
        $stmt->bindParam(':pass', $pass, PDO::PARAM_STR);

    } else {
        // B情况：没输密码 -> 只更新其他信息，保留原密码不变
        $stmt = $conn->prepare("UPDATE tbl_staffs_a199589 SET
          fld_staff_num = :sid, fld_staff_fname = :fname,
          fld_staff_lname = :lname, fld_staff_gender = :gender,
          fld_staff_phone = :phone, fld_staff_email = :email,
          user_level = :ulevel
          WHERE fld_staff_num = :oldsid");
    }
   
    // 绑定公共参数
    $stmt->bindParam(':sid', $sid, PDO::PARAM_STR);
    $stmt->bindParam(':fname', $fname, PDO::PARAM_STR);
    $stmt->bindParam(':lname', $lname, PDO::PARAM_STR);
    $stmt->bindParam(':gender', $gender, PDO::PARAM_STR);
    $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':oldsid', $oldsid, PDO::PARAM_STR);
    $stmt->bindParam(':ulevel', $ulevel, PDO::PARAM_STR);
       
    $sid = $_POST['sid'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $oldsid = $_POST['oldsid'];
    $ulevel = $_POST['user_level'];
         
    $stmt->execute();
 
    header("Location: staffs.php");
    }
 
  catch(PDOException $e)
  {
      echo "Error: " . $e->getMessage();
  }
}
 
//Delete (删除 - 这一部分通常不需要改，除非你要做权限验证)
if (isset($_GET['delete'])) {
 
  try {
 
    $stmt = $conn->prepare("DELETE FROM tbl_staffs_a199589 where fld_staff_num = :sid");
   
    $stmt->bindParam(':sid', $sid, PDO::PARAM_STR);
       
    $sid = $_GET['delete'];
     
    $stmt->execute();
 
    header("Location: staffs.php");
    }
 
  catch(PDOException $e)
  {
      echo "Error: " . $e->getMessage();
  }
}
 
//Edit (读取数据 - 也不需要改，SELECT * 会自动把新字段查出来)
if (isset($_GET['edit'])) {
   
  try {
 
    $stmt = $conn->prepare("SELECT * FROM tbl_staffs_a199589 where fld_staff_num = :sid");
   
    $stmt->bindParam(':sid', $sid, PDO::PARAM_STR);
       
    $sid = $_GET['edit'];
     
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