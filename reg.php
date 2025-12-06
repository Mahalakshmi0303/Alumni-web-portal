<?php
$SERVERname="localhost";
$username="maha";
$password="";
$dbname="smdata";

$con=new mysqli($SERVERname,$username,$password,$dbname);

if($con->connect_error)
{
     die("connection failed:".$con->connect_error);
}
$u=$_POST['Sno'];
$a=$_POST['username'];
$b=$_POST['birth'];
$c=$_POST['batch'];
$d=$_POST['gender'];
$e=$_POST['email'];
$f=$_POST['mobile'];
$g=$_POST['current'];
$h=$_POST['job'];
$i=$_POST['company'];
$j=$_POST['companyaddress'];
$k=$_POST['course'];
$l=$_POST['collegename'];
$m=$_POST['collegeaddress'];


$sql="INSERT INTO details( Sno,username,birth,batch,gender,email,mobile,current,job,company,companyaddress,course,collegename,collegeaddress) VALUES('$u','$a','$b','$c','$d','$e','$f','$g','$h','$i','$j','$k','$l','$m')";

if($con->query($sql)===TRUE)
{
    header("location:thank.html");

}
else{
    echo "not insert";
}
$con->close();
?>