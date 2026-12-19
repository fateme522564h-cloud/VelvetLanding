
<?php

require_once __DIR__ . '/auth.php';
requireLogin();

$data = loadSiteData();

$adminName = $data['admin']['name'] ?? 'مدیر سایت';
$siteName = $data['settings']['site_name'] ?? SITE_NAME;

$hero = $data['hero'] ?? [];
$seller = $data['seller'] ?? ($data['profile'] ?? []);
$contact = $data['contact'] ?? [];
$social = $data['social_links'] ?? [];
$settings = $data['settings'] ?? [];

$products = $data['products'] ?? [];
$services = $data['services'] ?? [];
$features = $data['features'] ?? [];

$productsCount = count($products);
$servicesCount = count($services);
$featuresCount = count($features);

$csrf = generateCsrfToken();

$pages = [
    'overview' => 'داشبورد',
    'hero' => 'صفحه اصلی',
    'seller' => 'اطلاعات کسب‌وکار',
    'products' => 'محصولات',
    'services' => 'خدمات',
    'features' => 'ویژگی‌ها',
    'contact' => 'اطلاعات تماس',
    'social_links' => 'شبکه‌های اجتماعی',
    'settings' => 'تنظیمات ظاهری'
];

$currentPage = $_GET['page'] ?? 'overview';

if (!array_key_exists($currentPage, $pages)) {
    $currentPage = 'overview';
}

