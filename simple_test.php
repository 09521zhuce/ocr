<?php
// 简单的URL重写测试脚本
echo "<h1>URL重写测试</h1>";
echo "<p>当前时间: " . date('Y-m-d H:i:s') . "</p>";
echo "<p>请求URI: " . htmlspecialchars($_SERVER['REQUEST_URI']) . "</p>";
echo "<p>脚本名称: " . htmlspecialchars($_SERVER['SCRIPT_NAME']) . "</p>";
echo "<p>PHP_SELF: " . htmlspecialchars($_SERVER['PHP_SELF']) . "</p>";
echo "<p>查询字符串: " . htmlspecialchars($_SERVER['QUERY_STRING'] ?? '') . "</p>";

echo "<h2>GET参数:</h2>";
echo "<pre>";
print_r($_GET);
echo "</pre>";

echo "<h2>测试链接:</h2>";
echo "<ul>";
echo "<li><a href='/test001'>测试代码: test001</a></li>";
echo "<li><a href='/test002'>测试代码: test002</a></li>";
echo "<li><a href='/ABC123'>测试代码: ABC123</a></li>";
echo "</ul>";

// 检查是否有代码参数
if (isset($_GET['code'])) {
    echo "<h2>检测到代码参数:</h2>";
    echo "<p>代码: " . htmlspecialchars($_GET['code']) . "</p>";
}
?>