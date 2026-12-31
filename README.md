# CEO图床

清爽蓝白界面的自托管图床，基于开源项目 [EasyImage 2.8.7](https://github.com/icret/EasyImages2.0)（GPL-2.0）二次开发：重做了首页 UI（蓝白渐变、白卡片、虚线拖拽区、胶囊按钮、功能卡片、移动端适配、深色模式开关），并做了若干安全与体验修正。无数据库，图片按年/月/日落盘，适合个人与小团队自用。

## 功能

- 点击 / 拖拽 / 粘贴多图上传，单张最大 50MB、单次最多 30 张（可调）
- 上传后即时生成直链、Markdown、HTML、论坛（BBCode）代码
- 每张图附专属删除链接，用户可自行删图
- 游客上传开关、仅登录上传、上传账号（guest）管理
- API 上传（Token 管理），兼容 PicGo / ShareX / uPic 等工具
- 图片压缩、格式转换、文字/图片水印、缩略图、EXIF 查看
- 后台：文件管理、统计图表、登录/上传日志、回收站
- 深色模式、移动端适配

## 快速开始（Docker，推荐）

直接拉预构建镜像（amd64/arm64 都有），不用下载源码。把下面保存为 `docker-compose.yml`，执行 `docker compose up -d`；NAS 上粘进 Docker 的 Compose 创建项目也能用：

```yaml
services:
  ceoimg:
    image: 52799chen/ceoimg:latest
    container_name: ceoimg
    restart: unless-stopped
    ports:
      - "8080:80"
    volumes:
      - ./i:/var/www/html/i
      - ./config:/var/www/html/config
      - ./admin/logs:/var/www/html/admin/logs
    environment:
      - TZ=Asia/Shanghai
```

`i`（图片）、`config`（配置）、`admin/logs`（日志）三个文件夹会自动生成，首次启动会自动写入默认配置。

打开 `http://你的服务器IP:8080` 即可。**⚠️ 立即访问 `/admin/` 修改默认密码（admin / admin@123），并在后台把域名改成你自己的，再对外公开。**图片与配置通过 volume 持久化在 `./i` 与 `./config`。

## 手动安装（宝塔 / PHP）

1. 环境：PHP 8.2（7.4–8.4 均可），扩展 `gd`、`exif`、`zip`、`intl`、`mbstring`、`fileinfo`、`curl`（S3 同步必需）、`openssl`、`iconv`，用 FTP 同步再加 `ftp`；Nginx 或 Apache。
2. 把本仓库文件放到站点根目录，确保 `i/`、`config/`、`admin/logs/` 对 PHP 运行用户可写。
3. PHP 配置建议（与后台滑杆上限 100MB 对齐）：`upload_max_filesize = 105M`、`post_max_size = 110M`、`max_file_uploads = 30`、`memory_limit = 512M`、`display_errors = Off`、`log_errors = On`（错误回显会污染页面与上传返回）。
4. Nginx 需允许大文件：站点配置加 `client_max_body_size 110m;`。

## 首次配置

1. 编辑 `config/config.php`：把 `domain` 与 `imgurl` 改成你的域名，`title` 改成你的站名。
2. 访问 `/admin/`，默认账号 `admin`、默认密码 `admin@123`，**登录后立即在后台修改密码**。
3. 后台可调：游客上传开关、单文件上限（`maxSize`）、单次张数（`maxUploadFiles`）、允许格式、水印、压缩等。后台滑杆最高 100MB，Docker 镜像与上面手动配置的 PHP/Nginx 限制已与之对齐；若你改过 PHP/Nginx 为更小的值，调大滑杆前先同步调大它们，否则上传会被截断。
4. API Token 在后台生成，存于 `config/api_key.php`，勿提交到公开仓库。

## S3 对象存储（Cloudflare R2 等）

可选。默认本地存储；开启后上传同步到 S3 兼容桶（R2 / AWS S3 / MinIO / 阿里云 OSS / 腾讯云 COS），删除同步删对象，图片直链走公开域名。纯 PHP 实现 SigV4 签名，无需 Composer。

以 Cloudflare R2 为例（免费额度：10GB 存储 + 每月 100 万次写入 / 1000 万次读取，下载免费；开通需绑支付方式，免费额度内不扣费）：

1. Cloudflare 后台 → R2 → 创建桶（如 `ceoimg-storage`）。
2. 桶设置 → 公开访问：绑定自定义域名（如 `img.example.com`，推荐）或开启 r2.dev 地址。
3. R2 → 管理 API 令牌 → 创建令牌，权限选「对象读和写」，范围限定该桶，记下 Access Key ID 与 Secret。
4. 图床后台 → S3 对象存储：启用，Endpoint 填 `https://<account_id>.r2.cloudflarestorage.com`，Bucket 填桶名，Region 填 `auto`，路径风格开启，公开访问域名填第 2 步的域名，填入密钥保存。

注意：对象键与本地路径一致（`i/年/月/日/文件名`）。「完成删除本地」开启后本地列表与缩略图不可用，一般保持关闭（本地留一份，桶里一份）。已有旧图不会自动迁移，需手动同步 `i/` 目录到桶。

## 目录说明

| 路径 | 说明 |
|---|---|
| `index.php` | 首页上传界面 |
| `public/static/ceo-ui.css` | 清爽蓝白主题样式 |
| `app/` | 上传、删除、缩略图、水印等核心逻辑 |
| `admin/` | 后台管理 |
| `api/` | API 上传接口 |
| `config/` | 站点配置、API Token、上传账号 |
| `i/` | 图片存储目录（按年/月/日） |

## 常见问题

### 大图上传失败、小图正常（500 错误）

症状：小图片能传，超过约 1MB 的图片上传失败，Nginx 错误日志出现 `open() "/var/lib/nginx/body/..." failed (13: Permission denied)`。

原因：Nginx 接收大请求体时要把内容暂存到 `client_body_temp_path`（宝塔默认 `/var/lib/nginx/body`），该目录属主与 Nginx 工作进程用户不一致（如属主 www-data、进程用户 www 且权限 700）时写入被拒，返回 500。小请求走内存缓冲区，不受影响。

修复：把临时目录属主改成 Nginx 工作进程用户（宝塔一般是 www）：

```bash
chown -R www:www /var/lib/nginx/body /var/lib/nginx/proxy /var/lib/nginx/fastcgi /var/lib/nginx/uwsgi /var/lib/nginx/scgi
```

改完无需重启 Nginx，重新上传即可。

## 致谢与许可

本项目是 [icret/EasyImages2.0](https://github.com/icret/EasyImages2.0) 的二次开发，保留原作者信息与上游文档（`docs/`，含上游 README）。遵循 [GPL-2.0](LICENSE)：可自由使用、修改与分发，衍生作品须同样以 GPL 开源。请勿用于违法用途，上传内容责任由站点运营者自负。

## 更新

```bash
chmod +x update.sh  # 首次需给执行权限
./update.sh         # 自动备份数据、拉新代码、重建容器
```

## 打赏支持

为爱发电，服务器和存储都是自费。如果这个图床帮到你，欢迎扫码打赏 ❤

| 微信 | 支付宝 |
|---|---|
| ![微信打赏](https://ceoimg.com/i/2026/12/20/a1oajr.png) | ![支付宝打赏](https://ceoimg.com/i/2026/12/20/a1idvr.jpg) |
