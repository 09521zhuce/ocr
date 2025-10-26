<?php
session_start();

// 处理登录请求
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username']) && isset($_POST['password'])) {
    // 简单的用户验证（实际应用中应该使用数据库和密码哈希）
    $users = [
        'admin' => ['password' => 'admin123', 'role' => 'admin'],
        'qc' => ['password' => 'qc123', 'role' => 'qc'],
        'storekeeper' => ['password' => 'store123', 'role' => 'storekeeper'],
        'viewer' => ['password' => 'view123', 'role' => 'anonymous']
    ];
    
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    if (isset($users[$username]) && $users[$username]['password'] === $password) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $users[$username]['role'];
        
        // 如果有重定向URL，则跳转到指定页面
        if (isset($_POST['redirect']) && !empty($_POST['redirect'])) {
            header('Location: ' . $_POST['redirect']);
        } else {
            header('Location: ../index.php');
        }
        exit;
    } else {
        $error = '用户名或密码错误';
    }
}

// 处理退出登录请求
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// 获取重定向URL
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : '../index.php';
?>
<!doctype html>
<html lang="zh-CN">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>登录 - 药品物料二维码管理系统</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .login-container {
      max-width: 400px;
      margin: 100px auto;
    }
    .card {
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .demo-info {
      margin-top: 20px;
      font-size: 0.9em;
    }
  </style>
</head>
<body class="bg-light">
  <div class="container">
    <div class="login-container">
      <div class="card">
        <div class="card-header bg-primary text-white text-center">
          <h4 class="mb-0">药品物料二维码管理系统</h4>
        </div>
        <div class="card-body">
          <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
          <?php endif; ?>
          
          <form method="post" action="login.php">
            <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect); ?>">
            
            <div class="mb-3">
              <label for="username" class="form-label">用户名</label>
              <input type="text" class="form-control" id="username" name="username" required autofocus>
            </div>
            
            <div class="mb-3">
              <label for="password" class="form-label">密码</label>
              <input type="password" class="form-control" id="password" name="password" required>
            </div>
            
            <div class="d-grid">
              <button type="submit" class="btn btn-primary">登录</button>
            </div>
          </form>
          
          <div class="demo-info">
            <div class="card">
              <div class="card-header">
                <small>演示账号</small>
              </div>
              <div class="card-body p-2">
                <table class="table table-sm mb-0">
                  <tr>
                    <td>管理员</td>
                    <td>admin / admin123</td>
                  </tr>
                  <tr>
                    <td>质检员</td>
                    <td>qc / qc123</td>
                  </tr>
                  <tr>
                    <td>仓管员</td>
                    <td>storekeeper / store123</td>
                  </tr>
                  <tr>
                    <td>查看者</td>
                    <td>viewer / view123</td>
                  </tr>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>