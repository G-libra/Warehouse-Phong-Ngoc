SET NAMES utf8mb4;
USE `warehouse_app`;
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE order_items;
TRUNCATE TABLE orders;
TRUNCATE TABLE stock_movements;
TRUNCATE TABLE inventory;
TRUNCATE TABLE products;
TRUNCATE TABLE customers;
TRUNCATE TABLE suppliers;
TRUNCATE TABLE categories;
TRUNCATE TABLE users;
TRUNCATE TABLE settings;
SET FOREIGN_KEY_CHECKS = 1;

-- Demo accounts: admin/admin123, manager1/manager123, cashier1/cashier123
INSERT INTO users (id, username, password_hash, full_name, email, phone, role, status) VALUES
(1, 'admin', '$2b$10$bByIA6NzoUtp9JA8CuA0UOQ7ooBCzXV64dBtU5hgPQjRWihHooy3.', 'Quản trị viên', 'admin@shop.vn', '0909000001', 'admin', 'active'),
(2, 'manager1', '$2b$10$Psi3Wfjk1ja0veA3xJoK/e6eHCYV63AiJYSWCzz9SHB/sm97CI6ra', 'Nguyễn Quản Lý', 'manager1@shop.vn', '0909000002', 'manager', 'active'),
(3, 'cashier1', '$2b$10$iZ3/Om7HB7cW9XNJ/Wuf7.WnPtHtJFD9KZM8eyKANnAyLDgkfLalS', 'Trần Thu Ngân', 'cashier1@shop.vn', '0909000003', 'cashier', 'active');

INSERT INTO categories (id, name, slug, parent_id, description) VALUES
(1, 'Đồ uống', 'do-uong', NULL, 'Nước ngọt, nước suối, bia, cà phê đóng lon'),
(2, 'Bánh kẹo', 'banh-keo', NULL, 'Snack, bánh quy, kẹo, socola'),
(3, 'Thực phẩm khô', 'thuc-pham-kho', NULL, 'Gạo, mì, gia vị, đồ hộp'),
(4, 'Hóa phẩm - Gia dụng', 'hoa-pham-gia-dung', NULL, 'Nước giặt, nước rửa chén, giấy vệ sinh'),
(5, 'Văn phòng phẩm', 'van-phong-pham', NULL, 'Sổ, bút, giấy in, dụng cụ học sinh');

INSERT INTO suppliers (id, name, phone, email, address, tax_code, status) VALUES
(1, 'Cty TNHH Thực phẩm An Phát', '0281234567', 'cskh@anphat.vn', '12 Lê Lợi, Q.1, TP.HCM', '0301234567', 'active'),
(2, 'Cty CP Bánh kẹo Hải Hà', '0243456789', 'sales@haiha.vn', '25 Trương Định, Hà Nội', '0100987654', 'active'),
(3, 'Cty TNHH Hóa phẩm Sài Gòn', '0287654321', 'info@hoaphamsg.vn', '8 Nguyễn Trãi, Q.5, TP.HCM', '0305566778', 'active'),
(4, 'Cty CP Văn phòng phẩm Thiên Long', '0283344556', 'order@thienlong.vn', '70 Lạc Long Quân, TP.HCM', '0302233445', 'active');

INSERT INTO customers (id, name, phone, email, address, loyalty_points, total_spent, created_at) VALUES
(1, 'Nguyễn Văn An', '0901111222', 'an.nguyen@gmail.com', '12 Nguyễn Huệ, TP.HCM', 2, 25000, DATE_SUB(NOW(), INTERVAL 60 DAY)),
(2, 'Trần Thị Bích', '0902222333', 'bich.tran@gmail.com', '45 Hai Bà Trưng, TP.HCM', 13, 130000, DATE_SUB(NOW(), INTERVAL 60 DAY)),
(3, 'Lê Hoàng Cường', '0903333444', NULL, '8 Điện Biên Phủ, TP.HCM', 9, 90000, DATE_SUB(NOW(), INTERVAL 60 DAY)),
(4, 'Phạm Thu Dung', '0904444555', 'dung.pham@gmail.com', '30 Cách Mạng Tháng 8, TP.HCM', 44, 445000, DATE_SUB(NOW(), INTERVAL 60 DAY)),
(5, 'Đỗ Minh Em', '0905555666', NULL, '5 Pasteur, TP.HCM', 0, 0, DATE_SUB(NOW(), INTERVAL 60 DAY)),
(6, 'Vũ Thị Phương', '0906666777', 'phuong.vu@gmail.com', '19 Nam Kỳ Khởi Nghĩa, TP.HCM', 0, 0, DATE_SUB(NOW(), INTERVAL 60 DAY));

