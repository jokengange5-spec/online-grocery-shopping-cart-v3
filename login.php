<?php

@include 'config.php';

session_start();

if(isset($_POST['submit'])){

   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $pass = md5($_POST['pass']);
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);

   // ✅ FIXED: removed backticks for PostgreSQL
   $sql = "SELECT * FROM users WHERE email = ? AND password = ?";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$email, $pass]);
   $rowCount = $stmt->rowCount();  

   $row = $stmt->fetch(PDO::FETCH_ASSOC);

   if($rowCount > 0){

      if($row['user_type'] == 'admin'){

         $_SESSION['admin_id'] = $row['id'];
         header('location:admin_page.php');

      }elseif($row['user_type'] == 'user'){

         $_SESSION['user_id'] = $row['id'];
         header('location:home.php');

      }else{
         $message[] = 'no user found!';
      }

   }else{
      $message[] = 'incorrect email or password!';
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login</title>

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- Google Font -->
   <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

   <style>
      *{
         margin:0;
         padding:0;
         box-sizing:border-box;
         font-family:'Poppins', sans-serif;
      }

      body{
         height:100vh;
         display:flex;
         align-items:center;
         justify-content:center;
         background: linear-gradient(135deg, #1e3c72, #2a5298);
      }

      .form-container{
         background: rgba(255,255,255,0.1);
         backdrop-filter: blur(15px);
         padding:40px;
         border-radius:20px;
         width:350px;
         box-shadow: 0 10px 30px rgba(0,0,0,0.3);
         text-align:center;
         color:#fff;
      }

      .form-container h3{
         font-size:28px;
         margin-bottom:20px;
         font-weight:600;
      }

      .box{
         width:100%;
         padding:12px;
         margin:10px 0;
         border:none;
         border-radius:10px;
         outline:none;
         background: rgba(255,255,255,0.2);
         color:#fff;
      }

      .box::placeholder{
         color:#ddd;
      }

      .btn{
         width:100%;
         padding:12px;
         border:none;
         border-radius:10px;
         background: linear-gradient(to right, #0072ff, #00c6ff);
         color:#fff;
         font-weight:600;
         cursor:pointer;
         transition:0.3s;
      }

      .btn:hover{
         transform:scale(1.05);
         box-shadow:0 5px 15px rgba(0,0,0,0.3);
      }

      p{
         margin-top:15px;
         font-size:14px;
      }

      p a{
         color:#00c6ff;
         text-decoration:none;
         font-weight:600;
      }

      p a:hover{
         text-decoration:underline;
      }

      .message{
         position:absolute;
         top:20px;
         background:#ff4d4d;
         padding:10px 20px;
         border-radius:10px;
         color:#fff;
         display:flex;
         align-items:center;
         gap:10px;
      }

      .message i{
         cursor:pointer;
      }
   </style>
</head>
<body>

<?php

if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}

?>
   
<section class="form-container">

   <form action="" method="POST">
      <h3><i class="fas fa-user-circle"></i> Login</h3>

      <input type="email" name="email" class="box" placeholder="Enter your email" required>
      <input type="password" name="pass" class="box" placeholder="Enter your password" required>

      <input type="submit" value="Login Now" class="btn" name="submit">

      <p>Don't have an account? <a href="register.php">Register now</a></p>
   </form>

</section>

</body>
</html>