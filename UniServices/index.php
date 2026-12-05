<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>UniServices | بوابة الخدمات الجامعية</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        * { font-family: 'Cairo', sans-serif; }

        body {

            background: #f5f8fc;

            color: #203653;

        }

        .navbar {

            background: white;

            padding: 16px 0;

            box-shadow: 0 2px 15px #102b4610;

        }

        .brand {

            color: #12365a;

            font-size: 25px;

            font-weight: 800;

        }

        .brand span { color: #16a6a0; }

        .nav-link {

            color: #40536a;

            font-weight: 600;

            margin: 0 8px;

        }

        .hero {

            background: linear-gradient(120deg, #102f50, #17617a);

            color: white;

            padding: 90px 0;

            overflow: hidden;

        }

        .hero h1 {

            font-size: clamp(30px, 5vw, 48px);

            font-weight: 800;

            line-height: 1.5;

        }

        .hero p {

            color: #d8e7f1;

            font-size: 17px;

            line-height: 2;

            max-width: 600px;

        }

        .main-btn {

            background: #19aaa3;

            color: white;

            padding: 13px 28px;

            border-radius: 9px;

            text-decoration: none;

            font-weight: 700;

            display: inline-block;

            margin: 8px 0;

        }

        .main-btn:hover {

            background: #128b86;

            color: white;

        }

        .outline-btn {

            border: 1px solid white;

            color: white;

            padding: 12px 26px;

            border-radius: 9px;

            text-decoration: none;

            display: inline-block;

            margin: 8px 0;

        }

        .hero-icon {

            font-size: 125px;

            color: #75d8d0;

            text-align: center;

            opacity: .9;

        }

        .section-title {

            font-weight: 800;

            color: #163957;

        }

        .service-card {

            background: white;

            border: 1px solid #e8eef5;

            border-radius: 15px;

            padding: 27px 20px;

            height: 100%;

            transition: .25s;

        }

        .service-card:hover {

            transform: translateY(-6px);

            box-shadow: 0 12px 28px #15365312;

        }

        .service-icon {

            background: #e8f6f6;

            color: #159b98;

            width: 58px;

            height: 58px;

            border-radius: 13px;

            display: grid;

            place-items: center;

            font-size: 23px;

            margin-bottom: 20px;

        }

        .service-card h5 {

            font-weight: 800;

            color: #183c5b;

        }

        .service-card p {

            color: #718096;

            line-height: 1.9;

            font-size: 14px;

        }

        .service-card a {

            color: #159b98;

            text-decoration: none;

            font-weight: 700;

        }

        .info-section {

            background: white;

            padding: 55px 0;

        }

        .info-box {

            text-align: center;

            padding: 20px;

        }

        .info-box i {

            font-size: 30px;

            color: #159b98;

            margin-bottom: 15px;

        }

        footer {

            background: #102f50;

            color: #d7e4ee;

            padding: 25px 0;

            text-align: center;

        }

        @media(max-width: 768px) {

            .hero { padding: 60px 0; }

            .hero-icon { font-size: 80px; margin-top: 35px; }

        }

    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg">

    <div class="container">

        <a class="navbar-brand brand" href="#">

            Uni<span>Services</span>

        </a>

        <button class="navbar-toggler" type="button"

            data-bs-toggle="collapse" data-bs-target="#menu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item"><a class="nav-link" href="#">الرئيسية</a></li>

                <li class="nav-item"><a class="nav-link" href="#services">الخدمات</a></li>

                <li class="nav-item"><a class="nav-link" href="#about">عن النظام</a></li>

            </ul>

            <a href="login.php" class="btn btn-outline-primary rounded-3 px-4">

                تسجيل الدخول

            </a>

        </div>

    </div>

</nav>

<section class="hero">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-7">

                <h1>كل خدماتك الجامعية<br>في مكان واحد</h1>

                <p>

                    منصة UniServices الرقمية لتقديم ومتابعة طلبات

                    شؤون الطلاب بسهولة وشفافية، دون الحاجة إلى

                    الإجراءات الورقية التقليدية.

                </p>

                <a href="login.php" class="main-btn">

                    <i class="fa-solid fa-file-circle-plus"></i>

                    ابدأ تقديم طلبك

                </a>

                <a href="track.php" class="outline-btn">

                    متابعة طلب سابق

                </a>

            </div>

            <div class="col-lg-5">

                <div class="hero-icon">

                    <i class="fa-solid fa-graduation-cap"></i>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="py-5" id="services">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">الخدمات الجامعية</h2>

            <p class="text-secondary mt-2">

                اختر الخدمة التي تحتاج إليها

            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-3">

                <div class="service-card">

                    <div class="service-icon"><i class="fa-solid fa-file-lines"></i></div>

                    <h5>بيان درجات</h5>

                    <p>طلب استخراج بيان الدرجات والتقديرات الدراسية.</p>

                    <a href="login.php">اطلب الخدمة ←</a>

                </div>

            </div>

            <div class="col-md-6 col-lg-3">

                <div class="service-card">

                    <div class="service-icon"><i class="fa-solid fa-graduation-cap"></i></div>

                    <h5>شهادة تخرج</h5>

                    <p>تقديم طلب للحصول على شهادة التخرج.</p>

                    <a href="login.php">اطلب الخدمة ←</a>

                </div>

            </div>

            <div class="col-md-6 col-lg-3">

                <div class="service-card">

                    <div class="service-icon"><i class="fa-solid fa-id-card"></i></div>

                    <h5>شهادة قيد</h5>

                    <p>استخراج ما يثبت القيد بالكلية والجامعة.</p>

                    <a href="login.php">اطلب الخدمة ←</a>

                </div>

            </div>

            <div class="col-md-6 col-lg-3">

                <div class="service-card">

                    <div class="service-icon"><i class="fa-solid fa-building-columns"></i></div>

                    <h5>تحويل قسم</h5>

                    <p>تقديم طلب تحويل بين الأقسام الدراسية.</p>

                    <a href="login.php">اطلب الخدمة ←</a>

                </div>

            </div>

            <div class="col-md-6 col-lg-3">

                <div class="service-card">

                    <div class="service-icon"><i class="fa-solid fa-shield-halved"></i></div>

                    <h5>موقف التجنيد</h5>

                    <p>طلب مستندات متعلقة بالموقف من التجنيد.</p>

                    <a href="login.php">اطلب الخدمة ←</a>

                </div>

            </div>

            <div class="col-md-6 col-lg-3">

                <div class="service-card">

                    <div class="service-icon"><i class="fa-solid fa-chart-line"></i></div>

                    <h5>المعدل التراكمي</h5>

                    <p>طلب مستند يوضح المعدل التراكمي للطالب.</p>

                    <a href="login.php">اطلب الخدمة ←</a>

                </div>

            </div>

            <div class="col-md-6 col-lg-3">

                <div class="service-card">

                    <div class="service-icon"><i class="fa-solid fa-folder-open"></i></div>

                    <h5>طلبات أخرى</h5>

                    <p>تقديم طلبات إضافية إلى إدارة شؤون الطلاب.</p>

                    <a href="login.php">اطلب الخدمة ←</a>

                </div>

            </div>

            <div class="col-md-6 col-lg-3">

                <div class="service-card">

                    <div class="service-icon"><i class="fa-solid fa-magnifying-glass"></i></div>

                    <h5>متابعة الطلبات</h5>

                    <p>معرفة حالة الطلبات المقدمة مسبقًا.</p>

                    <a href="track.php">تابع طلبك ←</a>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="info-section" id="about">

    <div class="container">

        <div class="row">

            <div class="col-md-4 info-box">

                <i class="fa-solid fa-bolt"></i>

                <h5>سهولة الاستخدام</h5>

                <p class="text-secondary">تقديم الخدمات بخطوات بسيطة.</p>

            </div>

            <div class="col-md-4 info-box">

                <i class="fa-solid fa-clock"></i>

                <h5>متابعة مستمرة</h5>

                <p class="text-secondary">تابع حالة طلبك في أي وقت.</p>

            </div>

            <div class="col-md-4 info-box">

                <i class="fa-solid fa-lock"></i>

                <h5>إدارة منظمة</h5>

                <p class="text-secondary">تنظيم الطلبات ومراجعتها إلكترونيًا.</p>

            </div>

        </div>

    </div>

</section>

<footer>

    <div class="container">

        <p class="mb-0">UniServices © 2026 - بوابة الخدمات الجامعية</p>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>