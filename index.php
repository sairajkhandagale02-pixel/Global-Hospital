<?php include_once('header.php'); ?>

<section class="hero">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-7 text-white">
                <h1 class="display-6 fw-bold">Compassionate Care, Advanced Medicine</h1>
                <p class="lead mb-4">Global Hospital provides trusted healthcare with expert doctors, modern facilities,
                    and 24/7 emergency support.</p>
                <a href="appointments.php" class="btn btn-primary btn-lg me-2">Book Appointment</a>
                <a href="tel:18001234567" class="btn btn-outline-light btn-lg">Call Hospital</a>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <img src="img/img1.jpg" alt="Global Hospital care" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<section class="container pt-4">
    <div class="emergency-strip rounded p-3 d-md-flex align-items-center justify-content-center gap-4">
        <div><strong class="text-danger"><i class="bi bi-telephone-fill me-2"></i>Emergency Hotline:
                1800-123-4567</strong><br><span class="text-muted">Available 24 hours, every day</span></div>
                <a href="tel:18001234567" class="btn btn-danger mt-3 mt-md-0"><i class="bi bi-telephone me-2"></i>Call Emergency Hotline</a>
    </div>
</section>

<section class="container py-5">
    <div class="row align-items-center">

        <div class="col-lg-6">
            <img src="img/img1.jpg" alt="Global Hospital medical facilities" class="img-fluid rounded shadow">
        </div>

        <div class="col-lg-6">
            <h2>About Our Hospital</h2>
            <p>
                Global Hospital is a leading healthcare institution dedicated to providing exceptional medical
                care. With a team of experienced doctors and modern facilities, we strive to meet the diverse
                healthcare needs of our community.
            </p>

            <ul>
                <li>24 &times; 7 Emergency Care</li>
                <li>Experienced Doctors</li>
                <li>Modern Laboratory</li>
                <li>Online Appointment Booking</li>
                <li>Digital Patient Records</li>
            </ul>

            <a href="about.php" class="btn btn-primary">
                <i class="bi bi-arrow-right me-2" aria-hidden="true"></i>Read More
            </a>
        </div>

    </div>
</section>

<section class="bg-light py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <h2 class="fw-bold">Need an Ambulance?</h2>
                <p class="mb-0 text-muted">Our emergency response team is ready to provide fast transport and medical
                    support when you need it most.</p>
            </div>
            <div class="col-lg-4 text-lg-start"><a href="tel:18001234567" class="btn btn-danger btn-lg"><i
                        class="bi bi-truck-front-fill me-2"></i>Request Ambulance</a></div>
        </div>
    </div>
</section>
<?php
$sql = "SELECT * FROM tbltestimonial WHERE status = 'Active' ORDER BY insert_time DESC";
$result = mysqli_query($conn, $sql);
?>
<section class="container py-5">

    <h2 class="text-center mb-4">What Our Patients Say</h2>
    <div class="row g-4">
        <?php
            while ($row = mysqli_fetch_assoc($result)) {
                $patient_image = str_replace('../', '', $row['patient_image']);
                $patient_name = htmlspecialchars($row['patient_name'], ENT_QUOTES, 'UTF-8');
                $feedback = htmlspecialchars($row['feedback'], ENT_QUOTES, 'UTF-8');
                ?>
        <div class="col-md-4">
            <div class="testimonial-card p-4">
                <div class="rating text-warning mb-3">
                    <?php echo str_repeat('&#9733;', (int) $row['rating']); ?>
                </div>
                <p class="mb-3">“<?php echo $feedback; ?>”</p>
                <strong>— <?php echo $patient_name; ?></strong>
            </div>
        </div>
        <?php } ?>
    </div>
</section>
<?php
$sql = "SELECT * FROM tblnews WHERE status = 'Published' ORDER BY news_date DESC, insert_time DESC";
$result = mysqli_query($conn, $sql);
?>
<section class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-4">Latest News &amp; Updates</h2>

        <div class="row g-4">
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                $image = str_replace('../', '', $row['image']);
                $news_title = $row['news_title'];
                $news_date = $row['news_date'];
                $description = $row['description'];
                $status = $row['status'];
                ?>

                <div class="col-md-4">
                    <article class="news-card bg-white p-4">
                        <div class="news-date"><?php echo $news_date; ?></div>
                        <h4 class="mt-2"><?php echo $news_title; ?></h4>
                        <p class="text-muted mb-0"><?php echo $description; ?></p>
                    </article>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<section class="bg-light py-5">
    <div class="container">

        <h2 class="text-center mb-5">Our Services</h2>

        <div class="row g-4">
            <?php
            $service_result = mysqli_query($conn, "SELECT * FROM tblservice WHERE status = 'Active' ORDER BY insert_time DESC");
            if ($service_result && mysqli_num_rows($service_result) > 0):
                while ($service = mysqli_fetch_assoc($service_result)):
                    $service_icon = htmlspecialchars($service['icon'] ?: 'bi bi-heart-pulse', ENT_QUOTES, 'UTF-8');
                    $service_name = htmlspecialchars($service['service_name'], ENT_QUOTES, 'UTF-8');
                    $service_description = htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8');
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card service-card shadow h-100 text-center">
                    <div class="card-body">
                        <i class="<?php echo $service_icon; ?> display-3 text-danger"></i>
                        <h3 class="h4 mt-3"><?php echo $service_name; ?></h3>
                        <p><?php echo $service_description; ?></p>
                    </div>
                </div>
            </div>
            <?php endwhile; else: ?>
            <div class="col-12"><p class="text-center text-muted">Services will be updated soon.</p></div>
            <?php endif; ?>
        </div>

    </div>
</section>

<section class="container py-5">

    <div class="row text-center">

        <div class="col-md-3 mb-3">
            <div class="card shadow">
                <div class="card-body">
                    <h2 class="text-primary">150+</h2>
                    <h3 class="h5">Doctors</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow">
                <div class="card-body">
                    <h2 class="text-success">5000+</h2>
                    <h3 class="h5">Patients</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow">
                <div class="card-body">
                    <h2 class="text-danger">24 &times; 7</h2>
                    <h3 class="h5">Emergency</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow">
                <div class="card-body">
                    <h2 class="text-warning">25+</h2>
                    <h3 class="h5">Departments</h3>
                </div>
            </div>
        </div>

    </div>

</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php include_once('footer.php'); ?>

</body>

</html>
