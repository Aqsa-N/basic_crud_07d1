<?php
$con=mysqli_connect("localhost","root","","shoppingcart");
if($con){
    // echo"<script>alert('connection built successfully')</script>";
}
else{
    echo"<script>alert('error')</script>";
}
?>