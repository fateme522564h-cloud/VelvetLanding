
<?php


require_once __DIR__ . '/auth.php';

// جلوگیری از نصب مجدد
if (is_file(INSTALL_LOCK)) {
    header('Location: login.php');
    exit;
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // بررسی توکن امنیتی
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'درخواست نامعتبر است. صفحه را دوباره بارگذاری کنید.';
    } else {

        $name = trim($_POST['name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');

        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // اعتبارسنجی نام
        if ($name === '' || mb_strlen($name) < 3) {
            $errors[] = 'نام و نام خانوادگی را به درستی وارد کنید.';
        }

        // اعتبارسنجی نام کاربری
        if (!preg_match('/^[a-zA-Z0-9_-]{4,50}$/', $username)) {
            $errors[] = 'نام کاربری باید حداقل ۴ کاراکتر و شامل حروف انگلیسی، عدد، خط تیره یا زیرخط باشد.';
        }

        // اعتبارسنجی ایمیل
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'آدرس ایمیل معتبر نیست.';
        }

        // اعتبارسنجی رمز عبور
        if (strlen($password) < 12) {
            $errors[] = 'رمز عبور باید حداقل ۱۲ کاراکتر باشد.';
        }

        if ($password !== $confirmPassword) {
            $errors[] = 'رمز عبور و تکرار آن یکسان نیستند.';
        }

        if (empty($errors)) {

            $guardPath = BASE_PATH . '/install.guard';

            // جلوگیری از نصب هم‌زمان
            $guard = @fopen($guardPath, 'x');

            if ($guard === false) {
                $errors[] = 'فرایند نصب در حال انجام است یا قفل نصب وجود دارد.';
            } else {

                try {

                    // بررسی مجدد وضعیت نصب
                    if (is_file(INSTALL_LOCK)) {
                        $errors[] = 'قالب قبلاً نصب شده است.';
                    } else {

                        $data = defaultSiteData();

                        $data['admin'] = [
                            'name' => $name,
                            'username' => $username,
                            'email' => $email,
                            'password' => password_hash(
                                $password,
                                PASSWORD_DEFAULT
                            )
                        ];

                        if (!saveSiteData($data)) {
                            $errors[] = 'ذخیره اطلاعات با مشکل مواجه شد.';
                        } else {

                            // ایجاد قفل نصب
                            $lock = @fopen(INSTALL_LOCK, 'x');

                            if ($lock === false) {
                                $errors[] = 'ساخت قفل نصب ناموفق بود.';
                            } else {

                                fwrite($lock, 'installed');
                                fclose($lock);

                                session_regenerate_id(true);

                                $success = true;
                            }
                        }
                    }

                } catch (Throwable $e) {

                    error_log('Installation error: ' . $e->getMessage());

                    $errors[] = 'خطایی هنگام نصب رخ داد. دوباره تلاش کنید.';

                } finally {

                    fclose($guard);
                    @unlink($guardPath);
                }
            }
        }
    }
}

