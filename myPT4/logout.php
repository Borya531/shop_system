<?php
// 启动 Session
session_start();

// 清除所有 Session 变量
session_unset();

// 销毁 Session
session_destroy();

// 跳转回登录页面
header("Location: login.php");
exit();
?>