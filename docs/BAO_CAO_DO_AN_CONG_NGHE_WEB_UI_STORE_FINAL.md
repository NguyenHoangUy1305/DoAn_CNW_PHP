# BÁO CÁO MÔN HỌC CÔNG NGHỆ WEB PHP
# ĐỀ TÀI: XÂY DỰNG WEBSITE BÁN CAMERA VÀ THIẾT BỊ GIÁM SÁT AN NINH MẠNG UI STORE

**Sinh viên thực hiện:** NGUYỄN HOÀNG UY  
**Mã số sinh viên:** DTH235812  
**Lớp:** Đại học Tin học  
**Khoa:** Công nghệ Thông tin - Trường Đại học An Giang  
**Giảng viên hướng dẫn:** ThS. NGUYỄN MINH VĨ  

---

# PHẦN 1: GIỚI THIỆU HỆ THỐNG

## 1.1. Bối cảnh và Tính cấp thiết của Đề tài
Trong kỷ nguyên chuyển đổi số và sự bùng nổ của cuộc Cách mạng Công nghiệp 4.0, hạ tầng mạng truyền thông cùng hệ thống giám sát an ninh đã trở thành huyết mạch công nghệ thiết yếu đối với mọi tổ chức, cơ quan, doanh nghiệp cũng như các hộ gia đình. Các thiết bị kết nối thông minh (IoT), dịch vụ lưu trữ đám mây, các ứng dụng hội nghị truyền hình trực tuyến và hệ sinh thái làm việc từ xa đòi hỏi hạ tầng mạng nội bộ (LAN/WLAN) phải đạt tốc độ cao, độ trễ cực thấp, khả năng chịu tải liên tục và mức độ an ninh nghiêm ngặt.

Song song với việc truyền tải dữ liệu, bài toán giám sát an ninh, phòng ngừa rủi ro và quản lý vận hành từ xa thông qua hệ thống Camera giám sát thông minh (CCTV/Surveillance Cameras) ứng dụng trí tuệ nhân tạo (AI Camera) ngày càng trở nên sống còn. Các dòng camera hiện đại không chỉ dừng lại ở việc ghi hình độ nét cao (4K/Ultra HD), nhìn đêm bằng hồng ngoại thông minh, mà còn tích hợp các thuật toán nhận diện khuôn mặt, phát hiện vượt hàng rào ảo, phân loại người và phương tiện, đàm thoại âm thanh hai chiều và cấp nguồn tích hợp qua dây mạng (PoE - Power over Ethernet).

Tuy nhiên, thị trường thiết bị mạng chuyên dụng (Enterprise Networking) và camera giám sát có những đặc thù kỹ thuật rất phức tạp so với các mặt hàng tiêu dùng thông thường:
- Tính đồng bộ và tính hệ thống rất cao: Một hệ thống mạng và an ninh tiêu chuẩn đòi hỏi sự kết hợp tương thích giữa Thiết bị định tuyến (Router/Cloud Gateway), Thiết bị chuyển mạch (PoE Switch), Bộ phát sóng không dây (WiFi 6/WiFi 7 Access Points), Camera an ninh AI và Đầu ghi hình mạng (NVR). Khách hàng cần thông tin tư vấn kỹ thuật chính xác về chuẩn giao tiếp, công suất tiêu thụ điện PoE, băng thông Uplink (1Gbps, 2.5Gbps, 10Gbps SFP+) và diện tích vùng phủ sóng.
- Giá trị thiết bị hạ tầng chuyên dụng (Ubiquiti UniFi, Cisco Systems, MikroTik, Aruba HPE, Ruijie Reyee) thường tương đối cao, tạo rào cản chi phí lớn cho các doanh nghiệp vừa và nhỏ (SME) hoặc các hộ kinh doanh cá thể. Việc thiếu vắng giải pháp hỗ trợ tài chính trả góp linh hoạt là rào cản trực tiếp làm giảm tỷ lệ chốt hợp đồng.
- Quy trình bảo hành thiết bị mạng và camera đòi hỏi sự chuẩn xác tuyệt đối theo số định danh duy nhất (Serial Number hoặc MAC Address). Việc quản lý bằng sổ bảo hành giấy truyền thống thường xuyên phát sinh lỗi rách nát, nhòe mực, mất mát hoặc bị tráo đổi linh kiện trong môi trường thi công công trình, gây khó khăn cho việc tra cứu ngày hết hạn bảo hành.
- Công tác giao hàng và phân phối thiết bị mạng đòi hỏi tốc độ xử lý nhanh, đặc biệt trong các tình huống ứng cứu sự cố gián đoạn mạng khẩn cấp của doanh nghiệp, đòi hỏi hệ thống phải có cơ chế điều phối vận chuyển hỏa tốc trong 2 giờ hoặc liên kết với các đơn vị bưu chính chuyên nghiệp.

Tại phần lớn các đơn vị phân phối thiết bị an ninh mạng quy mô vừa và nhỏ, hoạt động bán hàng vẫn mang tính chất truyền thống, phụ thuộc vào báo giá Excel thủ công qua email hoặc mạng xã hội. Phương thức này gây ra hàng loạt hạn chế:
- Tồn kho không được cập nhật tức thời theo thời gian thực: Dẫn đến tình trạng nhân viên nhận đơn lắp đặt nhưng trong kho đã hết dòng Switch PoE hoặc mã Camera tương ứng.
- Quy trình thẩm định trả góp diễn ra rời rạc, không có bảng biểu tự động chia nhỏ các kỳ thanh toán hàng tháng để theo dõi thu hồi công nợ.
- Nhân viên tự ý chiết khấu vượt quá biên độ an toàn của doanh nghiệp do thiếu cơ chế kiểm soát trần mã giảm giá (voucher).
- Khách hàng không thể chủ động tra cứu thời hạn bảo hành điện tử của thiết bị sau khi công trình đã bàn giao.

Nhận thức rõ những bất cập trên, đề tài **"Xây dựng Website Bán Camera và Thiết bị Giám sát An ninh Mạng UI Store"** được nghiên cứu và hiện thực hóa. Hệ thống đóng vai trò là một sàn thương mại điện tử chuyên ngành tích hợp giải pháp quản trị doanh nghiệp toàn diện, chuyên cung cấp các giải pháp thiết bị mạng cao cấp (Ubiquiti UniFi, Cisco, MikroTik, Aruba, Ruijie) và hệ thống camera an ninh giám sát, tự động hóa toàn diện từ khâu bán lẻ, phân phối, thanh toán trả góp số, điều phối vận chuyển 1-Click đến quản lý bảo hành điện tử 24 tháng theo số Serial thiết bị.

## 1.2. Mục tiêu của Hệ thống

### 1.2.1. Mục tiêu Tổng quát
Xây dựng một nền tảng website thương mại điện tử chuyên sâu ngành thiết bị mạng viễn thông và camera giám sát an ninh. Hệ thống cung cấp không gian mua sắm trực tuyến chuyên nghiệp, hiển thị đầy đủ thông số kỹ thuật, hỗ trợ tư vấn thiết bị cho người dùng cá nhân và khách hàng doanh nghiệp; đồng thời cung cấp hệ thống quản trị vận hành nội bộ chặt chẽ, tự động hóa công tác quản lý kho hàng, điều phối giao hàng đa kênh, xét duyệt trả góp số và quản lý bảo hành điện tử minh bạch.

### 1.2.2. Mục tiêu Cụ thể
1. Xây dựng Cổng thông tin mua sắm trực tuyến (Storefront):
   - Cung cấp giao diện hiện đại, tối ưu hóa trải nghiệm người dùng (UI/UX) và tương thích hoàn toàn trên mọi thiết bị di động cũng như máy tính bảng (Responsive Web Design).
   - Tổ chức hệ thống danh mục chuyên sâu: Thiết bị Cổng đám mây (Cloud Gateways), Bộ phát sóng WiFi Access Points (WiFi 6/WiFi 7), Thiết bị chuyển mạch PoE Switches, Camera an ninh Protect, Thiết bị định tuyến công nghiệp (Routers), và Hạ tầng Tủ Rack, Cáp mạng.
   - Xây dựng bộ công cụ lọc sản phẩm đa tiêu chí: Lọc theo hãng sản xuất (Ubiquiti Networks, Cisco Systems, MikroTik, Aruba Networks, Ruijie Networks), phân loại theo khoảng giá đầu tư, số lượng cổng mạng, lượt xem và mức độ bán chạy.
   - Trang chi tiết sản phẩm hiển thị tường minh bảng thông số kỹ thuật (Datasheet), hình ảnh thực tế, giá bán lẻ, giá khuyến mãi, trạng thái sẵn hàng trong kho và khu vực đánh giá sao thực tế từ người dùng.
2. Tự động hóa Quy trình Quản trị Đơn hàng và Vận hành Tồn kho:
   - Mô hình hóa quy trình xử lý đơn hàng theo 5 trạng thái tiêu chuẩn: Chờ xử lý, Đang xử lý, Đang giao, Đã giao, và Đã hủy.
   - Quản lý tồn kho tức thời (Real-time Inventory): Tự động trừ số lượng hàng trong kho và ghi nhận lượt sử dụng voucher khi khách đặt hàng thành công; đồng thời tự động hoàn trả số lượng tồn kho và khôi phục voucher khi đơn hàng bị hủy bỏ bởi khách hàng hoặc nhân viên.
   - Tích hợp công cụ Điều phối Giao hàng Nhanh **1-Click Carrier Dispatch**: Hỗ trợ 4 phương thức bàn giao thiết bị linh hoạt:
     - Giao hỏa tốc 2 giờ (UI Express 2H) đáp ứng nhu cầu thay thế, khắc phục sự cố mạng khẩn cấp của các doanh nghiệp.
     - Dịch vụ bưu chính Viettel Post phục vụ giao hàng tiêu chuẩn toàn quốc.
     - Dịch vụ Giao Hàng Nhanh (GHN).
     - Khách hàng nhận và kiểm tra thiết bị trực tiếp tại Showroom công ty.
   - Hệ thống tự động phát sinh mã vận đơn bưu điện phục vụ tra cứu hành trình, lưu trữ tên và số điện thoại liên hệ của nhân viên giao hàng.
