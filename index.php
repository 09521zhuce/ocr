<?php
session_start();

// URL路由处理
$request_uri = $_SERVER['REQUEST_URI'];
$request_path = parse_url($request_uri, PHP_URL_PATH);

// 移除查询字符串
$request_path = explode('?', $request_path)[0];

// 如果不是根路径，则进行路由处理
if ($request_path !== '/' && $request_path !== '/index.php') {
    // 包含路由处理文件
    require_once __DIR__ . '/pages/router.php';
    exit;
}

// 检查是否已登录
$loggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;

// 处理退出登录请求
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Simple role selector for demo: admin, qc, storekeeper, anonymous
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['role'])) {
    $_SESSION['role'] = $_POST['role'];
    header('Location: index.php');
    exit;
}
$role = $_SESSION['role'] ?? 'anonymous';
$username = $_SESSION['username'] ?? '';
?>
<!doctype html>
<html lang="zh-CN">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>药品物料二维码管理系统</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/responsive.css" rel="stylesheet">
  <link href="assets/css/modern-theme.css" rel="stylesheet">
  <style>
        body {
            background-color: var(--bg-secondary);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }
        .navbar {
            background-color: var(--bg-primary) !important;
            box-shadow: var(--shadow);
        }
        .navbar-brand {
            color: var(--primary-color) !important;
            font-weight: 700;
        }
        .feature-card {
            height: 100%;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .feature-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--gradient-primary);
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
        }
        .feature-icon {
            width: 60px;
            height: 60px;
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            font-size: 1.5rem;
            color: white;
        }
        .feature-icon.primary {
            background: var(--gradient-primary);
        }
        .feature-icon.success {
            background: var(--gradient-success);
        }
        .feature-icon.info {
            background: var(--gradient-info);
        }
        .feature-icon.warning {
            background: var(--gradient-warning);
        }
        .feature-icon.danger {
            background: var(--gradient-danger);
        }
        .page-title {
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 2rem;
            position: relative;
            padding-bottom: 0.75rem;
        }
        .page-title::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--gradient-primary);
            border-radius: var(--radius);
        }
        .welcome-section {
            background: var(--gradient-primary);
            color: white;
            padding: 2rem;
            border-radius: var(--radius-xl);
            margin-bottom: 2rem;
            box-shadow: var(--shadow-lg);
        }
        .welcome-section h2 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .welcome-section p {
            opacity: 0.9;
            margin-bottom: 0;
        }
    </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-light">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <i class="bi bi-qr-code-scan me-2"></i>药品物料二维码管理系统
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link active" href="index.php">首页</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="pages/scan.php">扫码录入</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="pages/ai_query.php">AI对话</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="pages/materials.php">物料管理</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="pages/workflows.php">工作流</a>
        </li>
        <?php if (isset($_SESSION['user_id']) && $_SESSION['is_admin']): ?>
        <li class="nav-item">
          <a class="nav-link" href="pages/admin/index.php">系统管理</a>
        </li>
        <?php endif; ?>
      </ul>
      <div class="d-flex align-items-center">
        <?php if (isset($_SESSION['user_id'])): ?>
          <div class="dropdown me-3">
            <button class="btn btn-outline-primary dropdown-toggle" type="button" id="roleDropdown" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle me-1"></i>
              <?php echo htmlspecialchars($_SESSION['username']); ?>
              (<?php echo $_SESSION['is_admin'] ? '管理员' : '普通用户'; ?>)
            </button>
            <ul class="dropdown-menu">
              <?php if ($_SESSION['is_admin']): ?>
              <li><a class="dropdown-item" href="#" onclick="switchRole(0); return false;">切换为普通用户</a></li>
              <?php else: ?>
              <li><a class="dropdown-item" href="#" onclick="switchRole(1); return false;">切换为管理员</a></li>
              <?php endif; ?>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="pages/logout.php">退出登录</a></li>
            </ul>
          </div>
        <?php else: ?>
          <a href="pages/login.php" class="btn btn-primary">
            <i class="bi bi-box-arrow-in-right me-1"></i>登录
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<div class="container py-4">
  <div class="welcome-section">
    <div class="row align-items-center">
      <div class="col-md-8">
        <h2>欢迎使用药品物料二维码管理系统</h2>
        <p>高效管理药品物料信息，智能化工作流程，助力企业数字化转型</p>
      </div>
      <div class="col-md-4 text-md-end">
        <div class="d-flex flex-column align-items-md-end">
          <?php if ($loggedIn): ?>
            <span class="badge bg-white text-primary mb-2 p-2">
              <i class="bi bi-person-circle me-1"></i>
              <?php echo htmlspecialchars($username); ?>
            </span>
            <span class="badge bg-white text-secondary p-2">
              <i class="bi bi-shield-check me-1"></i>
              <?php 
                $roleText = '匿名用户';
                if ($role === 'storekeeper') $roleText = '物管员';
                elseif ($role === 'qc') $roleText = '质检员';
                elseif ($role === 'admin') $roleText = '管理员';
                echo $roleText;
              ?>
            </span>
          <?php else: ?>
            <span class="badge bg-white text-secondary p-2">
              <i class="bi bi-person me-1"></i>游客模式
            </span>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <h1 class="page-title">系统功能</h1>
  
  <div class="row g-4">
    <div class="col-12 col-lg-8">
      <div class="card feature-card h-100">
        <div class="card-body">
          <div class="d-flex align-items-center mb-3">
            <div class="feature-icon primary me-3">
              <i class="bi bi-qr-code-scan"></i>
            </div>
            <div>
              <h5 class="card-title mb-0">快速入口</h5>
              <p class="text-muted mb-0">支持手机摄像头扫码或PC二维码图片上传识别</p>
            </div>
          </div>
          <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start">
            <a class="btn btn-success scan-button" href="scan.html">
              <i class="bi bi-qr-code-scan me-2"></i>扫码
            </a>
            <a class="btn btn-info" href="scan_text.html">
              <i class="bi bi-textarea-t me-2"></i>文字分析
            </a>
            <a class="btn btn-outline-primary w-full-mobile text-center-mobile" href="pages/inbound.php">入库补充</a>
            <a class="btn btn-outline-secondary w-full-mobile text-center-mobile" href="pages/qc.php">质检录入</a>
            <a class="btn btn-outline-danger w-full-mobile text-center-mobile" href="pages/outbound.php">出库</a>
            <a class="btn btn-outline-info w-full-mobile text-center-mobile" href="pages/query.php">扫码查询</a>
            <a class="btn btn-outline-warning w-full-mobile text-center-mobile" href="pages/ai.php">AI对话查询</a>
          </div>
        </div>
      </div>
    </div>
    
    <div class="col-12 col-lg-4">
      <div class="card feature-card h-100">
        <div class="card-body">
          <?php if ($loggedIn): ?>
            <div class="d-flex align-items-center mb-3">
              <div class="feature-icon warning me-3">
                <i class="bi bi-person-badge"></i>
              </div>
              <div>
                <h5 class="card-title mb-0">角色切换</h5>
                <p class="text-muted mb-0">演示不同角色权限</p>
              </div>
            </div>
            <form method="post" class="d-flex gap-2 mb-3">
              <select class="form-select" name="role">
                <option value="anonymous" <?php echo $role==='anonymous'?'selected':''; ?>>匿名(仅查询)</option>
                <option value="storekeeper" <?php echo $role==='storekeeper'?'selected':''; ?>>物管(入库/出库)</option>
                <option value="qc" <?php echo $role==='qc'?'selected':''; ?>>质检(录入质检)</option>
                <option value="admin" <?php echo $role==='admin'?'selected':''; ?>>管理员(全部权限)</option>
              </select>
              <button class="btn btn-primary" type="submit">切换</button>
            </form>
            <p class="small text-muted">真实环境请接入用户系统与角色权限配置。</p>
            <div class="mt-3">
              <?php if ($role === 'admin'): ?>
                <a class="btn btn-dark w-100" href="pages/admin/index.php">进入后台管理</a>
              <?php else: ?>
                <div class="alert alert-warning small">需要管理员角色才能访问后台管理</div>
              <?php endif; ?>
            </div>
          <?php else: ?>
            <div class="d-flex align-items-center mb-3">
              <div class="feature-icon info me-3">
                <i class="bi bi-shield-lock"></i>
              </div>
              <div>
                <h5 class="card-title mb-0">系统功能</h5>
                <p class="text-muted mb-0">请先登录以使用完整功能</p>
              </div>
            </div>
            <div class="mt-3">
              <a href="login.php" class="btn btn-primary w-100">立即登录</a>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
  
  <div class="row mt-5">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="mb-0">
            <i class="bi bi-info-circle me-2"></i>系统信息
          </h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <p><strong>系统版本：</strong> v2.0.0</p>
              <p><strong>最后更新：</strong> 2023-12-15</p>
            </div>
            <div class="col-md-6">
              <p><strong>技术支持：</strong> 开发团队</p>
              <p><strong>联系方式：</strong> support@example.com</p>
            </div>
          </div>
          <div class="alert alert-info mt-3">
            本系统支持"扫码直达入库/质检/出库/查询"，并提供自定义字段、工作流、角色权限与报表功能。
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<script>
// 检测是否为移动设备
function isMobileDevice() {
  return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
}

// 添加移动端摄像头按钮
if (isMobileDevice()) {
  const cameraButton = document.createElement('button');
  cameraButton.className = 'camera-button';
  cameraButton.innerHTML = '<i class="bi bi-camera-fill" style="font-size: 1.5rem;"></i>';
  cameraButton.title = '扫码';
  cameraButton.addEventListener('click', function() {
    window.location.href = 'scan.html';
  });
  document.body.appendChild(cameraButton);
}
</script>
</body>
</html>