-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 24, 2026 at 04:28 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `global_hospital_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `tblabout`
--

CREATE TABLE `tblabout` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `subtitle` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description1` text NOT NULL,
  `description2` text NOT NULL,
  `insert_time` datetime DEFAULT current_timestamp(),
  `update_time` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblabout`
--

INSERT INTO `tblabout` (`id`, `title`, `subtitle`, `image`, `description1`, `description2`, `insert_time`, `update_time`) VALUES
(1, 'About Global Hospital', 'Providing Quality Healthcare with Care and Compassion', '../assets/aboutimages/1787208228_img7.jpg', 'Global Hospital is a modern healthcare institution dedicated to delivering high-quality medical services with compassion, advanced technology, and experienced healthcare professionals. Our mission is to ensure every patient receives safe, affordable, and personalized treatment.', 'We offer 24×7 emergency care, specialist consultations, advanced diagnostic facilities, modern operation theatres, intensive care units, laboratory services, pharmacy support, and digital patient records. Our commitment is to improve community health through excellence in medical care.', '2026-08-05 11:19:41', '2026-08-20 12:13:48');

-- --------------------------------------------------------

--
-- Table structure for table `tblappointment`
--

CREATE TABLE `tblappointment` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `doctor` varchar(100) NOT NULL,
  `department` varchar(100) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `reason` text NOT NULL,
  `status` enum('Pending','Confirmed','Completed','Cancelled') NOT NULL DEFAULT 'Confirmed',
  `insert_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblappointment`
--

INSERT INTO `tblappointment` (`id`, `name`, `mobile`, `email`, `address`, `doctor`, `department`, `appointment_date`, `appointment_time`, `reason`, `status`, `insert_time`) VALUES
(1, 'Sairaj Khandagale', '6917071261', 'sairajkhandagale02@gmail.com', 'Manjarwadi', 'Dr. Naveen Reddy', 'General Physician', '2026-08-14', '14:29:00', 'General health check-up and follow-up', 'Confirmed', '2026-08-14 11:23:38'),
(5, 'aman', '7647434217', 'aman@gmail.com', 'khodad', 'Dr. Sanjib Kumar Mishra', 'Oncology', '2026-08-17', '17:00:00', 'Oncology consultation and treatment review', 'Cancelled', '2026-08-17 12:54:25'),
(6, 'aman', '8572252008', 'aman123@gmail.com', 'khodad', 'Dr. Sumit Singh', 'Neurology', '2026-08-18', '13:44:00', 'Recurring headache and dizziness consultation', 'Completed', '2026-08-18 11:44:10'),
(8, 'Rohit Mane', '9132386439', 'rohit.mane@gmail.com', 'Narayangaon, Pune', 'Dr. N. Sastri', 'Cardiology', '2026-08-16', '09:30:00', 'Chest pain and routine heart check-up', 'Pending', '2026-08-19 12:19:39'),
(9, 'Pratik Shinde', '8014529658', 'pratik.s@gmail.com', 'Rajgurunagar, Pune', 'Dr. Chetan Puram', 'Orthopedics', '2026-08-15', '11:00:00', 'Joint pain and mobility evaluation', 'Confirmed', '2026-08-19 12:19:39'),
(12, 'Kiran Desai', '6004315995', 'kiran.d@gmail.com', 'Tale Gaon, Pune', 'Dr. Sumit Singh', 'Neurology', '2026-08-14', '16:00:00', 'Recurring headache and dizziness consultation', 'Completed', '2026-08-19 12:19:39'),
(16, 'Atharva Mule', '8860537433', 'atharva@gmail.com', 'khodad', 'Dr. Sanjib Kumar Mishra', 'Oncology', '2026-08-19', '09:08:00', 'Oncology consultation and treatment review', 'Completed', '2026-08-19 15:02:32'),
(21, 'aman', '9104313325', 'Aman@gmail.com', 'kalwadi', 'Dr. Rajesh Kumar', 'General Medicine', '2026-08-22', '22:26:00', 'General health check-up and consultation', 'Pending', '2026-08-22 17:22:22');

-- --------------------------------------------------------

--
-- Table structure for table `tblcontact`
--

CREATE TABLE `tblcontact` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `insert_time` datetime DEFAULT current_timestamp(),
  `update_time` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblcontact`
--

