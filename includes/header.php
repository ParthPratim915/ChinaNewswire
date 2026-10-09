<?php
if (!isset($page_title)) $page_title = 'ChinaNewswire｜专业新闻稿发布与媒体传播平台';
if (!isset($page_description)) $page_description = 'ChinaNewswire 为企业提供新闻稿发布、媒体分发与企业内容传播服务。';
if (!isset($current_page)) $current_page = '';
$seo_pages = [
    'home' => ['url' => 'https://chinanewswire.com/', 'name' => 'ChinaNewswire｜专业新闻稿发布与媒体传播平台'],
    'about' => ['url' => 'https://chinanewswire.com/about.php', 'name' => '关于我们｜ChinaNewswire'],
    'services' => ['url' => 'https://chinanewswire.com/services.php', 'name' => '新闻稿发布与媒体分发服务｜ChinaNewswire'],
    'pricing' => ['url' => 'https://chinanewswire.com/pricing.php', 'name' => '新闻稿发布价格与套餐｜ChinaNewswire'],
    'contact' => ['url' => 'https://chinanewswire.com/contact.php', 'name' => '联系 ChinaNewswire｜新闻稿发布咨询'],
];
$canonical_url = $seo_pages[$current_page]['url'] ?? 'https://chinanewswire.com/';
$seo_image = 'https://chinanewswire.com/assets/images/cb2.png';
$organization_schema = [
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => 'ChinaNewswire',
    'url' => 'https://chinanewswire.com/',
    'logo' => 'https://chinanewswire.com/assets/images/chinanewswire-logo.png',
    'email' => 'hello@chinanewswire.com',
    'contactPoint' => [[
        '@type' => 'ContactPoint', 'contactType' => 'customer service',
        'email' => 'hello@chinanewswire.com', 'telephone' => '+91-98705-27870',
        'availableLanguage' => ['zh', 'en']
    ]]
];
$webpage_schema = [
    '@context' => 'https://schema.org', '@type' => 'WebPage',
    'name' => $page_title, 'description' => $page_description,
    'url' => $canonical_url, 'isPartOf' => ['@type' => 'WebSite', 'name' => 'ChinaNewswire', 'url' => 'https://chinanewswire.com/'],
    'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $seo_image]
];
?>
<!doctype html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="robots" content="index,follow,max-image-preview:large">
    <meta name="theme-color" content="#d71920">
    <link rel="canonical" href="<?= htmlspecialchars($canonical_url, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:site_name" content="ChinaNewswire">
    <meta property="og:locale" content="zh_CN">
    <meta property="og:title" content="<?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= htmlspecialchars($canonical_url, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image" content="<?= htmlspecialchars($seo_image, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image:alt" content="ChinaNewswire 新闻稿发布与媒体传播服务">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($seo_image, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="icon" href="assets/images/chinanewswire-logo.png" type="image/png">
    
    <link rel="stylesheet" href="assets/css/style.css?v=20261009">
    <script type="application/ld+json"><?= json_encode($organization_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <script type="application/ld+json"><?= json_encode($webpage_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php" aria-label="ChinaNewswire 首页">
            <img src="assets/images/chinanewswire-logo.png" alt="ChinaNewswire">
        </a>
        <button class="menu-toggle" type="button" aria-label="打开导航" aria-expanded="false" aria-controls="main-navigation">☰</button>
        <nav id="main-navigation" class="main-nav" aria-label="主导航">
            <a class="<?= $current_page === 'home' ? 'active' : '' ?>" href="index.php">首页</a>
            <a class="<?= $current_page === 'about' ? 'active' : '' ?>" href="about.php">关于我们</a>
            <a class="<?= $current_page === 'services' ? 'active' : '' ?>" href="services.php">服务</a>
            <a class="<?= $current_page === 'pricing' ? 'active' : '' ?>" href="pricing.php">价格</a>
            <a class="<?= $current_page === 'contact' ? 'active' : '' ?>" href="contact.php">联系我们</a>
            <a class="nav-cta" href="https://wa.me/919870527870?text=%E6%82%A8%E5%A5%BD%EF%BC%8C%E6%88%91%E6%83%B3%E6%8F%90%E4%BA%A4%E6%96%B0%E9%97%BB%E7%A8%BF%E5%B9%B6%E5%92%A8%E8%AF%A2%E5%8F%91%E5%B8%83%E6%9C%8D%E5%8A%A1%E3%80%82" target="_blank" rel="noopener noreferrer">提交新闻稿</a>
        </nav>
    </div>
</header>
