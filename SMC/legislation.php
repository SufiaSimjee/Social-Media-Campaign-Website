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

<!-- Html code -->
  <!-- Banner -->
  <section class="Customer_banner">
      <div class="Customer_grid-container">
        <div class="Customer_banner__content">
          <h1>Legislation and Guidance</h1>
          <p>
         
          Welcome to the Legislation and Guidance section of SMC. Here, we provide
          comprehensive information about relevant laws, regulations, and best practices
           relating to online social media use. Our aim is to empower users, 
           particularly teenagers, with the knowledge and resources to
           navigate the digital world safely and responsibly.
          </p>
        </div>
        <embed
        class="banner__image"
        src="./Assets/img/Legislation_Banner.png"
        type="image/png"
       >
      </div>
    </section>

    <section class="Relevant-legislation" id="legislation">
    <h2>Relevant Legislation</h2>
    <p class="Relevant-text">Below are some of the key laws and regulations governing online
       social media use</p>

    <!-- First law -->
      <button class="accordion">Data Protection Regulations
      <span class="arrow"> &#5169;</span></button>
    <div class="panel">
     <div class="legislation_Container">
     <p>The General Data Protection Regulation (GDPR) is a comprehensive data protection
      law that governs the collection, processing, and storage of personal data of individuals
      within the European Union (EU). It aims to give individuals greater control over their
      personal data and harmonize data protection laws across EU member states. Under
      the GDPR, social media platforms are required to obtain explicit consent from users
      before collecting or processing their personal data. They must also ensure the
      security and confidentiality of users' data and provide mechanisms for users to access,
      rectify, or delete their data.
    </p>
   </div>
  </div>

     <!-- second law -->
     <button class="accordion">Child Protection Laws
      <span class="arrow"> &#5169;</span></button>
    <div class="panel">
     <div class="legislation_Container">
     <p>Child protection laws, also known as youth protection laws or child online protection laws, aim to safeguard
        children and adolescents from potential harm or exploitation online. These laws may vary by jurisdiction
        but commonly address issues such as age verification, parental consent, and content filtering to protect
        minors from accessing inappropriate or harmful content. Social media platforms are often required to
        implement measures to ensure the safety and well-being of young users, such as providing age-appropriate
        content, parental controls, and reporting mechanisms for abusive or harmful behavior.
    </p>
   </div>
  </div>

    <!-- third law -->
    <button class="accordion">Online Harassment Regulations
      <span class="arrow"> &#5169;</span></button>
    <div class="panel">
     <div class="legislation_Container">
     <p>Online harassment and cyberbullying regulations encompass laws and policies aimed at preventing and addressing
        abusive, threatening, or harassing behavior on the internet, including social media platforms. These
        regulations may include criminal sanctions for perpetrators of cyberbullying, as well as provisions for
        victim support and intervention. Social media platforms are often required to implement reporting mechanisms
        and moderation tools to address instances of cyberbullying and ensure a safe and respectful online
        environment for all users.
    </p>
   </div>
  </div>

  <!-- fourth law -->
  <button class="accordion">Privacy Regulations
  <span class="arrow"> &#5169;</span></button>
  <div class="panel">
    <div class="legislation_Container">
    <p>Privacy regulations focus on protecting individuals' 
      privacy rights in the online environment. 
      These regulations often dictate how personal 
      information can be collected, stored, and shared 
      by social media platforms. They may include requirements 
      for transparent privacy policies, user consent for
       data processing, and safeguards against 
       unauthorized access or misuse of personal data.
    </p>
   </div>
  </div>

   <!-- fifth law -->
   <button class="accordion">Content Moderation Laws
  <span class="arrow"> &#5169;</span></button>
  <div class="panel">
    <div class="legislation_Container">
    <p>Content moderation laws address the responsibility
       of social media platforms to moderate
      user-generated content and enforce community
      guidelines. These laws may require platforms 
      to remove illegal or harmful content promptly,
      such as hate speech, violence, or explicit
      material. Content moderation laws often 
      balance freedom of expression with the need 
      to protect users from harmful content.
    </p>
   </div>
  </div>

    <!-- sixth law -->
    <button class="accordion">Age Restrictions Laws
  <span class="arrow"> &#5169;</span></button>
  <div class="panel">
    <div class="legislation_Container">
    <p>Legislation may impose age restrictions
       on social media use and require platforms 
       to implement measures to protect children
        and minors from harmful content and interactions. 
        This could include features like age verification, 
        parental controls, and restrictions on targeted 
        advertising to children.
    </p>
   </div>
  </div>
  </section>

   <!-- Best practice guidance -->
   <section class="guidance" id="Guidance">
     <h2>Best Practice Guidance</h2>
     <p class="guidance-text">Here are some best practice 
      guidelines for safe and responsible social media use
    </p>
    
    <!-- First -->
   <button class="accordion guidance-accordion">Set Privacy Settings
     <span class="arrow"> &#5169;</span>
  </button>
  <div class="panel">
    <div class="legislation_Container">
    <p>Adjust your privacy settings on social media platforms to
       control who can see your posts, photos, and personal 
       information. Limit access to your profile to trusted 
       friends and family members, and review privacy 
       settings regularly to ensure they meet your preferences.
    </p>
   </div>
  </div>

  <!-- second -->
  <button class="accordion guidance-accordion">Think Before You Share
    <span class="arrow"> &#5169;</span>
  </button>
  <div class="panel">
    <div class="legislation_Container">
    <p>Be Mindful of the Content You Post.
    Before sharing content on social media, consider 
    the potential impact it may have on yourself 
    and others. Avoid posting sensitive or 
    confidential information, and think 
    critically about the consequences of 
    sharing certain content publicly.
    </p>
   </div>
  </div>
   
  <!-- third -->
  <button class="accordion guidance-accordion">Report Inappropriate Content
  <span class="arrow"> &#5169;</span>
  </button>
  <div class="panel">
    <div class="legislation_Container">
    <p>If you encounter inappropriate or harmful content
    or behavior on social media, don't hesitate to report
    it to the platform's moderation team. Reporting mechanisms
    are in place to help maintain a safe and 
    respectful online environment for all users.
    </p>
   </div>
  </div>

  <!-- fourth -->
  <button class="accordion guidance-accordion">Avoid Sharing Personal Information Publicly
  <span class="arrow"> &#5169;</span>
  </button>
  <div class="panel">
    <div class="legislation_Container">
    <p>Protect your privacy and safety by 
      refraining from sharing personal information, 
      such as your home address, phone number, or financial 
      details, publicly on social media. Keep sensitive 
      information private to prevent identity theft, 
      harassment, or other risks.
    </p>
   </div>
  </div>

  <!-- fifth -->
  <button class="accordion guidance-accordion">Use Strong and Unique Passwords
  <span class="arrow"> &#5169;</span>
  </button>
  <div class="panel">
    <div class="legislation_Container">
    <p>Ensure the security of your social media accounts
    by using strong, unique passwords for each platform. 
    Avoid using easily guessable passwords and consider using 
    a password manager to securely store and manage your 
    login credentials.
    </p>
   </div>
  </div>

   <!-- sixth -->
   <button class="accordion guidance-accordion">Be Cautious of Accepting Friend Requests
  <span class="arrow"> &#5169;</span>
  </button>
  <div class="panel">
    <div class="legislation_Container">
    <p>Exercise caution when accepting friend 
      requests or connections from individuals you 
      don't know personally. Verify the identity of 
      the requester and consider whether you feel comfortable 
      sharing personal information or engaging in 
      conversations with them.
    </p>
   </div>
  </div>

   </section>


<!-- Javascript code for accordion -->
<script>
  document.addEventListener("DOMContentLoaded", function() {
    var acc = document.getElementsByClassName("accordion");
    var i;
    for (i = 0; i < acc.length; i++) {
      acc[i].nextElementSibling.style.display = "none";
      acc[i].addEventListener("click", function() {
        this.classList.toggle("active");
        var panel = this.nextElementSibling;
        var arrow = this.querySelector('.arrow');
        if (panel.style.display === "block") {
          panel.style.display = "none";
          arrow.innerHTML = '&#5169;';
        } else {
          panel.style.display = "block";
          arrow.innerHTML = '&#5167;';
        }
      });
    }
  });
</script>

<?php
   $pageName = "Legislation and Guidance";
  include('Cus_footer.php');
?>





