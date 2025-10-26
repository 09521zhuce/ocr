<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>URL重写测试</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>URL重写测试页面</h1>
        <p>这个页面用于测试URL重写功能是否正常工作。</p>
        
        <div class="card mt-4">
            <div class="card-header">
                <h3>测试链接</h3>
            </div>
            <div class="card-body">
                <p>点击下面的链接测试URL重写功能：</p>
                <ul>
                    <li><a href="/test001">测试代码: test001</a></li>
                    <li><a href="/test002">测试代码: test002</a></li>
                    <li><a href="/ABC123">测试代码: ABC123</a></li>
                </ul>
                <p class="text-muted">这些链接应该会被重写到相应的处理页面，并传递代码参数。</p>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h3>当前URL信息</h3>
            </div>
            <div class="card-body">
                <p><strong>请求URI:</strong> <?php echo $_SERVER['REQUEST_URI']; ?></p>
                <p><strong>脚本名称:</strong> <?php echo $_SERVER['SCRIPT_NAME']; ?></p>
                <p><strong>查询字符串:</strong> <?php echo $_SERVER['QUERY_STRING'] ?? '空'; ?></p>
                <p><strong>GET参数:</strong> <pre><?php print_r($_GET); ?></pre></p>
            </div>
        </div>
    </div>
</body>
</html>