document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.main-nav');

    if (menuButton && nav) {
        menuButton.addEventListener('click', () => {
            const open = nav.classList.toggle('open');
            menuButton.setAttribute('aria-expanded', String(open));
        });

        nav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                nav.classList.remove('open');
                menuButton.setAttribute('aria-expanded', 'false');
            });
        });
    }

    document.querySelectorAll('form.business-form').forEach(form => {
        form.addEventListener('submit', event => {
            event.preventDefault();
            const data = new FormData(form);
            const fields = [
                ['类型', data.get('form_type') === 'press_release' ? '新闻稿发布' : '商务咨询'],
                ['姓名', data.get('name')],
                ['公司', data.get('company')],
                ['邮箱', data.get('email')],
                ['电话', data.get('phone')],
                ['新闻稿标题', data.get('subject')],
                ['新闻稿链接', data.get('article_url')],
                ['咨询类型', data.get('inquiry_type')],
                ['留言', data.get('message')]
            ].filter(([, value]) => value && String(value).trim());
            const message = '您好，我想咨询 ChinaNewswire 的服务。\n' + fields.map(([label, value]) => `${label}：${String(value).trim()}`).join('\n');
            const url = `https://wa.me/919870527870?text=${encodeURIComponent(message)}`;
            window.open(url, '_blank', 'noopener,noreferrer');
        });
    });

    // Animate the homepage capability figures only when they enter the viewport.
    const counters = Array.from(document.querySelectorAll('.count-up[data-count]'));
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const formatCounter = (value, format, suffix, complete) => {
        let display;
        if (format === 'million') {
            if (complete) return '1M+';
            return Math.round(value) === 0 ? '0' : Math.round(value).toLocaleString('en-US');
        }
        display = Math.round(value).toLocaleString('en-US');
        return complete ? display + suffix : (Math.round(value) === 0 ? '0' : display + suffix);
    };
    const animateCounter = element => {
        if (element.dataset.counted === 'true') return;
        element.dataset.counted = 'true';
        const target = Number(element.dataset.count || 0);
        const format = element.dataset.format || 'comma';
        const suffix = element.dataset.suffix || '';
        if (!Number.isFinite(target) || target < 0) return;
        if (reducedMotion || typeof window.requestAnimationFrame !== 'function') {
            element.textContent = formatCounter(target, format, suffix, true);
            return;
        }
        const duration = 1500;
        let startTime = null;
        const tick = timestamp => {
            if (startTime === null) startTime = timestamp;
            const progress = Math.min((timestamp - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = target * eased;
            element.textContent = formatCounter(current, format, suffix, progress >= 1);
            if (progress < 1) window.requestAnimationFrame(tick);
        };
        window.requestAnimationFrame(tick);
    };
    if ('IntersectionObserver' in window) {
        const counterObserver = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    counterObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.35 });
        counters.forEach(counter => counterObserver.observe(counter));
    } else {
        counters.forEach(animateCounter);
    }

    const tabs = document.querySelectorAll('.pricing-tab');
    const panels = document.querySelectorAll('.pricing-panel');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const target = tab.dataset.pricing;
            tabs.forEach(item => { item.classList.remove('active'); item.setAttribute('aria-selected', 'false'); });
            panels.forEach(panel => { panel.classList.remove('active'); panel.hidden = true; });
            tab.classList.add('active');
            tab.setAttribute('aria-selected', 'true');
            const panel = document.getElementById(`${target}-pricing`);
            if (panel) { panel.classList.add('active'); panel.hidden = false; }
        });
    });

    document.querySelectorAll('[data-carousel]').forEach(carousel => {
        const slides = Array.from(carousel.querySelectorAll('[data-slide]'));
        const dots = Array.from(carousel.querySelectorAll('[data-go]'));
        if (!slides.length) return;
        let current = 0;
        const show = index => {
            current = (index + slides.length) % slides.length;
            slides.forEach((slide, i) => { slide.hidden = i !== current; slide.classList.toggle('active', i === current); });
            dots.forEach((dot, i) => { dot.classList.toggle('active', i === current); dot.setAttribute('aria-current', i === current ? 'true' : 'false'); });
        };
        carousel.querySelector('[data-prev]')?.addEventListener('click', () => show(current - 1));
        carousel.querySelector('[data-next]')?.addEventListener('click', () => show(current + 1));
        dots.forEach(dot => dot.addEventListener('click', () => show(Number(dot.dataset.go))));
        show(0);
    });

    document.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener('click', event => {
            const id = link.getAttribute('href');
            if (!id || id === '#') return;
            const target = document.querySelector(id);
            if (target) {
                event.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
});
