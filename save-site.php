
<?php

require_once __DIR__ . '/auth.php';

requireLogin();

/*
|--------------------------------------------------------------------------
| توابع کمکی
|--------------------------------------------------------------------------
*/

function redirectDashboard(string $query): never
{
    header('Location: dashboard.php?' . $query);
    exit;
}

function cleanValue(mixed $value): string
{
    if (!is_scalar($value)) {
        return '';
    }

    return trim((string)$value);
}

/*
|--------------------------------------------------------------------------
| فیلدهای مجاز هر بخش
|--------------------------------------------------------------------------
*/

function getAllowedFields(string $section): array
{
    $fields = [

        'hero' => [
            'title',
            'subtitle',
            'button_text',
            'button_link',
            'image'
        ],

        'seller' => [
            'name',
            'job_title',
            'description',
            'image',
            'phone',
            'email',
            'address'
        ],

        'contact' => [
            'phone',
            'email',
            'address'
        ],

        'settings' => [
            'site_name',
            'direction',
            'theme'
        ],

        'social_links' => [
            'instagram',
            'telegram',
            'linkedin',
            'website'
        ]
    ];

    return $fields[$section] ?? [];
}

/*
|--------------------------------------------------------------------------
| آپلود تصویر
|--------------------------------------------------------------------------
*/

function uploadImage(string $fieldName): ?string
{
    if (!isset($_FILES[$fieldName])) {
        return null;
    }

    $file = $_FILES[$fieldName];

    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('آپلود تصویر با خطا مواجه شد.');
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('فایل آپلودشده معتبر نیست.');
    }

    if ($file['size'] > UPLOAD_MAX_SIZE) {
        throw new RuntimeException('حجم تصویر نباید بیشتر از ۵ مگابایت باشد.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!in_array($mime, ALLOWED_IMAGE_TYPES, true)) {
        throw new RuntimeException('فرمت تصویر مجاز نیست.');
    }

    $imageInfo = getimagesize($file['tmp_name']);

    if ($imageInfo === false) {
        throw new RuntimeException('فایل انتخاب‌شده تصویر معتبر نیست.');
    }

    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $filename = bin2hex(random_bytes(16))
        . '.'
        . $extensions[$mime];

    $destination = BASE_PATH . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('ذخیره تصویر انجام نشد.');
    }

    return $filename;
}

/*
|--------------------------------------------------------------------------
| ذخیره یک بخش
|--------------------------------------------------------------------------
*/

function saveSection(array &$data, string $section): void
{
    $allowedFields = getAllowedFields($section);

    if (empty($allowedFields)) {
        throw new RuntimeException('بخش انتخاب‌شده معتبر نیست.');
    }

    if (!isset($data[$section]) || !is_array($data[$section])) {
        $data[$section] = [];
    }

    foreach ($allowedFields as $field) {

        if ($field === 'image') {

            $uploadedImage = uploadImage('image');

            if ($uploadedImage !== null) {
                $data[$section]['image'] = $uploadedImage;
            }

            continue;
        }

        if (array_key_exists($field, $_POST)) {
            $data[$section][$field] = cleanValue($_POST[$field]);
        }
    }

    if ($section === 'settings') {

        $data['settings']['direction'] =
            ($data['settings']['direction'] ?? 'rtl') === 'ltr'
                ? 'ltr'
                : 'rtl';

        $allowedThemes = ['classic', 'editorial'];

        if (!in_array($data['settings']['theme'] ?? '', $allowedThemes, true)) {
            $data['settings']['theme'] = 'classic';
        }
    }
}

/*
|--------------------------------------------------------------------------
| فیلدهای مجاز مجموعه‌ها
|--------------------------------------------------------------------------
*/

function getCollectionFields(string $collection): array
{
    $fields = [

        'products' => [
            'title',
            'category',
            'description',
            'price',
            'stock',
            'image'
        ],

        'services' => [
            'title',
            'description',
            'image'
        ],

        'features' => [
            'title',
            'description',
            'icon'
        ],

        'testimonials' => [
            'name',
            'job',
            'message',
            'image'
        ]
    ];

    return $fields[$collection] ?? [];
}

/*
|--------------------------------------------------------------------------
| افزودن یا ویرایش آیتم
|--------------------------------------------------------------------------
*/

