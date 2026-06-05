<?php

include 'connect.php';

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$school = $_POST['school'];
$age = $_POST['age'];
$job = $_POST['job'];
$about = $_POST['about'];

$photo = $_FILES['photo']['name'];
$tmp_name = $_FILES['photo']['tmp_name'];

move_uploaded_file($tmp_name, "uploads/".$photo);

$sql = "INSERT INTO applications
(fullname, email, phone, school, age, job, about_me, photo)

VALUES

('$fullname','$email','$phone','$school','$age','$job','$about','$photo')";

if(mysqli_query($conn, $sql)){

    echo "
    <script>
    alert('Application Submitted Successfully');
    window.location.href='index.html';
    </script>
    ";

}else{
    echo "Error";
}

?>