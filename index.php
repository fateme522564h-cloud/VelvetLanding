
<?php

require_once __DIR__ . '/functions.php';

$data = loadSiteData();

/* =========================================
   READ DATA
========================================= */

$settings = $data['settings'] ?? [];
$hero = $data['hero'] ?? [];
$seller = $data['seller'] ?? ($data['profile'] ?? []);
$products = $data['products'] ?? [];
$services = $data['services'] ?? [];
$features = $data['features'] ?? [];
$testimonials = $data['testimonials'] ?? [];
$contact = $data['contact'] ?? [];
$social = $data['social_links'] ?? [];

if (!is_array($settings)) $settings = [];
if (!is_array($hero)) $hero = [];
if (!is_array($seller)) $seller = [];
if (!is_array($products)) $products = [];
if (!is_array($services)) $services = [];
if (!is_array($features)) $features = [];
if (!is_array($testimonials)) $testimonials = [];
if (!is_array($contact)) $contact = [];
if (!is_array($social)) $social = [];

$siteName = $settings['site_name'] ?? SITE_NAME;
$siteName = is_string($siteName) && trim($siteName) !== ''
    ? $siteName
    : SITE_NAME;

$direction = ($settings['direction'] ?? 'rtl') === 'ltr' ? 'ltr' : 'rtl';

$heroTitle = $hero['title'] ?? 'داستان برند شما از اینجا آغاز می‌شود.';
$heroSubtitle = $hero['subtitle'] ?? 'محصولات، خدمات و دنیای کسب‌وکار خود را در یک صفحه زیبا و حرفه‌ای معرفی کنید.';
$heroImage = $hero['image'] ?? '';
$heroButtonText = $hero['button_text'] ?? 'مشاهده محصولات';
$heroButtonLink = $hero['button_link'] ?? '#products';

$sellerName = $seller['name'] ?? '';
$sellerJob = $seller['job_title'] ?? '';
$sellerDescription = $seller['description'] ?? '';
$sellerImage = $seller['image'] ?? '';

/* =========================================
   HELPERS
========================================= */

