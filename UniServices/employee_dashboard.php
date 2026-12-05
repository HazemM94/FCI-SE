<?php
session_start();
require_once "db.php";

if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["user_type"] !== "employee"
) {
    header("Location: login.php");
    exit;
}

function h($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

$error = "";
$success = "";

$allowed_statuses = [
    "Pending",
    "Processing",
    "Ready for Pickup",
    "Completed",
    "Rejected"
];

$status_names = [
    "Pending" => "قيد الانتظار",
    "Processing" => "جاري التنفيذ",
    "Ready for Pickup" => "جاهز للاستلام",
    "Completed" => "مكتمل",
    "Rejected" => "مرفوض"
];

$year_names = [
    "الأولى" => "الأولى",
    "الثانية" => "الثانية",
    "الثالثة" => "الثالثة",
    "الرابعة" => "الرابعة"
];

$status_colors = [
    "Pending" => "warning",
    "Processing" => "info",
    "Ready for Pickup" => "primary",
    "Completed" => "success",
    "Rejected" => "danger"
];

/* تحديث حالة الطلب */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $request_id = filter_var(
        $_POST["request_id"] ?? "",
        FILTER_VALIDATE_INT
    );

    $new_status = $_POST["status"] ?? "";

    if (!$request_id || !in_array($new_status, $allowed_statuses, true)) {
        $error = "بيانات التحديث غير صحيحة.";
    } else {
        try {
            $conn->beginTransaction();

            $stmt = $conn->prepare(
                "SELECT status FROM service_requests
                 WHERE id = ? FOR UPDATE"
            );

            $stmt->execute([$request_id]);
            $request = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$request) {
                $conn->rollBack();
                $error = "الطلب غير موجود.";
            } elseif ($request["status"] === $new_status) {
                $conn->commit();
                $success = "حالة الطلب لم تتغير لأنها بالفعل نفس الحالة.";
            } else {

                $update = $conn->prepare(
                    "UPDATE service_requests
                     SET status = ?
                     WHERE id = ?"
                );

                $update->execute([$new_status, $request_id]);

                $note = trim($_POST["note"] ?? "");

                $history = $conn->prepare(
                    "INSERT INTO request_status_history
                    (request_id, status, changed_by_user_id, note)
                    VALUES (?, ?, ?, ?)"
                );

                $history->execute([
                    $request_id,
                    $new_status,
                    $_SESSION["user_id"],
                    $note
                ]);

                $conn->commit();
                $success = "تم تحديث حالة الطلب بنجاح.";
            }

        } catch (Exception $e) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            $error = "حدث خطأ أثناء تحديث الطلب.";
        }
    }
}

/* البحث والفلترة */
$search = trim($_GET["search"] ?? "");
$filter_status = $_GET["status"] ?? "";

if (!in_array($filter_status, $allowed_statuses, true)) {
    $filter_status = "";
}

/* جلب الطلبات */
$sql = "
    SELECT
        sr.*,
        u.full_name,
        u.username,
        u.study_year,
        COALESCE(d.department_name, u.department) AS department_name,
        COALESCE(
            NULLIF(s.service_name, ''),
            NULLIF(sr.service_type, ''),
            'غير محدد'
        ) AS service_name

    FROM service_requests sr

    INNER JOIN users u
        ON sr.user_id = u.id

    LEFT JOIN departments d
        ON u.department_id = d.id

    LEFT JOIN services s
        ON sr.service_id = s.id

    WHERE 1 = 1
";

$params = [];

if ($search !== "") {
    $sql .= " AND (u.full_name LIKE ? OR u.username LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($filter_status !== "") {
    $sql .= " AND sr.status = ?";
    $params[] = $filter_status;
}

$sql .= " ORDER BY sr.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* إحصائيات جميع الطلبات */
$stats_stmt = $conn->query("
    SELECT
        COUNT(*) AS total,
        SUM(status = 'Pending') AS pending,
        SUM(status = 'Processing') AS processing,
        SUM(status = 'Ready for Pickup') AS ready,
        SUM(status = 'Completed') AS completed,
        SUM(status = 'Rejected') AS rejected
    FROM service_requests
");

$stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);

/* جلب سجل تغييرات الطلبات */
$histories = [];

