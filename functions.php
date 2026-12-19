
<?php



require_once __DIR__ . '/config.php';

/**
 * اطلاعات پیش فرض سایت
 */
function defaultSiteData(): array
{
    return [
        'admin' => [
            'username' => '',
            'password' => ''
        ],

        'profile' => [
            'name' => '',
            'job_title' => '',
            'description' => '',
            'image' => ''
        ],

        'hero' => [
            'title' => '',
            'subtitle' => '',
            'button_text' => 'مشاهده نمونه کارها',
            'button_link' => '#portfolio',
            'image' => ''
        ],

        'settings' => [
            'site_name' => SITE_NAME,
            'direction' => 'rtl',
            'theme' => 'classic'
        ],

        'services' => [],

        'portfolio' => [],

        'testimonials' => [],

        'social_links' => [
            'instagram' => '',
            'telegram' => '',
            'linkedin' => '',
            'website' => ''
        ],

        'contact' => [
            'phone' => '',
            'email' => '',
            'address' => ''
        ]
    ];
}

/**
 * خواندن اطلاعات سایت
 */
function loadSiteData(): array
{
    if (!is_file(DATA_FILE)) {
        return defaultSiteData();
    }

    $content = file_get_contents(DATA_FILE);

    if ($content === false || $content === '') {
        return defaultSiteData();
    }

    try {
        $data = json_decode(
            $content,
            true,
            512,
            JSON_THROW_ON_ERROR
        );
    } catch (JsonException $e) {
        error_log('JSON read error: ' . $e->getMessage());
        return defaultSiteData();
    }

    if (!is_array($data)) {
        return defaultSiteData();
    }

    return array_replace_recursive(
        defaultSiteData(),
        $data
    );
}

/**
 * ذخیره اطلاعات سایت
 */
function saveSiteData(array $data): bool
{
    $json = json_encode(
        $data,
        JSON_PRETTY_PRINT |
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES |
        JSON_THROW_ON_ERROR
    );

    $tempFile = DATA_FILE . '.tmp';

    if (file_put_contents($tempFile, $json, LOCK_EX) === false) {
        return false;
    }

    if (!rename($tempFile, DATA_FILE)) {
        @unlink($tempFile);
        return false;
    }

    return true;
}

/**
 * پاکسازی خروجی HTML
 */
function e(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}