3. Xây dựng Module Tài chính và Trả góp Trực tuyến:
   - Cung cấp tính năng đăng ký mua trả góp thiết bị mạng và camera phục vụ nhu cầu lắp đặt: Tiếp nhận số Căn cước công dân (CCCD 12 chữ số), hình ảnh chụp 2 mặt thẻ CCCD, mức thu nhập hàng tháng, nghề nghiệp và số điện thoại người tham chiếu bảo lãnh.
   - Cung cấp giao diện thẩm định hồ sơ dành cho nhân viên kinh doanh: Kiểm tra tính xác thực của thông tin định danh, xét duyệt hoặc từ chối hồ sơ kèm lý do minh bạch.
   - Tự động hóa tính toán tài chính: Ngay khi hồ sơ được duyệt, hệ thống tự động chia nhỏ giá trị hợp đồng thành các kỳ thanh toán linh hoạt (3, 6, 9, 12 tháng), phát sinh bảng tiến độ thu nợ định kỳ và quản lý các khoản phí phạt nếu phát sinh thanh toán quá hạn.
4. Hiện đại hóa Dịch vụ Hậu mãi bằng Hệ thống Bảo hành Điện tử (E-Warranty):
   - Xóa bỏ hoàn toàn hình thức sổ bảo hành giấy truyền thống, giải quyết triệt để rủi ro rách nát, nhòe thông tin hoặc làm mất chứng từ trong quá trình thi công công trình.
   - Mỗi thiết bị mạng hoặc camera sau khi được bàn giao thành công (`trangthai = 3`) sẽ được hệ thống tự động sinh một mã Serial Number độc bản và tự động kích hoạt gói bảo hành điện tử chính hãng có thời hạn tròn 24 tháng.
   - Cung cấp cổng tra cứu bảo hành trực tuyến công khai: Người sử dụng chỉ cần nhập số Serial Number là có thể kiểm tra chính xác thời điểm kích hoạt, ngày kết thúc bảo hành và lịch sử xử lý kỹ thuật của thiết bị.
5. Kiểm soát Chiến lược Giá và Phân quyền Hạn mức Voucher:
   - Phân quyền cho nhân viên kinh doanh chủ động phát hành mã voucher khuyến mãi để đàm phán hợp đồng, nhưng hệ thống áp đặt trần chiết khấu tối đa không vượt quá 15% tổng giá trị đơn hàng, giúp bảo vệ biên độ lợi nhuận ròng của doanh nghiệp.
6. Đảm bảo An toàn Thông tin và Toàn vẹn Dữ liệu:
   - Sử dụng thuật toán băm mật khẩu một chiều Bcrypt (Cost Factor 10) để bảo vệ toàn bộ tài khoản người dùng, nhân viên và quản trị viên.
   - Sử dụng cơ chế kết nối cơ sở dữ liệu PDO với 100% câu lệnh truy vấn dùng Prepared Statements, triệt tiêu hoàn toàn nguy cơ tấn công SQL Injection.
   - Lọc và làm sạch dữ liệu đầu vào, ngăn chặn tấn công Cross-Site Scripting (XSS).
   - Tích hợp hệ thống Nhật ký An ninh (Audit Log) ghi vết toàn bộ hành vi thêm, sửa, xóa, đăng nhập kèm địa chỉ IP máy trạm và dấu thời gian chính xác.

## 1.3. Phạm vi và Đối tượng Sử dụng

### 1.3.1. Phạm vi Nghiên cứu và Triển khai
- Phạm vi nghiệp vụ: Tập trung vào chuỗi cung ứng và kinh doanh thiết bị mạng viễn thông, thiết bị an ninh giám sát (Camera AI, NVR, PoE Switch, WiFi AP, Router), bao gồm các khâu: Bán lẻ thanh toán khi nhận hàng (COD); Bán hàng trả góp dự án; Quản lý kho hàng chuyên dụng; Điều phối bưu chính 1-Click; Phát hành voucher khuyến mãi có hạn mức; và Quản lý bảo hành điện tử 24 tháng theo số Serial thiết bị.
- Phạm vi công nghệ: Hệ thống được xây dựng trên nền tảng máy chủ Web Apache, ngôn ngữ lập trình kịch bản phía máy chủ PHP hướng đối tượng (OOP), hệ quản trị cơ sở dữ liệu quan hệ MySQL/MariaDB, giao diện Responsive Web Design trên nền HTML5, CSS3, JavaScript, Bootstrap và công nghệ truyền thông bất đồng bộ AJAX.

### 1.3.2. Đối tượng Sử dụng và Đặc tả Vai trò (Actors)
1. Khách hàng (Customer - End User): Khách hàng cá nhân, kỹ sư công nghệ, đại diện doanh nghiệp hoặc nhà thầu thi công có nhu cầu tìm hiểu và mua sắm thiết bị mạng, camera giám sát. Thực hiện các thao tác: đăng ký tài khoản (email, số điện thoại 10 số); quản lý địa chỉ nhận hàng; tra cứu thông số kỹ thuật; đặt hàng COD hoặc trả góp trực tuyến; áp dụng voucher; theo dõi lộ trình đơn hàng; tra cứu bảo hành điện tử qua Serial; và đánh giá sản phẩm.
2. Nhân viên Kinh doanh và Điều phối (Staff): Nhân sự nội bộ phụ trách tư vấn, xử lý đơn hàng, điều phối vận chuyển và thẩm định hồ sơ công nợ. Thực hiện các thao tác: tiếp nhận và xác nhận đơn hàng; sử dụng công cụ 1-Click Dispatch để giao hàng qua 4 kênh vận chuyển; xác nhận giao hàng thành công để tự động kích hoạt bảo hành 24 tháng; thẩm định hồ sơ trả góp; và tạo voucher ưu đãi trong hạn mức chiết khấu dưới 15%.
3. Quản trị viên Hệ thống (Administrator): Cấp lãnh đạo quản lý toàn diện hoạt động của hệ thống. Thực hiện các thao tác: quản trị danh mục thiết bị, hãng sản xuất, định giá vốn, giá niêm yết, giá bán lẻ và kiểm soát tồn kho; quản lý nhân sự, phân công quyền hạn; quản lý danh sách khách hàng và cơ chế khóa tài khoản Blacklist đối với trường hợp gian lận; xem bảng điều khiển (Dashboard) phân tích doanh thu; và kiểm tra toàn diện nhật ký bảo mật (Audit Log).

---

# PHẦN 2: PHÂN TÍCH HỆ THỐNG

## 2.1. Phân tích Yêu cầu (Sơ đồ Use Case)

### 2.1.1. Sơ đồ Use Case Tổng quan Hệ thống
Sơ đồ Use Case tổng quan thể hiện phạm vi tương tác giữa ba tác nhân (Actors) chính với các phân hệ chức năng trong hệ thống UI Store:

```mermaid
flowchart LR
    ActCustomer((Khách hàng))
    ActStaff((Nhân viên kinh doanh))
    ActAdmin((Quản trị viên))

    subgraph SubPublic [Phân hệ Khách hàng và Mua sắm]
        UC_Auth([Đăng ký / Đăng nhập])
        UC_Search([Tra cứu & Lọc Thiết bị Mạng, Camera])
        UC_Cart([Quản lý Giỏ hàng])
        UC_Checkout([Đặt hàng COD & Áp Voucher])
        UC_Installment([Đăng ký Mua Trả góp])
        UC_WarrantyCheck([Tra cứu Bảo hành Serial])
        UC_Review([Đánh giá & Chấm sao Thiết bị])
    end

    subgraph SubStaff [Phân hệ Nghiệp vụ Nhân viên]
        UC_OrderProc([Xử lý & Điều phối Đơn hàng])
        UC_VoucherIssue([Phát hành Voucher Hạn mức <= 15%])
        UC_InstallmentVerify([Thẩm định Hồ sơ Trả góp])
        UC_WarrantyManage([Kích hoạt & Tiếp nhận Bảo hành])
    end

    subgraph SubAdmin [Phân hệ Quản trị Hệ thống]
        UC_ProductManage([Quản trị Thiết bị, Danh mục & Brand])
        UC_UserManage([Quản trị Nhân sự & Khách hàng Blacklist])
        UC_Report([Báo cáo Thống kê Doanh thu & Tồn kho])
        UC_AuditLog([Giám sát Nhật ký An ninh Audit Log])
    end

    ActCustomer --> UC_Auth
    ActCustomer --> UC_Search
    ActCustomer --> UC_Cart
    ActCustomer --> UC_Checkout
    ActCustomer --> UC_Installment
    ActCustomer --> UC_WarrantyCheck
    ActCustomer --> UC_Review

    ActStaff --> UC_Auth
    ActStaff --> UC_OrderProc
    ActStaff --> UC_VoucherIssue
    ActStaff --> UC_InstallmentVerify
    ActStaff --> UC_WarrantyManage

    ActAdmin --> UC_Auth
    ActAdmin --> UC_ProductManage
    ActAdmin --> UC_UserManage
    ActAdmin --> UC_Report
    ActAdmin --> UC_AuditLog
    ActAdmin --> UC_OrderProc
```

### 2.1.2. Sơ đồ Use Case Chi tiết: Phân hệ Khách hàng
Mô tả các chức năng chi tiết mà Khách hàng thực hiện trên giao diện Storefront:

```mermaid
flowchart TB
    ActorCust((Khách hàng))

    UC_Login([Đăng nhập Tài khoản])
    UC_Reg([Đăng ký Tài khoản])
    UC_ViewProd([Xem Chi tiết Thiết bị Mạng / Camera])
    UC_AddToCart([Thêm vào Giỏ hàng])
    UC_ApplyVoucher([Nhập Mã Voucher Khuyến mãi])
    UC_PlaceOrder([Xác nhận Đặt hàng COD])
    UC_ApplyInstall([Gửi Hồ sơ Vay Trả góp])
    UC_TrackOrder([Theo dõi Lộ trình Đơn hàng])
    UC_CheckWar([Tra cứu Bảo hành Serial])
    UC_PostReview([Gửi Đánh giá Sản phẩm])

    ActorCust --> UC_Login
    ActorCust --> UC_Reg
    ActorCust --> UC_ViewProd
    ActorCust --> UC_AddToCart
    ActorCust --> UC_TrackOrder
    ActorCust --> UC_CheckWar

    UC_AddToCart ..> UC_ViewProd : <<include>>
    UC_PlaceOrder ..> UC_AddToCart : <<include>>
    UC_PlaceOrder <.. UC_ApplyVoucher : <<extend>>
    UC_PlaceOrder <.. UC_ApplyInstall : <<extend>>
    UC_TrackOrder <.. UC_PostReview : <<extend>>
```

