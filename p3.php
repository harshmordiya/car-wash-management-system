<?php    
  $con=mysqli_connect("localhost","root","","harsh_mordiya");
  if(!$con)
  {
	echo 'not connected';
  }
 $name=$_POST['name'];
 $email=$_POST['email'];
 $plan=$_POST['plan'];
 $date=$_POST['date'];
 $time=$_POST['time'];
 $sql="INSERT INTO `services`( `name`, `email`, `plan`, `date`, `time`) VALUES ('$name','$email','$plan','$date','$time')";
 $res=mysqli_query($con,$sql);
 if(!$res)
 {
  echo 'not inserted'; 
 }
 else
 {
    header ('location:chekout.php');
 }
?> 