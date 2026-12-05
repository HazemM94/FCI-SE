<?php
session_start();
require_once "db.php";

if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["user_type"]) ||
    $_SESSION["user_type"] !== "admin"
) {
    header("Location: login.php");
    exit;
}

$error = "";
$success = "";

$allowed_types = ["employee", "doctor", "assistant"];

$type_names = [
    "employee" => "موظف شؤون الطلاب",
    "doctor" => "عضو هيئة تدريس",
    "assistant" => "معيد"
];

$status_message = "";

// معالجة العمليات
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";

    try {

        // إنشاء حساب جديد
        if ($action === "create_account") {

            $full_name = trim($_POST["full_name"] ?? "");
            $username = trim($_POST["username"] ?? "");
            $password = $_POST["password"] ?? "";
            $user_type = $_POST["user_type"] ?? "";

            if (
                $full_name === "" ||
                $username === "" ||
                $password === "" ||
                !in_array($user_type, $allowed_types, true)
            ) {
                $error = "من فضلك املأ جميع البيانات بشكل صحيح.";

            } elseif (strlen($password) < 8) {
                $error = "كلمة المرور يجب ألا تقل عن 8 أحرف.";

            } else {

                $check = $conn->prepare(
                    "SELECT id FROM users WHERE username = ?"
                );
                $check->execute([$username]);

                if ($check->fetch()) {
                    $error = "اسم المستخدم مستخدم بالفعل.";

                } else {

                    $hashed_password = password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );

                    $stmt = $conn->prepare(
                        "INSERT INTO users
                        (full_name, username, password, user_type, study_year, department)
                        VALUES (?, ?, ?, ?, NULL, NULL)"
                    );

                    $stmt->execute([
                        $full_name,
                        $username,
                        $hashed_password,
                        $user_type
                    ]);

                    $success = "تم إنشاء الحساب بنجاح!";
                }
            }
        }

        // إضافة قسم جديد
        elseif ($action === "add_department") {

            $department_name = trim(
                $_POST["department_name"] ?? ""
            );

            if ($department_name === "") {
                $error = "من فضلك أدخل اسم القسم.";

            } else {

                $check = $conn->prepare(
                    "SELECT id FROM departments WHERE department_name = ?"
                );
                $check->execute([$department_name]);

                if ($check->fetch()) {
                    $error = "هذا القسم موجود بالفعل.";

                } else {

                    $stmt = $conn->prepare(
                        "INSERT INTO departments (department_name)
                         VALUES (?)"
                    );

                    $stmt->execute([$department_name]);

                    $success = "تمت إضافة القسم بنجاح.";
                }
            }
        }

        // إضافة خدمة جديدة
        elseif ($action === "add_service") {

            $service_name = trim($_POST["service_name"] ?? "");
            $description = trim($_POST["description"] ?? "");

            if ($service_name === "") {
                $error = "من فضلك أدخل اسم الخدمة.";

            } else {

                $check = $conn->prepare(
                    "SELECT id FROM services WHERE service_name = ?"
                );
                $check->execute([$service_name]);

                if ($check->fetch()) {
                    $error = "هذه الخدمة موجودة بالفعل.";

                } else {

                    $stmt = $conn->prepare(
                        "INSERT INTO services
                        (service_name, description, is_active)
                        VALUES (?, ?, 1)"
                    );

                    $stmt->execute([
                        $service_name,
                        $description !== "" ? $description : null
                    ]);

                    $success = "تمت إضافة الخدمة بنجاح.";
                }
            }
        }

        // تشغيل أو إيقاف خدمة
        elseif ($action === "toggle_service") {

            $service_id = filter_var(
                $_POST["service_id"] ?? "",
                FILTER_VALIDATE_INT
            );

            if (!$service_id || $service_id < 1) {
                $error = "رقم الخدمة غير صحيح.";

            } else {

                $stmt = $conn->prepare(
                    "UPDATE services
                     SET is_active = CASE
                         WHEN is_active = 1 THEN 0
                         ELSE 1
                     END
                     WHERE id = ?"
                );

                $stmt->execute([$service_id]);

                if ($stmt->rowCount() > 0) {
                    $success = "تم تحديث حالة الخدمة بنجاح.";
                } else {
                    $error = "لم يتم العثور على الخدمة.";
                }
            }
        }

        else {
            $error = "العملية المطلوبة غير صحيحة.";
        }

    } catch (PDOException $e) {
        $error = "حدث خطأ أثناء تنفيذ العملية. حاول مرة أخرى.";
    }
}

