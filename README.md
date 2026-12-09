# JVS — Thiết bị Giáo dục & Văn phòng

Website B2B giới thiệu sản phẩm và giải pháp thiết bị giáo dục, thiết bị văn phòng cho JVS, xây dựng trên nền tảng **WordPress + WooCommerce** và chạy qua **Docker**.

## Môi trường & Dịch vụ Docker

- **WordPress (`jvs_wp_app`)**: `wordpress:7.1.5-php8.3-apache` — `http://wordpress.local:8090`
- **Database (`jvs_wp_db`)**: MySQL 8
- **phpMyAdmin (`jvs_wp_phpmyadmin`)**: `http://localhost:8081`

Khởi động dự án:

```powershell
docker compose up -d
```

## Cấu trúc giao diện (`blocksy-child`)

Giao diện sử dụng child theme `wp-content/themes/blocksy-child/` trên nền **Blocksy**, viết bằng **CSS thuần** (không dùng Tailwind hay framework CSS ngoài).

- `front-page.php`: Bố cục trang chủ gồm 12 khối theo thiết kế B2B.
- `header.php`, `footer.php`: Header 2 hàng (tìm kiếm theo tên/model/thương hiệu, hotline, báo giá, menu) và Footer 4 cột.
- `template-parts/home/`: Các phần nội dung tĩnh/cấu hình được của trang chủ (`hero-bento.php`, `commitments.php`, `solutions.php`, `process.php`, `cta-banner.php`).
- `inc/jvs-home-settings.php`: Trang cài đặt **JVS Trang chủ** trong WP Admin (6 tab) cho phép chỉnh sửa chữ, ảnh và thông tin liên hệ không cần chạm code.
- `inc/jvs-shortcodes.php`: Các shortcode lấy dữ liệu động từ WooCommerce và Bài viết (`[jvs_home_categories]`, `[jvs_home_products]`, `[jvs_home_projects]`, `[jvs_home_news]`, `[jvs_home_brands]`).
- `assets/css/`: `jvs-layout.css` và `jvs-home.css`.

## Quản trị & Khóa phiên bản

- `Dockerfile`: Cố định image `wordpress:7.1.5-php8.3-apache`.
- `wp-config.php`: Khóa cập nhật tự động và khóa cài/sửa plugin, theme từ trang quản trị (`DISALLOW_FILE_MODS`, `AUTOMATIC_UPDATER_DISABLED`, `WP_AUTO_UPDATE_CORE`).
- `wp-content/mu-plugins/disable-update-notices.php`: Ẩn thông báo cập nhật trong WP Admin.

## Chỉnh sửa nội dung (dành cho người quản trị)

1. Đăng nhập `wp-admin`.
2. Vào menu **JVS Trang chủ** để chỉnh Banner, 4 Cam kết, Giải pháp, Năng lực triển khai, Dự án & Thương hiệu, Liên hệ & Hotline.
3. Quản lý sản phẩm và danh mục tại **Products (WooCommerce)**; quản lý tin tức tại **Posts**.
