# Đặc tả yêu cầu phần mềm (SRS) – Website bán thời trang nữ Bloomie

| Mục | Nội dung |
|---|---|
| Học phần | Lập trình mã nguồn mở (Xây dựng ứng dụng web bằng Laravel Framework) |
| Đề tài | Website Bán hàng Online, đề tài số 3 trong danh sách gợi ý của file `YeuCau_DoAnCuoiMon_LTMNM_Laravel.docx` |
| Sản phẩm | Bloomie, cửa hàng thời trang nữ trực tuyến |
| Phiên bản tài liệu | 1.0, ngày 25/11/2026 |
| Căn cứ | Mã nguồn sau Giai đoạn 8 và đợt sửa lỗi nghiệp vụ ngày 13/12/2026 (78 route, 10 model, 14 migration, 8 test đạt) |
| Nhóm thực hiện | TV1 nền tảng và bảo mật · TV2 giao diện và trải nghiệm khách · TV3 nghiệp vụ mua hàng · TV4 quản trị và thống kê |

Tài liệu viết theo bố cục của chuẩn IEEE 830 (Software Requirements Specification), rút gọn cho quy mô đồ án môn học. Mỗi yêu cầu có mã riêng để mục 8 đối chiếu với file đề bài.

## Mục lục

1. [Giới thiệu](#1-giới-thiệu)
2. [Mô tả tổng quan](#2-mô-tả-tổng-quan)
3. [Tác nhân và sơ đồ use case](#3-tác-nhân-và-sơ-đồ-use-case)
4. [Yêu cầu chức năng](#4-yêu-cầu-chức-năng)
5. [Đặc tả chi tiết các use case chính](#5-đặc-tả-chi-tiết-các-use-case-chính)
6. [Yêu cầu dữ liệu](#6-yêu-cầu-dữ-liệu)
7. [Yêu cầu phi chức năng](#7-yêu-cầu-phi-chức-năng)
8. [Ma trận đối chiếu với yêu cầu đề bài](#8-ma-trận-đối-chiếu-với-yêu-cầu-đề-bài)
9. [Phụ lục](#9-phụ-lục)

---

## 1. Giới thiệu

### 1.1. Mục đích

Tài liệu mô tả đầy đủ những gì website Bloomie phải làm được: chức năng cho từng vai trò, quy tắc nghiệp vụ, dữ liệu cần lưu và các yêu cầu về bảo mật, hiệu năng, giao diện. Tài liệu dùng cho:

- Nhóm thực hiện: làm căn cứ chia việc, tự kiểm tra và chuẩn bị vấn đáp.
- Giảng viên: đối chiếu sản phẩm với mục 3 (yêu cầu kỹ thuật bắt buộc) và mục 3.4 (hồ sơ kèm theo) của đề bài.
- Chương 2 "Phân tích và thiết kế hệ thống" của báo cáo: có thể chép các mục 3, 4, 5, 6 sang báo cáo.

### 1.2. Bài toán thực tế

Các shop thời trang nữ nhỏ thường bán qua Facebook, Instagram: khách nhắn tin hỏi size, còn hàng hay không, chủ shop ghi đơn bằng tay vào sổ hoặc Excel. Cách làm này dễ bán vượt tồn kho, khó tra lịch sử đơn, khó biết mặt hàng nào bán chạy. Bloomie là website giúp:

- Khách tự xem sản phẩm theo danh mục, size, màu, giá; biết ngay biến thể nào còn hàng; tự đặt hàng và theo dõi đơn.
- Chủ shop quản lý danh mục, sản phẩm, tồn kho theo từng size và màu, xử lý đơn theo quy trình, xem doanh thu theo tháng và theo danh mục.

### 1.3. Phạm vi

**Trong phạm vi:**

- Khu vực khách hàng: trang chủ, danh sách và chi tiết sản phẩm, lọc, tìm kiếm có gợi ý, giỏ hàng, mã giảm giá, đặt hàng (COD hoặc chuyển khoản qua mã VietQR), lịch sử và hủy đơn, yêu thích, đánh giá, liên hệ, hồ sơ cá nhân.
- Khu vực quản trị `/admin`: tổng quan thống kê, CRUD danh mục, sản phẩm (kèm ảnh và biến thể), mã giảm giá; xử lý đơn hàng; quản lý khách hàng, đánh giá, liên hệ; sao lưu và phục hồi dữ liệu.

**Ngoài phạm vi:**

- Cổng thanh toán trực tuyến (VNPay, MoMo): chỉ hiển thị mã VietQR, admin tự xác nhận đã nhận tiền.
- Tính phí vận chuyển theo địa chỉ, kết nối đơn vị giao hàng.
- Gửi email, SMS, quên mật khẩu qua email.
- Đa ngôn ngữ, đa tiền tệ, nhiều kho hàng.

### 1.4. Thuật ngữ và viết tắt

| Thuật ngữ | Giải thích |
|---|---|
| Khách | Người truy cập chưa đăng nhập |
| Khách hàng | Người đã có tài khoản vai trò `customer` và đang đăng nhập |
| Admin | Người có tài khoản vai trò `admin`, vào được khu vực `/admin` |
| Biến thể | Một tổ hợp size và màu của sản phẩm, có mã SKU và tồn kho riêng |
| SKU | Mã quản lý kho của biến thể, dạng `BL007-M-DEN` |
| COD | Thanh toán tiền mặt khi nhận hàng |
| VietQR | Chuẩn mã QR chuyển khoản liên ngân hàng; Bloomie lấy ảnh QR từ `img.vietqr.io` |
| Snapshot | Bản sao tên, size, màu, giá sản phẩm lưu vào dòng đơn lúc đặt, để hóa đơn không đổi khi sản phẩm bị sửa hoặc xóa |
| CRUD | Create, Read, Update, Delete: thêm, xem, sửa, xóa |
| FR, NFR, BR | Yêu cầu chức năng, yêu cầu phi chức năng, quy tắc nghiệp vụ |

### 1.5. Tài liệu tham khảo

- File đề bài `YeuCau_DoAnCuoiMon_LTMNM_Laravel.docx`, Bộ môn Kỹ thuật phần mềm, Khoa CNTT, ngày 22/10/2026.
- Slide chương 2 đến chương 4 và Lab 1 đến Lab 7 của học phần.
- Tài liệu Laravel 13: https://laravel.com/docs
- Tài liệu Bootstrap 5.3: https://getbootstrap.com/docs/5.3
- IEEE Std 830-1998, Recommended Practice for Software Requirements Specifications.
- Tài liệu nội bộ của nhóm: [`docs/00`](00-giai-doan-0-khoi-dong.md) (ERD, route), [`docs/01`](01-giai-doan-1-csdl.md) (từ điển dữ liệu), [`docs/09`](09-doc-hieu-luong-hoat-dong.md) (21 luồng chức năng).

---

## 2. Mô tả tổng quan

### 2.1. Bối cảnh sản phẩm

Bloomie là ứng dụng web độc lập, viết theo mô hình MVC của Laravel. Trình duyệt gửi yêu cầu tới route, route gọi middleware rồi controller; controller dùng model Eloquent để đọc ghi MySQL và trả về view Blade.

```mermaid
flowchart LR
    B[Trình duyệt<br/>Bootstrap 5, JS thuần] -->|HTTP| R[routes/web.php]
    R --> M[Middleware<br/>auth, admin, throttle, active]
    M --> C[Controller<br/>Client, Admin, Auth]
    C --> FR[Form Request<br/>kiểm tra dữ liệu]
    C --> S[CartService<br/>OrderService]
    C --> P[Policy<br/>OrderPolicy, ReviewPolicy]
    S --> E[Model Eloquent]
    C --> E
    E --> DB[(MySQL<br/>websitethoitrang)]
    C --> V[View Blade]
    V --> B
    V -.->|ảnh QR| Q[img.vietqr.io]
```

### 2.2. Chức năng chính

| Nhóm | Chức năng | Phụ trách |
|---|---|---|
| Nền tảng | Đăng ký, đăng nhập, đăng xuất, phân quyền theo vai trò, khóa tài khoản, hồ sơ, đổi mật khẩu | TV1 |
| Trải nghiệm khách | Trang chủ, danh mục, danh sách có lọc và sắp xếp, chi tiết sản phẩm, tìm kiếm có gợi ý, liên hệ, giới thiệu, hướng dẫn chọn size | TV2 |
| Mua hàng | Giỏ hàng, mã giảm giá, thanh toán, mã VietQR, lịch sử đơn, hủy đơn, yêu thích, đánh giá | TV3 |
| Quản trị | Tổng quan, CRUD danh mục, sản phẩm, biến thể, mã giảm giá; xử lý đơn; khách hàng; đánh giá; liên hệ; sao lưu | TV4 |

### 2.3. Đặc điểm người dùng

| Tác nhân | Đặc điểm | Mức thành thạo |
|---|---|---|
| Khách | Phụ nữ 18 đến 35 tuổi, xem hàng chủ yếu trên điện thoại | Biết dùng trình duyệt, mạng xã hội |
| Khách hàng | Như trên, đã đăng ký để mua hàng | Như trên |
| Admin | Chủ shop hoặc nhân viên bán hàng | Biết dùng máy tính văn phòng, không cần biết lập trình |

### 2.4. Môi trường vận hành

| Thành phần | Yêu cầu |
|---|---|
| Máy chủ | PHP 8.3 trở lên, Composer 2, MySQL 8 hoặc MariaDB 10.6 trở lên; thử nghiệm trên Laragon (Windows), Apache cổng 8080 |
| Framework | Laravel 13.36 (bản mới nhất Composer cài được lúc làm đồ án) |
| Trình duyệt | Chrome, Edge, Firefox, Safari bản hiện hành; màn hình từ 360px |
| Kết nối ngoài | Internet để tải Bootstrap 5.3.8, Bootstrap Icons 1.13.1, Chart.js 4.5.1 qua CDN, ảnh mẫu picsum.photos và ảnh QR img.vietqr.io |

### 2.5. Ràng buộc thiết kế và cài đặt

- **C-1.** Dùng đúng kiến thức đã học (Lab 1 đến Lab 7, slide chương 2 đến 4): Eloquent cơ bản, `DB::table()`, Form Request chỉ gồm `authorize()`, `rules()`, `messages()`, Blade layout và component ẩn danh, JavaScript thuần. Danh sách kỹ thuật không dùng ghi ở `CLAUDE.md`.
- **C-2.** Không dùng npm, Vite, Tailwind, Breeze, jQuery. Giao diện là Bootstrap 5 qua CDN cùng CSS thường trong `public/css`.
- **C-3.** Chỉ hai service: `CartService` và `OrderService`. Service báo lỗi bằng `throw new Exception('...')`, controller bắt bằng `try/catch`.
- **C-4.** Ảnh tải lên lưu vào `public/uploads/...` bằng `$file->move()` như bài tải file của Lab 1.
- **C-5.** Chữ trên giao diện, dữ liệu mẫu, thông báo lỗi là tiếng Việt có dấu. Tiền hiển thị bằng helper `format_vnd()`, dạng `350.000₫`.
- **C-6.** URL tiếng Việt không dấu (`/san-pham`, `/gio-hang`, `/thanh-toan`); tên route tiếng Anh; view luôn gọi `route('...')`.

### 2.6. Giả định và phụ thuộc

- **A-1.** Phí giao hàng đồng giá 30.000₫ cho mọi địa chỉ, miễn phí từ 499.000₫ (giá trị trong `config/shop.php`).
- **A-2.** Ảnh mẫu là link picsum.photos; khi không có Internet, ảnh mẫu không hiện nhưng chức năng vẫn chạy.
- **A-3.** Thông tin tài khoản ngân hàng hiện trên mã QR lấy từ `.env` (`SHOP_BANK_ID`, `SHOP_BANK_ACCOUNT`, `SHOP_BANK_NAME`).
- **A-4.** Dữ liệu mẫu chính thức là `database/bloomie.sql`; ngày tháng cố định theo ngày 16/10/2026, README có đoạn SQL dời ngày tới hôm nay.

---

## 3. Tác nhân và sơ đồ use case

### 3.1. Tác nhân

| Tác nhân | Mô tả | Kế thừa |
|---|---|---|
| Khách | Chưa đăng nhập: xem, tìm, lọc sản phẩm, dùng giỏ hàng, gửi liên hệ, đăng ký, đăng nhập | – |
| Khách hàng | Đã đăng nhập vai trò `customer`: làm được mọi việc của Khách, thêm thanh toán, quản lý đơn, yêu thích, đánh giá, hồ sơ | Khách |
| Admin | Đăng nhập vai trò `admin`: toàn quyền khu vực `/admin` | – |
| Dịch vụ VietQR | Hệ thống ngoài, trả ảnh mã QR chuyển khoản theo số tiền và nội dung | – |

### 3.2. Sơ đồ use case tổng quát

Đề bài yêu cầu sơ đồ **UML Use Case**. Đoạn PlantUML dưới đây vẽ đúng ký hiệu UML (tác nhân hình người, use case hình elip, khung hệ thống, quan hệ include, extend, kế thừa tác nhân). Cách lấy ảnh cho báo cáo: dán đoạn mã vào https://www.plantuml.com/plantuml hoặc plugin PlantUML của VS Code, xuất PNG, chèn vào báo cáo với chú thích "Hình 2.x. Sơ đồ use case tổng quát". Bản Mermaid dạng sơ đồ khối nằm ở [`docs/00` mục 6](00-giai-doan-0-khoi-dong.md#6-sơ-đồ-use-case-mermaid).

```plantuml
@startuml
left to right direction
skinparam packageStyle rectangle
actor "Khách" as G
actor "Khách hàng" as C
actor "Admin" as A
actor "Dịch vụ VietQR" as Q
C -|> G

rectangle "Website Bloomie" {
  usecase "Xem trang chủ" as UC01
  usecase "Xem, lọc, sắp xếp sản phẩm" as UC02
  usecase "Tìm kiếm sản phẩm" as UC03
  usecase "Xem chi tiết sản phẩm" as UC04
  usecase "Quản lý giỏ hàng" as UC05
  usecase "Áp mã giảm giá" as UC06
  usecase "Gửi liên hệ" as UC07
  usecase "Đăng ký" as UC08
  usecase "Đăng nhập" as UC09
  usecase "Đặt hàng" as UC10
  usecase "Hiện mã VietQR" as UC11
  usecase "Xem lịch sử, chi tiết đơn" as UC12
  usecase "Hủy đơn" as UC13
  usecase "Yêu thích sản phẩm" as UC14
  usecase "Đánh giá sản phẩm" as UC15
  usecase "Cập nhật hồ sơ, đổi mật khẩu" as UC16
  usecase "Xem tổng quan thống kê" as UC17
  usecase "CRUD danh mục" as UC18
  usecase "CRUD sản phẩm, ảnh, biến thể" as UC19
  usecase "Xử lý đơn hàng" as UC20
  usecase "Quản lý khách hàng" as UC21
  usecase "CRUD mã giảm giá" as UC22
  usecase "Kiểm duyệt đánh giá" as UC23
  usecase "Quản lý liên hệ" as UC24
  usecase "Sao lưu, phục hồi dữ liệu" as UC25
  usecase "Đăng xuất" as UC26
}

G --> UC01
G --> UC02
G --> UC03
G --> UC04
G --> UC05
G --> UC07
G --> UC08
G --> UC09
C --> UC10
C --> UC12
C --> UC13
C --> UC14
C --> UC15
C --> UC16
C --> UC26
A --> UC09
A --> UC17
A --> UC18
A --> UC19
A --> UC20
A --> UC21
A --> UC22
A --> UC23
A --> UC24
A --> UC25
A --> UC26

UC06 .> UC05 : <<extend>>
UC10 .> UC05 : <<include>>
UC11 .> UC10 : <<extend>>
UC11 --> Q
@enduml
```

Báo cáo nên có thêm 3 sơ đồ use case phân rã, mỗi vai trò một hình, cắt từ sơ đồ trên.

---

## 4. Yêu cầu chức năng

Quy ước cột "Độ ưu tiên": **Bắt buộc** là yêu cầu đề bài đòi hỏi hoặc thiếu thì không bán được hàng; **Nên có** là chức năng làm tăng trải nghiệm hoặc thuộc mục mở rộng của đề bài.

### 4.1. Xác thực và phân quyền (TV1)

| Mã | Yêu cầu | Route | Độ ưu tiên |
|---|---|---|---|
| FR-01 | Khách đăng ký tài khoản bằng họ tên, email, số điện thoại (không bắt buộc), mật khẩu và xác nhận mật khẩu. Tài khoản mới có vai trò `customer`, được đăng nhập ngay. | `register`, `register.store` | Bắt buộc |
| FR-02 | Người dùng đăng nhập bằng email và mật khẩu, có ô "Ghi nhớ đăng nhập". Sai thông tin hiện "Email hoặc mật khẩu không đúng"; tài khoản bị khóa không vào được. Đăng nhập xong quay lại trang định vào (ví dụ `/thanh-toan`). | `login`, `login.store` | Bắt buộc |
| FR-03 | Người dùng đăng xuất bằng nút gửi form POST có CSRF. | `logout` | Bắt buộc |
| FR-04 | Route khu vực khách hàng chỉ mở khi đã đăng nhập (middleware `auth`); route `/admin` còn đòi vai trò `admin` (middleware `admin`), khách hàng vào nhận lỗi 403. | nhóm `auth`, nhóm `admin.*` | Bắt buộc |
| FR-05 | Tài khoản bị admin khóa sẽ bị đăng xuất ở lần tải trang kế tiếp (middleware `EnsureUserIsActive` trong nhóm `web`). | toàn bộ | Bắt buộc |
| FR-06 | Khách hàng sửa họ tên, email, số điện thoại, địa chỉ mặc định; đổi mật khẩu khi nhập đúng mật khẩu hiện tại. | `account.edit`, `account.update`, `account.password` | Bắt buộc |
| FR-07 | Giới hạn tần suất: đăng nhập 5 lần/phút, gửi liên hệ 5 lần/phút, áp mã giảm giá 10 lần/phút, gợi ý tìm kiếm 60 lần/phút cho mỗi IP; vượt giới hạn nhận lỗi 429. | `throttle:...` | Nên có |

### 4.2. Xem và tìm sản phẩm (TV2)

| Mã | Yêu cầu | Route | Độ ưu tiên |
|---|---|---|---|
| FR-10 | Trang chủ hiện băng chuyền ảnh, danh mục nổi bật, 8 hàng mới về, lookbook, khối giảm giá có đồng hồ đếm ngược, sản phẩm bán chạy. | `home` | Bắt buộc |
| FR-11 | Menu danh mục 2 cấp (danh mục gốc và danh mục con) trên header. | layout | Bắt buộc |
| FR-12 | Danh sách sản phẩm phân trang 12 sản phẩm mỗi trang; lọc theo danh mục, size, màu, khoảng giá, đang giảm giá; sắp xếp mới nhất, bán chạy, giá tăng, giá giảm. Link phân trang giữ nguyên từ khóa và bộ lọc (`withQueryString()`). | `products.index`, `categories.show` | Bắt buộc |
| FR-13 | Tìm sản phẩm theo tên bằng ô tìm kiếm (tham số `q`), kết quả phân trang và giữ từ khóa khi chuyển trang. | `products.index?q=` | Bắt buộc |
| FR-14 | Gõ từ 2 ký tự vào ô tìm kiếm thì hiện tối đa 6 gợi ý (ảnh, tên, giá) lấy bằng `fetch()` từ API trả JSON. | `api.search.suggest` | Nên có |
| FR-15 | Trang chi tiết sản phẩm: ảnh chính và ảnh phụ (bấm ảnh phụ để đổi ảnh chính), giá gốc, giá giảm, phần trăm giảm, mô tả, chất liệu, chọn biến thể (biến thể hết hàng bị khóa), chọn số lượng, đánh giá và điểm trung bình, sản phẩm liên quan. | `products.show` | Bắt buộc |
| FR-16 | Sản phẩm đang ẩn (`is_active = 0`) không hiện ở trang khách, mở link trực tiếp nhận lỗi 404. | `products.show` | Bắt buộc |
| FR-17 | Trang giới thiệu, hướng dẫn chọn size (bảng số đo S, M, L, XL), liên hệ. | `pages.about`, `pages.size-guide`, `contact.create` | Nên có |
| FR-18 | Khách gửi liên hệ gồm họ tên, email, số điện thoại, nội dung; gửi xong hiện thông báo cảm ơn. | `contact.store` | Nên có |

### 4.3. Giỏ hàng và mã giảm giá (TV3)

| Mã | Yêu cầu | Route | Độ ưu tiên |
|---|---|---|---|
| FR-20 | Thêm biến thể vào giỏ (lưu trong session, không cần đăng nhập). Ở trang chi tiết, nút "Thêm vào giỏ" gửi bằng `fetch()` và cập nhật số trên biểu tượng giỏ không tải lại trang. | `cart.store` | Bắt buộc |
| FR-21 | Xem giỏ: ảnh, tên, size, màu, đơn giá, số lượng, thành tiền từng dòng, tạm tính, giảm giá, phí giao hàng, tổng cộng, thanh tiến trình "mua thêm X để được miễn phí giao hàng". | `cart.index` | Bắt buộc |
| FR-22 | Sửa số lượng, xóa dòng hàng trong giỏ. | `cart.update`, `cart.destroy` | Bắt buộc |
| FR-23 | Mỗi lần mở giỏ, hệ thống đọc lại giá và tồn kho từ CSDL; dòng hàng đã ngừng bán bị bỏ, số lượng vượt tồn bị giảm, kèm thông báo cho khách. | `cart.index` | Bắt buộc |
| FR-24 | Áp và gỡ mã giảm giá; mã sai hoặc không đủ điều kiện hiện lý do cụ thể bằng tiếng Việt (BR-07). | `coupon.apply`, `coupon.remove` | Nên có |

### 4.4. Đặt hàng và theo dõi đơn (TV3)

| Mã | Yêu cầu | Route | Độ ưu tiên |
|---|---|---|---|
| FR-30 | Khách hàng đã đăng nhập mở trang thanh toán, nhập người nhận, số điện thoại, địa chỉ, ghi chú (điền sẵn từ hồ sơ), chọn COD hoặc chuyển khoản. | `checkout.index` | Bắt buộc |
| FR-31 | Bấm "Đặt hàng": hệ thống kiểm tra lại tồn kho, giá, mã giảm giá trong một transaction có khóa dòng, tạo đơn trạng thái "Chờ xác nhận", trừ tồn kho, tăng lượt dùng mã, xóa giỏ. Nút đặt hàng tự khóa sau khi bấm; gửi lại form (bấm F5, đặt ở tab khác, 2 request cùng lúc) chỉ tạo một đơn nhờ mã chống đặt trùng (BR-14). | `checkout.store` | Bắt buộc |
| FR-32 | Trang đặt hàng thành công hiện mã đơn; đơn chuyển khoản hiện thêm ảnh mã VietQR đã điền sẵn số tiền và nội dung là mã đơn. | `checkout.success` | Bắt buộc |
| FR-33 | Khách hàng xem danh sách đơn của mình (phân trang 8 đơn, lọc theo trạng thái) và chi tiết từng đơn, kèm thanh tiến trình trạng thái. Xem đơn của người khác nhận lỗi 403. | `account.orders.index`, `account.orders.show` | Bắt buộc |
| FR-34 | Khách hàng tự hủy đơn khi đơn còn "Chờ xác nhận" và chưa thanh toán, bắt buộc nhập lý do; hủy xong tồn kho và lượt dùng mã được hoàn lại. | `account.orders.cancel` | Bắt buộc |

### 4.5. Yêu thích và đánh giá (TV3)

| Mã | Yêu cầu | Route | Độ ưu tiên |
|---|---|---|---|
| FR-40 | Khách hàng bấm nút yêu thích ở trang chi tiết: chưa thích thì thêm, đã thích thì bỏ; xem danh sách yêu thích phân trang 12 sản phẩm. | `wishlist.toggle`, `wishlist.index` | Nên có |
| FR-41 | Khách hàng đánh giá 1 đến 5 sao kèm nhận xét cho sản phẩm đã mua trong một đơn "Hoàn thành"; mỗi người một đánh giá cho một sản phẩm, được sửa đánh giá của mình. | `reviews.store`, `reviews.update` | Nên có |

### 4.6. Quản trị (TV4)

| Mã | Yêu cầu | Route | Độ ưu tiên |
|---|---|---|---|
| FR-50 | Trang tổng quan: doanh thu tháng này và so với tháng trước, số đơn chờ xác nhận, số khách hàng, biến thể sắp hết hàng (tồn dưới 5), biểu đồ doanh thu 6 tháng và theo danh mục gốc (Chart.js), top 5 sản phẩm bán chạy, top 5 khách thân thiết (từ 2 đơn hoàn thành), 5 đơn mới nhất. Doanh thu chỉ tính đơn "Hoàn thành". | `admin.dashboard` | Bắt buộc |
| FR-51 | CRUD danh mục 2 cấp: tên (không trùng), danh mục cha, ảnh, thứ tự; slug tự sinh từ tên. Không xóa danh mục còn danh mục con hoặc còn sản phẩm. | `admin.categories.*` | Bắt buộc |
| FR-52 | CRUD sản phẩm: tên (không trùng), danh mục, mô tả, chất liệu, giá, giá giảm (phải nhỏ hơn giá), tối đa 8 ảnh (jpg, jpeg, png, webp, mỗi ảnh tối đa 2 MB). Danh sách có tìm theo tên hoặc SKU, lọc danh mục, trạng thái hiển thị, sản phẩm sắp hết hàng; phân trang 15 dòng, giữ bộ lọc khi chuyển trang. Bật tắt hiển thị, xóa từng ảnh. Xóa sản phẩm thì xóa luôn file ảnh đã tải lên. | `admin.products.*` | Bắt buộc |
| FR-53 | Quản lý biến thể ngay trong trang sửa sản phẩm: thêm (size, màu, mã màu, tồn kho; SKU tự sinh), sửa tồn kho, xóa. | `admin.products.variants.store`, `admin.variants.*` | Bắt buộc |
| FR-54 | Danh sách đơn hàng: tìm theo mã đơn, tên, số điện thoại; lọc trạng thái, phương thức thanh toán, khoảng ngày; phân trang 15 dòng. Chi tiết đơn: đổi trạng thái theo quy trình BR-04 (hủy phải nhập lý do; đơn chuyển khoản phải đánh dấu đã thanh toán trước khi xác nhận), đánh dấu đã thanh toán, nhắc hoàn tiền khi hủy đơn đã thanh toán (BR-13), in hóa đơn. | `admin.orders.*` | Bắt buộc |
| FR-55 | Danh sách khách hàng có tìm kiếm, lọc đang hoạt động hoặc bị khóa, phân trang; xem chi tiết kèm lịch sử đơn; khóa hoặc mở khóa tài khoản khách (không khóa tài khoản admin). | `admin.users.*` | Bắt buộc |
| FR-56 | CRUD mã giảm giá: mã (chữ hoa, không trùng), loại phần trăm hoặc số tiền cố định, giá trị, mức giảm tối đa, đơn tối thiểu, số lượt tối đa, ngày bắt đầu, ngày hết hạn. | `admin.coupons.*` | Nên có |
| FR-57 | Danh sách đánh giá có tìm theo sản phẩm, khách, lọc số sao và trạng thái ẩn hiện; ẩn hoặc hiện, xóa đánh giá. | `admin.reviews.*` | Nên có |
| FR-58 | Danh sách liên hệ có tìm kiếm, lọc đã đọc hoặc chưa đọc (chưa đọc lên đầu, có số đếm ở menu); xem chi tiết, đánh dấu đã đọc, xóa. | `admin.contacts.*` | Nên có |
| FR-59 | Sao lưu CSDL ra file `.sql`, tải về, tải file `.sql` lên, phục hồi (hệ thống tự sao lưu bản hiện tại trước khi phục hồi), xóa file sao lưu. | `admin.backups.*` | Nên có |

### 4.7. Yêu cầu chung cho mọi form

| Mã | Yêu cầu |
|---|---|
| FR-60 | Mọi form gửi lên đều được kiểm tra bằng Form Request hoặc `$request->validate()`. Lỗi hiện ngay dưới ô nhập bằng `@error`, giữ lại dữ liệu đã nhập bằng `old()`, thông báo tiếng Việt (file `lang/vi/validation.php` và `messages()`). |
| FR-61 | Sau khi thêm, sửa, xóa thành công hệ thống quay về trang danh sách hoặc trang trước, hiện thông báo flash `session('success')` bằng alert Bootstrap có nút đóng (partial `partials/flash`). Lỗi nghiệp vụ hiện bằng `session('error')` hoặc `withErrors()`. |
| FR-62 | Thao tác xóa, hủy, khóa có hộp xác nhận `onsubmit="return confirm('...')"`. |
| FR-63 | Mọi form có `@csrf`; form sửa, xóa dùng `@method('PUT')`, `@method('PATCH')`, `@method('DELETE')`. |

---

## 5. Đặc tả chi tiết các use case chính

### UC10. Đặt hàng

| Mục | Nội dung |
|---|---|
| Tác nhân | Khách hàng |
| Mục đích | Chuyển các món trong giỏ thành một đơn hàng |
| Điều kiện trước | Đã đăng nhập, tài khoản đang hoạt động, giỏ có ít nhất một món |
| Điều kiện sau | Có đơn mới trạng thái `pending`; tồn kho các biến thể giảm; `coupons.used_count` tăng 1 nếu có mã; giỏ trống |
| Kích hoạt | Bấm "Thanh toán" ở trang giỏ hàng |

**Luồng chính**

1. Khách hàng mở `/thanh-toan`. Hệ thống hiện form người nhận (điền sẵn từ hồ sơ) và tóm tắt giỏ.
2. Khách hàng nhập thông tin, chọn phương thức thanh toán, bấm "Đặt hàng".
3. `CheckoutRequest` kiểm tra dữ liệu: họ tên bắt buộc, số điện thoại 10 số bắt đầu bằng 0, địa chỉ từ 10 ký tự, phương thức là `cod` hoặc `bank_transfer`.
4. `OrderService::place()` kiểm tra mã chống đặt trùng (BR-14), mở `DB::transaction`, khóa các biến thể bằng `lockForUpdate()`, kiểm tra lại mã chống đặt trùng, kiểm tra từng món còn bán, còn đủ hàng.
5. Nếu có mã giảm giá, khóa dòng mã và kiểm tra lại điều kiện (BR-07), tính tiền giảm.
6. Tính phí giao hàng trên số tiền sau giảm (BR-05), tạo `orders` và `order_items` (snapshot), trừ tồn kho, tăng lượt dùng mã.
7. Transaction kết thúc, hệ thống xóa giỏ và chuyển tới `/dat-hang-thanh-cong/{mã đơn}`.
8. Nếu chọn chuyển khoản, trang thành công hiện ảnh mã VietQR (UC11).

**Luồng thay thế và ngoại lệ**

- 1a. Chưa đăng nhập: chuyển tới `/dang-nhap`, đăng nhập xong quay lại `/thanh-toan`.
- 1b. Giỏ trống: quay về giỏ hàng với thông báo "Giỏ hàng của bạn đang trống."
- 2a. Mạng lag, khách bấm F5 hoặc gửi lại form ở tab khác: form mang cùng `checkout_token`, hệ thống không tạo đơn mới mà chuyển tới trang của đơn đã tạo; tồn kho chỉ bị trừ một lần.
- 3a. Dữ liệu sai: hiện lỗi dưới từng ô, giữ dữ liệu đã nhập.
- 4a. Một món vừa hết hàng hoặc không đủ số lượng: transaction hủy, không có gì bị ghi; quay lại với thông báo, ví dụ "Đầm lụa hai dây (M / Đen) chỉ còn 1 sản phẩm."
- 5a. Mã giảm giá vừa hết lượt hoặc hết hạn: transaction hủy, báo lý do.

### UC13. Hủy đơn (khách hàng)

| Mục | Nội dung |
|---|---|
| Tác nhân | Khách hàng |
| Điều kiện trước | Đơn thuộc về khách hàng đang đăng nhập (`OrderPolicy::cancel`), đơn đang `pending` và chưa thanh toán |
| Điều kiện sau | Đơn `cancelled`, có lý do; tồn kho được cộng lại; lượt dùng mã giảm 1 |

**Luồng chính:** khách mở chi tiết đơn, nhập lý do hủy, bấm "Hủy đơn" và xác nhận. `OrderService::cancel()` khóa đơn, kiểm tra trạng thái, cộng lại tồn kho từng dòng, giảm lượt dùng mã, lưu lý do. Trang hiện thông báo đã hủy.

**Ngoại lệ:** đơn đã được xác nhận thì báo "Đơn hàng đã được xác nhận nên không tự hủy được nữa. Bạn gọi hotline ..."; đơn đã thanh toán thì form hủy bị ẩn, trang hiện câu mời gọi hotline để nhân viên hủy và hoàn tiền (gửi thẳng request thì nhận 403); đơn của người khác nhận lỗi 403; bỏ trống lý do thì hiện lỗi dưới ô nhập.

### UC20. Xử lý đơn hàng (admin)

| Mục | Nội dung |
|---|---|
| Tác nhân | Admin |
| Điều kiện trước | Đăng nhập với vai trò admin |
| Điều kiện sau | Trạng thái đơn đổi theo BR-04; đơn COD chuyển sang "Hoàn thành" thì tự đánh dấu đã thanh toán (BR-09) |

**Luồng chính:** admin lọc đơn "Chờ xác nhận", mở chi tiết, chọn trạng thái kế tiếp trong danh sách (chỉ hiện các trạng thái hợp lệ), bấm cập nhật. Với đơn chuyển khoản, admin kiểm tra tài khoản ngân hàng rồi bấm "Đánh dấu đã thanh toán"; chỉ sau bước này nút xác nhận mới hiện. Admin có thể in hóa đơn.

**Ngoại lệ:** chọn trạng thái không hợp lệ thì báo "Không thể chuyển đơn từ “...” sang “...”"; chọn hủy mà không nhập lý do thì báo lỗi; xác nhận đơn chuyển khoản chưa nhận tiền thì báo "Đơn ... chọn chuyển khoản nhưng Bloomie chưa nhận được tiền..."; đánh dấu thanh toán cho đơn đã hủy hoặc đã thanh toán thì báo lỗi; khách vừa hủy đơn đúng lúc admin bấm xác nhận thì admin nhận lỗi chuyển sai luồng; hủy đơn đã thanh toán thì hệ thống nhắc hoàn tiền (BR-13).

### UC19. CRUD sản phẩm (admin)

| Mục | Nội dung |
|---|---|
| Tác nhân | Admin |
| Điều kiện trước | Đăng nhập với vai trò admin; đã có ít nhất một danh mục |
| Điều kiện sau | Bảng `products`, `product_images`, `product_variants` thay đổi tương ứng; có thông báo flash |

**Luồng chính (thêm):** admin bấm "Thêm sản phẩm", nhập thông tin và chọn ảnh, bấm lưu. `ProductRequest` kiểm tra; hệ thống sinh slug không trùng, lưu file ảnh vào `public/uploads/products` bằng `upload_image()`, ảnh đầu tiên làm ảnh đại diện; chuyển tới trang sửa với thông báo "Đã thêm sản phẩm ... Bạn thêm biến thể (size, màu, tồn kho) ở bên dưới". Admin thêm từng biến thể.

**Luồng sửa:** đổi thông tin, thêm ảnh, xóa ảnh, sửa tồn kho biến thể. **Luồng xóa:** xác nhận, hệ thống xóa sản phẩm (ảnh và biến thể xóa theo khóa ngoại `cascade`), xóa file ảnh, dòng đơn cũ vẫn giữ snapshot.

**Ngoại lệ:** tên trùng, giá giảm không nhỏ hơn giá, ảnh sai định dạng hoặc quá 2 MB, quá 8 ảnh: hiện lỗi dưới ô nhập.

---

## 6. Yêu cầu dữ liệu

### 6.1. Sơ đồ thực thể liên kết

Hệ thống có 10 bảng nghiệp vụ (cùng các bảng mặc định của Laravel: `sessions`, `cache`, `jobs`, `password_reset_tokens`...). Sơ đồ ERD đầy đủ cột, khóa chính, khóa ngoại ở [`docs/00` mục 5](00-giai-doan-0-khoi-dong.md#5-erd--sơ-đồ-thực-thể-mermaid); từ điển dữ liệu ở [`docs/01`](01-giai-doan-1-csdl.md). Sơ đồ rút gọn:

```mermaid
erDiagram
    USERS ||--o{ ORDERS : "đặt"
    USERS ||--o{ REVIEWS : "viết"
    USERS ||--o{ WISHLISTS : "yêu thích"
    CATEGORIES ||--o{ CATEGORIES : "cha - con"
    CATEGORIES ||--o{ PRODUCTS : "chứa"
    PRODUCTS ||--o{ PRODUCT_IMAGES : "có ảnh"
    PRODUCTS ||--o{ PRODUCT_VARIANTS : "có biến thể"
    PRODUCTS ||--o{ REVIEWS : "nhận"
    PRODUCTS ||--o{ WISHLISTS : "được thích"
    COUPONS |o--o{ ORDERS : "áp dụng"
    ORDERS ||--|{ ORDER_ITEMS : "gồm"
    PRODUCT_VARIANTS |o--o{ ORDER_ITEMS : "được mua"
```

### 6.2. Mô tả các bảng

| Bảng | Ý nghĩa | Khóa ngoại và quy tắc xóa | Quan hệ Eloquent |
|---|---|---|---|
| `users` | Tài khoản khách hàng và admin (`role`, `is_active`) | – | `hasMany(Order)`, `hasMany(Review)` |
| `categories` | Danh mục 2 cấp | `parent_id` → categories, restrict | `belongsTo` cha, `hasMany` con, `hasMany(Product)` |
| `products` | Sản phẩm | `category_id` → categories, restrict | `belongsTo(Category)`, `hasMany` ảnh, biến thể, đánh giá |
| `product_images` | Ảnh phụ của sản phẩm | `product_id` → products, cascade | `belongsTo(Product)` |
| `product_variants` | Biến thể size, màu, SKU, tồn kho | `product_id` → products, cascade | `belongsTo(Product)` |
| `wishlists` | Bảng trung gian yêu thích, khóa chính ghép (`user_id`, `product_id`) | cả hai cột cascade | Đọc ghi bằng `DB::table('wishlists')` |
| `coupons` | Mã giảm giá | – | `hasMany(Order)` |
| `orders` | Đơn hàng, mã `BL` + ngày + 5 ký tự | `user_id` restrict, `coupon_id` set null | `belongsTo(User)`, `belongsTo(Coupon)`, `hasMany(OrderItem)` |
| `order_items` | Dòng hàng, lưu snapshot tên, size, màu, ảnh, giá | `order_id` cascade, `product_variant_id` set null | `belongsTo(Order)`, `belongsTo(ProductVariant)` |
| `reviews` | Đánh giá 1 đến 5 sao, `is_visible` | `user_id`, `product_id` cascade | `belongsTo(User)`, `belongsTo(Product)` |
| `contacts` | Tin nhắn liên hệ, `is_read` | – | – |

Tiền lưu kiểu `DECIMAL(12,0)` (đồng Việt Nam không có phần lẻ), model ép về `integer`.

### 6.3. Quy tắc nghiệp vụ

| Mã | Quy tắc | Nơi cài đặt |
|---|---|---|
| BR-01 | Giá bán = giá giảm nếu có giá giảm, ngược lại là giá gốc. Giá giảm phải nhỏ hơn giá gốc. | `Product::finalPrice()`, `ProductRequest` |
| BR-02 | Mỗi biến thể mua tối đa 10 chiếc trong một đơn và không vượt tồn kho. | `config('shop.max_quantity_per_item')`, `CartService` |
| BR-03 | Giá và tồn kho luôn đọc lại từ CSDL khi xem giỏ và khi đặt hàng; giá trong session không được tin. | `CartService::summary()`, `OrderService::place()` |
| BR-04 | Trạng thái đơn: Chờ xác nhận → Đã xác nhận → Đang giao → Hoàn thành. Hủy được ở "Chờ xác nhận" và "Đã xác nhận"; khách hàng chỉ tự hủy ở "Chờ xác nhận" khi đơn chưa thanh toán. Đơn chuyển khoản chỉ được xác nhận sau khi đã thanh toán. Hoàn thành và Đã hủy là trạng thái cuối. | `Order::NEXT_STATUSES`, `OrderService`, `OrderPolicy` |
| BR-05 | Phí giao hàng 30.000₫, miễn phí khi số tiền sau giảm từ 499.000₫. | `config/shop.php`, `CartService::shippingFeeFor()` |
| BR-06 | Tổng tiền = tạm tính − giảm giá + phí giao hàng. | `OrderService::place()` |
| BR-07 | Mã giảm giá dùng được khi: đang bật, đã tới ngày bắt đầu, chưa hết hạn, còn lượt, tạm tính đạt đơn tối thiểu. Mã phần trăm không quá 100% và bị chặn bởi mức giảm tối đa; mã cố định từ 1.000₫. | `Coupon::checkUsable()`, `Coupon::calculateDiscount()`, `CouponController` |
| BR-08 | Hủy đơn thì cộng lại tồn kho và trả lại một lượt dùng mã. | `OrderService::cancel()` |
| BR-09 | Chỉ đơn COD chuyển sang "Hoàn thành" mới tự đánh dấu đã thanh toán; đơn chuyển khoản do admin đánh dấu sau khi đối chiếu sao kê, và phải đánh dấu trước khi xác nhận, giao, hoàn thành. | `OrderService::changeStatus()`, `markPaid()`, `Order::waitingForTransfer()` |
| BR-10 | Doanh thu thống kê chỉ tính đơn "Hoàn thành". | `DashboardController` |
| BR-11 | Chỉ khách đã mua sản phẩm trong đơn "Hoàn thành" mới được đánh giá, mỗi người một đánh giá cho một sản phẩm; đánh giá bị ẩn không hiện ở trang khách. | `ReviewPolicy::create()` |
| BR-12 | Không xóa danh mục còn danh mục con hoặc còn sản phẩm; không xóa khách hàng còn đơn hàng; xóa sản phẩm vẫn giữ hóa đơn cũ nhờ snapshot. | Khóa ngoại trong migration, `CategoryController` |
| BR-13 | Đơn đã thanh toán thì khách không tự hủy; nhân viên hủy và hoàn tiền. Đơn đã hủy mà đã thanh toán được đánh dấu "cần hoàn tiền" ở trang quản trị và trang của khách. | `OrderPolicy::cancel()`, `OrderService::cancel()`, `Order::needsRefund()` |
| BR-14 | Mỗi lần mở trang thanh toán có một mã chống đặt trùng; mọi lần gửi form cùng mã chỉ tạo một đơn. | `CheckoutController::index()`, `OrderService::place()`, cột `orders.checkout_token` UNIQUE |
| BR-13 | Danh mục chỉ có 2 cấp: danh mục con không được làm cha. | `CategoryController` |
| BR-14 | Không khóa tài khoản admin ở trang quản lý khách hàng. | `Admin\UserController::toggle()` |

---

## 7. Yêu cầu phi chức năng

### 7.1. Giao diện người dùng

| Mã | Yêu cầu |
|---|---|
| NFR-01 | Hai giao diện tách riêng: `layouts/app` cho khách, `layouts/admin` cho quản trị (sidebar trái, có số đơn chờ và liên hệ chưa đọc). |
| NFR-02 | Responsive từ 360px tới màn hình rộng bằng lưới Bootstrap 5; không cuộn ngang trên điện thoại; nút bấm trên màn hình cảm ứng tối thiểu 44px. |
| NFR-03 | Tông màu nhẹ nhàng hợp thời trang nữ, một bộ biến màu CSS chung trong `public/css/app.css` và `admin.css`; biểu tượng Bootstrap Icons. |
| NFR-04 | Trạng thái đơn có huy hiệu màu và biểu tượng riêng (component `<x-status-badge>`); danh sách trống có hướng dẫn (`<x-empty-state>`). |
| NFR-05 | Trang lỗi 403, 404, 419, 429, 500 riêng bằng tiếng Việt, có nút về trang chủ. |

### 7.2. Bảo mật

| Mã | Yêu cầu |
|---|---|
| NFR-10 | Mật khẩu băm bcrypt (cast `hashed`), không bao giờ lưu dạng thường. |
| NFR-11 | Mọi form có CSRF token; đăng xuất bằng POST. |
| NFR-12 | Chống SQL injection: dùng Eloquent, Query Builder và tham số `?` trong `whereRaw`. |
| NFR-13 | Chống XSS: Blade in dữ liệu bằng `{{ }}`; gợi ý tìm kiếm dựng bằng `textContent`. |
| NFR-14 | Chống sửa trái phép: các cột trạng thái (`role`, `is_active`, `status`, `is_paid`, `used_count`...) không nằm trong `$fillable`; đơn và đánh giá kiểm tra chủ sở hữu bằng Policy, sai trả 403. |
| NFR-15 | Mã đơn trên URL là chuỗi ngẫu nhiên (`BL261015K7Q2M`) thay vì số thứ tự. |
| NFR-16 | Ảnh tải lên chỉ nhận jpg, jpeg, png, webp tối đa 2 MB, đổi tên ngẫu nhiên khi lưu; tên file sao lưu ràng buộc bằng regex để không thể chứa `../`. |
| NFR-17 | Giới hạn tần suất theo FR-07. |

### 7.3. Độ tin cậy và toàn vẹn dữ liệu

| Mã | Yêu cầu |
|---|---|
| NFR-20 | Đặt hàng, hủy đơn, đổi trạng thái đơn và xác nhận thanh toán chạy trong `DB::transaction` có `lockForUpdate()`: hai khách cùng mua món cuối thì chỉ một đơn thành công, tồn kho không bao giờ âm; khách hủy đúng lúc admin xác nhận thì bên đến sau bị chặn. |
| NFR-21 | Lỗi giữa chừng khi đặt hàng thì không có dòng dữ liệu nào bị ghi dở. |
| NFR-22 | Khóa ngoại có quy tắc `restrict`, `cascade`, `set null` rõ ràng (mục 6.2). |
| NFR-23 | Admin sao lưu và phục hồi CSDL ngay trên web; trước khi phục hồi luôn tạo bản sao lưu dự phòng. |
| NFR-24 | Gửi lại form đặt hàng (mạng lag, F5, nhiều tab, 2 request cùng lúc) không tạo đơn trùng: cột `orders.checkout_token` UNIQUE là lớp chặn cuối ở CSDL. |

### 7.4. Hiệu năng

| Mã | Yêu cầu |
|---|---|
| NFR-30 | Danh sách luôn phân trang (12 sản phẩm ở trang khách, 15 dòng ở trang quản trị). |
| NFR-31 | Nạp trước quan hệ bằng `with()` để tránh truy vấn N+1: số câu SQL của một trang không tăng theo số dòng hiển thị. |
| NFR-32 | Trang tải dưới 2 giây trên máy cài Laragon khi bật OPcache. |

### 7.5. Khả năng bảo trì và cài đặt

| Mã | Yêu cầu |
|---|---|
| NFR-40 | Cấu trúc bảng khai báo bằng 14 migration; dữ liệu thử sinh bằng factory và seeder (`php artisan migrate:fresh --seed`); dữ liệu mẫu chính thức là `database/bloomie.sql`. |
| NFR-41 | Cấu hình cửa hàng (phí ship, ngưỡng miễn phí, ngân hàng, hotline) nằm ở `config/shop.php` và `.env`, không viết cứng trong code. |
| NFR-42 | Code theo PSR-12 (kiểm bằng Laravel Pint), comment tiếng Việt ở đoạn logic quan trọng. |
| NFR-43 | 8 test PHPUnit của đề bài chạy được bằng `php artisan test` trên SQLite trong bộ nhớ, không đụng CSDL thật. |
| NFR-44 | README hướng dẫn cài đặt trên máy khác: `composer install`, tạo `.env`, `php artisan key:generate`, Import `bloomie.sql` hoặc `migrate --seed`. |

### 7.6. Giao tiếp với hệ thống ngoài

| Mã | Yêu cầu |
|---|---|
| NFR-50 | Ảnh mã VietQR lấy qua URL `https://img.vietqr.io/image/{ngân hàng}-{số tài khoản}-compact2.png?amount=...&addInfo=...&accountName=...`. |
| NFR-51 | Bootstrap, Bootstrap Icons, Chart.js tải qua CDN jsDelivr với số phiên bản cố định. |

---

## 8. Ma trận đối chiếu với yêu cầu đề bài

### 8.1. Mục 3 – Yêu cầu kỹ thuật bắt buộc

| Yêu cầu đề bài | Đáp ứng trong Bloomie | Mã yêu cầu | Kết luận |
|---|---|---|---|
| 3.1 Laravel bản mới nhất | Laravel 13.36, PHP 8.3 | – | Đạt |
| 3.1 MySQL, Eloquent ORM | 10 model Eloquent, MySQL `websitethoitrang` | 6.2 | Đạt |
| 3.1 Migration | 14 file trong `database/migrations` | NFR-40 | Đạt |
| 3.1 Seeder, Factory | 9 seeder, 10 factory | NFR-40 | Đạt |
| 3.1 Blade + Bootstrap, tách giao diện khách và quản trị | `layouts/app`, `layouts/admin`, Bootstrap 5.3.8 | NFR-01 | Đạt |
| 3.1 Git (khuyến khích) | Repo Git có 11 commit của cả 4 thành viên (TV1: 4, TV2: 3, TV3: 2, TV4: 2) | – | Đạt |
| 3.2 Tối thiểu 2 role | `admin`, `customer` | FR-04 | Đạt |
| 3.2 Admin vào `/admin`, CRUD dữ liệu nghiệp vụ | 45 route `admin.*` | FR-50 đến FR-59 | Đạt |
| 3.2 User xem, tìm kiếm công khai; đăng ký, đăng nhập để mua hàng, bình luận | Khách xem, tìm; khách hàng đặt hàng, đánh giá | FR-10 đến FR-41 | Đạt |
| 3.2 Phân quyền bằng Laravel Auth + Middleware | `Auth::attempt`, middleware `auth`, `admin` (EnsureUserIsAdmin), `guest`, `EnsureUserIsActive` | FR-02, FR-04, FR-05 | Đạt |
| 3.3 CRUD trên ít nhất 2 bảng có quan hệ | `categories` 1-n `products`, `products` 1-n `product_variants`, `product_images`; thêm `coupons` | FR-51 đến FR-53, FR-56 | Đạt |
| 3.3 Đăng nhập, đăng xuất, phân quyền Middleware | | FR-01 đến FR-05 | Đạt |
| 3.3 Tìm kiếm + phân trang, giữ từ khóa khi chuyển trang | `/san-pham?q=` và các trang quản trị dùng `paginate()->withQueryString()` | FR-12, FR-13, FR-52, FR-54 | Đạt |
| 3.3 Validation, thông báo lỗi rõ ràng | 15 Form Request, thông báo tiếng Việt, `@error` | FR-60 | Đạt |
| 3.3 Flash message sau thêm, sửa, xóa | `->with('success', ...)` + `partials/flash` | FR-61 | Đạt |

### 8.2. Mục 5 – Yêu cầu mở rộng (điểm cộng)

| Hạng mục | Bloomie | Ghi chú |
|---|---|---|
| Upload file | Ảnh sản phẩm, ảnh danh mục, file sao lưu `.sql` | Đề bài ghi "qua Laravel Storage"; nhóm lưu bằng `$file->move(public_path(...))` theo Lab 1 (ràng buộc C-4). Khi vấn đáp cần giải thích lựa chọn này. |
| AJAX | Thêm vào giỏ ở trang chi tiết, gợi ý tìm kiếm trực tiếp | FR-14, FR-20 |
| API bên ngoài | Ảnh mã VietQR | NFR-50 |
| Responsive | Rà soát ở 390px và 1440px | NFR-02 |
| Middleware tùy chỉnh, kỹ thuật nâng cao | `EnsureUserIsAdmin`, `EnsureUserIsActive`, Policy, transaction có khóa dòng, sao lưu và phục hồi, biểu đồ Chart.js | Không dùng Soft Delete |

### 8.3. Mục 3.4 và mục 7 – Hồ sơ và sản phẩm nộp

| Hạng mục | Hiện có | Kết luận |
|---|---|---|
| Mô tả đề tài | Mục 1 của tài liệu này | Đạt |
| ERD | `docs/diagrams/erd.png` (ký hiệu chân quạ), Hình 2.5 của báo cáo | Đạt |
| Sơ đồ UML Use Case | `docs/diagrams/usecase-*.png` (tổng quát và 3 phân hệ), Hình 2.1 đến 2.4 của báo cáo | Đạt |
| Mô tả chức năng kèm ảnh chụp | 35 ảnh trong `docs/screenshots` chụp theo giao diện hiện tại, Chương 5 của báo cáo | Đạt |
| Bảng phân công | `docs/13` đến `docs/16`, Chương 6 của báo cáo | Đạt, cần điền MSSV và phần trăm đóng góp |
| Mã nguồn | Repo Git | Đạt |
| File CSDL | `database/bloomie.sql` + migration, seeder | Đạt |
| README | `README.md` | Đạt |
| Báo cáo `.docx` hoặc `.pdf` | `docs/bao-cao/BaoCao_DoAn_LTMNM_Bloomie.docx` và `.pdf`, 60 trang, cấu trúc theo mục 6.1 | Đạt, cần điền GVHD, lớp, nhóm, MSSV |
| Slide | `docs/bao-cao/Slide_DoAn_LTMNM_Bloomie.pptx` và bản `.pdf` dự phòng, 16 slide | Đạt |

### 8.4. Việc cần làm trước khi nộp

1. Điền các chỗ tô vàng trong báo cáo: tên GVHD, lớp học phần, số nhóm, MSSV ở trang bìa và phần trăm đóng góp ở Bảng 6.2. Sửa trong file `.docx`, bấm chuột phải mục lục › **Update Field** › **Update entire table**, rồi xuất lại PDF. Trên slide 1 điền tên GVHD.
2. Commit ảnh chụp mới, sơ đồ và thư mục `docs/bao-cao`.
3. Đăng ký đề tài với giảng viên, kiểm tra không trùng đề tài "Bán hàng Online" với nhóm khác trong lớp.
4. Trước khi demo: Import lại `bloomie.sql` và chạy đoạn SQL dời ngày trong README để biểu đồ 6 tháng có đủ dữ liệu.

---

## 9. Phụ lục

### 9.1. Tài khoản và dữ liệu mẫu

| Vai trò | Email | Mật khẩu |
|---|---|---|
| Admin | `admin@bloomie.test` | `12345678` |
| Khách hàng | `khach@bloomie.test` | `12345678` |

Mã giảm giá mẫu: `BLOOMIE10` (giảm 10%, tối đa 100.000₫, đơn từ 300.000₫), `FREESHIP` (giảm 30.000₫, đơn từ 199.000₫), `SUMMER50K` (giảm 50.000₫, đơn từ 599.000₫).

Dữ liệu trong `database/bloomie.sql`: 11 tài khoản, 34 danh mục (9 gốc, 25 con), 58 sản phẩm, 174 ảnh, 334 biến thể, 39 đơn hàng, 72 dòng hàng, 25 đánh giá, 28 lượt yêu thích, 6 liên hệ, 3 mã giảm giá.

### 9.2. Số liệu mã nguồn

| Thành phần | Số lượng |
|---|---|
| Route (không tính route của gói) | 78: 33 trang khách và xác thực, 45 trang quản trị |
| Model | 10 |
| Migration | 14 |
| Form Request | 15 |
| Policy | 2 (`OrderPolicy`, `ReviewPolicy`) |
| Middleware tự viết | 2 (`EnsureUserIsAdmin`, `EnsureUserIsActive`) |
| Service | 2 (`CartService`, `OrderService`) |
| Test PHPUnit | 8 test của đề bài, 31 assertion, đạt 8/8 |

### 9.3. Danh sách 8 test của đề bài

Các file nằm trong `tests/Feature/Http/Controllers`.

| File | Test | Yêu cầu được kiểm |
|---|---|---|
| `Client/HomeControllerTest.php` | `test_home_page_returns_200_and_lists_new_arrivals` | FR-10 |
| `Client/CheckoutControllerTest.php` | `test_guest_is_redirected_to_login` | FR-04, FR-30 |
| | `test_places_order_decrements_stock_and_clears_cart` | FR-31, BR-03 |
| | `test_rejects_quantity_above_stock_without_creating_order` | BR-02, NFR-21 |
| `Client/OrderControllerTest.php` | `test_cancelling_pending_order_restores_stock_and_coupon_usage` | FR-34, BR-08 |
| `Admin/OrderControllerTest.php` | `test_rejects_skipping_a_step_in_the_flow` | BR-04 |
| | `test_rejects_moving_completed_order_backwards` | BR-04 |
| `Admin/DashboardControllerTest.php` | `test_customer_gets_403_on_admin_dashboard` | FR-04 |
