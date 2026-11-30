<?php
$servername = "localhost";
$username = "root";
$password = "KIRKY";
$dbname="LunchesC126";
try{
$conn=new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
echo("connected");
}
catch (PDOEXECPTION $e)
{
        echo("Connection failed".$e_>getmessage()."<br>");
}
?>