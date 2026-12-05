<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] !== "student") {
    header("Location: login.php");
    exit;
}

$message = "";
$error = "";
$selected_service = "";
$details = "";

// Get active services from the services table
$stmt = $conn->query(
    "SELECT id, service_name
     FROM services
     WHERE is_active = 1
     ORDER BY service_name ASC"
);

$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $selected_service = trim($_POST["service_type"] ?? "");
    $details = trim($_POST["details"] ?? "");

    // Verify that the selected service exists and is active
    $stmt = $conn->prepare(
        "SELECT id, service_name
         FROM services
         WHERE service_name = ? AND is_active = 1
         LIMIT 1"
    );

    $stmt->execute([$selected_service]);
    $service = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$service) {
        $error = "من فضلك اختار خدمة صحيحة.";
    } else {

        try {
            $conn->beginTransaction();

            // Insert the new service request
            $stmt = $conn->prepare(
                "INSERT INTO service_requests
                 (user_id, service_type, service_id, details, status)
                 VALUES (?, ?, ?, ?, 'Pending')"
            );

            $stmt->execute([
                $_SESSION["user_id"],
                $service["service_name"],
                $service["id"],
                $details
            ]);

            // Get the new request ID
            $request_id = $conn->lastInsertId();

            // Record the initial request status
            $stmt = $conn->prepare(
                "INSERT INTO request_status_history
                 (request_id, status, changed_by_user_id, note)
                 VALUES (?, 'Pending', NULL, ?)"
            );

            $stmt->execute([
                $request_id,
                "تم إنشاء الطلب وتسجيل حالته الأولية"
            ]);

            $conn->commit();

            $message = "تم إرسال طلبك بنجاح!";
            $selected_service = "";
            $details = "";

        } catch (Exception $e) {

            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            $error = "حدث خطأ أثناء إرسال الطلب. حاول مرة أخرى.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>تقديم طلب جديد | UniServices</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f3f7fb;
            font-family: Arial, sans-serif;
        }

        .request-card {
            background: white;
            max-width: 650px;
            margin: 50px auto;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 25px #12345a15;
        }

        h2 {
            color: #12365a;
            font-weight: bold;
        }

        .btn-main {
            background: #12365a;
            color: white;
            padding: 12px;
            width: 100%;
        }

        .btn-main:hover {
            background: #19aaa3;
            color: white;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="request-card">

        <h2 class="text-center mb-3">تقديم طلب جديد</h2>

        <p class="text-center text-muted mb-4">
            اختار الخدمة الجامعية واكتب تفاصيل طلبك
        </p>

        <?php if ($message): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">نوع الخدمة</label>

                <select name="service_type"
                        class="form-select"
                        required>

                    <option value="">اختار الخدمة</option>

                    <?php foreach ($services as $service): ?>
                        <option
                            value="<?= htmlspecialchars($service["service_name"]) ?>"
                            <?= $selected_service === $service["service_name"] ? "selected" : "" ?>
                        >
                            <?= htmlspecialchars($service["service_name"]) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="mb-4">
                <label class="form-label">تفاصيل الطلب</label>

                <textarea
                    name="details"
                    class="form-control"
                    rows="4"
                    placeholder="اكتب تفاصيل طلبك هنا..."
                ><?= htmlspecialchars($details) ?></textarea>
            </div>

            <button type="submit" class="btn btn-main">
                إرسال الطلب
            </button>

        </form>

        <a href="student_dashboard.php"
           class="d-block text-center mt-3 text-decoration-none">
            العودة إلى لوحة التحكم
        </a>

    </div>
</div>

</body>
</html>