INSERT INTO `tblcontact` (`id`, `full_name`, `email`, `mobile`, `subject`, `message`, `insert_time`, `update_time`) VALUES
(1, 'Rahul Sharma', 'rahul.sharma@gmail.com', '9876543210', 'Appointment Booking', 'I would like to book an appointment with a doctor. Please share the available dates and timings.', '2026-08-04 17:21:56', '2026-08-24 15:55:08'),
(2, 'Priya Patil', 'priya.patil@gmail.com', '9876543211', 'Doctor Availability', 'Please let me know which doctors are available for a consultation this week.', '2026-08-04 17:21:56', '2026-08-24 15:55:08'),
(3, 'Amit Joshi', 'amit.joshi@gmail.com', '9876543212', 'Emergency Care Information', 'Please share information about your emergency care services and availability.', '2026-08-04 17:21:56', '2026-08-24 15:55:08'),
(4, 'Sneha Kulkarni', 'sneha.kulkarni@gmail.com', '9876543213', 'Health Check-up Enquiry', 'I would like to know the packages and charges for a complete health check-up.', '2026-08-04 17:21:56', '2026-08-24 15:55:08'),
(5, 'Rohan Deshmukh', 'rohan.deshmukh@gmail.com', '9876543214', 'Insurance Facilities', 'Please confirm whether cashless treatment is available for my health insurance provider.', '2026-08-04 17:21:56', '2026-08-24 15:55:08'),
(6, 'Rahul Sharma', 'rahul.sharma@email.com', '9876543210', 'Laboratory Test Enquiry', 'Please provide the timings and charges for laboratory tests.', '2026-08-05 11:24:37', '2026-08-24 15:55:08'),
(7, 'Priya Patil', 'priya.patil@email.com', '9123456789', 'General Information', 'I would like more information about the hospital services and consultation process.', '2026-08-05 11:24:37', '2026-08-24 15:55:08'),
(8, 'Amit Kumar', 'amit.kumar@email.com', '9988776655', 'Appointment Booking', 'I would like to book an appointment with a doctor. Please share the available dates and timings.', '2026-08-05 11:24:37', '2026-08-24 15:55:08'),
(9, 'Sneha Joshi', 'sneha.joshi@email.com', '9871234567', 'Doctor Availability', 'Please let me know which doctors are available for a consultation this week.', '2026-08-05 11:24:37', '2026-08-24 15:55:08'),
(10, 'Vikas Deshmukh', 'vikas.d@email.com', '9765432109', 'Emergency Care Information', 'Please share information about your emergency care services and availability.', '2026-08-05 11:24:37', '2026-08-24 15:55:08'),
(11, 'sadfghj', 'd@gmail.com', '8855665544', 'Health Check-up Enquiry', 'I would like to know the packages and charges for a complete health check-up.', '2026-08-11 11:53:28', '2026-08-24 15:55:08'),
(12, 'sadfghj', 'd@gmail.com', '8855665544', 'Insurance Facilities', 'Please confirm whether cashless treatment is available for my health insurance provider.', '2026-08-11 11:54:02', '2026-08-24 15:55:08'),
(13, 'Swapnil A Bheke', 'bh@gmail.com', '8855221144', 'Laboratory Test Enquiry', 'Please provide the timings and charges for laboratory tests.', '2026-08-11 11:54:37', '2026-08-24 15:55:08'),
(14, 'Sairaj Khandagale', 'sairajkhandagale02@gmail.com', '7219347886', 'General Information', 'I would like more information about the hospital services and consultation process.', '2026-08-11 14:55:47', '2026-08-24 15:55:08'),
(16, 'Sairaj Khandagale', 'sairajkhandagale02@gmail.com', '1234567890', 'Appointment Booking', 'I would like to book an appointment with a doctor. Please share the available dates and timings.', '2026-08-18 11:50:00', '2026-08-24 15:55:08');

-- --------------------------------------------------------

--
-- Table structure for table `tbldepartment`
--

