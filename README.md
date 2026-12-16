## Công Ty TNHH Phong Ngọc — Warehouse, POS & Store Management Web App

Ứng dụng web quản lý kho hàng, bán hàng tại quầy (POS), đơn hàng và cửa hàng trực tuyến được xây dựng bằng PHP thuần theo kiến trúc MVC tự triển khai, sử dụng MySQL làm cơ sở dữ liệu.

Project hướng tới mô hình cửa hàng/doanh nghiệp có nhu cầu quản lý tập trung:

Sản phẩm, danh mục và nhà cung cấp

Tồn kho, nhập/xuất/điều chỉnh và lịch sử biến động kho

Bán hàng tại quầy bằng POS

Đơn hàng, thanh toán, hủy và hoàn trả

Khách hàng và điểm/giá trị mua hàng

Báo cáo doanh thu, lợi nhuận, sản phẩm bán chạy/chậm và định giá tồn kho

Tài khoản người dùng và phân quyền

Trang cửa hàng dành cho khách hàng, giỏ hàng và đặt hàng

Cấu hình thông tin doanh nghiệp/hóa đơn

Xuất dữ liệu Excel/PDF và tạo barcode sản phẩm

Tên ứng dụng hiện tại: Công Ty TNHH Phong Ngọc
Backend: PHP 8.2+
Database: MySQL 8.x / MariaDB tương thích
Kiến trúc: MVC + Front Controller + Router/Middleware tự xây dựng 

## 1. Tổng quan kiến trúc

Project không sử dụng Laravel, Symfony hoặc framework PHP lớn. Thay vào đó, ứng dụng tự triển khai các thành phần nền tảng cần thiết:

