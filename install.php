<?php
$servername = "localhost";
$username = "root";
$password = "KIRKY";

$conn=new PDO("mysql:host=$servername", $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$sql = "CREATE DATABASE IF NOT EXISTS lunchesc126";
$conn->exec($sql);
echo "Database created successfully<br>";
$sql = "USE lunchesc126";
$conn->exec($sql);
echo "Using database lunchesc126<br>";
$stmt = $conn->prepare("DROP TABLE IF EXISTS tblusers;
CREATE TABLE tblusers
(UserID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
Forename VARCHAR(20) NOT NULL,
Surname VARCHAR(20) NOT NULL,
Password VARCHAR(200) NOT NULL,
Year INT(2) NOT NULL,
House VARCHAR(20) NOT NULL,
Balance DECIMAL(5,2) NOT NULL,
Role TINYINT(1) NOT NULL,
Username VARCHAR(20) NOT NULL); 
");
$stmt->execute();
echo("tbluser made<br>");

$stmt= $conn->prepare("DROP TABLE IF EXISTS tblfood;
CREATE TABLE tblfood
(FoodID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
Name VARCHAR(40) NOT NULL,
Description VARCHAR(200) NOT NULL,
Category VARCHAR(20) NOT NULL,
Price DECIMAL (15,2) NOT NULL);
");
$stmt->execute();
echo("Food table made");



$stmt1=$conn->prepare("DROP TABLE IF EXISTS tblorder;
   CREATE TABLE tblorder
    (OrderID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Status  VARCHAR(20) NOT NULL,
    UserID INT(4) NOT NULL,
    Orderdate DATETIME
    );
    ");
    $stmt1->execute();
    echo("order table made");

$stmt1=$conn->prepare("DROP TABLE IF EXISTS tblbasket;
CREATE TABLE tblbasket
(OrderID INT(4) NOT NULL,
Quantity  INT(2) DEFAULT 1,
FoodID INT(4) NOT NULL,
PRIMARY KEY (OrderID, FoodID)
);
");
$stmt1->execute();
echo("basket table made");
?>