### 2.1.3. Sơ đồ Use Case Chi tiết: Phân hệ Nhân viên
Mô tả các thao tác nghiệp vụ điều phối, thẩm định và bán hàng của Nhân viên:

```mermaid
flowchart TB
    ActorStaff((Nhân viên))

    UC_LoginStaff([Đăng nhập Hệ thống Quản trị])
    UC_ViewOrders([Xem Danh sách Đơn hàng Chờ xử lý])
    UC_ApproveOrder([Xác nhận Tiếp nhận Đơn hàng])
    UC_AssignShipper([Điều phối Vận chuyển 1-Click])
    UC_CompleteOrder([Xác nhận Đã giao & Kích hoạt Bảo hành])
    UC_CancelOrder([Hủy Đơn & Hoàn trả Tồn kho])
    UC_CreateVoucher([Tạo Voucher Hạn mức <= 15%])
    UC_ReviewInstallment([Thẩm định Hồ sơ Trả góp])
    UC_TrackInstallment([Theo dõi Kỳ hạn Đóng tiền])

    ActorStaff --> UC_LoginStaff
    ActorStaff --> UC_ViewOrders
    ActorStaff --> UC_CreateVoucher
    ActorStaff --> UC_ReviewInstallment
    ActorStaff --> UC_TrackInstallment

    UC_ApproveOrder ..> UC_ViewOrders : <<include>>
    UC_AssignShipper ..> UC_ApproveOrder : <<include>>
    UC_CompleteOrder ..> UC_AssignShipper : <<include>>
    UC_CancelOrder ..> UC_ViewOrders : <<extend>>
```

### 2.1.4. Sơ đồ Use Case Chi tiết: Phân hệ Quản trị viên
Mô tả toàn bộ thẩm quyền tối cao của Quản trị viên hệ thống:

```mermaid
flowchart TB
    ActorAdmin((Quản trị viên))

    UC_ManageProd([Quản lý Sản phẩm Thiết bị Mạng & Camera])
    UC_ManageCat([Quản lý Danh mục & Thương hiệu])
    UC_ManageStaff([Quản lý Nhân sự & Phân quyền])
    UC_ManageCust([Quản lý Khách hàng])
    UC_LockUser([Khóa Tài khoản Blacklist])
    UC_ViewAnalytics([Xem Biểu đồ Thống kê Doanh thu])
    UC_ViewAuditLogs([Khai thác Nhật ký An ninh Audit Log])

    ActorAdmin --> UC_ManageProd
    ActorAdmin --> UC_ManageCat
    ActorAdmin --> UC_ManageStaff
    ActorAdmin --> UC_ManageCust
    ActorAdmin --> UC_ViewAnalytics
    ActorAdmin --> UC_ViewAuditLogs

    UC_LockUser ..> UC_ManageCust : <<extend>>
```

### 2.1.5. Bảng Đặc tả Chi tiết 25 Use Case Nghiệp vụ của Hệ thống

| Mã UC | Tên Use Case | Tác nhân | Mô tả Nghiệp vụ | Điều kiện Tiên quyết | Kết quả Đạt được |
| :--- | :--- | :--- | :--- | :--- | :--- |
| UC-01 | Đăng ký tài khoản | Khách hàng | Khách hàng tạo tài khoản bằng email, số điện thoại chuẩn 10 số và mật khẩu | Chưa đăng nhập | Tài khoản mới được khởi tạo, mật khẩu mã hóa Bcrypt |
| UC-02 | Đăng nhập hệ thống | Tất cả | Xác thực email và mật khẩu để cấp phiên làm việc (Session) | Đã có tài khoản | Cấp quyền phiên làm việc theo vai trò (Role 1/2/3) |
| UC-03 | Tra cứu và lọc thiết bị | Khách hàng | Tìm kiếm thiết bị theo từ khóa, lọc theo hãng (UniFi, Cisco...), giá bán | Không có | Danh sách sản phẩm đáp ứng chính xác tiêu chí |
| UC-04 | Quản lý giỏ hàng | Khách hàng | Thêm sản phẩm, thay đổi số lượng, xóa sản phẩm trong giỏ hàng | Sản phẩm còn hàng | Giỏ hàng được cập nhật kèm tổng tiền tạm tính |
| UC-05 | Áp dụng mã giảm giá | Khách hàng | Nhập mã voucher, hệ thống kiểm tra điều kiện đơn tối thiểu, số lượng còn lại | Giỏ hàng > 0 | Khấu trừ số tiền giảm hợp lệ vào tổng thanh toán |
| UC-06 | Đặt hàng COD | Khách hàng | Xác nhận địa chỉ nhận hàng, chọn thanh toán khi nhận hàng và hoàn tất đơn | Đã đăng nhập, giỏ có hàng | Đơn hàng trạng thái Chờ xử lý, trừ tồn kho tức thời |
| UC-07 | Đăng ký mua trả góp | Khách hàng | Nhập CCCD 12 số, upload ảnh 2 mặt, thu nhập, người thân, chọn kỳ hạn 3-12 tháng | Giỏ hàng có sản phẩm | Hồ sơ trả góp được tạo ở trạng thái Chờ duyệt |
| UC-08 | Tra cứu bảo hành Serial | Khách hàng | Nhập mã Serial Number thiết bị để kiểm tra ngày kích hoạt và hạn 24 tháng | Không có | Hiển thị thẻ bảo hành điện tử chính hãng minh bạch |
| UC-09 | Gửi đánh giá sản phẩm | Khách hàng | Chấm điểm từ 1 đến 5 sao và viết nhận xét về chất lượng thiết bị | Đã mua sản phẩm thành công | Đánh giá được ghi nhận ở trạng thái chờ duyệt |
| UC-10 | Quản lý sổ địa chỉ | Khách hàng | Thêm mới, chỉnh sửa, chọn một địa chỉ làm mặc định khi giao hàng | Đã đăng nhập | Cập nhật danh sách địa chỉ giao nhận của khách |
| UC-11 | Xem danh sách đơn hàng | Nhân viên, Admin | Xem bảng danh sách đơn hàng phân theo 5 tab trạng thái vòng đời | Tài khoản nhân viên/admin | Bảng danh sách đơn hàng hiển thị trực quan |
| UC-12 | Xác nhận tiếp nhận đơn | Nhân viên | Kiểm tra kho và chuyển trạng thái đơn từ Chờ xử lý sang Đang xử lý | Đơn ở trạng thái Chờ xử lý | Đơn hàng sẵn sàng đóng gói và phân phối |
| UC-13 | Điều phối 1-Click Carrier | Nhân viên | Chọn 1 trong 4 hình thức giao (UI Express 2H, Viettel Post, GHN, Showroom) | Đơn ở trạng thái Đang xử lý | Đơn chuyển Đang giao, sinh mã vận đơn, tên và sđt shipper |
| UC-14 | Xác nhận giao thành công | Nhân viên | Xác nhận shipper đã giao hàng, tự động kích hoạt bảo hành điện tử 24 tháng | Đơn ở trạng thái Đang giao | Đơn chuyển Đã giao, thanh toán thành công, sinh Serial bảo hành |
| UC-15 | Hủy đơn và hoàn kho | Nhân viên, Khách | Hủy đơn hàng và nhập lý do, hệ thống tự động hoàn lại tồn kho và voucher | Đơn chưa ở trạng thái Đã giao | Tồn kho sản phẩm được cộng lại, phục hồi lượt voucher |
| UC-16 | Tạo voucher có hạn mức | Nhân viên | Nhân viên tạo mã giảm giá, kiểm soát tỷ lệ chiết khấu tối đa không quá 15% | Tài khoản nhân viên | Voucher được tạo và gắn quyền quản lý với nhân viên |
| UC-17 | Thẩm định hồ sơ trả góp | Nhân viên | Kiểm tra CCCD 12 số, ảnh chụp 2 mặt, thu nhập, liên hệ người tham chiếu | Hồ sơ ở trạng thái Chờ duyệt | Hồ sơ chuyển sang trạng thái Đã duyệt hoặc Từ chối |
| UC-18 | Tạo kỳ đóng tiền trả góp | Nhân viên | Khi hồ sơ được duyệt, hệ thống tự động sinh N kỳ đóng tiền hàng tháng | Hồ sơ trả góp đã được duyệt | Bảng tiến độ thu hồi công nợ được khởi tạo đầy đủ |
| UC-19 | Quản lý sản phẩm | Admin | Thêm mới, chỉnh sửa thông tin, giá vốn, giá bán, số lượng tồn kho | Quyền Admin | Dữ liệu thiết bị mạng và camera được cập nhật |
| UC-20 | Quản lý danh mục & brand | Admin | Thêm, sửa, xóa các nhóm danh mục thiết bị và các hãng sản xuất | Quyền Admin | Cấu trúc phân loại sản phẩm được chuẩn hóa |
| UC-21 | Quản trị nhân sự | Admin | Tạo tài khoản nhân viên, phân công chức vụ, ghi nhận ngày vào làm | Quyền Admin | Nhân sự mới được cấp tài khoản truy cập hệ thống |
| UC-22 | Quản trị khách hàng | Admin | Xem lịch sử mua sắm, áp dụng cơ chế khóa Blacklist với khách vi phạm | Quyền Admin | Tài khoản vi phạm bị chặn vĩnh viễn quyền đặt hàng |
| UC-23 | Báo cáo thống kê doanh thu | Admin | Xem biểu đồ doanh thu, cơ cấu đơn hàng, tỷ lệ hoàn đơn theo chu kỳ | Quyền Admin | Báo cáo kinh doanh trực quan phục vụ ra quyết định |
| UC-24 | Giám sát nhật ký an ninh | Admin | Khai thác bảng Audit Log ghi vết thao tác, địa chỉ IP và dấu thời gian | Quyền Admin | Báo cáo an ninh phục vụ công tác thanh tra hệ thống |
| UC-25 | Quản lý tin tức kỹ thuật | Admin | Đăng tải bài viết hướng dẫn cấu hình mạng, giới thiệu giải pháp camera | Quyền Admin | Bài viết công nghệ được hiển thị trên Storefront |