if (count($requests) > 0) {

    $request_ids = array_column($requests, "id");
    $placeholders = implode(",", array_fill(0, count($request_ids), "?"));

    $history_stmt = $conn->prepare("
        SELECT
            h.*,
            u.full_name AS employee_name

        FROM request_status_history h

        LEFT JOIN users u
            ON h.changed_by_user_id = u.id

        WHERE h.request_id IN ($placeholders)

        ORDER BY h.changed_at DESC
    ");

    $history_stmt->execute($request_ids);

    $history_rows = $history_stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($history_rows as $row) {
        $histories[$row["request_id"]][] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>لوحة الموظف - UniServices</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css"
        rel="stylesheet"
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background: #f4f6fb;
            color: #263247;
        }

        .navbar {
            background: #173b67;
        }

        .navbar-brand {
            font-weight: 800;
            color: white !important;
        }

        .page-title {
            color: #173b67;
            font-weight: 800;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
            height: 100%;
            border-right: 4px solid #173b67;
        }

        .stat-card h6 {
            color: #697586;
            font-size: 14px;
        }

        .stat-card h3 {
            font-weight: 800;
            color: #173b67;
            margin: 8px 0 0;
        }

        .main-card {
            background: white;
            border-radius: 15px;
            padding: 22px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .table th {
            background: #edf2f8;
            color: #173b67;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .btn-main {
            background: #173b67;
            color: white;
        }

        .btn-main:hover {
            background: #102d50;
            color: white;
        }

        .details-row {
            background: #f8faff;
        }

        .history-item {
            border-right: 3px solid #173b67;
            padding: 8px 14px;
            margin-bottom: 12px;
            background: white;
            border-radius: 7px;
        }

        .form-control,
        .form-select {
            border-radius: 9px;
        }

        footer {
            color: #7b8795;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="employee_dashboard.php">
            UniServices | لوحة الموظف
        </a>

        <a href="logout.php" class="btn btn-outline-light btn-sm">
            تسجيل الخروج
        </a>
    </div>
</nav>

<div class="container py-4">

    <div class="mb-4">
        <h2 class="page-title">لوحة تحكم الموظف</h2>
        <p class="text-muted">
            متابعة طلبات الطلاب وتحديث حالتها وإدارة تفاصيلها.
        </p>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= h($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?= h($error) ?>
        </div>
    <?php endif; ?>

    <!-- الإحصائيات -->

    <div class="row g-3 mb-4">

        <div class="col-6 col-md-4 col-lg-2">
            <div class="stat-card">
                <h6>إجمالي الطلبات</h6>
                <h3><?= (int)$stats["total"] ?></h3>
            </div>
        </div>

        <div class="col-6 col-md-4 col-lg-2">
            <div class="stat-card">
                <h6>قيد الانتظار</h6>
                <h3><?= (int)$stats["pending"] ?></h3>
            </div>
        </div>

        <div class="col-6 col-md-4 col-lg-2">
            <div class="stat-card">
                <h6>جاري التنفيذ</h6>
                <h3><?= (int)$stats["processing"] ?></h3>
            </div>
        </div>

        <div class="col-6 col-md-4 col-lg-2">
            <div class="stat-card">
                <h6>جاهز للاستلام</h6>
                <h3><?= (int)$stats["ready"] ?></h3>
            </div>
        </div>

        <div class="col-6 col-md-4 col-lg-2">
            <div class="stat-card">
                <h6>مكتمل</h6>
                <h3><?= (int)$stats["completed"] ?></h3>
            </div>
        </div>

        <div class="col-6 col-md-4 col-lg-2">
            <div class="stat-card">
                <h6>مرفوض</h6>
                <h3><?= (int)$stats["rejected"] ?></h3>
            </div>
        </div>

    </div>

    <!-- البحث والفلترة -->

    <div class="main-card mb-4">

        <h5 class="fw-bold mb-3">البحث عن الطلبات</h5>

        <form method="GET" class="row g-3">

            <div class="col-md-6">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="ابحث باسم الطالب أو اسم المستخدم"
                    value="<?= h($search) ?>"
                >
            </div>

            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">كل الحالات</option>

                    <?php foreach ($allowed_statuses as $status): ?>
                        <option
                            value="<?= h($status) ?>"
                            <?= $filter_status === $status ? "selected" : "" ?>
                        >
                            <?= h($status_names[$status]) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-main">
                    بحث
                </button>
            </div>

        </form>

    </div>

    <!-- جدول الطلبات -->

    <div class="main-card">

        <h5 class="fw-bold mb-3">طلبات الطلاب</h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover text-center">

                <thead>
                    <tr>
                        <th>رقم الطلب</th>
                        <th>اسم الطالب</th>
                        <th>اسم المستخدم</th>
                        <th>السنة الدراسية</th>
                        <th>القسم</th>
                        <th>الخدمة</th>
                        <th>التفاصيل</th>
                        <th>تاريخ الطلب</th>
                        <th>الحالة الحالية</th>
                        <th>تحديث الحالة</th>
                        <th>السجل</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($requests) > 0): ?>

                    <?php foreach ($requests as $request): ?>

                        <?php
                            $request_id = (int)$request["id"];
                            $current_status = $request["status"];
                            $collapse_id = "history" . $request_id;
                            $color = $status_colors[$current_status] ?? "secondary";
                        ?>

                        <tr>

                            <td><?= $request_id ?></td>

                            <td><?= h($request["full_name"]) ?></td>

                            <td><?= h($request["username"]) ?></td>

                            <td>
                                <?= h(
                                    $year_names[$request["study_year"]]
                                    ?? $request["study_year"]
                                    ?? "غير محدد"
                                ) ?>
                            </td>

                            <td>
                                <?= h($request["department_name"] ?: "غير محدد") ?>
                            </td>

                            <td><?= h($request["service_name"]) ?></td>

                            <td>
                                <?= h($request["details"] ?: "لا توجد تفاصيل") ?>
                            </td>

                            <td><?= h($request["created_at"]) ?></td>

                            <td>
                                <span class="badge text-bg-<?= h($color) ?>">
                                    <?= h($status_names[$current_status] ?? $current_status) ?>
                                </span>
                            </td>

                            <td style="min-width: 190px;">

                                <form method="POST">

                                    <input
                                        type="hidden"
                                        name="request_id"
                                        value="<?= $request_id ?>"
                                    >

                                    <select
                                        name="status"
                                        class="form-select form-select-sm mb-2"
                                        required
                                    >

                                        <?php foreach ($allowed_statuses as $status): ?>

                                            <option
                                                value="<?= h($status) ?>"
                                                <?= $current_status === $status ? "selected" : "" ?>
                                            >
                                                <?= h($status_names[$status]) ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                    <input
                                        type="text"
                                        name="note"
                                        class="form-control form-control-sm mb-2"
                                        placeholder="ملاحظة اختيارية"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-main btn-sm w-100"
                                    >
                                        تحديث الحالة
                                    </button>

                                </form>

                            </td>

                            <td>
                                <button
                                    class="btn btn-outline-primary btn-sm"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#<?= h($collapse_id) ?>"
                                >
                                    عرض السجل
                                </button>
                            </td>

                        </tr>

                        <!-- سجل تغييرات الطلب -->

                        <tr class="details-row">

                            <td colspan="11">

                                <div
                                    class="collapse text-start"
                                    id="<?= h($collapse_id) ?>"
                                >

                                    <h6 class="fw-bold mb-3">
                                        سجل تغييرات الطلب رقم <?= $request_id ?>
                                    </h6>

                                    <?php if (!empty($histories[$request_id])): ?>

                                        <?php foreach ($histories[$request_id] as $history): ?>

                                            <div class="history-item">

                                                <div class="fw-bold">
                                                    <?= h(
                                                        $status_names[$history["status"]]
                                                        ?? $history["status"]
                                                    ) ?>
                                                </div>

                                                <small class="text-muted">
                                                    بواسطة:
                                                    <?= h($history["employee_name"] ?? "غير محدد") ?>
                                                </small>

                                                <br>

                                                <small class="text-muted">
                                                    التاريخ:
                                                    <?= h($history["changed_at"]) ?>
                                                </small>

                                                <?php if (!empty($history["note"])): ?>
                                                    <div class="mt-1">
                                                        الملاحظة:
                                                        <?= h($history["note"]) ?>
                                                    </div>
                                                <?php endif; ?>

                                            </div>

                                        <?php endforeach; ?>

                                    <?php else: ?>

                                        <p class="text-muted">
                                            لا يوجد سجل تغييرات لهذا الطلب.
                                        </p>

                                    <?php endif; ?>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="11" class="text-muted py-4">
                            لا توجد طلبات مطابقة للبحث.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<footer class="text-center py-4">
    UniServices - Student Affairs Automation System
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>