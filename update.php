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

$update=$_GET['update'];
$sql="SELECT * from details where Sno= '$update'";
 $run=mysqli_query($con,$sql);

    

     
         while($row = mysqli_fetch_array($run))
         {
$u=$row['Sno'];
$a=$row['username'];
$b=$row['birth'];
$c=$row['batch'];
$d=$row['gender'];
$e=$row['email'];
$f=$row['mobile'];
$g=$row['current'];
$h=$row['job'];
$i=$row['company'];
$j=$row['companyaddress'];
$k=$row['course'];
$l=$row['collegename'];
$m=$row['collegeaddress'];
         }
?>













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
if (isset($_POST['update'])) {
$update=$_GET['update'];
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


$sql="UPDATE details SET username='$a',birth='$b',batch='$c',gender='$d',email='$e',mobile='$f',current='$g',job='$h',company='$i',companyaddress='$j',course='$k',collegename='$l',collegeaddress='$m' WHERE Sno='$update'";

if($con->query($sql)===TRUE)
{
    header("location:thank.html");

}
else{
    echo "not insert";
}
}
$con->close();
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update </title>
<link rel="stylesheet" href="reg.css">
</head>

<body>

    <center>
    <div class="form"><br>
    <form class="reg" method="post" enctype="multipart/form-data">
        <h1 align="center">Student Details</h1>
        <label><h3>Student Name</h3></labe>
        <input type="text" name="username" value="<?php echo $a?>" id="name" autocomplete="off"  required><br>
        <label><h3>Date Of Birth</h3></label>
        <input type="date" name="birth"  id="dob" value="<?php echo $b ?>" autocomplete="off"  required><br>
        <label><h3>Batch </h3></label>
        <input type="number"  name="batch" value="<?php echo $c?>" id="batch" autocomplete="off" required><br>
        <label><h3>Gender</h3></label>
        <select name="gender" id="gender" value="<?php echo $d?>" autocomplete="off" required>
            <option value="select">select</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
        </select>
        <label><h3>Email</h3></label>
        <input type="email" name="email" id="mail" value="<?php echo $e ?>" autocomplete="off"  required><br>
        <label><h3>Phone Number</h3></label>
        <input type="phone" name="mobile" id="phno" value="<?php echo $f ?>" autocomplete="off" required><br>
        <label><h3>Current Status</h3></label>
        <select id="cur" name="current" value="<?php echo $g ?>" autocomplete="off" required>
        <option value="none">None</option>
        <option value="pg" >PG</option>
        <option value="Job">Job</option>
    </select>
        <label><h3>Job Name</h3></label>
        <input type="text" id="jobname" value="<?php echo $h ?>" name="job" autocomplete="off"  ><br>
        <label><h3>Company Name</h3></label>
        <input type="text"  id="comname" value="<?php echo $i ?>" name="company" autocomplete="off" ><br>
        <label><h3>Company Address</h3></label>
        <textarea  id="comadd" value="<?php echo $j ?>" name="companyaddress" autocomplete="off" ></textarea><br><br>
        <label><h3>PG Course</h3></label>
    <select name="course"  value="<?php echo $k ?>"id="pg">
        <option>Select</option>
        <option value="MSc Computer Science">MSc Computer Science</option>
        <option value="MSc Mathematics">MSc Mathematics</option>
        <option value="MSc physics">Msc physics</option>
        <option value="Msc chemistry">MSc Chemistry</option>
        <option value="MSc Biology">MSc Biology</option>
        <option value="MSC Biotechnology">MSC Biotechnology</option>
        <option value="MSc Psychology">MSc Psychology</option>
        <option value="MCA">MCA</option>
        <option value="MBA">MBA</option>
        <option value="B.Ed">B.Ed</option>
        <option value="other">Others</option>
    </select><br>
    <label><h3>College Name</h3></label>
    <input type="text" name="collegename" value="<?php echo $l ?>" id="colname" autocomplete="off" ><br>
    <label><h3>college Address</h3></label>
    <textarea  id="coladd" value="<?php echo $m ?>" name="collegeaddress" autocomplete="off" ></textarea><br><br>
    <input type="submit" value="update" id="sub" name="update">
    </div>
    </form>
</center>           
</body>
</html>
