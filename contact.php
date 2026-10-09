<?php
$page_title = '联系我们｜ChinaNewswire';
$page_description = '联系 ChinaNewswire，咨询新闻稿发布、媒体分发与企业内容传播服务。';
$current_page = 'contact';
require __DIR__ . '/includes/header.php';
?>
<main>
    <section class="page-hero section">
        <div class="container page-hero-grid"><div><p class="eyebrow">联系我们</p><h1>让我们了解您的<br><span>新闻传播需求</span></h1><p>如果您需要新闻稿发布、媒体分发、文章发布或企业传播服务，请联系我们。请说明目标市场、内容类型和预计发布时间，以便我们进一步确认可选服务。</p><div class="hero-actions"><a class="btn btn-primary" href="mailto:hello@chinanewswire.com">发送电子邮件</a><a class="btn btn-secondary" href="https://wa.me/919870527870?text=%E6%82%A8%E5%A5%BD%EF%BC%8C%E6%88%91%E6%83%B3%E5%92%A8%E8%AF%A2ChinaNewswire%E7%9A%84%E6%96%B0%E9%97%BB%E7%A8%BF%E5%8F%91%E5%B8%83%E4%B8%8E%E5%AA%92%E4%BD%93%E4%BC%A0%E6%92%AD%E6%9C%8D%E5%8A%A1%E3%80%82" target="_blank" rel="noopener noreferrer">WhatsApp 咨询</a></div></div><div class="media-placeholder page-image banner-image"><img src="assets/images/img2.jpg" alt="新闻媒体与出版内容" loading="eager" decoding="async"></div></div>
    </section>

    <section class="section contact-section">
        <div class="container contact-grid">
            <div>
                <div class="section-heading"><p class="eyebrow">联系信息</p><h2>欢迎与 ChinaNewswire 沟通</h2></div>
                <div class="contact-cards">
                    <article><span>✉</span><div><h3>电子邮箱</h3><p><a href="mailto:hello@chinanewswire.com">hello@chinanewswire.com</a></p></div></article>
                    <article><span>☎</span><div><h3>联系电话</h3><p><a href="https://wa.me/919870527870?text=%E6%82%A8%E5%A5%BD%EF%BC%8C%E6%88%91%E6%83%B3%E5%92%A8%E8%AF%A2ChinaNewswire%E7%9A%84%E6%96%B0%E9%97%BB%E7%A8%BF%E5%8F%91%E5%B8%83%E4%B8%8E%E5%AA%92%E4%BD%93%E4%BC%A0%E6%92%AD%E6%9C%8D%E5%8A%A1%E3%80%82" target="_blank" rel="noopener noreferrer">+91 98705 27870（WhatsApp）</a></p></div></article>
                    <article><span>⌖</span><div><h3>办公地址</h3><p>办公地址请通过邮件或 WhatsApp 咨询</p></div></article>
                    <article><span>◷</span><div><h3>工作时间</h3><p>请通过邮件或 WhatsApp 留言，我们将尽快回复。</p></div></article>
                </div>
                <div class="contact-note"><strong>商务联系说明</strong><p>目前请优先通过电子邮件或 WhatsApp 联系我们。办公地址将在确认后补充。</p><a href="https://wa.me/919870527870?text=%E6%82%A8%E5%A5%BD%EF%BC%8C%E6%88%91%E6%83%B3%E5%92%A8%E8%AF%A2ChinaNewswire%E7%9A%84%E6%96%B0%E9%97%BB%E7%A8%BF%E5%8F%91%E5%B8%83%E4%B8%8E%E5%AA%92%E4%BD%93%E4%BC%A0%E6%92%AD%E6%9C%8D%E5%8A%A1%E3%80%82" target="_blank" rel="noopener noreferrer" class="text-link">立即通过 WhatsApp 联系 →</a></div>
            </div>

            <div class="form-card contact-form-card">
                <div class="form-heading"><span class="form-kicker">商务咨询</span><h2>发送咨询</h2><p>请说明您的目标市场、内容类型与预计发布时间，我们会根据实际服务范围回复。</p></div>
                <?php if (isset($_GET['submitted'])): ?><div class="form-success">提交成功。感谢您的咨询。</div><?php endif; ?>
                <form action="submit.php" method="post" class="business-form">
                    <input type="hidden" name="form_type" value="contact">
                    <label>姓名 <span>*</span><input type="text" name="name" required placeholder="请输入您的姓名"></label>
                    <label>公司名称<input type="text" name="company" placeholder="请输入公司名称"></label>
                    <label>电子邮箱 <span>*</span><input type="email" name="email" required placeholder="请输入工作邮箱"></label>
                    <label>联系电话<input type="tel" name="phone" placeholder="请输入联系电话"></label>
                    <label>咨询类型<select name="inquiry_type"><option>新闻稿发布</option><option>媒体分发</option><option>文章发布</option><option>价格咨询</option><option>其他</option></select></label>
                    <label>留言<textarea name="message" rows="6" placeholder="请描述您的需求"></textarea></label>
                    <button class="btn btn-primary btn-full" type="submit">提交咨询</button><p class="form-note">也可发送邮件至 <a href="mailto:hello@chinanewswire.com">hello@chinanewswire.com</a>，或联系 WhatsApp。</p>
                </form>
            </div>
        </div>
    </section>

    <section class="section light-section"><div class="container centered-content"><p class="eyebrow">需要发布新闻稿？</p><h2>从内容提交开始您的传播计划</h2><a class="btn btn-primary" href="https://wa.me/919870527870?text=%E6%82%A8%E5%A5%BD%EF%BC%8C%E6%88%91%E6%83%B3%E5%92%A8%E8%AF%A2ChinaNewswire%E7%9A%84%E6%96%B0%E9%97%BB%E7%A8%BF%E5%8F%91%E5%B8%83%E4%B8%8E%E5%AA%92%E4%BD%93%E4%BC%A0%E6%92%AD%E6%9C%8D%E5%8A%A1%E3%80%82" target="_blank" rel="noopener noreferrer">提交新闻稿</a></div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
