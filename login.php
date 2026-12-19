
<?php



require_once __DIR__ . '/auth.php';

if (isset($_GET['force_login'])) {
    logoutAdmin();
}

// اگر قالب نصب نشده باشد
if (!is_file(INSTALL_LOCK)) {
    header('Location: install.php');
    exit;
}

// اگر مدیر قبلاً وارد شده باشد
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];

$maxAttempts = 5;
$lockoutTime = 15 * 60;

// بررسی محدودیت تلاش‌های ورود
$attempts = $_SESSION['login_attempts'] ?? [
    'count' => 0,
    'time' => time()
];

if (!is_array($attempts)) {
    $attempts = [
        'count' => 0,
        'time' => time()
    ];
}

// ریست محدودیت پس از ۱۵ دقیقه
if (time() - $attempts['time'] >= $lockoutTime) {
    $attempts = [
        'count' => 0,
        'time' => time()
    ];
}

$_SESSION['login_attempts'] = $attempts;

$remainingTime = max(
    0,
    $lockoutTime - (time() - $attempts['time'])
);

$isLocked = $attempts['count'] >= $maxAttempts
    && $remainingTime > 0;

// پردازش فرم ورود
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $errors[] = 'درخواست نامعتبر است. صفحه را دوباره بارگذاری کنید.';

    } elseif ($isLocked) {

        $errors[] = 'تعداد تلاش‌های مجاز به پایان رسیده است. کمی بعد دوباره تلاش کنید.';

    } else {

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $data = loadSiteData();

        $admin = $data['admin'] ?? [];

        $validUsername = isset($admin['username'])
            && hash_equals(
                (string) $admin['username'],
                $username
            );

        $validPassword = isset($admin['password'])
            && password_verify(
                $password,
                (string) $admin['password']
            );

        if ($validUsername && $validPassword) {

            // ایجاد نشست جدید پس از ورود موفق
            session_regenerate_id(true);

            $_SESSION['admin_logged_in'] = true;

            unset($_SESSION['login_attempts']);

            // ایجاد توکن امنیتی جدید
            $_SESSION['csrf_token'] = bin2hex(
                random_bytes(32)
            );

            header('Location: dashboard.php');
            exit;

        } else {

            // ثبت تلاش ناموفق
            $attempts['count']++;

            $_SESSION['login_attempts'] = $attempts;

            $errors[] = 'نام کاربری یا رمز عبور صحیح نیست.';

        }
    }
}

$csrfToken = generateCsrfToken();

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#F8F5EF">

    <title>ورود مدیریت | Velvet Landing</title>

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
            padding: 30px 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 460px;
        }

        .brand {
            text-align: center;
            margin-bottom: 35px;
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
            border-radius: 50%;
            font-family: Georgia, serif;
            font-size: 30px;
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

        .login-card {
            background: #FFFFFF;
            padding: 40px;
            border: 1px solid #E9E0D5;
            border-radius: 5px;
            box-shadow: 0 15px 50px rgba(48, 35, 31, 0.06);
        }

        .card-heading {
            margin-bottom: 30px;
        }

        .card-heading span {
            font-size: 11px;
            color: #A18B76;
            letter-spacing: 2px;
        }

        .card-heading h2 {
            font-size: 24px;
            font-weight: 600;
            margin-top: 12px;
        }

        .card-heading p {
            font-size: 13px;
            color: #887D72;
            margin-top: 10px;
            line-height: 2;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .form-group input {
            width: 100%;
            height: 50px;
            padding: 0 14px;
            background: #FDFCFA;
            border: 1px solid #E8DFD2;
            border-radius: 3px;
            outline: none;
            color: #30231F;
            font-family: inherit;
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

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-left: 75px;
        }

        .show-password {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #806A59;
            font-family: inherit;
            font-size: 11px;
            cursor: pointer;
        }

        .submit-btn {
            width: 100%;
            height: 52px;
            background: #30231F;
            color: #FFFFFF;
            border: none;
            border-radius: 3px;
            font-family: inherit;
            font-size: 14px;
            cursor: pointer;
            margin-top: 8px;
            transition: 0.3s;
        }

        .submit-btn:hover {
            background: #59463A;
        }

        .message {
            padding: 13px 15px;
            margin-bottom: 22px;
            font-size: 13px;
            line-height: 2;
            border-radius: 3px;
        }

        .error {
            background: #F9EEEE;
            color: #943E3E;
            border: 1px solid #EEDADA;
        }

        .footer {
            text-align: center;
            margin-top: 28px;
            color: #A18F80;
            font-size: 11px;
        }

        @media(max-width: 500px) {

            .login-card {
                padding: 28px 22px;
            }

            .brand h1 {
                font-size: 24px;
            }

        }

    </style>

</head>

<body>

<div class="login-wrapper">

    <div class="brand">

        <div class="brand-logo">V</div>

        <h1>VELVET LANDING</h1>

        <p>مدیریت اختصاصی وب‌سایت شما</p>

    </div>

    <div class="login-card">

        <div class="card-heading">

            <span>ADMINISTRATION</span>

            <h2>خوش آمدید</h2>

            <p>
                برای ورود به بخش مدیریت، اطلاعات حساب خود را وارد کنید.
            </p>

        </div>

        <?php if (!empty($errors)): ?>

            <div class="message error">

                <?php foreach ($errors as $error): ?>

                    <div><?= e($error) ?></div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <form method="POST" action="login.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e($csrfToken) ?>"
            >

            <div class="form-group">

                <label>نام کاربری</label>

                <input
                    type="text"
                    name="username"
                    placeholder="نام کاربری خود را وارد کنید"
                    autocomplete="username"
                    maxlength="50"
                    required
                >

            </div>

            <div class="form-group">

                <label>رمز عبور</label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="رمز عبور خود را وارد کنید"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="show-password"
                        id="togglePassword"
                    >
                        نمایش
                    </button>

                </div>

            </div>

            <button type="submit" class="submit-btn">

                ورود به پنل مدیریت

            </button>

        </form>

    </div>

    <div class="footer">

        VELVET LANDING · ELEGANCE IN EVERY DETAIL

    </div>

</div>

<script>

    const passwordInput = document.getElementById('password');

    const toggleButton = document.getElementById('togglePassword');

    toggleButton.addEventListener('click', function () {

        const isHidden = passwordInput.type === 'password';

        passwordInput.type = isHidden ? 'text' : 'password';

        toggleButton.textContent = isHidden ? 'مخفی کردن' : 'نمایش';

    });

</script>

</body>
</html>