INSERT INTO products (id, sku, barcode, name, category_id, supplier_id, unit, cost_price, sell_price, status) VALUES
(1, 'SP-0001', '8930000000001', 'Nước suối Aquafina 500ml', 1, 1, 'chai', 3500, 6000, 'active'),
(2, 'SP-0002', '8930000000002', 'Coca-Cola lon 330ml', 1, 1, 'lon', 6000, 10000, 'active'),
(3, 'SP-0003', '8930000000003', 'Cà phê sữa đá lon 185ml', 1, 1, 'lon', 8000, 13000, 'active'),
(4, 'SP-0004', '8930000000004', 'Bia Tiger lon 330ml', 1, 1, 'lon', 12000, 18000, 'active'),
(5, 'SP-0005', '8930000000005', 'Trà xanh Không Độ 500ml', 1, 1, 'chai', 6500, 11000, 'active'),
(6, 'SP-0006', '8930000000006', 'Snack khoai tây Oishi 40g', 2, 2, 'gói', 5000, 9000, 'active'),
(7, 'SP-0007', '8930000000007', 'Bánh quy Cosy hộp 300g', 2, 2, 'hộp', 22000, 35000, 'active'),
(8, 'SP-0008', '8930000000008', 'Kẹo dẻo Chupa Chups gói 90g', 2, 2, 'gói', 15000, 25000, 'active'),
(9, 'SP-0009', '8930000000009', 'Socola KitKat thanh 41.5g', 2, 2, 'thanh', 9000, 15000, 'active'),
(10, 'SP-0010', '8930000000010', 'Bánh Chocopie hộp 12 cái', 2, 2, 'hộp', 38000, 55000, 'active'),
(11, 'SP-0011', '8930000000011', 'Gạo ST25 túi 5kg', 3, 1, 'túi', 135000, 165000, 'active'),
(12, 'SP-0012', '8930000000012', 'Mì Hảo Hảo tôm chua cay (thùng 30)', 3, 1, 'thùng', 108000, 135000, 'active'),
(13, 'SP-0013', '8930000000013', 'Nước mắm Nam Ngư 500ml', 3, 1, 'chai', 22000, 32000, 'active'),
(14, 'SP-0014', '8930000000014', 'Dầu ăn Neptune 1L', 3, 1, 'chai', 45000, 58000, 'active'),
(15, 'SP-0015', '8930000000015', 'Đường trắng Biên Hòa 1kg', 3, 1, 'túi', 22000, 28000, 'active'),
(16, 'SP-0016', '8930000000016', 'Nước giặt Omo Matic 3.7kg', 4, 3, 'túi', 145000, 179000, 'active'),
(17, 'SP-0017', '8930000000017', 'Nước rửa chén Sunlight 750g', 4, 3, 'chai', 18000, 26000, 'active'),
(18, 'SP-0018', '8930000000018', 'Giấy vệ sinh Pulppy lốc 10 cuộn', 4, 3, 'lốc', 55000, 72000, 'active'),
(19, 'SP-0019', '8930000000019', 'Vở kẻ ngang Campus 96 trang', 5, 4, 'cuốn', 8000, 13000, 'active'),
(20, 'SP-0020', '8930000000020', 'Bút gel Thiên Long 0.5mm', 5, 4, 'cây', 3500, 6000, 'active');

