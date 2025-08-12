-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 05, 2024 at 01:05 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smcdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `campaign`
--

CREATE TABLE `campaign` (
  `CampaignID` int(11) NOT NULL,
  `CampName` varchar(255) NOT NULL,
  `CampDescription` varchar(255) NOT NULL,
  `CampStartDate` date NOT NULL,
  `CampEndDate` date NOT NULL,
  `CampStatus` varchar(255) NOT NULL,
  `CampFees` decimal(10,2) NOT NULL,
  `CampLocation` varchar(255) NOT NULL,
  `CampAim` varchar(255) NOT NULL,
  `CampVision` varchar(255) NOT NULL,
  `CampImage1` varchar(255) DEFAULT NULL,
  `CampImage2` varchar(255) DEFAULT NULL,
  `CampImage3` varchar(255) DEFAULT NULL,
  `CampImage4` varchar(255) DEFAULT NULL,
  `CampaignTypeID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `campaign`
--

INSERT INTO `campaign` (`CampaignID`, `CampName`, `CampDescription`, `CampStartDate`, `CampEndDate`, `CampStatus`, `CampFees`, `CampLocation`, `CampAim`, `CampVision`, `CampImage1`, `CampImage2`, `CampImage3`, `CampImage4`, `CampaignTypeID`) VALUES
(1, 'Online Safety Workshop', ' A workshop aimed at educating teenagers about online safety and promoting responsible social media use.\r\n    ', '2024-07-01', '2024-08-24', 'Available', 50.00, 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15279.34722146442!2d96.16330505!3d16.78479295!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1ed8c7c64cf8b%3A0x2a626d9770fe7346!2sKandawgyi%20park!5e0!3m2!1sen!2smm!4v1711093947561!5m2!1sen!2sm', ' To educate teenagers about online safety\r\n    ', ' To create a safer online environment for teenagers\r\n    ', 'UploadCampImage/65fd3a45516ad_Safety3.jpg', 'UploadCampImage/65fd3a455451f_Safety1.png', 'UploadCampImage/65fd3a4554a00_Safety4.png', 'UploadCampImage/65fd3a4554d69_Safety2.jpg', 2),
(2, 'Cyberbullying Prevention Campaign', 'A campaign focused on raising awareness about cyberbullying and providing strategies to prevent it.\r\n  ', '2024-06-15', '2024-06-30', 'Available', 70.00, 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15279.34722146442!2d96.16330505!3d16.78479295!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1ec821e07a833%3A0xdde741e3cd511209!2sJunction%20City!5e0!3m2!1sen!2smm!4v1711094137678!5m2!1sen!2smm', 'To raise awareness about cyberbullying', 'To empower teenagers to stand up against cyberbullying\r\n  \r\n  ', 'UploadCampImage/65fd3afd52507_Cyber1.png', 'UploadCampImage/65fd3afd5266f_Cyber3.png', 'UploadCampImage/65fd3afd52755_Cyber2.png', 'UploadCampImage/65fd3afd52824_Cyber4.jpg', 3),
(4, 'Digital Literacy Bootcamp', '    A bootcamp designed to enhance teenagers digital literacy skills and critical thinking abilities online.\r\n        ', '2024-10-01', '2024-10-26', 'Available', 60.00, 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15279.34722146442!2d96.16330505!3d16.78479295!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1ec821e07a833%3A0xdde741e3cd511209!2sJunction%20City!5e0!3m2!1sen!2smm!4v1711094137678!5m2!1sen!2smm', '   To improve digital literacy skills\r\n        ', '   To equip teenagers with skills for navigating the digital world\r\n        ', 'UploadCampImage/660a5142b1c29_Literacy2.jpg', 'UploadCampImage/660a5142b43f8_Literacy1.jpg', 'UploadCampImage/660a5142b46c4_Literacy4.jpg', 'UploadCampImage/660a5142b4966_Literacy3.png', 4),
(5, 'Social Media Wellness Retreat', '    A retreat focused on promoting positive mental health and well-being in the age of social media for teenagers.\r\n          ', '2024-05-01', '2024-05-28', 'Available', 100.00, 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15279.34722146442!2d96.16330505!3d16.78479295!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1ec821e07a833%3A0xdde741e3cd511209!2sJunction%20City!5e0!3m2!1sen!2smm!4v1711095395106!5m2!1sen!2smm', '    To promote mental health awareness among teenagers\r\n          ', '     To provide a safe space for teenagers to disconnect and recharge\r\n          ', 'UploadCampImage/65fd3e536a758_retreat3.jpg', 'UploadCampImage/65fd3e536a95c_retreat1.jpg', 'UploadCampImage/660a4a9bda692_Retreat4', 'UploadCampImage/660a4baab1a9b_Wellness2.png', 4),
(6, 'Online Privacy Awareness Campaign', 'A campaign aimed at educating teenagers about the importance of online privacy and protecting personal information.\r\n  ', '2024-09-01', '2024-10-26', 'Available', 30.00, 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3819.1859999553712!2d96.12813707461501!3d16.817126318983778!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1eb3590712cc1%3A0xd1674b74cc622b2f!2sJunction%20Square!5e0!3m2!1sen!2smm!4v17110957034', 'To raise awareness about online privacy among teenagers', 'To empower teenagers to safeguard their personal information online\r\n  ', 'UploadCampImage/65fd40572331c_Privacy3.jpg', 'UploadCampImage/65fd4057234c5_Privacy1.jpeg', 'UploadCampImage/65fd4057235e5_Privacy4.jpg', 'UploadCampImage/65fd4057236ea_Privacy2.jpg', 1),
(7, 'Digital Citizenship ', '   A campaign aimed at promoting responsible digital citizenship among teenagers and fostering a culture of respect online.\r\n        ', '2024-08-24', '2024-09-20', 'Available', 45.00, 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3819.1859999553712!2d96.12813707461501!3d16.817126318983778!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1eb3590712cc1%3A0xd1674b74cc622b2f!2sJunction%20Square!5e0!3m2!1sen!2smm!4v17110957034', '   To do activities and discuss the importance of digital citizenship\r\n        ', '   To encourage teenagers to be responsible digital citizens\r\n        ', 'UploadCampImage/660a5285a60dc_Citizen2.jpg', 'UploadCampImage/660a5285a7f14_Citizen1.jpg', 'UploadCampImage/660a5285a85c1_Citizen4.png', 'UploadCampImage/660a5285a8af2_Citizen3.png', 2);

-- --------------------------------------------------------

--
-- Table structure for table `campaigntype`
--

CREATE TABLE `campaigntype` (
  `CampaignTypeID` int(11) NOT NULL,
  `CampaignTypeName` varchar(255) NOT NULL,
  `CampaignDescription` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `campaigntype`
--

INSERT INTO `campaigntype` (`CampaignTypeID`, `CampaignTypeName`, `CampaignDescription`) VALUES
(1, 'Awareness Campaign', ' Campaigns aimed at raising awareness about social media safety and responsible usage among teenagers.    '),
(2, 'Educational Campaign', 'Campaigns focused on educating teenagers about the risks and consequences associated with inappropriate social media behavior.'),
(3, 'Prevention Campaign', 'Campaigns designed to prevent cyberbullying, online harassment, and other forms of digital abuse.'),
(4, 'Empowerment Campaign', 'Campaigns that empower teenagers to make informed decisions and take control of their online presence through positive digital engagement.'),
(5, 'Teenager Support Campaign', ' Campaigns offering support and resources for teenagers dealing with issues such as cyberbullying, online privacy concerns, and digital addiction.    ');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `ContactID` int(11) NOT NULL,
  `ContactName` varchar(255) NOT NULL,
  `ContactEmail` varchar(255) NOT NULL,
  `Subject` varchar(255) NOT NULL,
  `Message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`ContactID`, `ContactName`, `ContactEmail`, `Subject`, `Message`) VALUES