function vlText($value): string
{
    if (!is_string($value) && !is_numeric($value)) {
        return '';
    }

    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function vlLink($url, string $fallback = '#'): string
{
    if (!is_string($url)) {
        return $fallback;
    }

    $url = trim($url);

    if (preg_match('/^#[a-zA-Z0-9_-]+$/', $url)) {
        return $url;
    }

    if (filter_var($url, FILTER_VALIDATE_URL)) {
        $scheme = strtolower(parse_url($url, PHP_URL_SCHEME) ?? '');

        if (in_array($scheme, ['http', 'https'], true)) {
            return $url;
        }
    }

    return $fallback;
}

function vlImage($image): bool
{
    return is_string($image) && trim($image) !== '';
}

function vlPrice($price): string
{
    if (!is_string($price) && !is_numeric($price)) {
        return '';
    }

    return number_format((float) $price, 0, '.', ',');
}

function vlHasContent(array $item, array $keys): bool
{
    foreach ($keys as $key) {
        if (isset($item[$key]) && is_scalar($item[$key]) && trim((string) $item[$key]) !== '') {
            return true;
        }
    }

    return false;
}

$hasProducts = count($products) > 0;
$hasServices = count($services) > 0;
$hasTestimonials = count($testimonials) > 0;
$hasFeatures = count($features) > 0;

$hasSocial = false;

foreach ($social as $url) {
    if (is_string($url) && trim($url) !== '') {
        $hasSocial = true;
        break;
    }
}

$description = $heroSubtitle ?: $sellerDescription;

?>

<!DOCTYPE html>
<html lang="fa" dir="<?= vlText($direction) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#F8F5EF">

    <meta name="description" content="<?= vlText($description) ?>">

    <title><?= vlText($siteName) ?></title>

    <link rel="stylesheet" href="fonts.css">
    <link rel="stylesheet" href="style.css">

    <script src="script.js" defer></script>
</head>

<body>

<!-- =========================================
     HEADER
========================================= -->

<header class="site-header">

    <div class="header-inner container">

        <a href="#home" class="site-logo">
            <span class="logo-symbol">V.</span>
            <span class="logo-name"><?= vlText($siteName) ?></span>
        </a>

        <button
            type="button"
            class="mobile-menu-btn"
            id="mobileMenuBtn"
            aria-label="باز کردن منو"
            aria-expanded="false"
            aria-controls="mainNav"
        >
            <span></span>
            <span></span>
        </button>

        <nav class="main-nav" id="mainNav">
            <a href="#home">خانه</a>
            <a href="#about">درباره ما</a>
            <a href="#products">محصولات</a>
            <a href="#services">خدمات</a>
            <a href="#contact">تماس با ما</a>
           <a href="login.php?force_login=1" class="admin-settings-btn">
                <span>⚙</span>
                تنظیمات ظاهری
            </a>
        </nav>

        <a href="#contact" class="management-link">
            ارتباط با ما
            <span>↗</span>
        </a>

    </div>

</header>


<main>

<!-- =========================================
     HERO
========================================= -->

<section class="hero-section" id="home">

    <div class="hero-inner container">

        <div class="hero-content">

            <span class="eyebrow">
                <?= vlText($settings['eyebrow'] ?? 'WELCOME TO OUR BRAND') ?>
            </span>

            <h1><?= vlText($heroTitle) ?></h1>

            <p class="hero-description">
                <?= vlText($heroSubtitle) ?>
            </p>

            <a
                href="<?= vlText(vlLink($heroButtonLink, '#products')) ?>"
                class="primary-btn"
            >
                <?= vlText($heroButtonText) ?>
                <span>←</span>
            </a>

            <div class="hero-caption">
                <span class="caption-line"></span>
                <span>QUALITY · STYLE · EXPERIENCE</span>
            </div>

        </div>

        <div class="hero-visual">

            <?php if (vlImage($heroImage)): ?>

                <img
                    src="<?= vlText($heroImage) ?>"
                    alt="<?= vlText($siteName) ?>"
                    class="hero-image"
                >

            <?php else: ?>

                <div class="hero-image-placeholder">
                    <span>YOUR BRAND</span>
                    <small>تصویر اصلی کسب‌وکار</small>
                </div>

            <?php endif; ?>

            <div class="hero-image-decoration"></div>

            <span class="hero-number">01 / OUR STORY</span>

        </div>

    </div>

    <div class="hero-bottom-text">
        A BRAND WITH A STORY
    </div>

</section>


<!-- =========================================
     ABOUT / SELLER
========================================= -->

<section class="about-section section-padding" id="about">

    <div class="container">

        <div class="section-topline">
            <span>01 — ABOUT US</span>
            <span>درباره ما و فروشنده</span>
        </div>

        <div class="about-grid">

            <div class="about-image-wrapper">

                <?php if (vlImage($sellerImage)): ?>

                    <img
                        src="<?= vlText($sellerImage) ?>"
                        alt="<?= vlText($sellerName ?: $siteName) ?>"
                        class="about-image"
                        loading="lazy"
                    >

                <?php else: ?>

                    <div class="about-image-placeholder">
                        YOUR PORTRAIT
                    </div>

                <?php endif; ?>

            </div>

            <div class="about-content">

                <span class="eyebrow">THE PERSON BEHIND THE BRAND</span>

                <h2>
                    <?= vlText($sellerName ?: 'معرفی فروشنده و صاحب کسب‌وکار') ?>
                </h2>

                <?php if ($sellerJob !== ''): ?>
                    <h3><?= vlText($sellerJob) ?></h3>
                <?php endif; ?>

                <p>
                    <?= nl2br(vlText(
                        $sellerDescription !== ''
                            ? $sellerDescription
                            : 'در این قسمت می‌توانید داستان شکل‌گیری کسب‌وکار، تجربه‌ها و معرفی صاحب برند را قرار دهید.'
                    )) ?>
                </p>

                <span class="about-signature">V.</span>

            </div>

        </div>

    </div>

</section>


<!-- =========================================
     PRODUCTS
========================================= -->

<section class="products-section section-padding" id="products">

    <div class="container">

        <div class="section-topline">
            <span>02 — OUR COLLECTION</span>
            <span>محصولات ما</span>
        </div>

        <div class="section-heading">

            <h2>
                محصولات منتخب
            </h2>

            <p>
                مجموعه‌ای از محصولات و کالاهای ارائه‌شده توسط ما.
            </p>

        </div>

       <div class="products-grid <?= count($products) > 3 ? 'has-horizontal-scroll' : '' ?>">

            <?php if ($hasProducts): ?>

                <?php foreach ($products as $index => $product): ?>

                    <?php if (!is_array($product)) continue; ?>

                    <article class="product-card">

                        <div class="product-image-wrapper">

                            <?php if (vlImage($product['image'] ?? '')): ?>

                                <img
                                    src="<?= vlText($product['image']) ?>"
                                    alt="<?= vlText($product['title'] ?? 'محصول') ?>"
                                    loading="lazy"
                                >

                            <?php else: ?>

                                <div class="product-placeholder">
                                    PRODUCT IMAGE
                                </div>

                            <?php endif; ?>

                            <?php if (!empty($product['badge'])): ?>
                                <span class="product-badge">
                                    <?= vlText($product['badge']) ?>
                                </span>
                            <?php endif; ?>

                        </div>

                        <div class="product-info">

                            <span class="product-category">
                                <?= vlText($product['category'] ?? 'محصول') ?>
                            </span>

                            <h3>
                                <?= vlText($product['title'] ?? 'نام محصول') ?>
                            </h3>

                            <p>
                                <?= vlText($product['description'] ?? '') ?>
                            </p>

                            <div class="product-bottom">

                                <div class="product-price">

                                    <?php if (isset($product['price']) && $product['price'] !== ''): ?>

                                        <strong>
                                            <?= vlText(vlPrice($product['price'])) ?>
                                        </strong>

                                        <span>تومان</span>

                                    <?php else: ?>

                                        <span>برای اطلاع از قیمت تماس بگیرید</span>

                                    <?php endif; ?>

                                </div>

                                <?php
                                $stock = $product['stock'] ?? 'موجود';
                                $isAvailable = !in_array(
                                    mb_strtolower((string) $stock),
                                    ['ناموجود', 'تمام شده', 'تمام‌شده', '0', 'false'],
                                    true
                                );
                                ?>

                                <span class="product-stock <?= $isAvailable ? 'available' : 'unavailable' ?>">
                                    <?= vlText($stock) ?>
                                </span>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <?php for ($i = 1; $i <= 3; $i++): ?>

                    <article class="product-card">

                        <div class="product-image-wrapper">
                            <div class="product-placeholder">
                                PRODUCT IMAGE
                            </div>
                        </div>

                        <div class="product-info">

                            <span class="product-category">دسته‌بندی محصول</span>

                            <h3>نام محصول شما</h3>

                            <p>
                                توضیحات کوتاهی درباره این محصول در این قسمت قرار می‌گیرد.
                            </p>

                            <div class="product-bottom">
                                <div class="product-price">
                                    <span>قیمت محصول</span>
                                </div>

                                <span class="product-stock available">
                                    موجود
                                </span>
                            </div>

                        </div>

                    </article>

                <?php endfor; ?>

            <?php endif; ?>

        </div>

    </div>

</section>


<!-- =========================================
     SERVICES
========================================= -->

<section class="services-section section-padding" id="services">

    <div class="container">

        <div class="section-topline">
            <span>03 — WHAT WE OFFER</span>
            <span>خدمات ما</span>
        </div>

        <div class="section-heading">

            <h2>خدمات و امکانات ما</h2>

            <p>
                خدماتی که برای ارائه تجربه‌ای بهتر در نظر گرفته‌ایم.
            </p>

        </div>

        <div class="services-grid">

            <?php if ($hasServices): ?>

                <?php foreach ($services as $index => $service): ?>

                    <?php if (!is_array($service)) continue; ?>

                    <article class="service-card">

                        <span class="service-number">
                            <?= sprintf('%02d', $index + 1) ?>
                        </span>

                        <div class="service-divider"></div>

                        <h3>
                            <?= vlText($service['title'] ?? 'عنوان خدمت') ?>
                        </h3>

                        <p>
                            <?= vlText($service['description'] ?? '') ?>
                        </p>

                        <span class="service-arrow">↙</span>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <?php for ($i = 1; $i <= 3; $i++): ?>

                    <article class="service-card">
                        <span class="service-number">
                            <?= sprintf('%02d', $i) ?>
                        </span>

                        <div class="service-divider"></div>

                        <h3>عنوان خدمت شما</h3>

                        <p>
                            توضیحات مربوط به خدمات کسب‌وکار در این قسمت نمایش داده می‌شود.
                        </p>

                        <span class="service-arrow">↙</span>
                    </article>

                <?php endfor; ?>

            <?php endif; ?>

        </div>

    </div>

</section>


<!-- =========================================
     FEATURES
========================================= -->

<section class="features-section section-padding" id="features">

    <div class="container">

        <div class="section-topline">
            <span>04 — WHY CHOOSE US</span>
            <span>چرا ما؟</span>
        </div>

        <div class="features-grid">

            <div class="features-heading">
                <span class="eyebrow">OUR VALUES</span>
                <h2>تجربه‌ای متفاوت از کیفیت و اعتماد</h2>
                <p>
                    دلایلی که باعث می‌شوند انتخاب ما تجربه‌ای ارزشمند باشد.
                </p>
            </div>

            <div class="features-list">

                <?php if ($hasFeatures): ?>

                    <?php foreach ($features as $index => $feature): ?>

                        <?php if (!is_array($feature)) continue; ?>

                        <div class="feature-item">

                            <span>
                                <?= sprintf('%02d', $index + 1) ?>
                            </span>

                            <div>
                                <h3>
                                    <?= vlText($feature['title'] ?? '') ?>
                                </h3>

                                <p>
                                    <?= vlText($feature['description'] ?? '') ?>
                                </p>
                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="feature-item">
                        <span>01</span>
                        <div>
                            <h3>کیفیت و دقت</h3>
                            <p>ارائه محصولات و خدمات با توجه به کیفیت و جزئیات.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <span>02</span>
                        <div>
                            <h3>پشتیبانی و همراهی</h3>
                            <p>ارتباط و پاسخ‌گویی مناسب به مشتریان.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <span>03</span>
                        <div>
                            <h3>تجربه‌ای قابل اعتماد</h3>
                            <p>تلاش برای ایجاد تجربه‌ای رضایت‌بخش.</p>
                        </div>
                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

</section>


<section class="product-gallery" id="portfolio">

    <div class="gallery-heading">
        <span>OUR COLLECTION</span>
        <h2>گالری محصولات</h2>
    </div>

  <?php
$galleryProducts = !empty($products)
    ? $products
    : array_fill(0, 6, []);
?>

<div class="gallery-grid <?= count($galleryProducts) > 3 ? 'has-horizontal-scroll' : '' ?>">

        <?php foreach ($galleryProducts as $product): ?>

            <div class="gallery-item">

                <?php if (!empty($product['image'])): ?>

                    <img
                        src="<?= vlText($product['image']) ?>"
                        alt="<?= vlText($product['title'] ?? 'محصول') ?>"
                    >

                <?php else: ?>

                    <div class="gallery-placeholder">
                        <span>+</span>
                        <small>Product Image</small>
                    </div>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    </div>

</section>

<!-- =========================================
     TESTIMONIALS
========================================= -->

<?php if ($hasTestimonials): ?>

<section class="testimonials-section section-padding" id="testimonials">

    <div class="container">

        <div class="section-topline">
            <span>05 — KIND WORDS</span>
            <span>نظرات مشتریان</span>
        </div>

        <h2>تجربه مشتریان ما</h2>

        <div class="testimonials-grid <?= count($testimonials) > 3 ? 'has-horizontal-scroll' : '' ?>">

            <?php foreach ($testimonials as $testimonial): ?>

                <?php if (!is_array($testimonial)) continue; ?>

                <?php
                $testimonialText = $testimonial['text']
                    ?? $testimonial['message']
                    ?? $testimonial['description']
                    ?? '';

                $testimonialName = $testimonial['name']
                    ?? $testimonial['customer_name']
                    ?? 'مشتری عزیز';

                $testimonialRole = $testimonial['role']
                    ?? $testimonial['position']
                    ?? '';
                ?>

                <?php if (trim((string) $testimonialText) === '') continue; ?>

                <article class="testimonial-card">

                    <span class="quote-symbol">“</span>

                    <p>
                        <?= nl2br(vlText($testimonialText)) ?>
                    </p>

                    <div class="testimonial-author">
                        <strong><?= vlText($testimonialName) ?></strong>

                        <?php if (trim((string) $testimonialRole) !== ''): ?>
                            <span><?= vlText($testimonialRole) ?></span>
                        <?php endif; ?>
                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<?php endif; ?>

<!-- =========================================
     CONTACT
========================================= -->

<section class="contact-section section-padding" id="contact">

    <div class="container">

        <div class="section-topline">
            <span>06 — GET IN TOUCH</span>
            <span>ارتباط با ما</span>
        </div>

        <div class="contact-inner">

            <div class="contact-content">

                <span class="eyebrow">LET'S CONNECT</span>

                <h2>
                    برای شروع یک ارتباط خوب آماده‌ایم.
                </h2>

                <p>
                    برای دریافت اطلاعات بیشتر، سفارش یا همکاری با ما در ارتباط باشید.
                </p>

                <?php if (!empty($contact['email'])): ?>

                    <a
                        href="mailto:<?= vlText($contact['email']) ?>"
                        class="contact-email"
                    >
                        <?= vlText($contact['email']) ?>
                        <span>↗</span>
                    </a>

                <?php endif; ?>

            </div>

            <div class="contact-details">

                <?php if (!empty($contact['phone'])): ?>

                    <div class="contact-item">
                        <span>شماره تماس</span>
                        <a href="tel:<?= vlText($contact['phone']) ?>">
                            <?= vlText($contact['phone']) ?>
                        </a>
                    </div>

                <?php endif; ?>

                <?php if (!empty($contact['email'])): ?>

                    <div class="contact-item">
                        <span>ایمیل</span>
                        <a href="mailto:<?= vlText($contact['email']) ?>">
                            <?= vlText($contact['email']) ?>
                        </a>
                    </div>

                <?php endif; ?>

                <?php if (!empty($contact['address'])): ?>

                    <div class="contact-item">
                        <span>آدرس</span>
                        <p><?= vlText($contact['address']) ?></p>
                    </div>

                <?php endif; ?>

                <?php if ($hasSocial): ?>

                    <div class="social-links">

                        <?php foreach ($social as $platform => $url): ?>

                            <?php
                            $allowedPlatforms = [
                                'instagram',
                                'telegram',
                                'linkedin',
                                'website'
                            ];

                            if (
                                !in_array($platform, $allowedPlatforms, true)
                                || !is_string($url)
                                || trim($url) === ''
                            ) {
                                continue;
                            }
                            ?>

                            <a
                                href="<?= vlText(vlLink($url)) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <?= vlText(ucfirst($platform)) ?>
                            </a>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

</section>

</main>


<!-- =========================================
     FOOTER
========================================= -->

<footer class="site-footer">

    <div class="container">

        <div class="footer-inner">

            <a href="#home" class="footer-logo">V.</a>

            <span><?= vlText($siteName) ?></span>

            <p>
                تمامی حقوق محفوظ است.
                © <?= date('Y') ?>
            </p>

        </div>

    </div>

</footer>

</body>
</html>
