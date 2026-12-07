<?php
session_start();
require_once "db.php";

if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["user_type"] !== "student"
) {
    header("Location: login.php");
    exit;
}

// جلب بيانات الطالب مع اسم القسم من جدول departments
$stmt = $conn->prepare(
    "SELECT
        u.full_name,
        u.username,
        u.study_year,
        COALESCE(d.department_name, u.department) AS department_name
     FROM users u
     LEFT JOIN departments d ON u.department_id = d.id
     WHERE u.id = ? AND u.user_type = 'student'"
);
$stmt->execute([$_SESSION["user_id"]]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    header("Location: logout.php");
    exit;
}

// حساب عدد الطلبات
$stmt = $conn->prepare(
    "SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) AS completed,
        SUM(CASE WHEN status IN ('Pending', 'Processing') THEN 1 ELSE 0 END) AS in_progress
     FROM service_requests
     WHERE user_id = ?"
);
$stmt->execute([$_SESSION["user_id"]]);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

$year_names = [
    "الأولى" => "الفرقة الأولى",
    "الثانية" => "الفرقة الثانية",
    "الثالثة" => "الفرقة الثالثة",
    "الرابعة" => "الفرقة الرابعة"
];

$department_names = [
    "General" => "قسم عام",
    "Bio" => "Bio",
    "Cyber Security" => "Cyber Security",
    "Information Technology" => "Information Technology",
    "Information System" => "Information System",
    "Computer Science" => "Computer Science"
];

$department = $student["department_name"] ?? "";
$department = $department_names[$department] ?? $department;
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>لوحة تحكم الطالب | UniServices</title>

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
        }

        .header {
            background: #12365a;
            color: white;
            padding: 30px;
        }

        .header h2 {
            font-weight: 800;
        }

        .btn-logout {
            background: transparent;
            color: white;
            border: 1px solid #ffffff80;
            padding: 9px 22px;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-logout:hover {
            background: #dc3545;
            color: white;
            border-color: #dc3545;
        }

        .content {
            background: white;
            padding: 30px;
            margin-top: 30px;
            margin-bottom: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 25px #12345a15;
        }

        .info-card {
            background: #f8fafc;
            border: 1px solid #e6edf4;
            padding: 20px;
            border-radius: 12px;
            height: 100%;
        }

        .info-card p {
            color: #8290a1;
            margin-bottom: 7px;
        }

        .info-card h5 {
            color: #12365a;
            font-weight: 700;
        }

        .stat-card {
            padding: 22px;
            border-radius: 12px;
            color: white;
            height: 100%;
        }

        .stat-card h3 {
            font-size: 30px;
            font-weight: 800;
        }

        .stat-one {
            background: #12365a;
        }

        .stat-two {
            background: #159b98;
        }

        .stat-three {
            background: #d69a32;
        }

        .section-title {
            color: #12365a;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .btn-main {
            background: #12365a;
            color: white;
        }

        .btn-main:hover {
            background: #19aaa3;
            color: white;
        }
    </style>
</head>

<body>

<div class="header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div>
            <h2>UniServices</h2>
            <p class="mb-0">لوحة تحكم الطالب</p>
        </div>

        <a href="logout.php" class="btn-logout">
            تسجيل الخروج
        </a>

    </div>
</div>

<div class="container">

    <div class="content">

        <h3 class="section-title">
            أهلاً وسهلاً،
            <?= htmlspecialchars($student["full_name"]) ?>
        </h3>

        <p class="text-secondary">
            مرحباً بك في نظام الخدمات الطلابية.
            يمكنك متابعة بياناتك وطلباتك من هنا.
        </p>

        <hr class="my-4">

        <h5 class="section-title">بيانات الطالب</h5>

        <div class="row g-3 mb-4">

            <div class="col-md-6">
                <div class="info-card">
                    <p>اسم الطالب</p>
                    <h5><?= htmlspecialchars($student["full_name"]) ?></h5>
                </div>
            </div>

            <div class="col-md-6">
                <div class="info-card">
                    <p>الرقم الجامعي / البريد الإلكتروني</p>
                    <h5><?= htmlspecialchars($student["username"]) ?></h5>
                </div>
            </div>

            <div class="col-md-6">
                <div class="info-card">
                    <p>الفرقة الدراسية</p>
                    <h5>
                        <?= htmlspecialchars(
                            $year_names[$student["study_year"] ?? ""]
                            ?? "غير محدد"
                        ) ?>
                    </h5>
                </div>
            </div>

            <div class="col-md-6">
                <div class="info-card">
                    <p>القسم</p>
                    <h5>
                        <?= htmlspecialchars($department ?: "غير محدد") ?>
                    </h5>
                </div>
            </div>

        </div>

        <hr class="my-4">

        <h5 class="section-title">ملخص طلباتي</h5>

        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="stat-card stat-one">
                    <p>إجمالي الطلبات</p>
                    <h3><?= (int)$stats["total"] ?></h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card stat-two">
                    <p>الطلبات المكتملة</p>
                    <h3><?= (int)$stats["completed"] ?></h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card stat-three">
                    <p>طلبات تحت التنفيذ</p>
                    <h3><?= (int)$stats["in_progress"] ?></h3>
                </div>
            </div>

        </div>

        <hr class="my-4">

        <h5 class="section-title">الخدمات الطلابية</h5>

        <div class="d-flex gap-3 flex-wrap">

            <a href="submit_request.php"
               class="btn btn-main px-4 py-2">
                تقديم طلب خدمة جديدة
            </a>

            <a href="my_requests.php"
               class="btn btn-success px-4 py-2">
                متابعة طلباتي
            </a>

        </div>

    </div>

</div>

</body>
</html>