INSERT INTO inventory (product_id, quantity, min_stock, max_stock, location) VALUES
(1, 75, 20, 300, 'Kho chính - A1-01'),
(2, 79, 20, 300, 'Kho chính - A1-02'),
(3, 79, 15, 200, 'Kho chính - A1-03'),
(4, 75, 24, 400, 'Kho chính - A1-04'),
(5, 77, 20, 300, 'Kho chính - A1-05'),
(6, 12, 10, 150, 'Kho chính - B1-01'),
(7, 78, 10, 120, 'Kho chính - B1-02'),
(8, 80, 10, 120, 'Kho chính - B1-03'),
(9, 77, 12, 150, 'Kho chính - B1-04'),
(10, 79, 8, 100, 'Kho chính - B1-05'),
(11, 79, 10, 100, 'Kho chính - C1-01'),
(12, 77, 5, 60, 'Kho chính - C1-02'),
(13, 17, 15, 150, 'Kho chính - C1-03'),
(14, 80, 12, 120, 'Kho chính - C1-04'),
(15, 80, 15, 150, 'Kho chính - C1-05'),
(16, 80, 8, 80, 'Kho chính - D1-01'),
(17, 80, 15, 150, 'Kho chính - D1-02'),
(18, 6, 10, 100, 'Kho chính - D1-03'),
(19, 79, 20, 200, 'Kho chính - E1-01'),
(20, 2, 24, 300, 'Kho chính - E1-02');

