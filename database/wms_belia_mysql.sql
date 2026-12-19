-- WMS Belia Database Export (MySQL Compatible)
-- Generated: 2026-08-06 10:46:25

SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `activity_logs`;
CREATE TABLE `activity_logs` (`id` INT AUTO_INCREMENT PRIMARY KEY, `user_id` INT, `user_name` varchar, `action` varchar not null, `subject_type` varchar, `subject_id` INT, `description` varchar, `properties` text, `ip_address` varchar, `user_agent` varchar, `created_at` datetime, `updated_at` datetime, foreign key(`user_id`) references `users`(`id`) on delete set null);

INSERT INTO `activity_logs` (`id`, `user_id`, `user_name`, `action`, `subject_type`, `subject_id`, `description`, `properties`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
('1', '8', 'Lina Marlina', 'print', 'App\Models\PurchaseRequest', '7', 'Lina Marlina mencetak dokumen', NULL, '192.168.1.168', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-03 17:08:59', '2026-08-06 10:43:59'),
('2', '3', 'Budi Santoso', 'update', 'App\Models\PurchaseRequest', '14', 'Budi Santoso memperbarui data', NULL, '192.168.1.115', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-03 23:47:59', '2026-08-06 10:43:59'),
('3', '7', 'Maya Putri', 'create', 'App\Models\PurchaseRequest', '16', 'Maya Putri menambahkan data baru', NULL, '192.168.1.49', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-05 18:39:59', '2026-08-06 10:43:59'),
('4', '4', 'Siti Aminah', 'approve', 'App\Models\PurchaseRequest', '15', 'Siti Aminah menyetujui dokumen', NULL, '192.168.1.163', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-05 17:37:59', '2026-08-06 10:43:59'),
('5', '8', 'Lina Marlina', 'export', 'App\Models\RawMaterial', '3', 'Lina Marlina mengekspor laporan', NULL, '192.168.1.41', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-05 15:31:59', '2026-08-06 10:43:59'),
('6', '9', 'Joko Susilo', 'create', 'App\Models\RawMaterial', '6', 'Joko Susilo menambahkan data baru', NULL, '192.168.1.105', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-04 07:29:59', '2026-08-06 10:43:59'),
('7', '1', 'Administrator Sistem', 'update', 'App\Models\RawMaterial', '4', 'Administrator Sistem memperbarui data', NULL, '192.168.1.185', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-05 04:37:59', '2026-08-06 10:43:59'),
('8', '6', 'Rudi Hartono', 'reject', 'App\Models\Supplier', '13', 'Rudi Hartono menolak dokumen', NULL, '192.168.1.136', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-06 05:33:59', '2026-08-06 10:43:59'),
('9', '1', 'Administrator Sistem', 'reject', 'App\Models\GoodsReceipt', '19', 'Administrator Sistem menolak dokumen', NULL, '192.168.1.66', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-05 23:16:59', '2026-08-06 10:43:59'),
('10', '2', 'Dr. Hartono Wijaya', 'reject', 'App\Models\Supplier', '9', 'Dr. Hartono Wijaya menolak dokumen', NULL, '192.168.1.28', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-04 17:11:59', '2026-08-06 10:43:59'),
('11', '5', 'Agus Setiawan', 'approve', 'App\Models\GoodsReceipt', '15', 'Agus Setiawan menyetujui dokumen', NULL, '192.168.1.152', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-03 19:14:59', '2026-08-06 10:43:59'),
('12', '5', 'Agus Setiawan', 'create', 'App\Models\PurchaseRequest', '1', 'Agus Setiawan menambahkan data baru', NULL, '192.168.1.174', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-03 18:08:59', '2026-08-06 10:43:59'),
('13', '7', 'Maya Putri', 'update', 'App\Models\GoodsReceipt', '17', 'Maya Putri memperbarui data', NULL, '192.168.1.32', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-03 09:46:59', '2026-08-06 10:43:59'),
('14', '8', 'Lina Marlina', 'update', 'App\Models\PurchaseRequest', '3', 'Lina Marlina memperbarui data', NULL, '192.168.1.93', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-06 08:47:59', '2026-08-06 10:43:59'),
('15', '2', 'Dr. Hartono Wijaya', 'reject', 'App\Models\Supplier', '11', 'Dr. Hartono Wijaya menolak dokumen', NULL, '192.168.1.127', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-04 05:30:59', '2026-08-06 10:43:59'),
('16', '8', 'Lina Marlina', 'approve', 'App\Models\RawMaterial', '9', 'Lina Marlina menyetujui dokumen', NULL, '192.168.1.155', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-03 21:32:59', '2026-08-06 10:43:59'),
('17', '8', 'Lina Marlina', 'export', 'App\Models\PurchaseRequest', '18', 'Lina Marlina mengekspor laporan', NULL, '192.168.1.129', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-04 06:59:59', '2026-08-06 10:43:59'),
('18', '5', 'Agus Setiawan', 'create', 'App\Models\Supplier', '9', 'Agus Setiawan menambahkan data baru', NULL, '192.168.1.19', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-04 11:14:59', '2026-08-06 10:43:59'),
('19', '1', 'Administrator Sistem', 'print', 'App\Models\PurchaseRequest', '15', 'Administrator Sistem mencetak dokumen', NULL, '192.168.1.36', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-05 17:56:59', '2026-08-06 10:43:59'),
('20', '2', 'Dr. Hartono Wijaya', 'login', 'App\Models\RawMaterial', '4', 'Dr. Hartono Wijaya masuk ke sistem', NULL, '192.168.1.131', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-05 23:12:59', '2026-08-06 10:43:59'),
('21', '7', 'Maya Putri', 'reject', 'App\Models\PurchaseRequest', '20', 'Maya Putri menolak dokumen', NULL, '192.168.1.32', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-04 02:33:59', '2026-08-06 10:43:59'),
('22', '8', 'Lina Marlina', 'approve', 'App\Models\GoodsReceipt', '3', 'Lina Marlina menyetujui dokumen', NULL, '192.168.1.102', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-04 22:08:59', '2026-08-06 10:43:59'),
('23', '8', 'Lina Marlina', 'export', 'App\Models\RawMaterial', '16', 'Lina Marlina mengekspor laporan', NULL, '192.168.1.27', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-03 10:46:59', '2026-08-06 10:43:59'),
('24', '9', 'Joko Susilo', 'print', 'App\Models\RawMaterial', '1', 'Joko Susilo mencetak dokumen', NULL, '192.168.1.125', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-06 08:20:59', '2026-08-06 10:43:59'),
('25', '5', 'Agus Setiawan', 'update', 'App\Models\RawMaterial', '5', 'Agus Setiawan memperbarui data', NULL, '192.168.1.145', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-06 06:46:59', '2026-08-06 10:43:59'),
('26', '2', 'Dr. Hartono Wijaya', 'reject', 'App\Models\Supplier', '6', 'Dr. Hartono Wijaya menolak dokumen', NULL, '192.168.1.179', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-03 18:26:59', '2026-08-06 10:43:59'),
('27', '6', 'Rudi Hartono', 'print', 'App\Models\Supplier', '20', 'Rudi Hartono mencetak dokumen', NULL, '192.168.1.98', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-05 05:08:59', '2026-08-06 10:43:59'),
('28', '5', 'Agus Setiawan', 'reject', 'App\Models\Supplier', '3', 'Agus Setiawan menolak dokumen', NULL, '192.168.1.156', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-04 11:06:59', '2026-08-06 10:43:59'),
('29', '5', 'Agus Setiawan', 'approve', 'App\Models\PurchaseRequest', '6', 'Agus Setiawan menyetujui dokumen', NULL, '192.168.1.79', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-06 01:55:59', '2026-08-06 10:43:59'),
('30', '2', 'Dr. Hartono Wijaya', 'login', 'App\Models\PurchaseRequest', '2', 'Dr. Hartono Wijaya masuk ke sistem', NULL, '192.168.1.118', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-05 23:21:59', '2026-08-06 10:43:59'),
('31', '7', 'Maya Putri', 'print', 'App\Models\PurchaseRequest', '16', 'Maya Putri mencetak dokumen', NULL, '192.168.1.28', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-05 03:15:59', '2026-08-06 10:43:59'),
('32', '2', 'Dr. Hartono Wijaya', 'approve', 'App\Models\GoodsReceipt', '20', 'Dr. Hartono Wijaya menyetujui dokumen', NULL, '192.168.1.34', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-05 00:34:59', '2026-08-06 10:43:59'),
('33', '6', 'Rudi Hartono', 'export', 'App\Models\GoodsReceipt', '8', 'Rudi Hartono mengekspor laporan', NULL, '192.168.1.142', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-04 21:43:59', '2026-08-06 10:43:59'),
('34', '8', 'Lina Marlina', 'export', 'App\Models\Supplier', '10', 'Lina Marlina mengekspor laporan', NULL, '192.168.1.93', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-05 11:27:59', '2026-08-06 10:43:59'),
('35', '9', 'Joko Susilo', 'reject', 'App\Models\RawMaterial', '13', 'Joko Susilo menolak dokumen', NULL, '192.168.1.29', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-03 12:09:59', '2026-08-06 10:43:59'),
('36', '4', 'Siti Aminah', 'create', 'App\Models\Supplier', '6', 'Siti Aminah menambahkan data baru', NULL, '192.168.1.112', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-04 22:52:59', '2026-08-06 10:43:59'),
('37', '7', 'Maya Putri', 'create', 'App\Models\GoodsReceipt', '5', 'Maya Putri menambahkan data baru', NULL, '192.168.1.140', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-04 13:21:59', '2026-08-06 10:43:59'),
('38', '1', 'Administrator Sistem', 'login', 'App\Models\PurchaseRequest', '18', 'Administrator Sistem masuk ke sistem', NULL, '192.168.1.67', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-04 15:47:59', '2026-08-06 10:43:59'),
('39', '9', 'Joko Susilo', 'create', 'App\Models\GoodsReceipt', '5', 'Joko Susilo menambahkan data baru', NULL, '192.168.1.124', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-04 16:29:59', '2026-08-06 10:43:59'),
('40', '1', 'Administrator Sistem', 'create', 'App\Models\RawMaterial', '2', 'Administrator Sistem menambahkan data baru', NULL, '192.168.1.180', 'Mozilla/5.0 (Windows NT 10.0)', '2026-08-04 11:09:59', '2026-08-06 10:43:59');

DROP TABLE IF EXISTS `app_notifications`;
CREATE TABLE `app_notifications` (`id` INT AUTO_INCREMENT PRIMARY KEY, `user_id` INT, `type` varchar not null, `category` varchar not null, `title` varchar not null, `message` text not null, `link` varchar, `is_read` tinyint(1) not null default '0', `read_at` datetime, `created_at` datetime, `updated_at` datetime, foreign key(`user_id`) references `users`(`id`) on delete set null);

INSERT INTO `app_notifications` (`id`, `user_id`, `type`, `category`, `title`, `message`, `link`, `is_read`, `read_at`, `created_at`, `updated_at`) VALUES
('1', '1', 'approval', 'approval', 'Persetujuan Menunggu', 'Ada 3 dokumen Purchase Request menunggu persetujuan Anda.', '/dashboard', '0', NULL, '2026-08-06 06:43:59', '2026-08-06 10:43:59'),
('2', '1', 'stock', 'stock', 'Stok Menipis', 'Stok Vitamin E Acetate berada di bawah titik pemesanan ulang.', '/dashboard', '1', NULL, '2026-08-05 01:43:59', '2026-08-06 10:43:59'),
('3', '1', 'warning', 'gr', 'Penerimaan Baru', 'Goods Receipt GR-2026001 membutuhkan inspeksi QC.', '/dashboard', '0', NULL, '2026-08-04 18:43:59', '2026-08-06 10:43:59'),
('4', '1', 'info', 'system', 'Pemeliharaan Terjadwal', 'Sistem akan menjalani backup otomatis malam ini pukul 23:00.', '/dashboard', '0', NULL, '2026-08-04 23:43:59', '2026-08-06 10:43:59'),
('5', '1', 'danger', 'stock', 'Material Kedaluwarsa', 'Ditemukan batch material yang akan kedaluwarsa dalam 30 hari.', '/dashboard', '1', NULL, '2026-08-04 06:43:59', '2026-08-06 10:43:59'),
('6', '2', 'approval', 'approval', 'Persetujuan Menunggu', 'Ada 3 dokumen Purchase Request menunggu persetujuan Anda.', '/dashboard', '0', NULL, '2026-08-05 10:43:59', '2026-08-06 10:43:59'),
('7', '2', 'stock', 'stock', 'Stok Menipis', 'Stok Vitamin E Acetate berada di bawah titik pemesanan ulang.', '/dashboard', '0', NULL, '2026-08-06 07:43:59', '2026-08-06 10:43:59'),
('8', '2', 'warning', 'gr', 'Penerimaan Baru', 'Goods Receipt GR-2026001 membutuhkan inspeksi QC.', '/dashboard', '1', NULL, '2026-08-06 03:43:59', '2026-08-06 10:43:59'),
('9', '2', 'info', 'system', 'Pemeliharaan Terjadwal', 'Sistem akan menjalani backup otomatis malam ini pukul 23:00.', '/dashboard', '0', NULL, '2026-08-05 03:43:59', '2026-08-06 10:43:59'),
('10', '2', 'danger', 'stock', 'Material Kedaluwarsa', 'Ditemukan batch material yang akan kedaluwarsa dalam 30 hari.', '/dashboard', '1', NULL, '2026-08-03 11:43:59', '2026-08-06 10:43:59'),
('11', '3', 'approval', 'approval', 'Persetujuan Menunggu', 'Ada 3 dokumen Purchase Request menunggu persetujuan Anda.', '/dashboard', '1', NULL, '2026-08-06 04:43:59', '2026-08-06 10:43:59'),
('12', '3', 'stock', 'stock', 'Stok Menipis', 'Stok Vitamin E Acetate berada di bawah titik pemesanan ulang.', '/dashboard', '0', NULL, '2026-08-03 13:43:59', '2026-08-06 10:43:59'),
('13', '3', 'warning', 'gr', 'Penerimaan Baru', 'Goods Receipt GR-2026001 membutuhkan inspeksi QC.', '/dashboard', '1', NULL, '2026-08-04 21:43:59', '2026-08-06 10:43:59'),
('14', '3', 'info', 'system', 'Pemeliharaan Terjadwal', 'Sistem akan menjalani backup otomatis malam ini pukul 23:00.', '/dashboard', '1', NULL, '2026-08-04 20:43:59', '2026-08-06 10:43:59'),
('15', '3', 'danger', 'stock', 'Material Kedaluwarsa', 'Ditemukan batch material yang akan kedaluwarsa dalam 30 hari.', '/dashboard', '0', NULL, '2026-08-03 12:43:59', '2026-08-06 10:43:59'),
('16', '4', 'approval', 'approval', 'Persetujuan Menunggu', 'Ada 3 dokumen Purchase Request menunggu persetujuan Anda.', '/dashboard', '1', NULL, '2026-08-04 01:43:59', '2026-08-06 10:43:59'),
('17', '4', 'stock', 'stock', 'Stok Menipis', 'Stok Vitamin E Acetate berada di bawah titik pemesanan ulang.', '/dashboard', '0', NULL, '2026-08-05 20:43:59', '2026-08-06 10:43:59'),
('18', '4', 'warning', 'gr', 'Penerimaan Baru', 'Goods Receipt GR-2026001 membutuhkan inspeksi QC.', '/dashboard', '0', NULL, '2026-08-05 06:43:59', '2026-08-06 10:43:59'),
('19', '4', 'info', 'system', 'Pemeliharaan Terjadwal', 'Sistem akan menjalani backup otomatis malam ini pukul 23:00.', '/dashboard', '1', NULL, '2026-08-04 03:43:59', '2026-08-06 10:43:59'),
('20', '4', 'danger', 'stock', 'Material Kedaluwarsa', 'Ditemukan batch material yang akan kedaluwarsa dalam 30 hari.', '/dashboard', '1', NULL, '2026-08-05 03:43:59', '2026-08-06 10:43:59'),
('21', '5', 'approval', 'approval', 'Persetujuan Menunggu', 'Ada 3 dokumen Purchase Request menunggu persetujuan Anda.', '/dashboard', '0', NULL, '2026-08-04 13:43:59', '2026-08-06 10:43:59'),
('22', '5', 'stock', 'stock', 'Stok Menipis', 'Stok Vitamin E Acetate berada di bawah titik pemesanan ulang.', '/dashboard', '1', NULL, '2026-08-04 02:43:59', '2026-08-06 10:43:59'),
('23', '5', 'warning', 'gr', 'Penerimaan Baru', 'Goods Receipt GR-2026001 membutuhkan inspeksi QC.', '/dashboard', '1', NULL, '2026-08-05 19:43:59', '2026-08-06 10:43:59'),
('24', '5', 'info', 'system', 'Pemeliharaan Terjadwal', 'Sistem akan menjalani backup otomatis malam ini pukul 23:00.', '/dashboard', '1', NULL, '2026-08-04 04:43:59', '2026-08-06 10:43:59'),
('25', '5', 'danger', 'stock', 'Material Kedaluwarsa', 'Ditemukan batch material yang akan kedaluwarsa dalam 30 hari.', '/dashboard', '1', NULL, '2026-08-03 22:43:59', '2026-08-06 10:43:59'),
('26', '6', 'approval', 'approval', 'Persetujuan Menunggu', 'Ada 3 dokumen Purchase Request menunggu persetujuan Anda.', '/dashboard', '0', NULL, '2026-08-05 01:43:59', '2026-08-06 10:43:59'),
('27', '6', 'stock', 'stock', 'Stok Menipis', 'Stok Vitamin E Acetate berada di bawah titik pemesanan ulang.', '/dashboard', '1', NULL, '2026-08-04 23:43:59', '2026-08-06 10:43:59'),
('28', '6', 'warning', 'gr', 'Penerimaan Baru', 'Goods Receipt GR-2026001 membutuhkan inspeksi QC.', '/dashboard', '1', NULL, '2026-08-04 22:43:59', '2026-08-06 10:43:59'),
('29', '6', 'info', 'system', 'Pemeliharaan Terjadwal', 'Sistem akan menjalani backup otomatis malam ini pukul 23:00.', '/dashboard', '0', NULL, '2026-08-06 09:43:59', '2026-08-06 10:43:59'),
('30', '6', 'danger', 'stock', 'Material Kedaluwarsa', 'Ditemukan batch material yang akan kedaluwarsa dalam 30 hari.', '/dashboard', '1', NULL, '2026-08-05 15:43:59', '2026-08-06 10:43:59'),
('31', '7', 'approval', 'approval', 'Persetujuan Menunggu', 'Ada 3 dokumen Purchase Request menunggu persetujuan Anda.', '/dashboard', '0', NULL, '2026-08-06 04:43:59', '2026-08-06 10:43:59'),
('32', '7', 'stock', 'stock', 'Stok Menipis', 'Stok Vitamin E Acetate berada di bawah titik pemesanan ulang.', '/dashboard', '0', NULL, '2026-08-05 14:43:59', '2026-08-06 10:43:59'),
('33', '7', 'warning', 'gr', 'Penerimaan Baru', 'Goods Receipt GR-2026001 membutuhkan inspeksi QC.', '/dashboard', '0', NULL, '2026-08-03 21:43:59', '2026-08-06 10:43:59'),
('34', '7', 'info', 'system', 'Pemeliharaan Terjadwal', 'Sistem akan menjalani backup otomatis malam ini pukul 23:00.', '/dashboard', '0', NULL, '2026-08-04 00:43:59', '2026-08-06 10:43:59'),
('35', '7', 'danger', 'stock', 'Material Kedaluwarsa', 'Ditemukan batch material yang akan kedaluwarsa dalam 30 hari.', '/dashboard', '0', NULL, '2026-08-05 09:43:59', '2026-08-06 10:43:59'),
('36', '8', 'approval', 'approval', 'Persetujuan Menunggu', 'Ada 3 dokumen Purchase Request menunggu persetujuan Anda.', '/dashboard', '1', NULL, '2026-08-04 17:43:59', '2026-08-06 10:43:59'),
('37', '8', 'stock', 'stock', 'Stok Menipis', 'Stok Vitamin E Acetate berada di bawah titik pemesanan ulang.', '/dashboard', '0', NULL, '2026-08-05 13:43:59', '2026-08-06 10:43:59'),
('38', '8', 'warning', 'gr', 'Penerimaan Baru', 'Goods Receipt GR-2026001 membutuhkan inspeksi QC.', '/dashboard', '1', NULL, '2026-08-04 02:43:59', '2026-08-06 10:43:59'),
('39', '8', 'info', 'system', 'Pemeliharaan Terjadwal', 'Sistem akan menjalani backup otomatis malam ini pukul 23:00.', '/dashboard', '1', NULL, '2026-08-05 11:43:59', '2026-08-06 10:43:59'),
('40', '8', 'danger', 'stock', 'Material Kedaluwarsa', 'Ditemukan batch material yang akan kedaluwarsa dalam 30 hari.', '/dashboard', '0', NULL, '2026-08-03 16:43:59', '2026-08-06 10:43:59'),
('41', '9', 'approval', 'approval', 'Persetujuan Menunggu', 'Ada 3 dokumen Purchase Request menunggu persetujuan Anda.', '/dashboard', '1', NULL, '2026-08-03 16:43:59', '2026-08-06 10:43:59'),
('42', '9', 'stock', 'stock', 'Stok Menipis', 'Stok Vitamin E Acetate berada di bawah titik pemesanan ulang.', '/dashboard', '1', NULL, '2026-08-03 17:43:59', '2026-08-06 10:43:59'),
('43', '9', 'warning', 'gr', 'Penerimaan Baru', 'Goods Receipt GR-2026001 membutuhkan inspeksi QC.', '/dashboard', '0', NULL, '2026-08-05 05:43:59', '2026-08-06 10:43:59'),
('44', '9', 'info', 'system', 'Pemeliharaan Terjadwal', 'Sistem akan menjalani backup otomatis malam ini pukul 23:00.', '/dashboard', '1', NULL, '2026-08-04 12:43:59', '2026-08-06 10:43:59'),
('45', '9', 'danger', 'stock', 'Material Kedaluwarsa', 'Ditemukan batch material yang akan kedaluwarsa dalam 30 hari.', '/dashboard', '0', NULL, '2026-08-04 10:43:59', '2026-08-06 10:43:59');

DROP TABLE IF EXISTS `approval_steps`;
CREATE TABLE `approval_steps` (`id` INT AUTO_INCREMENT PRIMARY KEY, `approval_id` INT NOT NULL, `step` INT NOT NULL, `role_name` varchar not null, `label` varchar, `approver_id` INT, `action` varchar check (`action` in ('pending', 'approved', 'rejected', 'revision')) not null default 'pending', `comment` text, `ip_address` varchar, `user_agent` varchar, `acted_at` datetime, `created_at` datetime, `updated_at` datetime, foreign key(`approval_id`) references `approvals`(`id`) on delete cascade, foreign key(`approver_id`) references `users`(`id`) on delete set null);

INSERT INTO `approval_steps` (`id`, `approval_id`, `step`, `role_name`, `label`, `approver_id`, `action`, `comment`, `ip_address`, `user_agent`, `acted_at`, `created_at`, `updated_at`) VALUES
('1', '1', '0', 'supervisor', 'Supervisor Gudang', NULL, 'approved', NULL, NULL, NULL, '2026-08-04 13:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('2', '1', '1', 'manager', 'Manager Gudang', NULL, 'approved', NULL, NULL, NULL, '2026-08-06 06:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('3', '1', '2', 'direktur', 'Direktur Operasional', NULL, 'approved', NULL, NULL, NULL, '2026-08-04 20:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('4', '2', '0', 'supervisor', 'Supervisor Gudang', NULL, 'approved', NULL, NULL, NULL, '2026-08-04 13:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('5', '2', '1', 'manager', 'Manager Gudang', NULL, 'approved', NULL, NULL, NULL, '2026-08-06 01:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('6', '2', '2', 'direktur', 'Direktur Operasional', NULL, 'approved', NULL, NULL, NULL, '2026-08-05 01:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('7', '3', '0', 'supervisor', 'Supervisor Gudang', NULL, 'approved', NULL, NULL, NULL, '2026-08-06 02:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('8', '3', '1', 'manager', 'Manager Gudang', NULL, 'approved', NULL, NULL, NULL, '2026-08-05 15:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('9', '3', '2', 'direktur', 'Direktur Operasional', NULL, 'approved', NULL, NULL, NULL, '2026-08-05 02:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('10', '4', '0', 'supervisor', 'Supervisor Gudang', NULL, 'approved', NULL, NULL, NULL, '2026-08-05 17:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('11', '4', '1', 'manager', 'Manager Gudang', NULL, 'pending', NULL, NULL, NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('12', '4', '2', 'direktur', 'Direktur Operasional', NULL, 'pending', NULL, NULL, NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('13', '5', '0', 'supervisor', 'Supervisor Gudang', NULL, 'approved', NULL, NULL, NULL, '2026-08-05 02:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('14', '5', '1', 'manager', 'Manager Gudang', NULL, 'approved', NULL, NULL, NULL, '2026-08-05 21:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('15', '5', '2', 'direktur', 'Direktur Operasional', NULL, 'approved', NULL, NULL, NULL, '2026-08-06 02:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('16', '6', '0', 'supervisor', 'Supervisor Gudang', NULL, 'approved', NULL, NULL, NULL, '2026-08-05 17:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('17', '6', '1', 'manager', 'Manager Gudang', NULL, 'pending', NULL, NULL, NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('18', '6', '2', 'direktur', 'Direktur Operasional', NULL, 'pending', NULL, NULL, NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('19', '7', '0', 'supervisor', 'Supervisor Gudang', NULL, 'approved', NULL, NULL, NULL, '2026-08-05 12:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('20', '7', '1', 'manager', 'Manager Gudang', NULL, 'pending', NULL, NULL, NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('21', '7', '2', 'direktur', 'Direktur Operasional', NULL, 'pending', NULL, NULL, NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('22', '8', '0', 'supervisor', 'Supervisor Gudang', NULL, 'approved', NULL, NULL, NULL, '2026-08-05 19:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('23', '8', '1', 'manager', 'Manager Gudang', NULL, 'approved', NULL, NULL, NULL, '2026-08-05 10:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('24', '8', '2', 'direktur', 'Direktur Operasional', NULL, 'approved', NULL, NULL, NULL, '2026-08-04 21:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('25', '9', '0', 'supervisor', 'Supervisor Gudang', NULL, 'approved', NULL, NULL, NULL, '2026-08-05 04:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('26', '9', '1', 'manager', 'Manager Gudang', NULL, 'pending', NULL, NULL, NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('27', '9', '2', 'direktur', 'Direktur Operasional', NULL, 'pending', NULL, NULL, NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('28', '10', '0', 'supervisor', 'Supervisor Gudang', NULL, 'approved', NULL, NULL, NULL, '2026-08-05 06:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('29', '10', '1', 'manager', 'Manager Gudang', NULL, 'approved', NULL, NULL, NULL, '2026-08-05 00:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('30', '10', '2', 'direktur', 'Direktur Operasional', NULL, 'approved', NULL, NULL, NULL, '2026-08-05 15:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('31', '11', '0', 'supervisor', 'Supervisor Gudang', NULL, 'approved', NULL, NULL, NULL, '2026-08-05 07:43:59', '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('32', '11', '1', 'manager', 'Manager Gudang', NULL, 'approved', NULL, NULL, NULL, '2026-08-05 06:43:59', '2026-08-06 10:43:59', '2026-08-06 10:43:59');

DROP TABLE IF EXISTS `approvals`;
CREATE TABLE `approvals` (`id` INT AUTO_INCREMENT PRIMARY KEY, `approvable_type` varchar not null, `approvable_id` INT NOT NULL, `document_no` varchar, `title` varchar, `priority` varchar not null default 'sedang', `requested_by` INT NOT NULL, `current_step` INT NOT NULL default '0', `total_steps` INT NOT NULL default '3', `status` varchar not null default 'pending', `finalized_at` datetime, `created_at` datetime, `updated_at` datetime, foreign key(`requested_by`) references `users`(`id`) on delete cascade);

INSERT INTO `approvals` (`id`, `approvable_type`, `approvable_id`, `document_no`, `title`, `priority`, `requested_by`, `current_step`, `total_steps`, `status`, `finalized_at`, `created_at`, `updated_at`) VALUES
('1', 'App\Models\PurchaseRequest', '1', 'PR-202608-0001', 'Permintaan Pembelian #PR-202608-0001', 'sedang', '5', '3', '3', 'approved', '2026-08-06 10:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('2', 'App\Models\PurchaseRequest', '2', 'PR-202608-0002', 'Permintaan Pembelian #PR-202608-0002', 'rendah', '5', '3', '3', 'approved', '2026-08-06 10:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('3', 'App\Models\PurchaseRequest', '3', 'PR-202608-0003', 'Permintaan Pembelian #PR-202608-0003', 'urgent', '5', '3', '3', 'approved', '2026-08-06 10:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('4', 'App\Models\PurchaseRequest', '4', 'PR-202608-0004', 'Permintaan Pembelian #PR-202608-0004', 'urgent', '5', '1', '3', 'pending', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('5', 'App\Models\PurchaseRequest', '5', 'PR-202608-0005', 'Permintaan Pembelian #PR-202608-0005', 'sedang', '5', '3', '3', 'approved', '2026-08-06 10:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('6', 'App\Models\PurchaseRequest', '6', 'PR-202608-0006', 'Permintaan Pembelian #PR-202608-0006', 'sedang', '5', '1', '3', 'rejected', '2026-08-06 10:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('7', 'App\Models\PurchaseRequest', '7', 'PR-202608-0007', 'Permintaan Pembelian #PR-202608-0007', 'sedang', '5', '1', '3', 'pending', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('8', 'App\Models\PurchaseRequest', '8', 'PR-202608-0008', 'Permintaan Pembelian #PR-202608-0008', 'tinggi', '5', '3', '3', 'approved', '2026-08-06 10:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('9', 'App\Models\PurchaseRequest', '9', 'PR-202608-0009', 'Permintaan Pembelian #PR-202608-0009', 'tinggi', '5', '1', '3', 'pending', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('10', 'App\Models\PurchaseRequest', '10', 'PR-202608-0010', 'Permintaan Pembelian #PR-202608-0010', 'tinggi', '5', '3', '3', 'approved', '2026-08-06 10:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('11', 'App\Models\GoodsIssue', '3', 'GI-202608-0003', 'Pengeluaran Barang #GI-202608-0003', 'sedang', '5', '2', '2', 'approved', '2026-08-06 10:43:59', '2026-08-06 10:43:59', '2026-08-06 10:43:59');

DROP TABLE IF EXISTS `batches`;
CREATE TABLE `batches` (`id` INT AUTO_INCREMENT PRIMARY KEY, `raw_material_id` INT NOT NULL, `batch_number` varchar not null, `supplier_id` INT, `reference_no` varchar, `manufactured_at` date, `expired_at` date, `status` varchar not null default 'aktif', `deleted_at` datetime, `created_at` datetime, `updated_at` datetime, foreign key(`raw_material_id`) references `raw_materials`(`id`) on delete cascade, foreign key(`supplier_id`) references `suppliers`(`id`) on delete set null);

INSERT INTO `batches` (`id`, `raw_material_id`, `batch_number`, `supplier_id`, `reference_no`, `manufactured_at`, `expired_at`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
('1', '1', 'RM-00001-B1-26', '1', 'INIT-1', '2026-06-06 10:43:56', '2026-12-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('2', '1', 'RM-00001-B2-26', '1', 'INIT-2', '2026-02-06 10:43:56', '2027-05-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('3', '2', 'RM-00002-B1-26', '3', 'INIT-1', '2025-12-06 10:43:56', '2027-04-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('4', '2', 'RM-00002-B2-26', '3', 'INIT-2', '2025-12-06 10:43:56', '2028-01-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('5', '3', 'RM-00003-B1-26', '3', 'INIT-1', '2026-05-06 10:43:56', '2026-06-06 00:00:00', 'expired', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('6', '3', 'RM-00003-B2-26', '3', 'INIT-2', '2025-11-06 10:43:56', '2027-07-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('7', '4', 'RM-00004-B1-26', '1', 'INIT-1', '2025-10-06 10:43:56', '2027-12-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('8', '4', 'RM-00004-B2-26', '1', 'INIT-2', '2026-04-06 10:43:56', '2026-11-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('9', '5', 'RM-00005-B1-26', '2', 'INIT-1', '2026-02-06 10:43:56', '2027-12-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('10', '5', 'RM-00005-B2-26', '2', 'INIT-2', '2026-01-06 10:43:56', '2026-11-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('11', '6', 'RM-00006-B1-26', '2', 'INIT-1', '2026-06-06 10:43:56', '2027-01-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('12', '6', 'RM-00006-B2-26', '2', 'INIT-2', '2025-11-06 10:43:56', '2028-02-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('13', '7', 'RM-00007-B1-26', '3', 'INIT-1', '2026-05-06 10:43:56', '2027-02-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('14', '7', 'RM-00007-B2-26', '3', 'INIT-2', '2026-04-06 10:43:56', '2026-10-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('15', '8', 'RM-00008-B1-26', '7', 'INIT-1', '2025-10-06 10:43:56', '2026-07-06 00:00:00', 'expired', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('16', '8', 'RM-00008-B2-26', '7', 'INIT-2', '2026-05-06 10:43:56', '2027-08-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('17', '9', 'RM-00009-B1-26', '5', 'INIT-1', '2026-03-06 10:43:56', '2026-11-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('18', '9', 'RM-00009-B2-26', '5', 'INIT-2', '2026-05-06 10:43:56', '2027-02-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('19', '10', 'RM-00010-B1-26', '3', 'INIT-1', '2025-12-06 10:43:56', '2027-10-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('20', '10', 'RM-00010-B2-26', '3', 'INIT-2', '2026-04-06 10:43:56', '2027-06-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('21', '11', 'RM-00011-B1-26', '7', 'INIT-1', '2025-10-06 10:43:56', '2026-12-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('22', '11', 'RM-00011-B2-26', '7', 'INIT-2', '2025-10-06 10:43:56', '2027-12-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('23', '12', 'RM-00012-B1-26', '4', 'INIT-1', '2026-06-06 10:43:56', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('24', '13', 'RM-00013-B1-26', '8', 'INIT-1', '2026-02-06 10:43:56', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('25', '14', 'RM-00014-B1-26', '4', 'INIT-1', '2025-12-06 10:43:56', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('26', '15', 'RM-00015-B1-26', '6', 'INIT-1', '2026-02-06 10:43:56', '2027-10-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('27', '15', 'RM-00015-B2-26', '6', 'INIT-2', '2025-10-06 10:43:56', '2027-10-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('28', '16', 'RM-00016-B1-26', '1', 'INIT-1', '2026-06-06 10:43:56', '2027-09-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('29', '16', 'RM-00016-B2-26', '1', 'INIT-2', '2026-01-06 10:43:56', '2026-08-06 00:00:00', 'expired', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('30', '17', 'RM-00017-B1-26', '1', 'INIT-1', '2025-12-06 10:43:56', '2027-08-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('31', '17', 'RM-00017-B2-26', '1', 'INIT-2', '2026-03-06 10:43:56', '2027-11-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('32', '18', 'RM-00018-B1-26', '6', 'INIT-1', '2026-03-06 10:43:56', '2027-12-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('33', '18', 'RM-00018-B2-26', '6', 'INIT-2', '2026-04-06 10:43:56', '2027-10-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('34', '19', 'RM-00019-B1-26', '3', 'INIT-1', '2025-10-06 10:43:56', '2026-07-06 00:00:00', 'expired', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('35', '19', 'RM-00019-B2-26', '3', 'INIT-2', '2025-12-06 10:43:56', '2027-05-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('36', '20', 'RM-00020-B1-26', '3', 'INIT-1', '2026-02-06 10:43:56', '2027-08-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('37', '20', 'RM-00020-B2-26', '3', 'INIT-2', '2026-04-06 10:43:56', '2026-09-06 00:00:00', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56');

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (`key` varchar not null, `value` text not null, `expiration` INT NOT NULL, primary key (`key`));

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (`key` varchar not null, `owner` varchar not null, `expiration` INT NOT NULL, primary key (`key`));

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (`id` INT AUTO_INCREMENT PRIMARY KEY, `code` varchar not null, `name` varchar not null, `description` varchar, `is_active` tinyint(1) not null default '1', `deleted_at` datetime, `created_at` datetime, `updated_at` datetime);

INSERT INTO `categories` (`id`, `code`, `name`, `description`, `is_active`, `deleted_at`, `created_at`, `updated_at`) VALUES
('1', 'KIMIA', 'Bahan Kimia', NULL, '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('2', 'NABATI', 'Bahan Nabati', NULL, '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('3', 'AKTIF', 'Bahan Aktif', NULL, '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('4', 'KEMASAN', 'Kemasan', NULL, '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('5', 'ADITIF', 'Aditif & Pewangi', NULL, '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('6', 'PELARUT', 'Pelarut', NULL, '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56');

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (`id` INT AUTO_INCREMENT PRIMARY KEY, `uuid` varchar not null, `connection` text not null, `queue` text not null, `payload` text not null, `exception` text not null, `failed_at` datetime not null default CURRENT_TIMESTAMP);

DROP TABLE IF EXISTS `goods_issue_items`;
CREATE TABLE `goods_issue_items` (`id` INT AUTO_INCREMENT PRIMARY KEY, `goods_issue_id` INT NOT NULL, `raw_material_id` INT NOT NULL, `batch_id` INT, `unit_id` INT, `quantity` numeric not null, `unit_price` numeric not null default '0', `note` text, `created_at` datetime, `updated_at` datetime, foreign key(`goods_issue_id`) references `goods_issues`(`id`) on delete cascade, foreign key(`raw_material_id`) references `raw_materials`(`id`) on delete cascade, foreign key(`batch_id`) references `batches`(`id`) on delete set null, foreign key(`unit_id`) references `units`(`id`) on delete set null);

INSERT INTO `goods_issue_items` (`id`, `goods_issue_id`, `raw_material_id`, `batch_id`, `unit_id`, `quantity`, `unit_price`, `note`, `created_at`, `updated_at`) VALUES
('1', '1', '10', NULL, '1', '34', '28000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('2', '1', '13', NULL, '5', '34', '2200', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('3', '1', '19', NULL, '1', '47', '78000', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('4', '2', '4', NULL, '1', '27', '120000', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('5', '2', '7', NULL, '3', '10', '18000', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('6', '2', '17', NULL, '1', '49', '1250000', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('7', '3', '3', NULL, '1', '18', '45000', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('8', '3', '14', NULL, '5', '23', '350', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('9', '3', '16', NULL, '1', '26', '480000', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('10', '3', '19', NULL, '1', '8', '78000', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('11', '4', '1', NULL, '1', '20', '285000', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('12', '4', '4', NULL, '1', '33', '120000', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('13', '4', '5', NULL, '3', '10', '95000', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('14', '5', '4', NULL, '1', '15', '120000', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('15', '5', '5', NULL, '3', '40', '95000', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('16', '5', '16', NULL, '1', '11', '480000', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('17', '6', '12', NULL, '5', '27', '1500', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('18', '6', '13', NULL, '5', '43', '2200', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59');

DROP TABLE IF EXISTS `goods_issues`;
CREATE TABLE `goods_issues` (`id` INT AUTO_INCREMENT PRIMARY KEY, `gi_number` varchar not null, `warehouse_id` INT NOT NULL, `issued_by` INT NOT NULL, `purpose` varchar, `destination` varchar, `reference_no` varchar, `issued_date` date not null, `notes` text, `status` varchar not null default 'draft', `approved_at` datetime, `deleted_at` datetime, `created_at` datetime, `updated_at` datetime, foreign key(`warehouse_id`) references `warehouses`(`id`) on delete cascade, foreign key(`issued_by`) references `users`(`id`) on delete cascade);

INSERT INTO `goods_issues` (`id`, `gi_number`, `warehouse_id`, `issued_by`, `purpose`, `destination`, `reference_no`, `issued_date`, `notes`, `status`, `approved_at`, `deleted_at`, `created_at`, `updated_at`) VALUES
('1', 'GI-202608-0001', '1', '5', 'produksi', 'Gudang Produksi — Line Filling 1', 'WO-710', '2026-07-27 10:43:58', 'Pengeluaran untuk produksi batch hari ini.', 'released', NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('2', 'GI-202608-0002', '1', '5', 'produksi', 'Gudang Produksi — Line Filling 1', 'WO-912', '2026-07-27 10:43:59', 'Pengeluaran untuk produksi batch hari ini.', 'released', NULL, NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('3', 'GI-202608-0003', '1', '5', 'produksi', 'Gudang Produksi — Line Filling 1', 'WO-717', '2026-07-26 10:43:59', 'Pengeluaran untuk produksi batch hari ini.', 'approved', NULL, NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('4', 'GI-202608-0004', '1', '5', 'produksi', 'Gudang Produksi — Line Filling 1', 'WO-779', '2026-08-06 10:43:59', 'Pengeluaran untuk produksi batch hari ini.', 'released', NULL, NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('5', 'GI-202608-0005', '1', '5', 'produksi', 'Gudang Produksi — Line Filling 1', 'WO-337', '2026-08-06 10:43:59', 'Pengeluaran untuk produksi batch hari ini.', 'released', NULL, NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('6', 'GI-202608-0006', '1', '5', 'produksi', 'Gudang Produksi — Line Filling 1', 'WO-796', '2026-08-04 10:43:59', 'Pengeluaran untuk produksi batch hari ini.', 'released', NULL, NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59');

DROP TABLE IF EXISTS `goods_receipt_items`;
CREATE TABLE `goods_receipt_items` (`id` INT AUTO_INCREMENT PRIMARY KEY, `goods_receipt_id` INT NOT NULL, `raw_material_id` INT NOT NULL, `unit_id` INT, `rack_id` INT, `batch_number` varchar, `expired_at` date, `quantity` numeric not null, `unit_price` numeric not null default '0', `qc_status` varchar check (`qc_status` in ('pending', 'approved', 'rejected')) not null default 'pending', `created_at` datetime, `updated_at` datetime, foreign key(`goods_receipt_id`) references `goods_receipts`(`id`) on delete cascade, foreign key(`raw_material_id`) references `raw_materials`(`id`) on delete cascade, foreign key(`unit_id`) references `units`(`id`) on delete set null, foreign key(`rack_id`) references `racks`(`id`) on delete set null);

INSERT INTO `goods_receipt_items` (`id`, `goods_receipt_id`, `raw_material_id`, `unit_id`, `rack_id`, `batch_number`, `expired_at`, `quantity`, `unit_price`, `qc_status`, `created_at`, `updated_at`) VALUES
('1', '1', '7', '3', NULL, 'B4064', '2028-07-06 10:43:58', '35.4', '18000', 'approved', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('2', '1', '12', '5', NULL, 'B6707', '2028-04-06 10:43:58', '72.8', '1500', 'approved', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('3', '1', '16', '1', NULL, 'B4817', '2028-01-06 10:43:58', '63.7', '480000', 'approved', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('4', '1', '20', '3', NULL, 'B9337', '2027-06-06 10:43:58', '15.3', '2500', 'approved', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('5', '2', '4', '1', NULL, 'B5910', '2027-12-06 10:43:58', '27', '120000', 'approved', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('6', '2', '14', '5', NULL, 'B8254', '2028-08-06 10:43:58', '27', '350', 'approved', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('7', '3', '3', '1', NULL, 'B1619', '2027-06-06 10:43:58', '30.6', '45000', 'approved', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('8', '3', '11', '3', NULL, 'B4142', '2027-05-06 10:43:58', '40.5', '42000', 'approved', '2026-08-06 10:43:58', '2026-08-06 10:43:58');

DROP TABLE IF EXISTS `goods_receipts`;
CREATE TABLE `goods_receipts` (`id` INT AUTO_INCREMENT PRIMARY KEY, `gr_number` varchar not null, `purchase_order_id` INT, `supplier_id` INT NOT NULL, `warehouse_id` INT NOT NULL, `received_by` INT NOT NULL, `received_date` date not null, `delivery_note_no` varchar, `vehicle_plate` varchar, `qc_status` varchar check (`qc_status` in ('pending', 'approved', 'rejected')) not null default 'pending', `qc_notes` text, `status` varchar not null default 'draft', `deleted_at` datetime, `created_at` datetime, `updated_at` datetime, foreign key(`purchase_order_id`) references `purchase_orders`(`id`) on delete set null, foreign key(`supplier_id`) references `suppliers`(`id`) on delete cascade, foreign key(`warehouse_id`) references `warehouses`(`id`) on delete cascade, foreign key(`received_by`) references `users`(`id`) on delete cascade);

INSERT INTO `goods_receipts` (`id`, `gr_number`, `purchase_order_id`, `supplier_id`, `warehouse_id`, `received_by`, `received_date`, `delivery_note_no`, `vehicle_plate`, `qc_status`, `qc_notes`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
('1', 'GR-202608-0001', '6', '6', '1', '6', '2026-07-28 10:43:58', 'SJ-4313', 'B 5548 XYZ', 'approved', 'Memenuhi standar mutu.', 'finished', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('2', 'GR-202608-0002', '1', '3', '1', '6', '2026-08-01 10:43:58', 'SJ-7141', 'B 3458 ABC', 'approved', 'Memenuhi standar mutu.', 'finished', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('3', 'GR-202608-0003', '2', '2', '1', '6', '2026-08-04 10:43:58', 'SJ-7132', 'B 2745 XYZ', 'approved', 'Memenuhi standar mutu.', 'finished', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58');

DROP TABLE IF EXISTS `inventories`;
CREATE TABLE `inventories` (`id` INT AUTO_INCREMENT PRIMARY KEY, `raw_material_id` INT NOT NULL, `warehouse_id` INT NOT NULL, `rack_id` INT, `batch_id` INT, `quantity` numeric not null default '0', `reserved_quantity` numeric not null default '0', `unit_price` numeric not null default '0', `status` varchar not null default 'available', `deleted_at` datetime, `created_at` datetime, `updated_at` datetime, foreign key(`raw_material_id`) references `raw_materials`(`id`) on delete cascade, foreign key(`warehouse_id`) references `warehouses`(`id`) on delete cascade, foreign key(`rack_id`) references `racks`(`id`) on delete set null, foreign key(`batch_id`) references `batches`(`id`) on delete set null);

INSERT INTO `inventories` (`id`, `raw_material_id`, `warehouse_id`, `rack_id`, `batch_id`, `quantity`, `reserved_quantity`, `unit_price`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
('1', '1', '1', '8', '1', '125', '13.8', '285000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('2', '1', '1', '4', '2', '135', '10.8', '285000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('3', '2', '1', '9', '3', '120', '9.6', '32000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('4', '2', '1', '2', '4', '210', '10.5', '32000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('5', '3', '1', '6', '5', '48', '1', '45000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('6', '3', '1', '2', '6', '200', '28', '45000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('7', '4', '1', '8', '7', '69', '9', '120000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('8', '4', '1', '4', '8', '93', '4.7', '120000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('9', '5', '1', '1', '9', '132', '9.2', '95000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('10', '5', '1', '9', '10', '32', '0', '95000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('11', '6', '1', '6', '11', '70', '3.5', '110000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('12', '6', '1', '8', '12', '47.5', '5.2', '110000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('13', '7', '1', '5', '13', '160', '16', '18000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('14', '7', '1', '1', '14', '140', '4.2', '18000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('15', '8', '1', '6', '15', '126', '6.3', '58000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('16', '8', '1', '9', '16', '42', '4.2', '58000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('17', '9', '1', '2', '17', '56', '1.1', '320000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('18', '9', '1', '1', '18', '24', '3.6', '320000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('19', '10', '1', '6', '19', '59.5', '5.4', '28000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('20', '10', '1', '3', '20', '14', '1.8', '28000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('21', '11', '1', '9', '21', '153', '15.3', '42000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('22', '11', '1', '4', '22', '162', '21.1', '42000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('23', '12', '1', '9', '23', '17000', '510', '1500', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('24', '13', '1', '2', '24', '14800', '888', '2200', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('25', '14', '1', '9', '25', '27000', '3240', '350', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('26', '15', '1', '3', '26', '35', '2.8', '145000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('27', '15', '1', '2', '27', '92.5', '2.8', '145000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('28', '16', '1', '2', '28', '46.5', '2.3', '480000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('29', '16', '1', '1', '29', '48', '6.7', '480000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('30', '17', '1', '1', '30', '18.4', '1.3', '1250000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('31', '17', '1', '8', '31', '0', '0', '1250000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('32', '18', '1', '3', '32', '12.6', '1.1', '380000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('33', '18', '1', '4', '33', '43.2', '5.6', '380000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('34', '19', '1', '10', '34', '68.2', '8.2', '78000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('35', '19', '1', '10', '35', '50.6', '5.1', '78000', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('36', '20', '1', '7', '36', '1800', '198', '2500', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('37', '20', '1', '10', '37', '1250', '187.5', '2500', 'available', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56');

DROP TABLE IF EXISTS `inventory_movements`;
CREATE TABLE `inventory_movements` (`id` INT AUTO_INCREMENT PRIMARY KEY, `reference_type` varchar, `reference_id` INT, `movement_no` varchar not null, `raw_material_id` INT NOT NULL, `warehouse_id` INT NOT NULL, `batch_id` INT, `type` varchar check (`type` in ('in', 'out', 'transfer', 'adjustment', 'reservation', 'return', 'production', 'destroyed', 'expired')) not null, `quantity` numeric not null, `quantity_before` numeric not null default '0', `quantity_after` numeric not null default '0', `user_id` INT, `reason` varchar, `moved_at` datetime not null default CURRENT_TIMESTAMP, `created_at` datetime, `updated_at` datetime, foreign key(`raw_material_id`) references `raw_materials`(`id`) on delete cascade, foreign key(`warehouse_id`) references `warehouses`(`id`) on delete cascade, foreign key(`batch_id`) references `batches`(`id`) on delete set null, foreign key(`user_id`) references `users`(`id`) on delete set null);

INSERT INTO `inventory_movements` (`id`, `reference_type`, `reference_id`, `movement_no`, `raw_material_id`, `warehouse_id`, `batch_id`, `type`, `quantity`, `quantity_before`, `quantity_after`, `user_id`, `reason`, `moved_at`, `created_at`, `updated_at`) VALUES
('1', 'App\Models\GoodsReceipt', '1', 'MOV-56EE6BCF', '7', '1', '13', 'in', '35.4', '0', '0', '6', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('2', 'App\Models\GoodsReceipt', '1', 'MOV-56EE7FA7', '12', '1', '23', 'in', '72.8', '0', '0', '6', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('3', 'App\Models\GoodsReceipt', '1', 'MOV-56EE9585', '16', '1', '28', 'in', '63.7', '0', '0', '6', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('4', 'App\Models\GoodsReceipt', '1', 'MOV-56EEA999', '20', '1', '36', 'in', '15.3', '0', '0', '6', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('5', 'App\Models\GoodsReceipt', '2', 'MOV-56EEC63A', '4', '1', '7', 'in', '27', '0', '0', '6', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('6', 'App\Models\GoodsReceipt', '2', 'MOV-56EED909', '14', '1', '25', 'in', '27', '0', '0', '6', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('7', 'App\Models\GoodsReceipt', '3', 'MOV-56EEF3F5', '3', '1', '5', 'in', '30.6', '0', '0', '6', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('8', 'App\Models\GoodsReceipt', '3', 'MOV-56EF081D', '11', '1', '21', 'in', '40.5', '0', '0', '6', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('9', 'App\Models\GoodsIssue', '1', 'MOV-56EF2961', '10', '1', '19', 'out', '-34', '0', '0', '6', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('10', 'App\Models\GoodsIssue', '1', 'MOV-56EF3DAC', '13', '1', '24', 'out', '-34', '0', '0', '6', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('11', 'App\Models\GoodsIssue', '1', 'MOV-56F00EE0', '19', '1', '34', 'out', '-47', '0', '0', '6', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('12', 'App\Models\GoodsIssue', '2', 'MOV-56F02CF9', '4', '1', '7', 'out', '-27', '0', '0', '6', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('13', 'App\Models\GoodsIssue', '2', 'MOV-56F04145', '7', '1', '13', 'out', '-10', '0', '0', '6', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('14', 'App\Models\GoodsIssue', '2', 'MOV-56F05F27', '17', '1', '30', 'out', '-49', '0', '0', '6', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('15', 'App\Models\GoodsIssue', '4', 'MOV-56F0CF9C', '1', '1', '1', 'out', '-20', '0', '0', '6', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('16', 'App\Models\GoodsIssue', '4', 'MOV-56F0E85A', '4', '1', '7', 'out', '-33', '0', '0', '6', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('17', 'App\Models\GoodsIssue', '4', 'MOV-56F10601', '5', '1', '9', 'out', '-10', '0', '0', '6', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('18', 'App\Models\GoodsIssue', '5', 'MOV-56F12A8E', '4', '1', '7', 'out', '-15', '0', '0', '6', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('19', 'App\Models\GoodsIssue', '5', 'MOV-56F1452D', '5', '1', '9', 'out', '-40', '0', '0', '6', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('20', 'App\Models\GoodsIssue', '5', 'MOV-56F15B6D', '16', '1', '28', 'out', '-11', '0', '0', '6', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('21', 'App\Models\GoodsIssue', '6', 'MOV-56F174F8', '12', '1', '23', 'out', '-27', '0', '0', '6', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('22', 'App\Models\GoodsIssue', '6', 'MOV-56F189A8', '13', '1', '24', 'out', '-43', '0', '0', '6', NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59', '2026-08-06 10:43:59');

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (`id` varchar not null, `name` varchar not null, `total_jobs` INT NOT NULL, `pending_jobs` INT NOT NULL, `failed_jobs` INT NOT NULL, `failed_job_ids` text not null, `options` text, `cancelled_at` INT, `created_at` INT NOT NULL, `finished_at` INT, primary key (`id`));

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (`id` INT AUTO_INCREMENT PRIMARY KEY, `queue` varchar not null, `payload` text not null, `attempts` INT NOT NULL, `reserved_at` INT, `available_at` INT NOT NULL, `created_at` INT NOT NULL);

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (`id` INT AUTO_INCREMENT PRIMARY KEY, `migration` varchar not null, `batch` INT NOT NULL);

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
('1', '0001_01_01_000000_create_users_table', '1'),
('2', '0001_01_01_000001_create_cache_table', '1'),
('3', '0001_01_01_000002_create_jobs_table', '1'),
('4', '0001_01_01_000003_create_warehouses_table', '1'),
('5', '0001_01_01_000004_create_master_data_table', '1'),
('6', '0001_01_01_000005_create_inventory_table', '1'),
('7', '0001_01_01_000006_create_transactions_table', '1'),
('8', '0001_01_01_000007_create_system_tables_table', '1'),
('9', '2026_07_19_092211_create_permission_tables', '1'),
('10', '2026_07_19_100000_add_label_to_roles_table', '1');

DROP TABLE IF EXISTS `model_has_permissions`;
CREATE TABLE `model_has_permissions` (`permission_id` INT NOT NULL, `model_type` varchar not null, `model_id` INT NOT NULL, foreign key(`permission_id`) references `permissions`(`id`) on delete cascade, primary key (`permission_id`, `model_id`, `model_type`));

DROP TABLE IF EXISTS `model_has_roles`;
CREATE TABLE `model_has_roles` (`role_id` INT NOT NULL, `model_type` varchar not null, `model_id` INT NOT NULL, foreign key(`role_id`) references `roles`(`id`) on delete cascade, primary key (`role_id`, `model_id`, `model_type`));

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
('1', 'App\Models\User', '1'),
('2', 'App\Models\User', '2'),
('3', 'App\Models\User', '3'),
('4', 'App\Models\User', '4'),
('5', 'App\Models\User', '5'),
('6', 'App\Models\User', '6'),
('7', 'App\Models\User', '7'),
('8', 'App\Models\User', '8'),
('9', 'App\Models\User', '9');

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (`email` varchar not null, `token` varchar not null, `created_at` datetime, primary key (`email`));

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE `permissions` (`id` INT AUTO_INCREMENT PRIMARY KEY, `name` varchar not null, `guard_name` varchar not null, `created_at` datetime, `updated_at` datetime);

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
('1', 'dashboard.view', 'web', '2026-08-06 10:43:55', '2026-08-06 10:43:55'),
('2', 'dashboard.executive', 'web', '2026-08-06 10:43:55', '2026-08-06 10:43:55'),
('3', 'raw-material.view', 'web', '2026-08-06 10:43:55', '2026-08-06 10:43:55'),
('4', 'raw-material.create', 'web', '2026-08-06 10:43:55', '2026-08-06 10:43:55'),
('5', 'raw-material.update', 'web', '2026-08-06 10:43:55', '2026-08-06 10:43:55'),
('6', 'raw-material.delete', 'web', '2026-08-06 10:43:55', '2026-08-06 10:43:55'),
('7', 'supplier.view', 'web', '2026-08-06 10:43:55', '2026-08-06 10:43:55'),
('8', 'supplier.create', 'web', '2026-08-06 10:43:55', '2026-08-06 10:43:55'),
('9', 'supplier.update', 'web', '2026-08-06 10:43:55', '2026-08-06 10:43:55'),
('10', 'supplier.delete', 'web', '2026-08-06 10:43:55', '2026-08-06 10:43:55'),
('11', 'warehouse.view', 'web', '2026-08-06 10:43:55', '2026-08-06 10:43:55'),
('12', 'warehouse.create', 'web', '2026-08-06 10:43:55', '2026-08-06 10:43:55'),
('13', 'warehouse.update', 'web', '2026-08-06 10:43:55', '2026-08-06 10:43:55'),
('14', 'warehouse.delete', 'web', '2026-08-06 10:43:55', '2026-08-06 10:43:55'),
('15', 'inventory.view', 'web', '2026-08-06 10:43:55', '2026-08-06 10:43:55'),
('16', 'inventory.adjust', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('17', 'goods-receipt.view', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('18', 'goods-receipt.create', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('19', 'goods-receipt.approve', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('20', 'goods-issue.view', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('21', 'goods-issue.create', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('22', 'goods-issue.approve', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('23', 'purchase-request.view', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('24', 'purchase-request.create', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('25', 'purchase-request.approve', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('26', 'purchase-order.view', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('27', 'purchase-order.create', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('28', 'purchase-order.approve', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('29', 'stock-opname.view', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('30', 'stock-opname.create', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('31', 'stock-opname.approve', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('32', 'approval.view', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('33', 'approval.approve', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('34', 'approval.reject', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('35', 'report.view', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('36', 'report.export', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('37', 'report.print', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('38', 'user.manage', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('39', 'role.manage', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('40', 'audit.view', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('41', 'settings.update', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('42', 'backup.manage', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56');

DROP TABLE IF EXISTS `purchase_order_items`;
CREATE TABLE `purchase_order_items` (`id` INT AUTO_INCREMENT PRIMARY KEY, `purchase_order_id` INT NOT NULL, `raw_material_id` INT NOT NULL, `unit_id` INT, `quantity` numeric not null, `received_quantity` numeric not null default '0', `unit_price` numeric not null, `line_total` numeric not null default '0', `created_at` datetime, `updated_at` datetime, foreign key(`purchase_order_id`) references `purchase_orders`(`id`) on delete cascade, foreign key(`raw_material_id`) references `raw_materials`(`id`) on delete cascade, foreign key(`unit_id`) references `units`(`id`) on delete set null);

INSERT INTO `purchase_order_items` (`id`, `purchase_order_id`, `raw_material_id`, `unit_id`, `quantity`, `received_quantity`, `unit_price`, `line_total`, `created_at`, `updated_at`) VALUES
('1', '1', '4', '1', '45', '27', '120000', '5400000', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('2', '1', '14', '5', '45', '27', '350', '15750', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('3', '2', '3', '1', '34', '30.6', '45000', '1530000', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('4', '2', '11', '3', '45', '40.5', '42000', '1890000', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('5', '3', '5', '3', '77', '0', '95000', '7315000', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('6', '3', '15', '1', '77', '0', '145000', '11165000', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('7', '4', '2', '1', '15', '0', '32000', '480000', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('8', '4', '4', '1', '88', '0', '120000', '10560000', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('9', '4', '14', '5', '69', '0', '350', '24150', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('10', '4', '15', '1', '50', '0', '145000', '7250000', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('11', '4', '18', '1', '50', '0', '380000', '19000000', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('12', '5', '5', '3', '77', '0', '95000', '7315000', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('13', '5', '16', '1', '36', '0', '480000', '17280000', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('14', '6', '7', '3', '59', '35.4', '18000', '1062000', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('15', '6', '12', '5', '91', '72.8', '1500', '136500', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('16', '6', '16', '1', '91', '63.7', '480000', '43680000', '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('17', '6', '20', '3', '17', '15.3', '2500', '42500', '2026-08-06 10:43:58', '2026-08-06 10:43:58');

DROP TABLE IF EXISTS `purchase_orders`;
CREATE TABLE `purchase_orders` (`id` INT AUTO_INCREMENT PRIMARY KEY, `po_number` varchar not null, `purchase_request_id` INT, `supplier_id` INT NOT NULL, `purchaser_id` INT NOT NULL, `order_date` date not null, `expected_delivery_date` date, `subtotal` numeric not null default '0', `discount` numeric not null default '0', `tax_percent` numeric not null default '11', `tax_amount` numeric not null default '0', `shipping_cost` numeric not null default '0', `grand_total` numeric not null default '0', `payment_terms` varchar, `notes` text, `status` varchar not null default 'draft', `approved_at` datetime, `deleted_at` datetime, `created_at` datetime, `updated_at` datetime, foreign key(`purchase_request_id`) references `purchase_requests`(`id`) on delete set null, foreign key(`supplier_id`) references `suppliers`(`id`) on delete cascade, foreign key(`purchaser_id`) references `users`(`id`) on delete cascade);

INSERT INTO `purchase_orders` (`id`, `po_number`, `purchase_request_id`, `supplier_id`, `purchaser_id`, `order_date`, `expected_delivery_date`, `subtotal`, `discount`, `tax_percent`, `tax_amount`, `shipping_cost`, `grand_total`, `payment_terms`, `notes`, `status`, `approved_at`, `deleted_at`, `created_at`, `updated_at`) VALUES
('1', 'PO-202608-0001', '1', '3', '7', '2026-08-01 10:43:58', '2026-08-10 10:43:58', '5415750', '0', '11', '595732.5', '0', '6011482.5', 'Net 30', 'Mohon kirim sesuai jadwal.', 'received', NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('2', 'PO-202608-0002', '2', '2', '7', '2026-07-19 10:43:58', '2026-08-09 10:43:58', '3420000', '0', '11', '376200', '0', '3796200', 'Net 45', 'Mohon kirim sesuai jadwal.', 'received', NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('3', 'PO-202608-0003', '3', '1', '7', '2026-07-19 10:43:58', '2026-08-16 10:43:58', '18480000', '0', '11', '2032800', '250000', '20762800', 'Net 30', 'Mohon kirim sesuai jadwal.', 'approved', NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('4', 'PO-202608-0004', '5', '7', '7', '2026-07-20 10:43:58', '2026-08-16 10:43:58', '37314150', '0', '11', '4104556.5', '0', '41418706.5', 'Net 30', 'Mohon kirim sesuai jadwal.', 'sent', NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('5', 'PO-202608-0005', '8', '7', '7', '2026-07-26 10:43:58', '2026-08-12 10:43:58', '24595000', '0', '11', '2705450', '0', '27300450', 'Net 30', 'Mohon kirim sesuai jadwal.', 'approved', NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('6', 'PO-202608-0006', '10', '6', '7', '2026-07-17 10:43:58', '2026-08-11 10:43:58', '44921000', '0', '11', '4941310', '0', '49862310', 'Net 45', 'Mohon kirim sesuai jadwal.', 'partial', NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58');

DROP TABLE IF EXISTS `purchase_request_items`;
CREATE TABLE `purchase_request_items` (`id` INT AUTO_INCREMENT PRIMARY KEY, `purchase_request_id` INT NOT NULL, `raw_material_id` INT NOT NULL, `unit_id` INT, `quantity` numeric not null, `unit_price` numeric not null default '0', `note` text, `created_at` datetime, `updated_at` datetime, foreign key(`purchase_request_id`) references `purchase_requests`(`id`) on delete cascade, foreign key(`raw_material_id`) references `raw_materials`(`id`) on delete cascade, foreign key(`unit_id`) references `units`(`id`) on delete set null);

INSERT INTO `purchase_request_items` (`id`, `purchase_request_id`, `raw_material_id`, `unit_id`, `quantity`, `unit_price`, `note`, `created_at`, `updated_at`) VALUES
('1', '1', '4', '1', '45', '120000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('2', '1', '14', '5', '45', '350', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('3', '2', '3', '1', '34', '45000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('4', '2', '11', '3', '45', '42000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('5', '3', '5', '3', '77', '95000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('6', '3', '15', '1', '77', '145000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('7', '4', '4', '1', '49', '120000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('8', '4', '6', '3', '65', '110000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('9', '4', '8', '1', '44', '58000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('10', '4', '18', '1', '49', '380000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('11', '4', '19', '1', '51', '78000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('12', '5', '2', '1', '15', '32000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('13', '5', '4', '1', '88', '120000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('14', '5', '14', '5', '69', '350', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('15', '5', '15', '1', '50', '145000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('16', '5', '18', '1', '50', '380000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('17', '6', '3', '1', '10', '45000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('18', '6', '16', '1', '19', '480000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('19', '6', '18', '1', '76', '380000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('20', '6', '20', '3', '36', '2500', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('21', '7', '11', '3', '45', '42000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('22', '7', '18', '1', '27', '380000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('23', '7', '19', '1', '52', '78000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('24', '8', '5', '3', '77', '95000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('25', '8', '16', '1', '36', '480000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('26', '9', '8', '1', '76', '58000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('27', '9', '12', '5', '13', '1500', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('28', '9', '14', '5', '58', '350', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('29', '10', '7', '3', '59', '18000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('30', '10', '12', '5', '91', '1500', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('31', '10', '16', '1', '91', '480000', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('32', '10', '20', '3', '17', '2500', NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58');

DROP TABLE IF EXISTS `purchase_requests`;
CREATE TABLE `purchase_requests` (`id` INT AUTO_INCREMENT PRIMARY KEY, `pr_number` varchar not null, `request_date` date not null, `required_date` date, `warehouse_id` INT, `requester_id` INT NOT NULL, `priority` varchar not null default 'sedang', `purpose` varchar, `notes` text, `status` varchar not null default 'draft', `total_value` numeric not null default '0', `approved_at` datetime, `deleted_at` datetime, `created_at` datetime, `updated_at` datetime, foreign key(`warehouse_id`) references `warehouses`(`id`) on delete set null, foreign key(`requester_id`) references `users`(`id`) on delete cascade);

INSERT INTO `purchase_requests` (`id`, `pr_number`, `request_date`, `required_date`, `warehouse_id`, `requester_id`, `priority`, `purpose`, `notes`, `status`, `total_value`, `approved_at`, `deleted_at`, `created_at`, `updated_at`) VALUES
('1', 'PR-202608-0001', '2026-07-26 10:43:58', '2026-08-13 10:43:58', '1', '5', 'sedang', 'Kebutuhan kampan promo', 'Dibuat otomatis untuk demonstrasi.', 'approved', '5415750', NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('2', 'PR-202608-0002', '2026-07-22 10:43:58', '2026-09-04 10:43:58', '1', '5', 'rendah', 'Restock bahan baku', 'Dibuat otomatis untuk demonstrasi.', 'approved', '3420000', NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('3', 'PR-202608-0003', '2026-07-16 10:43:58', '2026-08-27 10:43:58', '1', '5', 'urgent', 'Restock bahan baku', 'Dibuat otomatis untuk demonstrasi.', 'approved', '18480000', NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('4', 'PR-202608-0004', '2026-07-14 10:43:58', '2026-08-12 10:43:58', '1', '5', 'urgent', 'Antisipasi lead time supplier', 'Dibuat otomatis untuk demonstrasi.', 'pending', '38180000', NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('5', 'PR-202608-0005', '2026-07-25 10:43:58', '2026-08-17 10:43:58', '1', '5', 'sedang', 'Antisipasi lead time supplier', 'Dibuat otomatis untuk demonstrasi.', 'approved', '37314150', NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('6', 'PR-202608-0006', '2026-07-26 10:43:58', '2026-09-04 10:43:58', '1', '5', 'sedang', 'Antisipasi lead time supplier', 'Dibuat otomatis untuk demonstrasi.', 'rejected', '38540000', NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('7', 'PR-202608-0007', '2026-07-31 10:43:58', '2026-08-29 10:43:58', '1', '5', 'sedang', 'Antisipasi lead time supplier', 'Dibuat otomatis untuk demonstrasi.', 'pending', '16206000', NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('8', 'PR-202608-0008', '2026-07-26 10:43:58', '2026-08-12 10:43:58', '1', '5', 'tinggi', 'Antisipasi lead time supplier', 'Dibuat otomatis untuk demonstrasi.', 'approved', '24595000', NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('9', 'PR-202608-0009', '2026-07-27 10:43:58', '2026-08-19 10:43:58', '1', '5', 'tinggi', 'Kebutuhan produksi mingguan', 'Dibuat otomatis untuk demonstrasi.', 'pending', '4447800', NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('10', 'PR-202608-0010', '2026-07-19 10:43:58', '2026-08-21 10:43:58', '1', '5', 'tinggi', 'Kebutuhan kampan promo', 'Dibuat otomatis untuk demonstrasi.', 'approved', '44921000', NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58');

DROP TABLE IF EXISTS `racks`;
CREATE TABLE `racks` (`id` INT AUTO_INCREMENT PRIMARY KEY, `warehouse_id` INT NOT NULL, `warehouse_zone_id` INT, `code` varchar not null, `name` varchar not null, `total_levels` INT NOT NULL default '1', `capacity` numeric not null default '0', `is_active` tinyint(1) not null default '1', `deleted_at` datetime, `created_at` datetime, `updated_at` datetime, foreign key(`warehouse_id`) references `warehouses`(`id`) on delete cascade, foreign key(`warehouse_zone_id`) references `warehouse_zones`(`id`) on delete set null);

INSERT INTO `racks` (`id`, `warehouse_id`, `warehouse_zone_id`, `code`, `name`, `total_levels`, `capacity`, `is_active`, `deleted_at`, `created_at`, `updated_at`) VALUES
('1', '1', '1', 'GDG-RAW-A01', 'Rak A1', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('2', '1', '1', 'GDG-RAW-A02', 'Rak A2', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('3', '1', '1', 'GDG-RAW-A03', 'Rak A3', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('4', '1', '1', 'GDG-RAW-A04', 'Rak A4', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('5', '1', '1', 'GDG-RAW-A05', 'Rak A5', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('6', '1', '2', 'GDG-RAW-B01', 'Rak B1', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('7', '1', '2', 'GDG-RAW-B02', 'Rak B2', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('8', '1', '2', 'GDG-RAW-B03', 'Rak B3', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('9', '1', '2', 'GDG-RAW-B04', 'Rak B4', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('10', '1', '2', 'GDG-RAW-B05', 'Rak B5', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('11', '2', '3', 'GDG-QA-A01', 'Rak A1', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('12', '2', '3', 'GDG-QA-A02', 'Rak A2', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('13', '2', '3', 'GDG-QA-A03', 'Rak A3', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('14', '2', '3', 'GDG-QA-A04', 'Rak A4', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('15', '2', '3', 'GDG-QA-A05', 'Rak A5', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('16', '2', '4', 'GDG-QA-B01', 'Rak B1', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('17', '2', '4', 'GDG-QA-B02', 'Rak B2', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('18', '2', '4', 'GDG-QA-B03', 'Rak B3', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('19', '2', '4', 'GDG-QA-B04', 'Rak B4', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('20', '2', '4', 'GDG-QA-B05', 'Rak B5', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('21', '3', '5', 'GDG-PRD-A01', 'Rak A1', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('22', '3', '5', 'GDG-PRD-A02', 'Rak A2', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('23', '3', '5', 'GDG-PRD-A03', 'Rak A3', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('24', '3', '5', 'GDG-PRD-A04', 'Rak A4', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('25', '3', '5', 'GDG-PRD-A05', 'Rak A5', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('26', '3', '6', 'GDG-PRD-B01', 'Rak B1', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('27', '3', '6', 'GDG-PRD-B02', 'Rak B2', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('28', '3', '6', 'GDG-PRD-B03', 'Rak B3', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('29', '3', '6', 'GDG-PRD-B04', 'Rak B4', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('30', '3', '6', 'GDG-PRD-B05', 'Rak B5', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('31', '4', '7', 'GDG-FG-A01', 'Rak A1', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('32', '4', '7', 'GDG-FG-A02', 'Rak A2', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('33', '4', '7', 'GDG-FG-A03', 'Rak A3', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('34', '4', '7', 'GDG-FG-A04', 'Rak A4', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('35', '4', '7', 'GDG-FG-A05', 'Rak A5', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('36', '4', '8', 'GDG-FG-B01', 'Rak B1', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('37', '4', '8', 'GDG-FG-B02', 'Rak B2', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('38', '4', '8', 'GDG-FG-B03', 'Rak B3', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('39', '4', '8', 'GDG-FG-B04', 'Rak B4', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('40', '4', '8', 'GDG-FG-B05', 'Rak B5', '4', '200', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56');

DROP TABLE IF EXISTS `raw_materials`;
CREATE TABLE `raw_materials` (`id` INT AUTO_INCREMENT PRIMARY KEY, `code` varchar not null, `name` varchar not null, `barcode` varchar, `category_id` INT, `default_supplier_id` INT, `unit_id` INT, `type` varchar, `reorder_point` numeric not null default '0', `safety_stock` numeric not null default '0', `unit_price` numeric not null default '0', `has_expiry` tinyint(1) not null default '1', `requires_qc` tinyint(1) not null default '1', `storage_condition` varchar, `description` text, `status` varchar not null default 'aktif', `deleted_at` datetime, `created_at` datetime, `updated_at` datetime, foreign key(`category_id`) references `categories`(`id`) on delete set null, foreign key(`default_supplier_id`) references `suppliers`(`id`) on delete set null, foreign key(`unit_id`) references `units`(`id`) on delete set null);

INSERT INTO `raw_materials` (`id`, `code`, `name`, `barcode`, `category_id`, `default_supplier_id`, `unit_id`, `type`, `reorder_point`, `safety_stock`, `unit_price`, `has_expiry`, `requires_qc`, `storage_condition`, `description`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
('1', 'RM-00001', 'Vitamin E Acetate', '899137746630', '3', '1', '1', NULL, '50', '25', '285000', '1', '1', 'Sejuk & Kering', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('2', 'RM-00002', 'Glycerin USP', '899765148336', '1', '3', '1', NULL, '100', '50', '32000', '1', '1', 'Sejuk & Kering', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('3', 'RM-00003', 'Stearic Acid', '899491381426', '1', '3', '1', NULL, '80', '40', '45000', '1', '1', 'Sejuk & Kering', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('4', 'RM-00004', 'Titanium Dioxide', '899994259149', '1', '1', '1', NULL, '30', '15', '120000', '1', '1', 'Sejuk & Kering', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('5', 'RM-00005', 'Aloe Vera Extract', '899515116221', '2', '2', '3', NULL, '40', '20', '95000', '1', '1', 'Sejuk & Kering', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('6', 'RM-00006', 'Fragrance Vanilla', '899592818956', '5', '2', '3', NULL, '25', '13', '110000', '1', '1', 'Sejuk & Kering', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('7', 'RM-00007', 'Alkohol 96%', '899579564957', '6', '3', '3', NULL, '200', '100', '18000', '1', '1', 'Sejuk & Kering', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('8', 'RM-00008', 'Cetyl Alcohol', '899815602883', '1', '7', '1', NULL, '60', '30', '58000', '1', '1', 'Sejuk & Kering', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('9', 'RM-00009', 'Minyak Jojoba', '899958264971', '2', '5', '3', NULL, '20', '10', '320000', '1', '1', 'Sejuk & Kering', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('10', 'RM-00010', 'Asam Sitrat', '899460726152', '1', '3', '1', NULL, '35', '18', '28000', '1', '1', 'Sejuk & Kering', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('11', 'RM-00011', 'Propylene Glycol', '899738589693', '1', '7', '3', NULL, '90', '45', '42000', '1', '1', 'Sejuk & Kering', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('12', 'RM-00012', 'Botol PET 100ml', '899846250435', '4', '4', '5', NULL, '5000', '2500', '1500', '0', '1', 'Standar', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('13', 'RM-00013', 'Tutup Pump 28mm', '899452421279', '4', '8', '5', NULL, '4000', '2000', '2200', '0', '1', 'Standar', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('14', 'RM-00014', 'Label Stiker 5x8', '899071615977', '4', '4', '5', NULL, '10000', '5000', '350', '0', '1', 'Standar', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('15', 'RM-00015', 'Karagenan', '899991434761', '2', '6', '1', NULL, '25', '13', '145000', '1', '1', 'Sejuk & Kering', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('16', 'RM-00016', 'Niacinamide 99%', '899557482763', '3', '1', '1', NULL, '15', '8', '480000', '1', '1', 'Sejuk & Kering', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('17', 'RM-00017', 'Hyaluronic Acid', '899325991931', '3', '1', '1', NULL, '8', '4', '1250000', '1', '1', 'Sejuk & Kering', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('18', 'RM-00018', 'D-Panthenol', '899709784782', '3', '6', '1', NULL, '18', '9', '380000', '1', '1', 'Sejuk & Kering', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('19', 'RM-00019', 'Xanthan Gum', '899482719692', '5', '3', '1', NULL, '22', '11', '78000', '1', '1', 'Sejuk & Kering', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('20', 'RM-00020', 'Aquadest / Air Murni', '899066232160', '6', '3', '3', NULL, '500', '250', '2500', '1', '1', 'Sejuk & Kering', NULL, 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56');

DROP TABLE IF EXISTS `role_has_permissions`;
CREATE TABLE `role_has_permissions` (`permission_id` INT NOT NULL, `role_id` INT NOT NULL, foreign key(`permission_id`) references `permissions`(`id`) on delete cascade, foreign key(`role_id`) references `roles`(`id`) on delete cascade, primary key (`permission_id`, `role_id`));

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
('1', '1'),
('2', '1'),
('3', '1'),
('4', '1'),
('5', '1'),
('6', '1'),
('7', '1'),
('8', '1'),
('9', '1'),
('10', '1'),
('11', '1'),
('12', '1'),
('13', '1'),
('14', '1'),
('15', '1'),
('16', '1'),
('17', '1'),
('18', '1'),
('19', '1'),
('20', '1'),
('21', '1'),
('22', '1'),
('23', '1'),
('24', '1'),
('25', '1'),
('26', '1'),
('27', '1'),
('28', '1'),
('29', '1'),
('30', '1'),
('31', '1'),
('32', '1'),
('33', '1'),
('34', '1'),
('35', '1'),
('36', '1'),
('37', '1'),
('38', '1'),
('39', '1'),
('40', '1'),
('41', '1'),
('42', '1'),
('1', '2'),
('2', '2'),
('32', '2'),
('33', '2'),
('34', '2'),
('35', '2'),
('36', '2'),
('37', '2'),
('25', '2'),
('28', '2'),
('22', '2'),
('40', '2'),
('11', '2'),
('3', '2'),
('7', '2'),
('15', '2'),
('1', '3'),
('3', '3'),
('7', '3'),
('11', '3'),
('15', '3'),
('17', '3'),
('20', '3'),
('22', '3'),
('23', '3'),
('25', '3'),
('26', '3'),
('28', '3'),
('29', '3'),
('31', '3'),
('16', '3'),
('32', '3'),
('33', '3'),
('34', '3'),
('35', '3'),
('36', '3'),
('1', '4'),
('3', '4'),
('7', '4'),
('11', '4'),
('15', '4'),
('17', '4'),
('18', '4'),
('19', '4'),
('20', '4'),
('21', '4'),
('29', '4'),
('30', '4'),
('32', '4'),
('33', '4'),
('1', '5'),
('3', '5'),
('4', '5'),
('5', '5'),
('7', '5'),
('8', '5'),
('9', '5'),
('11', '5'),
('15', '5'),
('17', '5'),
('18', '5'),
('20', '5'),
('21', '5'),
('29', '5'),
('30', '5'),
('23', '5'),
('24', '5'),
('35', '5'),
('1', '6'),
('3', '6'),
('11', '6'),
('15', '6'),
('17', '6'),
('18', '6'),
('20', '6'),
('21', '6'),
('29', '6'),
('30', '6'),
('1', '7'),
('3', '7'),
('7', '7'),
('8', '7'),
('9', '7'),
('23', '7'),
('24', '7'),
('25', '7'),
('26', '7'),
('27', '7'),
('17', '7'),
('35', '7'),
('1', '8'),
('3', '8'),
('17', '8'),
('19', '8'),
('15', '8'),
('35', '8'),
('1', '9'),
('3', '9'),
('7', '9'),
('11', '9'),
('15', '9'),
('17', '9'),
('20', '9'),
('23', '9'),
('26', '9'),
('29', '9'),
('32', '9'),
('40', '9'),
('35', '9'),
('36', '9'),
('37', '9');

DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (`id` INT AUTO_INCREMENT PRIMARY KEY, `name` varchar not null, `guard_name` varchar not null, `created_at` datetime, `updated_at` datetime, `label` varchar, `description` varchar);

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `label`, `description`) VALUES
('1', 'administrator', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56', 'Administrator', NULL),
('2', 'direktur', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56', 'Direktur / General Manager', NULL),
('3', 'manager', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56', 'Manager Gudang', NULL),
('4', 'supervisor', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56', 'Supervisor Gudang', NULL),
('5', 'admin_warehouse', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56', 'Admin Gudang', NULL),
('6', 'operator', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56', 'Operator Gudang', NULL),
('7', 'purchasing', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56', 'Purchasing', NULL),
('8', 'qc', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56', 'Quality Control', NULL),
('9', 'auditor', 'web', '2026-08-06 10:43:56', '2026-08-06 10:43:56', 'Auditor', NULL);

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (`id` varchar not null, `user_id` INT, `ip_address` varchar, `user_agent` text, `payload` text not null, `last_activity` INT NOT NULL, primary key (`id`));

DROP TABLE IF EXISTS `stock_adjustment_items`;
CREATE TABLE `stock_adjustment_items` (`id` INT AUTO_INCREMENT PRIMARY KEY, `stock_adjustment_id` INT NOT NULL, `raw_material_id` INT NOT NULL, `batch_id` INT, `quantity_before` numeric not null default '0', `quantity_after` numeric not null default '0', `note` text, `created_at` datetime, `updated_at` datetime, foreign key(`stock_adjustment_id`) references `stock_adjustments`(`id`) on delete cascade, foreign key(`raw_material_id`) references `raw_materials`(`id`) on delete cascade, foreign key(`batch_id`) references `batches`(`id`) on delete set null);

DROP TABLE IF EXISTS `stock_adjustments`;
CREATE TABLE `stock_adjustments` (`id` INT AUTO_INCREMENT PRIMARY KEY, `sa_number` varchar not null, `warehouse_id` INT NOT NULL, `requested_by` INT NOT NULL, `reason` varchar check (`reason` in ('damage', 'lost', 'correction', 'expired', 'transfer', 'other')) not null, `description` text, `status` varchar not null default 'draft', `approved_at` datetime, `deleted_at` datetime, `created_at` datetime, `updated_at` datetime, foreign key(`warehouse_id`) references `warehouses`(`id`) on delete cascade, foreign key(`requested_by`) references `users`(`id`) on delete cascade);

INSERT INTO `stock_adjustments` (`id`, `sa_number`, `warehouse_id`, `requested_by`, `reason`, `description`, `status`, `approved_at`, `deleted_at`, `created_at`, `updated_at`) VALUES
('1', 'SA-202608-0001', '1', '5', 'transfer', 'Penyesuaian dari hasil kontrol stok berkala.', 'pending', NULL, NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('2', 'SA-202608-0002', '1', '5', 'transfer', 'Penyesuaian dari hasil kontrol stok berkala.', 'pending', NULL, NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('3', 'SA-202608-0003', '1', '5', 'correction', 'Penyesuaian dari hasil kontrol stok berkala.', 'pending', NULL, NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59'),
('4', 'SA-202608-0004', '1', '5', 'correction', 'Penyesuaian dari hasil kontrol stok berkala.', 'approved', NULL, NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59');

DROP TABLE IF EXISTS `stock_opname_items`;
CREATE TABLE `stock_opname_items` (`id` INT AUTO_INCREMENT PRIMARY KEY, `stock_opname_id` INT NOT NULL, `raw_material_id` INT NOT NULL, `batch_id` INT, `system_quantity` numeric not null default '0', `actual_quantity` numeric not null default '0', `variance` numeric not null default '0', `check_status` varchar check (`check_status` in ('pending', 'checked')) not null default 'pending', `note` text, `created_at` datetime, `updated_at` datetime, foreign key(`stock_opname_id`) references `stock_opnames`(`id`) on delete cascade, foreign key(`raw_material_id`) references `raw_materials`(`id`) on delete cascade, foreign key(`batch_id`) references `batches`(`id`) on delete set null);

DROP TABLE IF EXISTS `stock_opnames`;
CREATE TABLE `stock_opnames` (`id` INT AUTO_INCREMENT PRIMARY KEY, `so_number` varchar not null, `warehouse_id` INT NOT NULL, `conducted_by` INT NOT NULL, `schedule_name` varchar, `start_date` date not null, `end_date` date, `total_items` INT NOT NULL default '0', `checked_items` INT NOT NULL default '0', `status` varchar not null default 'draft', `summary` text, `approved_at` datetime, `deleted_at` datetime, `created_at` datetime, `updated_at` datetime, foreign key(`warehouse_id`) references `warehouses`(`id`) on delete cascade, foreign key(`conducted_by`) references `users`(`id`) on delete cascade);

INSERT INTO `stock_opnames` (`id`, `so_number`, `warehouse_id`, `conducted_by`, `schedule_name`, `start_date`, `end_date`, `total_items`, `checked_items`, `status`, `summary`, `approved_at`, `deleted_at`, `created_at`, `updated_at`) VALUES
('1', 'SO-202608-0001', '1', '6', 'Stock Opname Bulanan Juli', '2026-08-01 10:43:59', '2026-08-03 10:43:59', '20', '16', 'in_progress', 'Opname berjalan, 80% item telah diperiksa.', NULL, NULL, '2026-08-06 10:43:59', '2026-08-06 10:43:59');

DROP TABLE IF EXISTS `suppliers`;
CREATE TABLE `suppliers` (`id` INT AUTO_INCREMENT PRIMARY KEY, `code` varchar not null, `name` varchar not null, `legal_name` varchar, `pic_name` varchar, `pic_phone` varchar, `email` varchar, `address` text, `city` varchar, `npwp` varchar, `payment_terms` varchar, `lead_time_days` numeric not null default '7', `rating` numeric not null default '3', `status` varchar not null default 'aktif', `deleted_at` datetime, `created_at` datetime, `updated_at` datetime);

INSERT INTO `suppliers` (`id`, `code`, `name`, `legal_name`, `pic_name`, `pic_phone`, `email`, `address`, `city`, `npwp`, `payment_terms`, `lead_time_days`, `rating`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
('1', 'SPL-001', 'PT Kimia Nusantara', 'PT Kimia Nusantara Jaya', 'Hendra Wijaya', '021-5551234', 'sales@kimianusantara.co.id', NULL, 'Jakarta', '01.234.567.8-091.000', 'Net 30', '7', '4.5', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('2', 'SPL-002', 'PT Aroma Indonesia', 'PT Aroma Indonesia Sejahtera', 'Maya Putri', '022-7772345', 'info@aromindonesia.com', NULL, 'Bandung', '02.345.678.9-012.000', 'Net 45', '10', '4.2', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('3', 'SPL-003', 'PT Surya Chemical', 'PT Surya Chemical Industries', 'Rudi Hartono', '031-8883456', 'order@suryachemical.co.id', NULL, 'Surabaya', '03.456.789.0-123.000', 'Net 30', '5', '4.7', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('4', 'SPL-004', 'PT Indo Packaging', 'PT Indo Packaging Solution', 'Lina Marlina', '021-9994567', 'cs@indopackaging.id', NULL, 'Bekasi', '04.567.890.1-234.000', 'Net 60', '14', '3.9', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('5', 'SPL-005', 'CV Bumi Kosmetik', 'CV Bumi Kosmetik Mandiri', 'Dewi Sartika', '024-1115678', 'bumikosmetik@gmail.com', NULL, 'Semarang', '05.678.901.2-345.000', 'Net 30', '8', '4', 'pending', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('6', 'SPL-006', 'PT Murni Sehat', 'PT Murni Sehat Farmasi', 'Joko Susilo', '0274-2226789', 'sales@murnisehat.com', NULL, 'Yogyakarta', '06.789.012.3-456.000', 'Net 45', '12', '4.3', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('7', 'SPL-007', 'PT Global Ester', 'PT Global Ester Chemical', 'Andi Pratama', '021-3337890', 'info@globalester.co.id', NULL, 'Tangerang', '07.890.123.4-567.000', 'Net 30', '6', '4.6', 'aktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('8', 'SPL-008', 'PT Botol Plastik Jaya', 'PT Botol Plastik Jaya Abadi', 'Farah Diba', '021-4448901', 'order@bpj.co.id', NULL, 'Tangerang', '08.901.234.5-678.000', 'Net 30', '9', '3.8', 'nonaktif', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56');

DROP TABLE IF EXISTS `units`;
CREATE TABLE `units` (`id` INT AUTO_INCREMENT PRIMARY KEY, `code` varchar not null, `name` varchar not null, `is_active` tinyint(1) not null default '1', `deleted_at` datetime, `created_at` datetime, `updated_at` datetime);

INSERT INTO `units` (`id`, `code`, `name`, `is_active`, `deleted_at`, `created_at`, `updated_at`) VALUES
('1', 'KG', 'Kilogram', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('2', 'G', 'Gram', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('3', 'L', 'Liter', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('4', 'ML', 'Mililiter', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('5', 'PCS', 'Pieces', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('6', 'BOX', 'Box', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('7', 'DRUM', 'Drum', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('8', 'KARUNG', 'Karung', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (`id` INT AUTO_INCREMENT PRIMARY KEY, `name` varchar not null, `username` varchar not null, `email` varchar not null, `employee_id` varchar, `phone` varchar, `avatar` varchar, `position` varchar, `department` varchar, `warehouse_id` INT, `password` varchar not null, `is_active` tinyint(1) not null default ('1'), `last_login_at` datetime, `last_login_ip` varchar, `remember_token` varchar, `deleted_at` datetime, `created_at` datetime, `updated_at` datetime, foreign key(`warehouse_id`) references `warehouses`(`id`) on delete set null);

INSERT INTO `users` (`id`, `name`, `username`, `email`, `employee_id`, `phone`, `avatar`, `position`, `department`, `warehouse_id`, `password`, `is_active`, `last_login_at`, `last_login_ip`, `remember_token`, `deleted_at`, `created_at`, `updated_at`) VALUES
('1', 'Administrator Sistem', 'admin', 'admin@belia.co.id', NULL, '085841140422', NULL, 'Administrator', 'IT', '1', '$2y$12$cB392bljqO8rOv415fyDvuLtMfmqOZnCyYJ6CNTyU15YVPcKC66/K', '1', NULL, NULL, NULL, NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('2', 'Dr. Hartono Wijaya', 'direktur', 'direktur@belia.co.id', NULL, '083169348194', NULL, 'Direktur Operasional', 'Direksi', '1', '$2y$12$jfh.GEF0OAlXQptaAxs0o.NCtATQHIOnpHwVQ3uf8CSyKo7E1eQpG', '1', NULL, NULL, NULL, NULL, '2026-08-06 10:43:57', '2026-08-06 10:43:57'),
('3', 'Budi Santoso', 'manager', 'manager@belia.co.id', NULL, '081505960930', NULL, 'Manager Gudang', 'Warehouse', '1', '$2y$12$lFhXnHpCclIgqruIDIV8tODSqzUQ1wAmRfRIDfN9VDsc4s2jX/sJa', '1', NULL, NULL, NULL, NULL, '2026-08-06 10:43:57', '2026-08-06 10:43:57'),
('4', 'Siti Aminah', 'supervisor', 'supervisor@belia.co.id', NULL, '084387868326', NULL, 'Supervisor Gudang', 'Warehouse', '1', '$2y$12$/nskDqQpJeUs3t0Xs/9ireP9lcdNKxCLS50vgHy5YXFXRqn/pGO9q', '1', NULL, NULL, NULL, NULL, '2026-08-06 10:43:57', '2026-08-06 10:43:57'),
('5', 'Agus Setiawan', 'admin_gudang', 'admingudang@belia.co.id', NULL, '083639831695', NULL, 'Admin Gudang', 'Warehouse', '1', '$2y$12$GWAYYDnNnQ7QdPi2QNpEeukdGfaASYKbsmonXsydpKfUZHNdPSsja', '1', NULL, NULL, NULL, NULL, '2026-08-06 10:43:57', '2026-08-06 10:43:57'),
('6', 'Rudi Hartono', 'operator', 'operator@belia.co.id', NULL, '084969868639', NULL, 'Operator Gudang', 'Warehouse', '1', '$2y$12$iXo3KrlycEXLFcM.eziXD.h0g94UoGnu1SXHCWRx1tTGfwfpBvrlG', '1', NULL, NULL, NULL, NULL, '2026-08-06 10:43:57', '2026-08-06 10:43:57'),
('7', 'Maya Putri', 'purchasing', 'purchasing@belia.co.id', NULL, '085164408106', NULL, 'Staff Purchasing', 'Procurement', '1', '$2y$12$i1n4NVED7VtgyKn8c0MpCOPATeQ2tD0CHMU08InCKS/EONuXnqBGe', '1', NULL, NULL, NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('8', 'Lina Marlina', 'qc', 'qc@belia.co.id', NULL, '087473293977', NULL, 'QC Inspector', 'Quality', '1', '$2y$12$lukz4sly0W9BqoBD2QKuWedqm39U5DPGdIu.ycg9JLFD/eESREHyu', '1', NULL, NULL, NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58'),
('9', 'Joko Susilo', 'auditor', 'auditor@belia.co.id', NULL, '089131848058', NULL, 'Internal Auditor', 'Audit', '1', '$2y$12$.beJ2GccEvnYlQlZU.nllOr5EsF/1dca5nQHfvPraZ.QRlGfIsOy2', '1', NULL, NULL, NULL, NULL, '2026-08-06 10:43:58', '2026-08-06 10:43:58');

DROP TABLE IF EXISTS `warehouse_zones`;
CREATE TABLE `warehouse_zones` (`id` INT AUTO_INCREMENT PRIMARY KEY, `warehouse_id` INT NOT NULL, `code` varchar not null, `name` varchar not null, `purpose` varchar, `is_active` tinyint(1) not null default '1', `deleted_at` datetime, `created_at` datetime, `updated_at` datetime, foreign key(`warehouse_id`) references `warehouses`(`id`) on delete cascade);

INSERT INTO `warehouse_zones` (`id`, `warehouse_id`, `code`, `name`, `purpose`, `is_active`, `deleted_at`, `created_at`, `updated_at`) VALUES
('1', '1', 'ZONE-A', 'Zona A - Penyimpanan Utama', 'Penyimpanan', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('2', '1', 'ZONE-B', 'Zona B - Penyimpanan Sekunder', 'Penyimpanan', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('3', '2', 'ZONE-A', 'Zona A - Penyimpanan Utama', 'Penyimpanan', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('4', '2', 'ZONE-B', 'Zona B - Penyimpanan Sekunder', 'Penyimpanan', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('5', '3', 'ZONE-A', 'Zona A - Penyimpanan Utama', 'Penyimpanan', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('6', '3', 'ZONE-B', 'Zona B - Penyimpanan Sekunder', 'Penyimpanan', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('7', '4', 'ZONE-A', 'Zona A - Penyimpanan Utama', 'Penyimpanan', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('8', '4', 'ZONE-B', 'Zona B - Penyimpanan Sekunder', 'Penyimpanan', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56');

DROP TABLE IF EXISTS `warehouses`;
CREATE TABLE `warehouses` (`id` INT AUTO_INCREMENT PRIMARY KEY, `code` varchar not null, `name` varchar not null, `type` varchar not null default 'raw_material', `manager` varchar, `address` text, `capacity` numeric not null default '0', `capacity_unit` varchar not null default 'palet', `is_active` tinyint(1) not null default '1', `deleted_at` datetime, `created_at` datetime, `updated_at` datetime);

INSERT INTO `warehouses` (`id`, `code`, `name`, `type`, `manager`, `address`, `capacity`, `capacity_unit`, `is_active`, `deleted_at`, `created_at`, `updated_at`) VALUES
('1', 'GDG-RAW', 'Gudang Bahan Baku', 'raw_material', 'Budi Santoso', NULL, '5000', 'palet', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('2', 'GDG-QA', 'Gudang Karantina', 'quarantine', 'Siti Aminah', NULL, '1000', 'palet', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('3', 'GDG-PRD', 'Gudang Produksi', 'production', 'Ahmad Fauzi', NULL, '3000', 'palet', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56'),
('4', 'GDG-FG', 'Gudang Barang Jadi', 'finished_goods', 'Rina Wati', NULL, '4000', 'palet', '1', NULL, '2026-08-06 10:43:56', '2026-08-06 10:43:56');

SET FOREIGN_KEY_CHECKS=1;