function dashboardEscape($value): string
{
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function dashboardActive(string $page): string
{
    global $currentPage;

    return $currentPage === $page ? ' is-active' : '';
}

function dashboardSectionForm(
    string $section,
    string $title,
    array $fields,
    array $values,
    string $csrf
): void {
    ?>
    <section
        class="dashboard-page<?= dashboardActive($section) ?>"
        data-page="<?= dashboardEscape($section) ?>"
    >

        <div class="page-heading">
            <div>
                <span class="section-eyebrow">WEBSITE MANAGEMENT</span>
                <h2><?= dashboardEscape($title) ?></h2>
                <p>اطلاعات این بخش را ویرایش و ذخیره کن.</p>
            </div>
        </div>

        <div class="management-panel">

            <form action="save-site.php" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="csrf_token" value="<?= dashboardEscape($csrf) ?>">
                <input type="hidden" name="action" value="save_section">
                <input type="hidden" name="section" value="<?= dashboardEscape($section) ?>">

                <div class="dashboard-form-grid">

                    <?php foreach ($fields as $field => $info): ?>

                        <div class="dashboard-form-field">

                            <label for="<?= dashboardEscape($section . '_' . $field) ?>">
                                <?= dashboardEscape($info['label']) ?>
                            </label>

                            <?php if ($info['type'] === 'textarea'): ?>

                                <textarea
                                    id="<?= dashboardEscape($section . '_' . $field) ?>"
                                    name="<?= dashboardEscape($field) ?>"
                                    rows="4"
                                ><?= dashboardEscape($values[$field] ?? '') ?></textarea>

                            <?php elseif ($info['type'] === 'select'): ?>

                                <select
                                    id="<?= dashboardEscape($section . '_' . $field) ?>"
                                    name="<?= dashboardEscape($field) ?>"
                                >
                                    <?php foreach ($info['options'] as $optionValue => $optionLabel): ?>
                                        <option
                                            value="<?= dashboardEscape($optionValue) ?>"
                                            <?= ($values[$field] ?? '') === $optionValue ? 'selected' : '' ?>
                                        >
                                            <?= dashboardEscape($optionLabel) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                            <?php elseif ($info['type'] === 'file'): ?>

                                <input
                                    type="file"
                                    id="<?= dashboardEscape($section . '_' . $field) ?>"
                                    name="<?= dashboardEscape($field) ?>"
                                    accept="image/jpeg,image/png,image/webp"
                                >

                                <?php if (!empty($values[$field])): ?>
                                    <input
                                        type="hidden"
                                        name="<?= dashboardEscape($field) ?>"
                                        value="<?= dashboardEscape($values[$field]) ?>"
                                    >
                                    <small>
                                        تصویر فعلی: <?= dashboardEscape($values[$field]) ?>
                                    </small>
                                <?php endif; ?>

                            <?php else: ?>

                                <input
                                    type="<?= dashboardEscape($info['type']) ?>"
                                    id="<?= dashboardEscape($section . '_' . $field) ?>"
                                    name="<?= dashboardEscape($field) ?>"
                                    value="<?= dashboardEscape($values[$field] ?? '') ?>"
                                >

                            <?php endif; ?>

                        </div>

                    <?php endforeach; ?>

                </div>

                <button type="submit" class="dashboard-save-btn">
                    ذخیره تغییرات
                </button>

            </form>

        </div>

    </section>
    <?php
}

function dashboardCollection(
    string $collection,
    string $title,
    array $items,
    array $fields,
    string $csrf
): void {
    ?>

    <section
        class="dashboard-page<?= dashboardActive($collection) ?>"
        data-page="<?= dashboardEscape($collection) ?>"
    >

        <div class="page-heading">
            <div>
                <span class="section-eyebrow">CONTENT MANAGEMENT</span>
                <h2><?= dashboardEscape($title) ?></h2>
                <p>موارد این بخش را اضافه، ویرایش یا حذف کن.</p>
            </div>

            <span class="page-count">
                <?= count($items) ?> مورد ثبت‌شده
            </span>
        </div>

        <div class="collection-list">

            <?php foreach ($items as $index => $item): ?>

                <details class="dashboard-item-card">

                    <summary>
                        <span class="item-number">
                            <?= $index + 1 ?>
                        </span>

                        <span class="item-title">
                            <?= dashboardEscape(
                                $item['title'] ?? $item['name'] ?? 'مورد ثبت‌شده'
                            ) ?>
                        </span>

                        <span class="item-edit-label">ویرایش</span>
                    </summary>

                    <div class="item-edit-content">

                        <form action="save-site.php" method="POST" enctype="multipart/form-data">

                            <input type="hidden" name="csrf_token" value="<?= dashboardEscape($csrf) ?>">
                            <input type="hidden" name="action" value="save_item">
                            <input type="hidden" name="collection" value="<?= dashboardEscape($collection) ?>">
                            <input type="hidden" name="item_id" value="<?= dashboardEscape($item['id'] ?? '') ?>">

                            <div class="dashboard-form-grid">

                                <?php foreach ($fields as $field => $info): ?>

                                    <div class="dashboard-form-field">

                                        <label>
                                            <?= dashboardEscape($info['label']) ?>
                                        </label>

                                        <?php if ($info['type'] === 'textarea'): ?>

                                            <textarea
                                                name="<?= dashboardEscape($field) ?>"
                                                rows="3"
                                            ><?= dashboardEscape($item[$field] ?? '') ?></textarea>

                                        <?php elseif ($info['type'] === 'file'): ?>

                                            <input
                                                type="file"
                                                name="image"
                                                accept="image/jpeg,image/png,image/webp"
                                            >

                                            <input
                                                type="hidden"
                                                name="image"
                                                value="<?= dashboardEscape($item['image'] ?? '') ?>"
                                            >

                                            <?php if (!empty($item['image'])): ?>
                                                <small>
                                                    تصویر فعلی: <?= dashboardEscape($item['image']) ?>
                                                </small>
                                            <?php endif; ?>

                                        <?php else: ?>

                                            <input
                                                type="<?= dashboardEscape($info['type']) ?>"
                                                name="<?= dashboardEscape($field) ?>"
                                                value="<?= dashboardEscape($item[$field] ?? '') ?>"
                                            >

                                        <?php endif; ?>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                            <button type="submit" class="dashboard-save-btn">
                                ذخیره ویرایش
                            </button>

                        </form>

                        <form
                            action="save-site.php"
                            method="POST"
                            onsubmit="return confirm('از حذف این مورد مطمئنی؟');"
                        >
                            <input type="hidden" name="csrf_token" value="<?= dashboardEscape($csrf) ?>">
                            <input type="hidden" name="action" value="delete_item">
                            <input type="hidden" name="collection" value="<?= dashboardEscape($collection) ?>">
                            <input type="hidden" name="item_id" value="<?= dashboardEscape($item['id'] ?? '') ?>">

                            <button type="submit" class="dashboard-delete-btn">
                                حذف این مورد
                            </button>
                        </form>

                    </div>

                </details>

            <?php endforeach; ?>

        </div>

        <div class="management-panel add-item-panel">

            <h3>افزودن مورد جدید</h3>
            <p>اطلاعات مورد جدید را وارد کن.</p>

            <form action="save-site.php" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="csrf_token" value="<?= dashboardEscape($csrf) ?>">
                <input type="hidden" name="action" value="save_item">
                <input type="hidden" name="collection" value="<?= dashboardEscape($collection) ?>">

                <div class="dashboard-form-grid">

                    <?php foreach ($fields as $field => $info): ?>

                        <div class="dashboard-form-field">

                            <label>
                                <?= dashboardEscape($info['label']) ?>
                            </label>

                            <?php if ($info['type'] === 'textarea'): ?>

                                <textarea
                                    name="<?= dashboardEscape($field) ?>"
                                    rows="3"
                                ></textarea>

                            <?php elseif ($info['type'] === 'file'): ?>

                                <input
                                    type="file"
                                    name="image"
                                    accept="image/jpeg,image/png,image/webp"
                                >

                            <?php else: ?>

                                <input
                                    type="<?= dashboardEscape($info['type']) ?>"
                                    name="<?= dashboardEscape($field) ?>"
                                >

                            <?php endif; ?>

                        </div>

                    <?php endforeach; ?>

                </div>

                <button type="submit" class="dashboard-save-btn">
                    افزودن مورد
                </button>

            </form>

        </div>

    </section>

    <?php
}

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#F8F5EF">

    <title>داشبورد مدیریت | <?= dashboardEscape($siteName) ?></title>

    <link rel="stylesheet" href="fonts.css">
    <link rel="stylesheet" href="admin.css">
</head>

<body>

<div class="dashboard-layout">

    <aside class="sidebar" id="sidebar">

        <div class="sidebar-brand">
            <div class="brand-logo">V</div>
            <div>
                <h2>VELVET</h2>
                <span>پنل مدیریت</span>
            </div>
        </div>

        <div class="sidebar-divider"></div>

        <div class="sidebar-label">منوی اصلی</div>

        <nav class="sidebar-nav">

            <?php
            $menuItems = [
                'overview' => ['⌂', 'داشبورد'],
                'hero' => ['▤', 'صفحه اصلی'],
                'seller' => ['○', 'اطلاعات کسب‌وکار'],
                'products' => ['▧', 'محصولات'],
                'services' => ['◇', 'خدمات'],
                'features' => ['◈', 'ویژگی‌ها']
            ];
            ?>

            <?php foreach ($menuItems as $key => $item): ?>
                <a
                    href="dashboard.php?page=<?= dashboardEscape($key) ?>"
                    class="nav-link<?= dashboardActive($key) ?>"
                    data-page-link="<?= dashboardEscape($key) ?>"
                >
                    <span><?= dashboardEscape($item[0]) ?></span>
                    <?= dashboardEscape($item[1]) ?>
                </a>
            <?php endforeach; ?>

            <div class="sidebar-label">ارتباط و تنظیمات</div>

            <?php
            $extraItems = [
                'contact' => ['⌖', 'اطلاعات تماس'],
                'social_links' => ['◎', 'شبکه‌های اجتماعی'],
                'settings' => ['⚙', 'تنظیمات ظاهری']
            ];
            ?>

            <?php foreach ($extraItems as $key => $item): ?>
                <a
                    href="dashboard.php?page=<?= dashboardEscape($key) ?>"
                    class="nav-link<?= dashboardActive($key) ?>"
                    data-page-link="<?= dashboardEscape($key) ?>"
                >
                    <span><?= dashboardEscape($item[0]) ?></span>
                    <?= dashboardEscape($item[1]) ?>
                </a>
            <?php endforeach; ?>

        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-bottom-text">
                <span>VELVET LANDING</span>
                <p>Elegance in every detail.</p>
            </div>
        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <div class="topbar-right">

                <button
                    class="menu-toggle"
                    id="menuToggle"
                    aria-label="باز کردن منو"
                    aria-expanded="false"
                >
                    ☰
                </button>

                <div>
                    <span class="topbar-caption">پنل مدیریت</span>
                    <h1 id="pageTitle"><?= dashboardEscape($pages[$currentPage]) ?></h1>
                </div>

            </div>

            <div class="topbar-left">

                <a href="index.php" target="_blank" class="view-site-btn">
                    ↗ مشاهده وب‌سایت
                </a>

                <div class="admin-profile">
                    <div class="admin-avatar">
                        <?= dashboardEscape(mb_substr($adminName, 0, 1)) ?>
                    </div>

                    <div class="admin-info">
                        <strong><?= dashboardEscape($adminName) ?></strong>
                        <span>مدیر وب‌سایت</span>
                    </div>
                </div>

            </div>

        </header>

        <div class="dashboard-content">

            <?php if (isset($_GET['saved'])): ?>
                <div class="dashboard-message">
                    تغییرات با موفقیت ذخیره شدند.
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['dashboard_error'])): ?>
                <div class="dashboard-message dashboard-error">
                    <?= dashboardEscape($_SESSION['dashboard_error']) ?>
                </div>
                <?php unset($_SESSION['dashboard_error']); ?>
            <?php endif; ?>

            <!-- OVERVIEW -->

            <section
                class="dashboard-page<?= dashboardActive('overview') ?>"
                data-page="overview"
            >

                <div class="welcome-section">
                    <div>
                        <span class="section-eyebrow">WELCOME BACK</span>
                        <h2>خوش آمدید، <?= dashboardEscape($adminName) ?></h2>
                        <p>از این قسمت می‌توانی وب‌سایت خود را مدیریت کنی.</p>
                    </div>

                    <div class="welcome-decoration">V.</div>
                </div>

                <section class="statistics-grid">

                    <div class="stat-card">
                        <div class="stat-icon">▤</div>
                        <span>محصولات</span>
                        <strong><?= $productsCount ?></strong>
                        <small>محصولات ثبت‌شده</small>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">◇</div>
                        <span>خدمات</span>
                        <strong><?= $servicesCount ?></strong>
                        <small>خدمات ثبت‌شده</small>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">◈</div>
                        <span>ویژگی‌ها</span>
                        <strong><?= $featuresCount ?></strong>
                        <small>ویژگی‌های ثبت‌شده</small>
                    </div>

                </section>

                <section class="website-panel">

                    <div class="website-panel-heading">
                        <div>
                            <span class="section-eyebrow">WEBSITE INFORMATION</span>
                            <h3>اطلاعات وب‌سایت</h3>
                        </div>

                        <span class="website-status">
                            <span></span>
                            آماده نمایش
                        </span>
                    </div>

                    <div class="website-details">

                        <div>
                            <span>نام وب‌سایت</span>
                            <strong><?= dashboardEscape($siteName) ?></strong>
                        </div>

                        <div>
                            <span>زبان وب‌سایت</span>
                            <strong>فارسی</strong>
                        </div>

                        <div>
                            <span>جهت نمایش</span>
                            <strong>
                                <?= ($settings['direction'] ?? 'rtl') === 'ltr' ? 'چپ‌چین (LTR)' : 'راست‌چین (RTL)' ?>
                            </strong>
                        </div>

                    </div>

                </section>

                <div class="quick-access-heading">
                    <div>
                        <span class="section-eyebrow">QUICK ACCESS</span>
                        <h3>دسترسی سریع</h3>
                    </div>
                </div>

                <section class="quick-access-grid">

                    <a href="dashboard.php?page=settings" data-page-link="settings" class="quick-access-card">
                        <span class="quick-access-icon">⚙</span>
                        <strong>تنظیمات ظاهری</strong>
                        <small>شخصی‌سازی ظاهر وب‌سایت</small>
                        <span class="quick-access-arrow">←</span>
                    </a>

                    <a href="dashboard.php?page=products" data-page-link="products" class="quick-access-card">
                        <span class="quick-access-icon">▧</span>
                        <strong>مدیریت محصولات</strong>
                        <small>افزودن و ویرایش محصولات</small>
                        <span class="quick-access-arrow">←</span>
                    </a>

                    <a href="dashboard.php?page=hero" data-page-link="hero" class="quick-access-card">
                        <span class="quick-access-icon">▤</span>
                        <strong>صفحه اصلی</strong>
                        <small>تغییر عنوان و تصویر اصلی</small>
                        <span class="quick-access-arrow">←</span>
                    </a>

                    <a href="dashboard.php?page=contact" data-page-link="contact" class="quick-access-card">
                        <span class="quick-access-icon">⌖</span>
                        <strong>اطلاعات تماس</strong>
                        <small>ویرایش راه‌های ارتباطی</small>
                        <span class="quick-access-arrow">←</span>
                    </a>

                </section>

            </section>

            <?php

            dashboardSectionForm(
                'hero',
                'مدیریت صفحه اصلی',
                [
                    'title' => ['label' => 'عنوان اصلی', 'type' => 'text'],
                    'subtitle' => ['label' => 'توضیحات اصلی', 'type' => 'textarea'],
                    'image' => ['label' => 'تصویر اصلی', 'type' => 'file']
                ],
                $hero,
                $csrf
            );

            dashboardSectionForm(
                'seller',
                'اطلاعات فروشنده و معرفی کسب‌وکار',
                [
                    'name' => ['label' => 'نام فروشنده یا برند', 'type' => 'text'],
                    'job_title' => ['label' => 'عنوان یا زمینه فعالیت', 'type' => 'text'],
                    'description' => ['label' => 'درباره کسب‌وکار', 'type' => 'textarea'],
                    'image' => ['label' => 'تصویر فروشنده یا برند', 'type' => 'file']
                ],
                $seller,
                $csrf
            );

            dashboardCollection(
                'products',
                'مدیریت محصولات',
                $products,
                [
                    'title' => ['label' => 'نام محصول', 'type' => 'text'],
                    'category' => ['label' => 'دسته‌بندی', 'type' => 'text'],
                    'description' => ['label' => 'توضیحات محصول', 'type' => 'textarea'],
                    'price' => ['label' => 'قیمت', 'type' => 'text'],
                    'stock' => ['label' => 'وضعیت موجودی', 'type' => 'text'],
                    'image' => ['label' => 'تصویر محصول', 'type' => 'file']
                ],
                $csrf
            );

            dashboardCollection(
                'services',
                'مدیریت خدمات',
                $services,
                [
                    'title' => ['label' => 'عنوان خدمت', 'type' => 'text'],
                    'description' => ['label' => 'توضیحات خدمت', 'type' => 'textarea'],
                    'image' => ['label' => 'تصویر خدمت', 'type' => 'file']
                ],
                $csrf
            );

            dashboardCollection(
                'features',
                'مدیریت ویژگی‌ها و مزیت‌ها',
                $features,
                [
                    'title' => ['label' => 'عنوان ویژگی', 'type' => 'text'],
                    'description' => ['label' => 'توضیحات', 'type' => 'textarea'],
                    'icon' => ['label' => 'آیکون یا نماد', 'type' => 'text']
                ],
                $csrf
            );

            dashboardSectionForm(
                'contact',
                'اطلاعات تماس',
                [
                    'phone' => ['label' => 'شماره تماس', 'type' => 'text'],
                    'email' => ['label' => 'ایمیل', 'type' => 'email'],
                    'address' => ['label' => 'آدرس', 'type' => 'textarea']
                ],
                $contact,
                $csrf
            );

            dashboardSectionForm(
                'social_links',
                'شبکه‌های اجتماعی',
                [
                    'instagram' => ['label' => 'اینستاگرام', 'type' => 'text'],
                    'telegram' => ['label' => 'تلگرام', 'type' => 'text'],
                    'linkedin' => ['label' => 'لینکدین', 'type' => 'text'],
                    'website' => ['label' => 'وب‌سایت', 'type' => 'text']
                ],
                $social,
                $csrf
            );

            dashboardSectionForm(
                'settings',
                'تنظیمات ظاهری وب‌سایت',
                [
                    
                    'direction' => [
                        'label' => 'جهت نمایش',
                        'type' => 'select',
                        'options' => [
                            'rtl' => 'راست‌چین',
                            'ltr' => 'چپ‌چین'
                        ]
                    ],
                    'theme' => [
                        'label' => 'قالب ظاهری',
                        'type' => 'select',
                        'options' => [
                            'classic' => 'کلاسیک',
                            'editorial' => 'ادیتوریال'
                        ]
                    ]
                ],
                $settings,
                $csrf
            );

            ?>

        </div>

        <footer class="dashboard-footer">
            VELVET LANDING
            <span>طراحی شده با ظرافت و سادگی</span>
        </footer>

    </main>

</div>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<script src="admin.js" defer></script>

</body>
</html>
