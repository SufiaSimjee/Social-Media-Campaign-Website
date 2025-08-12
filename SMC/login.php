<?php
   session_start();
   include('dbconnection.php');
?>

<?php 
    $total_count = 0;
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

       //setting the timer 
       $time=time()-600; 
       $ip_address=getIpAddr(); 

       //getting the login attempt count 
       $query=mysqli_query($conn,"select count(*) as total_count from loginlogs where TryTime > $time and IpAddress='$ip_address'");
       $check_login_row=mysqli_fetch_assoc($query);
       $total_count=$check_login_row['total_count'];

    if($total_count==3){
        $error[]="Three failed login attempt. Try again after 10 mins";
    }

    else{
           //Sanitizing and getting Post Values
           $Username=mysqli_real_escape_string($conn, $_POST['Username']); ;
           $password=Password_hash($_POST['Password'], PASSWORD_BCRYPT);

           // Coding for login
           $res = mysqli_query($conn, "select * from user where Username='$Username'");
           $user = mysqli_fetch_assoc($res);
           if($user && password_verify($_POST['Password'], $user['Password_hash'])){
            $_SESSION['IS_LOGIN']='yes';
           mysqli_query($conn,"delete from loginlogs where IpAddress='$ip_address'");
         
             // checking user type
             if ($user['User_Type'] == 'Admin') {
                $_SESSION['AdminUserID'] = $user['UserID'];
                $_SESSION['AdminName'] = $user['FullName'];
                echo "<script>window.location.href='admin/admin.php';</script>";
            } else {
                $_SESSION['CustomerUserID'] = $user['UserID'];
                setcookie("User" ,$user['Username'] ,time() + 10, "/");
                echo "<script>window.location.href='home.php';</script>";
            }
           
        }
        
        else {
            // Check if the username exists
            $res_username = mysqli_query($conn, "select * from user where Username='$Username'");
            $user_username = mysqli_fetch_assoc($res_username);

            if(!$user_username) {
                $total_count++;
                $rem_attm=3-$total_count;
                if($rem_attm==0){
                    $error[]="Username does not exist. ";
                    $error[]="Three failed login attempt. Try again after 10 mins";
                } else {
                    $error[]="Username does not exist. <br/>$rem_attm attempts remaining";
                }
            } else {
                $total_count++;
                $rem_attm=3-$total_count;
                if($rem_attm==0){
                    $error[]="Password is incorrect.";
                    $error[]="Three failed login attempt. Try again after 10 mins";
                } else {
                    $error[]="Password is incorrect. <br/>$rem_attm attempts remaining";
                }
            }

            $try_time=time();
            mysqli_query($conn,"insert into loginlogs(IpAddress,TryTime) values('$ip_address','$try_time')");
         
            // JavaScript to hide the message after 10 mins
            if (isset($error) && in_array("Three failed login attempt. Try again after 10 mins", $error)) {
                echo "<script> 
                setTimeout(function() {
                    var errorDivs = document.querySelectorAll('.error-msg');
                    var btnLogin = document.getElementById('loginbtn');
                    if (errorDivs) {
                        errorDivs.forEach(function(errorDiv) {
                            errorDiv.style.display = 'none'; 
                        });
                        btnLogin.disabled = false; 
                    }
                }, 600000);
                </script>";
            }
        }
    }
}

//getting the ip address of the user
function getIpAddr(){
  if (!empty($_SERVER['HTTP_CLIENT_IP'])){
     $ipAddr=$_SERVER['HTTP_CLIENT_IP'];
  } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
        $ipAddr=$_SERVER['HTTP_X_FORWARDED_FOR'];
  } else {
       $ipAddr=$_SERVER['REMOTE_ADDR'];
  }
  return $ipAddr;
}
?>

<?php
     include('header.php');
?>

<section class="Login-Container">
 <!-- displaying error message -->
     <?php
        if(isset($error)){
            foreach($error as $error){
                echo '<span class="error-msg">' .$error.'</span>';
            };
        };
    ?>
    <div class="banner">
       <h3>Login Now</h3>
        <div class="grid-container ">
            <div class="banner__img">
                <img src="Assets/img/LoginHero.jpg" alt="Banner image">
            </div>
             <div class="banner__content">
                 <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" enctype="multipart/form-data">
            
                     <!-- Username -->
                     <input type="text" name="Username" 
                      class="form-input" placeholder="Username" required>
                     <br>

                     <!-- Password -->
                     <input type="Password" name="Password" 
                     class="form-input" placeholder="Password" required>
                     <br>

                     <input type="submit" name="LogIn" id='loginbtn' value="Login" 
                     <?php if ($total_count == 3) echo 'disabled'; ?>   class="form-submit--btn ">
                     
                     <a href="register.php" class="form-link">
                    Don't have an account !Register here</a> 
                    <br>
            
                </form>
             </div>
        </div>
    </div>
    </section>

<?php
   include('footer.php');
?>
