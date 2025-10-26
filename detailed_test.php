<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>URL重写测试 - 详细版</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding: 20px;
            background-color: #f8f9fa;
        }
        .test-section {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .test-link {
            display: inline-block;
            margin: 5px;
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        .test-link:hover {
            background-color: #0056b3;
            color: white;
        }
        .server-info {
            background-color: #e9ecef;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
        }
        .success {
            color: #28a745;
            font-weight: bold;
        }
        .info {
            color: #17a2b8;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="mb-4">URL重写测试 - 详细版</h1>
        
        <div class="alert alert-info">
            <h4>测试说明</h4>
            <p>这个页面用于测试URL重写功能是否正常工作。根据当前的.htaccess配置，所有不指向实际文件或目录的请求都应该被重定向到index.php，然后由router.php处理。</p>
            <p>如果URL重写正常工作，点击下面的测试链接应该会重定向到相应的处理页面，而不是显示404错误。</p>
        </div>
        
        <div class="test-section">
            <h2>测试链接</h2>
            <p>点击下面的链接测试URL重写功能：</p>
            
            <div class="mb-3">
                <h5>简单代码测试</h5>
                <a href="/test001" class="test-link">/test001</a>
                <a href="/test002" class="test-link">/test002</a>
                <a href="/test003" class="test-link">/test003</a>
            </div>
            
            <div class="mb-3">
                <h5>复杂代码测试</h5>
                <a href="/MAT001" class="test-link">/MAT001</a>
                <a href="/DRG002" class="test-link">/DRG002</a>
                <a href="/SUP003" class="test-link">/SUP003</a>
            </div>
            
            <div class="mb-3">
                <h5>特殊字符测试</h5>
                <a href="/test-001" class="test-link">/test-001</a>
                <a href="/test_002" class="test-link">/test_002</a>
                <a href="/test.003" class="test-link">/test.003</a>
            </div>
        </div>
        
        <div class="test-section">
            <h2>当前服务器信息</h2>
            <div class="server-info">
                <p><strong>请求URI:</strong> <?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?></p>
                <p><strong>脚本名称:</strong> <?php echo htmlspecialchars($_SERVER['SCRIPT_NAME']); ?></p>
                <p><strong>PHP_SELF:</strong> <?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?></p>
                <p><strong>查询字符串:</strong> <?php echo htmlspecialchars($_SERVER['QUERY_STRING'] ?? ''); ?></p>
                <p><strong>请求方法:</strong> <?php echo htmlspecialchars($_SERVER['REQUEST_METHOD']); ?></p>
                <p><strong>当前时间:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
                <p><strong>HTTP_HOST:</strong> <?php echo htmlspecialchars($_SERVER['HTTP_HOST']); ?></p>
                <p><strong>SERVER_NAME:</strong> <?php echo htmlspecialchars($_SERVER['SERVER_NAME']); ?></p>
                <p><strong>SERVER_PORT:</strong> <?php echo htmlspecialchars($_SERVER['SERVER_PORT']); ?></p>
            </div>
        </div>
        
        <div class="test-section">
            <h2>GET参数</h2>
            <div class="server-info">
                <pre><?php print_r($_GET); ?></pre>
            </div>
        </div>
        
        <div class="test-section">
            <h2>URL重写测试结果</h2>
            <?php if (isset($_GET['code'])): ?>
                <div class="alert alert-success">
                    <h4 class="success">✓ URL重写成功！</h4>
                    <p>检测到代码参数: <strong><?php echo htmlspecialchars($_GET['code']); ?></strong></p>
                    <p>这表明URL重写功能正常工作，请求已成功重定向到相应的处理页面。</p>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    <h4 class="info">i 当前显示的是测试页面</h4>
                    <p>要测试URL重写功能，请点击上方的测试链接。</p>
                    <p>如果URL重写正常工作，点击链接后应该会重定向到相应的处理页面，并显示代码参数。</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>