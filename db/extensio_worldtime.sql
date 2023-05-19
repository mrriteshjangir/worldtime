-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 05, 2023 at 07:16 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `extensio_worldtime`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `AdminUserName` varchar(255) NOT NULL,
  `AdminPassword` varchar(255) NOT NULL,
  `AdminEmailId` varchar(255) NOT NULL,
  `Is_Active` int(11) NOT NULL,
  `CreationDate` timestamp NULL DEFAULT NULL,
  `UpdationDate` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `AdminUserName`, `AdminPassword`, `AdminEmailId`, `Is_Active`, `CreationDate`, `UpdationDate`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'extensionitsolutions@gmail.com', 1, '2021-03-16 17:51:00', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `categorys`
--

CREATE TABLE `categorys` (
  `id` int(11) NOT NULL,
  `CategoryName` varchar(200) DEFAULT NULL,
  `Description` mediumtext DEFAULT NULL,
  `PostingDate` timestamp NULL DEFAULT NULL,
  `UpdationDate` timestamp NULL DEFAULT NULL,
  `Is_Active` int(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `categorys`
--

INSERT INTO `categorys` (`id`, `CategoryName`, `Description`, `PostingDate`, `UpdationDate`, `Is_Active`) VALUES
(1, 'Education', 'News about education', '2023-03-14 12:10:30', NULL, 1),
(2, 'Corona', 'News', '2023-03-21 20:07:08', NULL, 1),
(3, 'World', 'news', '2023-03-21 20:07:21', NULL, 1),
(4, 'Tech', 'news', '2023-03-21 20:07:35', NULL, 1),
(5, 'Entertainment', 'news', '2023-03-21 20:08:13', NULL, 1),
(6, 'Business', 'news', '2023-03-21 20:08:27', NULL, 1),
(7, 'Games', 'news', '2023-03-22 16:41:12', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `postId` char(11) DEFAULT NULL,
  `name` varchar(120) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `comment` mediumtext DEFAULT NULL,
  `PostingDate` timestamp NULL DEFAULT NULL,
  `Is_Active` int(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `postId`, `name`, `email`, `comment`, `PostingDate`, `Is_Active`) VALUES
(1, '2', 'Ritesh', 'ritesh@gbbsk.com', 'Hjnsmksbsb', '2023-03-21 21:27:31', 1);

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int(11) NOT NULL,
  `Name` varchar(100) DEFAULT NULL,
  `Designation` varchar(100) DEFAULT NULL,
  `Image` longtext DEFAULT NULL,
  `PostingDate` timestamp NULL DEFAULT NULL,
  `UpdationDate` timestamp NULL DEFAULT NULL,
  `Is_Active` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `Name`, `Designation`, `Image`, `PostingDate`, `UpdationDate`, `Is_Active`) VALUES
(1, 'Ritesh', 'ABC XYZ', 'TEAM-1683306887jpeg', '2023-05-05 17:04:57', '2023-05-05 17:14:47', 1);

-- --------------------------------------------------------

--
-- Table structure for table `newsposts`
--

CREATE TABLE `newsposts` (
  `id` int(11) NOT NULL,
  `PostTitle` longtext DEFAULT NULL,
  `CategoryId` int(11) DEFAULT NULL,
  `SubCategoryId` int(11) DEFAULT NULL,
  `PostAuthor` varchar(100) DEFAULT NULL,
  `PostType` varchar(50) DEFAULT NULL,
  `PostDetails` longtext CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `PostingDate` timestamp NULL DEFAULT NULL,
  `UpdationDate` timestamp NULL DEFAULT NULL,
  `Is_Active` int(1) DEFAULT NULL,
  `PostImage` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `newsposts`
--

INSERT INTO `newsposts` (`id`, `PostTitle`, `CategoryId`, `SubCategoryId`, `PostAuthor`, `PostType`, `PostDetails`, `PostingDate`, `UpdationDate`, `Is_Active`, `PostImage`) VALUES
(1, 'ChatGPT and generative AI are booming, but the costs can be extraordinary', 4, 2, 'CNBC', 'banner', '<p style=\"text-align: justify; \">Before OpenAIâ€™s ChatGPT gained widespread recognition for its remarkable sentence creation ability, a small startup called Latitude was already impressing users with its AI Dungeon game, which allowed them to use artificial intelligence to generate fantastic tales based on their prompts. However, as AI Dungeon became more popular, Latitude\'s CEO, Nick Walton, observed that the cost of maintaining the text-based role-playing game was escalating. The text-generation software for AI Dungeon was powered by OpenAI\'s GPT language technology, which increased Latitude\'s bill as more people played the game. Additionally, content marketers were utilizing AI Dungeon to generate promotional content, which was a use case that Latitude hadn\'t anticipated, but it was adding to the company\'s AI bill.</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">Walton estimates that at its peak in 2021, Latitude was spending almost $200,000 a month on OpenAIâ€™s generative AI software and Amazon Web Services to handle the millions of user requests it received every day. He mentioned that the company had human employees and AI employees, and it was spending approximately the same amount on both. The cost of machine learning is an uncomfortable reality in the industry as venture capitalists look to invest in potentially trillion-dollar companies, and larger companies like Microsoft, Meta, and Google use their massive capital to create a lead in the technology that smaller challengers cannot keep up with.</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">The high cost of developing and maintaining large language or foundation models, which form the underlying technology for generative AI applications, is a significant issue for the industry. This cost is a structural expense that differs from previous computing booms. Even after building or training the software, it still requires a significant amount of computing power to operate large language models as they perform billions of calculations for each prompt response. This computing power is different from that required for serving web pages or apps, which is far less demanding.</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">These computations necessitate specialized hardware, and most training and inference are now conducted on graphics processing units (GPUs), which were initially intended for 3D gaming but have become the industry norm for AI applications because they can perform many simple calculations concurrently. Nvidia is the primary GPU manufacturer for the AI industry, and its primary data center workhorse chip costs $10,000. Scientists who develop these models often joke that they \"melt GPUs.\" If the margin for AI applications is permanently smaller than that of previous software-as-a-service models due to high computing costs, the current AI boom may be slowed down.</p>', '2023-03-14 12:13:59', '2023-03-21 20:11:52', 1, 'POST-1679418655.jpg'),
(2, 'China should be honest on Covid origin, says US envoy', 2, 0, 'BBC', 'latest', '<p style=\"text-align: justify; \">The US envoy to China has recently urged the country to be more transparent regarding the origins of the Covid-19 virus. This statement comes after reports surfaced that a federal agency found evidence that the pandemic likely began with a laboratory leak in Wuhan. The US Department of Energy has reportedly concluded with low confidence that the virus was accidentally leaked from a laboratory in Wuhan. China\'s foreign ministry has rejected the lab leak theory and claimed that the origins of Covid-19 should not be politicized.</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">Various US agencies have drawn different conclusions with varying degrees of confidence in their findings. The FBI, for instance, concluded with moderate confidence that the virus leaked from a lab. Other studies suggest that the virus originated from animals at the Huanan seafood and wildlife market in Wuhan. The lack of a definitive conclusion on the origin of the Covid-19 pandemic has caused tensions between the US and China.</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">While the US energy department has settled on the lab leak theory, Chinese officials continue to reject the theory and have called on US investigators to stop politicizing origins-tracing. The mishandling of Covid-19 by the Chinese government at every step of the way has left many in the US skeptical of China\'s claims. Ultimately, the origins of Covid-19 will likely continue to be a contentious issue, with both sides remaining firm in their respective positions.</p>', '2023-03-21 20:14:27', '2023-03-21 20:16:45', 1, 'POST-1679429667.jpg'),
(3, 'IND: 248-9 (49) | IND VS AUS, 3rd ODI LIVE Cricket Score and Updates: India Need 22 Runs In 6 Balls', 7, 3, 'Zee News', 'banner', '<p style=\"text-align: justify; \">The third and final ODI of the 3-match series between India and Australia is set to take place in Chennai\'s Chepauk Stadium on Wednesday (March 22). The first game of the series showcased a dominant performance by the hosts but the visitors were ruthless in the next game to take revenge. Rohit Sharma\'s Men in Blue were bundled out for just 117 runs with Mitchell Starc taking a five-wicket haul. Later on, Travis Head and Mitchell Marsh humiliated the Indian bowling attack as Australia chased their target in just 11 overs with 10 wickets in hand.</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">It is a must-win game for India as their proud home record is at stake in the third match. Rain is likely to play a major role in Chennai. A change in the batting lineup is expected as Suryakumar Yadav has got out on a duck twice in the series against Mitchell Starc.</p>', '2023-03-22 16:42:34', '2023-04-12 14:55:21', 1, 'POST-1681311322.png'),
(4, 'Hindenburg Impact: Adani\'s Wealth Down To 60 %, Lost Tag As Richest Indian, New Report Says', 6, 0, 'Zee News', 'latest', '<p style=\"text-align: justify; \">New Delhi: Gautam Adani\'s fortunes have suffered a severe setback on concerns over corporate governance and accounting fraud, leading to Reliance Industries\' Mukesh Ambani replacing the Ahmedabad-based industrialist as the richest Indian. Adani lost Rs 3,000 crore of wealth every week over the last year and his overall net worth is down 60 percent from its peak, as per the M3M Hurun Global Rich List, which pegged Adani\'s overall fortune at USD 53 billion as of mid-March.</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">Ambani also suffered a decline in his fortune but could displace Adani as the richest Indian as his net worth declined by 20 percent to USD 82 billion. Earlier, US-based short-seller Hindenburg Research published a report accusing the Adani group of large-scale accounting fraud and stock manipulation. This led to serious concerns and a free fall in Adani group companies\' share prices. The Gautam Adani-led conglomerate has denied these allegations.</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">Adani and Ambani have slipped down the global billionaires rankings because of the decline in wealth, with the former going down 11 places from the peak to the 23rd richest in the world and the latter coming down to being the ninth richest in the world. However, from a 10-year perspective, both have seen a massive rise in fortunes, with Adani\'s net worth rising 1,225 percent, and Ambani\'s being up by 356 percent, the report said. There are 187 dollar billionaires residing in India, up by 15 over the last year, and the financial capital Mumbai is home to the largest number of them at 66. If one has to look at the number of people of Indian origin globally, there are 217 billionaires, it said.</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">The report said India accounts for 5 percent of the overall billionaire wealth in the world against 32 percent of the US. China is home to the highest number of billionaires in the world, which is five times of India. Indian billionaires lead sectoral lists like Cyrus Poonawala of Pune\'s Serum Institute being the wealthiest in the healthcare sector with USD 27 billion. Similarly, Ashwin Dani\'s family of Asian Paints is the richest entrepreneur in his sector with a wealth of USD 7.1 billion, and the USD 3.3 billion wealth making Byju Raveendran the wealthiest education entrepreneur.</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">India is home to 10 women billionaires, and Radha Vembu is the second richest self-made woman billionaire in the world from the software and services sector with a wealth of USD 4 billion, the Hurun report said.</p>', '2023-03-22 16:44:30', '2023-04-12 14:52:41', 1, 'POST-1681311162.png'),
(5, 'Pakistan Team Will Be Granted Visa By Indian Govt To Play ODI World Cup 2023, Says Report', 7, 3, 'Zee News', 'latest', '<p style=\"text-align: justify; \">India will be hosting ICC ODI World Cup 2023 in October-November. The talks are already on whether Pakistan will fly down to India for the fifty-over tournament. After India refused to travel to Pakistan for Asia Cup scheduled this year right before the World Cup, the Pakistan Cricket Board (PCB) warned India that Men in Green too will refuse to come to India. BCCI secretary and president of the Asian Cricket Council Jay Shah had said that venue of the Asia Cup will have to change as traveling to Pakistan will require approval from the Indian government. In the current scenario, a tour to Pakistan for cricket looks unlikely. There is still no clarity over the confusion over the venue of the Asia Cup.</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">12 Cricket Stadiums Shortlisted To Host ODI World Cup 2023 Matches In India</p><p style=\"text-align: justify; \">BCCI, however, is learned to have told ICC, at the quarterly meetings, that the Indian government will be providing visas for the Pakistani players for the ODI World Cup. ICC has been told that there will not be any issues related to the visa of Pakistani players.</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">BCCI finalize 12 venues</p><p style=\"text-align: justify; \">The Indian cricket board has also said to have finalized 12 cricket stadiums set to host the World Cup, said the same report. They are Bengaluru, Chennai, Delhi, Dharamsala, Guwahati, Hyderabad, Kolkata, Lucknow, Indore, Rajkot, and Mumbai. It is most likely that the world\'s largest stadium in the world Narendra Modi stadium will host the final of the tournament while Eden Gardens (Kolkata), Wankhede stadium (Mumbai), MA Chidambaram stadium (Chennai), and M Chinnaswamy stadium (Bengaluru) are in race to host the semi-finals of the tournament.</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">The dates of the ODI World Cup are yet to be finalized but it is likely that the tournament will be held from October 5 to November 19 in India.</p>', '2023-03-22 16:46:39', '2023-04-12 14:51:38', 1, 'POST-1681311099.png'),
(6, 'Malaika Arora Stuns Like A Ballerina In Black Flared Skirt And Gold Embroidered Blazer: In Pics', 5, 4, 'Zee News', 'top', '<p>Malaika Arora posed like a ballerina in a flared skirt with a gold embroidered blazer in the latest set of pictures she shared on Instagram.<br></p>', '2023-03-22 16:48:41', '2023-04-12 14:53:34', 1, 'POST-1681311215.png'),
(7, 'Another Patanjali Foods FPO To Come Up In April, Says Ramdev', 6, 5, 'ABP News', 'banner', '<p style=\"text-align: justify; \">Baba Ramdev on Thursday said that promoters\' share freeze by the stock exchanges will not impact Patanjali Foods\' operation and the company has started the process of launching a follow-on public offering (FPO) in April to increase the public shareholding to 25 percent.</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">In an interview with the PTI, Ramdev said there would be no impact on Patanjali Foods Ltd\'s (PFL) operation and financial performance and its growth trajectory will remain intact. \"There is no reason for the investors to worry,\" he said.</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">On Wednesday, the stock exchanges, NSE and BSE, froze the shares of Baba Ramdev-led Patanjali Group firm promoters in Patanjali Foods. However, Ramdev said that promoters\' claims are already under lock-in till April 8, 2023, as per SEBI guidelines. He said that the latest move by stock exchanges does not appear to have a negative impact on the functioning of the company. Further, he added that PFL is being operated by the Patanjali group.&nbsp;</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">\"We will be diluting around 6 percent stake. There are no questions about that,\" the yoga guru added. Baba Ramdev also told the news agency, â€œWe will start the process for FPO in April, immediately after finishing the current financial year.\"</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">On Wednesday, Patanjali Foods Ltd (PFL) informed that leading bourses BSE and NSE had frozen shares of its 21 promoter entities, including Patanjali Ayurved and Acharya Balkrishna for failing to meet minimum public shareholding norms.</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">After the NCLT\'s acceptance of the resolution plan submitted by a group led by Patanjali Ayurved Ltd in September 2019, Patanjali Foods was bought by Patanjali Group through an insolvency resolution process. However, when shares were allotted, the aggregate shareholding of the promoter and promoter group in Patanjali Foods increased to 98.87 percent of the total issued, paid-up, and subscribed equity share capital of the company.</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">Rule 19A(5) of the Securities Contracts (Regulation) Rules, 1957 mandates a listed entity to have a minimum public shareholding (MPS) of 25 per cent. According to the rules, if public shareholding in a listed company falls below 25 percent then the company shall bring the public shareholding to 25 percent within a maximum period of three years from the date of such fall and if the public shareholding falls below 10 percent then the same shall be increased to at least 10 percent, within a maximum period of twelve months.</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">As Patanjali Foods Ltd\'s public shareholding fell below 25 percent and 10 percent on December 18, 2019, it was required to increase the minimum public shares by 25 percent before December 18, 2022. The promoter failed to meet the target in time.&nbsp;</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">In March 2022, Patanjali Foods released an FPO, increasing minimum public shares to 19.18 percent by allocating 6.61 crore equity shares. To meet the regulatory requirement, the firm will have further to raise its public shareholding by 5.82 percent.</p>', '2023-03-26 18:25:55', '2023-03-26 18:31:16', 1, 'POST-1679855477.png'),
(8, 'â€˜Abba, You Donâ€™t Live With Us\': Sara Ali Khan Confesses She And Ibrahim Ali Khan Used Divorce To Guilt Trip Saif Ali Khan', 5, 4, 'ABP News', 'banner', '<p style=\"text-align: justify; \">New Delhi: Sara Ali Khan has admitted to gaslighting her parents Saif Ali Khan and Amrita Singh, along with her brother Ibrahim Ali Khan. She said that she and her brother, who were raised by their mother after their parents divorced, would often use the \"victim card\" to get what they wanted from their father, Saif.</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">On the work front, Sara is currently promoting her upcoming film \'Gaslight\' along with Vikrant Massey and Chitrangda Singh. \'Gaslight\' will be streaming on Disney+ Hotstar on March 31st.&nbsp;</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">Bollywood Bubble questioned Sara whether she and her younger brother Ibrahim had ever gaslighted her parents. To which Sara replied, \"Sometimes, we played the victim card. Like the obvious way, in my family dynamic. Like, â€˜Abba is not here mummy, give this to us,â€™ at the age of 11, or, â€˜Abba, you donâ€™t live with us, give this to us,â€™ at the age of 15.\"</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">She further said, \"Replace 11 and 15 with 26. Even at the age of nine-year-old, I think I had the maturity to see that these two people living together in our home were not happy.\"&nbsp;</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">Talking about her parent\'s divorce, she said, \"Suddenly, they were much happier living in two new homes. For instance, my mom, who I donâ€™t think had laughed in 10 years, was suddenly happy, beautiful, and excited, like she deserved to be. Why would I be unhappy if I have two happy parents in two happy homes?\"</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">Saif Ali Khan and Amrita Singh tied the knot in January 1991 and split up in 2004. Sara was born on August 12, 1995, and on March 5, 2001, Ibrahim was born. Later, Saif married actress Kareen Kapoor in 2012. They have two sons, Jehangir Ali Khan, and Taimur Ali Khan.</p>', '2023-03-26 18:27:36', '2023-03-26 18:33:02', 1, 'POST-1679855583.jpg'),
(9, 'Mumbai Police Arrests Man Who Sent Threat Email To Salman Khan From Rajasthan\'s Jodhpur', 5, 4, 'ABP News', 'latest', '<p style=\"text-align: justify; \">The Mumbai police have nabbed a man from Rajasthan in connection with an email threatening superstar Salman Khan that was received at the latter\'s office recently, news agency PTI reported citing officials.</p><p style=\"text-align: justify; \">The accused was apprehended by a team at Bandra police station and is being brought to Mumbai.</p><p style=\"text-align: justify; \">Dhakad Ram Bishnoi (21) is a resident of Siyagon ki Dhani in Rohicha Kalan village, under the jurisdiction of the Luni police station in Jodhpur. As per the report, he was on bail in connection with an Arms Act violation case.</p><p style=\"text-align: justify; \">Jodhpur Deputy Commissioner of Police (West) Gaurav Yadav said a team from Mumbai\'s Bandra police station arrived in the city on Sunday to arrest Bishnoi.</p><p style=\"text-align: justify; \">\"They asked us to assist them in detaining Bishnoi. We provided them support and handed Bishnoi over to the Mumbai Police,\" Yadav was quoted as saying by PTI.&nbsp;</p><p style=\"text-align: justify; \">The complaint about the threat e-mail was recently filed at the Bandra police station by one Prashant Gunjalkar, who police say routinely visits Salman Khan\'s Bandra apartment and operates an artist management company.</p><p style=\"text-align: justify; \">As Gunjalkar was in Khan\'s office in Galaxy Apartment recently, he discovered an email from the ID \"Rohit Garg.\" \"Goldy Bhai (gangster Goldy Brar) wants to talk to Salman Khan face-to-face to close the matter,\" the e-sender mail wrote, adding, \"Agli baar, jhatka dekhne ko milega (You\'ll see something shocking),\" as per the report.&nbsp;</p><p style=\"text-align: justify; \"><br></p><p style=\"text-align: justify; \">After receiving the threat email, the Mumbai police filed a first information report (FIR) against gangsters Lawrence Bishnoi and Goldy Brar. According to the police, the FIR was filed under sections 120-B (criminal conspiracy), 506-II (criminal intimidation), and 34 (common intention) of the Indian Penal Code (IPC).</p><p style=\"text-align: justify; \"><b>\'No Link Between Accused And Lawrence Bishnoi\': Jodhpur Police</b></p><p style=\"text-align: justify; \">Jodhpur DCP said that the accused was arrested by the Sardarpura police in September last year for illegally possessing a weapon and was released on bail. However, no connection between him and Lawrence Bishnoi or any other local gang has been discovered during the investigation, he added.</p><p style=\"text-align: justify; \">According to Jodhpur police, a case was also filed against Bishnoi on March 24 at Mansa\'s Sadar police station in Punjab for sending a similar threatening email to the father of slain Punjabi singer Sidhu Moosewala.</p><p style=\"text-align: justify; \">On Sunday, a team of Punjab Police officers also arrived in Jodhpur to arrest Bishnoi, he said.</p><p style=\"text-align: justify; \">However, the Punjab Police will have to wait until the Mumbai Police complete their investigation before claiming Bishnoi\'s custody, he added.</p>', '2023-03-26 18:29:50', '2023-04-12 14:49:53', 1, 'POST-1681310993.png');

-- --------------------------------------------------------

--
-- Table structure for table `responses`
--

CREATE TABLE `responses` (
  `id` int(11) NOT NULL,
  `Name` varchar(100) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `Message` longtext DEFAULT NULL,
  `Reply` longtext DEFAULT NULL,
  `PostingDate` timestamp NULL DEFAULT NULL,
  `ReplyDate` timestamp NULL DEFAULT NULL,
  `Is_Active` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subcategorys`
--

CREATE TABLE `subcategorys` (
  `SubCategoryId` int(11) NOT NULL,
  `CategoryId` int(11) DEFAULT NULL,
  `Subcategory` varchar(255) DEFAULT NULL,
  `SubCatDescription` mediumtext DEFAULT NULL,
  `PostingDate` timestamp NULL DEFAULT NULL,
  `UpdationDate` timestamp NULL DEFAULT NULL,
  `Is_Active` int(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `subcategorys`
--

INSERT INTO `subcategorys` (`SubCategoryId`, `CategoryId`, `Subcategory`, `SubCatDescription`, `PostingDate`, `UpdationDate`, `Is_Active`) VALUES
(1, 1, 'Exams', 'News about educational exams', '2023-03-14 12:11:24', NULL, 1),
(2, 4, 'AI', 'AI News', '2023-03-21 20:09:22', NULL, 1),
(3, 7, 'Cricket', 'news', '2023-03-22 16:41:27', NULL, 1),
(4, 5, 'Bollywood', 'news', '2023-03-22 16:47:40', NULL, 1),
(5, 6, 'IPO', 'IPO', '2023-03-26 18:23:14', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `visiters`
--

CREATE TABLE `visiters` (
  `id` int(11) NOT NULL,
  `visiterIp` varchar(100) DEFAULT NULL,
  `visiterCity` varchar(100) DEFAULT NULL,
  `visiterRegion` varchar(100) DEFAULT NULL,
  `visiterCountry` varchar(100) DEFAULT NULL,
  `visiterPostal` int(11) DEFAULT NULL,
  `visiterLatitude` double DEFAULT NULL,
  `visiterLongitude` double DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `visiters`
--

INSERT INTO `visiters` (`id`, `visiterIp`, `visiterCity`, `visiterRegion`, `visiterCountry`, `visiterPostal`, `visiterLatitude`, `visiterLongitude`, `createdAt`) VALUES
(1, '103.155.210.99', 'Nagpur', 'Maharashtra', 'India', 440018, 21.1161, 79.0706, '2023-03-22 00:20:13'),
(2, '88.99.99.104', 'Falkenstein', 'Saxony', 'Germany', 8223, 50.475, 12.365, '2023-04-05 21:23:59'),
(3, '27.7.132.53', 'Bengaluru', 'Karnataka', 'India', 560001, 12.9634, 77.5855, '2023-04-11 21:57:30'),
(4, '27.7.102.181', 'Bengaluru', 'Karnataka', 'India', 560076, 12.9634, 77.5855, '2023-04-12 21:18:51'),
(5, '27.4.87.102', 'Bengaluru', 'Karnataka', 'India', 560001, 12.9634, 77.5855, '2023-05-05 22:35:21');

-- --------------------------------------------------------

--
-- Table structure for table `webpages`
--

CREATE TABLE `webpages` (
  `id` int(11) NOT NULL,
  `PageName` varchar(200) DEFAULT NULL,
  `PageTitle` mediumtext DEFAULT NULL,
  `Description` longtext DEFAULT NULL,
  `PostingDate` timestamp NULL DEFAULT NULL,
  `UpdationDate` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `webpages`
--

INSERT INTO `webpages` (`id`, `PageName`, `PageTitle`, `Description`, `PostingDate`, `UpdationDate`) VALUES
(1, 'aboutus', 'About News Portal', '<p style=\"border: 0px; font-family: &quot;Open Sans&quot;, sans-serif; font-size: 16px; outline-style: initial; outline-width: 0px; -webkit-font-smoothing: antialiased; overflow-wrap: break-word; padding: 0px 0px 30px; color: rgb(54, 56, 66); text-align: justify;\"><span style=\"border: 0px; font-family: inherit; font-size: 14px; font-style: inherit; font-weight: inherit; outline-style: initial; outline-width: 0px; -webkit-font-smoothing: antialiased; overflow-wrap: break-word;\">The news portal is a platform primarily web-based that collects facts entirely from selected resource targeting specific individuals and gain customers with the maximum facts applicable for his or her perspective. With time, simple web portals have advanced into complex portal structures that aid virtual buyers interaction enormously. A News Portal is basically a website theme design that is creative and has some good features that permit you to make a quick and effective style as per your necessities. Themes are fully custom-made and are available freely (some themes are paid) so you can do changes easily that fitting to your requirement. News Portal is an e-Learning platform where you can share any type of news. The news is updated fast and easily and time-saving also money-saving in nature. News portal may have images, videos, blogs, etc. You can update news in the top featured, ads.</span></p><p style=\"border: 0px; font-family: &quot;Open Sans&quot;, sans-serif; font-size: 16px; outline-style: initial; outline-width: 0px; -webkit-font-smoothing: antialiased; overflow-wrap: break-word; padding: 0px 0px 30px; color: rgb(54, 56, 66); text-align: justify;\"><span style=\"border: 0px; font-family: inherit; font-size: 14px; font-style: inherit; font-weight: inherit; outline-style: initial; outline-width: 0px; -webkit-font-smoothing: antialiased; overflow-wrap: break-word;\"><span lucida=\"\" sans=\"\" unicode\",=\"\" \"lucida=\"\" grande\",=\"\" sans-serif;\"=\"\" style=\"border: 0px; font-family: inherit; font-style: inherit; font-weight: 700; outline-style: initial; outline-width: 0px; -webkit-font-smoothing: antialiased; overflow-wrap: break-word;\">A news portal is one of the ways to reach the current information and technology news and market trends. Now a day\'s people use an online news portal or website to know the latest updates and news across the globe. It is flexible to read and get the latest news everywhere that you want via an online news portal.</span></span></p><p style=\"border: 0px; font-family: &quot;Open Sans&quot;, sans-serif; font-size: 16px; outline-style: initial; outline-width: 0px; -webkit-font-smoothing: antialiased; overflow-wrap: break-word; padding: 0px 0px 30px; color: rgb(54, 56, 66); text-align: justify;\"><span style=\"border: 0px; font-family: inherit; font-size: 14px; font-style: inherit; font-weight: inherit; outline-style: initial; outline-width: 0px; -webkit-font-smoothing: antialiased; overflow-wrap: break-word;\"><span style=\"border: 0px; font-family: &quot;lucida sans unicode&quot;, &quot;lucida grande&quot;, sans-serif; font-style: inherit; font-weight: inherit; outline-style: initial; outline-width: 0px; -webkit-font-smoothing: antialiased; overflow-wrap: break-word;\">We initially identify the potential market for the clients and create plenty of layout designs on what kind of news the portal cover. By integrating a comprehensive&nbsp;<a href=\"https://squareit.in/adminweb/%22https:/squareit.in/content-marketing%22\" style=\"border: 0px; font-family: inherit; font-style: inherit; font-weight: inherit; outline-style: initial; outline-width: 0px; -webkit-font-smoothing: antialiased; overflow-wrap: break-word; color: rgb(136, 136, 136);\">Content Management System</a>&nbsp;(CMS) into the website, it enables quick loading with rich customized modules like the breaking news section, top stories, photo gallery, videos, advanced search options etc. to increase usability and provide more features.</span></span></p>', '2018-06-30 18:01:03', '2021-04-19 16:52:18'),
(2, 'contactus', 'Contact Details', '<p><font face=\"Arial Black\"><b><font face=\"Arial Black\">Address:</font></b> </font><font face=\"Helvetica\">91, Ganesh Nagar, Nandanvan,<br></font></p><p><font face=\"Helvetica\">Nagpur – 440009 (Maharashtra, India).</font></p><p><font face=\"Arial Black\"><b><font face=\"Arial Black\">Phone Number:</font></b> </font><font face=\"Helvetica\">Support:<a href=\"tel:91800700428\">+91-800700428</a></font></p><p><font face=\"Arial Black\"><b><font face=\"Arial Black\">Email -id:</font></b> </font><font face=\"Helvetica\"><u><a href=\"mailto:admin@worldtime.cf\">admin@worldtime.cf</a></u></font></p>', '2018-06-30 18:01:36', '2021-04-19 17:08:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categorys`
--
ALTER TABLE `categorys`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsposts`
--
ALTER TABLE `newsposts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `responses`
--
ALTER TABLE `responses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subcategorys`
--
ALTER TABLE `subcategorys`
  ADD PRIMARY KEY (`SubCategoryId`);

--
-- Indexes for table `visiters`
--
ALTER TABLE `visiters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `webpages`
--
ALTER TABLE `webpages`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categorys`
--
ALTER TABLE `categorys`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `newsposts`
--
ALTER TABLE `newsposts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `responses`
--
ALTER TABLE `responses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subcategorys`
--
ALTER TABLE `subcategorys`
  MODIFY `SubCategoryId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `visiters`
--
ALTER TABLE `visiters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `webpages`
--
ALTER TABLE `webpages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