Browser
   │
   ├── HTML pages
   └── Fetch/AJAX → /api/*
             │
             ▼
      public/index.php
        Front Controller
             │
             ▼
        src/routes.php
             │
             ├── AuthMiddleware
             ├── RoleMiddleware
             └── CSRF validation
             │
             ▼
        Controllers
             │
        ┌────┴────┐
        ▼         ▼
     Models     Helpers/Core
        │
        ▼
      MySQL

Các lớp chính

Thành phần

Vai trò

public/index.php

Front Controller, điểm vào của toàn bộ request

src/routes.php

Khai báo page route và API route

src/Controllers/

Xử lý nghiệp vụ và điều phối request

src/Models/

Truy cập và thao tác dữ liệu MySQL

src/Core/

Database, Router, Request, Response, JWT, Auth, CSRF, Session, View, Logger...

src/Middleware/

Xác thực đăng nhập và phân quyền

src/Helpers/

Format, security, Excel, PDF, Mail...

src/Views/

Giao diện PHP server-rendered

public/assets/js/

Logic frontend và AJAX

database/

Schema và dữ liệu mẫu

storage/logs/

Log ứng dụng

## 2. Công nghệ sử dụng

Backend

PHP >= 8.3.15

PDO

MySQL / MariaDB

PHP Dotenv

JWT authentication

MVC architecture tự triển khai

Router và Middleware tự triển khai

CSRF protection

Prepared Statements

Password hashing

Frontend

Project không sử dụng Node.js/npm làm bước build bắt buộc. Các thư viện frontend được nạp qua CDN:

Tailwind CSS

Alpine.js

Chart.js

DataTables

Select2

SweetAlert2

jQuery

Google Fonts

Thư viện Composer

Các dependency chính hiện có trong composer.json:

Package

Mục đích

vlucas/phpdotenv

Đọc biến môi trường từ .env

firebase/php-jwt

Tạo và xác thực JWT

phpmailer/phpmailer

Gửi email

picqer/php-barcode-generator

Tạo barcode

dompdf/dompdf

Xuất PDF

phpoffice/phpspreadsheet

Import/export Excel

## 3. Yêu cầu môi trường

Bắt buộc

PHP 8.2 trở lên

MySQL 8.x hoặc MariaDB tương thích

Composer 2.x

PHP extensions:

pdo

json

mbstring

gd

Có thể kiểm tra:

php -v
composer --version
php -m
mysql --version

Kiểm tra riêng các extension:

php -m | findstr /I "pdo json mbstring gd"

Không bắt buộc

XAMPP

Node.js

npm

Laravel

Apache nếu chỉ chạy môi trường development bằng PHP server/router phù hợp

## 4. Cài đặt project

Bước 1 — Clone hoặc giải nén project

Ví dụ:

C:\warehouse-app

Sau đó mở thư mục bằng VS Code:

cd C:\warehouse-app
code .

Bước 2 — Cài Composer dependencies

Nếu thư mục vendor/ chưa có:

composer install

Nếu muốn cài lại dependency từ đầu:

composer install --no-interaction

Không cần chạy npm install vì project hiện không có quy trình build frontend bằng npm.

## 5. Cấu hình môi trường

Tạo file .env từ .env.example:

Copy-Item .env.example .env

Sau đó mở .env và cấu hình.

Ví dụ cấu hình development:

APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8080
APP_NAME="Công Ty TNHH Phong Ngọc"
APP_TIMEZONE=Asia/Ho_Chi_Minh

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=warehouse_app
DB_USERNAME=warehouse_user
DB_PASSWORD=your_database_password

JWT_SECRET=your_long_random_secret
JWT_TTL_SECONDS=28800

AUTH_COOKIE_NAME=auth_token
AUTH_COOKIE_SECURE=false

MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=no-reply@example.com
MAIL_FROM_NAME="Công Ty TNHH Phong Ngọc"

UPLOAD_MAX_SIZE_MB=2

Tạo JWT secret

Không sử dụng chuỗi ngắn hoặc dễ đoán.

php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"

Copy kết quả vào:

JWT_SECRET=...

Lưu ý

Không commit .env lên Git.

File .env chứa:

Database password

JWT secret

SMTP password

Các thông tin môi trường khác

## 6. Tạo database

Project sử dụng database:

warehouse_app

Schema nằm tại:

database/schema.sql

Dữ liệu mẫu nằm tại:

database/seed.sql

Cách 1 — MySQL CLI

Tạo database/schema:

mysql -u root -p < database/schema.sql

Sau đó import dữ liệu mẫu:

mysql --default-character-set=utf8mb4 -u root -p warehouse_app < database/seed.sql

Nếu sử dụng tài khoản database riêng:

mysql --default-character-set=utf8mb4 -u warehouse_user -p warehouse_app < database/seed.sql

seed.sql có TRUNCATE và reset dữ liệu mẫu. Không chạy file này trên database production có dữ liệu thật.

Kiểm tra database

USE warehouse_app;
SHOW TABLES;

Các bảng chính:

users
password_resets
categories
suppliers
customers
products
inventory
stock_movements
orders
order_items
settings

## 7. Encoding tiếng Việt

Database sử dụng:

utf8mb4
utf8mb4_unicode_ci

Khi import dữ liệu tiếng Việt bằng MySQL CLI nên sử dụng:

mysql --default-character-set=utf8mb4 ...

Nếu terminal hiển thị tiếng Việt sai nhưng dữ liệu trong ứng dụng đúng, vấn đề thường nằm ở encoding của terminal/client chứ không nhất thiết nằm ở database.

## 8. Chạy ứng dụng

Khuyến nghị: Apache

Project có sẵn:

.htaccess
public/.htaccess

DocumentRoot nên trỏ trực tiếp vào:

C:\warehouse-app\public

Ví dụ:

DocumentRoot "C:/warehouse-app/public"

Apache cần bật:

mod_rewrite

AllowOverride All cho thư mục public

public/.htaccess sẽ:

Cho phép truy cập trực tiếp các file tĩnh tồn tại.

Chuyển các request còn lại về public/index.php.

Ví dụ:

http://localhost:8080/
http://localhost:8080/products
http://localhost:8080/pos
http://localhost:8080/api/products

PHP built-in server

Lưu ý: PHP built-in server không tự đọc .htaccess.

Vì vậy không nên mặc định chạy:

php -S localhost:8080 -t public

nếu chưa có router script xử lý fallback.

Nếu muốn development bằng PHP built-in server, có thể tạo tạm file:

public/router.php

với logic tương đương:

<?php

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $path;

if ($path !== '/' && is_file($file)) {
    return false;
}

require __DIR__ . '/index.php';

Sau đó chạy:

php -S localhost:8080 -t public public/router.php

Mở:

# http://localhost:8080 #

router.php chỉ phục vụ development. Khi triển khai Apache/Nginx, nên cấu hình web server đúng cách và đặt DocumentRoot vào public/.

## 9. Đăng nhập demo

Sau khi import seed.sql, project có các tài khoản demo:

Username

Password

Role

admin

admin123

Admin

manager1

manager123

Manager

cashier1

cashier123

Cashier

Đây chỉ là tài khoản phục vụ development/demo.

Không sử dụng mật khẩu này trên production.

## 10. Hệ thống phân quyền

Project có các role:

admin
manager
cashier
viewer
customer

Admin

Có quyền quản trị toàn hệ thống:

Dashboard

Sản phẩm

Danh mục

Nhà cung cấp

Khách hàng

Kho

POS

Đơn hàng

Báo cáo

Người dùng

Tài khoản

Cài đặt

Manager

Có quyền nghiệp vụ back-office nhưng không quản trị người dùng/cài đặt hệ thống.

Các nhóm chính:

Sản phẩm

Danh mục

Nhà cung cấp

Khách hàng

Kho

POS

Đơn hàng

Báo cáo

Cashier

Tập trung vào nghiệp vụ bán hàng:

Sản phẩm

POS

Khách hàng

Đơn hàng

Tài khoản cá nhân

Các chức năng quản trị kho, báo cáo, người dùng... được giới hạn theo middleware.

Customer

Tài khoản dành cho khách hàng:

Xem sản phẩm

Giỏ hàng

Đặt hàng

Quản lý tài khoản

Viewer

Role được hệ thống hỗ trợ trong model/routing cho các nhu cầu xem dữ liệu, tùy chức năng cụ thể.

## 11. Các chức năng chính

11.1 Dashboard

Trang:

/

Dashboard quản trị hiển thị các chỉ số tổng quan và dữ liệu hoạt động gần đây.

* * 11.2 Quản lý sản phẩm

Trang:

/products

API chính:

GET    /api/products
GET    /api/products/{id}
GET    /api/products/lookup
POST   /api/products
PUT    /api/products/{id}
DELETE /api/products/{id}
GET    /api/products/export

Chức năng:

Danh sách sản phẩm

SKU

Barcode

Giá vốn

Giá bán

Danh mục

Nhà cung cấp

Đơn vị tính

Trạng thái

Mô tả

Ảnh sản phẩm

Upload ảnh

Tìm sản phẩm bằng barcode

Xuất Excel

Tạo ảnh barcode

* * 11.3 Danh mục

Trang:

/categories

Hỗ trợ:

Xem danh mục

Thêm

Sửa

Xóa

Danh mục cha/con

Mô tả

* * 11.4 Nhà cung cấp

Trang:

/suppliers
/suppliers/{id}

Lưu:

Tên nhà cung cấp

Điện thoại

Email

Địa chỉ

Mã số thuế

Ghi chú

Trạng thái

* * 11.5 Khách hàng

Trang:

/customers
/customers/{id}

Lưu:

Họ tên

Số điện thoại

Email

Địa chỉ

Điểm tích lũy

Tổng chi tiêu

* * 11.6 Quản lý kho

Các trang:

/inventory
/inventory/import
/inventory/export
/inventory/adjust

API:

GET  /api/inventory
GET  /api/inventory/low-stock
POST /api/inventory/import
POST /api/inventory/export
POST /api/inventory/adjust
GET  /api/stock-movements

Hệ thống theo dõi:

Số lượng tồn

Mức tồn tối thiểu

Mức tồn tối đa

Vị trí hàng

Nhập kho

Xuất kho

Điều chỉnh tồn

Lịch sử biến động

Sản phẩm sắp hết hàng

Import/export dữ liệu

* * 11.7 POS — bán hàng tại quầy

Trang:

/pos

API:

GET  /api/pos/products
GET  /api/pos/customers
POST /api/orders

POS hỗ trợ:

Tìm sản phẩm

Tìm theo barcode

Chọn khách hàng

Thêm sản phẩm vào giỏ

Thay đổi số lượng

Tính tổng tiền

Thanh toán

Tạo đơn hàng

Cập nhật tồn kho

Các phương thức thanh toán được model hóa:

cash
card
transfer

* * 11.8 Đơn hàng 

Trang:

/orders
/orders/{id}

API:

GET  /api/orders
GET  /api/orders/{id}
POST /api/orders/{id}/confirm
POST /api/orders/{id}/cancel
POST /api/orders/{id}/refund

Trạng thái đơn:

pending
paid
cancelled
refunded

Hỗ trợ:

Xem danh sách

Xem chi tiết

Xác nhận thanh toán

Hủy đơn

Hoàn trả

Phân quyền xem đơn theo role

## 12. Cửa hàng dành cho khách hàng

Project có phần giao diện customer-facing bên cạnh back-office.

Các trang:

/about
/contact
/cart
/policies/1
/policies/2
/policies/3
/policies/4
/policies/5

Các chính sách tương ứng gồm:

Thanh toán
Vận chuyển
Đổi trả
Bảo mật
Điều khoản

Khách hàng có thể:

Xem sản phẩm.

Thêm sản phẩm vào giỏ.

Đăng ký tài khoản.

Đăng nhập.

Đặt hàng.

API đặt hàng của customer:

POST /api/customer/orders

## 13. Xác thực và tài khoản

Project sử dụng JWT.

JWT được lưu trong cookie:

httpOnly

Tên cookie mặc định:

auth_token

JWT TTL mặc định:

28800 seconds

Tương đương khoảng:

8 giờ

Ngoài JWT, hệ thống vẫn sử dụng session cho các thành phần phụ trợ như CSRF/flash state; session không phải nguồn chính để xác định trạng thái đăng nhập.

Các chức năng xác thực

/login
/register
/reset-password
/logout

API:

POST /api/auth/login
POST /api/auth/forgot-password
POST /api/auth/verify-password-reset-otp
POST /api/auth/reset-password
GET  /api/auth/me
POST /api/auth/logout

## 14. Quên mật khẩu

Luồng reset password sử dụng:

Forgot password
      ↓
Gửi OTP/email
      ↓
Verify OTP
      ↓
Đặt mật khẩu mới

Cấu hình SMTP nằm trong .env:

MAIL_HOST=
MAIL_PORT=
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=
MAIL_FROM_ADDRESS=
MAIL_FROM_NAME=

Nếu SMTP chưa được cấu hình chính xác, chức năng gửi email reset password sẽ không hoạt động như môi trường production.

## 15. Quản lý tài khoản cá nhân

Trang:

/account

API:

GET /api/account
PUT /api/account
PUT /api/account/password

Hỗ trợ:

Xem thông tin tài khoản

Cập nhật thông tin cá nhân

Đổi mật khẩu

## 16. Quản lý người dùng

Chỉ Admin có quyền truy cập:

/users
/users/create
/users/{id}/edit

API:

GET    /api/users
POST   /api/users
PUT    /api/users/{id}
DELETE /api/users/{id}

Admin có thể quản lý:

Username

Họ tên

Email

Điện thoại

Role

Status

Mật khẩu

## 17. Báo cáo

Các trang:

/reports/revenue
/reports/profit
/reports/top-products

Doanh thu

API:

GET /api/reports/revenue
GET /api/reports/revenue-summary

Có thể xuất:

Excel
PDF

Lợi nhuận

API:

GET /api/reports/profit

Có thể xuất:

Excel
PDF

Sản phẩm bán chạy

API:

GET /api/reports/top-products

Có thể xuất:

Excel
PDF

Sản phẩm bán chậm

GET /api/reports/slow-products

Định giá tồn kho

GET /api/reports/inventory-valuation

## 18. Database model

Các bảng chính:

users
 │
 ├── customers
 │
 └── orders
       │
       └── order_items
              │
              └── products
                    ├── categories
                    ├── suppliers
                    └── inventory
                           │
                           └── stock_movements

settings
password_resets

users

Quản lý tài khoản hệ thống.

password_resets

Lưu token reset password đã hash, thời hạn và trạng thái sử dụng.

categories

Danh mục sản phẩm, hỗ trợ danh mục cha/con.

suppliers

Nhà cung cấp.

customers

Khách hàng và thông tin tích lũy.

products

Thông tin hàng hóa.

inventory

Tồn kho hiện tại của từng sản phẩm.

stock_movements

Lịch sử:

IN
OUT
ADJUST

orders

Thông tin đơn hàng.

order_items

Chi tiết từng sản phẩm trong đơn.

settings

Cấu hình doanh nghiệp/hóa đơn theo mô hình key/value.

## 19. Cấu trúc thư mục

warehouse-app/
│
├── .env
├── .env.example
├── .htaccess
├── composer.json
├── composer.lock
├── README.md
│
├── config/
│   └── config.php
│
├── database/
│   ├── schema.sql
│   └── seed.sql
│
├── public/
│   ├── .htaccess
│   ├── index.php
│   │
│   └── assets/
│       ├── css/
│       │   └── style.css
│       ├── js/
│       │   ├── api.js
│       │   ├── app.js
│       │   ├── inventory.js
│       │   ├── order.js
│       │   ├── pos.js
│       │   ├── product.js
│       │   └── report.js
│       │
│       ├── images/
│       │   └── bank-qr.png
│       │
│       └── uploads/
│           └── products/
│
├── src/
│   ├── Controllers/
│   ├── Core/
│   ├── Helpers/
│   ├── Middleware/
│   ├── Models/
│   ├── Views/
│   └── routes.php
│
├── storage/
│   └── logs/
│       └── app.log
│
└── vendor/

## 20. Frontend JavaScript

Các file JS chính:

File

Vai trò

api.js

Helper giao tiếp API

app.js

Logic dùng chung của ứng dụng

inventory.js

Logic quản lý kho

order.js

Logic đơn hàng

pos.js

Logic POS

product.js

Logic sản phẩm

report.js

Logic báo cáo

Frontend giao tiếp với backend chủ yếu bằng fetch() và các API dưới /api/*.

## 21. Upload ảnh sản phẩm

Ảnh sản phẩm được lưu tại:

public/assets/uploads/products/

Giới hạn mặc định:

UPLOAD_MAX_SIZE_MB=2

Thư mục upload có .htaccess riêng để hạn chế việc thực thi file upload như PHP.

Không nên upload các file tùy ý lên thư mục này trong môi trường production.

## 22. Bảo mật

Project đã triển khai một số lớp bảo vệ:

Authentication

JWT được xác thực qua middleware.

Authorization

RoleMiddleware kiểm tra role trước các chức năng nhạy cảm.

CSRF

Các request thay đổi dữ liệu:

POST
PUT
DELETE
PATCH

được kiểm tra CSRF token khi request yêu cầu authentication.

Token có thể được gửi qua:

X-CSRF-Token

hoặc:

_csrf

Database

Ứng dụng sử dụng PDO và prepared statements cho truy vấn database.

Password

Mật khẩu không được lưu dạng plaintext; database lưu password hash.

Upload

Có giới hạn kích thước upload và quy tắc bảo vệ thư mục upload.

Error logging

Lỗi được ghi vào:

storage/logs/app.log

## 23. Cấu hình production

Trước khi đưa hệ thống vào production, cần kiểm tra tối thiểu:

APP_ENV=production
APP_DEBUG=false
AUTH_COOKIE_SECURE=true

và bắt buộc sử dụng HTTPS.

Ngoài ra nên:

Đổi toàn bộ mật khẩu demo.

Tạo JWT secret mới và đủ dài.

Không public .env.

Không bật debug trên production.

Backup database định kỳ.

Giới hạn quyền database user.

Cấu hình HTTPS.

Kiểm tra SMTP.

Kiểm tra quyền ghi storage/logs.

Kiểm tra quyền ghi public/assets/uploads/products.

Không commit vendor/ nếu repository sử dụng Composer chuẩn.

Không dùng dữ liệu seed.sql cho database production.

## 24. Những giới hạn kiến trúc hiện tại

* 24.1 Single warehouse

Bảng inventory hiện tại có:

product_id
quantity
min_stock
max_stock
location

Mỗi sản phẩm chỉ có một record tồn kho.

Nếu mở rộng thành nhiều kho/chi nhánh, nên thiết kế:

warehouses
inventory
    warehouse_id
    product_id
    quantity

* 24.2 Giá vốn trong báo cáo lợi nhuận

order_items lưu giá bán tại thời điểm giao dịch nhưng chưa lưu snapshot giá vốn tại thời điểm bán.

Do đó nếu:

cost_price

của sản phẩm thay đổi sau khi bán, việc tính lợi nhuận lịch sử có thể không phản ánh chính xác giá vốn thực tế tại thời điểm giao dịch.

Nếu yêu cầu kế toán chính xác hơn, nên bổ sung:

order_items.cost_price

hoặc một cơ chế cost layer/average costing phù hợp.

* 24.3 Import Excel

Import Excel hiện được thiết kế theo cấu trúc cột mà ứng dụng mong đợi.

Nếu muốn cho người dùng tự mapping:

Tên sản phẩm → Product Name
Mã SKU → SKU
Giá bán → Sell Price
...

cần bổ sung giao diện mapping column.

* 24.4 Email

PHPMailer đã được tích hợp, nhưng việc gửi email phụ thuộc vào SMTP thực tế được cấu hình trong .env.

* 24.5 Barcode

Project hỗ trợ tạo barcode và tra cứu barcode.

Luồng POS phù hợp với barcode scanner USB/Bluetooth hoạt động như bàn phím:

Scanner
   ↓
Barcode input
   ↓
Enter
   ↓
/api/products/lookup
   ↓
Product

## 25. Checklist chạy project lần đầu

Sau khi cài đặt, kiểm tra theo thứ tự:

[ ] PHP >= 8.2
[ ] Composer hoạt động
[ ] ext-pdo
[ ] ext-json
[ ] ext-mbstring
[ ] ext-gd
[ ] MySQL hoạt động
[ ] database/schema.sql đã import
[ ] database/seed.sql đã import
[ ] .env đã tạo
[ ] DB_USERNAME/DB_PASSWORD đúng
[ ] JWT_SECRET đã cấu hình
[ ] APP_URL đúng
[ ] web server trỏ vào public/

Sau đó kiểm tra:

[ ] /login
[ ] Đăng nhập admin
[ ] Dashboard
[ ] Products
[ ] Categories
[ ] Suppliers
[ ] Customers
[ ] Inventory
[ ] POS
[ ] Orders
[ ] Reports
[ ] Users
[ ] Settings
[ ] Account
[ ] Customer pages
[ ] Cart

## 26. Quy trình test nghiệp vụ cơ bản

Test 1 — Đăng nhập

admin / admin123

→ Đăng nhập thành công
→ Dashboard hiển thị.

Test 2 — Tạo sản phẩm

Products
→ Add product
→ nhập thông tin
→ lưu

Kiểm tra sản phẩm xuất hiện trong danh sách.

Test 3 — Nhập kho

Inventory
→ Import/Adjust
→ tăng tồn

Kiểm tra:

inventory.quantity
stock_movements

Test 4 — POS

POS
→ chọn sản phẩm
→ thêm vào cart
→ chọn khách hàng nếu cần
→ checkout

Kiểm tra:

orders
order_items
inventory
stock_movements

Test 5 — Hủy/hoàn đơn

Kiểm tra các trạng thái:

pending
paid
cancelled
refunded

và sự thay đổi tồn kho tương ứng.

Test 6 — Báo cáo

Kiểm tra:

Revenue
Profit
Top Products
Slow Products
Inventory Valuation

và thử export:

Excel
PDF

Test 7 — Phân quyền

Đăng nhập lần lượt:

admin
manager1
cashier1

xác nhận menu và API bị giới hạn đúng theo role.

## 27. Các URL quan trọng

Authentication

/login
/register
/reset-password
/logout

Back office

/
 /products
 /categories
 /suppliers
 /customers
 /inventory
 /orders
 /pos
 /reports/revenue
 /reports/profit
 /reports/top-products
 /users
 /account
 /settings

Customer-facing

/about
/contact
/cart
/policies/1
/policies/2
/policies/3
/policies/4
/policies/5

API

API chính bắt đầu bằng:

/api/*

Chi tiết route được khai báo tập trung tại:

src/routes.php

Đây là file nên được xem đầu tiên khi cần tìm:

URL

HTTP method

Controller

Middleware

Role requirement

## 28. Quy ước phát triển

Khi thêm một chức năng backend mới, nên đi theo luồng:

Route
  ↓
Middleware
  ↓
Controller
  ↓
Model
  ↓
Database

Nếu cần frontend:

View
  ↓
JavaScript
  ↓
/api/*
  ↓
Controller

Ví dụ thêm module mới

1. Tạo Model
2. Tạo Controller
3. Khai báo route trong src/routes.php
4. Thêm Middleware/Role nếu cần
5. Tạo View
6. Thêm JS nếu có AJAX
7. Cập nhật database schema nếu cần
8. Test CRUD
9. Test phân quyền
10. Test CSRF

## 29. Debug

Khi development:

APP_DEBUG=true

Log:

storage/logs/app.log

Khi production:

APP_DEBUG=false

Không nên hiển thị stack trace hoặc thông tin exception ra trình duyệt production.

## 30. Tài liệu kỹ thuật quan trọng

Nếu cần hiểu project nhanh, nên đọc theo thứ tự:

1. composer.json
2. .env.example
3. public/index.php
4. src/routes.php
5. src/Core/
6. src/Middleware/
7. src/Controllers/
8. src/Models/
9. src/Views/
10. public/assets/js/
11. database/schema.sql
12. database/seed.sql

Đặc biệt:

src/routes.php

là bản đồ chức năng của toàn hệ thống.

## 31. License

Project hiện được khai báo:

proprietary

theo composer.json.

Việc sử dụng, sao chép, phân phối hoặc triển khai project cần tuân theo quyền sở hữu và thỏa thuận của chủ dự án.

Tóm tắt

Đây là một web application quản lý cửa hàng tương đối đầy đủ với hai khu vực chính:

┌───────────────────────────────────────────┐
│            CUSTOMER / STORE               │
│ Products → Cart → Login → Order           │
└─────────────────────┬─────────────────────┘
                      │
                      ▼
┌───────────────────────────────────────────┐
│             BACK OFFICE                   │
│ Dashboard                                 │
│ Products / Categories / Suppliers          │
│ Inventory / Stock Movements                │
│ POS / Orders / Customers                   │
│ Reports / Users / Settings                 │
└─────────────────────┬─────────────────────┘
                      │
                      ▼
┌───────────────────────────────────────────┐
│                MYSQL                      │
│ users / products / inventory / orders     │
│ customers / suppliers / reports data      │
└───────────────────────────────────────────┘

## Kiến trúc hiện tại phù hợp cho đồ án, project học tập, prototype và hệ thống cửa hàng quy mô nhỏ–vừa. Nếu phát triển thành hệ thống production lớn hơn, các hướng ưu tiên nên là multi-warehouse, audit log, snapshot giá vốn, queue/background jobs, automated backup, rate limiting, 2FA và test tự động.