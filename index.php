<?php
$page_title = 'ChinaNewswire｜专业新闻稿发布与媒体传播平台';
$page_description = 'ChinaNewswire 为企业提供专业的新闻稿发布、媒体分发与内容传播服务。';
$current_page = 'home';
require __DIR__ . '/includes/header.php';
?>

<main>
    <section class="hero section">
        <div class="container hero-grid">
            <div class="hero-copy">
                <p class="eyebrow">专业媒体传播服务</p>
                <h1>让您的新闻<br><span>触达更多媒体与受众</span></h1>
                <p class="hero-description">
                    为企业、品牌及机构提供专业的新闻稿发布、媒体分发与内容传播服务，
                    帮助重要信息以清晰、可靠的方式进入目标媒体与行业受众。
                </p>

                <div class="hero-actions">
                    <a class="btn btn-primary" href="https://wa.me/919870527870?text=%E6%82%A8%E5%A5%BD%EF%BC%8C%E6%88%91%E6%83%B3%E6%8F%90%E4%BA%A4%E6%96%B0%E9%97%BB%E7%A8%BF%E5%B9%B6%E5%92%A8%E8%AF%A2%E5%8F%91%E5%B8%83%E6%9C%8D%E5%8A%A1%E3%80%82" target="_blank" rel="noopener noreferrer">提交新闻稿</a>
                    <a class="btn btn-secondary" href="pricing.php">查看服务套餐</a>
                </div>

                <div class="hero-visual banner-image"><img src="assets/images/cb2.png" alt="ChinaNewswire 新闻发布与媒体传播服务主视觉" loading="eager" fetchpriority="high" decoding="async"></div>
            </div>

            <div class="form-card" id="submission">
                <div class="form-heading">
                    <span class="form-kicker">新闻稿发布</span>
                    <h2>提交您的新闻稿</h2>
                    <p>填写基本信息，我们将进一步与您确认发布需求。</p>
                </div>

                <?php if (isset($_GET['submitted'])): ?>
                    <div class="form-success">提交成功。感谢您的咨询，我们会尽快与您联系。</div>
                <?php endif; ?>

                <form action="submit.php" method="post" class="business-form">
                    <input type="hidden" name="form_type" value="press_release">
                    <div class="field-row">
                        <label>
                            姓名 <span>*</span>
                            <input type="text" name="name" required placeholder="请输入您的姓名">
                        </label>
                        <label>
                            公司名称 <span>*</span>
                            <input type="text" name="company" required placeholder="请输入公司名称">
                        </label>
                    </div>
                    <label>
                        电子邮箱 <span>*</span>
                        <input type="email" name="email" required placeholder="请输入工作邮箱">
                    </label>
                    <label>
                        联系电话
                        <input type="tel" name="phone" placeholder="请输入联系电话">
                    </label>
                    <label>
                        新闻稿标题 <span>*</span>
                        <input type="text" name="subject" required placeholder="请输入新闻稿标题">
                    </label>
                    <label>
                        新闻稿链接
                        <input type="url" name="article_url" placeholder="请输入新闻稿或文件链接">
                    </label>
                    <label>
                        留言
                        <textarea name="message" rows="4" placeholder="请简要说明您的发布需求"></textarea>
                    </label>
                    <button class="btn btn-primary btn-full" type="submit">提交新闻稿</button>
                    <p class="form-note">提交即表示您同意我们根据您的咨询需求与您联系。</p>
                </form>
            </div>
        </div>
    </section>

    <section class="trust-strip section-sm">
        <div class="container trust-grid">
            <div>
                <p class="eyebrow">传播价值</p>
                <h2>从内容发布到媒体触达，建立更清晰的传播路径。</h2>
            </div>
            <div class="trust-copy">
                <p>围绕新闻稿、企业动态和品牌内容，提供简洁、专业、可持续扩展的媒体传播服务。</p>
                <a href="about.php" class="text-link">了解 ChinaNewswire →</a>
            </div>
        </div>
    </section>

    <section class="section stats-section">
        <div class="container">
            <div class="section-heading centered">
                <p class="eyebrow">传播能力</p>
                <h2>让重要信息获得更广泛的关注</h2>
                <p>以下指标为设计阶段占位内容，正式上线前请替换为经过审核的真实数据。</p>
            </div>

            <div class="stats-grid" aria-label="ChinaNewswire 传播能力指标">
                <article class="stat-card"><strong class="count-up" data-count="500" data-format="comma" data-suffix="+" aria-label="500+">0</strong><span>媒体合作伙伴</span></article>
                <article class="stat-card"><strong class="count-up" data-count="10000" data-format="comma" data-suffix="+" aria-label="10,000+">0</strong><span>新闻稿发布</span></article>
                <article class="stat-card"><strong class="count-up" data-count="95" data-format="comma" data-suffix="%" aria-label="95%">0</strong><span>发布成功率</span></article>
                <article class="stat-card"><strong class="count-up" data-count="1000000" data-format="million" data-suffix="M+" aria-label="1M+">0</strong><span>月度阅读触达</span></article>
                <article class="stat-card"><strong class="count-up" data-count="2000" data-format="comma" data-suffix="+" aria-label="2,000+">0</strong><span>行业联系人</span></article>
                <article class="stat-card"><strong class="count-up" data-count="5000" data-format="comma" data-suffix="+" aria-label="5,000+">0</strong><span>已发布文章</span></article>
            </div>
        </div>
    </section>

    <section class="section services-section" id="services">
        <div class="container">
            <div class="section-heading section-heading-row">
                <div><p class="eyebrow">我们的服务</p>
                <h2>为企业提供清晰、专业的新闻传播支持</h2></div>
                <a href="services.php" class="text-link view-more">查看更多 →</a>
            </div>

            <div class="cards-grid services-grid">
                <article class="service-card"><div class="icon-box">01</div><h3>新闻稿发布</h3><p>为企业新闻、品牌动态及重要公告提供专业发布支持。</p><a href="contact.php">了解更多 →</a></article>
                <article class="service-card"><div class="icon-box">02</div><h3>媒体分发</h3><p>围绕目标行业和受众，规划更有针对性的媒体传播路径。</p><a href="contact.php">了解更多 →</a></article>
                <article class="service-card"><div class="icon-box">03</div><h3>文章发布</h3><p>支持企业内容、行业文章及品牌故事的专业发布。</p><a href="contact.php">了解更多 →</a></article>
                <article class="service-card"><div class="icon-box">04</div><h3>品牌传播</h3><p>帮助企业持续输出专业内容，建立稳定的品牌传播节奏。</p><a href="contact.php">了解更多 →</a></article>
            </div>
        </div>
    </section>

    <section class="section process-section">
        <div class="container">
            <div class="section-heading centered">
                <p class="eyebrow">服务流程</p>
                <h2>从提交内容到完成发布</h2>
                <p>清晰的四步流程，让新闻稿发布更加简单。</p>
            </div>
            <div class="process-grid">
                <article class="process-step"><span>01</span><div class="step-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 16V4m-5 5 5-5 5 5M4 15v5h16v-5"/></svg></div><h3>提交新闻稿</h3><p>提交新闻稿及相关企业信息。</p></article>
                <article class="process-step"><span>02</span><div class="step-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/></svg></div><h3>内容审核</h3><p>确认内容格式与发布需求。</p></article>
                <article class="process-step"><span>03</span><div class="step-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></div><h3>媒体发布</h3><p>按照确认的服务范围进行传播。</p></article>
                <article class="process-step"><span>04</span><div class="step-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 12s3-6 9-6 9 6 9 6-3 6-9 6-9-6-9-6Z"/><circle cx="12" cy="12" r="2.5"/></svg></div><h3>查看结果</h3><p>了解文章发布与传播情况。</p></article>
            </div>
        </div>
    </section>

    <section class="section media-section">
        <div class="container split-section">
            <div class="media-placeholder image-placeholder banner-image"><img src="assets/images/cb1.png" alt="新闻出版与媒体内容" loading="lazy" decoding="async"></div>
            <div class="split-copy">
                <p class="eyebrow">媒体网络</p>
                <h2>连接企业内容与目标媒体</h2>
                <p>通过清晰的内容规划与媒体分发流程，为企业建立更有针对性的传播路径。</p>
                <a class="btn btn-dark" href="https://wa.me/919870527870?text=%E6%82%A8%E5%A5%BD%EF%BC%8C%E6%88%91%E6%83%B3%E5%92%A8%E8%AF%A2ChinaNewswire%E7%9A%84%E6%96%B0%E9%97%BB%E7%A8%BF%E5%8F%91%E5%B8%83%E4%B8%8E%E5%AA%92%E4%BD%93%E4%BC%A0%E6%92%AD%E6%9C%8D%E5%8A%A1%E3%80%82" target="_blank" rel="noopener noreferrer">咨询媒体服务</a>
            </div>
        </div>
    </section>

    <section class="section pricing-preview">
        <div class="container">
            <div class="section-heading centered">
                <p class="eyebrow">服务套餐</p>
                <h2>选择适合您的传播方案</h2>
                <p>国际套餐价格以公开参考套餐为基准；中国本地媒体资源与发布范围请联系团队确认。</p>
            </div>
            <div class="pricing-grid">
                <article class="price-card"><span class="plan-index">01</span><p class="plan-label">基础发布</p><h3>新闻稿发布</h3><strong>咨询报价</strong><small>中国媒体发布</small><hr><ul><li>新闻稿发布</li><li>基础媒体分发</li><li>发布结果说明</li></ul><a href="pricing.php" class="btn btn-dark btn-full">查看套餐</a></article>
                <article class="price-card featured"><span class="plan-index">02</span><p class="plan-label">推荐方案</p><h3>媒体传播</h3><strong>定制报价</strong><small>按媒体范围</small><hr><ul><li>新闻稿发布</li><li>媒体传播</li><li>内容支持</li><li>结果反馈</li></ul><a href="pricing.php" class="btn btn-primary btn-full">查看套餐</a></article>
                <article class="price-card"><span class="plan-index">03</span><p class="plan-label">企业方案</p><h3>定制传播</h3><strong>定制报价</strong><small>企业服务</small><hr><ul><li>企业传播规划</li><li>媒体分发</li><li>多篇内容支持</li></ul><a href="https://wa.me/919870527870?text=%E6%82%A8%E5%A5%BD%EF%BC%8C%E6%88%91%E6%83%B3%E5%92%A8%E8%AF%A2ChinaNewswire%E7%9A%84%E6%96%B0%E9%97%BB%E7%A8%BF%E5%8F%91%E5%B8%83%E4%B8%8E%E5%AA%92%E4%BD%93%E4%BC%A0%E6%92%AD%E6%9C%8D%E5%8A%A1%E3%80%82" target="_blank" rel="noopener noreferrer" class="btn btn-dark btn-full">联系我们</a></article>
            </div>
        </div>
    </section>

    <section class="section testimonial-section">
        <div class="container">
            <div class="testimonial-head">
                <div><p class="eyebrow">客户评价</p><h2>专业传播，建立长期信任。</h2></div>
                <a class="btn btn-light" href="https://wa.me/919870527870?text=%E6%82%A8%E5%A5%BD%EF%BC%8C%E6%88%91%E6%83%B3%E5%92%A8%E8%AF%A2ChinaNewswire%E7%9A%84%E6%96%B0%E9%97%BB%E7%A8%BF%E5%8F%91%E5%B8%83%E4%B8%8E%E5%AA%92%E4%BD%93%E4%BC%A0%E6%92%AD%E6%9C%8D%E5%8A%A1%E3%80%82" target="_blank" rel="noopener noreferrer">联系我们</a>
            </div>
            <div class="testimonial-carousel" data-carousel>
                <article class="testimonial-box testimonial-slide active" data-slide="0"><span class="sample-label">示例评价 · 非真实客户背书</span><div class="stars">★★★★★</div><blockquote>“流程清晰、沟通直接，团队能帮助我们在发布前明确内容要求和交付范围。”</blockquote><p>示例文案 · 企业传播团队</p></article>
                <article class="testimonial-box testimonial-slide" data-slide="1" hidden><span class="sample-label">示例评价 · 非真实客户背书</span><div class="stars">★★★★★</div><blockquote>“在确认目标市场、时间安排和发布范围后，我们更容易规划每一次企业新闻传播。”</blockquote><p>示例文案 · 品牌公关团队</p></article>
                <article class="testimonial-box testimonial-slide" data-slide="2" hidden><span class="sample-label">示例评价 · 非真实客户背书</span><div class="stars">★★★★★</div><blockquote>“把内容审核、媒体安排与发布结果放在同一沟通流程里，让项目协作更有条理。”</blockquote><p>示例文案 · 企业市场团队</p></article>
                <div class="carousel-controls"><button type="button" data-prev aria-label="上一条评价">←</button><div class="carousel-dots" aria-label="评价分页"><button type="button" class="active" data-go="0" aria-label="第1条"></button><button type="button" data-go="1" aria-label="第2条"></button><button type="button" data-go="2" aria-label="第3条"></button></div><button type="button" data-next aria-label="下一条评价">→</button></div>
            </div>
        </div>
    </section>

    <section class="section final-cta">
        <div class="container cta-box">
            <div><p class="eyebrow">ChinaNewswire</p><h2>准备好发布您的新闻了吗？</h2><p>提交您的内容，让我们进一步了解您的传播需求。</p></div>
            <div class="cta-actions"><a class="btn btn-primary" href="https://wa.me/919870527870?text=%E6%82%A8%E5%A5%BD%EF%BC%8C%E6%88%91%E6%83%B3%E6%8F%90%E4%BA%A4%E6%96%B0%E9%97%BB%E7%A8%BF%E5%B9%B6%E5%92%A8%E8%AF%A2%E5%8F%91%E5%B8%83%E6%9C%8D%E5%8A%A1%E3%80%82" target="_blank" rel="noopener noreferrer">提交新闻稿</a><a class="btn btn-secondary" href="https://wa.me/919870527870?text=%E6%82%A8%E5%A5%BD%EF%BC%8C%E6%88%91%E6%83%B3%E5%92%A8%E8%AF%A2ChinaNewswire%E7%9A%84%E6%96%B0%E9%97%BB%E7%A8%BF%E5%8F%91%E5%B8%83%E4%B8%8E%E5%AA%92%E4%BD%93%E4%BC%A0%E6%92%AD%E6%9C%8D%E5%8A%A1%E3%80%82" target="_blank" rel="noopener noreferrer">联系我们</a></div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
