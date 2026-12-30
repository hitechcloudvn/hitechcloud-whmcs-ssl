<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Chứng chỉ SSL cho WHMCS"></p>

# Showcase: HiTechCloud Chứng chỉ SSL cho WHMCS

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Chứng chỉ SSL của HiTechCloud thành sản phẩm WHMCS: đặt đơn, gia hạn, khách tự quản lý.

Tải về: [PowerPoint](hitechcloud-whmcs-ssl-vi.pptx) · [PDF](hitechcloud-whmcs-ssl-vi.pdf)

## Bán, gia hạn, tính tiền chứng chỉ ở một nơi

| Trước đây | Với dự án này |
| --- | --- |
| Chứng chỉ đặt bằng tay, đến hạn lại dễ quên gia hạn | CreateAccount tự đặt đơn và trả bằng số dư của bạn |
| Thanh toán lỗi dễ thành đặt trùng đơn | Chạy lại chỉ trả đúng hoá đơn đó, không đặt đơn thứ hai |
| Khách phải hỏi hỗ trợ xem chứng chỉ đã cấp chưa | Trạng thái xác thực và nút tải chứng chỉ ở trang dịch vụ |

## Module WHMCS làm được gì

<img src="images/features-vi.png" alt="Đặt đơn chứng chỉ; Đặt kèm CSR; Xác thực và tải về; Gia hạn và nâng cấp; Tạm ngưng rõ ràng; Tab quản trị">

## Từ hoá đơn đã trả đến đơn chứng chỉ

<img src="images/flow-vi.png" alt="Khách trả tiền → Module đặt đơn → Trả hoá đơn → Đã đặt chứng chỉ">

## Gói zip có gì và cần gì

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud_ssl.php | Các hàm WHMCS: tạo, tạm ngưng, gia hạn, huỷ, đổi gói, trang khách và trang quản trị |
| lib/SslGroup.php | Thao tác, từ khoá nhận sản phẩm và phần tổng quan của nhóm này |
| templates/clientarea.tpl | Trang dịch vụ khách nhìn thấy |
| hitechcloud-whmcs-core | Addon bắt buộc: thông tin đăng nhập, HTTP client dùng SDK PHP, nhập sản phẩm, đồng bộ hằng ngày |

## Cài lên WHMCS

1. Cài và cấu hình hitechcloud-whmcs-core
2. Giải nén module vào thư mục gốc WHMCS
3. Nhập sản phẩm của nhóm này ở Addons, HiTechCloud Reseller
4. Kiểm giá và mô tả rồi bỏ ẩn sản phẩm

```bash
unzip hitechcloud-whmcs-ssl-<version>.zip \
  -d /path/to/whmcs

# Addons > HiTechCloud Reseller > Import
#   module: hitechcloud_ssl
# optional: System Settings > Servers
#   type: hitechcloud_ssl
#   hostname: ote.hitechcloud.vn (test)
#   password: your API token
```

## Cần kiểm tra trước khi bán

- **Bắt buộc có addon lõi.** Module không chạy nếu thiếu hitechcloud-whmcs-core: WHMCS 8.x, PHP 8.1 đến 8.4
- **Terminate là yêu cầu huỷ.** Yêu cầu huỷ cuối kỳ hoặc ngay; module báo là đã gửi yêu cầu, không báo là đã xoá xong
- **Thử trên OTE trước.** Test tự động dùng WHMCS thay thế và API giả lập. OTE mô phỏng thao tác ghi, không cấp phát, không tính tiền
- **Bắt buộc có CSR.** Thêm custom field CSR, Approver Email, Server Software cho sản phẩm; thiếu CSR thì đơn bị từ chối

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-whmcs-ssl-vi.pdf)
