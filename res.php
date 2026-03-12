<?php
// maine yaha par pahle function sanitize kar liya 
function test_input($data){
    $data=trim($data);
    $data=stripslashes($data);
    $data=htmlspecialchars($data);
    return $data;
}

// fir ya par variables intialize karwa liye
$nameErr=$emailErr=$contactErr=$idErr=$expErr=$genderErr="";
$name=$mail=$contact=$id=$exp=$gender="";
$output="";

// fir yaha par maine post request cheak kar li
// and maine each field ko validate kiya
if ($_SERVER["REQUEST_METHOD"]=="POST"){

    if(empty($_POST["names"])){
        $nameErr="Name is required";
    } else {
        $name=test_input($_POST["names"]);
    }

    if(empty($_POST["mails"])){
        $emailErr="Email is required";
    } else {
        $mail=test_input($_POST["mails"]);
    }

    if(empty($_POST["conts"])){
        $contactErr="Contact is required";
    } else {
        $contact=test_input($_POST["conts"]);
    }

    if(empty($_POST["ids"])){
        $idErr="ID is required";
    } else {
        $id=test_input($_POST["ids"]);
    }

    if(empty($_POST["exps"])){
        $expErr="Experience is required";
    } else {
        $exp=test_input($_POST["exps"]);
    }

    if(empty($_POST["genders"])){
        $genderErr="Gender is required";
    } else {
        $gender=test_input($_POST["genders"]);
    }

    
    // fir iske baad maine output ki condetion cheak ki 
    if($exp>=0 && $exp<=2){
            $output="Fresher";
        } elseif($exp>=3 && $exp<=5){
            $output="Junior";
        } elseif($exp>=6 && $exp<=9){
            $output="Senior";
        } elseif($exp>=10){
            $output="Project Manager";
        }

    // Agar koi error nahi hai tabhi  data insert hoga kyoki pahle maine lagaya tha OR operator iski vajah se data agar koi field blank bhi hai to data database me chala jata tha
   if(empty($nameErr) && empty($emailErr) && empty($contactErr) && empty($idErr) && empty($expErr) && empty($genderErr)){
        ?>

 <!-- fir yaha par table me print karwa diya data ko -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Employee Data</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2 class="text-center mb-4">Employee Data</h2>

<table class="table table-bordered table-primary">
  <thead class="table-dark">
    <tr>
      <th>Employee Name</th>
      <th>Email</th>
      <th>Contact No.</th>
      <th>Employee Id</th>
      <th>Experience</th>
      <th>Gender</th>
      <th>Output</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><?php echo $name?></td>
      <td><?php echo $mail?></td>
      <td><?php echo $contact?></td>
      <td><?php echo $id?></td>
      <td><?php echo $exp?></td>
      <td><?php echo $gender?></td>
      <td><?php echo $output; ?></td>
    </tr>
  </tbody>
</table>

</body>
</html>


 <?php       
// uske baad maine database ka conection create karke value maine usme insert kar di 
        $con=mysqli_connect('localhost','root','','employee');
        $query="INSERT INTO e_data(name,email,contact,id,experience,gender,output) 
                VALUES('$name','$mail','$contact','$id','$exp','$gender','$output')";
        mysqli_query($con,$query);
    }else{
        echo "$nameErr";
        echo "<br>";
        echo"$emailErr";
        echo"<br>";
        echo"$contactErr";
        echo"<br>";
        echo"$idErr";
        echo"<br>";
        echo"$expErr";
        echo"<br>";
        echo"$genderErr";
              
    }
}
?>

