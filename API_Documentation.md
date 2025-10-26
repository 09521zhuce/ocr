# OCR扫码系统 API 文档

## 概述

本系统提供了一套完整的扫码和OCR文字识别API，支持二维码解析、图片文字识别和表单自动填充功能。

## API 列表

### 1. 扫码API - `/api/scan.php`

#### 功能
解析二维码内容，提取物料信息，并根据用户角色返回相应的操作权限。

#### 请求方式
- POST

#### 请求参数
```json
{
    "qr_code": "二维码内容",
    "role": "用户角色"
}
```

#### 响应示例
```json
{
    "success": true,
    "message": "扫码成功",
    "data": {
        "qr_code": "MAT001|BATCH123|SUPPLIER|2023-01-01",
        "parsed_data": {
            "type": "pipe_separated",
            "material_code": "MAT001",
            "batch_number": "BATCH123",
            "supplier": "SUPPLIER",
            "production_date": "2023-01-01"
        },
        "material_info": {
            "found": false,
            "message": "未找到对应的物料信息"
        },
        "allowed_operations": ["入库", "出库", "盘点"],
        "next_action": "入库",
        "next_url": "../pages/inbound.html"
    }
}
```

### 2. OCR文字识别API - `/api/ocr.php`

#### 功能
上传图片进行OCR文字识别，支持多种语言和提取类型。

#### 请求方式
- POST (multipart/form-data)

#### 请求参数
- image: 图片文件 (支持JPEG、PNG、GIF、BMP格式，最大5MB)
- language: 识别语言 (可选，默认为"chi_sim+eng")
- extract_type: 提取类型 (可选，默认为"all")

#### 响应示例
```json
{
    "success": true,
    "message": "OCR文字提取成功",
    "data": {
        "image_info": {
            "filename": "ocr_abc123.jpg",
            "url": "../uploads/ocr/ocr_abc123.jpg"
        },
        "extracted_text": "物料编号: MAT001\n批次号: BATCH123\n供应商: SUPPLIER",
        "confidence": 0.92,
        "extracted_fields": {
            "material_code": "MAT001",
            "batch_number": "BATCH123",
            "supplier": "SUPPLIER"
        },
        "options_used": {
            "language": "chi_sim+eng",
            "extract_type": "material_info"
        }
    }
}
```

### 3. 表单自动填充API - `/api/form_fill.php`

#### 功能
根据扫码结果和表单类型，自动填充表单数据。

#### 请求方式
- POST

#### 请求参数
```json
{
    "scan_result": {
        "qr_code": "二维码内容",
        "parsed_data": {...},
        "material_info": {...}
    },
    "form_type": "表单类型"
}
```

#### 响应示例
```json
{
    "success": true,
    "message": "表单填充成功",
    "data": {
        "form_config": {
            "title": "物料入库",
            "fields": {
                "material_code": {
                    "label": "物料编码",
                    "type": "text",
                    "required": true,
                    "source": "scan"
                },
                "batch_number": {
                    "label": "批次号",
                    "type": "text",
                    "required": true,
                    "source": "scan"
                }
            }
        },
        "fill_data": {
            "material_code": "MAT001",
            "batch_number": "BATCH123"
        },
        "material_info": {...},
        "scan_result": {...}
    }
}
```

## 支持的表单类型

1. **material_inbound** - 物料入库
2. **material_outbound** - 物料出库
3. **inventory_check** - 库存盘点

## 支持的用户角色

1. **admin** - 管理员
2. **storekeeper** - 仓库管理员
3. **qc** - 质检员
4. **operator** - 操作员
5. **viewer** - 查看者

## 支持的二维码格式

1. **管道分隔格式** - `MAT001|BATCH123|SUPPLIER|2023-01-01`
2. **JSON格式** - `{"material_code":"MAT001","batch_number":"BATCH123",...}`
3. **URL参数格式** - `https://example.com/scan?code=MAT001&batch=BATCH123`
4. **纯文本格式** - `MAT001`

## 错误处理

所有API都遵循统一的错误响应格式：

```json
{
    "success": false,
    "message": "错误描述",
    "data": null,
    "timestamp": 1234567890
}
```

## 测试页面

系统提供了以下测试页面：

1. **OCR测试页面** - `/ocr_test.html`
   - 上传图片进行OCR识别测试
   - 支持不同语言和提取类型

2. **表单自动填充测试页面** - `/form_fill_test.html`
   - 模拟扫码并自动填充表单
   - 支持不同表单类型和角色

## 数据库表结构

系统使用SQLite数据库，包含以下主要表：

1. **materials** - 物料信息表
2. **material_logs** - 物料操作日志表
3. **scan_logs** - 扫码日志表
4. **ocr_logs** - OCR识别日志表
5. **form_configs** - 表单配置表
6. **workflow_states** - 工作流状态表

## 使用示例

### 1. 扫码并解析二维码

```javascript
const scanData = {
    qr_code: "MAT001|BATCH123|SUPPLIER|2023-01-01",
    role: "storekeeper"
};

fetch('../api/scan.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify(scanData)
})
.then(response => response.json())
.then(data => {
    console.log('扫码结果:', data);
});
```

### 2. 上传图片进行OCR识别

```javascript
const formData = new FormData();
formData.append('image', imageFile);
formData.append('language', 'chi_sim+eng');
formData.append('extract_type', 'material_info');

fetch('../api/ocr.php', {
    method: 'POST',
    body: formData
})
.then(response => response.json())
.then(data => {
    console.log('OCR结果:', data);
});
```

### 3. 根据扫码结果填充表单

```javascript
const fillData = {
    scan_result: scanResult,
    form_type: 'material_inbound'
};

fetch('../api/form_fill.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify(fillData)
})
.then(response => response.json())
.then(data => {
    console.log('表单填充结果:', data);
});
```

## 注意事项

1. 所有API都支持CORS，可以从任何域名访问
2. 图片上传大小限制为5MB
3. OCR识别是模拟实现，实际项目中需要集成真实的OCR服务
4. 表单配置可以通过数据库动态修改
5. 系统记录所有操作日志，便于追踪和审计