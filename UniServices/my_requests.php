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

// Get only the logged-in student's requests
$stmt = $conn->prepare(
    "SELECT *
     FROM service_requests
     WHERE user_id = ?
     ORDER BY created_at DESC"
);

$stmt->execute([$_SESSION["user_id"]]);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

$status_names = [
    "Pending" => "قيد الانتظار",
    "Processing" => "جاري التنفيذ",
    "Ready for Pickup" => "جاهز للاستلام",
    "Completed" => "مكتمل",
    "Rejected" => "مرفوض"
];

$status_messages = [
    "Pending" => "تم استلام طلبك، وهو الآن في انتظار المراجعة.",
    "Processing" => "طلبك قيد التنفيذ حاليًا.",
    "Ready for Pickup" => "طلبك جاهز للاستلام. تواصل مع شؤون الطلاب لمعرفة إجراءات الاستلام.",
    "Completed" => "تم الانتهاء من طلبك بنجاح.",
    "Rejected" => "لم تتم الموافقة على الطلب. يرجى مراجعة شؤون الطلاب لمعرفة التفاصيل."
];

$status_colors = [
    "Pending" => "warning",
    "Processing" => "primary",
    "Ready for Pickup" => "info",
    "Completed" => "success",
    "Rejected" => "danger"
];

// Get status history for each request
$history_stmt = $conn->prepare(
    "SELECT
        h.status,
        h.changed_at,
        h.note,
        u.full_name AS employee_name
     FROM request_status_history h
     LEFT JOIN users u
        ON h.changed_by_user_id = u.id
     WHERE h.request_id = ?
     ORDER BY h.changed_at ASC, h.id ASC"
);

$histories = [];

foreach ($requests as $request) {
    $history_stmt->execute([$request["id"]]);

    $histories[$request["id"]] =
        $history_stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>طلباتي | UniServices</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f3f7fb;
            font-family: Arial, sans-serif;
        }

        .header {
            background: #12365a;
            color: white;
            padding: 25px;
        }

        .requests-card {
            background: white;
            padding: 30px;
            margin-top: 35px;
            margin-bottom: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 25px #12345a15;
        }

        h2, h5 {
            color: #12365a;
            font-weight: bold;
        }

        .notification {
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
        }

        .table th {
            white-space: nowrap;
        }

        .history-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px;
            margin-top: 15px;
        }

        .history-item {
            border-right: 3px solid #19aaa3;
            padding: 5px 15px 15px;
            margin-bottom: 10px;
        }

        .history-item:last-child {
            margin-bottom: 0;
        }

        .history-date {
            color: #64748b;
            font-size: 13px;
        }

        .history-note {
            color: #475569;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="header">
    <h2 class="text-white">UniServices</h2>
    <p class="mb-0">طلباتي الجامعية</p>
</div>

<div class="container">

    <div class="requests-card">

        <h3 class="mb-4">الطلبات المقدمة</h3>

        <?php if (count($requests) > 0): ?>

            <h5 class="mb-3">آخر تحديثات طلباتك</h5>

            <?php foreach ($requests as $request): ?>

                <?php
                    $status = $request["status"];
                    $color = $status_colors[$status] ?? "secondary";
                    $message = $status_messages[$status]
                        ?? "حالة الطلب مسجلة في النظام.";
                ?>

                <div class="alert alert-<?= htmlspecialchars($color) ?> notification">

                    <strong>
                        الطلب رقم <?= (int)$request["id"] ?>:
                        <?= htmlspecialchars($status_names[$status] ?? $status) ?>
                    </strong>

                    <p class="mb-0 mt-2">
                        <?= htmlspecialchars($message) ?>
                    </p>

                </div>

            <?php endforeach; ?>

            <hr class="my-4">

            <h5 class="mb-3">تفاصيل الطلبات</h5>

            <div class="table-responsive">

                <table class="table table-bordered table-striped text-center align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>رقم الطلب</th>
                            <th>نوع الخدمة</th>
                            <th>تاريخ التقديم</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($requests as $request): ?>

                            <?php
                                $status = $request["status"];
                                $color = $status_colors[$status] ?? "secondary";
                            ?>

                            <tr>

                                <td>
                                    <?= (int)$request["id"] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($request["service_type"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($request["created_at"]) ?>
                                </td>

                                <td>
                                    <span class="badge bg-<?= htmlspecialchars($color) ?> <?= in_array($color, ["warning", "info"], true) ? "text-dark" : "" ?>">
                                        <?= htmlspecialchars($status_names[$status] ?? $status) ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <hr class="my-4">

            <h5 class="mb-3">سجل متابعة الطلبات</h5>

            <?php foreach ($requests as $request): ?>

                <div class="history-box">

                    <h6 class="fw-bold">
                        الطلب رقم <?= (int)$request["id"] ?>
                    </h6>

                    <p class="text-muted mb-3">
                        الخدمة:
                        <?= htmlspecialchars($request["service_type"]) ?>
                    </p>

                    <?php if (!empty($histories[$request["id"]])): ?>

                        <?php foreach ($histories[$request["id"]] as $history): ?>

                            <?php
                                $history_status = $history["status"];
                                $history_color =
                                    $status_colors[$history_status] ?? "secondary";
                            ?>

                            <div class="history-item">

                                <div class="mb-2">

                                    <span class="badge bg-<?= htmlspecialchars($history_color) ?> <?= in_array($history_color, ["warning", "info"], true) ? "text-dark" : "" ?>">

                                        <?= htmlspecialchars(
                                            $status_names[$history_status]
                                            ?? $history_status
                                        ) ?>

                                    </span>

                                </div>

                                <div class="history-date mb-2">

                                    <strong>التاريخ:</strong>

                                    <?= htmlspecialchars($history["changed_at"]) ?>

                                </div>

                                <p class="mb-1">
                                    <strong>تم التحديث بواسطة:</strong>

                                    <?= htmlspecialchars(
                                        $history["employee_name"]
                                        ?? "تسجيل النظام"
                                    ) ?>
                                </p>

                                <?php if (!empty($history["note"])): ?>

                                    <p class="history-note mb-0">
                                        <?= htmlspecialchars($history["note"]) ?>
                                    </p>

                                <?php endif; ?>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <p class="text-muted mb-0">
                            لا يوجد سجل متابعة لهذا الطلب حتى الآن.
                        </p>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="alert alert-info">
                لم تقم بتقديم أي طلبات حتى الآن.
            </div>

        <?php endif; ?>

        <a href="student_dashboard.php" class="btn btn-primary mt-3">
            العودة إلى لوحة التحكم
        </a>

    </div>

</div>

</body>
</html>