<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy | Global Hospital</title>
    <link rel="icon" href="img/img4.jpg" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="patient-page">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <img src="img/img4.jpg" alt="Global Hospital logo" class="navbar-logo"> Global Hospital
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbar">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="doctors.php">Doctors</a></li>
                    <li class="nav-item"><a class="nav-link" href="departments.php">Departments</a></li>
                    <li class="nav-item"><a class="nav-link" href="Gallery.php">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link" href="appointments.php">Appointments</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    <li class="nav-item ms-2"><a class="btn btn-light text-primary fw-bold" href="login.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        <section class="bg-primary text-white py-5">
            <div class="container">
                <nav aria-label="breadcrumb"><ol class="breadcrumb mb-4"><li class="breadcrumb-item"><a class="text-white" href="index.php">Home</a></li><li class="breadcrumb-item active text-white" aria-current="page">Privacy Policy</li></ol></nav>
                <h1 class="display-5 fw-bold mb-2">Privacy Policy</h1>
                <p class="lead mb-0">Your privacy and trust are important to us.</p>
            </div>
        </section>

        <section class="container py-5">
            <div class="row g-4 align-items-start">
                <aside class="col-lg-4">
                    <div class="card border-0 shadow-sm p-4">
                        <div class="d-flex align-items-center mb-3"><i class="bi bi-shield-check text-primary fs-2 me-3"></i><h2 class="h5 mb-0">Privacy at a glance</h2></div>
                        <p class="text-muted small">We collect only the information needed to provide safe, reliable healthcare and improve your experience.</p>
                        <div class="list-group list-group-flush">
                            <a class="list-group-item list-group-item-action px-0" href="#collection">Information we collect</a>
                            <a class="list-group-item list-group-item-action px-0" href="#use">How we use information</a>
                            <a class="list-group-item list-group-item-action px-0" href="#protection">Information protection</a>
                            <a class="list-group-item list-group-item-action px-0" href="#rights">Your rights</a>
                        </div>
                    </div>
                </aside>
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm p-4 p-md-5">
                        <div class="alert alert-primary d-flex align-items-center" role="alert"><i class="bi bi-info-circle-fill fs-5 me-2"></i><div><strong>Last updated:</strong> July 30, 2026</div></div>
                        <p class="lead">Global Hospital respects your privacy and is committed to protecting the personal and health information you share with us.</p>
                        <hr class="my-4">
                        <h2 id="collection" class="h4 text-primary">1. Information We Collect</h2>
                        <p>We may collect your name, contact details, appointment information, medical details, and account information when you use our website or services.</p>
                        <h2 id="use" class="h4 text-primary mt-4">2. How We Use Your Information</h2>
                        <p>Your information is used to schedule appointments, provide healthcare services, communicate with you, maintain patient records, and improve our services.</p>
                        <h2 id="protection" class="h4 text-primary mt-4">3. Information Protection</h2>
                        <p>We use reasonable administrative, technical, and physical safeguards to protect your information from unauthorized access, alteration, disclosure, or loss.</p>
                        <h2 class="h4 text-primary mt-4">4. Sharing of Information</h2>
                        <p>We do not sell your personal information. We may share it only with authorized healthcare providers, service providers, or authorities when required by law or necessary for your care.</p>
                        <h2 class="h4 text-primary mt-4">5. Cookies</h2>
                        <p>Our website may use cookies or similar technologies to remember preferences, maintain secure sessions, and understand website usage.</p>
                        <h2 id="rights" class="h4 text-primary mt-4">6. Your Choices and Rights</h2>
                        <p>You may request access to, correction of, or information about the use of your personal data, subject to applicable law and medical-record requirements.</p>
                        <h2 class="h4 text-primary mt-4">7. Contact Us</h2>
                        <p class="mb-0">For privacy questions, contact us at <a href="mailto:globalhospital@email.com">globalhospital@email.com</a> or call <a href="tel:18001234567">1800-123-4567</a>.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include_once('footer.php'); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

