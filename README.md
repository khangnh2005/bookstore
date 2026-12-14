# Bookstore — PHP 5.6 + Nginx + MySQL 8

Project PHP `bookstore` phục vụ cả **Câu 1 (CI/CD với GitHub Actions)** và **Câu 2 (Môi trường phát triển đồng nhất với Docker)**.

## Chạy môi trường Docker đồng nhất (Nginx + PHP 5.6 + MySQL 8)

```powershell
docker compose up -d --build
```

Sau khi các container ở trạng thái `running` / `healthy`, mở trình duyệt tại:

- Web app: `http://localhost:8080`
- MySQL 8 (host port): `localhost:3307` (user `bookstore_user`, pass `bookstore_pass`)
  - Database `bookstore` (`docker/mysql/01_bookstore.sql`): 8 bảng (`book`, `category`, `publisher`, `admin`, `news`, `order`, `order_detail`, `users` — 25 sách)
  - Database `bookstore_vn` (`docker/mysql/02_bookstore_vn.sql`): 7 bảng (`sach`, `loai`, `nhaxb`, `quantri`, `khachhang`, `hoadon`, `chitiethd` — 25 sách)

Dừng các container:

```powershell
docker compose down
```

## Push Docker images lên Docker Hub

```powershell
docker login
docker tag bookstore-php56:latest <dockerhub-username>/bookstore-php56:latest
docker tag bookstore-nginx:latest <dockerhub-username>/bookstore-nginx:latest
docker push <dockerhub-username>/bookstore-php56:latest
docker push <dockerhub-username>/bookstore-nginx:latest
```

## Cấu hình GitHub Actions CI/CD (FTP Hosting)

Workflow nằm tại `.github/workflows/deploy.yml`, chạy kiểm tra cú pháp PHP 5.6 và tự động deploy thư mục `src/` lên hosting mỗi khi push lên nhánh `main`.

Trong repo GitHub, vào **Settings → Secrets and variables → Actions → New repository secret**:

| Secret Name | Bắt buộc | Mô tả | Ví dụ (InfinityFree) |
| --- | --- | --- | --- |
| `FTP_SERVER` | Có | Địa chỉ FTP server | `ftpupload.net` |
| `FTP_USERNAME` | Có | Tài khoản FTP | `epiz_12345678` |
| `FTP_PASSWORD` | Có | Mật khẩu FTP | `mat_khau_ftp` |
| `FTP_SERVER_DIR` | Tùy chọn | Thư mục gốc web (mặc định `/htdocs/`) | `/htdocs/` |

## Push lên GitHub

```powershell
git remote add origin https://github.com/<github-username>/bookstore.git
git branch -M main
git push -u origin main
```