---

## 2.2. Phân tích Lớp (Sơ đồ Lớp - Class Diagram)

### 2.2.1. Nguyên tắc Xây dựng Sơ đồ Lớp
Sơ đồ lớp được thiết kế tuân thủ nghiêm ngặt theo mô hình thực thể dữ liệu thực tế trong hệ thống UI Store:
- Tên lớp tương ứng chính xác với 14 thực thể dữ liệu trong cơ sở dữ liệu.
- 100% các thuộc tính được ánh xạ đầy đủ từ các cột trong bảng cơ sở dữ liệu với kiểu dữ liệu nguyên thủy chuẩn.
- Toàn bộ thuộc tính đều có phạm vi truy cập Private (-).
- Các phương thức nghiệp vụ đều có phạm vi truy cập Public (+) với danh sách tham số và kiểu trả về minh bạch.
- Các mối quan hệ thể hiện đúng bản chất hướng đối tượng: Quan hệ Cấu thành (Composition - `*--`), Quan hệ Kết tập (Aggregation - `o--`), Quan hệ Liên kết (Association - `--`).

### 2.2.2. Sơ đồ Lớp Chi tiết Toàn hệ thống

```mermaid
classDiagram
    class NguoiDung {
        -int id
        -string email
        -string sodienthoai
        -string matkhau
        -string hoten
        -int loai
        -int nhanvien_id
        -int trangthai
        -string hinhanh
        -string cccd
        -int is_blacklist
        -date ngayvaolam
        -string chucvu
        +dangNhap(string email, string matkhau) bool
        +dangKy() bool
        +doiMatKhau(string matKhauMoi) bool
        +khoaTaiKhoan() void
    }

    class DiaChi {
        -int id
        -int nguoidung_id
        -string diachi
        -int macdinh
        +themDiaChi() bool
        +capNhatDiaChi() bool
        +thietLapMacDinh() void
    }

    class ThuongHieu {
        -int id
        -string tenthuonghieu
        -string logo
        -string mota
        -int trangthai
        +themThuongHieu() bool
        +capNhatThuongHieu() bool
        +layDanhSach() array
    }

    class DanhMuc {
        -int id
        -string tendanhmuc
        -int thuonghieu_id
        +themDanhMuc() bool
        +capNhatDanhMuc() bool
        +layTheoThuongHieu(int thuonghieu_id) array
    }

    class MatHang {
        -int id
        -string tenmathang
        -string mota
        -float giagoc
        -int gianiemyet
        -float giaban
        -int soluongton
        -string hinhanh
        -int danhmuc_id
        -int luotxem
        -int luotmua
        -int thuonghieu_id
        +themMatHang() bool
        +capNhatKho(int soLuong) bool
        +tangLuotXem() void
        +kiemTraTonKho(int soLuongMua) bool
    }

    class Voucher {
        -int id
        -string mavoucher
        -string mota
        -string loai
        -float giatri
        -float dieukien
        -float giam_toida
        -int soluong
        -int dasudung
        -date ngaybatdau
        -date ngayketthuc
        -int nhanvien_id
        -int trangthai
        +kiemTraHopLe(float tongTien) bool
        +tangLuotSuDung() void
        +hoanLuotSuDung() void
    }

    class DonHang {
        -int id
        -int nguoidung_id
        -int diachi_id
        -datetime ngay
        -float tongtien
        -float voucher_giam
        -string mavoucher
        -string ghichu
        -string phuongthuctt
        -int trangthaitt
        -int tragop_kyhan
        -string mavandon
        -string shipper_ten
        -string shipper_sdt
        -string lydohuy
        +taoDonHang() bool
        +capNhatTrangThai(int trangThai) bool
        +dieuPhoiVanChuyen(string carrier, string ten, string sdt) bool
        +huyDonHang(string lyDo) bool
    }

    class DonHangChiTiet {
        -int id
        -int donhang_id
        -int mathang_id
        -float dongia
        -int soluong
        -float thanhtien
        +tinhThanhTien() float
        +luuChiTiet() bool
    }

    class TraGop {
        -int id
        -int donhang_id
        -int khachhang_id
        -string cccd
        -string hoten
        -date ngaysinh
        -string anh_cccd_truoc
        -string anh_cccd_sau
        -string nghenghiep
        -string thunhap
        -string sodt_nguoithan
        -decimal tongtien
        -int sothang
        -decimal tiengop_hangthang
        -date ngaybatdau
        -int trangthai
        -int so_lan_nhac
        -datetime ngaytao
        +nopHoSo() bool
        +thamDinh(int ketQua) bool
        +taoKyThanhToan() void
    }

    class TraGopKy {
        -int id
        -int tragop_id
        -int ky_thu
        -decimal sotien
        -date ngay_denhan
        -datetime ngay_thanhtoan
        -int trangthai
        -decimal phiphat
        +dongTienKy(decimal soTienNop) bool
        +tinhPhiPhat() decimal
    }

    class BaoHanh {
        -int id
        -int donhang_id
        -int mathang_id
        -int nguoidung_id
        -string maserial
        -datetime ngaykichhoat
        -datetime ngayhethan
        -int trangthai
        +kichHoatBaoHanh() bool
        +kiemTraHanBaoHanh() bool
    }

    class DanhGia {
        -int id
        -int mathang_id
        -int nguoidung_id
        -string hoten
        -int sosao
        -string noidung
        -datetime ngay
        -int trangthai
        +guiDanhGia() bool
        +duyetDanhGia() void
    }

    class BaiViet {
        -int id
        -string tieude
        -text tomtat
        -mediumtext noidung
        -string hinhanh
        -datetime ngaydang
        -int luotxem
        -int trangthai
        +themBaiViet() bool
        +capNhatBaiViet() bool
        +tangLuotXem() void
    }

    class NhatKy {
        -int id
        -int nguoidung_id
        -string hanhdong
        -text chitiet
        -string ip
        -datetime thoigian
        +ghiNhatKy(int nguoidung_id, string hanhdong, string chitiet, string ip) void
    }

    NguoiDung "1" -- "0..*" DiaChi : so_huu
    NguoiDung "1" -- "0..*" DonHang : dat_hang
    NguoiDung "1" -- "0..*" Voucher : tao_ma
    NguoiDung "1" -- "0..*" TraGop : dang_ky
    NguoiDung "1" -- "0..*" BaoHanh : chu_so_huu
    NguoiDung "1" -- "0..*" DanhGia : viet_danh_gia
    NguoiDung "1" -- "0..*" NhatKy : phat_sinh

    ThuongHieu "1" -- "0..*" DanhMuc : phan_loai
    ThuongHieu "1" -- "0..*" MatHang : san_xuat
    DanhMuc "1" -- "0..*" MatHang : chua

    DonHang "1" *-- "1..*" DonHangChiTiet : gom_co
    DonHang "1" -- "0..1" TraGop : co_the_tra_gop
    DonHang "1" -- "0..*" BaoHanh : sinh_bao_hanh
    DonHang --> DiaChi : giao_den

    DonHangChiTiet --> MatHang : tham_chieu
    DanhGia --> MatHang : danh_gia_ve

    TraGop "1" *-- "1..*" TraGopKy : chia_thanh
```

### 2.2.3. Bảng Mô tả Trách nhiệm các Lớp Chính

- **Lớp NguoiDung:** Đại diện cho tất cả các chủ thể tương tác trong hệ thống (Khách hàng, Nhân viên kinh doanh, Quản trị viên). Quản lý thông tin định danh (CCCD 12 số, số điện thoại 10 số, email), quản lý vai trò thông qua thuộc tính `loai` và kiểm soát khóa tài khoản qua `is_blacklist`.
- **Lớp DonHang và DonHangChiTiet:** Thể hiện quan hệ Cấu thành (Composition). DonHangChiTiet không thể tồn tại độc lập nếu thiếu DonHang. Quản lý toàn bộ thông tin thanh toán, mã voucher giảm giá, hình thức thanh toán COD hoặc Trả góp, cùng thông tin điều phối shipper và mã vận đơn.
- **Lớp TraGop và TraGopKy:** Thể hiện quan hệ Cấu thành. Quản lý việc thẩm định hồ sơ công nợ. Khi được nhân viên phê duyệt, hệ thống tự động sinh ra N đối tượng TraGopKy tương ứng với số tháng trả góp (3, 6, 9, 12 tháng) để quản lý lịch trình thu nợ và tính phí phạt trả chậm.
- **Lớp BaoHanh:** Quản lý dịch vụ bảo hành điện tử 24 tháng cho thiết bị mạng và camera. Khi đơn hàng được bàn giao thành công, đối tượng BaoHanh được tạo tự động với mã Serial Number độc bản, cho phép khách hàng tra cứu công khai trực tuyến.

---

# PHẦN 3: THIẾT KẾ HỆ THỐNG

## 3.1. Thiết kế Dữ liệu (Sơ đồ Relationships và Mô tả các Bảng Dữ liệu)

### 3.1.1. Sơ đồ Thực thể Liên kết (ERD - Relationships)
Sơ đồ sau đây mô phỏng chính xác 100% cấu trúc 14 bảng quan hệ được kết xuất từ phpMyAdmin Designer của hệ thống UI Store:

