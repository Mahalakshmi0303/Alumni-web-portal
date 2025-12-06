<?php
$servername="localhost";
$username="maha";
$password="";
$dbname="smdata";
$con=new mysqli( $servername, $username, $password, $dbname);
if($con->connect_error)
{
    die("connection failed:".$con->conneect_error);
}
$username=$_POST['username'];
$password=$_POST['password'];

$sql="select * from admin where username='$username' and password='$password'";
$result=$con->query($sql);

if($result->num_rows>0)
{
    header("location:adminhome.html");
}
else{
    header("location:home.html");
}
$con->close();
?>