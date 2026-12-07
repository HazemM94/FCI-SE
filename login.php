<?php
session_start();
require_once "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $user_type = $_POST["user_type"] ?? "";

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE username = ? AND user_type = ?"
    );

    $stmt->execute([$username, $user_type]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["full_name"] = $user["full_name"];
        $_SESSION["user_type"] = $user["user_type"];

        if ($user_type === "student") {
            header("Location: student_dashboard.php");
            exit;
        }

        if ($user_type === "employee") {
            header("Location: employee_dashboard.php");
            exit;
        }

        if ($user_type === "admin") {
            header("Location: admin_dashboard.php");
            exit;
        }

        $error = "تم تسجيل الدخول، لكن لوحة التحكم لهذا النوع لم تُنشأ بعد.";

    } else {
        $error = "بيانات الدخول أو نوع الحساب غير صحيح.";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول | UniServices</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Cairo', sans-serif; }

        body {
            background: #f3f7fb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-card {
            background: white;
            width: 100%;
            max-width: 470px;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 10px 40px #12345a15;
        }

        h2 {
            color: #12365a;
            font-weight: 800;
            text-align: center;
        }

        .subtitle {
            color: #8290a1;
            text-align: center;
            margin: 12px 0 30px;
        }

        .form-label {
            font-weight: 700;
            color: #29445f;
        }

        .form-control, .form-select {
            padding: 13px;
            border-radius: 9px;
        }

        .login-btn {
            background: #12365a;
            color: white;
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 9px;
            font-weight: 700;
        }

        .login-btn:hover {
            background: #19aaa3;
        }

        .back-link {
            display: block;
            text-align: center;
            color: #159b98;
            text-decoration: none;
            margin-top: 22px;
        }
    </style>
</head>

<body>

<div class="login-card">

    <h2>UniServices</h2>
    <p class="subtitle">سجّل دخولك للوصول إلى الخدمات الجامعية</p>

    <?php if ($error !== ""): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">نوع الحساب</label>
            <select name="user_type" class="form-select" required>
                <option value="">اختر نوع الحساب</option>
                <option value="student">طالب</option>
                <option value="employee">موظف شؤون الطلاب</option>
                <option value="doctor">عضو هيئة تدريس</option>
                <option value="assistant">معيد</option>
                <option value="admin">مدير النظام</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">الرقم الجامعي أو اسم المستخدم</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">كلمة المرور</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="login-btn">
            تسجيل الدخول
        </button>

    </form>

    <a href="register.php" class="back-link">
        إنشاء حساب جديد
    </a>

    <a href="index.php" class="back-link">
        العودة للصفحة الرئيسية
    </a>

</div>

</body>
</html>