```mermaid
erDiagram
    nguoidung ||--o{ diachi : "1:N"
    nguoidung ||--o{ donhang : "1:N"
    nguoidung ||--o{ voucher : "1:N"
    nguoidung ||--o{ tragop : "1:N"
    nguoidung ||--o{ baohanh : "1:N"
    nguoidung ||--o{ danhgia : "1:N"
    nguoidung ||--o{ nhatky : "1:N"
    nguoidung |o--o{ nguoidung : "quan_ly_nhanvien"

    thuonghieu ||--o{ danhmuc : "1:N"
    thuonghieu ||--o{ mathang : "1:N"
    danhmuc ||--o{ mathang : "1:N"

    donhang ||--|{ donhangct : "1:N"
    donhang ||--o| tragop : "1:1"
    donhang ||--o{ baohanh : "1:N"
    diachi ||--o{ donhang : "1:N"

    mathang ||--o{ donhangct : "1:N"
    mathang ||--o{ danhgia : "1:N"
    mathang ||--o{ baohanh : "1:N"

    tragop ||--|{ tragop_ky : "1:N"

    nguoidung {
        int id PK
        string email
        string sodienthoai
        string matkhau
        string hoten
        int loai
        int nhanvien_id FK
        int trangthai
        string hinhanh
        string cccd
        int is_blacklist
        date ngayvaolam
        string chucvu
    }

    diachi {
        int id PK
        int nguoidung_id FK
        string diachi
        int macdinh
    }

    thuonghieu {
        int id PK
        string tenthuonghieu
        string logo
        string mota
        int trangthai
    }

    danhmuc {
        int id PK
        string tendanhmuc
        int thuonghieu_id FK
    }

    mathang {
        int id PK
        string tenmathang
        string mota
        float giagoc
        int gianiemyet
        float giaban
        int soluongton
        string hinhanh
        int danhmuc_id FK
        int luotxem
        int luotmua
        int thuonghieu_id FK
    }

    voucher {
        int id PK
        string mavoucher
        string mota
        string loai
        float giatri
        float dieukien
        float giam_toida
        int soluong
        int dasudung
        date ngaybatdau
        date ngayketthuc
        int nhanvien_id FK
        int trangthai
    }

    donhang {
        int id PK
        int nguoidung_id FK
        int diachi_id FK
        datetime ngay
        float tongtien
        float voucher_giam
        string mavoucher
        string ghichu
        string phuongthuctt
        int trangthaitt
        int tragop_kyhan
        string mavandon
        string shipper_ten
        string shipper_sdt
        string lydohuy
    }

    donhangct {
        int id PK
        int donhang_id FK
        int mathang_id FK
        float dongia
        int soluong
        float thanhtien
    }

    tragop {
        int id PK
        int donhang_id FK
        int khachhang_id FK
        string cccd
        string hoten
        date ngaysinh
        string anh_cccd_truoc
        string anh_cccd_sau
        string nghenghiep
        string thunhap
        string sodt_nguoithan
        decimal tongtien
        int sothang
        decimal tiengop_hangthang
        date ngaybatdau
        int trangthai
        int so_lan_nhac
        datetime ngaytao
    }

    tragop_ky {
        int id PK
        int tragop_id FK
        int ky_thu
        decimal sotien
        date ngay_denhan
        datetime ngay_thanhtoan
        int trangthai
        decimal phiphat
    }

    baohanh {
        int id PK
        int donhang_id FK
        int mathang_id FK
        int nguoidung_id FK
        string maserial
        datetime ngaykichhoat
        datetime ngayhethan
        int trangthai
    }

    danhgia {
        int id PK
        int mathang_id FK
        int nguoidung_id FK
        string hoten
        int sosao
        string noidung
        datetime ngay
        int trangthai
    }

    baiviet {
        int id PK
        string tieude
        string tomtat
        string noidung
        string hinhanh
        datetime ngaydang
        int luotxem
        int trangthai
    }

    nhatky {
        int id PK
        int nguoidung_id FK
        string hanhdong
        string chitiet
        string ip
        datetime thoigian
    }
```

### 3.1.2. Mô tả Chi tiết 14 Bảng Dữ liệu

#### Bảng 1: nguoidung (Quản lý Người dùng, Nhân viên và Quản trị viên)
| STT | Tên cột | Kiểu dữ liệu | NULL | Khóa | Ý nghĩa nghiệp vụ |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khóa chính tự tăng |
| 2 | email | VARCHAR(50) | NO | | Địa chỉ email đăng nhập duy nhất của người dùng |
| 3 | sodienthoai | VARCHAR(10) | NO | | Số điện thoại di động chuẩn hóa 10 chữ số (03/05/07/08/09) |
| 4 | matkhau | VARCHAR(255) | NO | | Mật khẩu tài khoản được mã hóa một chiều bằng Bcrypt |
| 5 | hoten | VARCHAR(255) | NO | | Họ và tên đầy đủ của người dùng |
| 6 | loai | TINYINT(4) | NO | | Phân quyền vai trò: 1: Quản trị viên, 2: Nhân viên, 3: Khách hàng |
| 7 | nhanvien_id | INT(11) | YES | FK | Mã người quản lý trực tiếp nếu người dùng là nhân viên |
| 8 | trangthai | TINYINT(4) | NO | | Trạng thái hoạt động: 1: Hoạt động bình thường, 0: Tạm khóa |
| 9 | hinhanh | VARCHAR(255) | YES | | Đường dẫn tệp ảnh đại diện (Avatar) |
| 10 | cccd | VARCHAR(12) | YES | | Số Căn cước công dân định danh 12 chữ số |
| 11 | is_blacklist | TINYINT(4) | NO | | Cờ đánh dấu tài khoản gian lận/bom hàng: 0: Bình thường, 1: Blacklist |
| 12 | ngayvaolam | DATE | YES | | Ngày bắt đầu công tác đối với nhân sự |
| 13 | chucvu | VARCHAR(100) | YES | | Chức danh chuyên môn của nhân viên trong doanh nghiệp |

#### Bảng 2: diachi (Sổ địa chỉ Giao hàng của Khách hàng)
| STT | Tên cột | Kiểu dữ liệu | NULL | Khóa | Ý nghĩa nghiệp vụ |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khóa chính tự tăng |
| 2 | nguoidung_id | INT(11) | NO | FK | Mã khách hàng sở hữu địa chỉ, tham chiếu bảng nguoidung(id) |
| 3 | diachi | VARCHAR(255) | NO | | Chuỗi địa chỉ chi tiết (số nhà, tên đường, phường xã, tỉnh thành) |
| 4 | macdinh | TINYINT(4) | NO | | Cờ xác định địa chỉ mặc định khi đặt hàng: 1: Mặc định, 0: Phụ |

#### Bảng 3: thuonghieu (Hãng Sản xuất Thiết bị Mạng & Camera)
| STT | Tên cột | Kiểu dữ liệu | NULL | Khóa | Ý nghĩa nghiệp vụ |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khóa chính tự tăng |
| 2 | tenthuonghieu | VARCHAR(100) | NO | | Tên hãng sản xuất (Ubiquiti Networks, Cisco, MikroTik, Aruba, Ruijie) |
| 3 | logo | VARCHAR(255) | YES | | Đường dẫn tệp hình ảnh logo của thương hiệu |
| 4 | mota | TEXT | YES | | Đoạn văn bản giới thiệu tổng quan về thương hiệu |
| 5 | trangthai | TINYINT(4) | NO | | Trạng thái hiển thị trên website: 1: Hiển thị, 0: Ẩn |

#### Bảng 4: danhmuc (Phân loại Danh mục Thiết bị)
| STT | Tên cột | Kiểu dữ liệu | NULL | Khóa | Ý nghĩa nghiệp vụ |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khóa chính tự tăng |
| 2 | tendanhmuc | VARCHAR(50) | NO | | Tên nhóm thiết bị (Cloud Gateways, WiFi AP, PoE Switch, Camera...) |
| 3 | thuonghieu_id | INT(11) | YES | FK | Thương hiệu trực thuộc nếu có, tham chiếu thuonghieu(id) |

#### Bảng 5: mathang (Sản phẩm Thiết bị Mạng, Camera và Tồn kho)
| STT | Tên cột | Kiểu dữ liệu | NULL | Khóa | Ý nghĩa nghiệp vụ |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khóa chính tự tăng |
| 2 | tenmathang | VARCHAR(255) | NO | | Tên thương mại đầy đủ của thiết bị |
| 3 | mota | TEXT | YES | | Thông số kỹ thuật chi tiết, datasheet, cổng kết nối và công năng |
| 4 | giagoc | FLOAT | NO | | Giá vốn nhập kho của thiết bị |
| 5 | gianiemyet | INT(11) | NO | | Giá bán niêm yết của hãng trước khi chiết khấu |
| 6 | giaban | FLOAT | NO | | Giá bán lẻ áp dụng thực tế cho khách hàng |
| 7 | soluongton | INT(11) | NO | | Số lượng thiết bị thực tế hiện còn trong kho |
| 8 | hinhanh | VARCHAR(255) | YES | | Đường dẫn ảnh đại diện sản phẩm |
| 9 | danhmuc_id | INT(11) | NO | FK | Nhóm danh mục của thiết bị, tham chiếu danhmuc(id) |
| 10 | luotxem | INT(11) | NO | | Tổng lượt khách truy cập xem chi tiết thiết bị |
| 11 | luotmua | INT(11) | NO | | Tổng số lượng thiết bị đã được bán ra thị trường |
| 12 | thuonghieu_id | INT(11) | NO | FK | Hãng sản xuất thiết bị, tham chiếu thuonghieu(id) |

#### Bảng 6: voucher (Mã Khuyến mãi và Hạn mức Chiết khấu)
| STT | Tên cột | Kiểu dữ liệu | NULL | Khóa | Ý nghĩa nghiệp vụ |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khóa chính tự tăng |
| 2 | mavoucher | VARCHAR(50) | NO | | Ký hiệu mã code khuyến mãi duy nhất (ví dụ: UNIFI10, CAM50K) |
| 3 | mota | VARCHAR(255) | YES | | Nội dung chi tiết chương trình ưu đãi |
| 4 | loai | VARCHAR(20) | NO | | Loại hình giảm: phantram (%) hoặc sotien (VND) |
| 5 | giatri | FLOAT | NO | | Giá trị chiết khấu (% hoặc số tiền cụ thể) |
| 6 | dieukien | FLOAT | NO | | Giá trị đơn hàng tối thiểu để được áp dụng voucher |
| 7 | giam_toida | FLOAT | NO | | Mức giảm tối đa đối với voucher theo tỷ lệ phần trăm |
| 8 | soluong | INT(11) | NO | | Tổng số lượt phát hành tối đa |
| 9 | dasudung | INT(11) | NO | | Số lượt người dùng đã áp dụng mã thành công |
| 10 | ngaybatdau | DATE | NO | | Ngày mã bắt đầu có hiệu lực |
| 11 | ngayketthuc | DATE | NO | | Ngày mã hết hiệu lực |
| 12 | nhanvien_id | INT(11) | NO | FK | Nhân viên tạo và chịu trách nhiệm hạn mức, tham chiếu nguoidung(id) |
| 13 | trangthai | TINYINT(4) | NO | | Trạng thái voucher: 1: Đang kích hoạt, 0: Đã vô hiệu hóa |

