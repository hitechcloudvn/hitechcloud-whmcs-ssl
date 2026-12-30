<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud Chứng chỉ SSL cho WHMCS: Chứng chỉ SSL của HiTechCloud thành sản phẩm WHMCS: đặt đơn, gia hạn, khách tự quản lý"></p>

# HiTechCloud Chứng chỉ SSL cho WHMCS

[English](README.md) · **Tiếng Việt**

Module cấp phát WHMCS `hitechcloud_ssl` dành cho đại lý HiTechCloud. Module bán chứng chỉ SSL/TLS, và gọi User API công khai của [my.hitechcloud.vn](https://my.hitechcloud.vn) để đặt, gia hạn, tạm ngưng và huỷ từng dịch vụ. Cần addon lõi [hitechcloud-whmcs-core](https://github.com/hitechcloudvn/hitechcloud-whmcs-core) để giữ thông tin đăng nhập, nhập sản phẩm và đồng bộ hằng ngày.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-whmcs-ssl-vi.pptx), [PDF](docs/presentation/hitechcloud-whmcs-ssl-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Module WHMCS làm được gì: Đặt đơn chứng chỉ; Đặt kèm CSR; Xác thực và tải về; Gia hạn và nâng cấp; Tạm ngưng rõ ràng; Tab quản trị"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Khách trả tiền → Module đặt đơn → Trả hoá đơn → Đã đặt chứng chỉ"></p>

## Ánh xạ hàm

| Hàm WHMCS | Việc xảy ra ở upstream |
|---|---|
| CreateAccount | `POST /certificate/order` (CSR, email duyệt và phần mềm máy chủ lấy từ custom field sản phẩm, số năm theo chu kỳ), rồi trả hoá đơn bằng số dư. Chạy lại an toàn: nếu lần trước thanh toán lỗi thì chỉ trả lại đúng hoá đơn đó, không đặt đơn thứ hai |
| SuspendAccount | User API không có tạm ngưng cho loại dịch vụ này: tạm ngưng chỉ ở WHMCS và module ghi rõ điều đó vào ghi chú dịch vụ. |
| UnsuspendAccount | Đảo lại việc tạm ngưng đã làm (bật máy nếu đã tắt) |
| TerminateAccount | `POST /service/{id}/cancel`: gửi yêu cầu huỷ, cuối kỳ upstream hoặc ngay (thiết lập "On terminate"). Báo là đã gửi yêu cầu, không báo là đã xoá xong |
| Renew | `POST /service/{id}/renew`, trả hoá đơn bằng số dư |
| ChangePackage | Chỉ khi dịch vụ có sản phẩm mới trong `GET /service/{id}/upgrade`; nếu không thì báo lỗi rõ ràng |
| TestConnection | `GET /details` bằng token của server |
| Trang khách | Thông tin dịch vụ từ API (không hiển thị bí mật) và các thao tác bên dưới |
| Quản trị | Tab dịch vụ: mã upstream (gõ mã để liên kết dịch vụ upstream có sẵn), trạng thái, ngày hết hạn, đơn / hoá đơn, ghi chú. Nút: "Sync from HiTechCloud" và mọi thao tác bên dưới không cần nhập liệu (thao tác cần nhập liệu nằm ở trang khách) |

Sản phẩm SSL cần custom field **CSR** (bắt buộc), **Approver Email** và **Server Software**; đơn được gửi tới `POST /certificate/order`.

## Thao tác dịch vụ

Thao tác chỉ hiện khi `GET /service/{id}/methods` của dịch vụ đó có route tương ứng, nên khách
không thấy nút mà dịch vụ upstream không làm được.

| Khoá | Thao tác | Ai dùng | Route upstream |
|---|---|---|---|
| `refresh_status` | Cập nhật trạng thái | khách + quản trị | `GET /service/@id/webnic_ssl_v3/status` hoặc `GET /service/@id/webnic_ssl/status` hoặc `GET /service/@id/daousign_ssl_v2/status` hoặc `GET /service/@id/daousign_ssl/status` |
| `download` | Tải chứng chỉ | khách + quản trị | `GET /service/@id/webnic_ssl_v3/certificate` hoặc `GET /service/@id/webnic_ssl/certificate` hoặc `GET /service/@id/daousign_ssl_v2/certificate` hoặc `GET /service/@id/daousign_ssl/certificate` hoặc `GET /certificate/@id/crt` |
| `change_dcv` | Đổi cách xác thực tên miền | khách + quản trị | `POST /service/@id/webnic_ssl/change-dcv-method` |
| `resend_approver` | Gửi lại email duyệt | khách + quản trị | `POST /service/@id/webnic_ssl/resend-approver-email` |

## Cài đặt

1. Cài và cấu hình [hitechcloud-whmcs-core](https://github.com/hitechcloudvn/hitechcloud-whmcs-core) trước.
2. Giải nén `hitechcloud-whmcs-ssl-<version>.zip` vào thư mục gốc WHMCS (gói chứa `modules/servers/hitechcloud_ssl`).
3. Tuỳ chọn: System Settings → Servers → thêm server loại **hitechcloud_ssl**, hostname
   `api.hitechcloud.vn` hoặc `ote.hitechcloud.vn`, mật khẩu là token, nếu muốn dùng token khác
   token lưu trong addon.
4. Addons → HiTechCloud Reseller → Import: chọn sản phẩm của nhóm này (nhận theo từ khoá:
   ssl, certificate, chứng chỉ) và module `hitechcloud_ssl`. Hoặc tự tạo sản phẩm với module `hitechcloud_ssl` và chọn sản
   phẩm upstream ở "Upstream product ID".

## Thiết lập sản phẩm

| Thiết lập | Ý nghĩa |
|---|---|
| Upstream product ID | Mã sản phẩm HiTechCloud (import tự điền) |
| Billing cycle | `auto` = theo chu kỳ dịch vụ WHMCS, hoặc cố định một chu kỳ upstream |
| On suspend | `local` hoặc `poweroff` (chỉ khi dịch vụ hỗ trợ) |
| On terminate | `end` = cuối kỳ upstream, `immediate` = ngay |
| Auto-pay upstream | Trả hoá đơn upstream bằng số dư |
| Option map | `tên option WHMCS = mã custom field upstream`, mỗi dòng một cặp |
| Client actions | Cho khách dùng các thao tác ở trang khách |

## Thử trên OTE

Đặt môi trường `ote` trong addon (hoặc hostname server `ote.hitechcloud.vn`). OTE trả lời như
production nhưng mô phỏng thao tác ghi, không cấp phát và không tính tiền.

## Phát triển

Test cần core đặt cạnh module: `git clone https://github.com/hitechcloudvn/hitechcloud-whmcs-core core && composer
install --working-dir=core`, rồi chạy `core/modules/addons/hitechcloud/vendor/bin/phpunit`.

## Giấy phép

MIT, xem [LICENSE](LICENSE).

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)
