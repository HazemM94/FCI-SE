<?php
require_once "db.php";

$message = "";

// جلب الأقسام من قاعدة البيانات
$departments_stmt = $conn->query(
    "SELECT id, department_name
     FROM departments
     ORDER BY department_name ASC"
);

$departments = $departments_stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    // التسجيل العام للطلاب فقط
    $user_type = "student";

    $study_year = $_POST["study_year"] ?? "";

    $department_id = filter_var(
        $_POST["department_id"] ?? "",
        FILTER_VALIDATE_INT
    );

    $allowed_years = [
        "الأولى",
        "الثانية",
        "الثالثة",
        "الرابعة"
    ];

    if (
        $full_name === "" ||
        $username === "" ||
        $password === "" ||
        !in_array($study_year, $allowed_years, true) ||
        !$department_id ||
        $department_id < 1
    ) {
        $message = "من فضلك املأ جميع البيانات بشكل صحيح.";

    } elseif (strlen($password) < 8) {

        $message = "كلمة المرور يجب ألا تقل عن 8 أحرف.";

    } else {

        try {

            // التأكد أن القسم موجود بالفعل
            $department_check = $conn->prepare(
                "SELECT id FROM departments WHERE id = ?"
            );

            $department_check->execute([$department_id]);

            if (!$department_check->fetch()) {

                $message = "القسم المختار غير موجود.";

            } else {

                // التأكد من عدم تكرار اسم المستخدم
                $check = $conn->prepare(
                    "SELECT id FROM users WHERE username = ?"
                );

                $check->execute([$username]);

                if ($check->fetch()) {

                    $message = "اسم المستخدم مستخدم بالفعل.";

                } else {

                    $hashed_password = password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );

                    // حفظ الطالب وربطه بالقسم باستخدام department_id
                    $stmt = $conn->prepare(
                        "INSERT INTO users
                        (
                            full_name,
                            username,
                            password,
                            user_type,
                            study_year,
                            department_id,
                            department
                        )
                        VALUES (?, ?, ?, ?, ?, ?, NULL)"
                    );

                    $stmt->execute([
                        $full_name,
                        $username,
                        $hashed_password,
                        $user_type,
                        $study_year,
                        $department_id
                    ]);

                    $message = "تم إنشاء الحساب بنجاح!";
                }
            }

        } catch (PDOException $e) {

            $message = "حدث خطأ أثناء إنشاء الحساب.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>إنشاء حساب | UniServices</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap"
          rel="stylesheet">

    <style>

        * {
            font-family: 'Cairo', sans-serif;
        }

        body {
            background: #f3f7fb;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        .register-card {
            background: white;
            width: 100%;
            max-width: 500px;
            padding: 35px;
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
            margin: 12px 0 25px;
        }

        .form-label {
            font-weight: 700;
            color: #29445f;
        }

        .form-control,
        .form-select {
            padding: 12px;
            border-radius: 9px;
        }

        .btn-main {
            background: #12365a;
            color: white;
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 9px;
            font-weight: 700;
        }

        .btn-main:hover {
            background: #19aaa3;
            color: white;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #159b98;
            text-decoration: none;
        }

    </style>

</head>

<body>

<div class="register-card">

    <h2>UniServices</h2>

    <p class="subtitle">إنشاء حساب طالب جديد</p>

    <?php if ($message !== ""): ?>

        <div class="alert alert-info">
            <?= htmlspecialchars($message) ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">

            <label class="form-label">الاسم بالكامل</label>

            <input type="text"
                   name="full_name"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

            <label class="form-label">
                البريد الإلكتروني أو الرقم الجامعي
            </label>

            <input type="text"
                   name="username"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

            <label class="form-label">كلمة المرور</label>

            <input type="password"
                   name="password"
                   class="form-control"
                   minlength="8"
                   required>

        </div>

        <div class="mb-3">

            <label class="form-label">الفرقة الدراسية</label>

            <select name="study_year"
                    class="form-select"
                    required>

                <option value="">اختر الفرقة</option>

                <option value="الأولى">الفرقة الأولى</option>

                <option value="الثانية">الفرقة الثانية</option>

                <option value="الثالثة">الفرقة الثالثة</option>

                <option value="الرابعة">الفرقة الرابعة</option>

            </select>

        </div>

        <div class="mb-3">

            <label class="form-label">القسم</label>

            <select name="department_id"
                    class="form-select"
                    required>

                <option value="">اختر القسم</option>

                <?php foreach ($departments as $department): ?>

                    <option value="<?= (int)$department["id"] ?>">

                        <?= htmlspecialchars(
                            $department["department_name"]
                        ) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <button type="submit" class="btn-main">
            إنشاء الحساب
        </button>

    </form>

    <a href="login.php" class="back-link">
        العودة لتسجيل الدخول
    </a>

</div>

</body>
</html>