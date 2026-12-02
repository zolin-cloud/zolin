<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "shop_db");
if (!$con) die("Ошибка БД");
?>