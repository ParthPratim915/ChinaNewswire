# ChinaNewswire Website

Lightweight Chinese-language press release and media distribution website built with PHP, HTML, CSS and vanilla JavaScript. No framework, npm, Composer or database is required. Enquiry forms open WhatsApp with the entered details prefilled; the visitor reviews and sends the message manually.

## Pages

- `index.php` — 首页：新闻稿提交、服务介绍、传播流程、套餐预览与评价轮播
- `about.php` — 关于我们
- `services.php` — 服务
- `pricing.php` — 价格与套餐（中国市场咨询报价、国际公开价格参考）
- `contact.php` — 联系我们

## Requirements

- PHP 8.1+ recommended (PHP 8.0+ should work with this code)
- Apache/XAMPP or PHP's built-in development server
- `storage/` is retained for the no-JavaScript fallback submission workflow

No additional package installation is required. The stylesheet optionally loads Noto Sans SC from Google Fonts; system Chinese fonts are used as fallbacks if the font host is unavailable.

## Run locally

### PHP built-in server

Open a terminal in the `ChinaNewswire` directory and run:

```bash
php -S localhost:8000
```

Visit `http://localhost:8000/`.

### XAMPP

1. Install XAMPP with PHP and Apache.
2. Copy this folder to `C:\xampp\htdocs\ChinaNewswire`.
3. Start Apache in XAMPP Control Panel.
4. Visit `http://localhost/ChinaNewswire/`.

## Contact configuration

- Website email: `hello@chinanewswire.com`
- Admin/business email: `ca.spsingh@gmail.com`
- WhatsApp: `+91 98705 27870` (`https://wa.me/919870527870`)

With JavaScript enabled, press-release and contact forms open a WhatsApp chat to `+91 98705 27870` with the form details prefilled; the visitor must still press Send in WhatsApp. If JavaScript is disabled, the legacy server fallback writes to `storage/submissions.csv` and does not send email automatically. Before production, add CSRF protection, spam prevention/rate limiting, and verify the fallback storage permissions.

## Pricing notes

The international pricing page uses publicly displayed reference prices from PRWireNOW's North America packages ($125 Starter, $287 Elite, $395 Premium) MENAWireNOW's $699 monthly reference package, and German News Network's $150/month for one article and $1,250/month for ten articles. These are market references only and do not imply that ChinaNewswire resells, represents, or guarantees those providers' inventory. Confirm currency, taxes, actual distribution scope, partner rights and all deliverables before accepting payment. China-market prices are quote-based until approved rates are supplied.

## Assets

Images supplied in the original ZIP are retained under `assets/images/` and used in relevant hero/service sections. Replace or optimize them as needed before production deployment.

## Before launch

- Confirm company address and legal business details.
- Replace any metrics with verified data; current homepage capacity card avoids an unverified media-count claim.
- The current testimonial carousel contains clearly labelled illustrative sample copy, not real customer endorsements. Replace it with genuine approved testimonials only after obtaining customer permission.
- Confirm pricing, partner access, package inclusions and any tax/payment fees in writing.
- Configure canonical URLs and correct sitemap domain if deployment domain differs.
- Add HTTPS, security headers, CSRF tokens, spam controls and mail delivery.
- Ensure `storage/` cannot be browsed publicly on the production server.
- Test all forms and links on desktop and mobile.
