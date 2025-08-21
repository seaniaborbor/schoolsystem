-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 21, 2025 at 08:16 AM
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
-- Database: `bedell_update`
--

-- --------------------------------------------------------

--
-- Table structure for table `academicyeartable`
--

CREATE TABLE `academicyeartable` (
  `academicYearId` int(11) NOT NULL,
  `academicYear` varchar(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `academicyeartable`
--

INSERT INTO `academicyeartable` (`academicYearId`, `academicYear`) VALUES
(1, '2025-2026');

-- --------------------------------------------------------

--
-- Table structure for table `blog`
--

CREATE TABLE `blog` (
  `id` int(225) NOT NULL,
  `title` varchar(225) NOT NULL,
  `featureImg` varchar(225) NOT NULL,
  `postbody` longtext NOT NULL,
  `category` varchar(50) NOT NULL,
  `createdBy` varchar(100) NOT NULL,
  `createdAt` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog`
--

INSERT INTO `blog` (`id`, `title`, `featureImg`, `postbody`, `category`, `createdBy`, `createdAt`) VALUES
(11, '2024/2025 Graduation Program', '1753670902_044dc6b35aad4f73c352.jpg', '<p>Christiana Bedell Preparatory School marked another milestone in its history with an unforgettable graduation ceremony for its 9th-grade class of 2024/2025. The event, held was a vibrant celebration of academic achievement, vocational excellence, and the bright futures awaiting these young scholars.</p><h3><strong>A Ceremony of Pride and Promise</strong></h3><p>The graduating class, dressed in crisp academic regalia, marched proudly into the hall as families, teachers, and special guests applauded their accomplishments. The ceremony highlighted not only their academic success but also the practical skills they mastered through the school\'s renowned vocational programs.</p><h3><strong>Key Moments from the Event</strong></h3><ul><li><strong>Inspiring Words</strong>: [Guest Speaker\'s Name], [Title/Position], delivered a powerful keynote address, urging graduates to embrace lifelong learning and use their skills to contribute to Liberia\'s growth.</li><li><strong>Vocational Showcase</strong>: A special exhibition displayed the graduates\' work in catering, electrical skills, computer technology, and architectural drafting, demonstrating their hands-on expertise.</li><li><strong>Awards &amp; Honors</strong>: Outstanding students were recognized for excellence in academics, vocational training, and leadership.</li><li><strong>Student Reflections</strong>: Valedictorian [Student\'s Name] moved the audience with a heartfelt speech about perseverance and gratitude.</li></ul><h3><strong>A Joyous Atmosphere</strong></h3><p>The excitement was palpable as graduates cheered for one another, took photos with proud teachers, and celebrated with their families. \"This is just the beginning,\" said [Teacher\'s Name], a long-time instructor at Christiana Bedell. \"These students have the knowledge and skills to achieve greatness.\"</p><p>The ceremony concluded with a lively reception featuring dishes prepared by the catering students—a delicious testament to their vocational training.</p><p>Christiana Bedell Preparatory School congratulates the Class of 2024/2025 and looks forward to their future successes!</p><p><i>For photos and highlights from the event, visit [school website/social media link].</i></p><p><strong>Contact:</strong><br>Christiana Bedell Preparatory School<br>New Georgia Housing Estate, Monrovia, Liberia<br>(+231) 77 707 6616 |&nbsp;<a href=\"mailto:christianabedell@yahoo.com\">christianabedell@yahoo.com</a></p>', 'News', '', '2025-05-25'),
(12, 'Digital Gradebook and Report Card System', '1753670451_53e5b47dea7447018960.png', '<p>Christiana Bedell Preparatory School is pleased to announce the implementation of our new Online Student Gradesheet and Yearly Report Card Management System, commencing with the 2024/2025 academic year. This innovative digital platform will provide parents and students with secure, real-time access to academic performance records, marking a significant advancement in our educational administration.</p><h3><strong>Key Features of the New System</strong></h3><ul><li><strong>Instant Academic Monitoring</strong>: Parents and students may access updated grades and teacher assessments at any time</li><li><strong>Digital Report Cards</strong>: Year-end evaluations will be available electronically, replacing traditional paper reports</li><li><strong>Attendance Tracking</strong>: Real-time monitoring of student attendance records</li><li><strong>Direct Communication</strong>: Secure messaging between parents and teachers</li><li><strong>Cross-Platform Accessibility</strong>: Compatible with desktop computers, tablets, and mobile devices</li></ul><h3><strong>Implementation Details&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong></h3><p>Authorized login credentials will be distributed to parents and guardians at the start of the academic year. The system has been designed with robust security measures to protect student data while ensuring convenient access for families.</p><p>\"Our transition to digital grade reporting reflects Christiana Bedell\'s commitment to educational innovation,\" stated Mr. Fedrick Momo. \"This system will enhance transparency, improve parent-teacher collaboration, and provide students with immediate feedback on their academic progress.\"</p><p>Parents requiring assistance with the new platform may contact the school administration office during regular business hours. Training sessions will be offered to ensure all families can effectively utilize this new resource.</p><p>This technological advancement represents another step forward in Christiana Bedell Preparatory School\'s mission to combine academic excellence with modern solutions, preparing students for success in an increasingly digital world.</p><p><i>For additional information, please contact:</i><br><br>&nbsp;</p><p>Christiana Bedell Preparatory School Administration<br>New Georgia Housing Estate, Monrovia, Liberia</p><p><br>Phone: (+231) 77 707 6616<br>Email:&nbsp;<a href=\"mailto:christianabedell@yahoo.com\">christianabedell@yahoo.com</a></p>', 'News', '', '2025-05-27');

-- --------------------------------------------------------

--
-- Table structure for table `blog_comments`
--

CREATE TABLE `blog_comments` (
  `id` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `comment` longtext NOT NULL,
  `postId` int(225) NOT NULL,
  `posted_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog_comments`
--

INSERT INTO `blog_comments` (`id`, `name`, `email`, `comment`, `postId`, `posted_at`) VALUES
(1, 'Tarnue', 'admin@gmail.com', 'This is amazing to see my self commenting on my own application like hell', 2, '2023-12-25'),
(3, 'Prince Bunah', 'admin@gmail.com', 'it is so amazing and very much good. What a nice application to use in this kindo of eara. You\'re doing well&lt;script&gt;alert(\'ok\')&lt;/script&gt;', 2, '2023-12-25'),
(4, 'Tarnue', 'mathematics104@gmail.com', 'Thank you for the comments and I lookforward to hearing from you', 2, '2023-12-25'),
(5, 'Tarnue', 'mathematics104@gmail.com', 'Thank you for the comments and I lookforward to hearing from you', 2, '2023-12-25'),
(6, 'Tarnue', 'garmai@gmail.com', 'it is so amazing and very much good. What a nice application to use in this kindo of eara. You\'re doing well&lt;script&gt;alert(\'ok\')&lt;/script&gt;', 2, '2023-12-25'),
(7, 'Tarnue', 'admin@gmail.com', 'This Article is very helpful and I look forward to getting more content like this. ', 4, '2024-01-06'),
(8, 'Tarnue', 'garmai@gmail.com', 'Multiply sea night grass fourth day sea lesser rule open subdue female fill which them Blessed, give fill lesser bearing multiply sea night grass fourth day sea lesser', 1, '2024-01-21'),
(9, 'Tarnue', 'fake@gmail.com', 'Multiply sea night grass fourth day sea lesser rule open subdue female fill which them Blessed, give fill lesser bearing multiply sea night grass fourth day sea lesser', 6, '2024-01-21'),
(10, 'James Morlu', 'james@gmail.com', 'I really like this website and love the way it is laid out. Thank to the administration for publishing this amazing website. ', 5, '2024-01-21');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(225) NOT NULL,
  `post_category` varchar(20) NOT NULL,
  `description` varchar(225) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `post_category`, `description`, `createdAt`) VALUES
(2, 'News', 'All posts that has to deal with news, events etc', '2024-01-20 03:03:31'),
(4, 'Article', 'Posts that has to do with sharing of insight on issues', '2024-01-20 03:05:59'),
(7, 'Extra Activity', 'Use this if you create a post for extra curricula activities.', '2025-06-15 19:01:54'),
(9, 'Home Economics', 'Vocational courses that focus on food preparation, nutrition, and household management, which are core components of home economics.', '2025-08-08 18:21:06'),
(10, 'Technical Courses', 'These courses emphasize practical, technical skills applicable in industries like engineering, IT, and construction.', '2025-08-08 18:23:50'),
(11, 'Design', 'If your program has a specific categorization (e.g., Creative Arts, Fashion Design, or Applied Design), these would likely align there', '2025-08-08 18:31:22');

-- --------------------------------------------------------

--
-- Table structure for table `coursestable`
--

CREATE TABLE `coursestable` (
  `courseId` int(225) NOT NULL,
  `courseImage` varchar(225) NOT NULL,
  `courseTitle` varchar(225) NOT NULL,
  `courseCategory` varchar(50) NOT NULL,
  `aboutCourse` longtext NOT NULL,
  `courseCreatedBy` varchar(225) NOT NULL,
  `courseUpdatedBy` varchar(50) NOT NULL,
  `courseLastUpdatedAt` varchar(50) NOT NULL,
  `courseCreatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coursestable`
--

INSERT INTO `coursestable` (`courseId`, `courseImage`, `courseTitle`, `courseCategory`, `aboutCourse`, `courseCreatedBy`, `courseUpdatedBy`, `courseLastUpdatedAt`, `courseCreatedAt`) VALUES
(8, '1753667895_1137cf1eb865cf31b349.jpg', 'Electricity Training ', 'Technical Courses', '<p>In today\'s tech-driven world, <strong>electricity powers everything</strong>—from homes and businesses to smartphones and hospitals. At <strong>Christiana Bedell Preparatory School</strong>, our <strong>Electricity vocational program</strong> gives students hands-on skills that light up career opportunities and empower them to solve real-world problems.</p><h2><strong>???? Why Electricity?</strong></h2><h3><strong>1. High-Demand Career Skills</strong></h3><p>Liberia needs skilled electricians! Students learn:<br>✔ <strong>Wiring &amp; circuit installation</strong><br>✔ <strong>Basic home electrical repairs</strong><br>✔ <strong>Safety procedures</strong><br>✔ <strong>Solar energy basics</strong> (a growing field in Liberia!)</p><h3><strong>2. Practical Life Skills</strong></h3><p>Even if they don’t become electricians, students gain:<br>✔ <strong>Problem-solving abilities</strong> (troubleshooting electrical issues)<br>✔ <strong>Hands-on technical experience</strong> (using real tools)<br>✔ <strong>Safety knowledge</strong> (protecting themselves at home)</p><h3><strong>3. STEM Foundation for Future Engineers</strong></h3><p>This course strengthens skills for careers in:<br>✔ <strong>Electrical engineering</strong><br>✔ <strong>Renewable energy</strong><br>✔ <strong>Technology &amp; innovation</strong></p><h3><strong>4. Affordable Professional Training</strong></h3><p>For just <strong>$40 per semester</strong>, students get skills that could cost hundreds elsewhere!</p><h2><strong>Who Should Take This Course?</strong></h2><p>This program is <strong>compulsory for Grades 4-9</strong>, but ideal for:</p><ul><li><strong>Future electricians &amp; engineers</strong></li><li><strong>Students who love fixing things</strong></li><li><strong>Tech enthusiasts curious about how devices work</strong></li><li><strong>Anyone who wants practical life skills</strong></li></ul><h2><strong>Success Stories</strong></h2><p>Our graduates have:<br>✔ <strong>Started electrical repair businesses</strong><br>✔ <strong>Worked on solar panel installations</strong><br>✔ <strong>Gone on to engineering programs</strong></p><h2><strong>Enroll Now!</strong></h2><p><strong>Registration for 2025-2026 closes August 29!</strong> Give your child skills that never lose power.</p><p>???? <strong>Visit us today to secure a spot!</strong></p><p><i>\"Electricity is the future—empower your child with skills that light up their path!\"</i><br><strong>– Christiana Bedell Preparatory School</strong></p><p><br><br>&nbsp;</p>', '', '', '', '2025-08-17 10:16:03'),
(9, '1753667600_4ba6353ca54656758094.jpg', 'Catering', 'Extra Activity', '<p>At <strong>Christiana Bedell Preparatory School</strong>, we believe that cooking is more than just preparing meals—it’s an art, a science, and a valuable life skill. Our <strong>Catering vocational program</strong> is designed to nurture creativity, discipline, and entrepreneurship in students while equipping them with professional culinary techniques.</p><h2><strong>Why Choose Catering?</strong></h2><h3><strong>1. A Skill for Life</strong></h3><p>Cooking is an essential life skill that stays with your child forever. Whether they dream of becoming a chef, running a restaurant, or simply want to cook delicious meals for their future family, this program gives them a strong foundation.</p><h3><strong>2. Career Opportunities in Liberia’s Growing Food Industry</strong></h3><p>Liberia’s hospitality and catering sector is expanding, with demand for skilled chefs, bakers, and food entrepreneurs. Our students learn:<br>✔ <strong>Professional cooking techniques</strong><br>✔ <strong>Baking &amp; pastry skills</strong><br>✔ <strong>Food safety &amp; hygiene</strong><br>✔ <strong>Menu planning &amp; cost management</strong></p><h3><strong>3. Boosts Creativity &amp; Problem-Solving</strong></h3><p>Cooking encourages:<br>✔ <strong>Innovation</strong> (experimenting with flavors)<br>✔ <strong>Precision</strong> (measuring ingredients accurately)<br>✔ <strong>Time management</strong> (preparing meals efficiently)</p><h3><strong>4. Hands-On Learning with Real-World Experience</strong></h3><p>Students don’t just watch—they cook! Our program includes:<br>✔ <strong>Live cooking sessions</strong><br>✔ <strong>School event catering opportunities</strong><br>✔ <strong>Guest chef workshops</strong></p><h3><strong>5. Affordable &amp; Practical</strong></h3><p>For just <strong>$40 per semester</strong>, your child gains access to professional training that would cost much more elsewhere.</p><h2><strong>Who Should Enroll?</strong></h2><p>This course is <strong>compulsory for Grades 4-9</strong>, but it’s perfect for:</p><ul><li><strong>Future chefs &amp; restaurateurs</strong></li><li><strong>Students who love cooking at home</strong></li><li><strong>Those interested in food business &amp; hospitality</strong></li><li><strong>Anyone who wants to eat healthier &amp; cook confidently</strong></li></ul><h2><strong>&nbsp;Success Stories</strong></h2><p>Our alumni have gone on to:</p><ul><li>Work in <strong>hotels &amp; restaurants</strong></li><li>Start <strong>small catering businesses</strong></li><li>Study <strong>culinary arts abroad</strong></li></ul><h2><strong>&nbsp;Enroll Now!</strong></h2><p>Spaces are limited—<strong>registration for 2025-2026 closes August 29!</strong> Give your child the gift of culinary mastery.</p><p>???? <strong>Visit our office or contact the registrar today!</strong></p><p>&nbsp;</p><p><i>\"Good food is the foundation of happiness. Equip your child with skills that last a lifetime.\"</i><br><strong>– Christiana Bedell Preparatory School</strong></p>', '', '', '', '2025-07-28 01:53:20'),
(10, '1753667299_f4ac424c04346d99aa58.jpg', 'Computer Technology', 'Extra Activity', '<p>In today’s digital world, computer skills are no longer optional—they’re essential. At <strong>Christiana Bedell Preparatory School</strong>, our <strong>Computer Technology vocational program</strong> equips students with the tools they need to thrive in an increasingly tech-driven society. Whether your child dreams of becoming a software engineer, a digital entrepreneur, or simply wants to gain a competitive edge, this program provides the perfect foundation.</p><h2>Why Computer Technology?</h2><p>The future belongs to those who can navigate, innovate, and create with technology. Here’s why enrolling your child in our <strong>Computer Technology vocational course</strong> is one of the best decisions you can make:</p><h3>1. <strong>Future-Proof Career Opportunities</strong></h3><p>From coding and cybersecurity to artificial intelligence and digital marketing, tech skills open doors to high-demand careers. Liberia’s job market—and the global economy—increasingly rewards those with digital literacy.</p><h3>2. <strong>Hands-On Learning with Real-World Applications</strong></h3><p>Our program goes beyond theory. Students work with:<br>✔ <strong>Programming basics</strong> (Scratch, Python, or HTML)<br>✔ <strong>Microsoft Office &amp; Google Workspace</strong> (essential for school and work)<br>✔ <strong>Internet safety &amp; cybersecurity</strong> (protecting themselves online)<br>✔ <strong>Basic hardware troubleshooting</strong> (fixing common tech issues)</p><h3>3. <strong>Boosts Academic Performance</strong></h3><p>Technology enhances learning across all subjects. Students who master digital tools often improve in:<br>✔ <strong>Math &amp; Logic</strong> (through coding exercises)<br>✔ <strong>Creativity &amp; Problem-Solving</strong> (via multimedia projects)<br>✔ <strong>Research &amp; Communication</strong> (using online resources effectively)</p><h3>4. <strong>Affordable &amp; Accessible</strong></h3><p>Unlike private coding academies, our vocational program is <strong>just $40 per semester</strong>—making tech education affordable for all families.</p><h3>5. <strong>Certification &amp; Competitive Edge</strong></h3><p>Students who complete the course receive a <strong>certificate</strong>, giving them an advantage in high school, college, and job applications.</p><h2>Who Should Enroll?</h2><p>This course is <strong>compulsory for Grades 4-9</strong> at Christiana Bedell, but it’s especially beneficial for:</p><ul><li><strong>Curious learners</strong> who enjoy problem-solving</li><li><strong>Future entrepreneurs</strong> who want to build websites or apps</li><li><strong>Students aiming for STEM careers</strong> (engineering, medicine, IT)</li><li><strong>Any child who will use a computer in their future job</strong> (which is nearly everyone!)</li></ul><h2>&nbsp;Success Stories</h2><p>Many of our alumni have gone on to:</p><ul><li>Study <strong>Computer Science at university</strong></li><li>Work in <strong>Liberia’s growing tech sector</strong></li><li>Start their own <strong>digital businesses</strong></li></ul><h2><strong>Enroll Your Child Today!</strong></h2><p>Spaces fill quickly—<strong>registration for 2025-2026 closes August 29!</strong> Give your child the skills they need to succeed in the digital age.</p><p><strong>Visit our office or contact the registrar to secure a spot!</strong></p><p>&nbsp;</p><p><i>\"In a world run by technology, giving your child computer skills is like giving them a key to the future.\"</i><br><strong>– Christiana Bedell Preparatory School</strong></p><p>&nbsp;</p>', '', '', '', '2025-07-28 01:48:19'),
(11, '1753668087_51ae757440cff5db4c87.jpg', 'Architectural Drafting', 'Extra Activity', '<p>At Christiana Bedell Preparatory School, our <strong>Architectural Drafting vocational program</strong> equips students with the foundational skills to design, plan, and visualize structures—an essential skill set for Liberia\'s growing construction and urban development sectors.</p><h2><strong>Why Architectural Drafting Matters</strong></h2><h3><strong>1. Develops High-Value Technical Skills</strong></h3><p>Students gain proficiency in:</p><ul><li>Technical drawing and blueprint reading</li><li>Scale modeling and spatial visualization</li><li>Basic architectural design principles</li><li>Computer-Aided Design (CAD) fundamentals</li></ul><h3><strong>2. Creates Pathways to Lucrative Careers</strong></h3><p>Liberia\'s construction boom demands skilled drafters for:</p><ul><li>Architectural firms and engineering consultancies</li><li>Government urban planning departments</li><li>Real estate development companies</li><li>Infrastructure projects</li></ul><h3><strong>3. Enhances Academic Performance</strong></h3><p>The program strengthens:</p><ul><li>Geometry and mathematics application</li><li>Problem-solving through design challenges</li><li>Attention to detail and precision</li></ul><h3><strong>4. Affordable Professional Training</strong></h3><p>At just $40 per semester, we provide access to tools and training typically only available in expensive technical institutes.</p><h2><strong>Program Highlights</strong></h2><h3><strong>Hands-On Learning</strong></h3><ul><li>Drafting table exercises with professional tools</li><li>Site measurement and documentation practice</li><li>3D model building projects</li></ul><h3><strong>Real-World Applications</strong></h3><p>Students work on:</p><ul><li>Residential home designs</li><li>Community space planning</li><li>Sustainable building concepts</li></ul><h2><strong>Who Should Enroll?</strong></h2><p>This compulsory course for Grades 4-9 is ideal for:</p><ul><li>Future architects and engineers</li><li>Students interested in construction trades</li><li>Creative thinkers who enjoy design challenges</li><li>Those considering technical college programs</li></ul><h2><strong>Graduate Successes</strong></h2><p>Our alumni have:</p><ul><li>Continued to technical drafting programs at Booker Washington Institute</li><li>Secured apprenticeships with architectural firms</li><li>Applied skills to family construction businesses</li></ul><h2><strong>Enrollment Information</strong></h2><p>Registration for the 2025-2026 academic year closes August 29. Spaces are limited for this popular program.</p><p><strong>Visit our administration office today to register your child for this career-building opportunity.</strong></p><p><i>\"Great buildings begin on the drafting table. Help your child design their future today.\"</i></p><p>&nbsp;</p>', '', '', '', '2025-07-28 02:01:27');

-- --------------------------------------------------------

--
-- Table structure for table `documents_table`
--

CREATE TABLE `documents_table` (
  `docId` int(11) NOT NULL,
  `docTitle` varchar(255) NOT NULL,
  `docDescription` text DEFAULT NULL,
  `docAccessbility` int(1) NOT NULL,
  `docFile` varchar(255) DEFAULT NULL,
  `docCreatedAt` datetime DEFAULT current_timestamp(),
  `docUploadedBy` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `eventId` int(11) NOT NULL,
  `eventTitle` varchar(255) NOT NULL,
  `eventTime` time NOT NULL,
  `eventDate` date NOT NULL,
  `eventVenue` text NOT NULL,
  `eventSubject` varchar(255) NOT NULL,
  `eventDetail` text DEFAULT NULL,
  `eventCreatedAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `eventCreatedBy` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallery_images`
--

CREATE TABLE `gallery_images` (
  `galImgId` int(11) NOT NULL,
  `galImgPic` varchar(255) NOT NULL,
  `galImgDescription` text DEFAULT NULL,
  `galImgPicCreatedAt` datetime DEFAULT current_timestamp(),
  `galImgPicCreatedBy` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery_images`
--

INSERT INTO `gallery_images` (`galImgId`, `galImgPic`, `galImgDescription`, `galImgPicCreatedAt`, `galImgPicCreatedBy`) VALUES
(20, '1753699500_913db8d909ddaa51a471.jpg', 'Student\'s attentively listening as one of our staff give important announcement', '2025-07-28 10:45:00', NULL),
(21, '1753699542_89a224e1f08b5f2b1bd8.jpg', 'A snip of our students in our lab', '2025-07-28 10:45:42', NULL),
(22, '1753699599_deae6dea945ebf516395.jpg', 'Mrs Dahn, with our 9th graders during our 2024/2025 academic graduation and closing program.\r\n', '2025-07-28 10:46:39', NULL),
(23, '1753699652_9d0786fb5afa1b60f5a8.jpg', '2024/2025 annual parade ', '2025-07-28 10:47:32', NULL),
(25, '1753699774_aed4f744cf87a58299fb.jpg', 'Our electrical vocational students out for practical', '2025-07-28 10:49:34', NULL),
(26, '1755616692_fff720c8b6c37edd5846.png', 'one of our grduate working as nurse', '2025-08-19 15:18:12', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `gradeclasses`
--

CREATE TABLE `gradeclasses` (
  `classId` int(11) NOT NULL,
  `className` varchar(11) NOT NULL,
  `classDescription` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gradeclasses`
--

INSERT INTO `gradeclasses` (`classId`, `className`, `classDescription`) VALUES
(10, 'Grade 1', 'Another'),
(11, 'Grade 2', 'The second class in elementary school'),
(12, 'Grade 3', 'The middle class of elementary school'),
(13, 'Grade 4', 'The class after grade 3'),
(14, 'Grade 5', 'The class second to the last class in elementary '),
(15, 'Grade 6', 'The last class in elementary school'),
(16, 'Grade 7', 'First class in the junior high division'),
(17, 'Grade 8', 'Middle class of Junior High Division'),
(18, 'Grade 9', 'The last class in the junior high division');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(150) DEFAULT NULL,
  `message` text NOT NULL,
  `is_viewed` int(1) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `subject`, `message`, `is_viewed`, `created_at`) VALUES
(4, 'james sorsor ', 'tarnueatalx@gmail.com', 'Test Email', 'This is a test mail please verify that you see it', 1, '2025-06-15 19:04:46'),
(5, 'Test of christiana bedell ', 'testmail@gmail.com', 'Again', 'Have questions about our programs or admission process? We&#039;re happy to help.\r\n\r\n', 1, '2025-07-28 04:46:21'),
(6, 'Prince Jumu', 'tarnueatalx@gmail.com', 'I want get info', 'How much for information sheet', 1, '2025-08-19 15:16:23'),
(7, 'Tarnue Pythagoras Borbor', 'tarnueatalx@gmail.com', 'Contact from Portfolio3', 'Have questions about our programs or admission process? We&#039;re happy to help', 0, '2025-08-20 23:43:58');

-- --------------------------------------------------------

--
-- Table structure for table `newsletters`
--

CREATE TABLE `newsletters` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `emailVerified` int(1) NOT NULL,
  `token` varchar(225) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newsletters`
--

INSERT INTO `newsletters` (`id`, `email`, `emailVerified`, `token`, `created_at`) VALUES
(11, 'mathematics104@gmail.com', 0, 'wUiajt0AcQ7FTc7soPfJHvpl4dS8zrE54a9k1M3yVFV1jCtSUlM37fiRMybg8SukaMGlgXri', '2025-08-20 20:42:53'),
(12, 'bumdoorg2015@gmail.com', 1, '', '2025-08-21 02:04:54');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `pmtId` int(11) NOT NULL,
  `pmtAmt` decimal(10,2) NOT NULL,
  `pmtStudId` int(11) NOT NULL,
  `pmtStudAmt` decimal(10,2) NOT NULL,
  `pmtReqId` int(11) NOT NULL,
  `pmtRecBy` varchar(100) NOT NULL,
  `pmtEditedBy` varchar(100) DEFAULT NULL,
  `pmtRecDate` datetime DEFAULT current_timestamp(),
  `pmtEditedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`pmtId`, `pmtAmt`, `pmtStudId`, `pmtStudAmt`, `pmtReqId`, `pmtRecBy`, `pmtEditedBy`, `pmtRecDate`, `pmtEditedAt`) VALUES
(1, 5.00, 1, 0.00, 1, '13', '13', '2025-08-21 00:00:00', '2025-08-21 00:00:00'),
(2, 6.00, 1, 0.00, 1, '13', '13', '2025-08-21 00:00:00', '2025-08-21 00:00:00'),
(3, 6.00, 1, 0.00, 1, '13', '13', '2025-08-21 00:00:00', '2025-08-21 00:00:00'),
(4, 6.00, 1, 0.00, 1, '13', '13', '2025-08-21 00:00:00', '2025-08-21 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `requirementstable`
--

CREATE TABLE `requirementstable` (
  `reqId` int(225) NOT NULL,
  `reqName` varchar(50) NOT NULL,
  `reqCost` float NOT NULL,
  `reqCurrency` varchar(3) NOT NULL,
  `reqYear` varchar(225) NOT NULL,
  `reqClassId` int(2) NOT NULL,
  `requirementType` enum('Old','New') NOT NULL DEFAULT 'New'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sitesetting`
--

CREATE TABLE `sitesetting` (
  `pinId` int(1) NOT NULL,
  `pin` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sitesetting`
--

INSERT INTO `sitesetting` (`pinId`, `pin`) VALUES
(1, '$2y$10$kbWfZtou0TH2p.6jzN7iF.RWJPKbzpDNKQAAAx16CCtJXaOHm43Mu');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(225) NOT NULL,
  `fullName` varchar(30) NOT NULL,
  `qualification` varchar(50) NOT NULL,
  `email` varchar(60) NOT NULL,
  `staff_phone` int(15) NOT NULL,
  `position` varchar(30) NOT NULL,
  `staffStatus` varchar(10) NOT NULL,
  `posCategory` text NOT NULL,
  `profileSummary` longtext NOT NULL,
  `profileImg` varchar(225) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `fullName`, `qualification`, `email`, `staff_phone`, `position`, `staffStatus`, `posCategory`, `profileSummary`, `profileImg`, `createdAt`) VALUES
(20, 'Comfort Bedell Marshall', 'Ph.D. in Christian Counseling', 'admddin@gmail.com', 775577736, 'Preparitress', 'Active', 'Administrative', 'Comfort Marshall Dahn, a highly experienced educator with over 30 years in school management, holds a BSc and several professional certificates, and also serves faithfully as a reverend in the Baptist Church, demonstrating strong leadership and commitment to education and community service.', '1755541750_9861ebe35e383067eb30.jpg', '2025-08-18 00:32:15'),
(21, 'Fedrick Momo', 'BSC, Business Accounting', 'superadmin2@gmail.com', 775577736, 'Chief Business Administrator', 'Active', 'Administrative', 'Fedrick Momo, a dedicated professional with 25 years of experience and a BSc in Accounting, serves as the Chief Business Administrator of Christianabedell Preparatory School, bringing expertise, integrity, and strong financial management skills to support the school’s growth and success.', '1755541921_f2ee794ca350536fcc24.jpg', '2025-08-18 18:32:01'),
(22, 'Stephen Wreh Wilson', 'BSC, Business Accounting', 'superadmin3@gmail.com', 775577736, 'Registrar', 'Active', 'Administrative', 'Stephen Wreh Wilson, with over 5 years of experience working in both government and schools, serves as the Registrar of Christianabedell Preparatory School, bringing strong organizational skills and a commitment to efficient academic record management.', '1755542100_3283a2edba2d75ffade1.jpg', '2025-08-18 18:35:00');

-- --------------------------------------------------------

--
-- Table structure for table `studentfolder`
--

CREATE TABLE `studentfolder` (
  `fileId` int(225) NOT NULL,
  `fileStudId` int(225) NOT NULL,
  `fileContent` text NOT NULL,
  `fileContentCreatedBy` int(225) NOT NULL,
  `fileCreatedAt` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6),
  `fileLastModifiedAt` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `studentpromotion`
--

CREATE TABLE `studentpromotion` (
  `studPromoId` int(11) NOT NULL,
  `promoStudClassId` int(6) NOT NULL,
  `studConduct` varchar(225) NOT NULL,
  `studIdRefId` varchar(12) NOT NULL,
  `studPromoStmt` varchar(255) DEFAULT NULL,
  `studAcadmcYr` varchar(20) NOT NULL,
  `studPromotedBy` int(11) NOT NULL,
  `studAvrge` decimal(5,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students_table`
--

CREATE TABLE `students_table` (
  `studentId` int(11) NOT NULL,
  `studentName` varchar(255) NOT NULL,
  `studEnrolCategory` varchar(11) NOT NULL,
  `studentGender` enum('Male','Female','Other') NOT NULL,
  `studentDob` date NOT NULL,
  `studNationality` varchar(100) NOT NULL,
  `studCountyOfOrign` varchar(100) NOT NULL,
  `studTribe` varchar(100) DEFAULT NULL,
  `studClass` int(2) NOT NULL,
  `studAcademicYear` int(3) NOT NULL,
  `studCurrentAddress` text DEFAULT NULL,
  `studParentGuardName` varchar(255) NOT NULL,
  `studParentGuardPhone` varchar(50) NOT NULL,
  `studParentGuardEmail` varchar(100) DEFAULT NULL,
  `studActivityChoice` int(255) DEFAULT NULL,
  `studentProfilePic` varchar(255) DEFAULT NULL,
  `studentApplicationFile` varchar(255) DEFAULT NULL,
  `studentEnrollentStatus` enum('Pending','Approved','Suspended','Rejected','NTR') NOT NULL,
  `studentRefId` varchar(50) NOT NULL,
  `studCreatedAt` datetime DEFAULT current_timestamp(),
  `studUpdatedAt` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `studCreatedBy` int(11) DEFAULT NULL,
  `studUpdatedBy` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `team`
--

CREATE TABLE `team` (
  `id` int(225) NOT NULL,
  `fullName` varchar(30) NOT NULL,
  `email` varchar(60) NOT NULL,
  `passwd` varchar(225) NOT NULL,
  `userRole` varchar(10) NOT NULL,
  `accountStatus` int(1) NOT NULL,
  `position` varchar(50) NOT NULL,
  `phone` varchar(225) NOT NULL,
  `profileImg` varchar(225) NOT NULL,
  `createdAt` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `team`
--

INSERT INTO `team` (`id`, `fullName`, `email`, `passwd`, `userRole`, `accountStatus`, `position`, `phone`, `profileImg`, `createdAt`) VALUES
(1, 'Tarnue P. Borbor', 'admin@gmail.com', '$2y$10$0PsSr5ZiCff2ukoalelpG.VOW7YqmgQx0.SylO8M2NCcH4.1M0h0u', 'SUDO', 1, 'Web Developer', '+0775577736', '1749916354_630ff15a24344ed2dd1f.jpg', '2023-12-24 15:36:34'),
(9, 'Stephen Wreh Wilson', 'superadmin3@gmail.com', '$2y$10$0PsSr5ZiCff2ukoalelpG.VOW7YqmgQx0.SylO8M2NCcH4.1M0h0u', 'REG', 1, 'Registrar', '0775576272', '1755541337_bd7169759533e7d0cd72.jpg', '2025-05-24 18:13:04'),
(12, 'Fedrick Momo', 'superadmin1@gmail.com', '$2y$10$LWthMo3NYK5EHvZD/3fY..e.HVFM0ZOl5b8WUhqSo3OxmbHFCdrTW', 'SUDO', 1, 'Chief Business Administrator', '0775577736', '1755540957_4ba9e7818faf445cf40f.jpg', '2025-08-18 18:15:57'),
(13, 'Comfort Bedell Marshall ', 'superadmin2@gmail.com', '$2y$10$PjYg7vctgoB5oNopJzByu.1WJqqkhOXZfgePVlKmLJuZKSPQBUE2q', 'SUDO', 1, 'Web Developer', '0775577736', '1755541041_ecbfe097bd8c16dcbf4d.jpg', '2025-08-18 18:17:21'),
(14, 'Bedeskoe Nyumah Tumbay ', 'superadmin4@gmail.com', '$2y$10$PjYg7vctgoB5oNopJzByu.1WJqqkhOXZfgePVlKmLJuZKSPQBUE2q', 'MED', 1, 'Media Man', '0775576272', '1755544794_fdd65ab595086c0e8fb7.jpg', '2025-08-18 19:19:54');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(30) NOT NULL,
  `customer_title` varchar(30) NOT NULL,
  `customer_testimoney` varchar(225) NOT NULL,
  `customer_pic` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `customer_name`, `customer_title`, `customer_testimoney`, `customer_pic`) VALUES
(7, 'Nora Brown', 'Class of 2000', 'Christiana Bedell Preparatory School taught me the importance of character, respect, and determination. I left not only as a better student but as a better person.', '1747163450_a53745a2de4353441f81.jpg'),
(8, 'Erwin B. Seh Cassell S', 'Class of 2006', 'This school is more than classrooms and books—it’s a family. Christiana Bedell Preparatory School nurtured my dreams and gave me the courage to pursue them', '1747163439_a3f8f8c2b892921d24ec.jpg'),
(9, ' Titus Agboga', 'Class of 2025', 'At Christiana Bedell Preparatory, I learned that hard work and discipline go hand in hand. The school gave me a strong academic foundation and values I carry everywhere.', '1747163428_5d3ebf25c7f8c19a4958.jpg'),
(10, ' Sahr V. Taylor', 'Class of 2024', 'Christiana Bedell Preparatory School shaped not just my education, but my confidence. The teachers encouraged me to believe in myself, and today I’m thriving because of their dedication.', '1747163417_b05240c4393e2950bb08.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academicyeartable`
--
ALTER TABLE `academicyeartable`
  ADD PRIMARY KEY (`academicYearId`);

--
-- Indexes for table `blog`
--
ALTER TABLE `blog`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog_comments`
--
ALTER TABLE `blog_comments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coursestable`
--
ALTER TABLE `coursestable`
  ADD PRIMARY KEY (`courseId`);

--
-- Indexes for table `documents_table`
--
ALTER TABLE `documents_table`
  ADD PRIMARY KEY (`docId`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`eventId`);

--
-- Indexes for table `gallery_images`
--
ALTER TABLE `gallery_images`
  ADD PRIMARY KEY (`galImgId`);

--
-- Indexes for table `gradeclasses`
--
ALTER TABLE `gradeclasses`
  ADD PRIMARY KEY (`classId`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletters`
--
ALTER TABLE `newsletters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`pmtId`);

--
-- Indexes for table `requirementstable`
--
ALTER TABLE `requirementstable`
  ADD PRIMARY KEY (`reqId`);

--
-- Indexes for table `sitesetting`
--
ALTER TABLE `sitesetting`
  ADD PRIMARY KEY (`pinId`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `studentfolder`
--
ALTER TABLE `studentfolder`
  ADD PRIMARY KEY (`fileId`);

--
-- Indexes for table `studentpromotion`
--
ALTER TABLE `studentpromotion`
  ADD PRIMARY KEY (`studPromoId`);

--
-- Indexes for table `students_table`
--
ALTER TABLE `students_table`
  ADD PRIMARY KEY (`studentId`),
  ADD UNIQUE KEY `studentRefId` (`studentRefId`);

--
-- Indexes for table `team`
--
ALTER TABLE `team`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academicyeartable`
--
ALTER TABLE `academicyeartable`
  MODIFY `academicYearId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `blog`
--
ALTER TABLE `blog`
  MODIFY `id` int(225) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `blog_comments`
--
ALTER TABLE `blog_comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(225) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `coursestable`
--
ALTER TABLE `coursestable`
  MODIFY `courseId` int(225) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `documents_table`
--
ALTER TABLE `documents_table`
  MODIFY `docId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `eventId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `gallery_images`
--
ALTER TABLE `gallery_images`
  MODIFY `galImgId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `gradeclasses`
--
ALTER TABLE `gradeclasses`
  MODIFY `classId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `newsletters`
--
ALTER TABLE `newsletters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `pmtId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `requirementstable`
--
ALTER TABLE `requirementstable`
  MODIFY `reqId` int(225) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sitesetting`
--
ALTER TABLE `sitesetting`
  MODIFY `pinId` int(1) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(225) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `studentfolder`
--
ALTER TABLE `studentfolder`
  MODIFY `fileId` int(225) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `studentpromotion`
--
ALTER TABLE `studentpromotion`
  MODIFY `studPromoId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `students_table`
--
ALTER TABLE `students_table`
  MODIFY `studentId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `team`
--
ALTER TABLE `team`
  MODIFY `id` int(225) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
