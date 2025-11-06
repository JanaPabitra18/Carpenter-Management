-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 02, 2023 at 08:34 PM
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
-- Database: `erp`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_admin`
--

CREATE TABLE `tb_admin` (
  `admin_id` varchar(255) NOT NULL,
  `admin_password` text NOT NULL,
  `admin_email` varchar(255) NOT NULL,
  `contact_no` bigint(20) NOT NULL,
  `admin_name` varchar(255) NOT NULL,
  `admin_image` text NOT NULL,
  `admin_details` text NOT NULL,
  `admin_address` text NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Active, 0=Inactive',
  `IsDel` enum('1','0') NOT NULL DEFAULT '0' COMMENT '0=Not Deleted,1=Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_admin`
--

INSERT INTO `tb_admin` (`admin_id`, `admin_password`, `admin_email`, `contact_no`, `admin_name`, `admin_image`, `admin_details`, `admin_address`, `status`, `IsDel`) VALUES
('adm123456789', '12345', 'erp@gmail.com', 1234567890, 'ERP Manager', '1687881095_www.jfif', 'fgdh1', 'hgfhgfhgf', '1', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tb_bill`
--

CREATE TABLE `tb_bill` (
  `id` int(20) NOT NULL,
  `bill_id` varchar(255) NOT NULL,
  `admin_id` varchar(255) NOT NULL,
  `bill_supplier` int(11) NOT NULL,
  `bill_date` varchar(255) NOT NULL,
  `bill_vehicle` varchar(255) NOT NULL,
  `bill_carrying_cost` varchar(255) NOT NULL,
  `bill_labour_cost` varchar(255) NOT NULL,
  `bill_other_cost` varchar(255) NOT NULL,
  `bill_remarks` text NOT NULL,
  `bill_gst` int(11) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Active,0=In Active',
  `IsDel` enum('1','0') NOT NULL DEFAULT '0' COMMENT '0=Not Deleted,1=Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_bill`
--

INSERT INTO `tb_bill` (`id`, `bill_id`, `admin_id`, `bill_supplier`, `bill_date`, `bill_vehicle`, `bill_carrying_cost`, `bill_labour_cost`, `bill_other_cost`, `bill_remarks`, `bill_gst`, `status`, `IsDel`) VALUES
(1, 'BILL-0010', 'adm123456789', 1, '08/02/2023', '0', '0', '0', '0', '', 18, '1', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tb_customer`
--

CREATE TABLE `tb_customer` (
  `customer_id` int(11) NOT NULL,
  `admin_id` varchar(255) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_contact` bigint(20) NOT NULL,
  `customer_contact_wa` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_gst` varchar(255) NOT NULL,
  `customer_pan` varchar(255) NOT NULL,
  `customer_address` text NOT NULL,
  `customer_details` text NOT NULL,
  `customer_farm` varchar(255) NOT NULL,
  `image` text NOT NULL,
  `date` varchar(255) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Active,0=Inactive',
  `IsDel` enum('1','0') NOT NULL DEFAULT '0' COMMENT '0=Not Deleted,1=Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_customer`
--

INSERT INTO `tb_customer` (`customer_id`, `admin_id`, `customer_name`, `customer_contact`, `customer_contact_wa`, `customer_email`, `customer_gst`, `customer_pan`, `customer_address`, `customer_details`, `customer_farm`, `image`, `date`, `status`, `IsDel`) VALUES
(1, 'adm123456789', 'Pabitra', 99999999, '', 'pabitra@gmail.com', '', '', '', '', '', '1690995357_', '08/02/2023', '1', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tb_customer_payment`
--

CREATE TABLE `tb_customer_payment` (
  `customer_payment_id` int(11) NOT NULL,
  `admin_id` varchar(255) NOT NULL,
  `customer_id` varchar(255) NOT NULL,
  `customer_payment_amount` varchar(255) NOT NULL,
  `customer_payment_date` varchar(255) NOT NULL,
  `customer_payment_invoice` varchar(255) NOT NULL,
  `customer_payment_remark` text NOT NULL,
  `customer_payment_partner` varchar(255) NOT NULL,
  `IsInvoice` enum('1','0') NOT NULL DEFAULT '0' COMMENT '1=On invoice,0=Other',
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Active,0=Inactive',
  `IsDel` enum('1','0') NOT NULL DEFAULT '0' COMMENT '1=Deleted,0=Not Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_customer_payment`
--

INSERT INTO `tb_customer_payment` (`customer_payment_id`, `admin_id`, `customer_id`, `customer_payment_amount`, `customer_payment_date`, `customer_payment_invoice`, `customer_payment_remark`, `customer_payment_partner`, `IsInvoice`, `status`, `IsDel`) VALUES
(1, 'adm123456789', '1', '200', '08/02/2023', 'INV1', '', '', '1', '1', '0'),
(2, 'adm123456789', '1', '500', '08/02/2023', '', '', '', '0', '1', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tb_customer_payment_schedule`
--

CREATE TABLE `tb_customer_payment_schedule` (
  `customer_payment_schedule_id` int(11) NOT NULL,
  `admin_id` varchar(255) NOT NULL,
  `customer_payment_schedule_customer_id` varchar(255) NOT NULL,
  `customer_payment_schedule_date` varchar(255) NOT NULL,
  `IsDel` enum('1','0') NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_customer_payment_schedule`
--

INSERT INTO `tb_customer_payment_schedule` (`customer_payment_schedule_id`, `admin_id`, `customer_payment_schedule_customer_id`, `customer_payment_schedule_date`, `IsDel`) VALUES
(1, 'adm123456789', '1', '08/11/2023', '0'),
(2, 'adm123456789', '1', '08/24/2023', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tb_cut_raw`
--

CREATE TABLE `tb_cut_raw` (
  `cut_raw_id` int(11) NOT NULL,
  `admin_id` varchar(255) NOT NULL,
  `cut_raw_date` varchar(255) NOT NULL,
  `cut_raw_item` varchar(255) NOT NULL,
  `cut_raw_quantity` varchar(255) NOT NULL,
  `cut_raw_unit` varchar(255) NOT NULL,
  `cut_raw_employee` varchar(255) NOT NULL,
  `cut_raw_available` varchar(255) NOT NULL,
  `cut_raw_available_after_cut` varchar(255) NOT NULL,
  `cut_raw_wastage` varchar(255) NOT NULL,
  `cut_raw_quantity_actual` varchar(255) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Active,0=Inactive',
  `IsDel` enum('1','0') NOT NULL DEFAULT '0' COMMENT '0=Not Deleted,1=Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_cut_raw`
--

INSERT INTO `tb_cut_raw` (`cut_raw_id`, `admin_id`, `cut_raw_date`, `cut_raw_item`, `cut_raw_quantity`, `cut_raw_unit`, `cut_raw_employee`, `cut_raw_available`, `cut_raw_available_after_cut`, `cut_raw_wastage`, `cut_raw_quantity_actual`, `status`, `IsDel`) VALUES
(1, 'adm123456789', '08/02/2023', '1', '5', '5', '1', '10', '5', '0', '5', '1', '0'),
(2, 'adm123456789', '08/02/2023', '3', '10', '1', '1', '20', '10', '0', '10', '1', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tb_employee`
--

CREATE TABLE `tb_employee` (
  `employee_id` int(11) NOT NULL,
  `admin_id` varchar(255) NOT NULL,
  `employee_name` varchar(255) NOT NULL,
  `employee_contact` bigint(20) NOT NULL,
  `employee_contact2` varchar(255) NOT NULL,
  `employee_email` varchar(255) NOT NULL,
  `employee_address` text NOT NULL,
  `employee_details` text NOT NULL,
  `employee_aadhaar` varchar(255) NOT NULL,
  `image` text NOT NULL,
  `date` varchar(255) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Active,0=Inactive',
  `IsDel` enum('1','0') NOT NULL DEFAULT '0' COMMENT '0=Not Deleted,1=Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_employee`
--

INSERT INTO `tb_employee` (`employee_id`, `admin_id`, `employee_name`, `employee_contact`, `employee_contact2`, `employee_email`, `employee_address`, `employee_details`, `employee_aadhaar`, `image`, `date`, `status`, `IsDel`) VALUES
(1, 'adm123456789', 'Yuvaraj', 6666666666, '', 'yuvaraj@gmail.com', '', '', '', '1690995554_', '', '1', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tb_employee_payment`
--

CREATE TABLE `tb_employee_payment` (
  `employee_payment_id` int(11) NOT NULL,
  `admin_id` varchar(255) NOT NULL,
  `employee_id` varchar(255) NOT NULL,
  `employee_payment_date` varchar(255) NOT NULL,
  `employee_payment_total` varchar(255) NOT NULL,
  `employee_payment_amount` varchar(255) NOT NULL,
  `employee_payment_month` varchar(255) NOT NULL,
  `employee_payment_year` varchar(255) NOT NULL,
  `employee_payment_remark` text NOT NULL,
  `IsDaily` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Daily,0=Monthly',
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Active,0=Inactive',
  `IsDel` enum('1','0') NOT NULL DEFAULT '0' COMMENT '0=Not Deleted,1=Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_employee_payment`
--

INSERT INTO `tb_employee_payment` (`employee_payment_id`, `admin_id`, `employee_id`, `employee_payment_date`, `employee_payment_total`, `employee_payment_amount`, `employee_payment_month`, `employee_payment_year`, `employee_payment_remark`, `IsDaily`, `status`, `IsDel`) VALUES
(1, 'adm123456789', '1', '08/02/2023', '5000', '5000', 'August', '2023', '', '0', '1', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tb_expence`
--

CREATE TABLE `tb_expence` (
  `expence_id` int(11) NOT NULL,
  `admin_id` varchar(255) NOT NULL,
  `expence_ammount` varchar(255) NOT NULL,
  `expence_date` varchar(255) NOT NULL,
  `expence_cause` text NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Active,0=Inactive',
  `IsDel` enum('1','0') NOT NULL DEFAULT '0' COMMENT '0=Active,1=Inactive'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_invoice`
--

CREATE TABLE `tb_invoice` (
  `id` int(20) NOT NULL,
  `invoice_id` varchar(255) NOT NULL,
  `admin_id` varchar(255) NOT NULL,
  `invoice_customer` int(11) NOT NULL,
  `invoice_date` varchar(255) NOT NULL,
  `invoice_gst` varchar(255) NOT NULL,
  `invoice_vehicle_number` varchar(255) NOT NULL,
  `invoice_remarks` text NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Active,0=In Active',
  `IsDel` enum('1','0') NOT NULL DEFAULT '0' COMMENT '0=Not Deleted,1=Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_invoice`
--

INSERT INTO `tb_invoice` (`id`, `invoice_id`, `admin_id`, `invoice_customer`, `invoice_date`, `invoice_gst`, `invoice_vehicle_number`, `invoice_remarks`, `status`, `IsDel`) VALUES
(1, 'INV1', 'adm123456789', 1, '08/02/2023', '5', '0', '', '1', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tb_item`
--

CREATE TABLE `tb_item` (
  `item_id` int(11) NOT NULL,
  `admin_id` varchar(255) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `item_details` text NOT NULL,
  `image` text NOT NULL,
  `item_for` varchar(255) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Active,0=Inactive',
  `IsDel` enum('1','0') NOT NULL DEFAULT '0' COMMENT '0=Not Deleted,1=Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_item`
--

INSERT INTO `tb_item` (`item_id`, `admin_id`, `item_name`, `item_details`, `image`, `item_for`, `status`, `IsDel`) VALUES
(1, 'adm123456789', 'Wood', '', '1690995901_', 'Raw Material', '1', '0'),
(2, 'adm123456789', 'Plywood', '', '1690995909_', 'Raw Material', '1', '0'),
(3, 'adm123456789', 'Wood Glue', '', '1690995921_', 'Raw Material', '1', '0'),
(4, 'adm123456789', 'Varnishes', '', '1690995940_', 'Raw Material', '1', '0'),
(5, 'adm123456789', 'Paints', '', '1690995957_', 'Raw Material', '1', '0'),
(6, 'adm123456789', 'Sandpaper', '', '1690995972_', 'Raw Material', '1', '0'),
(7, 'adm123456789', 'Wood Filler', '', '1690996000_', 'Raw Material', '1', '0'),
(8, 'adm123456789', 'Bed', '', '1690996000_', 'Final Product', '1', '0'),
(9, 'adm123456789', 'Dining Table', '', '1690996000_', 'Final Product', '1', '0'),
(10, 'adm123456789', 'Chairs', '', '1690996000_', 'Final Product', '1', '0'),
(11, 'adm123456789', 'Sofa', '', '1690996000_', 'Final Product', '1', '0'),
(12, 'adm123456789', 'Coffee Table', '', '1690996000_', 'Final Product', '1', '0'),
(13, 'adm123456789', 'Wardrobe/Armoire', '', '1690996000_', 'Final Product', '1', '0'),
(14, 'adm123456789', 'Dresser', '', '1690996000_', 'Final Product', '1', '0'),
(15, 'adm123456789', 'Nightstand', '', '1690996000_', 'Final Product', '1', '0'),
(16, 'adm123456789', 'Bookshelf/Bookcase', '', '1690996000_', 'Final Product', '1', '0'),
(17, 'adm123456789', 'Desk', '', '1690996000_', 'Final Product', '1', '0'),
(18, 'adm123456789', 'Entertainment Unit/TV Stand', '', '1690996000_', 'Final Product', '1', '0'),
(19, 'adm123456789', 'Cabinets', '', '1690996000_', 'Final Product', '1', '0'),
(20, 'adm123456789', 'Sideboard/Buffet', '', '1690996000_', 'Final Product', '1', '0'),
(21, 'adm123456789', 'Chest of Drawers', '', '1690996000_', 'Final Product', '1', '0'),
(22, 'adm123456789', 'Shoe Rack', '', '1690996000_', 'Final Product', '1', '0'),
(23, 'adm123456789', 'Bar Stools', '', '1690996000_', 'Final Product', '1', '0'),
(24, 'adm123456789', 'Benches', '', '1690996000_', 'Final Product', '1', '0'),
(25, 'adm123456789', 'Coat Rack/Coat Stand', '', '1690996000_', 'Final Product', '1', '0'),
(26, 'adm123456789', 'Crib', '', '1690996000_', 'Final Product', '1', '0'),
(27, 'adm123456789', 'Baby Changing Table', '', '1690996000_', 'Final Product', '1', '0'),
(28, 'adm123456789', 'Outdoor Furniture', '', '1690996000_', 'Final Product', '1', '0'),
(29, 'adm123456789', 'Wine Racks', '', '1690996000_', 'Final Product', '1', '0'),
(30, 'adm123456789', 'Headboard', '', '1690996000_', 'Final Product', '1', '0'),
(31, 'adm123456789', 'Folding Tables/Chairs', '', '1690996000_', 'Final Product', '1', '0'),
(32, 'adm123456789', 'Display Cabinets/Curio Cabinets', '', '1690996000_', 'Final Product', '1', '0'),
(33, 'adm123456789', 'Ottoman', '', '1690996000_', 'Final Product', '1', '0'),
(34, 'adm123456789', 'Magazine Rack', '', '1690996000_', 'Final Product', '1', '0'),
(35, 'adm123456789', 'Plant Stand/Flower Stand', '', '1690996000_', 'Final Product', '1', '0'),
(36, 'adm123456789', 'Pet Furniture', '', '1690996000_', 'Final Product', '1', '0'),
(37, 'adm123456789', 'Stools', '', '1690996000_', 'Final Product', '1', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tb_purchase`
--

CREATE TABLE `tb_purchase` (
  `purchase_id` int(11) NOT NULL,
  `purchase_bill_id` varchar(255) NOT NULL,
  `purchase_item_id` int(11) NOT NULL,
  `purchase_quantity` int(11) NOT NULL,
  `purchase_unit` int(11) NOT NULL,
  `purchase_price_unit` varchar(255) NOT NULL,
  `purchase_price` varchar(255) NOT NULL,
  `purchase_discount` varchar(255) NOT NULL,
  `purchase_total_actual` varchar(255) NOT NULL,
  `purchase_total` varchar(255) NOT NULL,
  `purchase_total_without_gst` varchar(255) NOT NULL,
  `purchase_hsn` varchar(255) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Active,0=Inactive',
  `IsDel` enum('1','0') NOT NULL DEFAULT '0' COMMENT '0=Not Deleted,1=Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_purchase`
--

INSERT INTO `tb_purchase` (`purchase_id`, `purchase_bill_id`, `purchase_item_id`, `purchase_quantity`, `purchase_unit`, `purchase_price_unit`, `purchase_price`, `purchase_discount`, `purchase_total_actual`, `purchase_total`, `purchase_total_without_gst`, `purchase_hsn`, `status`, `IsDel`) VALUES
(1, 'BILL-0010', 1, 10, 5, '20', '', '0', '236', '236', '200', '', '1', '0'),
(2, 'BILL-0010', 2, 20, 5, '50', '', '0', '1180', '1180', '1000', '', '1', '0'),
(3, 'BILL-0010', 3, 20, 1, '60', '', '0', '1416', '1416', '1200', '', '1', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tb_purchase_return`
--

CREATE TABLE `tb_purchase_return` (
  `purchase_return_id` int(11) NOT NULL,
  `purchase_return_bill_id` varchar(255) NOT NULL,
  `purchase_return_item_id` int(11) NOT NULL,
  `purchase_return_quantity` int(11) NOT NULL,
  `purchase_return_unit` int(11) NOT NULL,
  `purchase_return_date` varchar(255) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Active,0=Inactive',
  `IsDel` enum('1','0') NOT NULL DEFAULT '0' COMMENT '0=Not Deleted,1=Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_sale`
--

CREATE TABLE `tb_sale` (
  `sale_id` int(11) NOT NULL,
  `sale_invoice_id` varchar(255) NOT NULL,
  `sale_item_id` int(11) NOT NULL,
  `sale_item_hsn` varchar(255) NOT NULL,
  `sale_quantity` int(11) NOT NULL,
  `sale_unit` int(11) NOT NULL,
  `sale_price_unit` varchar(255) NOT NULL,
  `sale_discount` varchar(255) NOT NULL,
  `sale_total` varchar(255) NOT NULL,
  `sale_total_without_gst` int(11) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Active,0=Inactive',
  `IsDel` enum('1','0') NOT NULL DEFAULT '0' COMMENT '0=Not Deleted,1=Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_sale`
--

INSERT INTO `tb_sale` (`sale_id`, `sale_invoice_id`, `sale_item_id`, `sale_item_hsn`, `sale_quantity`, `sale_unit`, `sale_price_unit`, `sale_discount`, `sale_total`, `sale_total_without_gst`, `status`, `IsDel`) VALUES
(1, 'INV1', 10, 'HSN1', 5, 4, '4000', '0', '21000', 20000, '1', '0'),
(2, 'INV1', 12, 'HSN1', 2, 4, '3000', '0', '6300', 6000, '1', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tb_sale_return`
--

CREATE TABLE `tb_sale_return` (
  `sale_return_id` int(11) NOT NULL,
  `sale_return_invoice_id` varchar(255) NOT NULL,
  `sale_return_item_id` int(11) NOT NULL,
  `sale_return_quantity` int(11) NOT NULL,
  `sale_return_unit` int(11) NOT NULL,
  `sale_return_date` varchar(255) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Active,0=Inactive',
  `IsDel` enum('1','0') NOT NULL DEFAULT '0' COMMENT '0=Not Deleted,1=Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_site`
--

CREATE TABLE `tb_site` (
  `site_id` varchar(255) NOT NULL,
  `admin_id` varchar(255) NOT NULL,
  `site_name` varchar(255) NOT NULL,
  `site_moto` varchar(255) NOT NULL,
  `site_logo` text NOT NULL,
  `site_session_start` varchar(255) NOT NULL,
  `site_session_end` varchar(255) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Active,0=Inactive',
  `IsDel` enum('1','0') NOT NULL DEFAULT '0' COMMENT '0=Not Deleted,1=Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_site`
--

INSERT INTO `tb_site` (`site_id`, `admin_id`, `site_name`, `site_moto`, `site_logo`, `site_session_start`, `site_session_end`, `status`, `IsDel`) VALUES
('site_67894', 'adm123456789', 'Carpenter', 'Make your home', '1687603418_carpenter-logo-png-transparent.png', '01/01/2023', '31/12/2023', '1', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tb_stock`
--

CREATE TABLE `tb_stock` (
  `stock_id` int(11) NOT NULL,
  `admin_id` varchar(255) NOT NULL,
  `stock_item_id` varchar(255) NOT NULL,
  `stock_unit` varchar(255) NOT NULL,
  `stock_quantity` varchar(255) NOT NULL,
  `stock_date` varchar(255) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Active,0=Inactive',
  `IsDel` enum('1','0') NOT NULL DEFAULT '0' COMMENT '1=Deleted,0=Not Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_stock`
--

INSERT INTO `tb_stock` (`stock_id`, `admin_id`, `stock_item_id`, `stock_unit`, `stock_quantity`, `stock_date`, `status`, `IsDel`) VALUES
(1, 'adm123456789', '10', '4', '40', '08/02/2023', '1', '0'),
(2, 'adm123456789', '12', '4', '20', '08/02/2023', '1', '0'),
(3, 'adm123456789', '17', '4', '10', '08/02/2023', '1', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tb_supplier`
--

CREATE TABLE `tb_supplier` (
  `supplier_id` int(11) NOT NULL,
  `admin_id` varchar(255) NOT NULL,
  `supplier_name` varchar(255) NOT NULL,
  `supplier_contact` bigint(20) NOT NULL,
  `supplier_email` varchar(255) NOT NULL,
  `supplier_address` text NOT NULL,
  `supplier_details` text NOT NULL,
  `image` text NOT NULL,
  `date` varchar(255) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Active,0=Inactive',
  `IsDel` enum('1','0') NOT NULL DEFAULT '0' COMMENT '0=Not Deleted,1=Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_supplier`
--

INSERT INTO `tb_supplier` (`supplier_id`, `admin_id`, `supplier_name`, `supplier_contact`, `supplier_email`, `supplier_address`, `supplier_details`, `image`, `date`, `status`, `IsDel`) VALUES
(1, 'adm123456789', 'Joy', 8888888888, 'joy@gmail.com', '', '', '1690995136_', '08/02/2023', '1', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tb_supplier_payment`
--

CREATE TABLE `tb_supplier_payment` (
  `supplier_payment_id` int(11) NOT NULL,
  `admin_id` varchar(255) NOT NULL,
  `supplier_id` varchar(255) NOT NULL,
  `supplier_payment_amount` varchar(255) NOT NULL,
  `supplier_payment_date` varchar(255) NOT NULL,
  `supplier_payment_bill` varchar(255) NOT NULL,
  `supplier_payment_remark` text NOT NULL,
  `IsBill` enum('1','0') NOT NULL DEFAULT '0' COMMENT '1=On Bill,0=Other',
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Active,0=Inactive',
  `IsDel` enum('1','0') NOT NULL DEFAULT '0' COMMENT '1=Deleted,0=Not Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_supplier_payment`
--

INSERT INTO `tb_supplier_payment` (`supplier_payment_id`, `admin_id`, `supplier_id`, `supplier_payment_amount`, `supplier_payment_date`, `supplier_payment_bill`, `supplier_payment_remark`, `IsBill`, `status`, `IsDel`) VALUES
(1, 'adm123456789', '1', '0', '08/02/2023', 'BILL-0010', '', '1', '1', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tb_unit`
--

CREATE TABLE `tb_unit` (
  `unit_id` int(11) NOT NULL,
  `unit_name` varchar(255) NOT NULL,
  `admin_id` varchar(255) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Active,0=Inactive',
  `IsDel` enum('1','0') NOT NULL DEFAULT '0' COMMENT '0=Not Deleted,1=Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_unit`
--

INSERT INTO `tb_unit` (`unit_id`, `unit_name`, `admin_id`, `status`, `IsDel`) VALUES
(1, 'KG', 'adm123456789', '1', '0'),
(2, 'Gram', 'adm123456789', '1', '0'),
(3, 'Packet', 'adm123456789', '1', '0'),
(4, 'Pice', 'adm123456789', '1', '0'),
(5, 'Cubic meter', 'adm123456789', '1', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tb_vehicle`
--

CREATE TABLE `tb_vehicle` (
  `vehicle_id` int(11) NOT NULL,
  `admin_id` varchar(255) NOT NULL,
  `vehicle_name` varchar(255) NOT NULL,
  `vehicle_number` varchar(255) NOT NULL,
  `type` enum('1','0') NOT NULL DEFAULT '0' COMMENT '1=JCB,0=Others',
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Active,0=Inactive',
  `IsDel` enum('1','0') NOT NULL DEFAULT '0' COMMENT '0=Active,1=Inactive'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_vehicle_expence`
--

CREATE TABLE `tb_vehicle_expence` (
  `vehicle_expence_id` int(11) NOT NULL,
  `admin_id` varchar(255) NOT NULL,
  `vehicle_id` varchar(255) NOT NULL,
  `vehicle_expence_income` enum('1','0') NOT NULL COMMENT '1=Income,0=Expense',
  `vehicle_expence_hour` varchar(255) NOT NULL,
  `vehicle_expence_hour_price` varchar(255) NOT NULL,
  `vehicle_expence_ammount` varchar(255) NOT NULL,
  `vehicle_expence_date` varchar(255) NOT NULL,
  `vehicle_expence_cause` text NOT NULL,
  `type` enum('1','0') NOT NULL DEFAULT '0' COMMENT '1=JCB,0=Others',
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '1=Active,0=Inactive',
  `IsDel` enum('1','0') NOT NULL DEFAULT '0' COMMENT '0=Active,1=Inactive'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_admin`
--
ALTER TABLE `tb_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `tb_bill`
--
ALTER TABLE `tb_bill`
  ADD PRIMARY KEY (`bill_id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `tb_customer`
--
ALTER TABLE `tb_customer`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `tb_customer_payment`
--
ALTER TABLE `tb_customer_payment`
  ADD PRIMARY KEY (`customer_payment_id`);

--
-- Indexes for table `tb_customer_payment_schedule`
--
ALTER TABLE `tb_customer_payment_schedule`
  ADD PRIMARY KEY (`customer_payment_schedule_id`);

--
-- Indexes for table `tb_cut_raw`
--
ALTER TABLE `tb_cut_raw`
  ADD PRIMARY KEY (`cut_raw_id`);

--
-- Indexes for table `tb_employee`
--
ALTER TABLE `tb_employee`
  ADD PRIMARY KEY (`employee_id`);

--
-- Indexes for table `tb_employee_payment`
--
ALTER TABLE `tb_employee_payment`
  ADD PRIMARY KEY (`employee_payment_id`);

--
-- Indexes for table `tb_expence`
--
ALTER TABLE `tb_expence`
  ADD PRIMARY KEY (`expence_id`);

--
-- Indexes for table `tb_invoice`
--
ALTER TABLE `tb_invoice`
  ADD PRIMARY KEY (`invoice_id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `tb_item`
--
ALTER TABLE `tb_item`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `tb_purchase`
--
ALTER TABLE `tb_purchase`
  ADD PRIMARY KEY (`purchase_id`);

--
-- Indexes for table `tb_purchase_return`
--
ALTER TABLE `tb_purchase_return`
  ADD PRIMARY KEY (`purchase_return_id`);

--
-- Indexes for table `tb_sale`
--
ALTER TABLE `tb_sale`
  ADD PRIMARY KEY (`sale_id`);

--
-- Indexes for table `tb_sale_return`
--
ALTER TABLE `tb_sale_return`
  ADD PRIMARY KEY (`sale_return_id`);

--
-- Indexes for table `tb_site`
--
ALTER TABLE `tb_site`
  ADD PRIMARY KEY (`site_id`);

--
-- Indexes for table `tb_stock`
--
ALTER TABLE `tb_stock`
  ADD PRIMARY KEY (`stock_id`);

--
-- Indexes for table `tb_supplier`
--
ALTER TABLE `tb_supplier`
  ADD PRIMARY KEY (`supplier_id`);

--
-- Indexes for table `tb_supplier_payment`
--
ALTER TABLE `tb_supplier_payment`
  ADD PRIMARY KEY (`supplier_payment_id`);

--
-- Indexes for table `tb_unit`
--
ALTER TABLE `tb_unit`
  ADD PRIMARY KEY (`unit_id`);

--
-- Indexes for table `tb_vehicle`
--
ALTER TABLE `tb_vehicle`
  ADD PRIMARY KEY (`vehicle_id`);

--
-- Indexes for table `tb_vehicle_expence`
--
ALTER TABLE `tb_vehicle_expence`
  ADD PRIMARY KEY (`vehicle_expence_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_bill`
--
ALTER TABLE `tb_bill`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_customer`
--
ALTER TABLE `tb_customer`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_customer_payment`
--
ALTER TABLE `tb_customer_payment`
  MODIFY `customer_payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_customer_payment_schedule`
--
ALTER TABLE `tb_customer_payment_schedule`
  MODIFY `customer_payment_schedule_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_cut_raw`
--
ALTER TABLE `tb_cut_raw`
  MODIFY `cut_raw_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_employee`
--
ALTER TABLE `tb_employee`
  MODIFY `employee_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_employee_payment`
--
ALTER TABLE `tb_employee_payment`
  MODIFY `employee_payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_expence`
--
ALTER TABLE `tb_expence`
  MODIFY `expence_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_invoice`
--
ALTER TABLE `tb_invoice`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_item`
--
ALTER TABLE `tb_item`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `tb_purchase`
--
ALTER TABLE `tb_purchase`
  MODIFY `purchase_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tb_purchase_return`
--
ALTER TABLE `tb_purchase_return`
  MODIFY `purchase_return_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_sale`
--
ALTER TABLE `tb_sale`
  MODIFY `sale_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_sale_return`
--
ALTER TABLE `tb_sale_return`
  MODIFY `sale_return_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_stock`
--
ALTER TABLE `tb_stock`
  MODIFY `stock_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tb_supplier`
--
ALTER TABLE `tb_supplier`
  MODIFY `supplier_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_supplier_payment`
--
ALTER TABLE `tb_supplier_payment`
  MODIFY `supplier_payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_unit`
--
ALTER TABLE `tb_unit`
  MODIFY `unit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tb_vehicle`
--
ALTER TABLE `tb_vehicle`
  MODIFY `vehicle_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_vehicle_expence`
--
ALTER TABLE `tb_vehicle_expence`
  MODIFY `vehicle_expence_id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
