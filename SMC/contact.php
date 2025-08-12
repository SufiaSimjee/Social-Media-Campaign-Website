<?php
  session_start();
  include('dbconnection.php');
?>

<!-- Submitting the form -->
<?php 
  if ($_SERVER["REQUEST_METHOD"] == "POST")  {

    //sanitizing and getting the value
    $name = mysqli_real_escape_string($conn, $_POST['ContactName']); 
    $email = mysqli_real_escape_string($conn, $_POST['ContactEmail']); 
    $subject = mysqli_real_escape_string($conn, $_POST['Subject']); 
    $message = mysqli_real_escape_string($conn, $_POST['Message']); 

    //inserting the data
    $insert_Query = mysqli_query($conn, "INSERT INTO contact (
                                 ContactName, ContactEmail,
                                 Subject, Message) 
                                 VALUES (
                                '$name', '$email',
                                '$subject', '$message' )");


    if (!$insert_Query) {
         echo '<script>alert("Could not submit the form. Please try again.");</script>';
    } else {
        echo '<script>alert("Form has been submitted successfully.");</script>';
    }
    }

  ?>

<?php
   include('Cus_header.php');
?>

<!-- Google translate code -->
<div id="google_translate_element"></div>
   <script type="text/javascript">
     function googleTranslateElementInit() {
         new google.translate.TranslateElement({ pageLanguage: 'en' }, 'google_translate_element');
     }
   </script>

   <script type="text/javascript" 
   src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
  </script>

  <!-- Html code -->
   
  <!-- Contact form -->
  <section class="Customer_Contact">
     <div class="Customer_Contact_grid">
       <div class="Customer_Contact-Information">
       <h2>Get In Touch</h2>
          <p><img src="./Assets/img/Address.png" alt="Address icon">
          <strong>Address:</strong>
           123 Main Street, New York, United States
          </p>
          <p> <img src="./Assets/img/Phone.png" alt="Phone Icon">
            <strong>Phone:</strong> +1 (123) 456-7890
          </p>
          <p> <img src="./Assets/img/Email.png" alt="Email Icon">
            <strong>Email:</strong> info@smc.com
          </p>
       </div>

       <div class="Customer_Contact-Container">
         <P>Contact Us</P>
         <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>"
          method="post" enctype="multipart/form-data">
            <input type="text" name="ContactName" placeholder="Your Name" required>
            <br>
            <input type="email" name="ContactEmail" placeholder="Your Email" required>
            <br>
            <input type="text" name="Subject" placeholder="Subject" required>
            <br>
            <textarea  name="Message" placeholder="Message" required></textarea><br>
            <input type="checkbox" id="privacyPolicy" name="privacyPolicy" required>
            <label>I have read and agree to the
            <a href="policy.php">Privacy Policy</a>
           </label><br>
            <input type="submit" value="Send" name="Contact_Submit"><br>
            <input type="reset" value="Clear">
             </form>
       </div>
     </div>
  </section>

<?php
   $pageName = "Contact";
  include('Cus_footer.php');
?>

