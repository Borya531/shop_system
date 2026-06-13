<?php
session_start();
include_once 'database.php'; // 这里定义了 $servername, $username, $password, $dbname

if (isset($_POST['login'])) {
    
    // 1. 修改变量名，防止覆盖 database.php 里的 $username 和 $password
    $input_id = $_POST['username']; 
    $input_pass = $_POST['password'];

    // 2. 将输入的密码转换为 MD5
    $hashed_password = md5($input_pass);

    try {
        // 3. 连接数据库
        // 注意：这里必须使用 database.php 里的变量 ($username, $password)
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // 4. 查询数据库
        // 修改查询语句中的绑定变量
        $stmt = $conn->prepare("SELECT * FROM tbl_staffs_a199589 WHERE (fld_staff_num = :id OR fld_staff_email = :id) AND password = :pass");
        
        $stmt->bindParam(':id', $input_id);
        $stmt->bindParam(':pass', $hashed_password);
        
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // 5. 验证结果
        if ($user) {
            $_SESSION['user'] = $user;
            $_SESSION['logged_in'] = true;
            $_SESSION['user_level'] = $user['user_level']; 

            // 登录成功跳转
            header("Location: staffs.php"); 
            exit();
        } else {
            $error = "Invalid Staff ID/Email or Password.";
        }
    } catch(PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - My Pokemon Shop</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding-top: 40px; padding-bottom: 40px; background-color: #eee; }
        .form-signin { max-width: 330px; padding: 15px; margin: 0 auto; }
    </style>
</head>
<body>

<div class="container">
    <form class="form-signin" action="login.php" method="post">
        <h2 class="form-signin-heading">Please sign in</h2>
        
        <?php if(isset($error)) { ?>
            <div class="alert alert-danger" role="alert"><?php echo $error; ?></div>
        <?php } ?>

        <label for="username" class="sr-only">Staff ID or Email</label>
        <input type="text" name="username" id="username" class="form-control" placeholder="Staff ID or Email" required autofocus>
        
        <br>
        
        <label for="inputPassword" class="sr-only">Password</label>
        <input type="password" name="password" id="inputPassword" class="form-control" placeholder="Password" required>
        
        <br>
        
        <button class="btn btn-lg btn-primary btn-block" type="submit" name="login">Sign in</button>
    </form>
</div>

</body>
</html>