// إحصائيات النظام
$stats_query = $conn->query("
    SELECT
        (SELECT COUNT(*) FROM users WHERE user_type = 'student') AS students,
        (SELECT COUNT(*) FROM users WHERE user_type = 'employee') AS employees,
        (SELECT COUNT(*) FROM users WHERE user_type = 'doctor') AS doctors,
        (SELECT COUNT(*) FROM users WHERE user_type = 'assistant') AS assistants,
        (SELECT COUNT(*) FROM service_requests) AS requests,
        (SELECT COUNT(*) FROM departments) AS departments,
        (SELECT COUNT(*) FROM services) AS services,
        (SELECT COUNT(*) FROM services WHERE is_active = 1) AS active_services
");

$stats = $stats_query->fetch(PDO::FETCH_ASSOC);

// الحسابات
$stmt = $conn->query(
    "SELECT id, full_name, username, user_type, created_at
     FROM users
     WHERE user_type IN ('employee', 'doctor', 'assistant')
     ORDER BY id DESC"
);

$accounts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// الأقسام
$departments_stmt = $conn->query(
    "SELECT id, department_name, created_at
     FROM departments
     ORDER BY id DESC"
);

$departments = $departments_stmt->fetchAll(PDO::FETCH_ASSOC);

// الخدمات
$services_stmt = $conn->query(
    "SELECT id, service_name, description, is_active, created_at
     FROM services
     ORDER BY id DESC"
);

$services = $services_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>لوحة المدير | UniServices</title>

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
            padding: 25px;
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
        }

        .btn-logout:hover {
            background: #dc3545;
            color: white;
        }

        .content {
            background: white;
            padding: 30px;
            margin-top: 30px;
            margin-bottom: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 25px #12345a15;
        }

        .section-title {
            color: #12365a;
            font-weight: 800;
            margin-bottom: 20px;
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
            padding: 12px 25px;
            border: none;
            border-radius: 9px;
            font-weight: 700;
        }

        .btn-main:hover {
            background: #19aaa3;
            color: white;
        }

        .table th {
            white-space: nowrap;
        }

        .stat-card {
            background: white;
            border-radius: 13px;
            padding: 22px 15px;
            text-align: center;
            box-shadow: 0 4px 18px #12345a12;
            border-bottom: 4px solid #19aaa3;
            height: 100%;
        }

        .stat-card h3 {
            color: #12365a;
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .stat-card p {
            color: #65788a;
            font-weight: 700;
            margin-bottom: 0;
        }

        .management-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<div class="header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div>
            <h2>UniServices</h2>
            <p class="mb-0">لوحة تحكم مدير النظام</p>
        </div>

        <a href="logout.php" class="btn-logout">
            تسجيل الخروج
        </a>

    </div>
</div>

<div class="container">

    <div class="content">

        <h3 class="section-title">
            أهلاً بك، <?= htmlspecialchars($_SESSION["full_name"] ?? "مدير النظام") ?>
        </h3>

        <p class="text-secondary">
            من هنا يمكنك إدارة حسابات النظام والأقسام والخدمات ومتابعة الإحصائيات.
        </p>

        <?php if ($success !== ""): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <hr class="my-4">

        <h5 class="section-title">إحصائيات النظام</h5>

        <div class="row g-3 mb-4">

            <?php
            $stat_items = [
                ["students", "الطلاب"],
                ["employees", "الموظفون"],
                ["doctors", "الدكاترة"],
                ["assistants", "المعيدون"],
                ["requests", "طلبات الخدمات"],
                ["departments", "الأقسام"],
                ["services", "إجمالي الخدمات"],
                ["active_services", "الخدمات النشطة"]
            ];
            ?>

            <?php foreach ($stat_items as $item): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="stat-card">
                        <h3><?= (int)$stats[$item[0]] ?></h3>
                        <p><?= htmlspecialchars($item[1]) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>

        <hr class="my-4">

        <h5 class="section-title">إنشاء حساب جديد</h5>

        <form method="POST">

            <input type="hidden" name="action" value="create_account">

            <div class="mb-3">
                <label class="form-label">الاسم بالكامل</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">اسم المستخدم</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">كلمة المرور</label>
                <input type="password" name="password"
                       class="form-control" minlength="8" required>
            </div>

            <div class="mb-3">
                <label class="form-label">نوع الحساب</label>

                <select name="user_type" class="form-select" required>
                    <option value="">اختر نوع الحساب</option>
                    <option value="employee">موظف شؤون الطلاب</option>
                    <option value="doctor">عضو هيئة تدريس</option>
                    <option value="assistant">معيد</option>
                </select>
            </div>

            <button type="submit" class="btn-main">
                إنشاء الحساب
            </button>

        </form>

        <hr class="my-4">

        <h5 class="section-title">إدارة الأقسام الدراسية</h5>

        <div class="management-box">

            <form method="POST">

                <input type="hidden" name="action" value="add_department">

                <div class="mb-3">
                    <label class="form-label">اسم القسم الجديد</label>
                    <input type="text" name="department_name"
                           class="form-control" maxlength="100" required
                           placeholder="مثال: علوم الحاسب">
                </div>

                <button type="submit" class="btn-main">
                    إضافة القسم
                </button>

            </form>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-hover text-center align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>رقم القسم</th>
                        <th>اسم القسم</th>
                        <th>تاريخ الإضافة</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($departments as $department): ?>
                    <tr>
                        <td><?= (int)$department["id"] ?></td>
                        <td><?= htmlspecialchars($department["department_name"]) ?></td>
                        <td><?= htmlspecialchars($department["created_at"] ?? "") ?></td>
                    </tr>
                <?php endforeach; ?>

                <?php if (count($departments) === 0): ?>
                    <tr>
                        <td colspan="3">لا توجد أقسام مسجلة.</td>
                    </tr>
                <?php endif; ?>

                </tbody>

            </table>

        </div>

        <hr class="my-4">

        <h5 class="section-title">إدارة الخدمات الجامعية</h5>

        <div class="management-box">

            <form method="POST">

                <input type="hidden" name="action" value="add_service">

                <div class="mb-3">
                    <label class="form-label">اسم الخدمة</label>
                    <input type="text" name="service_name"
                           class="form-control" maxlength="100" required
                           placeholder="مثال: استخراج شهادة قيد">
                </div>

                <div class="mb-3">
                    <label class="form-label">وصف الخدمة</label>
                    <textarea name="description" class="form-control"
                              rows="3"
                              placeholder="اكتب وصفاً مختصراً للخدمة"></textarea>
                </div>

                <button type="submit" class="btn-main">
                    إضافة الخدمة
                </button>

            </form>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-hover text-center align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>رقم الخدمة</th>
                        <th>اسم الخدمة</th>
                        <th>الوصف</th>
                        <th>الحالة</th>
                        <th>التحكم</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($services as $service): ?>

                    <tr>

                        <td><?= (int)$service["id"] ?></td>

                        <td><?= htmlspecialchars($service["service_name"]) ?></td>

                        <td>
                            <?= htmlspecialchars($service["description"] ?? "—") ?>
                        </td>

                        <td>
                            <?php if ((int)$service["is_active"] === 1): ?>
                                <span class="badge bg-success">نشطة</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">متوقفة</span>
                            <?php endif; ?>
                        </td>

                        <td>

                            <form method="POST">

                                <input type="hidden" name="action"
                                       value="toggle_service">

                                <input type="hidden" name="service_id"
                                       value="<?= (int)$service["id"] ?>">

                                <?php if ((int)$service["is_active"] === 1): ?>

                                    <button type="submit"
                                            class="btn btn-sm btn-danger">
                                        إيقاف الخدمة
                                    </button>

                                <?php else: ?>

                                    <button type="submit"
                                            class="btn btn-sm btn-success">
                                        تشغيل الخدمة
                                    </button>

                                <?php endif; ?>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (count($services) === 0): ?>
                    <tr>
                        <td colspan="5">لا توجد خدمات مسجلة.</td>
                    </tr>
                <?php endif; ?>

                </tbody>

            </table>

        </div>

        <hr class="my-4">

        <h5 class="section-title">الحسابات المسجلة</h5>

        <?php if (count($accounts) > 0): ?>

            <div class="table-responsive">

                <table class="table table-bordered table-hover text-center align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>رقم</th>
                            <th>الاسم</th>
                            <th>اسم المستخدم</th>
                            <th>نوع الحساب</th>
                            <th>تاريخ الإنشاء</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($accounts as $account): ?>

                        <tr>
                            <td><?= (int)$account["id"] ?></td>

                            <td><?= htmlspecialchars($account["full_name"]) ?></td>

                            <td><?= htmlspecialchars($account["username"]) ?></td>

                            <td>
                                <?= htmlspecialchars(
                                    $type_names[$account["user_type"]]
                                    ?? $account["user_type"]
                                ) ?>
                            </td>

                            <td><?= htmlspecialchars($account["created_at"]) ?></td>
                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="alert alert-info">
                لا توجد حسابات موظفين أو دكاترة أو معيدين حتى الآن.
            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>