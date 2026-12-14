# Bookstore — PHP + Nginx + MySQL 8

Project PHP `bookstore` phục vụ cả **Câu 1 (CI/CD với GitHub Actions)** và **Câu 2 (Môi trường phát triển đồng nhất với Docker)**.

- **GitHub Repo:** https://github.com/khangnh2005/bookstore
- **Live Vercel URL:** https://bookstore-seven-lyart.vercel.app/
- **Docker Hub Images:**
  - `khangchoigioi/bookstore-php56:latest`
  - `khangchoigioi/bookstore-nginx:latest`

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

## Cấu hình GitHub Actions CI/CD (Vercel Container Deploy)

Workflow nằm tại `.github/workflows/deploy.yml`, tự động kiểm tra cú pháp PHP 5.6 và gọi `VERCEL_DEPLOY_HOOK` để Vercel triển khai container từ `Dockerfile.vercel` (`vercel.json`: `"framework": "container"`) mỗi khi push lên nhánh `main`.

Trong repo GitHub, vào **Settings → Secrets and variables → Actions → New repository secret**:

| Secret Name | Bắt buộc | Mô tả |
| --- | --- | --- |
| `VERCEL_DEPLOY_HOOK` | Có | URL Deploy Hook từ Vercel (**Settings → Git → Deploy Hooks**) |

> Nếu deploy trên môi trường chưa gắn MySQL (như Vercel không có biến môi trường `DB_HOST`), ứng dụng tự động chuyển sang chế độ Fallback hiển thị dữ liệu sách mẫu mà không phát sinh lỗi.

## Push lên GitHub

```powershell
git push -u origin main
```
