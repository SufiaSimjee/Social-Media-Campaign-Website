<?php
  session_start();
  include('dbconnection.php');
?>

<?php
   include('Cus_header.php');
?>

<div id="google_translate_element"></div>
   <script type="text/javascript">
     function googleTranslateElementInit() {
         new google.translate.TranslateElement({ pageLanguage: 'en' }, 'google_translate_element');
     }
   </script>

   <script type="text/javascript" 
   src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
  </script>

    <section class="Customer_Privacy">
    <h1>Privacy Policy</h1>
    <p class="Customer_Privacy-Update">Last Updated 1 March 2024</p>

      <h2>Information Collection and Use</h2>
      <p>When you use the contact form on our website, 
        we may collect certain personal information from you, 
        such as your name, email address, and any other information
         you provide voluntarily in your message.</p>
      <p>We use this information solely to respond to your inquiries, provide customer support, and improve our services.</p>

     <h2>Data Sharing and Disclosure</h2>
     <p>We may share your personal information with third-party 
        service providers who assist us in operating our website or 
        providing services to you. These service providers are obligated
         to keep your information confidential and only use it for the purposes
          specified by us.</p>
      <p>We may also disclose your personal information if required to
         do so by law or if we believe that such action is necessary
          to comply with legal obligations, protect our rights or property, 
          or ensure the safety of our users.</p>

       <h2>Data Retention</h2>
       <p>We will retain your personal information for 
        as long as necessary to fulfill the purposes outlined in this 
        Privacy Policy, unless a longer retention period is required 
        or permitted by law.</p>

     <h2>Your Rights</h2>
     <p>You have the right to access, correct, 
        or delete your personal information that we 
        hold. If you wish to exercise any of these rights, 
        please contact us using the contact information 
        provided below.</p>

     <h2>Changes to This Privacy Policy</h2>
     <p>We may update this Privacy Policy 
        from time to time. Any changes will be posted 
        on this page, and the effective date will be 
        updated accordingly. We encourage you to review 
        this Privacy Policy periodically for any updates
         or changes.</p>

     <h2>Contact Us</h2>
     <p>If you have any questions or concerns about 
        this Privacy Policy or our handling of your personal
        information,feel free to contact us:</p>
    </section>

<?php
   $pageName = "Privacy Policy";
   include('Cus_footer.php');
?>