#### Bảng 7: donhang (Đơn Đặt hàng Thiết bị)
| STT | Tên cột | Kiểu dữ liệu | NULL | Khóa | Ý nghĩa nghiệp vụ |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khóa chính tự tăng |
| 2 | nguoidung_id | INT(11) | NO | FK | Khách hàng đặt mua, tham chiếu nguoidung(id) |
| 3 | diachi_id | INT(11) | NO | FK | Địa chỉ giao hàng được chọn, tham chiếu diachi(id) |
| 4 | ngay | DATETIME | NO | | Thời điểm hệ thống ghi nhận đơn hàng |
| 5 | tongtien | FLOAT | NO | | Tổng giá trị thanh toán cuối cùng sau khi trừ voucher |
| 6 | voucher_giam | FLOAT | NO | | Số tiền được khấu trừ từ voucher khuyến mãi |
| 7 | mavoucher | VARCHAR(50) | YES | | Mã voucher đã sử dụng trong đơn hàng |
| 8 | ghichu | VARCHAR(255) | YES | | Ghi chú yêu cầu kỹ thuật hoặc thời gian giao nhận |
| 9 | phuongthuctt | VARCHAR(50) | NO | | Hình thức thanh toán: COD (Tiền mặt) hoặc TRAGOP (Trả góp) |
| 10 | trangthaitt | TINYINT(4) | NO | | Trạng thái thanh toán: 0: Chưa thanh toán, 1: Đã thanh toán |
| 11 | tragop_kyhan | INT(11) | NO | | Kỳ hạn trả góp: 0: Mua đứt, 3/6/9/12: Số tháng trả góp |
| 12 | mavandon | VARCHAR(50) | YES | | Mã vận đơn bưu chính phục vụ tra cứu hành trình giao hàng |
| 13 | shipper_ten | VARCHAR(100) | YES | | Họ và tên nhân viên giao hàng hoặc tên đơn vị chuyển phát |
| 14 | shipper_sdt | VARCHAR(10) | YES | | Số điện thoại liên lạc của nhân viên giao hàng |
| 15 | lydohuy | VARCHAR(255) | YES | | Lý do hủy đơn nếu đơn hàng bị hủy bỏ |

#### Bảng 8: donhangct (Chi tiết Sản phẩm trong Đơn hàng)
| STT | Tên cột | Kiểu dữ liệu | NULL | Khóa | Ý nghĩa nghiệp vụ |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khóa chính tự tăng |
| 2 | donhang_id | INT(11) | NO | FK | Mã đơn hàng sở hữu chi tiết, tham chiếu donhang(id) |
| 3 | mathang_id | INT(11) | NO | FK | Thiết bị được đặt mua, tham chiếu mathang(id) |
| 4 | dongia | FLOAT | NO | | Đơn giá của thiết bị tại thời điểm khách chốt đơn |
| 5 | soluong | INT(11) | NO | | Số lượng thiết bị khách đặt mua |
| 6 | thanhtien | FLOAT | NO | | Thành tiền của mặt hàng (dongia * soluong) |

#### Bảng 9: tragop (Hồ sơ Vay mua Thiết bị Trả góp)
| STT | Tên cột | Kiểu dữ liệu | NULL | Khóa | Ý nghĩa nghiệp vụ |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khóa chính tự tăng |
| 2 | donhang_id | INT(11) | NO | FK | Đơn hàng phát sinh khoản vay, tham chiếu donhang(id) |
| 3 | khachhang_id | INT(11) | NO | FK | Khách hàng đứng tên vay trả góp, tham chiếu nguoidung(id) |
| 4 | cccd | VARCHAR(12) | NO | | Số Căn cước công dân định danh 12 chữ số |
| 5 | hoten | VARCHAR(255) | NO | | Họ và tên ghi trên thẻ Căn cước công dân |
| 6 | ngaysinh | DATE | NO | | Ngày tháng năm sinh của người đứng tên vay |
| 7 | anh_cccd_truoc | VARCHAR(255) | NO | | Tệp ảnh chụp mặt trước thẻ Căn cước công dân |
| 8 | anh_cccd_sau | VARCHAR(255) | NO | | Tệp ảnh chụp mặt sau thẻ Căn cước công dân |
| 9 | nghenghiep | VARCHAR(255) | NO | | Nghề nghiệp hiện tại của người vay |
| 10 | thunhap | VARCHAR(100) | NO | | Mức thu nhập bình quân hàng tháng |
| 11 | sodt_nguoithan | VARCHAR(10) | NO | | Số điện thoại người thân bảo lãnh/tham chiếu |
| 12 | tongtien | DECIMAL(12,2)| NO | | Tổng số tiền vay mua thiết bị |
| 13 | sothang | INT(11) | NO | | Số tháng trả góp đăng ký (3, 6, 9, 12 tháng) |
| 14 | tiengop_hangthang | DECIMAL(12,2)| NO | | Số tiền cố định phải nộp mỗi tháng |
| 15 | ngaybatdau | DATE | NO | | Ngày bắt đầu tính kỳ hạn thanh toán đầu tiên |
| 16 | trangthai | TINYINT(4) | NO | | Trạng thái: 0: Chờ duyệt, 1: Đã duyệt, 2: Từ chối, 3: Hoàn tất |
| 17 | so_lan_nhac | INT(11) | NO | | Số lần hệ thống gửi thông báo nhắc nợ trễ hạn |
| 18 | ngaytao | DATETIME | NO | | Thời điểm khách gửi hồ sơ đăng ký trả góp |

#### Bảng 10: tragop_ky (Lịch Đóng tiền Định kỳ các Tháng)
| STT | Tên cột | Kiểu dữ liệu | NULL | Khóa | Ý nghĩa nghiệp vụ |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khóa chính tự tăng |
| 2 | tragop_id | INT(11) | NO | FK | Hồ sơ trả góp mẹ, tham chiếu tragop(id) |
| 3 | ky_thu | INT(11) | NO | | Số thứ tự kỳ hạn đóng tiền (1, 2, ..., N) |
| 4 | sotien | DECIMAL(12,2)| NO | | Số tiền phải đóng trong kỳ hạn |
| 5 | ngay_denhan | DATE | NO | | Ngày đến hạn phải thanh toán tiền của kỳ |
| 6 | ngay_thanhtoan | DATETIME | YES | | Thời điểm thực tế khách đóng tiền thành công |
| 7 | trangthai | TINYINT(4) | NO | | Trạng thái kỳ: 0: Chưa đóng, 1: Đã đóng, 2: Quá hạn |
| 8 | phiphat | DECIMAL(10,2)| NO | | Tiền phạt phát sinh do thanh toán trễ hạn |

#### Bảng 11: baohanh (Số Serial và Thời hạn Bảo hành Điện tử 24 Tháng)
| STT | Tên cột | Kiểu dữ liệu | NULL | Khóa | Ý nghĩa nghiệp vụ |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khóa chính tự tăng |
| 2 | donhang_id | INT(11) | NO | FK | Đơn hàng phát sinh thiết bị, tham chiếu donhang(id) |
| 3 | mathang_id | INT(11) | NO | FK | Thiết bị được bảo hành, tham chiếu mathang(id) |
| 4 | nguoidung_id | INT(11) | NO | FK | Khách hàng sở hữu thiết bị, tham chiếu nguoidung(id) |
| 5 | maserial | VARCHAR(50) | NO | | Mã Serial Number độc bản được cấp tự động |
| 6 | ngaykichhoat | DATETIME | NO | | Thời điểm kích hoạt bảo hành (khi giao hàng thành công) |
| 7 | ngayhethan | DATETIME | NO | | Thời điểm hết hạn bảo hành (chuẩn 24 tháng sau kích hoạt) |
| 8 | trangthai | TINYINT(4) | NO | | Trạng thái: 1: Còn hạn, 0: Hết hạn, 2: Đang sửa chữa tại TTBH |

#### Bảng 12: danhgia (Nhận xét và Đánh giá Sao Thiết bị)
| STT | Tên cột | Kiểu dữ liệu | NULL | Khóa | Ý nghĩa nghiệp vụ |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khóa chính tự tăng |
| 2 | mathang_id | INT(11) | NO | FK | Thiết bị được đánh giá, tham chiếu mathang(id) |
| 3 | nguoidung_id | INT(11) | NO | FK | Khách hàng viết nhận xét, tham chiếu nguoidung(id) |
| 4 | hoten | VARCHAR(100) | NO | | Tên hiển thị công khai của người đánh giá |
| 5 | sosao | TINYINT(4) | NO | | Điểm số đánh giá chất lượng (từ 1 đến 5 sao) |
| 6 | noidung | TEXT | NO | | Nội dung bình luận chi tiết về độ ổn định thiết bị |
| 7 | ngay | DATETIME | NO | | Thời điểm gửi nhận xét |
| 8 | trangthai | TINYINT(4) | NO | | Trạng thái kiểm duyệt: 1: Đã duyệt hiển thị, 0: Tạm ẩn |

