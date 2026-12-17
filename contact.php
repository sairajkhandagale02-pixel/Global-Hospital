<?php include_once('header.php'); ?>



<?php
$isPatient = isset($_SESSION['user_id']) && strtolower($_SESSION['role'] ?? '') === 'patient';
$patientName = $_SESSION['username'] ?? '';
$patientEmail = $_SESSION['email'] ?? '';
$patientMobile = $_SESSION['mobile'] ?? '';
if ($isPatient && $patientMobile === '' && isset($_SESSION['user_id'])) {
    $userId = (int) $_SESSION['user_id'];
    $mobileResult = mysqli_query($conn, "SELECT mobile FROM tbluser WHERE id = $userId LIMIT 1");
    if ($mobileResult && ($mobileRow = mysqli_fetch_assoc($mobileResult))) {
        $patientMobile = $mobileRow['mobile'] ?? '';
        $_SESSION['mobile'] = $patientMobile;
    }
}
?>
<section class="hero text-center">

    <div class="container">

        <h1 class="display-4 fw-bold">
            Contact Our Hospital
        </h1>

        <p class="lead text-center">
            We're Here to Help You 24 × 7
        </p>

    </div>

</section>

<div class="container py-5">

    <div class="row g-4">

        <div class="col-md-3">

            <div class="card contact-card shadow text-center p-4">

                <i class="bi bi-geo-alt-fill icon text-primary"></i>

                <h5 class="mt-3">Address</h5>

                <p>Kolhe Mala Rd, near manogya hospital<br> Narayangaon, Maharashtra 410504</p>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card contact-card shadow text-center p-4">

                <i class="bi bi-telephone-fill icon text-success"></i>

                <h5 class="mt-3">Phone</h5>

                <p><a href="tel:+919876543210" class="text-decoration-none">+91 9876543210</a></p>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card contact-card shadow text-center p-4">

                <i class="bi bi-envelope-fill icon text-danger"></i>

                <h5 class="mt-3">Email</h5>

                <p><a href="mailto:globalhospital@email.com" class="text-decoration-none">globalhospital@email.com</a></p>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card contact-card shadow text-center p-4">

                <i class="bi bi-ambulance icon text-warning"></i>

                <h5 class="mt-3">Emergency</h5>

                <p><a href="tel:+91108" class="text-decoration-none">108</a> / <a href="tel:+919999999999" class="text-decoration-none">+91 9999999999</a></p>
                <a href="https://wa.me/919999999999" target="_blank" class="btn btn-success btn-sm"><i class="bi bi-whatsapp me-1"></i>WhatsApp Us</a>

            </div>

        </div>

    </div>

</div>

<div class="container mb-5">
    <div class="card shadow h-100">

        <div class="card-header bg-primary text-white">

            <h4>
                <i class="bi bi-chat-left-text"></i>
                Enquiry form
            </h4>

        </div>

        <div class="card-body">

            <div id="enquiryMessageBox" class="alert d-none" role="alert"></div>

            <form id="enquiryForm" method="POST" onsubmit="return enquiryValidation()" action="submit_enquiry.php"
                data-user-logged-in="<?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" name="full_name" id="full_name" placeholder="Enter Name" value="<?php echo htmlspecialchars($isPatient ? $patientName : '', ENT_QUOTES, 'UTF-8'); ?>" <?php echo $isPatient ? 'readonly' : ''; ?>>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="email" placeholder="Enter Email" value="<?php echo htmlspecialchars($isPatient ? $patientEmail : '', ENT_QUOTES, 'UTF-8'); ?>" <?php echo $isPatient ? 'readonly' : ''; ?>>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mobile Number</label>
                        <input type="text" class="form-control" name="mobile" id="mobile" placeholder="Enter Mobile Number" value="<?php echo htmlspecialchars($isPatient ? $patientMobile : '', ENT_QUOTES, 'UTF-8'); ?>" <?php echo $isPatient ? 'readonly' : ''; ?>>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" class="form-control" name="subject" id="subject" placeholder="Enter Subject">
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" name="message" id="message" rows="5"
                            placeholder="Type your message"></textarea>
                    </div>

                    <div class="text-center">

                        <button type="submit" name="saveinquiry" class="btn btn-primary">
                            <i class="bi bi-send-fill"></i>
                            Send Message
                        </button>

                        <button type="reset" class="btn btn-secondary">
                            Reset
                        </button>

                    </div>

                </div>

            </form>
        </div>

    </div>
</div>

<div class="container mb-5">
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow h-100">

                <div class="card-header bg-success text-white">
                    <h4><i class="bi bi-geo-alt-fill"></i> Hospital Location</h4>
                </div>

                <div class="card-body p-0">

                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2871.382759823213!2d73.97494847373792!3d19.124749550443212!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bdd3b0007cd0987%3A0x320b5d18d03513ed!2sGlobal%20hospital!5e1!3m2!1sen!2sin!4v1784908084369!5m2!1sen!2sin"
                        width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin">
                    </iframe>

                </div>

            </div>
        </div>

        <div class="col-md-6">

            <div class="card shadow h-100">

                <div class="card-header bg-primary text-white">
                    <h4><i class="bi bi-clock-fill"></i> Working Hours</h4>
                </div>

                <div class="card-body">

                    <table class="table table-bordered">

                        <tr>
                            <th>Monday - Friday</th>
                            <td>8:00 AM - 8:00 PM</td>
                        </tr>

                        <tr>
                            <th>Saturday</th>
                            <td>9:00 AM - 6:00 PM</td>
                        </tr>

                        <tr>
                            <th>Sunday</th>
                            <td>Emergency Only</td>
                        </tr>

                        <tr>
                            <th>Emergency</th>
                            <td class="text-danger fw-bold">24 × 7 Available</td>
                        </tr>

                    </table>

                </div>

            </div>

        </div>
    </div>
</div>

<footer class="bg-primary text-white text-center py-4">

    <div class="container">
        <p class="mb-0">
            Â© 2026 Global Hospital | All Rights Reserved
        </p>

    </div>

</footer>

<script src="js/script.js"></script>

<?php include_once('footer.php'); ?>
</body>

</html>
