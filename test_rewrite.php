<?php
echo "测试页面 - 当前时间: " . date('Y-m-d H:i:s');
echo "<br>请求URI: " . $_SERVER['REQUEST_URI'];
echo "<br>脚本名称: " . $_SERVER['SCRIPT_NAME'];
echo "<br>PHP_SELF: " . $_SERVER['PHP_SELF'];
echo "<br>查询字符串: " . ($_SERVER['QUERY_STRING'] ?? '空');
?>