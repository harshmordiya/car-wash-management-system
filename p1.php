<?php   

   
  $con=mysqli_connect("localhost","root","","harsh_mordiya");
  if(!$con)
  {
	echo 'not connected';
  }
 $name=$_POST['name'];
 $email=$_POST['email'];
 $Mobile_no=$_POST['Mobile_no'];
 $password=$_POST['password'];
 $re_password=$_POST['re_password'];
 $sql="INSERT INTO `car_wash`( `name`, `email`, `Mobile_no`, `password`, `re-password`) VALUES ('$name','$email','$Mobile_no','$password','$re_password')";
 $res=mysqli_query($con,$sql);
 if(!$res)
 {
  echo 'not inserted'; 
 }
 else
 {
    header ('location:login.php');
 }
?>