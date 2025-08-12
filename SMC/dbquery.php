<?php
   include('dbconnection.php');
?>

<?php 

  // creating user table for admin and customer
  $user = 'CREATE TABLE User
           (
            UserID int NOT NULL PRIMARY KEY Auto_Increment,
            Image_Path varchar(255) DEFAULT NULL, 
            FullName varchar(255) NOT NULL,
            Username varchar(255) NOT NULL,
            Password_hash varchar(255) NOT NULL,
            Email varchar(255) NOT NULL,
            Phone_Number varchar(255) NOT NULL,
            RegisterDate DATETIME  NOT NULL,
            User_Type varchar(255) NOT NULL
           )';

    $UserSQL = mysqli_query($conn , $user);

    if($UserSQL) {
        echo '<p>User table have been created</p>';
    } else {
        echo '<p>Could not create the user table</p>';
    }

    //creating loginlogs table to store user logging attempt
    $loginlogs = 'CREATE TABLE loginlogs (
                  id int(11) NOT NULL,
                  IpAddress varbinary(16) NOT NULL,
                  TryTime bigint(20) NOT NULL
                  )';

    $LoginSql = mysqli_query($conn , $loginlogs);

    if($LoginSql) {
        echo '<p>Loginlogs table have been created</p>';
    } else {
        echo '<p>Could not create the Loginlogs table</p>';
    }

    //creating campaign type table
    $CampaignType = 'CREATE TABLE CampaignType (
                     CampaignTypeID INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
                     CampaignTypeName VARCHAR(255) NOT NULL,
                     CampaignDescription VARCHAR(255) NOT NULL
                    )';

     $CampaignTypeSql = mysqli_query($conn , $CampaignType);

    if($CampaignTypeSql) {
         echo '<p>Campaign Type table have been created</p>';
    } else {
        echo '<p>Could not create the Campaign Type table</p>';
     }

   //Creating campaign Table
    $campaign = 'CREATE TABLE Campaign (
                 CampaignID INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
                 CampName VARCHAR(255) NOT NULL,
                 CampDescription VARCHAR(255) NOT NULL,
                 CampStartDate DATE NOT NULL,
                 CampEndDate DATE NOT NULL,
                 CampStatus VARCHAR(255) NOT NULL,
                 CampFees DECIMAL(10,2) NOT NULL,
                 CampLocation  VARCHAR(255) NOT NULL, 
                 CampAim VARCHAR(255) NOT NULL, 
                 CampVision VARCHAR(255) NOT NULL, 
                 CampImage1 VARCHAR(255), 
                 CampImage2 VARCHAR(255), 
                 CampImage3 VARCHAR(255), 
                 CampImage4 VARCHAR(255),
                 CampaignTypeID int ,
                 FOREIGN KEY (CampaignTypeID) REFERENCES CampaignType (CampaignTypeID) ON DELETE SET NULL
                )';

    $campSQL = mysqli_query($conn , $campaign);

    if($campSQL) {
        echo '<p>Campaign table have been created</p>';
   } else {
       echo '<p>Could not create the Campaign table</p>';
   }

  // creating participate table
    $Participation = 'CREATE TABLE Participate (
                      ParticipateID INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
                      CustomerID INT NOT NULL,
                      CampaignID INT NOT NULL, 
                      ParticipateQty INT NOT NULL,
                      ApplyDate DATE NOT NULL,
                      TotalAmount DECIMAL(10, 2) NOT NULL,
                      Status VARCHAR(50) DEFAULT "Pending",
                      PaymentType VARCHAR(50) NOT NULL,
                      FOREIGN KEY (CustomerID) REFERENCES User(UserID),
                      FOREIGN KEY (CampaignID) REFERENCES Campaign(CampaignID) 
                      )';

    $ParticipateSQL = mysqli_query($conn , $Participation);
     
    if($ParticipateSQL) {
       echo '<p>Participate table have been created</p>';
      } else {
     echo '<p>Could not create the participate table</p>';
      }


    //creating social media technique table
    $mediaAppTechnique = 'CREATE TABLE MediaAppTechnique (
                           MediaAppTechniqueID INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
                           MediaAppName VARCHAR(255) NOT NULL,
                           MediaAppImage_Path varchar(255) DEFAULT NULL,
                           AboutSocialMedia Varchar(255) NOT NULL, 
                           PotentialRisks Varchar(255) NOT NULL,
                           TechniqueName VARCHAR(255) NOT NULL,
                           AboutTechniques Varchar(255) NOT NULL,
                           TechniquesStatus Varchar(255) NOT NULL
                         )';

    $mediaAppSQL = mysqli_query($conn , $mediaAppTechnique);

    if($mediaAppSQL) {
      echo '<p>Social Media Technique table have been created</p>';
    } else {
    echo '<p>Could not create the Social Media Technique table</p>';
    }

   //creating contact table
   $contact = 'CREATE TABLE Contact (
               ContactID INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
               ContactName VARCHAR(255) NOT NULL,
               ContactEmail VARCHAR(255) NOT NULL,
               Subject VARCHAR(255) NOT NULL,
               Message TEXT  NOT NULL
             )';

    $contactSQL = mysqli_query($conn , $contact);

    if($contactSQL) {
        echo '<p>Contact table have been created</p>';
    } else {
    echo '<p>Could not create the contact table</p>';
       }

    //creating parent support table
    $ParentTips  = 'CREATE TABLE ParentTips (
                    TipID INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
                    TipTitle VARCHAR(255) NOT NULL,
                    TipDescription TEXT NOT NULL, 
                    PostDate DATE  NOT NULL,
                    Name VARCHAR(255) 
                    )';

    $TipSQL = mysqli_query($conn , $ParentTips);
     
    if($TipSQL) {
        echo '<p>Parent Tips table have been created</p>';
    } else {
    echo '<p>Could not create the parent tips table</p>';
    }

    //creating newsletter subscribe table
    $Subscribe = 'CREATE TABLE Subscribe (
                  SubscribeID INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
                  UserID Int,
                  SubscribeDate DATE NOT NULL,
                  FOREIGN KEY (UserID) REFERENCES User(UserID)
                  )
                  ';
    
    $SubscribeSQL = mysqli_query($conn , $Subscribe);

    if($SubscribeSQL) {
        echo '<p>Subscribe table have been created</p>';
    }else {
        echo '<p>Could not create subscribe table</p>';
    }

?>