#### Bảng 13: baiviet (Tin tức Kỹ thuật và Giải pháp An ninh Mạng)
| STT | Tên cột | Kiểu dữ liệu | NULL | Khóa | Ý nghĩa nghiệp vụ |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khóa chính tự tăng |
| 2 | tieude | VARCHAR(255) | NO | | Tiêu đề bài viết công nghệ |
| 3 | tomtat | TEXT | YES | | Đoạn trích dẫn tóm tắt nội dung bài viết |
| 4 | noidung | MEDIUMTEXT | NO | | Toàn văn nội dung bài viết định dạng HTML |
| 5 | hinhanh | VARCHAR(255) | YES | | Đường dẫn ảnh đại diện bài viết |
| 6 | ngaydang | DATETIME | NO | | Thời điểm xuất bản bài viết |
| 7 | luotxem | INT(11) | NO | | Tổng lượt xem bài viết |
| 8 | trangthai | TINYINT(4) | NO | | Trạng thái bài viết: 1: Đã xuất bản, 0: Bản nháp |

#### Bảng 14: nhatky (Audit Log - Nhật ký An ninh Hệ thống)
| STT | Tên cột | Kiểu dữ liệu | NULL | Khóa | Ý nghĩa nghiệp vụ |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khóa chính tự tăng |
| 2 | nguoidung_id | INT(11) | NO | FK | Tài khoản thực hiện hành động, tham chiếu nguoidung(id) |
| 3 | hanhdong | VARCHAR(255) | NO | | Tên hành vi nghiệp vụ (Đăng nhập, Thêm thiết bị, Đổi trạng thái...) |
| 4 | chitiet | TEXT | YES | | Dữ liệu chi tiết về thay đổi trước và sau khi thao tác |
| 5 | ip | VARCHAR(50) | NO | | Địa chỉ IP máy trạm thực hiện yêu cầu |
| 6 | thoigian | DATETIME | NO | | Dấu thời gian chính xác phát sinh sự kiện |

---

## 3.2. Thiết kế Giao diện (Kiến trúc UI/UX và Bố cục Màn hình)

Giao diện hệ thống UI Store được thiết kế theo tư duy tối giản (Minimalism) kết hợp độ tương phản màu sắc chuyên nghiệp, bố cục chuẩn công nghệ với hai phân hệ chính:

### 3.2.1. Phân hệ Khách hàng (Storefront)
- **Trang chủ (index.php):** Thanh điều hướng Header cố định (Sticky Navigation) tích hợp ô tìm kiếm thông minh AJAX, danh mục thả xuống theo hãng (Ubiquiti, Cisco, MikroTik, Aruba, Ruijie), Banner trình chiếu giải pháp mạng và camera an ninh, khối sản phẩm nổi bật, khối thiết bị mới về và chân trang hiển thị đầy đủ thông tin pháp lý của doanh nghiệp.
- **Trang Chi tiết Sản phẩm (chitietsanpham.php):** Thư viện hình ảnh sắc nét, khối tóm tắt cấu hình, lựa chọn số cổng mạng hoặc dung lượng lưu trữ, nút hành động "Thêm vào giỏ" và "Mua trả góp trực tuyến", bảng thông số kỹ thuật (Datasheet) chi tiết, và khu vực đánh giá sao thực tế từ người mua.
- **Trang Giỏ hàng & Đặt hàng (giohang.php, thanhtoan.php):** Danh sách thiết bị đã chọn, khối nhập mã voucher giảm giá có tính toán chiết khấu tự động, lựa chọn địa chỉ giao hàng sẵn có hoặc thêm địa chỉ mới, lựa chọn hình thức thanh toán COD hoặc Trả góp.
- **Trang Tra cứu Bảo hành Điện tử (baohanh_check.php):** Giao diện tra cứu công khai, khung nhập Serial Number, hiển thị thẻ bảo hành điện tử chính hãng với thời hạn 24 tháng, ngày kích hoạt và tình trạng tiếp nhận sửa chữa.
- **Trang Quản lý Đơn hàng Cá nhân (donhang_cuatoi.php):** Phân loại đơn hàng theo 5 tab trạng thái, hiển thị mã vận đơn bưu chính và thông tin liên hệ của nhân viên giao hàng.

### 3.2.2. Phân hệ Quản trị và Nghiệp vụ (Admin & Staff Console)
- **Bảng điều khiển Tổng quan (admin/index.php):** Hệ thống thẻ thống kê KPI thời gian thực (Doanh thu trong ngày, Số đơn hàng cần xử lý, Hồ sơ trả góp chờ duyệt, Cảnh báo thiết bị sắp hết hàng trong kho), cùng biểu đồ tăng trưởng doanh thu trực quan.
- **Trang Quản lý Đơn hàng (admin/donhang.php):** Bảng dữ liệu đơn hàng phân chia theo 5 trạng thái vòng đời, tích hợp công cụ Điều phối 1-Click Carrier (UI Express 2H, Viettel Post, GHN, Showroom), in hóa đơn bán lẻ và cập nhật trạng thái đơn.
- **Trang Thẩm định Trả góp (admin/tragop.php):** Xem chi tiết hồ sơ người vay, tính năng phóng to kiểm tra ảnh 2 mặt thẻ CCCD 12 số, đối soát thu nhập và phê duyệt để kích hoạt bảng chia kỳ đóng tiền tự động.
- **Trang Quản lý Voucher (admin/voucher.php):** Giao diện phát hành mã ưu đãi, tự động kiểm soát hạn mức chiết khấu dưới 15% đối với nhân viên kinh doanh.
- **Trang Quản trị Thiết bị & Kho (admin/mathang.php):** Biểu mẫu thêm mới và chỉnh sửa thiết bị mạng, camera; cập nhật giá gốc, giá niêm yết, giá bán lẻ và số lượng tồn kho.

---

## 3.3. Thiết kế Xử lý (Nghiệp vụ Chính và Sơ đồ Tuần tự)

### 3.3.1. Mô tả Quy trình Xử lý Đơn hàng Khép kín
Quy trình xử lý đơn hàng trong hệ thống UI Store được kiến trúc theo mô hình máy trạng thái hữu hạn 5 giai đoạn:
1. **Trạng thái 0 (Chờ xử lý):** Đơn hàng mới được khách tạo thành công. Hệ thống ngay lập tức trừ số lượng tồn kho (`soluongton = soluongton - soluong`) và tăng số lượt sử dụng voucher (`dasudung = dasudung + 1`).
2. **Trạng thái 1 (Đang xử lý):** Nhân viên kinh doanh tiếp nhận đơn, kiểm tra quy cách đóng gói và xuất kho thiết bị.
3. **Trạng thái 2 (Đang giao):** Nhân viên sử dụng tính năng **1-Click Carrier Dispatch**, lựa chọn một trong 4 kênh vận chuyển. Hệ thống tự động sinh mã vận đơn bưu điện, lưu tên và số điện thoại shipper.
4. **Trạng thái 3 (Đã giao):** Bàn giao thiết bị thành công. Hệ thống tự động:
   - Cập nhật trạng thái thanh toán `trangthaitt = 1` (Đã thanh toán).
   - Tăng lượt mua của thiết bị `luotmua = luotmua + soluong`.
   - Tự động sinh bản ghi trong bảng `baohanh` với mã Serial Number độc bản và kích hoạt thời hạn bảo hành chính hãng tròn 24 tháng.
5. **Trạng thái 4 (Đã hủy):** Khách hủy đơn hoặc giao hàng không thành công. Hệ thống tự động hoàn lại số lượng tồn kho (`soluongton = soluongton + soluong`) và phục hồi lượt sử dụng voucher (`dasudung = dasudung - 1`).

### 3.3.2. Sơ đồ Tuần tự: Đặt hàng, Điều phối 1-Click và Kích hoạt Bảo hành 24 Tháng

```mermaid
sequenceDiagram
    autonumber
    actor Khach as Khách hàng
    actor NhanVien as Nhân viên Kinh doanh
    participant UI as Giao diện Storefront
    participant Ctrl as OrderController
    participant DB as Cơ sở Dữ liệu MySQL

    Note over Khach, DB: Giai đoạn 1: Đặt hàng và Trừ tồn kho thời gian thực
    Khach ->> UI: Chọn thiết bị, nhập Voucher và bấm Xác nhận Đặt hàng
    UI ->> Ctrl: Gửi dữ liệu (giohang, diachi_id, mavoucher)
    Ctrl ->> DB: Kiểm tra tồn kho (mathang.soluongton >= soluong)
    alt Không đủ tồn kho
        DB -->> Ctrl: Tồn kho không đáp ứng
        Ctrl -->> UI: Thông báo lỗi hết hàng
        UI -->> Khach: Cảnh báo số lượng tồn kho không đủ
    else Đủ tồn kho
        Ctrl ->> DB: Kiểm tra voucher (điều kiện đơn, số lượng, hạn dùng)
        DB -->> Ctrl: Voucher hợp lệ
        Ctrl ->> DB: INSERT INTO donhang (trangthai = 0, trangthaitt = 0)
        Ctrl ->> DB: INSERT INTO donhangct (lưu chi tiết thiết bị)
        Ctrl ->> DB: UPDATE mathang SET soluongton = soluongton - soluong
        Ctrl ->> DB: UPDATE voucher SET dasudung = dasudung + 1
        DB -->> Ctrl: Ghi nhận đơn hàng thành công
        Ctrl -->> UI: Trả về kết quả thành công
        UI -->> Khach: Hiển thị Mã đơn hàng trạng thái Chờ xử lý
    end

    Note over NhanVien, DB: Giai đoạn 2: Tiếp nhận và Điều phối 1-Click Carrier
    NhanVien ->> UI: Xem danh sách đơn hàng Chờ xử lý
    UI ->> Ctrl: Lấy dữ liệu đơn hàng
    Ctrl ->> DB: SELECT * FROM donhang WHERE trangthai = 0
    DB -->> Ctrl: Danh sách đơn hàng
    Ctrl -->> UI: Hiển thị bảng điều phối
    NhanVien ->> UI: Bấm 1-Click Dispatch (Chọn UI Express 2H)
    UI ->> Ctrl: dispatchOrder(donhang_id, carrier, shipper_ten, shipper_sdt)
    Ctrl ->> DB: UPDATE donhang SET trangthai = 2, mavandon = 'UIEXP...', shipper_ten = '...', shipper_sdt = '...'
    DB -->> Ctrl: Cập nhật thành công
    Ctrl -->> UI: Đơn hàng chuyển sang trạng thái Đang giao

    Note over NhanVien, DB: Giai đoạn 3: Xác nhận Giao hàng và Kích hoạt Bảo hành 24 Tháng
    NhanVien ->> UI: Bấm Xác nhận Giao hàng thành công
    UI ->> Ctrl: completeOrder(donhang_id)
    Ctrl ->> DB: UPDATE donhang SET trangthai = 3, trangthaitt = 1
    Ctrl ->> DB: UPDATE mathang SET luotmua = luotmua + soluong
    Ctrl ->> DB: INSERT INTO baohanh (donhang_id, mathang_id, nguoidung_id, maserial, ngaykichhoat, ngayhethan, trangthai)
    Note right of DB: ngaykichhoat = NOW(), ngayhethan = NOW() + 24 THÁNG
    DB -->> Ctrl: Kích hoạt bảo hành 24 tháng thành công
    Ctrl -->> UI: Đơn hàng hoàn tất
    UI -->> NhanVien: Thông báo hoàn tất quy trình đơn hàng

    Note over Khach, DB: Giai đoạn 4: Tra cứu Bảo hành Điện tử theo Serial
    Khach ->> UI: Truy cập trang Tra cứu, nhập mã Serial Number
    UI ->> Ctrl: checkWarranty(maserial)
    Ctrl ->> DB: SELECT baohanh JOIN mathang WHERE maserial = '...'
    DB -->> Ctrl: Dữ liệu bảo hành hợp lệ
    Ctrl -->> UI: Hiển thị thông tin thiết bị và hạn bảo hành
    UI -->> Khach: Xem chi tiết thời hạn bảo hành điện tử 24 tháng
```

