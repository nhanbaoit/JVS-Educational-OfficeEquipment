# Tiến độ công việc — JVS WordPress Local

## 2026-12-09 11:55 — Triển khai catalog sản phẩm B2B (/san-pham/)
- Đã làm:
  - Commit thay đổi trang Giới thiệu trên nhánh `Gioi_thieu` (`9fe426ea`) và tạo nhánh `San_pham`.
  - Tạo [jvs-catalog.php](file:///d:/JVS-Educational-OfficeEquipment/wp-content/themes/blocksy-child/inc/jvs-catalog.php): phân tách Danh mục & Thương hiệu từ `product_cat`, lọc OR trong nhóm / AND giữa các nhóm (`jvs_cat[]`, `jvs_brand[]`, `jvs_stock[]`), giữ ngữ cảnh archive/tìm kiếm, mở rộng tìm kiếm theo tên + `_sku` + `product_cat`/`product_tag`, định dạng giá WooCommerce (phân biệt `0` và chưa đặt giá -> `Liên hệ`), badge tồn kho độc lập, CTA báo giá trên trang chi tiết sản phẩm chưa có giá & pre-fill WPForms `#561` tại `/lien-he/`.
  - Tạo [jvs-catalog.css](file:///d:/JVS-Educational-OfficeEquipment/wp-content/themes/blocksy-child/assets/css/jvs-catalog.css): CSS thuần (Grid/Flexbox/Media Queries) phạm vi `.jvs-catalog`, 4 cột desktop / 3 cột tablet / 2 cột mobile, thanh Bộ lọc & Sắp xếp trên lưới ở mobile.
  - Tạo [archive-product.php](file:///d:/JVS-Educational-OfficeEquipment/wp-content/themes/blocksy-child/woocommerce/archive-product.php): template catalog dùng chung header/footer JVS, breadcrumb, H1 `Danh mục thiết bị B2B`, sidebar lọc, toolbar số kết quả + sắp xếp, lưới thẻ sản phẩm, trạng thái trống và phân trang.
  - Cập nhật [functions.php](file:///d:/JVS-Educational-OfficeEquipment/wp-content/themes/blocksy-child/functions.php): nạp `inc/jvs-catalog.php`, enqueue `jvs-catalog.css` có điều kiện, tắt Blocksy hero mặc định trên trang catalog.
- Đã kiểm tra:
  - `php -l` trên `functions.php`, `inc/jvs-catalog.php`, `woocommerce/archive-product.php`: không có lỗi cú pháp.
  - Script PHP kiểm tra truy vấn tìm kiếm `AYX402` (1 kết quả), `A6510` (1 kết quả), `Ricoh` (16 kết quả) và logic giá (`0` -> `0₫`, rỗng -> `Liên hệ`, giá khuyến mại): đạt.
- Đang dở: Giao việc kiểm thử giao diện & luồng thực tế trên trình duyệt (`1440px`, `768px`, `390px`, lọc, sắp xếp, phân trang, trạng thái trống, CTA báo giá) cho subagent `browser` (`af5c22ae-bebe-49d7-b03b-cde9254d4642`) — trạng thái: **đang chờ**.
- Bước tiếp theo: Nhận kết quả kiểm thử từ subagent `browser`, xử lý lỗi phát sinh (nếu có), cập nhật `PROGRESS.md` và báo cáo nghiệm thu.

## 2026-12-09 13:38 — Sửa 3 lỗi phát hiện sau kiểm thử trình duyệt
- Đã làm:
  - Cập nhật [jvs-catalog.css](file:///d:/JVS-Educational-OfficeEquipment/wp-content/themes/blocksy-child/assets/css/jvs-catalog.css): thêm `min-width: 0` cho con của `.jvs-catalog-layout`, `overflow-x: clip` cho `.jvs-catalog`, `white-space: nowrap` cho `.jvs-sort-label`.
  - Cập nhật [jvs-catalog.php](file:///d:/JVS-Educational-OfficeEquipment/wp-content/themes/blocksy-child/inc/jvs-catalog.php): `rawurlencode` + `html_entity_decode` tham số `san-pham` và `model` trong CTA báo giá trang chi tiết để không bị cắt tại ký tự `&`.
- Đã kiểm tra: Đợt kiểm thử trước trên `browser` (`af5c22ae-bebe-49d7-b03b-cde9254d4642`) đạt các luồng 1440px, tìm kiếm `AYX402`/`A6510`/`Ricoh`, lọc nhiều nhóm + sắp xếp + trang 2 + tải lại, trạng thái trống & xóa bộ lọc trên shop/archive.
- Đang dở: Giao lại `browser` (`af5c22ae-bebe-49d7-b03b-cde9254d4642`) kiểm tra lại 3 điểm vừa sửa (`768px`/`390px` overflow, nhãn `Sắp xếp:`, pre-fill `& Phòng Họp`) — trạng thái: **đang chờ**.
- Bước tiếp theo: Nhận xác nhận từ `browser`, cập nhật `PROGRESS.md` và gửi báo cáo nghiệm thu cuối cùng.

## 2026-12-09 13:40 — Hoàn tất nghiệm thu trang Sản phẩm B2B (/san-pham/)
- Đã làm: Không có thay đổi thêm sau đợt sửa lúc 13:38.
- Đã kiểm tra:
  - `browser` (`af5c22ae-bebe-49d7-b03b-cde9254d4642`) xác nhận: `1440px` (`Sắp xếp:` trên 1 dòng), `768px` và `390px` (trước và sau khi mở `Bộ lọc`) không còn tràn ngang; CTA `Yêu cầu báo giá sản phẩm này` trên `Ricoh A6510` mã hóa `%26` đúng và điền đầy đủ tên sản phẩm vào WPForms tại `/lien-he/`.
- Đang dở: Không còn bước nào đang chờ.
- Bước tiếp theo: Sẵn sàng review diff trên nhánh `San_pham` và bổ sung dữ liệu ảnh/giá/SKU hoặc cấu hình trang `/yeu-cau-bao-gia/` nếu cần.

## 2026-12-09 13:48 — Điều chỉnh breakpoint tablet/laptop (<= 1180px) chống cắt lề phải
- Đã làm: Cập nhật [jvs-catalog.css](file:///d:/JVS-Educational-OfficeEquipment/wp-content/themes/blocksy-child/assets/css/jvs-catalog.css): thêm `min-width: 0` cho `.jvs-catalog-grid > *` và nới breakpoint 3 cột lên `@media (max-width: 1180px)` để màn hình laptop/DPI scaling 100%–150% không bị ép 4 cột gây cắt lề phải.
- Đã kiểm tra: Đã lưu file CSS; chưa chụp lại trình duyệt trên màn hình người dùng.
- Đang dở: Không.
- Bước tiếp theo: Người dùng tải lại trang `/san-pham/` (`Ctrl+F5`) để xác nhận hết cắt lề phải.
