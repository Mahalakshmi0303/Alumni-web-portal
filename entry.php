<?php
$servername = "localhost";
$username = "maha";
$password = "";
$dbname = "smdata";

$con = new mysqli($servername, $username, $password, $dbname);

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
?>
<!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>alumni web portal</title>
    <link rel="icon"  type=" image/png" href="logo.png">
    <style>
        body{
              
            background:url(" c.jpg");
            background-repeat: no-repeat;   
        background-size: cover;


        }
        h1{
            text-shadow:2px 3px 2px white;
            color:white;

        }
        table{
    border-color:black;
    color:white;
        }
        
        
        </style>
 </head>
 <body>

    <center>
        <h1>ALUMNI STUDENT DETAILS</h1><br><br></center>
<?php
// Check if the search form was submitted
if (isset($_POST['submit'])) {
    $search = $_POST['search'];
    $sql = "SELECT * FROM details WHERE username = '$search'";
} else {
    // Default query to display all records
    $sql = "SELECT * FROM details";
}
// Execute the query to fetch data
$result = $con->query($sql);

$numrow=mysqli_num_rows($result);
if ($numrow>0){
// Display the table with the search results
echo '<table class="table" border="1">';
echo '<tr>';
echo '<th>S.No</th>';
echo '<th>Student Name</th>';
echo '<th>Date of Birth</th>';
echo '<th>Batch</th>';
echo '<th>Gender</th>';
echo '<th>Email</th>';
echo '<th>Phone Number</th>';
echo '<th>Current Status</th>';
echo '<th>Job name</th>';
echo '<th>Company</th>';
echo '<th>Company Address</th>';
echo '<th>College Name</th>';
echo '<th>Course Name</th>';
echo '<th>College Address</th>';
echo '<th>Update</th>';

while ($row = $result->fetch_assoc()) {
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
        ?>
                    
                 <tr>  
                 <td><?php echo $u?></td>
                 <td><?php echo $a?></td>
                 <td><?php echo $b ?></td>
                 <td><?php echo $c?></td>
                 <td><?php echo $d ?></td>
                 <td><?php echo $e?></td>
                 <td><?php echo $f?></td>
                 <td><?php echo $g?></td>
                 <td><?php echo $h?></td>
                 <td><?php echo $i?></td>
                 <td><?php echo $j?></td>
                 <td><?php echo $k?></td>
                 <td><?php echo $l?></td>
                 <td><?php echo $m?></td>
                 <td><button class="btn btn-success"><a href ='update.php? update=<?php echo $u?>' class="text-light">Update</a></button></td>
                </tr>
<?php
}

echo '</table>';
}
else{
    echo 'No data found';
    header("location:no.html");

}
?>
</body>
</html>
<?php
$con->close();
?>
