<?php
require_once __DIR__ . '/function.php';
// 统计函数需在全局作用域引入，供页面头部读取缓存化文件数量
if (!function_exists('read_total_json')) {
	require_once __DIR__ . '/total_files.php';
}
?>
<!DOCTYPE html>
<html lang="zh-cn">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="renderer" content="webkit" />
	<meta name="force-rendering" content="webkit" />
	<meta name="author" content="Icret EasyImage2.0">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo $config['title']; ?></title>
	<meta name="keywords" content="<?php echo $config['keywords']; ?>" />
	<meta name="description" content="<?php echo $config['description']; ?>" />
	<?php if (!empty($config['site_favicon'])): ?><link rel="shortcut icon" href="<?php echo htmlspecialchars($config['site_favicon']); ?>" /><?php else: ?><link rel="shortcut icon" type="image/x-icon" href="<?php static_cdn(); ?>/favicon.ico?v=20261210" /><?php endif; ?>
	<link rel="icon" type="image/png" sizes="192x192" href="<?php static_cdn(); ?>/ceo-icon-192.png" />
	<link rel="apple-touch-icon" sizes="180x180" href="<?php static_cdn(); ?>/apple-touch-icon.png" />
	<link rel="stylesheet" href="<?php static_cdn(); ?>/public/static/zui/css/zui.min.css">
	<link rel="stylesheet" href="<?php static_cdn(); ?>/public/static/nprogress/nprogress.min.css">
	<link rel="stylesheet" href="<?php static_cdn(); ?>/public/static/zui/theme/zui-theme-<?php echo $config['theme']; ?>.css">
	<link rel="stylesheet" href="<?php static_cdn(); ?>/public/static/ceo-ui.css?v=20261213b">
	<script type="application/javascript" src="<?php static_cdn(); ?>/public/static/zui/lib/jquery/jquery-3.6.4.min.js"></script>
	<script type="application/javascript" src="<?php static_cdn(); ?>/public/static/zui/js/zui.min.js"></script>
	<!--[if lt IE 9]>
    <script type="application/javascript" src="<?php static_cdn(); ?>/public/static/zui/lib/ieonly/html5shiv.js"></script>
    <script type="application/javascript" src="<?php static_cdn(); ?>/public/static/zui/lib/ieonly/respond.js"></script>
    <script type="application/javascript" src="<?php static_cdn(); ?>/public/static/zui/lib/ieonly/excanvas.js"></script>
  	<![endif]-->
	<?php /** 页头自定义代码 */ echo $config['customize']; ?>
</head>

<body class="container">
	<div class="page-header">
		<a class="ceo-brand" href="<?php echo $config['domain']; ?>/"><?php if (!empty($config['site_logo'])): ?><img class="ceo-logo-img" src="<?php echo htmlspecialchars($config['site_logo']); ?>" alt="logo" style="height:32px;width:32px;object-fit:contain;border-radius:8px"><?php else: ?><span class="ceo-logo"><?php $logoText = trim($config['logo_text'] ?? ''); if ($logoText === '') $logoText = mb_substr(trim($config['title'] ?? '') ?: '图床', 0, 3); echo htmlspecialchars($logoText, ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?><span class="ceo-word"><?php echo htmlspecialchars($config['title'] ?: '图床'); ?></span></a>
		<div class="navbar-header">
			<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse-EasyImage">
				<span class="icon icon-bars"></span>
			</button>
		</div>
		<div class="ceo-tools">
			<?php if (($config['show_qr'] ?? 1) != 0): ?><a class="ceo-qr-float" data-toggle="modal" href="#qr" title="二维码 · 手机上传"><i class="icon icon-qrcode"></i><span>扫码上传</span></a><?php endif; ?>
			<?php if ($config['dark-mode']) : ?><a class="ceo-tool" id="dark" title="暗黑模式"><i class="icon icon-lightbulb" id="dark_ico"></i></a><?php endif; ?>
		</div>
		<div class="collapse navbar-collapse navbar-collapse-EasyImage">
			<ul class="nav nav-pills">
				<li><a href="<?php echo $config['domain']; ?>/"><i class="icon icon-home"></i> 首页</a></li>
				<?php /** 非管理或未开启不显示广场 */ if ($config['showSwitch'] || is_who_login('admin')) : ?>
					<li><a href="<?php echo $config['domain']; ?>/app/list.php"><i class="icon icon-th"></i> 广场<span class="label label-badge label-primary"><?php echo easyimage_cached_file_count(); ?></span></a></li>
				<?php endif; ?>
				<?php /** 非管理或未开启不显示上传历史 */ if ($config['history'] || is_who_login('admin')) : ?>
					<li><a href="<?php echo $config['domain']; ?>/app/history.php"><i class="icon icon-history"></i> 历史<span class="label label-badge label-primary"></span></a></li>
				<?php endif; ?>
				<?php /** 非管理不显示设置 */ if (is_who_login('admin')) : ?>
					<li><a href="<?php echo $config['domain']; ?>/admin/admin.inc.php"><i class="icon icon-cogs"></i> 设置</a></li>
				<?php endif; ?>
				<?php /** 非管理或未开启不显示统计 */ if ($config['chart_on'] && is_who_login('admin')) : ?>
					<li><a href="<?php echo $config['domain']; ?>/admin/chart.php"><i class="icon icon-pie-chart"></i> 统计</a></li>
				<?php endif; ?>
				<?php /** 账号登录 */ if (is_who_login('status')) : ?>
					<!-- 右侧的导航项目 -->
					<li class="nav navbar-nav navbar-right"><a href="<?php echo $config['domain']; ?>/admin/index.php?login=logout">您好：<?php echo htmlspecialchars((string) login_username(), ENT_QUOTES, 'UTF-8'); ?> <i class="icon icon-signout"></i></a></li>
				<?php endif; ?>
			</ul>
		</div>
	</div>
	<!-- 顶部导航栏END -->