$csrfToken = generateCsrfToken();

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>راه‌اندازی اولیه | Velvet Landing</title>

    <link rel="stylesheet" href="fonts.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--site-font, sans-serif);
            background: #F8F5EF;
            color: #30231F;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
        }

        .install-wrapper {
            width: 100%;
            max-width: 510px;
        }

        .brand {
            text-align: center;
            margin-bottom: 32px;
        }

        .brand-logo {
            width: 58px;
            height: 58px;
            background: #30231F;
            color: #F8F5EF;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 17px;
            font-family: Georgia, serif;
            font-size: 30px;
            border-radius: 50%;
        }

        .brand h1 {
            font-family: Georgia, serif;
            font-size: 27px;
            font-weight: 500;
            letter-spacing: 1px;
            direction: ltr;
        }

        .brand p {
            color: #806A59;
            font-size: 13px;
            margin-top: 9px;
        }

        .install-card {
            background: #FFFFFF;
            padding: 38px;
            border: 1px solid #E9E0D5;
            border-radius: 5px;
            box-shadow: 0 15px 50px rgba(48, 35, 31, 0.06);
        }

        .card-heading {
            margin-bottom: 30px;
        }

        .card-heading span {
            color: #A18B76;
            font-size: 11px;
            letter-spacing: 2px;
        }

        .card-heading h2 {
            font-size: 23px;
            margin-top: 12px;
            font-weight: 600;
        }

        .card-heading p {
            color: #887D72;
            font-size: 13px;
            margin-top: 9px;
            line-height: 2;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            height: 49px;
            padding: 0 14px;
            border: 1px solid #E8DFD2;
            border-radius: 3px;
            outline: none;
            background: #FDFCFA;
            color: #30231F;
            font: inherit;
            font-size: 13px;
            transition: 0.25s;
        }

        .form-group input:focus {
            border-color: #806A59;
            background: #FFFFFF;
        }

        .form-group input::placeholder {
            color: #B5A89A;
        }

        .submit-btn {
            width: 100%;
            height: 52px;
            background: #30231F;
            color: #FFFFFF;
            border: none;
            border-radius: 3px;
            font: inherit;
            font-size: 14px;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
        }

        .submit-btn:hover {
            background: #59463A;
        }

        .message {
            padding: 13px 15px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 2;
            border-radius: 3px;
        }

        .error {
            background: #F9EEEE;
            color: #943E3E;
            border: 1px solid #EEDADA;
        }

        .success {
            background: #EEF5EE;
            color: #3F7046;
            border: 1px solid #D8E8D8;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            color: #A18F80;
            font-size: 11px;
        }

        @media(max-width: 500px) {
            .install-card {
                padding: 27px 21px;
            }

            .brand h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<div class="install-wrapper">

    <div class="brand">
        <div class="brand-logo">V</div>

        <h1>VELVET LANDING</h1>

        <p>قالب اختصاصی معرفی و برند شخصی</p>
    </div>

    <div class="install-card">

        <div class="card-heading">

            <span>INITIAL SETUP</span>

            <h2>راه‌اندازی وب‌سایت</h2>

            <p>
                برای شروع، حساب مدیریت وب‌سایت خود را ایجاد کنید.
                این اطلاعات برای ورود و مدیریت سایت استفاده خواهند شد.
            </p>

        </div>

        <?php if (!empty($errors)): ?>

            <div class="message error">

                <?php foreach ($errors as $error): ?>

                    <div><?= e($error) ?></div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <?php if ($success): ?>

            <div class="message success">

                حساب مدیریت با موفقیت ایجاد شد.
                اکنون می‌توانید وارد پنل مدیریت شوید.

            </div>

            <a href="login.php"
               style="display:block;text-align:center;background:#30231F;color:white;padding:15px;text-decoration:none;margin-top:20px;">

                ورود به پنل مدیریت

            </a>

        <?php else: ?>

            <form method="POST" action="install.php">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e($csrfToken) ?>"
                >

                <div class="form-group">

                    <label>نام و نام خانوادگی</label>

                    <input
                        type="text"
                        name="name"
                        placeholder="نام کامل شما"
                        value="<?= e($_POST['name'] ?? '') ?>"
                        maxlength="150"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>نام کاربری</label>

                    <input
                        type="text"
                        name="username"
                        placeholder="مثلاً velvet_admin"
                        value="<?= e($_POST['username'] ?? '') ?>"
                        minlength="4"
                        maxlength="50"
                        autocomplete="username"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>آدرس ایمیل</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="example@email.com"
                        value="<?= e($_POST['email'] ?? '') ?>"
                        maxlength="254"
                        autocomplete="email"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>رمز عبور</label>

                    <input
                        type="password"
                        name="password"
                        placeholder="حداقل ۱۲ کاراکتر"
                        minlength="12"
                        autocomplete="new-password"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>تکرار رمز عبور</label>

                    <input
                        type="password"
                        name="confirm_password"
                        placeholder="رمز عبور را دوباره وارد کنید"
                        minlength="12"
                        autocomplete="new-password"
                        required
                    >

                </div>

                <button type="submit" class="submit-btn">

                    ایجاد حساب مدیریت

                </button>

            </form>

        <?php endif; ?>

    </div>

    <div class="footer">
        VELVET LANDING · ELEGANCE IN EVERY DETAIL
    </div>

</div>

</body>
</html>
