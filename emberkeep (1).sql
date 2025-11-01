-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 01, 2025 at 08:27 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `emberkeep`
--

-- --------------------------------------------------------

--
-- Table structure for table `capsules`
--

CREATE TABLE `capsules` (
  `id` int(11) NOT NULL,
  `username` varchar(225) NOT NULL,
  `capsule-title` varchar(225) NOT NULL,
  `message` longtext DEFAULT NULL,
  `unlock-date` varchar(225) NOT NULL,
  `unlock-time` varchar(225) NOT NULL,
  `type` varchar(225) DEFAULT 'private',
  `capsule_font` varchar(225) NOT NULL DEFAULT 'arial',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `capsules`
--

INSERT INTO `capsules` (`id`, `username`, `capsule-title`, `message`, `unlock-date`, `unlock-time`, `type`, `capsule_font`, `created_at`) VALUES
(1, 'zoya', 'first capsule', 'dcUnYZ6DGFpzvlzgQRzJwKUFPfnxIvc8VjT+d5mGX36dKw53milspvaISiok35X+qqKVpY9jw52d9ytbNprXS3m74+tj/4bc4upU+sl0+YQ=', '2025-08-19', '01:38', 'private', 'arial', '2025-08-18 18:38:34'),
(2, 'zoya', 'second', 'VfP2hD5Dv0GoX5U70w1+RQmXs5CEcqz0JtFsFXVGUDg=', '2025-08-19', '00:07', 'public', 'arial', '2025-08-18 19:06:30'),
(3, 'zoya', 'uigiuguif', 'NrikEphAcgsyJFiNS1VSz8bN89dvbgwXi9XDFOd2BS+TP2flq9abLaVIFgW+wTIe', '2025-08-19', '00:24', 'private', 'arial', '2025-08-18 19:23:34'),
(4, 'zoya', 'wer2423536', 'YBrJfUrimy9sZ9K54FQx6UFyP2/2pB1RFxke+U74lTU=', '2025-08-21', '14:24', 'private', 'arial', '2025-08-21 09:22:53'),
(5, 'zoya', 'new', 'mtXayXK3NTdOPMBMFiwfioeoFA9mRtfHB1dT4Jj1j/0=', '2025-08-21', '14:48', 'private', 'arial', '2025-08-21 09:44:39'),
(6, 'zoya', '121423', '64/jPIDmFjh1cwX3grUsT7SgMgmoQYuhZgdWpw4wOhs=', '2025-08-21', '14:56', 'public', 'arial', '2025-08-21 09:55:16'),
(7, 'zoya', 'fwefxrtgrrgcr', 'NZ4YoztIuDStR4dp3t704KTcYfxtUhf2IkLb/oezU0I=', '2025-08-21', '16:37', 'private', 'arial', '2025-08-21 11:36:04'),
(9, 'zoya123', 'y4789347878345', 'Yx3cQStvfGWatuDgv3iMT8CBCcTr5veyeco0dRZUlc85nCeFs0pUbnlX2zkjuh5MrDHmVoQpOfnTduHc67I2bWdUhqaVnFmb5Wt94zUZemUxNDEjTvO4WRfCZpaW4ZpK', '2025-08-21', '17:16', 'private', 'arial', '2025-08-21 12:15:41'),
(11, 'zoya123', '765', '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', '2025-08-21', '17:24', 'public', 'arial', '2025-08-21 12:23:30'),
(12, 'zoya123', 'years', 'TPJJ+AnimfPBcL1C0GWRZ+OxIXqYFrrDn9gmlOy7F/4CXriG2Rmf3NCjXzhu3xlTVHVRomwm/EKnme/pRVrEon5wg7fq1LNQU47aR42HZLE4Tt1obRti/wWpthB9cXmQ5QPJ+QErj9nOA0sHjHZjJQ==', '2027-06-22', '17:26', 'private', 'arial', '2025-08-21 12:24:55'),
(13, 'sara', 'chat tester pass: 87654321', '0uNAVDtQPZaBp5xTEcx5kXgjw85bPf7qkLknJGZcU2WRIoSzk0ghQvNw/Z7wlf5r', '2025-09-21', '00:04', 'public', 'arial', '2025-09-20 19:03:51'),
(14, 'huzaifa', 'chatting', 'Al9kHW6dnpVkr5dQyiizi+x1aoAlFRqMwaxs41WK60Q=', '2025-09-21', '17:41', 'public', 'arial', '2025-09-21 12:40:37'),
(15, 'zoya123', 'Font Checking', '2OmyC8evmRbRB8a3rs0B1pHid0Pf93fpWhYO9FIJdbyYxBAGEeAL7mRmGg4Ci8AdQmi9YPQG677T5Vk3q/0P+8jfn3fW+KQuqN8Gh+Zo+/wM+UXmlTJnn2cvMwnZ45i9y0PV69lTJ1gm2/8TUmCxN8qLFgPz2As/Hp6eM25WtgLyHAE0JOuyzGMG5z3voMgv', '2025-09-25', '13:48', 'public', 'courgette', '2025-09-25 08:47:08'),
(16, 'zoya123', 'font checking 2 ', 'CEHjQk4jkFFe64MPTe4/72rbdXfNcclHb1nGwoSY4XM1piapyaZ6GSZhtOjONFkEqO22NfpYdmSsvUgEICCh0D+V8kSSfAVUMfyPqkWcz2aNDIkcelp9Qs7VMSPBt2vIZ0+PzV5ipIYM6U6UdntKEA==', '2025-09-25', '14:06', 'public', 'indie-flower', '2025-09-25 09:05:05'),
(17, 'zoya123', 'font 3 ', 'Ksh3onNwmpgrYEwda0O2B2pZH1D0tw1MGxAqelxJWXvBCKV4vEGh2n88iz1q9C+S/+jBZOc66hkTXYLxaq8dIeb8a8yP7sLAe0+oI/u6BPlWjt1Z7f79rNj6oteb+hvTX5EpCSP2ahrvNzbV7JcRklvBO2t2MaR2ZF8isbzXnq8d3GjEb9NEZyvc9E7k5aMuMkHfkXdiOH5CcgjuA9SQoEHVjmie0pfXIoclava1VKY=', '2025-09-25', '14:24', 'private', 'winky', '2025-09-25 09:23:35'),
(19, 'zoya123', 'Quis non iste archit', 'qhOqE+2j9J4LkemHz/SYI16V07uDs2rldUWwW//SqqoHZdJsUl8oo85X5XWGL9M/', '2025-09-25', '14:28', 'private', 'redressed', '2025-09-25 09:26:47'),
(22, 'zoya123', 'repetitive', 'sC45xQ/+kDT4AL+iXQr8VL+JBQ3/25L2DEJFM0gCBmtNEuh4v1Ix/sCD3XOI4i4a', '2025-09-25', '14:30', 'private', 'new-roman', '2025-09-25 09:29:25'),
(23, 'zoya123', 'checking for errors', '6IRuFwCcSfRcNq0WrOjsEivrjUyzI/MVPfop2qYYK1kglwXWFa59Zfox/TOVwMbztiqCUZJ88pnHsI8fwua35QCr89B5oSLs+A3BM1I09WQoKsY9kF+x+ZEREfKU74vQqy2mcV/wzzr/ON1CDD7ZCfc9qPB5YYX01Akxq9Ad26SsYCnjT/g1L0/buRh2YAzsyGRNuHZ3O8G07llTY14OElsJLmzc6CzI8VYnTVwoNr7S8nqkRURPAuXwAm/ae93YnWvsBR+hJ/cQWMd/NeJH8U5BnVk3Z/QPTghxQUSK3rfcSscF8WSWX1w7k865chTVPWF84a94ROE+csq6eUGQxp8epbOMNDjbOPjqcE0mO52hXXBPQB7DQ3yxquw0wxzgeEIEewC8lsiHkCOO2OlsfOvGskxzqrXRqEQ7OCNXabiTrP5gFkXaBjc3ieh2n5cvwyBy1wUT50qgKLiNh7A7JJJ9+9vp/pbReh4u0fXOj4+JGRfRTdTivLVcdW16aFBID13EuSuNFj54Jd+mGahwO42JcJ4mZJ39K7ueXXUDx+ULW4P9HYtf4L+znwc8yqEwTkoSIyg2QjzXn/lSKot2W4nGp/vQ01gqA2WaXz8bJ/HnEBr82W3tq/GQNeEyGSFoJiPAmzFZ8g8TjZCcjmiWZffk5frsa5zXF0e91S7M+YH5LU/0jgTqqszdUgwCkj+Iankod9gpL0OEAs8BpfU1YcEvnzbj/h0tVCakM91YkpvuRl1NNUusKx9mv9dzIMQPZOv1ksoGs9J5e+VdzeADdtE0Lm5ZuNkCIdF44osP06PggxzBhOqbAp3B7B65V6oVlgsQJYXcGTjAJigKX/xPkTcCoEYj+zR+9nIP0w9MZB16PGZUmwX5t2Ks9dJPGqMHaNGD+Pyj8/eZumV4JeSi56l0vakjcDlYb2oOPlfvpKrMv+MtC9E6paYoXP1p2XtbMLK1g18rvTyXUo1nCoIXC3yFogihRe/PE91eWpIkRIA=', '2025-09-25', '17:36', 'private', 'sunshiney', '2025-09-25 12:35:19'),
(26, 'zaynb', 'aptech', 'SaKP7H58IcB0Tpr5lTRra8ZODFifQWzBmhVNA8UrN4c=', '2025-10-04', '16:07', 'public', 'Pacifico', '2025-10-04 11:06:54'),
(27, 'zaynb', 'beauty ', '7xM/mVxBV351h7n96QcOtpJ5Zf3JeJgC692od1+an7p7WvXsGfi0Hchb3VZdJ/4h9Dyz1gMiVTzBf+TBZv4oKg==', '2025-10-17', '16:10', 'private', 'arial', '2025-10-04 11:10:35'),
(28, 'sara', 'picnic name', 'iFQVs93G/+38U6plN5/xmKidSE5lpFr5NZB4sFHoxlt11t+9RHN/DnUN2J7GRJvZLhN9BdC9P5KCYcL5nMDcsg==', '2025-10-04', '16:18', 'private', 'opensans', '2025-10-04 11:17:10'),
(29, 'zaynb', 'Schhol [icni', 'HbD4rV1H92HtvUhz4ISefp+/KDTlFmkwdCZ1Q1SJIPXUOoyobxgt1MQhcY7Z9EYo', '2025-10-04', '16:22', 'private', 'Pacifico', '2025-10-04 11:21:44'),
(30, 'sara', 'test', 'llBT5CUYZ0NS0Nj8nAtHAMYUXz0g7vK0dcNPdXQKm8A=', '2025-10-04', '18:51', 'private', 'playwrite', '2025-10-04 11:51:11'),
(31, 'zaynb', 'my childhood', 'V7dGBBzaCx9ysmGgs/8vayOUJa1q0SA8+kGyszlm2oc83G7EB22tPwSh79LG0+L362kvTmtH9V7MXJQ2mZYI7g==', '2025-10-04', '17:08', 'public', 'indie-flower', '2025-10-04 12:07:16'),
(32, 'zaynb', 'time capsule', 'MS+BbDAci47ka8JCBEPN+xZFJuqlcm0yLeWfxKqwE/qz/3xrTi2j+p5cNk9pgB0F', '2025-10-04', '17:23', 'public', 'roboto-m', '2025-10-04 12:22:31'),
(33, 'zaynb', '123', 'WKb8v5ir0CEpR2UJ4PjaYpSe8tXv0yD0U+7XGeCaNiw=', '2025-10-04', '17:45', 'public', 'playwrite', '2025-10-04 12:44:53'),
(34, 'zaynb', 'school pic', '9Aexr0p03Y6k0BOGQcB8iP4AwnJPiK88NIfxrwX+Jog=', '2025-10-04', '18:04', 'public', 'arial', '2025-10-04 13:03:44'),
(36, 'sara', 'my 6  end ', 'xrR4aVQXNJceyUHMh5Jca3m1kgnxovV5O65+OWoXqZUqk81eAGZ6Gs3rUN6fiezq', '2025-10-04', '18:36', 'private', 'indie-flower', '2025-10-04 13:35:35');

-- --------------------------------------------------------

--
-- Table structure for table `capsule_files`
--

CREATE TABLE `capsule_files` (
  `id` int(11) NOT NULL,
  `capsule_id` int(11) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `mime_type` varchar(100) NOT NULL,
  `size` bigint(20) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `capsule_files`
--

INSERT INTO `capsule_files` (`id`, `capsule_id`, `file_name`, `original_name`, `mime_type`, `size`, `uploaded_at`) VALUES
(2, 3, '3_1755545014_1a158467.jpg', '0a5e700841cdeba534ab48c23cfb40d8.jpg', 'image/jpeg', 60812, '2025-08-18 19:23:34'),
(3, 6, '6_1755770116_a388a2a9.jpg', 'penguin-profile.jpg', 'image/jpeg', 30948, '2025-08-21 09:55:16'),
(4, 6, '6_1755770116_28f00bba.jpg', '0a5e700841cdeba534ab48c23cfb40d8.jpg', 'image/jpeg', 60812, '2025-08-21 09:55:16'),
(5, 6, '6_1755770116_fe4bb2d1.jpg', 'xyz.jpg', 'image/jpeg', 35915, '2025-08-21 09:55:16'),
(16, 11, '11_1755779010_7f3a400a.jpg', 'possible-logo.jpg', 'image/jpeg', 73903, '2025-08-21 12:23:30'),
(17, 11, '11_1755779010_6a4db087.jpg', 'report-page.jpg', 'image/jpeg', 124217, '2025-08-21 12:23:30'),
(18, 11, '11_1755779010_7b1cde82.jpg', 'trip-page.jpg', 'image/jpeg', 80717, '2025-08-21 12:23:30'),
(19, 11, '11_1755779010_6c1a9499.jpg', 'expense-page.jpg', 'image/jpeg', 48232, '2025-08-21 12:23:30'),
(20, 11, '11_1755779010_94bab0f5.jpg', 'home-page.jpg', 'image/jpeg', 141469, '2025-08-21 12:23:30'),
(21, 16, '16_1758791105_fb63362d.png', 'magical-globe-logo.png', 'image/png', 1693214, '2025-09-25 09:05:05'),
(22, 16, '16_1758791105_26b9a5ba.jpg', 'about-3.jpg', 'image/jpeg', 39130, '2025-09-25 09:05:05'),
(23, 16, '16_1758791105_9d51de9d.jpg', 'about-2.jpg', 'image/jpeg', 149225, '2025-09-25 09:05:05'),
(24, 16, '16_1758791106_7fc384d9.jpg', 'emberkeep-about.jpg', 'image/jpeg', 60969, '2025-09-25 09:05:06'),
(25, 16, '16_1758791106_a983937f.jpg', 'magic-purple.jpg', 'image/jpeg', 63422, '2025-09-25 09:05:06'),
(26, 17, '17_1758792215_7c03aae4.mp3', 'deep-abstract-ambient_snowcap-401656.mp3', 'audio/mpeg', 3154755, '2025-09-25 09:23:35'),
(27, 17, '17_1758792215_3b03a913.jpg', 'signup-image.jpg', 'image/jpeg', 42424, '2025-09-25 09:23:35'),
(28, 17, '17_1758792215_b7ae84c0.mp4', '2025-09-20 12-23-31.mp4', 'video/mp4', 2724658, '2025-09-25 09:23:35'),
(33, 23, '23_1758803719_b24b0402.mp3', 'deep-abstract-ambient_snowcap-401656.mp3', 'audio/mpeg', 3154755, '2025-09-25 12:35:19'),
(34, 23, '23_1758803719_02ee65a4.jpg', 'signup-image.jpg', 'image/jpeg', 42424, '2025-09-25 12:35:19'),
(35, 23, '23_1758803719_f5eeb35a.mp4', '2025-09-20 12-23-31.mp4', 'video/mp4', 2724658, '2025-09-25 12:35:19'),
(37, 26, '26_1759576014_db1de776.jfif', 'pfp.jfif', 'image/jpeg', 52093, '2025-10-04 11:06:54'),
(38, 27, '27_1759576235_8233d9d1.jfif', 'pfp.jfif', 'image/jpeg', 52093, '2025-10-04 11:10:35'),
(39, 28, '28_1759576630_49d9701c.jfif', 'pfp.jfif', 'image/jpeg', 52093, '2025-10-04 11:17:10'),
(40, 29, '29_1759576904_80f7ace2.jfif', 'pfp.jfif', 'image/jpeg', 52093, '2025-10-04 11:21:44'),
(41, 30, '30_1759578671_eb83b0ea.jfif', 'pfp.jfif', 'image/jpeg', 52093, '2025-10-04 11:51:11'),
(42, 31, '31_1759579636_8c75d451.jfif', 'pfp.jfif', 'image/jpeg', 52093, '2025-10-04 12:07:16'),
(43, 33, '33_1759581893_b0d24bfb.jfif', 'pfp.jfif', 'image/jpeg', 52093, '2025-10-04 12:44:53'),
(44, 34, '34_1759583024_a9c7bc8c.jfif', 'pfp.jfif', 'image/jpeg', 52093, '2025-10-04 13:03:44'),
(45, 36, '36_1759584935_8c3974ae.jfif', 'pfp.jfif', 'image/jpeg', 52093, '2025-10-04 13:35:35');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `content` longtext NOT NULL,
  `content_type` varchar(20) NOT NULL DEFAULT 'text',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reply_to_message_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `room_id`, `sender_id`, `content`, `content_type`, `created_at`, `reply_to_message_id`) VALUES
(1, 1, 3, 'hello', 'text', '2025-09-20 19:00:22', NULL),
(2, 2, 4, 'hrello', 'text', '2025-09-20 19:04:34', NULL),
(3, 3, 3, 'ghgh', 'text', '2025-09-20 19:05:00', NULL),
(4, 3, 3, 'helo', 'text', '2025-09-20 19:24:43', NULL),
(5, 3, 3, 'hello', 'text', '2025-09-20 19:27:58', NULL),
(6, 3, 3, 'eyyyyyyyyyyyyyy', 'text', '2025-09-20 19:31:11', NULL),
(7, 3, 4, 'hi', 'text', '2025-09-20 19:48:24', NULL),
(8, 3, 4, 'i\'m writting this to check', 'text', '2025-09-20 19:53:00', NULL),
(9, 3, 3, 'what are you doing', 'text', '2025-09-20 19:53:10', NULL),
(10, 3, 3, 'haaha', 'text', '2025-09-20 19:53:27', NULL),
(11, 3, 3, 'new', 'text', '2025-09-20 20:02:25', NULL),
(12, 3, 3, 'tesr', 'text', '2025-09-20 20:02:38', NULL),
(13, 3, 3, 'hi', 'text', '2025-09-20 20:04:38', NULL),
(14, 3, 4, 'hello', 'text', '2025-09-20 20:26:44', NULL),
(15, 3, 3, 'hjh', 'text', '2025-09-20 20:30:22', NULL),
(16, 3, 4, 'hdhd', 'text', '2025-09-20 20:43:17', NULL),
(17, 3, 4, 'hello', 'text', '2025-09-20 20:49:50', NULL),
(18, 3, 4, 'hiiii', 'text', '2025-09-20 20:56:36', NULL),
(19, 3, 4, 'tester', 'text', '2025-09-20 20:57:06', NULL),
(20, 3, 4, 'tester', 'text', '2025-09-20 20:57:21', NULL),
(21, 3, 4, 'helo', 'text', '2025-09-20 21:13:44', NULL),
(22, 3, 4, 'hello', 'text', '2025-09-20 21:21:43', NULL),
(23, 4, 5, 'hii', 'text', '2025-09-21 07:29:54', NULL),
(24, 4, 4, 'hello', 'text', '2025-09-21 07:40:55', NULL),
(25, 4, 5, 'hjhj', 'text', '2025-09-21 07:47:15', NULL),
(26, 4, 4, 'hello', 'text', '2025-09-21 07:53:12', NULL),
(27, 4, 4, 'dbgfgf', 'text', '2025-09-21 07:56:24', NULL),
(28, 4, 5, 'hhdgd', 'text', '2025-09-21 08:07:30', NULL),
(29, 4, 5, 'hdhdhdggd', 'text', '2025-09-21 08:07:32', NULL),
(30, 4, 4, 'dhhf', 'text', '2025-09-21 08:11:28', NULL),
(31, 4, 4, 'smh', 'text', '2025-09-21 08:30:08', NULL),
(32, 4, 4, 'hehe', 'text', '2025-09-21 09:24:12', NULL),
(33, 1, 1, 'hi', 'text', '2025-09-21 11:53:12', NULL),
(34, 5, 1, 'hi', 'text', '2025-09-21 11:55:43', NULL),
(35, 6, 1, 'hello', 'text', '2025-09-21 12:41:44', NULL),
(36, 6, 5, 'aofhwioefuowef', 'text', '2025-09-21 12:41:54', NULL),
(37, 6, 1, 'dfioroguerioguio', 'text', '2025-09-21 12:41:59', NULL),
(38, 6, 1, 'yjtjtuyiyi', 'text', '2025-09-21 13:33:36', NULL),
(39, 6, 5, 'jkyiulio', 'text', '2025-09-21 13:33:45', NULL),
(40, 9, 2, 'hello', 'text', '2025-09-26 10:17:07', NULL),
(41, 9, 5, 'hwllooo hottieee', 'text', '2025-09-26 10:22:42', NULL),
(42, 9, 2, 'ohhhhh handsomeee', 'text', '2025-09-26 10:23:09', NULL),
(43, 9, 5, 'come over somtime maybe ?', 'text', '2025-09-26 10:23:44', NULL),
(44, 9, 2, 'ohhh weryp[]', 'text', '2025-09-26 10:24:14', NULL),
(45, 9, 2, 'jfijcidjwn', 'text', '2025-09-26 10:24:16', NULL),
(46, 9, 2, 'why no', 'text', '2025-09-26 10:24:23', NULL),
(47, 9, 5, 'trorjdtiojrooi🙂🤗', 'text', '2025-09-26 10:25:26', NULL),
(48, 9, 2, 'hi', 'text', '2025-10-03 10:43:30', NULL),
(49, 9, 2, 'hello', 'text', '2025-10-03 10:46:34', NULL),
(50, 7, 2, 'hii', 'text', '2025-10-03 15:51:35', NULL),
(51, 10, 8, 'hiii', 'text', '2025-10-04 10:35:41', NULL),
(52, 10, 8, 'ty', 'text', '2025-10-04 10:36:05', NULL),
(53, 10, 4, 'yuuu', 'text', '2025-10-04 11:07:47', NULL),
(54, 10, 8, 'hi', 'text', '2025-10-04 11:11:33', NULL),
(55, 10, 4, 'hello', 'text', '2025-10-04 11:19:04', NULL),
(56, 10, 8, 'hi', 'text', '2025-10-04 11:22:16', NULL),
(57, 10, 8, 'jjjj', 'text', '2025-10-04 11:43:55', NULL),
(58, 10, 4, 'hi', 'text', '2025-10-04 11:52:06', NULL),
(59, 10, 8, 'assalmuialkum', 'text', '2025-10-04 12:24:01', NULL),
(60, 10, 8, 'testr', 'text', '2025-10-04 12:46:27', NULL),
(61, 10, 4, 'hi', 'text', '2025-10-04 13:01:01', NULL),
(62, 10, 8, 'hi', 'text', '2025-10-04 13:04:49', NULL),
(63, 10, 4, 'whatsapp', 'text', '2025-10-04 13:31:07', NULL),
(64, 7, 4, 'muesaleen', 'text', '2025-10-04 13:43:26', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `participants`
--

CREATE TABLE `participants` (
  `id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `joined_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_read` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `participants`
--

INSERT INTO `participants` (`id`, `room_id`, `user_id`, `joined_at`, `last_read`) VALUES
(1, 1, 3, '2025-09-20 18:47:43', NULL),
(2, 1, 1, '2025-09-20 18:47:43', '2025-09-21 12:45:03'),
(3, 2, 4, '2025-09-20 19:04:25', '2025-09-21 11:56:24'),
(5, 3, 3, '2025-09-20 19:04:50', '2025-09-20 21:54:22'),
(6, 3, 4, '2025-09-20 19:04:50', '2025-09-21 11:56:17'),
(7, 4, 5, '2025-09-21 07:29:46', '2025-09-21 10:02:00'),
(8, 4, 4, '2025-09-21 07:29:46', '2025-09-21 11:56:09'),
(9, 5, 1, '2025-09-21 11:49:09', '2025-09-21 14:34:45'),
(10, 5, 4, '2025-09-21 11:49:09', '2025-10-04 11:17:50'),
(11, 6, 1, '2025-09-21 12:41:39', '2025-09-21 16:38:15'),
(12, 6, 5, '2025-09-21 12:41:39', '2025-09-21 13:33:42'),
(13, 7, 2, '2025-09-22 21:04:17', '2025-10-03 16:18:20'),
(14, 7, 4, '2025-09-22 21:04:17', '2025-10-04 13:43:20'),
(15, 8, 7, '2025-09-23 11:17:49', '2025-09-23 11:17:49'),
(16, 8, 5, '2025-09-23 11:17:49', NULL),
(17, 9, 2, '2025-09-26 10:16:59', '2025-10-03 19:05:10'),
(18, 9, 5, '2025-09-26 10:16:59', '2025-09-26 10:22:20'),
(19, 10, 8, '2025-10-04 10:35:37', '2025-10-04 13:04:39'),
(20, 10, 4, '2025-10-04 10:35:37', '2025-10-04 13:36:05');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `room_type` varchar(50) NOT NULL DEFAULT 'private',
  `capsule_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `room_type`, `capsule_id`, `created_at`) VALUES
(1, 'capsule', 2, '2025-09-20 18:47:43'),
(2, 'capsule', 13, '2025-09-20 19:04:25'),
(3, 'capsule', 13, '2025-09-20 19:04:49'),
(4, 'capsule', 13, '2025-09-21 07:29:46'),
(5, 'capsule', 13, '2025-09-21 11:49:09'),
(6, 'capsule', 14, '2025-09-21 12:41:39'),
(7, 'capsule', 13, '2025-09-22 21:04:17'),
(8, 'capsule', 14, '2025-09-23 11:17:49'),
(9, 'capsule', 14, '2025-09-26 10:16:59'),
(10, 'capsule', 13, '2025-10-04 10:35:37');

-- --------------------------------------------------------

--
-- Table structure for table `user_info`
--

CREATE TABLE `user_info` (
  `id` int(11) NOT NULL,
  `name` varchar(225) NOT NULL,
  `email` varchar(225) NOT NULL,
  `username` varchar(225) NOT NULL,
  `password` varchar(225) NOT NULL,
  `contact_no` varchar(225) NOT NULL,
  `profile_pic` varchar(225) NOT NULL DEFAULT 'default-profile-image.png',
  `location` varchar(225) NOT NULL DEFAULT 'Location',
  `reset_token` varchar(225) DEFAULT NULL,
  `reset_expires` varchar(225) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_info`
--

INSERT INTO `user_info` (`id`, `name`, `email`, `username`, `password`, `contact_no`, `profile_pic`, `location`, `reset_token`, `reset_expires`, `created_at`) VALUES
(1, 'Zoya fatima', 'zoya08fatima@gmail.com', 'zoya', '$2y$10$tqfzNU70L/YhqLwqh4UMlezzmiMDOZDbWld9Hief4Pt5sPuApmB8e', '0331 0277115', 'headphone-bunny2.jpg', 'Location', NULL, NULL, '2025-08-18 18:36:17'),
(2, 'zoya', 'zoyakhan.zk696@gmail.com', 'zoya123', '$2y$10$AXavYNuUniqf1.CdBPuhR.PA2oPtnWRMT8XN1.vVP4w7G86rLLQqC', '03310277115', '0a5e700841cdeba534ab48c23cfb40d8.jpg', 'Location', NULL, NULL, '2025-08-20 18:48:35'),
(3, 'Hadia Murad', 'hadiamurad144@gmail.com', '@hadiya', '$2y$10$Mq45xZR9PcQowzxtrGO0v.wcYiQPJsde5gvFTWrysqwfLrYAjxgwW', '03421125812', 'default-profile-image.png', 'Location', NULL, NULL, '2025-09-20 05:24:19'),
(4, 'sara', 'sara@gmail.com', 'sara', '$2y$10$bdFlVewCrBlyaBZi5RdPYuJuOZZ0.5MIS2uecOADoibvgn2k0Jbwe', '123456789', 'default-profile-image.png', 'Location', NULL, NULL, '2025-09-20 19:02:41'),
(5, 'Huzaifa', 'hadiamurad29@gmail.com', 'huzaifa', '$2y$10$S2uhJLWuQFXQxm9GdaZj4.HX44sZinkLBOxFk51yQwktCoAb/HB0u', '03421125812', 'default-profile-image.png', 'Location', NULL, NULL, '2025-09-21 07:29:09'),
(6, 'dua', 'dua@gmail.com', 'dua', '$2y$10$5rm03VtNngRxiQbx/EsGCumD0pOaHDQTg2oiZoVw9OqNjksXTvZ8e', '03211234567', 'default-profile-image.png', 'Location', NULL, NULL, '2025-09-21 16:52:39'),
(7, 'abc', 'abc@gmail.com', 'abc_here_hehe_haha', '$2y$10$44ofP/J9DZFT.RcaOuIeq.Ei4FPkbi6fZQfCmjZbgXtsMlOFKJEaG', '03037654321', 'default-profile-image.png', 'Location', NULL, NULL, '2025-09-23 10:47:11'),
(8, 'Zainab Islahuddin', 'zaynb7061@gmail.com', 'zaynb', '$2y$10$almlw0fIA8rcTcTkSU/mG.sQsWnVINumA4j.xoHtEo3.4QZ0xYHsO', '0331-0277115', 'pfp.jfif', 'Location', NULL, NULL, '2025-10-04 10:26:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `capsules`
--
ALTER TABLE `capsules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `capsule_files`
--
ALTER TABLE `capsule_files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `capsule_id` (`capsule_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_id` (`room_id`,`created_at`);

--
-- Indexes for table `participants`
--
ALTER TABLE `participants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `room_id` (`room_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_info`
--
ALTER TABLE `user_info`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `capsules`
--
ALTER TABLE `capsules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `capsule_files`
--
ALTER TABLE `capsule_files`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `participants`
--
ALTER TABLE `participants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `user_info`
--
ALTER TABLE `user_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `capsule_files`
--
ALTER TABLE `capsule_files`
  ADD CONSTRAINT `capsule_files_ibfk_1` FOREIGN KEY (`capsule_id`) REFERENCES `capsules` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `participants`
--
ALTER TABLE `participants`
  ADD CONSTRAINT `participants_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
