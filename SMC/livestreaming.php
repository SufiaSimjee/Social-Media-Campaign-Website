<?php
  session_start();
  include('dbconnection.php');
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

  <!-- Banner -->
  <section class="Customer_banner" id="AboutLivestreaming">
      <div class="Customer_grid-container">
        <div class="Customer_banner__content">
          <h1>Live Streaming</h1>
          <p>
          Livestreaming is a dynamic and real-time method of sharing or 
          broadcasting video content over the internet. 
          It enables individuals and organizations to connect with their 
          audience instantly, allowing viewers to experience events, 
          discussions, or performances as they happen. 
          </p>
        </div>
        <embed
        class="banner__image"
        src="./Assets/img/Livestreaming.png"
        type="image/png"
       >
      </div>
    </section>

    <!-- Dangerous impact -->
    <section class="Danger_livestreaming" id="RiskOfLivestreaming">
    <h2>Risks of Live Streaming</h2>
       <div class="Container_home-safe-online">
        <!-- Danger 1 -->
         <div class="Container_Dangerous-livestreaming">
           <div class="Dangerous_img">
            <img src="./Assets/img/DangerRisk1.png" alt="Zip it photo">
           </div>
           <div class="Dangerous_content">
              <h3>Over Sharing</h3>
              <p>Livestreaming can be watched by hundreds 
                of viewers. Some of those viewers 
                may be looking to exploit children. 
                They may try to manipulate them into sharing more 
                information about themselves.
              </p>
           </div>
         </div>

             <!-- Danger 2 -->
            <div class="Container_Dangerous-livestreaming">
           <div class="Dangerous_img">
            <img src="./Assets/img/DangerRisk2.png" alt="Zip it photo">
           </div>
           <div class="Dangerous_content">
              <h3>Cyber Bullying</h3>
              <p>Live Streamers, especially those who 
                gain popularity, may become 
                targets of cyber bullying and 
                harassment. Negative comments, 
                trolling, or even coordinated 
                online attacks can occur.
              </p>
           </div>
         </div>

           <!-- Danger 3 -->
           <div class="Container_Dangerous-livestreaming">
           <div class="Dangerous_img">
            <img src="./Assets/img/DangerRisk3.png" alt="Zip it photo">
           </div>
           <div class="Dangerous_content">
              <h3>Privacy Risks</h3>
              <p>Livestreaming often involves sharing 
                personal details and activities in real-time. 
                This can lead to privacy breaches, as viewers
                may capture and share sensitive info without the 
                  streamer's consent.
              </p>
           </div>
         </div>

       </div>
    </section>

    <section class="live_Safe-Environment" id="SafeLivestreaming">
         <h2>Live Streaming in Safe Environment</h2>
      
        <!-- First tip -->
        <div class="live_Safe-Content">
          <h3>Content Guidelines:</h3>
          <ul>
          <li>Establish clear content guidelines and rules for your live stream.</li>
          <li>Clearly communicate community standards to your audience, prohibiting
          any harmful or inappropriate behavior.</li>
          <li>Moderate comments and interactions during the live stream to
           ensure compliance with guidelines.</li>
          </ul>
         </div>

           <!-- second tip -->
           <div class="live_Safe-Content">
           <h3>Limit Personal Information Sharing:</h3>
           <ul>
            <li>Avoid sharing sensitive personal information during live streams.</li>
            <li>Be cautious about discussing private details, 
              and remind viewers to be mindful of their 
              own privacy as well.</li>
           </ul>
         </div>

         <!-- Third tip -->
        <div class="live_Safe-Content">
          <h3>Privacy Settings:</h3>
          <ul>
          <li>Familiarize yourself with platform privacy settings 
            and choose the appropriate level of visibility for your live stream.</li>
          <li>Consider using private or unlisted streaming 
            options when necessary, especially for
             sensitive or personal content.</li>
          </ul>
         </div>

        <!-- Fourth tip -->
        <div class="live_Safe-Content">
          <h3>Moderation Tools:</h3>
          <ul>
          <li>Utilize moderation tools provided by streaming 
            platforms to filter and manage comments in real-time.</li>
          <li>Designate trusted moderators to assist in 
            monitoring and enforcing community guidelines 
            during the live stream.</li>
          </ul>
         </div>

        <!-- Fifth tip -->
        <div class="live_Safe-Content">
          <h3>Educate Your Audience:</h3>
          <ul>
          <li>Educate your audience about the importance of 
            respectful and positive interaction.</li>
          <li>Encourage viewers to report any inappropriate 
            behavior, and assure them that you take 
            their safety seriously.</li>
          </ul>
         </div>

    </section>


<?php
   $pageName = "Livestreaming";
  include('Cus_footer.php');
?>

