# GHI CHÚ LAB 3 – Trang 8, 9 (Function + hiển thị bảng sản phẩm)

> Không dùng Bootstrap – tự viết CSS trong `assets/styles.css`.
> Thứ tự làm: header.php → footer.php → styles.css → common.php → index.php

---

## PHẦN 1. SỬA TỪNG FILE

### 1. File `includes/header.php`
- [ ] Xóa 2 dòng cuối `</body>` và `</html>`.
- [ ] Menu: `Home` (active) – `Liên kết 1` – `Liên kết 2` (dropdown) – `Liên kết 3` (disabled).
- [ ] Trong `.submenu`, mỗi `<li>` phải có thẻ `<a>`: `<li><a href="#">Action</a></li>`.

### 2. File `includes/footer.php`
- [ ] Xóa phần đầu từ `<!DOCTYPE html>` đến `<body>`.
- [ ] Giữ `</body></html>` ở cuối (footer là nơi đóng trang).
- [ ] Bên trong `.footer-grid` phải có đúng 3 thẻ `<div>`:
  ```
  <footer class="footer">
    <div class="footer-grid">
      <div> Website PHP + mô tả </div>
      <div> Liên kết + ul </div>
      <div> Thông tin sinh viên </div>
    </div>
    <p class="copy">© ... </p>
  </footer>
  ```

### 3. File `assets/styles.css`
- [x] Dòng 43: `.menu a:hover, .menu a.active` (đã sửa)
- [x] Dòng 90: `.search button:hover` (đã sửa)
- [ ] Dòng 52–64: chuyển 4 dòng `background: #fff; min-width: 160px; border-radius: 6px; z-index: 10;`
      từ `.submenu a { }` **sang** `.submenu { }`.
- [ ] Thêm CSS bảng vào **cuối file** (sau phần `/* Responsive */` cũng được):
  ```css
  /* Bảng sản phẩm */
  .table { width: 100%; border-collapse: collapse; font-size: 14px; }
  .table th, .table td { border: 1px solid #dee2e6; padding: 8px; }
  .table thead th { background: #212529; color: #fff; text-align: left; }
  .table tbody tr:nth-child(odd) { background: #f2f2f2; }
  .table tbody tr:hover { background: #e9ecef; }
  .table tfoot td { background: #fff3cd; font-weight: bold; }
  .text-end    { text-align: right; }
  .text-center { text-align: center; }
  ```

### 4. File `functions/common.php`
- [ ] `formatPrice`: sửa `. "$currency"` thành `. " $currency"` (thêm khoảng trắng).
- [ ] `showProductTable`: đổi tham số `$product` thành `$products`.
- [ ] Sau dòng `<h3>` thêm: `echo "<table class='table'>";`
- [ ] Vòng lặp: `foreach ($products as $key => $product)`.
- [ ] Cuối vòng lặp: `echo "</tr>";` (đang ghi nhầm là `<tr>`).
- [ ] Ô số lượng: `<td class='text-center'>`.
- [ ] Ô giá: `"<td class='text-end'>" . formatPrice($product['price']) . "</td>"`.
- [ ] Dòng tổng cộng (5 cột):
  ```
  <td colspan='3' class='text-end'>Tổng cộng</td>
  <td class='text-center'>" . getTotalQuantity($products) . "</td>
  <td></td>
  ```

### 5. File `index.php`
- [ ] Dòng đầu trong `<?php`: `require_once __DIR__ . "/functions/common.php";`
- [ ] Tạo `$products_C1` (Laptop) và `$products_C2` (Phụ kiện), mỗi mảng 10 sản phẩm,
      mỗi sản phẩm có 4 key: `id`, `proname`, `quantity`, `price`.
- [ ] Trong `.container`:
  - section 1: `<?php showProductTable($products_C1, "Danh sách Laptop"); ?>`
  - section 2: `<?php showProductTable($products_C2, "Danh sách Phụ kiện"); ?>`
  - section 3: giữ lại 1 đoạn Lorem.

---

## PHẦN 2. GIẢI THÍCH CÂU LỆNH

### PHP
| Câu lệnh | Ý nghĩa |
|---|---|
| `require "file.php"` | Dán nội dung file vào vị trí gọi. File không tồn tại → **lỗi dừng chương trình**. |
| `include "file.php"` | Giống require nhưng file không tồn tại → chỉ **cảnh báo**, trang vẫn chạy tiếp. |
| `require_once` / `include_once` | Như trên nhưng chỉ nhúng **1 lần**, gọi lại sẽ bỏ qua (tránh lỗi khai báo hàm 2 lần). |
| `__DIR__` | Đường dẫn thư mục chứa file đang chạy → nhúng file không bị sai đường dẫn. |
| `function ten($a, $b = "đ")` | Khai báo hàm. `$b = "đ"` là **tham số mặc định**: không truyền thì lấy "đ". |
| `return` | Trả giá trị về cho nơi gọi hàm (không in ra màn hình). |
| `echo` | In trực tiếp ra trang HTML. |
| `foreach ($arr as $key => $value)` | Duyệt từng phần tử mảng; `$key` là chỉ số (0,1,2...), `$value` là phần tử. |
| `number_format($so, 0, ",", ".")` | Định dạng số: 0 chữ số thập phân, dấu `,` thập phân, dấu `.` ngăn nghìn → `16.500.000`. |
| `"chuỗi" . $bien . "chuỗi"` | Dấu `.` dùng để **nối chuỗi**. Muốn gọi hàm trong chuỗi phải đóng `"` → nối `.` → mở `"` lại. |
| `"<td>{$product['id']}</td>"` | Trong chuỗi `" "` có thể chèn **biến** bằng `{ }`, nhưng **không gọi được hàm**. |
| `<?= ... ?>` | Viết tắt của `<?php echo ... ?>`. |
| `date('Y')` | Lấy năm hiện tại. |

### CSS
| Thuộc tính | Ý nghĩa |
|---|---|
| `display: flex` | Xếp các phần tử con theo hàng ngang (navbar). |
| `flex: 1` | Phần tử chiếm hết khoảng trống còn lại (đẩy ô tìm kiếm sang phải). |
| `display: grid; grid-template-columns: 5fr 3fr 4fr` | Chia **con trực tiếp** thành 3 cột theo tỉ lệ 5:3:4. |
| `position: relative` (cha) + `position: absolute` (con) | Con định vị theo cha → dùng làm menu xổ xuống. |
| `.dropdown:hover .submenu { display: block }` | Rê chuột vào cha thì hiện submenu. |
| `z-index` | Lớp nào nằm trên (số lớn nằm trên). Chỉ có tác dụng với phần tử có `position`. |
| `border-collapse: collapse` | Gộp viền 2 ô kề nhau thành 1 đường. |
| `tr:nth-child(odd)` | Chọn các dòng lẻ (1,3,5...) → tô màu xen kẽ. |
| `colspan='3'` (HTML) | Một ô chiếm 3 cột. |
| `@media (max-width: 768px)` | CSS chỉ áp dụng khi màn hình ≤ 768px (điện thoại). |

### Git (cập nhật lên GitHub)
```
git config user.name          # xem tên
git config user.email         # xem email
git remote -v                 # xem địa chỉ repo
git status                    # xem file đã thay đổi
git add .                     # đưa tất cả thay đổi vào hàng chờ
git commit -m "Noi dung"      # lưu lại 1 phiên bản
git push origin main          # đẩy lên GitHub
```
