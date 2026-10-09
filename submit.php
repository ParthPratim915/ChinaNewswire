<?php
declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$form_type = trim((string)($_POST['form_type'] ?? 'contact'));
$name = trim((string)($_POST['name'] ?? ''));
$company = trim((string)($_POST['company'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$phone = trim((string)($_POST['phone'] ?? ''));
$subject = trim((string)($_POST['subject'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));
$article_url = trim((string)($_POST['article_url'] ?? ''));
$inquiry_type = trim((string)($_POST['inquiry_type'] ?? ''));

$errors = [];

if ($name === '') $errors[] = '请输入姓名。';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = '请输入有效的电子邮箱。';
if ($form_type === 'press_release' && $subject === '') $errors[] = '请输入新闻稿标题。';
if ($article_url !== '' && !filter_var($article_url, FILTER_VALIDATE_URL)) $errors[] = '新闻稿链接格式不正确。';

if ($errors) {
    http_response_code(422);
    $page_title = '提交错误｜ChinaNewswire';
    $page_description = '表单提交错误';
    $current_page = $form_type === 'press_release' ? 'home' : 'contact';
    require __DIR__ . '/includes/header.php';
    echo '<main class="section"><div class="container centered-content"><p class="eyebrow">提交失败</p><h1>请检查您的信息</h1><div class="error-box"><ul>';
    foreach ($errors as $error) echo '<li>' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</li>';
    echo '</ul></div><a class="btn btn-primary" href="' . 'https://wa.me/919870527870' . '">返回</a></div></main>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$storageDir = __DIR__ . '/storage';
$file = $storageDir . '/submissions.csv';

if (!is_dir($storageDir)) {
    mkdir($storageDir, 0755, true);
}

$isNew = !file_exists($file);
$fp = @fopen($file, 'ab');

if ($fp) {
    if ($isNew) {
        fputcsv($fp, ['timestamp','form_type','name','company','email','phone','subject','article_url','inquiry_type','message']);
    }
    fputcsv($fp, [
        date('c'), $form_type, $name, $company, $email, $phone,
        $subject, $article_url, $inquiry_type, preg_replace('/[\r\n]+/', ' ', $message)
    ]);
    fclose($fp);
}

$redirect = $form_type === 'press_release' ? 'index.php?submitted=1#submission' : 'contact.php?submitted=1';
header('Location: ' . $redirect);
exit;
