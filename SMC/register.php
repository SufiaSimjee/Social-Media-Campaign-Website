<?php
   include('dbconnection.php');
?>

<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        //Sanitizing and getting the input value
        $fullName = mysqli_real_escape_string($conn, $_POST['FullName']); 
        $username = mysqli_real_escape_string($conn, $_POST['Username']);
        $password = $_POST['Password'];
        $cPassword = $_POST['Confirm_Password'];
        $email =    mysqli_real_escape_string($conn, $_POST['Email']);
        $phoneNumber =mysqli_real_escape_string($conn, $_POST['PhoneNumber']); ;
        $userType = $_POST['User_Type'];
        
      // Validation for password
       $uppercase = preg_match('@[A-Z]@', $password);
       $lowercase = preg_match('@[a-z]@', $password);
       $number    = preg_match('@[0-9]@', $password);
       $specialChars = preg_match('@[^\w]@', $password);

               
    // Check if the user already exists and validating other input field
      $selectUserEmail = "SELECT * FROM User WHERE Email = '$email'";
      $resultUserEmail = mysqli_query($conn, $selectUserEmail); 

      $selectUserName = "SELECT * FROM User WHERE Username = '$username'";
      $resultUserName = mysqli_query($conn, $selectUserName); 

      $selectUserPhone = "SELECT * FROM User WHERE Phone_Number = '$phoneNumber'";
      $resultUserPhone = mysqli_query($conn, $selectUserPhone);

    if (mysqli_num_rows($resultUserEmail) > 0) {
        $error[] = 'Email already exists!';
    } else if(mysqli_num_rows($resultUserPhone) > 0) {
        $error[] = 'Phone number already exists!';
     } else if(mysqli_num_rows($resultUserName) > 0){
         $error[] = 'Username already exits. Choose another one';
     }else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error[] = 'Invalid email format';
    } else if (!is_numeric($phoneNumber)) {
        $error[] = 'Invalid phone number';
      }else if (!$uppercase || !$lowercase || !$number || !$specialChars || strlen($password) < 8) {
        $error[] = 'Password must contain at least 8 characters, including uppercase, lowercase, numbers, and special characters.';
     } else {
        // Check if passwords match
        if ($password != $cPassword) {
            $error[] = 'Passwords do not match!';
        } else {
            // Hash the password using bcrypt
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

             //check to see if file is uploaded by the user
          if (isset($_FILES['ImageUpload']) && $_FILES['ImageUpload']['error'] == UPLOAD_ERR_OK) {
            $userImg = $_FILES['ImageUpload']['name'];
            $copyFile = 'UserImageUpload/';
            $fileName = $copyFile . uniqid() . '_' . $userImg;
            $copy = copy($_FILES['ImageUpload']['tmp_name'], $fileName);
            
            if(!$copy) {
                $error[] ='Could not upload the user image';
            }
          }

            // Insert user data into the database
            $insert_Query = mysqli_query($conn, "INSERT INTO User (
                      Image_Path, FullName, Username, Password_hash,
                      Email, Phone_Number, RegisterDate , User_Type
                  ) VALUES (
                   '$fileName', '$fullName', '$username',
                     '$hashedPassword', '$email','$phoneNumber', NOW(),'$userType'
                 )");
           
           //check to see if insert was successful
             if (!$insert_Query) {
                   $error[] = 'Registration Unsuccessful';
               } else {
                echo "<script>window.location.href='login.php';</script>";
               }
        }
    }
}

?>

<?php
  include('header.php');
?>
    <section class="Register-Container">
          <!-- PHP code to display error -->
          <?php
                      if(isset($error)){
                        foreach($error as $error){
                          echo '<span id="error-msg">' .$error.'</span>';
                       };
                    };
                  ?> 
        <div class="banner">
        <h3>Register Now</h3>
            <div class="grid-container "> 
             <div class="banner__img">
                <img src="Assets/img/RegisterHero.jpg" alt="Banner image">
            </div>
                <div class="banner__content">
                    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" enctype="multipart/form-data">
                    <!-- Image Upload -->
                        <input type="file" name="ImageUpload" 
                        class="form-input file-input" 
                        autocomplete="off" required>
                        <br>
                        <!-- Full Name -->
                        <input type="text" name="FullName" 
                        class="form-input" placeholder="Name" 
                        autocomplete="off" required>
                        <br>
            
                        <!-- Username -->
                        <input type="text" name="Username" 
                        class="form-input" placeholder="Username" 
                        autocomplete="off" required>
                        <br>

                        <!-- Password -->
                        <input type="Password" name="Password" 
                        class="form-input" placeholder="Password" 
                        autocomplete="off" required>
                        <br>

                        <!-- Confirm Password -->
                        <input type="Password" name="Confirm_Password" 
                        class="form-input" placeholder="Confirm Password"
                        autocomplete="off"  required>
                        <br>

                        <!-- Email -->
                        <input type="Email" name="Email" 
                         class="form-input" placeholder="Email" 
                         autocomplete="off" required>
                        <br>

                        <!-- Phone Number -->
                        <input type="text" name="PhoneNumber" 
                        class="form-input" placeholder="Phone Number" 
                        autocomplete="off" required> 
                        <br>

                        <!-- User Type -->
                        <select name="User_Type" class="form-input" autocomplete="off" required>
                            <option value="User">User</option>
                            <option value="Admin">Admin</option>
                        </select>
                        <br>

                        <div class="g-recaptcha" 
                        data-sitekey="6Lf3UokpAAAAAOw0F4YJUJWeBpJyyNVyLcwLxL5W"></div>
            
                        <input type="submit" name="Register" value="Register" id="register"
                        class="form-submit--btn ">

                        <a href="login.php" class="form-link">
                        Already have an account !log in</a> 
                        <br>
            
                      </form>
                </div>
            </div> 
         </div>
    </section>
    
    <!-- Javascript code -->
    <script>
        $(document).on('click' , '#register' , function() {
            var response = grecaptcha.getResponse();
          if(response.length==0) {
             alert("Click I am not a robot");
             event.preventDefault(); 
          }
        })
    </script>
<?php
   include('footer.php');
?>