INSERT INTO stock_movements (product_id, type, quantity, unit_cost, ref_code, reason, note, user_id, created_at) VALUES
(1, 'IN', 80, 3500, 'PO-1000', 'purchase', 'Nhập kho đầu kỳ từ nhà cung cấp', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(2, 'IN', 80, 6000, 'PO-1001', 'purchase', 'Nhập kho đầu kỳ từ nhà cung cấp', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(3, 'IN', 80, 8000, 'PO-1002', 'purchase', 'Nhập kho đầu kỳ từ nhà cung cấp', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(4, 'IN', 80, 12000, 'PO-1003', 'purchase', 'Nhập kho đầu kỳ từ nhà cung cấp', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(5, 'IN', 80, 6500, 'PO-1004', 'purchase', 'Nhập kho đầu kỳ từ nhà cung cấp', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(6, 'IN', 14, 5000, 'PO-1005', 'purchase', 'Nhập kho đầu kỳ từ nhà cung cấp', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(7, 'IN', 80, 22000, 'PO-1006', 'purchase', 'Nhập kho đầu kỳ từ nhà cung cấp', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(8, 'IN', 80, 15000, 'PO-1007', 'purchase', 'Nhập kho đầu kỳ từ nhà cung cấp', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(9, 'IN', 80, 9000, 'PO-1008', 'purchase', 'Nhập kho đầu kỳ từ nhà cung cấp', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(10, 'IN', 80, 38000, 'PO-1009', 'purchase', 'Nhập kho đầu kỳ từ nhà cung cấp', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(11, 'IN', 80, 135000, 'PO-1010', 'purchase', 'Nhập kho đầu kỳ từ nhà cung cấp', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(12, 'IN', 80, 108000, 'PO-1011', 'purchase', 'Nhập kho đầu kỳ từ nhà cung cấp', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(13, 'IN', 18, 22000, 'PO-1012', 'purchase', 'Nhập kho đầu kỳ từ nhà cung cấp', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(14, 'IN', 80, 45000, 'PO-1013', 'purchase', 'Nhập kho đầu kỳ từ nhà cung cấp', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(15, 'IN', 80, 22000, 'PO-1014', 'purchase', 'Nhập kho đầu kỳ từ nhà cung cấp', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(16, 'IN', 80, 145000, 'PO-1015', 'purchase', 'Nhập kho đầu kỳ từ nhà cung cấp', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(17, 'IN', 80, 18000, 'PO-1016', 'purchase', 'Nhập kho đầu kỳ từ nhà cung cấp', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(18, 'IN', 9, 55000, 'PO-1017', 'purchase', 'Nhập kho đầu kỳ từ nhà cung cấp', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(19, 'IN', 80, 8000, 'PO-1018', 'purchase', 'Nhập kho đầu kỳ từ nhà cung cấp', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(20, 'IN', 4, 3500, 'PO-1019', 'purchase', 'Nhập kho đầu kỳ từ nhà cung cấp', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(18, 'OUT', 3, NULL, 'ORD-0010', 'sale', 'Bán hàng qua POS - đơn ORD-0010', 1, DATE_SUB(NOW(), INTERVAL 7 DAY)),
(19, 'OUT', 1, NULL, 'ORD-0010', 'sale', 'Bán hàng qua POS - đơn ORD-0010', 1, DATE_SUB(NOW(), INTERVAL 7 DAY)),
(20, 'OUT', 2, NULL, 'ORD-0010', 'sale', 'Bán hàng qua POS - đơn ORD-0010', 1, DATE_SUB(NOW(), INTERVAL 7 DAY)),
(16, 'OUT', 1, NULL, 'ORD-0009', 'sale', 'Bán hàng qua POS - đơn ORD-0009', 2, DATE_SUB(NOW(), INTERVAL 6 DAY)),
(17, 'OUT', 2, NULL, 'ORD-0009', 'sale', 'Bán hàng qua POS - đơn ORD-0009', 2, DATE_SUB(NOW(), INTERVAL 6 DAY)),
(6, 'OUT', 2, NULL, 'ORD-0006', 'sale', 'Bán hàng qua POS - đơn ORD-0006', 1, DATE_SUB(NOW(), INTERVAL 4 DAY)),
(12, 'OUT', 3, NULL, 'ORD-0006', 'sale', 'Bán hàng qua POS - đơn ORD-0006', 1, DATE_SUB(NOW(), INTERVAL 4 DAY)),
(13, 'OUT', 1, NULL, 'ORD-0006', 'sale', 'Bán hàng qua POS - đơn ORD-0006', 1, DATE_SUB(NOW(), INTERVAL 4 DAY)),
(9, 'OUT', 1, NULL, 'ORD-0005', 'sale', 'Bán hàng qua POS - đơn ORD-0005', 3, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(11, 'OUT', 1, NULL, 'ORD-0005', 'sale', 'Bán hàng qua POS - đơn ORD-0005', 3, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(4, 'OUT', 5, NULL, 'ORD-0004', 'sale', 'Bán hàng qua POS - đơn ORD-0004', 3, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(2, 'OUT', 1, NULL, 'ORD-0003', 'sale', 'Bán hàng qua POS - đơn ORD-0003', 2, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(7, 'OUT', 2, NULL, 'ORD-0003', 'sale', 'Bán hàng qua POS - đơn ORD-0003', 2, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(10, 'OUT', 1, NULL, 'ORD-0003', 'sale', 'Bán hàng qua POS - đơn ORD-0003', 2, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(1, 'OUT', 2, NULL, 'ORD-0001', 'sale', 'Bán hàng qua POS - đơn ORD-0001', 3, DATE_SUB(NOW(), INTERVAL 0 DAY)),
(3, 'OUT', 1, NULL, 'ORD-0001', 'sale', 'Bán hàng qua POS - đơn ORD-0001', 3, DATE_SUB(NOW(), INTERVAL 0 DAY)),
(5, 'OUT', 3, NULL, 'ORD-0002', 'sale', 'Bán hàng qua POS - đơn ORD-0002', 3, DATE_SUB(NOW(), INTERVAL 0 DAY)),
(16, 'IN', 1, NULL, 'ORD-0009', 'refund', 'Hoàn hàng - đơn ORD-0009 bị hủy sau khi đã thanh toán', 2, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(17, 'IN', 2, NULL, 'ORD-0009', 'refund', 'Hoàn hàng - đơn ORD-0009 bị hủy sau khi đã thanh toán', 2, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(1, 'ADJUST', 3, NULL, 'ADJ-0001', 'count', 'Kiểm kê định kỳ: lệch -3 do vỡ/hết hạn', 1, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(9, 'ADJUST', 2, NULL, 'ADJ-0002', 'count', 'Kiểm kê định kỳ: lệch -2, thiếu chưa rõ nguyên nhân', 1, DATE_SUB(NOW(), INTERVAL 1 DAY));

INSERT INTO orders (id, code, customer_id, user_id, subtotal, discount, tax, total, paid_amount, payment_method, status, note, created_at) VALUES
(1, 'ORD-0001', 1, 3, 25000, 0, 0, 25000, 25000, 'cash', 'paid', NULL, DATE_SUB(NOW(), INTERVAL 0 DAY)),
(2, 'ORD-0002', NULL, 3, 33000, 0, 0, 33000, 33000, 'cash', 'paid', NULL, DATE_SUB(NOW(), INTERVAL 0 DAY)),
(3, 'ORD-0003', 2, 2, 135000, 5000, 0, 130000, 130000, 'transfer', 'paid', NULL, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(4, 'ORD-0004', 3, 3, 90000, 0, 0, 90000, 90000, 'cash', 'paid', NULL, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(5, 'ORD-0005', NULL, 3, 180000, 0, 0, 180000, 180000, 'card', 'paid', NULL, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(6, 'ORD-0006', 4, 1, 455000, 10000, 0, 445000, 445000, 'cash', 'paid', NULL, DATE_SUB(NOW(), INTERVAL 4 DAY)),
(7, 'ORD-0007', 5, 3, 56000, 0, 0, 56000, 0, 'cash', 'pending', NULL, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(8, 'ORD-0008', 1, 3, 83000, 0, 0, 83000, 0, 'transfer', 'cancelled', 'Khách đổi ý, hủy trước khi thanh toán', DATE_SUB(NOW(), INTERVAL 6 DAY)),
(9, 'ORD-0009', 6, 2, 231000, 0, 0, 231000, 231000, 'cash', 'refunded', 'Hoàn trả toàn bộ đơn hàng theo yêu cầu khách', DATE_SUB(NOW(), INTERVAL 6 DAY)),
(10, 'ORD-0010', NULL, 1, 241000, 0, 0, 241000, 241000, 'cash', 'paid', NULL, DATE_SUB(NOW(), INTERVAL 7 DAY));

INSERT INTO order_items (order_id, product_id, quantity, unit_price, discount, subtotal) VALUES
(1, 1, 2, 6000, 0, 12000),
(1, 3, 1, 13000, 0, 13000),
(2, 5, 3, 11000, 0, 33000),
(3, 2, 1, 10000, 0, 10000),
(3, 7, 2, 35000, 0, 70000),
(3, 10, 1, 55000, 0, 55000),
(4, 4, 5, 18000, 0, 90000),
(5, 9, 1, 15000, 0, 15000),
(5, 11, 1, 165000, 0, 165000),
(6, 6, 2, 9000, 0, 18000),
(6, 12, 3, 135000, 0, 405000),
(6, 13, 1, 32000, 0, 32000),
(7, 15, 2, 28000, 0, 56000),
(8, 8, 1, 25000, 0, 25000),
(8, 14, 1, 58000, 0, 58000),
(9, 16, 1, 179000, 0, 179000),
(9, 17, 2, 26000, 0, 52000),
(10, 18, 3, 72000, 0, 216000),
(10, 19, 1, 13000, 0, 13000),
(10, 20, 2, 6000, 0, 12000);

INSERT INTO settings (setting_key, setting_value) VALUES
('shop_name', 'Công Ty TNHH Phong Ngọc'),
('shop_address', '168 Lý Thường Kiệt, Q.10, TP.HCM'),
('shop_phone', '0281122334'),
('shop_email', 'cskh@minhphat.vn'),
('shop_tax_code', '0312345678'),
('shop_logo', ''),
('invoice_footer', 'Cảm ơn quý khách đã mua hàng! Hàng đã mua chỉ đổi trong 7 ngày.'),
('invoice_paper_size', 'K80'),
('currency_symbol', '₫');