function saveCollectionItem(array &$data, string $collection): void
{
    $allowedFields = getCollectionFields($collection);

    if (empty($allowedFields)) {
        throw new RuntimeException('مجموعه انتخاب‌شده معتبر نیست.');
    }

    if (!isset($data[$collection]) || !is_array($data[$collection])) {
        $data[$collection] = [];
    }

    $itemId = cleanValue($_POST['item_id'] ?? '');

    $item = [];

    foreach ($allowedFields as $field) {

        if ($field === 'image') {

            $uploadedImage = uploadImage('image');

            if ($uploadedImage !== null) {
                $item['image'] = $uploadedImage;
            } elseif (isset($_POST['image'])) {
                $item['image'] = cleanValue($_POST['image']);
            }

            continue;
        }

        if (array_key_exists($field, $_POST)) {
            $item[$field] = cleanValue($_POST[$field]);
        }
    }

    if ($collection === 'testimonials') {

        if (empty($item['name'])) {
            throw new RuntimeException('نام مشتری را وارد کن.');
        }

        if (empty($item['message'])) {
            throw new RuntimeException('متن نظر مشتری نمی‌تواند خالی باشد.');
        }

    } else {

        if (empty($item['title'])) {
            throw new RuntimeException('عنوان این مورد نمی‌تواند خالی باشد.');
        }
    }

    /*
    | ویرایش آیتم قبلی
    */

    if ($itemId !== '') {

        $found = false;

        foreach ($data[$collection] as $index => $existingItem) {

            if (
                !is_array($existingItem) ||
                ($existingItem['id'] ?? '') !== $itemId
            ) {
                continue;
            }

            // حفظ تصویر قبلی در صورت آپلود نشدن تصویر جدید
            if (
                empty($item['image']) &&
                !empty($existingItem['image'])
            ) {
                $item['image'] = $existingItem['image'];
            }

            $item['id'] = $itemId;

            $data[$collection][$index] = array_merge(
                $existingItem,
                $item
            );

            $found = true;

            break;
        }

        if (!$found) {
            throw new RuntimeException('موردی که قصد ویرایش آن را داری پیدا نشد.');
        }

    } else {

        /*
        | افزودن آیتم جدید
        */

        $item['id'] = bin2hex(random_bytes(8));

        $data[$collection][] = $item;
    }
}

/*
|--------------------------------------------------------------------------
| حذف آیتم
|--------------------------------------------------------------------------
*/

function deleteCollectionItem(array &$data, string $collection): void
{
    if (empty(getCollectionFields($collection))) {
        throw new RuntimeException('مجموعه انتخاب‌شده معتبر نیست.');
    }

    $itemId = cleanValue($_POST['item_id'] ?? '');

    if ($itemId === '') {
        throw new RuntimeException('شناسه مورد برای حذف مشخص نشده است.');
    }

    if (!isset($data[$collection]) || !is_array($data[$collection])) {
        throw new RuntimeException('مجموعه موردنظر پیدا نشد.');
    }

    $originalCount = count($data[$collection]);

    $data[$collection] = array_values(array_filter(
        $data[$collection],
        function ($item) use ($itemId) {
            return !is_array($item) ||
                ($item['id'] ?? '') !== $itemId;
        }
    ));

    if (count($data[$collection]) === $originalCount) {
        throw new RuntimeException('مورد موردنظر پیدا نشد.');
    }
}

/*
|--------------------------------------------------------------------------
| پردازش درخواست
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectDashboard('error=invalid_request');
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    redirectDashboard('error=csrf');
}

try {

    $data = loadSiteData();

    $action = cleanValue($_POST['action'] ?? '');

    switch ($action) {

        case 'save_section':

            $section = cleanValue($_POST['section'] ?? '');

            saveSection($data, $section);

            break;

        case 'save_item':

            $collection = cleanValue($_POST['collection'] ?? '');

            saveCollectionItem($data, $collection);

            break;

        case 'delete_item':

            $collection = cleanValue($_POST['collection'] ?? '');

            deleteCollectionItem($data, $collection);

            break;

        default:

            throw new RuntimeException('عملیات درخواستی معتبر نیست.');
    }

    /*
    | ذخیره اطلاعات در فایل JSON
    */

    if (!saveSiteData($data)) {
        throw new RuntimeException(
            'ذخیره اطلاعات انجام نشد. دسترسی نوشتن فایل data.json را بررسی کن.'
        );
    }

    redirectDashboard('saved=1');

} catch (Throwable $e) {

    error_log('Save site error: ' . $e->getMessage());

    $_SESSION['dashboard_error'] = $e->getMessage();

    redirectDashboard('error=1');
}