(1, 'John Doe', 'Doe@gmail.com', 'Inquiry about social media safety tips', 'Hello, I am interested in learning more about the safety tips for teenagers on social media. Can you provide more information?'),
(3, 'Aye Chan ', 'aye124@gmail.com', 'Feedback on website design', 'Hi, I wanted to provide feedback on the design of your website. Overall, it looks great, but I noticed a few areas that could be improved.');

-- --------------------------------------------------------

--
-- Table structure for table `loginlogs`
--

CREATE TABLE `loginlogs` (
  `id` int(11) NOT NULL,
  `IpAddress` varbinary(16) NOT NULL,
  `TryTime` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mediaapptechnique`
--

CREATE TABLE `mediaapptechnique` (
  `MediaAppTechniqueID` int(11) NOT NULL,
  `MediaAppName` varchar(255) NOT NULL,
  `MediaAppImage_Path` varchar(255) DEFAULT NULL,
  `AboutSocialMedia` varchar(255) NOT NULL,
  `PotentialRisks` varchar(255) NOT NULL,
  `TechniqueName` varchar(255) NOT NULL,
  `AboutTechniques` varchar(255) NOT NULL,
  `TechniquesStatus` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mediaapptechnique`
--

INSERT INTO `mediaapptechnique` (`MediaAppTechniqueID`, `MediaAppName`, `MediaAppImage_Path`, `AboutSocialMedia`, `PotentialRisks`, `TechniqueName`, `AboutTechniques`, `TechniquesStatus`) VALUES
(1, 'Facebook', 'UploadMediaImage/6606789a2d5fc_facebook.png', 'Social networking platform                                                                   ', 'Privacy concerns, cyberbullying, fake news , inappropriate content              ', 'Privacy Settings', '    Adjust privacy settings to control who can view your profile and posts                                          ', 'Latest'),
(2, 'Instagram', 'UploadMediaImage/660678b5be1d4_Instagram.png', 'Photo and video sharing platform\r\n                                    ', 'Cyberbullying, image based harassment    ', 'Content Moderation ', ' Report or block accounts spreading hate speech or harmful content\r\n                                    ', 'Latest'),
(4, 'X', 'UploadMediaImage/6606794e3700a_Twitter.png', 'Microblogging platform\r\n        ', 'Misinformation, cyberbullying\r\n        ', 'Twitter Mute and Block', ' Mute or block accounts to avoid seeing unwanted content or interactions\r\n        ', 'Old'),
(5, 'TikTok', 'UploadMediaImage/660679ee7b6ca_tiktok.webp', 'Short-form video platform\r\n            ', 'Privacy concerns, inappropriate content\r\n            ', 'TikTok Content Moderation', '  Report or block videos violating community guidelines        ', 'Old'),
(6, 'Tinder', 'UploadMediaImage/66067d5ce4c73_Tinder.webp', 'World most popular dating application \r\n                                                ', 'Privacy concerns, inappropriate content, online harressment\r\n                                                ', 'Tinder Profile Privacy', '        Limit who can view your profile and personal information \r\n                                                ', 'Latest'),
(7, 'YouTube', 'UploadMediaImage/660681b9c20ef_youtube.webp', 'Video sharing platform\r\n                    ', 'Copyright infringement,inappropriate content\r\n                    ', 'YouTube Channel Settings', '    Manage privacy and content settings for your YouTube channel\r\n                    ', 'Latest'),
(8, 'WhatsApp', 'UploadMediaImage/660681fe70e6a_whatsApp.png', 'Messaging application', 'Privacy concerns, misinformation\r\n    ', 'WhatsApp Backup Encryption', 'Encrypt your chat backups for added privacy\r\n    ', 'Latest'),
(9, 'Viber', 'UploadMediaImage/66068a9f2a8ff_viber.png', 'Messaging and calling app  ', 'Privacy concerns, malware\r\n        ', 'Viber Encryption', ' Enable end-to-end encryption for secure messaging\r\n        ', 'Latest');

-- --------------------------------------------------------

--
-- Table structure for table `parenttips`
--

CREATE TABLE `parenttips` (
  `TipID` int(11) NOT NULL,
  `TipTitle` varchar(255) NOT NULL,
  `TipDescription` text NOT NULL,
  `PostDate` date NOT NULL,
  `Name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parenttips`
--

INSERT INTO `parenttips` (`TipID`, `TipTitle`, `TipDescription`, `PostDate`, `Name`) VALUES
(1, 'Encourage Open Communication', 'Foster trust with your teen by encouraging open conversations about their social media experiences. Listen actively and offer support without judgment.', '2024-03-22', ''),
(2, 'Set Clear Boundaries', 'Establish clear rules and boundaries for social media use, such as screen time limits and guidelines for sharing personal information. Consistency is key.', '2024-03-22', 'Anna Smith'),
(3, 'Stay Informed', 'Educate yourself about the latest social media trends and platforms your teen is using. Stay informed to better understand their online world and provide relevant guidance.', '2024-03-22', ''),
(4, 'Lead By Example', 'Model positive digital behaviors for your teen by practicing responsible social media use yourself. Show them how to use technology mindfully and respectfully.', '2024-03-22', 'Aisha Sharma'),
(6, 'Privacy Concerns', 'Discuss the importance of privacy online and the risks of sharing personal information with strangers. Help your teen understand how to protect their privacy.', '2024-04-01', '');

-- --------------------------------------------------------

--
-- Table structure for table `participate`
--

CREATE TABLE `participate` (
  `ParticipateID` int(11) NOT NULL,
  `CustomerID` int(11) NOT NULL,
  `CampaignID` int(11) NOT NULL,
  `ParticipateQty` int(11) NOT NULL,
  `ApplyDate` date NOT NULL,
  `TotalAmount` decimal(10,2) NOT NULL,
  `Status` varchar(50) DEFAULT 'Pending',
  `PaymentType` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `participate`
--

INSERT INTO `participate` (`ParticipateID`, `CustomerID`, `CampaignID`, `ParticipateQty`, `ApplyDate`, `TotalAmount`, `Status`, `PaymentType`) VALUES
(1, 2, 6, 2, '2024-03-22', 60.00, 'Pending', 'Cash'),
(2, 2, 5, 3, '2024-04-01', 300.00, 'Pending', 'Cash');

-- --------------------------------------------------------

--
-- Table structure for table `subscribe`
--

CREATE TABLE `subscribe` (
  `SubscribeID` int(11) NOT NULL,
  `UserID` int(11) DEFAULT NULL,
  `SubscribeDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subscribe`
--

INSERT INTO `subscribe` (`SubscribeID`, `UserID`, `SubscribeDate`) VALUES
(1, 2, '2024-03-22'),
(2, 3, '2024-03-22'),
(4, 4, '2024-03-23');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `UserID` int(11) NOT NULL,
  `Image_Path` varchar(255) DEFAULT NULL,
  `FullName` varchar(255) NOT NULL,
  `Username` varchar(255) NOT NULL,
  `Password_hash` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Phone_Number` varchar(255) NOT NULL,
  `RegisterDate` datetime NOT NULL,
  `User_Type` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`UserID`, `Image_Path`, `FullName`, `Username`, `Password_hash`, `Email`, `Phone_Number`, `RegisterDate`, `User_Type`) VALUES
(1, 'UserImageUpload/65fd06d2a8a29_Sufia.jpg', 'Sufia Simjee', 'Sufi123', '$2y$10$nejVQwCmA7UL7h9MMb1RreLAXmPfy0KXzcmtjR3.xWZUfNmVW3CeG', 'sufi123@gmail.com', '0987655', '2024-03-22 10:49:30', 'Admin'),
(2, 'UserImageUpload/65fd22674b2b1_Maung.jpg', 'Maung Naing', 'Maung123', '$2y$10$c8uo81b18FrIRWcDpIg4Ke9KkJwLCBH0kdI6CnsvON.WJ0rFu48Lq', 'Maung123@gmail.com', '098766', '2024-03-22 12:47:11', 'User'),
(3, 'UserImageUpload/65fd2e516af59_james.jpg', 'James Bond', 'james123', '$2y$10$0xrz.CN5dKZC2mBpdCOg9u47VAeOouhe5CYdkZOCXmBZ3/qJbZyI.', 'james123@gmail.com', '09766', '2024-03-22 13:38:01', 'User'),
(4, 'UserImageUpload/66027817608be_Zakia.jpg', 'Zakia Sufia Simjee', 'Zakia123', '$2y$10$/5c.iSjudIm8HYgqRFHwceI9to1fI/0UyOgH0KGBLSQv8bRI0nTxK', 'zaki@gmail.com', '097654222', '2024-03-26 13:54:07', 'User');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `campaign`
--
ALTER TABLE `campaign`
  ADD PRIMARY KEY (`CampaignID`),
  ADD KEY `CampaignTypeID` (`CampaignTypeID`);

--
-- Indexes for table `campaigntype`
--
ALTER TABLE `campaigntype`
  ADD PRIMARY KEY (`CampaignTypeID`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`ContactID`);

--
-- Indexes for table `mediaapptechnique`
--
ALTER TABLE `mediaapptechnique`
  ADD PRIMARY KEY (`MediaAppTechniqueID`);

--
-- Indexes for table `parenttips`
--
ALTER TABLE `parenttips`
  ADD PRIMARY KEY (`TipID`);

--
-- Indexes for table `participate`
--
ALTER TABLE `participate`
  ADD PRIMARY KEY (`ParticipateID`),
  ADD KEY `CustomerID` (`CustomerID`),
  ADD KEY `CampaignID` (`CampaignID`);

--
-- Indexes for table `subscribe`
--
ALTER TABLE `subscribe`
  ADD PRIMARY KEY (`SubscribeID`),
  ADD KEY `UserID` (`UserID`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`UserID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `campaign`
--
ALTER TABLE `campaign`
  MODIFY `CampaignID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `campaigntype`
--
ALTER TABLE `campaigntype`
  MODIFY `CampaignTypeID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `ContactID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `mediaapptechnique`
--
ALTER TABLE `mediaapptechnique`
  MODIFY `MediaAppTechniqueID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `parenttips`
--
ALTER TABLE `parenttips`
  MODIFY `TipID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `participate`
--
ALTER TABLE `participate`
  MODIFY `ParticipateID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `subscribe`
--
ALTER TABLE `subscribe`
  MODIFY `SubscribeID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `campaign`
--
ALTER TABLE `campaign`
  ADD CONSTRAINT `campaign_ibfk_1` FOREIGN KEY (`CampaignTypeID`) REFERENCES `campaigntype` (`CampaignTypeID`) ON DELETE SET NULL;

--
-- Constraints for table `participate`
--
ALTER TABLE `participate`
  ADD CONSTRAINT `participate_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `user` (`UserID`),
  ADD CONSTRAINT `participate_ibfk_2` FOREIGN KEY (`CampaignID`) REFERENCES `campaign` (`CampaignID`);

--
-- Constraints for table `subscribe`
--
ALTER TABLE `subscribe`
  ADD CONSTRAINT `subscribe_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
