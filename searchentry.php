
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

while ($row = $result->fetch_assoc()) {
         
         echo "<tr>";
         echo"<td>".$row['Sno'] ."</td>";
         echo "<td>".$row['username']."</td>";
         echo "<td>". $row['birth']."</td>";
         echo"<td>". $row['batch'] ."</td>";
         echo"<td>". $row['gender']."</td>";
         echo"<td>". $row['email']."</td>";
         echo"<td>".$row['mobile']."</td>";
         echo "<td>".$row['current']."</td>";
         echo"<td> ".$row['job']."</td>";
         echo"<td>". $row['company']."</td>";
         echo"<td>".$row['companyaddress']."</td>";
         echo"<td>".$row['course']."</td>";
         echo"<td>".$row['collegename']."</td>";
         echo"<td>".$row['collegeaddress']."</td>";
         echo "</tr>";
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