CREATE TABLE `tbldepartment` (
  `department_id` int(11) NOT NULL,
  `department_name` varchar(100) NOT NULL,
  `department_icon` varchar(100) NOT NULL,
  `department_description` text NOT NULL,
  `services` text NOT NULL,
  `doctor_name` varchar(100) NOT NULL,
  `opening_hours` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `insert_time` datetime DEFAULT current_timestamp(),
  `update_time` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbldepartment`
--

INSERT INTO `tbldepartment` (`department_id`, `department_name`, `department_icon`, `department_description`, `services`, `doctor_name`, `opening_hours`, `image`, `status`, `insert_time`, `update_time`) VALUES
(1, 'Cardiology', 'bi bi-heart-pulse-fill', 'Heart care and cardiovascular treatment by expert specialists.', 'ECG, Heart Consultation, Cardiac Monitoring, Angiography', 'Dr. N. Sastri', 'Mon - Sat : 8:00 AM - 6:00 PM', 'cardiology.jpg', 'Active', '2026-08-05 11:25:02', '2026-08-05 11:25:02'),
(2, 'Neurology', 'bi bi-activity', 'Diagnosis and treatment of brain and nervous system disorders.', 'Brain Care, Stroke Treatment, EEG, Spine Consultation', 'Dr. Sumit Singh', 'Mon - Fri : 9:00 AM - 5:00 PM', 'neurology.jpg', 'Active', '2026-08-05 11:25:02', '2026-08-05 11:25:02'),
(3, 'Orthopedics', 'bi bi-bandaid-fill', 'Bone, joint and muscle care with advanced treatment methods.', 'Fracture Care, Joint Replacement, Physiotherapy', 'Dr. Chetan Puram', 'Tue - Sun : 10:00 AM - 6:00 PM', 'orthopedics.jpg', 'Active', '2026-08-05 11:25:02', '2026-08-05 11:25:02'),
(4, 'Pediatrics', 'bi bi-emoji-smile-fill', 'Complete healthcare services for infants and children.', 'Vaccination, Child Care, Growth Monitoring', 'Dr. N. P. Singh', 'Mon - Sat : 9:00 AM - 4:00 PM', 'pediatrics.jpg', 'Active', '2026-08-05 11:25:02', '2026-08-05 11:25:02'),
(5, 'ENT', 'bi bi-ear-fill', 'Specialized care for ear, nose and throat diseases.', 'Ear Surgery, Hearing Test, Sinus Treatment', 'Dr. N. Vishnu Swaroop Reddy', 'Mon - Fri : 10:00 AM - 5:00 PM', 'ent.jpg', 'Active', '2026-08-05 11:25:02', '2026-08-05 11:25:02'),
(6, 'General Medicine', 'bi bi-hospital', 'Complete medical consultation and treatment for all age groups.', 'General Checkup, Diabetes Care, Fever Treatment', 'Dr. Rajesh Kumar', 'Mon - Sat : 9:00 AM - 7:00 PM', 'generalmedicine.jpg', 'Active', '2026-08-05 11:25:02', '2026-08-05 11:25:02'),
(7, 'ICU', 'bi bi-heart', '24×7 intensive care with advanced life support systems.', 'Critical Care, Ventilator Support, Emergency Monitoring', 'Dr. Anil Sharma', '24 Hours', 'icu.jpg', 'Active', '2026-08-05 11:25:02', '2026-08-05 11:25:02'),
(8, 'Emergency', 'bi bi-truck', 'Round-the-clock emergency and ambulance services.', 'Emergency Treatment, Trauma Care, Ambulance Service', 'On-call Specialists', '24 Hours', 'emergency.jpg', 'Active', '2026-08-05 11:25:02', '2026-08-05 11:25:02');

-- --------------------------------------------------------

--
-- Table structure for table `tbldoctor`
--

CREATE TABLE `tbldoctor` (
  `id` int(11) NOT NULL,
  `doctor_name` varchar(100) NOT NULL,
  `specialization` varchar(100) NOT NULL,
  `department` varchar(100) NOT NULL,
  `experience` int(2) NOT NULL,
  `availability` varchar(50) NOT NULL,
  `doctor_image` varchar(255) NOT NULL,
  `insert_time` datetime DEFAULT current_timestamp(),
  `update_time` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbldoctor`
--

INSERT INTO `tbldoctor` (`id`, `doctor_name`, `specialization`, `department`, `experience`, `availability`, `doctor_image`, `insert_time`, `update_time`) VALUES
(1, 'Dr. N. Sastri', 'Cardiologist', 'Cardiology', 15, 'Mon - Sat : 9:00 AM - 5:00 PM', '../assets/doctorimages/1787119280_doctor2.jpg', '2026-08-05 11:25:27', '2026-08-19 11:31:20'),
(2, 'Dr. Sumit Singh', 'Neurologist', 'Neurology', 12, 'Mon - Fri : 10:00 AM - 4:00 PM', '../assets/doctorimages/1787119304_doctor1.jpg', '2026-08-05 11:25:27', '2026-08-19 11:31:44'),
(3, 'Dr. Chetan Puram', 'Orthopedic Surgeon', 'Orthopedics', 18, 'Tue - Sun : 9:00 AM - 6:00 PM', '../assets/doctorimages/1787119325_doctor3.jpeg', '2026-08-05 11:25:27', '2026-08-19 11:32:05'),
(4, 'Dr. N. P. Singh', 'Pediatrician', 'Pediatrics', 10, 'Mon - Sat : 9:00 AM - 3:00 PM', '../assets/doctorimages/1787230193_doctor4.jpg', '2026-08-05 11:25:27', '2026-08-20 18:19:53'),
(5, 'Dr. N. Vishnu Swaroop Reddy', 'ENT Specialist', 'ENT', 14, 'Mon - Fri : 11:00 AM - 5:00 PM', '../assets/doctorimages/1787119345_doctor5.png', '2026-08-05 11:25:27', '2026-08-19 11:32:25'),
(6, 'Dr. Rajesh Kumar', 'General Physician', 'General Medicine', 20, 'Mon - Sat : 8:00 AM - 7:00 PM', '../assets/doctorimages/1787230372_doctor6.jpg', '2026-08-05 11:25:27', '2026-08-20 18:22:52'),
(7, 'Dr. Anil Sharma', 'Critical Care Specialist', 'ICU', 16, '24 Hours', '../assets/doctorimages/1787230431_doctor7.jpg', '2026-08-05 11:25:27', '2026-08-20 18:23:51'),
(8, 'Dr. Naveen Prakash Verma', 'Emergency Medicine Specialist', 'Emergency', 11, '24 Hours', '../assets/doctorimages/1787230615_doctor8.jpg', '2026-08-05 11:25:27', '2026-08-20 18:26:55');

-- --------------------------------------------------------

--
-- Table structure for table `tblgallery`
--

CREATE TABLE `tblgallery` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(50) NOT NULL,
  `media_type` enum('Photo','Video') DEFAULT 'Photo',
  `image` varchar(255) NOT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `insert_time` datetime DEFAULT current_timestamp(),
  `update_time` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblgallery`
--

INSERT INTO `tblgallery` (`id`, `title`, `description`, `category`, `media_type`, `image`, `status`, `insert_time`, `update_time`) VALUES
(1, 'Modern Hospital Reception', 'A calm and welcoming space for registration, guidance and support.', 'Reception', 'Photo', '../assets/galleryimages/1787209240_reception.jpg', 'Active', '2026-08-05 11:26:27', '2026-08-20 12:30:40'),
(2, 'Our Intensive Care Unit', '24-hour critical care with advanced monitoring and specialist support.', 'ICU', 'Photo', 'https://images.unsplash.com/photo-1586773860418-d37222d8fce3?auto=format&fit=crop&w=900&q=85', 'Active', '2026-08-05 11:26:27', '2026-08-05 11:27:51'),
(3, 'Clean Treatment Rooms', 'Comfortable, hygienic rooms designed for safe consultations and treatments.', 'Rooms', 'Photo', 'https://images.unsplash.com/photo-1516841273335-e39b37888115?auto=format&fit=crop&w=900&q=85', 'Active', '2026-08-05 11:26:27', '2026-08-05 11:27:51'),
(4, 'Operation Theatre', 'A short visual tour of our controlled, technology-enabled surgical environment.', 'Operation Theatre', 'Photo', 'https://images.unsplash.com/photo-1551076805-e1869033e561?auto=format&fit=crop&w=900&q=85', 'Active', '2026-08-05 11:26:27', '2026-08-05 11:27:51'),
(5, 'Expert Treatment & Care', 'Meet the medical teams who bring experience and compassion to every case.', 'Treatment', 'Photo', 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=900&q=85', 'Active', '2026-08-05 11:26:27', '2026-08-05 11:27:51'),
(6, 'Diagnostics & Pharmacy', 'Reliable testing, clear reports and convenient medicines under one roof.', 'Laboratory', 'Photo', 'https://images.unsplash.com/photo-1584982751601-97dcc096659c?auto=format&fit=crop&w=900&q=85', 'Active', '2026-08-05 11:26:27', '2026-08-05 11:27:51'),
(7, 'Emergency Ward', 'Emergency department available 24 hours a day.', 'Emergency', 'Photo', '../assets/galleryimages/1787120576_img5.jpg', 'Active', '2026-08-05 11:26:27', '2026-08-19 11:52:56'),
(8, 'MRI Scan Room', 'Modern MRI scanning facility with latest technology.', 'Diagnostics', 'Photo', '../assets/galleryimages/1787120603_img6.jpg', 'Active', '2026-08-05 11:26:27', '2026-08-19 11:53:23'),
(9, 'Hospital Campus', 'Front view of Global Hospital building.', 'Hospital', 'Photo', '../assets/galleryimages/1787120624_img1.jpg', 'Active', '2026-08-05 11:26:27', '2026-08-20 12:28:39'),
(10, 'Health Camp', 'Free health check-up camp organized by Global Hospital.', 'Events', 'Photo', '../assets/galleryimages/1787120640_img8.jpg', 'Active', '2026-08-05 11:26:27', '2026-08-19 11:54:00');

-- --------------------------------------------------------

--
-- Table structure for table `tblnews`
--

CREATE TABLE `tblnews` (
  `id` int(11) NOT NULL,
  `news_title` varchar(200) NOT NULL,
  `news_date` date NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('Published','Draft') DEFAULT 'Published',
  `insert_time` datetime DEFAULT current_timestamp(),
  `update_time` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblnews`
--

INSERT INTO `tblnews` (`id`, `news_title`, `news_date`, `description`, `image`, `status`, `insert_time`, `update_time`) VALUES
(1, 'Free Health Check-up Camp', '2026-07-10', 'Global Hospital organized a free health check-up camp offering blood pressure, diabetes, and general health screening for local residents.', 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=900&q=80', 'Published', '2026-08-05 11:29:15', '2026-08-20 18:12:29'),
(2, 'New Cardiology Department Opened', '2026-07-15', 'Global Hospital has launched a modern Cardiology Department equipped with advanced ECG, Echo, and cardiac monitoring facilities.', 'https://images.unsplash.com/photo-1538108149393-fbbd81895907?auto=format&fit=crop&w=900&q=80', 'Published', '2026-08-05 11:29:15', '2026-08-20 18:12:38'),
(3, 'Blood Donation Camp', '2026-07-20', 'Our annual blood donation camp successfully collected over 250 units of blood with the support of volunteers and donors.', 'https://images.unsplash.com/photo-1615461066841-6116e61058f4?auto=format&fit=crop&w=900&q=80', 'Published', '2026-08-05 11:29:15', '2026-08-20 18:12:49'),
(4, '24×7 Emergency Services Upgraded', '2026-07-25', 'The emergency department now includes additional ICU beds, new ambulances, and upgraded life-support equipment.', 'https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=900&q=80', '', '2026-08-05 11:29:15', '2026-08-05 11:29:15'),
(5, 'New MRI Scanner Installed', '2026-07-30', 'Global Hospital has installed a high-resolution MRI scanner to improve diagnostic accuracy and patient care.', 'https://images.unsplash.com/photo-1581595219315-a187dd40c322?auto=format&fit=crop&w=900&q=80', '', '2026-08-05 11:29:15', '2026-08-05 11:29:15'),
(6, 'Hospital Celebrates Patient Care Excellence', '2026-08-01', 'Global Hospital received recognition for providing outstanding patient care and healthcare services in the region.', 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?auto=format&fit=crop&w=900&q=80', '', '2026-08-05 11:29:15', '2026-08-05 11:29:15');

-- --------------------------------------------------------

--
-- Table structure for table `tblregister`
--

CREATE TABLE `tblregister` (
  `id` int(11) NOT NULL,
  `fname` varchar(100) NOT NULL,
  `lname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `username` varchar(100) NOT NULL,
  `role` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `otp` varchar(10) DEFAULT NULL,
  `otp_expiry` datetime DEFAULT NULL,
  `insert_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblregister`
--

INSERT INTO `tblregister` (`id`, `fname`, `lname`, `email`, `mobile`, `username`, `role`, `password`, `otp`, `otp_expiry`, `insert_time`) VALUES
(3, 'Akshay', 'Bhosale', 'akshay.b@gmail.com', '9822354667', 'akshayb', 'patient', '$2y$10$JbcGJVx4n0DZoYbRwUWZZegUcgL8pI9WzpD3c4KpzxRQW/kbXOCP.', '482913', '2026-08-19 12:23:09', '2026-08-19 11:18:09'),
(4, 'Pooja', 'Sathe', 'pooja.s@gmail.com', '9822376889', 'poojas', 'patient', '$2y$10$JbcGJVx4n0DZoYbRwUWZZegUcgL8pI9WzpD3c4KpzxRQW/kbXOCP.', '572048', '2026-08-19 12:23:09', '2026-08-19 10:18:09'),
(5, 'Nitin', 'Deore', 'nitin.d@gmail.com', '9822398001', 'nitind', 'staff', '$2y$10$JbcGJVx4n0DZoYbRwUWZZegUcgL8pI9WzpD3c4KpzxRQW/kbXOCP.', '604192', '2026-08-19 12:23:09', '2026-08-19 09:18:09');

-- --------------------------------------------------------

--
-- Table structure for table `tblservice`
--

CREATE TABLE `tblservice` (
  `id` int(11) NOT NULL,
  `service_name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(100) NOT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `insert_time` datetime DEFAULT current_timestamp(),
  `update_time` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblservice`
--

INSERT INTO `tblservice` (`id`, `service_name`, `description`, `icon`, `status`, `insert_time`, `update_time`) VALUES
(1, 'Emergency Care', '24×7 emergency medical services with fully equipped ambulances and experienced doctors.', 'bi bi-heart-pulse', 'Active', '2026-08-05 11:34:28', '2026-08-20 11:49:49'),
(2, 'Cardiology', 'Advanced diagnosis and treatment for heart diseases using modern medical technology.', 'bi bi-heart-pulse-fill', 'Active', '2026-08-05 11:34:28', '2026-08-05 11:34:28'),
(3, 'Laboratory', 'Accurate pathology and diagnostic testing with fast and reliable reports.', 'bi bi-eyedropper', 'Active', '2026-08-05 11:34:28', '2026-08-20 11:51:18'),
(4, 'Pharmacy', '24×7 in-house pharmacy providing genuine medicines and healthcare products.', 'bi bi-capsule', 'Active', '2026-08-05 11:34:28', '2026-08-20 11:50:49'),
(5, 'Radiology', 'Digital X-Ray, CT Scan, MRI, and Ultrasound services with expert radiologists.', 'bi bi-camera2', 'Active', '2026-08-05 11:34:28', '2026-08-05 11:34:28'),
(6, 'ICU & Critical Care', 'State-of-the-art Intensive Care Unit with advanced life support systems.', 'bi bi-hospital-fill', 'Active', '2026-08-05 11:34:28', '2026-08-24 15:17:56'),
(7, 'Pediatrics', 'Comprehensive healthcare services for infants, children, and adolescents.', 'bi bi-emoji-smile-fill', 'Active', '2026-08-05 11:34:28', '2026-08-05 11:34:28'),
(8, 'Orthopedics', 'Specialized treatment for bones, joints, muscles, and sports injuries.', 'bi bi-bandaid-fill', 'Active', '2026-08-05 11:34:28', '2026-08-05 11:34:28'),
(9, 'Neurology', 'Expert care for brain, spine, and nervous system disorders.', 'bi bi-activity', 'Active', '2026-08-05 11:34:28', '2026-08-05 11:34:28'),
(10, 'Online Appointment', 'Book doctor appointments online quickly and conveniently.', 'bi bi-calendar-check-fill', 'Active', '2026-08-05 11:34:28', '2026-08-05 11:34:28');

-- --------------------------------------------------------

--
-- Table structure for table `tbltestimonial`
--

CREATE TABLE `tbltestimonial` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `rating` int(1) NOT NULL,
  `feedback` text NOT NULL,
  `patient_image` varchar(255) DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `insert_time` datetime DEFAULT current_timestamp(),
  `update_time` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbltestimonial`
--

INSERT INTO `tbltestimonial` (`id`, `patient_name`, `rating`, `feedback`, `patient_image`, `status`, `insert_time`, `update_time`) VALUES
(1, 'Priya Sharma', 5, 'The doctors explained everything clearly and the nursing team was very caring.', NULL, 'Active', '2026-08-05 11:40:55', '2026-08-20 12:59:29'),
(2, 'Rahul Mehta', 5, 'Booking an appointment was simple, and I received excellent treatment.', NULL, 'Active', '2026-08-05 11:40:55', '2026-08-05 11:41:11'),
(3, 'Ananya Patel', 5, 'The hospital is clean, modern and the staff made our family feel comfortable.', NULL, 'Active', '2026-08-05 11:40:55', '2026-08-05 11:41:19');

-- --------------------------------------------------------

--
-- Table structure for table `tbluser`
--

CREATE TABLE `tbluser` (
  `id` int(11) NOT NULL,
  `role` varchar(50) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `otp` varchar(10) DEFAULT NULL,
  `otp_expiry` datetime DEFAULT NULL,
  `insert_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbluser`
--

INSERT INTO `tbluser` (`id`, `role`, `username`, `email`, `mobile`, `password`, `otp`, `otp_expiry`, `insert_time`) VALUES
(1, 'admin', 'admin', 'admin@globalhospital.com', '7758041616', '$2y$10$W0cvedcpwP0//5vxbJEkde94DVHhhr/E5irNYRfr2qEtn/KEAUobO', NULL, NULL, '2026-08-14 11:37:58'),
(2, 'Doctor', 'john123', 'john@test.com', '9881604320', '$2y$10$koCwiNKxiKMbEmTVgSPINed.mZw1QN/QyYHzN2FHTFuUn0xMAmYby', NULL, NULL, '2026-08-14 11:42:00'),
(3, 'admin', 'Sairaj', 'sairajkhandagale02@gmail.com', '7219347886', '$2y$10$a.pHeUiH67JLI8K.ncHFueyr0fvarTBSoVX6xUbF39jh5HGQTlGzW', NULL, NULL, '2026-08-14 11:46:01'),
(4, 'Patient', 'user', 'b@gmail.com', '9623117069', '$2y$10$YWVjonUJnL.OSqwmp7b57Oo52rNv/ngYQdIg9BGuTwvXnB2OsydoG', NULL, NULL, '2026-08-22 13:45:35'),
(5, 'Patient', 'Yash', 'kakadeyash02@gmail.com', '8623004599', '$2y$10$EIDSRmbvUCpWa/0i0q6ON.7cI17XZTs9Qs6bl.TYrMLSPe4ykS3Im', NULL, NULL, '2026-08-22 16:52:36'),
(6, 'Patient', 'aman', 'Aman@gmail.com', '8847794963', '$2y$10$rA0eA/IRzAYfsCI.1zMRQupFC5MiQdP59kp8jSgmSmENcdKky66lq', NULL, NULL, '2026-08-22 17:07:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tblabout`
--
ALTER TABLE `tblabout`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblappointment`
--
ALTER TABLE `tblappointment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_doctor_date` (`doctor`,`appointment_date`),
  ADD KEY `idx_mobile` (`mobile`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `tblcontact`
--
ALTER TABLE `tblcontact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbldepartment`
--
ALTER TABLE `tbldepartment`
  ADD PRIMARY KEY (`department_id`);

--
-- Indexes for table `tbldoctor`
--
ALTER TABLE `tbldoctor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblgallery`
--
ALTER TABLE `tblgallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblnews`
--
ALTER TABLE `tblnews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblregister`
--
ALTER TABLE `tblregister`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `tblservice`
--
ALTER TABLE `tblservice`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbltestimonial`
--
ALTER TABLE `tbltestimonial`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbluser`
--
ALTER TABLE `tbluser`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tblabout`
--
ALTER TABLE `tblabout`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tblappointment`
--
ALTER TABLE `tblappointment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tblcontact`
--
ALTER TABLE `tblcontact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbldepartment`
--
ALTER TABLE `tbldepartment`
  MODIFY `department_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbldoctor`
--
ALTER TABLE `tbldoctor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tblgallery`
--
ALTER TABLE `tblgallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tblnews`
--
ALTER TABLE `tblnews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tblregister`
--
ALTER TABLE `tblregister`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tblservice`
--
ALTER TABLE `tblservice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbltestimonial`
--
ALTER TABLE `tbltestimonial`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `tbluser`
--
ALTER TABLE `tbluser`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
