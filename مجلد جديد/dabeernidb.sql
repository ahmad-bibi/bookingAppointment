SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Database: `dabeernidb`
CREATE Database IF NOT EXISTS dabeerniDB;
USE dabeerniDB;

-- --------------------------------------------------------
-- Table structure for table `account`
CREATE TABLE `account` (
  `AccID` int(11) NOT NULL AUTO_INCREMENT,
  `Username` varchar(20) NOT NULL,
  `Password` varchar(20) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `AccessLevel` char(3) NOT NULL,
  `isActive` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`AccID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;


-- --------------------------------------------------------
-- Table structure for table `client`
CREATE TABLE `client` (
  `ClientID` int(11) NOT NULL AUTO_INCREMENT,
  `Fname` varchar(20) NOT NULL,
  `Mname` varchar(20) DEFAULT NULL,
  `Lname` varchar(20) NOT NULL,
  `Gender` bit(1) NOT NULL,
  `Clientphone` varchar(20) NOT NULL,
  `PersonalImage` text DEFAULT NULL,
  `BirthDate` date DEFAULT NULL,
  `AccID` int(11) NOT NULL,
  PRIMARY KEY (`ClientID`),
  UNIQUE KEY `AccIDUnique2` (`AccID`),
  CONSTRAINT `client_ibfk_1` FOREIGN KEY (`AccID`) REFERENCES `account` (`AccID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------
-- Table structure for table `company`
CREATE TABLE `company` (
  `CompID` int(11) NOT NULL AUTO_INCREMENT,
  `CompName` varchar(20) NOT NULL,
  `ServiceName` varchar(20) NOT NULL,
  `CompAddress` varchar(50) NOT NULL,
  `CompPhone` varchar(20) NOT NULL,
  `CommercialReg` text DEFAULT NULL,
  `CompRegisteration` text DEFAULT NULL,
  `CompEvaluation` int(11) DEFAULT NULL,
  `AccID` int(11) NOT NULL,
  PRIMARY KEY (`CompID`),
  UNIQUE KEY `AccID` (`AccID`),
  CONSTRAINT `company_ibfk_1` FOREIGN KEY (`AccID`) REFERENCES `account` (`AccID`)  ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;



-- --------------------------------------------------------
-- Table structure for table `appointment`
CREATE TABLE `appointment` (
  `AppID` int(11) NOT NULL AUTO_INCREMENT,
  `CompID` int(11) NOT NULL,
  `ClientID` int(11) DEFAULT NULL,
  `AppDate` date NOT NULL,
  `AppTime` time NOT NULL,
  `AppDetails` text DEFAULT NULL,
  PRIMARY KEY (`AppID`),
  UNIQUE KEY `AppDate` (`AppDate`, `AppTime`),
  CONSTRAINT `appointment_ibfk_1` FOREIGN KEY (`CompID`) REFERENCES `company` (`CompID`),
  CONSTRAINT `appointment_ibfk_2` FOREIGN KEY (`ClientID`) REFERENCES `client` (`ClientID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;


--
-- Table structure for table `appointment_audit`
--

CREATE TABLE `appointment_audit` (
  `AppID` int(11) NOT NULL,
  `CompID` int(11) NOT NULL,
  `ClientID` int(11) DEFAULT NULL,
  `chang_date` datetime DEFAULT NULL,
  CONSTRAINT `appointment_audit_ibfk_1` FOREIGN KEY (`CompID`) REFERENCES `company` (`CompID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Triggers `appointment`
--
DELIMITER $$
CREATE TRIGGER `after_appointment_update` AFTER UPDATE ON `appointment` FOR EACH ROW BEGIN 
INSERT INTO appointment_audit 
SET
    AppID =OLD.AppID,
    CompID=OLD.CompID,
    ClientID=NEW.ClientID,
    chang_date = now();
    END
$$
DELIMITER ;
-- --------------------------------------------------------
-- Table structure for table `alerts`
CREATE TABLE `alerts` (
  `AlertID` int(11) NOT NULL AUTO_INCREMENT,
  `AlertDate` timestamp NOT NULL,
  `AlertDetails` text DEFAULT NULL,
  PRIMARY KEY (`AlertID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------
-- Table structure for table `accalertjoin`
CREATE TABLE `accalertjoin` (
  
  `AccID` int(11) NOT NULL,
  `AlertID` int(11) NOT NULL,
  PRIMARY KEY (`AccID`,`AlertID`),
  CONSTRAINT `accalertjoin_ibfk_1` FOREIGN KEY (`AccID`) REFERENCES `account` (`AccID`),
  CONSTRAINT `accalertjoin_ibfk_2` FOREIGN KEY (`AlertID`) REFERENCES `alerts` (`AlertID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
--  view `alert_all_client`
--
CREATE VIEW alert_all_client AS
SELECT 
    alerts.AlertID,
    alerts.AlertDate,
    alerts.AlertDetails,
    account.AccID,
    account.Username
FROM 
    alerts
JOIN 
    accalertjoin ON alerts.AlertID = accalertjoin.AlertID
JOIN 
    account ON accalertjoin.AccID = account.AccID
WHERE 
    account.AccessLevel = 3;


-- Insert initial data into `account`
INSERT INTO `account` (`AccID`, `Username`, `Password`, `Email`, `AccessLevel`, `isActive`) VALUES
(1, 'admin', 'admin', 'admin@dabeerni.com', '1', 1),
(2, 'client', 'client', '@client.com', '3', 1),
(3, 'company', 'company', 'company@dabeerni.com', '2', 1),
(4, 'test', 'test', 'test@test.com', '3', 1),
(5, 'aaa', 'aaa', 'aaa@aa', '3', 1);


--
-- Insert initial data for table `alerts`
--

INSERT INTO `alerts` (`AlertID`, `AlertDate`, `AlertTime`, `AlertDetails`) VALUES
(1, '2024-12-01', '06:22:40', 'hello Client, remember the booking you made with our company');


--
-- Dumping data for table `accalertjoin`
--

INSERT INTO `accalertjoin` (`AccID`, `AlertID`) VALUES
(2, 1),
(4, 1);


COMMIT;



-- المواعيد المتاحة
select * from appointment where ClientID is null;

-- haron الموعد الذي خحزه بيبي ما عدا مواعيد الشركة 
select * from appointment 
join company on company.CompID=appointment.CompID
join client on client.ClientID=appointment.ClientID
where Fname = 'bibi' and CompName not in('haron');  

-- '2025/1/1' and '2025/2/1' عدد العملاء الذين قامو بالحجز بين التاريخين 
select CompName, count(ClientID) from appointment 
join company on company.CompID=appointment.CompID
where  AppDate between '2025/1/1' and '2025/2/1'
group by appointment.CompID;

 -- العميل الذي قام باكبر عدد من الحجوزات 
SELECT
	Fname,
  COUNT(appointment.ClientID) AS bookingCount,
  CompName
FROM
    appointment
join company on company.CompID=appointment.CompID
join client on client.ClientID=appointment.ClientID
GROUP BY
    appointment.ClientID, appointment.CompID
ORDER BY
    bookingCount DESC
LIMIT 1;


-- الشركة التي قامت باضافة اكبر عدد من المواعيد
SELECT
    CompName,
    COUNT(appointment.CompID) AS appointmentCount
FROM
    appointment
join company on company.CompID=appointment.CompID
GROUP BY
     appointment.CompID
ORDER BY
    AppointmentCount DESC
LIMIT 1;

-- AppDate = '2024-12-29' and AppTime = '16:28:00' بيانات العميل الذي حجز الموعد 
select * from client 
where ClientID = (SELECT ClientID 
FROM appointment 
WHERE AppDate = '2024-12-29' and AppTime = '16:28:00') ;

 -- حذف المواعيد التي مضى عليها 6 اشهر
delete from appointment where AppDate < now()  - INTERVAL 6 month;
