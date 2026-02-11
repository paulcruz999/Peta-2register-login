<?php 
    session_start();
    $remarks = "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Document</title>
</head>
<body>
    <h1>REGISTER</h1>
   


    <?php 
    if(isset($_POST["Submit"])){
        $_SESSION['Name'] = $_POST['fullname'];
        $_SESSION['age'] = $_POST['age'];
        $_SESSION['citizen'] = $_POST['citizenship'];
        $_SESSION['grade'] = $_POST['gradelevel'];
        $_SESSION['address'] = $_POST['address'];
        $_SESSION['email'] = $_POST['email'];
        $_SESSION['password'] = $_POST['password'];
    }
    
    
    ?>


<center> 
<form method="post">
 <input type="text" name="fullname" placeholder="Enter Your fullname" required>
 <input type="number" name="age" placeholder="Enter Your age">
    <select name="citizenship">
        <option value="Pinoy">Filipino</option>
        <option value="Cano">American</option>
        <option value="Hapon">Japan</option>
        <option value="Chinese">Chinese</option>
        <option value="turkis">Turkey</option>
    </select>
    <select name="gradelevel">
        <option value="11">Grade 11</option>
        <option value="12">Grade 12</option>
    </select>


    <input type="radio" name="sex" value="Male" id="Male">
     <label for="Male">Male</label>

     <input type="radio" name="sex" value="Female" id="Female">
     <label for="Female">Female</label>

     <input type="text" name="address" placeholder="Enter Your Address">

     <input type="email" name="email" placeholder="Enter Your Email">
     <input type="password" name="password" placeholder="Enter Your Password">

     <br>
     <br>
     <input type="submit" name="Submit">
        </form>
            <hr>
        <?php
        if(isset($_POST['login-submit'])){
            $login_email = $_POST['login-email'];
            $login_password = $_POST['login-password'];

            $stored_email = $_SESSION['email'];
            $stored_password = $_SESSION['password'];

            if($login_email === $stored_email && $login_password === $stored_password) {
                $remarks = "login successful!";
            }
            else {
                $remarks = "login failed";
            }    
        }
        
        ?>
        
<h1>LOGIN</h1>
<br>
<form method="post">
    <input type="email" name="login-email" placeholder="Enter Your Email">
    <input type="password" name="login-password" placeholder="Enter Your Password">
    <input type="submit" name="login-submit">
</form>

<br>       
<br>    

<h2> 
    <?= $remarks; ?>

</h2>


    </center>

</body>
</html>