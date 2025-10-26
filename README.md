# 药品物料二维码管理系统 (MVP)

本项目聚焦"扫码直达入库页 + 信息补充"，技术栈 PHP + HTML5 + Bootstrap + jsQR，数据库使用 PDO 连接 MySQL（支持 SQLite 本地演示）。

## 快速运行

- 本地演示（需要 PHP）：
  - Windows: 使用提供的启动脚本 `start_ocr.bat` 或在项目根目录执行 `php -S 127.0.0.1:8000`
  - 浏览器打开 `http://127.0.0.1:8000/`
- 数据库配置：
  - 默认 SQLite：自动在 `db/ocr.sqlite` 创建并初始化表。
  - MySQL：设置环境变量 `DB_DRIVER=mysql`、`DB_HOST`、`DB_PORT`、`DB_NAME`、`DB_USER`、`DB_PASS`。
  - 生产部署：将代码上传至 Apache 根目录，导入 `db/schema.sql`。

## SQLite 配置

系统默认使用SQLite数据库，无需额外配置。如果遇到"could not find driver"错误，请确保已启用SQLite扩展：

1. 编辑 PHP 安装目录下的 `php.ini` 文件
2. 取消注释以下行：
   ```
   extension=pdo_sqlite
   extension=sqlite3
   ```
3. 重启PHP服务器

## 健康检查

系统提供健康检查端点，可以验证系统状态：
```
http://127.0.0.1:8000/api/health.php
```

## 主要页面
- `index.php`：首页与角色选择（演示）。
- `scan.html`：摄像头扫码 / 图片识别，识别成功直达入库页。
- `pages/inbound.php`：入库补充（支持基础字段 + 自定义字段）。
- `pages/query.php`：扫码查询，按角色过滤字段可见性。
- `pages/ai.php`：AI对话查询占位，支持外部 AI 接口对接。

## API
- `api/save_inbound.php`：保存入库信息，记录日志，状态置为“待质检”。
- `api/materials.php`：按二维码字符串查询物料信息。
- `api/ai_query.php`：示例解析问题与外部 AI 接口占位。

## 自定义字段
- 表：`field_definitions`（字段定义）与 `material_field_values`（字段值）。
- 支持类型：文本、数字、日期、单选、多选（存储为逗号分隔）。

## 测试数据重置
- 执行 `db/reset_test_data.sql` 清空 `materials`、`material_field_values`、`material_logs`。

## 后续计划
- 图形化字段与页面布局配置、角色权限管理、工作流自定义、报表配置等模块化完善。