---

# PHẦN 4: TỔNG KẾT VÀ HƯỚNG PHÁT TRIỂN

## 4.1. Kết quả Đạt được
Trải qua toàn bộ quá trình nghiên cứu lý thuyết, khảo sát nghiệp vụ thực tiễn và triển khai phát triển phần mềm, đề tài **"Xây dựng Website Bán Camera và Thiết bị Giám sát An ninh Mạng UI Store"** đã hoàn thành xuất sắc và toàn diện 100% các mục tiêu đề ra ban đầu. Các kết quả cụ thể bao gồm:

1. **Hoàn thiện Kiến trúc Phần mềm Hiện đại, An toàn và Vững chắc:**
   - Xây dựng hệ thống trên nền tảng PHP hướng đối tượng (OOP), tuân thủ chặt chẽ nguyên lý phân tầng phần mềm tách biệt giữa Tầng dữ liệu (Data Access Layer), Tầng logic nghiệp vụ (Business Logic Layer) và Tầng hiển thị (Presentation Layer).
   - Áp dụng kỹ thuật kết nối cơ sở dữ liệu PDO với 100% các câu lệnh truy vấn đều sử dụng tham số hóa qua Prepared Statements, loại bỏ hoàn toàn nguy cơ tấn công SQL Injection.
   - Nâng cấp toàn diện cơ chế xác thực người dùng bằng thuật toán băm mật khẩu một chiều Bcrypt với hệ số chi phí (Cost Factor 10), đảm bảo an toàn dữ liệu khách hàng theo các tiêu chuẩn an ninh mạng quốc tế.

2. **Chuẩn hóa Cơ sở Dữ liệu Quan hệ Toàn diện 14 Bảng:**
   - Thiết kế và chuẩn hóa 14 bảng dữ liệu quan hệ khớp 100% với sơ đồ xuất từ phpMyAdmin Designer.
   - Thiết lập đầy đủ các ràng buộc toàn vẹn dữ liệu khóa chính (Primary Keys), khóa ngoại (Foreign Keys) và quy tắc thác lũ (Cascading Rules), ngăn chặn triệt để tình trạng phát sinh dữ liệu mồ côi.
   - Chuẩn hóa các trường thông tin theo tiêu chuẩn quốc gia: Định danh Căn cước công dân chuẩn 12 chữ số, số điện thoại di động chuẩn 10 chữ số của các nhà mạng viễn thông Việt Nam.

3. **Tự động hóa Chuỗi Quy trình Nghiệp vụ Thương mại Điện tử Khép kín:**
   - Cơ chế quản lý tồn kho theo thời gian thực (Real-time Inventory): Tự động trừ tồn kho và tăng lượt dùng voucher khi tạo đơn; tự động hoàn trả tồn kho và voucher khi đơn bị hủy bỏ, giải quyết triệt để rủi ro sai lệch số liệu tồn kho.
   - Tích hợp công cụ Điều phối Giao hàng Nhanh **1-Click Carrier Dispatch**: Phân bổ linh hoạt qua 4 phương thức (UI Express 2H hỏa tốc nội thành, Viettel Post, Giao Hàng Nhanh và Nhận tại Showroom), tự động sinh mã vận đơn và thông tin shipper phục vụ tra cứu.
   - Hiện đại hóa quy trình hậu mãi bằng Hệ thống Bảo hành Điện tử 24 Tháng: Tự động phát sinh mã Serial Number độc bản và kích hoạt gói bảo hành 24 tháng ngay khi đơn hàng chuyển sang trạng thái Đã giao thành công.
   - Xây dựng Module Trả góp Trực tuyến toàn diện: Tiếp nhận hồ sơ số hóa (CCCD 12 số, ảnh chụp 2 mặt, thu nhập, người tham chiếu), hỗ trợ nhân viên thẩm định trực quan, tự động chia nhỏ giá trị hợp đồng thành các kỳ hạn linh hoạt (3, 6, 9, 12 tháng) và quản lý chặt chẽ công nợ.
   - Kiểm soát hạn mức phát hành voucher: Giới hạn mức chiết khấu của nhân viên kinh doanh không vượt quá 15% tổng giá trị đơn hàng, bảo vệ biên độ lợi nhuận cho doanh nghiệp.

4. **Tối ưu hóa Trải nghiệm Người dùng (UI/UX):**
   - Giao diện Storefront dành cho khách hàng được thiết kế theo phong cách hiện đại, tối giản, tương thích hoàn toàn trên máy tính và thiết bị di động (Responsive Web Design).
   - Giao diện Quản trị Admin Console trực quan, tích hợp bảng điều khiển KPI và biểu đồ thống kê doanh thu thời gian thực, cùng hệ thống Audit Log ghi nhận chi tiết lịch sử truy cập và địa chỉ IP.

## 4.2. Hạn chế của Hệ thống
Mặc dù đã hoàn thành các mục tiêu trọng tâm, hệ thống vẫn còn một số điểm hạn chế do giới hạn về mặt thời gian và phạm vi nghiên cứu:
- Phương thức thanh toán hiện tại mới tập trung vào hình thức COD và Trả góp nội bộ, chưa tích hợp cổng thanh toán trực tuyến thời gian thực (VNPay, MoMo, ZaloPay, Stripe) qua Webhook.
- Cơ chế điều phối vận chuyển hiện tại là mô phỏng luồng nghiệp vụ nội bộ (Internal Carrier Dispatching), chưa gọi API đồng bộ dữ liệu hai chiều trực tiếp với hệ thống máy chủ của Viettel Post hoặc Giao Hàng Nhanh.
- Hệ thống chưa tích hợp thuật toán Trí tuệ Nhân tạo để tự động gợi ý thiết bị tương thích (ví dụ: tự động gợi ý Switch PoE phù hợp với số lượng Camera mà khách hàng đã chọn trong giỏ hàng).

## 4.3. Hướng Phát triển trong Tương lai
Nhằm phát triển UI Store trở thành một nền tảng thương mại điện tử chuyên ngành thiết bị an ninh mạng cấp doanh nghiệp (Enterprise Solution), định hướng nghiên cứu và hoàn thiện tiếp theo tập trung vào các giải pháp:

1. **Tích hợp Cổng Thanh toán Điện tử Trực tuyến Quốc gia:**
   - Kết nối trực tiếp với cổng thanh toán VNPay QR, Ví MoMo và ZaloPay.
   - Xây dựng cơ chế xử lý giao dịch an toàn với giao thức IPN (Instant Payment Notification) và chữ ký số HMAC-SHA512 đảm bảo tính bảo mật và chống giả mạo giao dịch.

2. **Tích hợp Open API với các Hãng Bưu chính Chuyên nghiệp:**
   - Kết nối trực tiếp với hệ thống API của Viettel Post và Giao Hàng Nhanh để tính cước phí vận chuyển tự động theo tọa độ vị trí địa lý, tạo vận đơn tự động và cập nhật trạng thái bưu kiện theo thời gian thực thông qua Webhook.

3. **Xây dựng Ứng dụng Di động Đa nền tảng (Mobile App):**
   - Phát triển ứng dụng UI Store trên nền tảng Flutter hoặc React Native cho hai hệ điều hành iOS và Android.
   - Tích hợp thông báo đẩy (Push Notifications) để tự động gửi thông báo nhắc lịch đóng tiền trả góp hàng tháng và thông báo kích hoạt bảo hành điện tử.

4. **Ứng dụng Trí tuệ Nhân tạo (AI) trong Tư vấn Giải pháp Mạng & Camera:**
   - Triển khai mô hình AI Recommendation Engine để tự động tính toán tổng công suất tiêu thụ điện PoE của các Camera trong giỏ hàng và gợi ý dòng Switch PoE có công suất tương thích tối ưu.
   - Tích hợp Trợ lý ảo AI (AI Chatbot) hỗ trợ giải đáp thắc mắc kỹ thuật về cấu hình mạng và thông số camera cho khách hàng 24/7 thông qua các mô hình ngôn ngữ lớn (LLM).

5. **Nâng cấp Kiến trúc Hệ thống sang Microservices và Cloud Native:**
   - Tách rời các phân hệ Quản lý Đơn hàng, Quản lý Tồn kho và Phân hệ Bảo hành thành các Microservices độc lập vận hành trên môi trường Docker và Kubernetes.
   - Triển khai giải pháp bộ nhớ đệm Redis Caching để tăng tốc độ phản hồi của trang danh mục sản phẩm, đáp ứng khả năng chịu tải hàng chục nghìn lượt truy cập đồng thời.
