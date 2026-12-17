<?php include_once('header.php'); ?>
    <section class="bg-primary text-white text-center py-5">
        <div class="container">
            <h1 class="display-5 fw-bold">About Our Hospital</h1>
            <p class="lead">Providing Quality Healthcare with Care and Compassion</p>
        </div>
    </section>

    <section class="container py-5">
        <?php 
        $sql = 'select * from tblabout';
        $result = mysqli_query($conn,$sql);
        ?>
        <div class="row align-items-center mb-4">
            <?php 
            while ($row = mysqli_fetch_assoc($result)) {
                $image=str_replace('../','',$row['image']);
                $title=$row['title'];
                $subtitle=$row['subtitle'];
                $description1=$row['description1'];
                $description2=$row['description2'];
            ?>
            <div class="col-lg-6">
                <img src="<?php echo $image; ?>"
                    class="img-fluid rounded shadow" alt="Hospital">
            </div>

            <div class="col-lg-6">
                <h2><?php echo $title; ?></h2>
                <h4><?php echo $subtitle; ?></h4>

                <p>
                    <?php echo $description1; ?>
                </p>

                <p>
                    <?php echo $description2; ?>
                </p>
            </div>
            <?php } ?>

        </div>
    </section>

    <section class="bg-light py-5">
        <div class="container">

            <div class="row">

                <div class="col-md-6">
                    <div class="card shadow h-100">
                        <div class="card-body text-center">

                            <i class="bi bi-bullseye text-primary display-3"></i>

                            <h3 class="mt-3">Our Mission</h3>

                            <p>
                                To provide affordable, accessible, and quality
                                healthcare services through modern medical
                                technology and experienced healthcare professionals.
                            </p>

                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card shadow h-100">
                        <div class="card-body text-center">

                            <i class="bi bi-eye-fill text-success display-3"></i>

                            <h3 class="mt-3">Our Vision</h3>

                            <p>
                                To become one of the most trusted hospitals by
                                delivering excellent patient care, innovation, and
                                medical excellence.
                            </p>

                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <section class="container py-5">

        <h2 class="text-center mb-5">Hospital Facilities</h2>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card shadow text-center p-4">
                    <i class="bi bi-heart-pulse text-danger display-4"></i>
                    <h5 class="mt-3">Emergency Care</h5>
                </div>
            </div>
                   <div class="col-md-4">
                <div class="card shadow text-center p-4">
                    <i class="bi bi-hospital text-success display-4"></i>
                    <h5 class="mt-3">ICU & Wards</h5>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow text-center p-4">
                    <i class="bi bi-clipboard2-pulse text-warning display-4"></i>
                    <h5 class="mt-3">Laboratory</h5>
                </div>
            </div>

        </div>

    </section>

    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-5">Meet Our Expert Doctors</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card shadow h-100">
                        <img src="img/doctor2.jpg" class="card-img-top" alt="Dr. N. Sastri, Cardiologist">
                        <div class="card-body text-center">
                            <h5 class="card-title">Dr. N. Sastri</h5>
                            <p class="text-muted mb-2">Cardiologist</p>
                            <p class="small">Experienced cardiologist offering advanced heart care.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow h-100">
                        <img src="img/doctor1.jpg" class="card-img-top" alt="Dr. Sumit Singh, Neurologist">
                        <div class="card-body text-center">
                            <h5 class="card-title">Dr. Sumit Singh</h5>
                            <p class="text-muted mb-2">Neurologist</p>
                            <p class="small">Expert in brain and nervous system care with patient-first treatment.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow h-100">
                        <img src="img/doctor3.jpeg" class="card-img-top" alt="Dr. Chetan Puram, Orthopedic Specialist">
                        <div class="card-body text-center">
                            <h5 class="card-title">Dr. Chetan Puram</h5>
                            <p class="text-muted mb-2">Orthopedic Specialist</p>
                            <p class="small">Trusted for joint and bone treatment using modern surgical care.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container py-5">
        <h2 class="text-center mb-5">How Our Patient Care Works</h2>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="card shadow h-100 p-4">
                    <i class="bi bi-calendar2-check text-primary display-4"></i>
                    <h5 class="mt-3">Book Appointment</h5>
                    <p class="text-muted">Easy online or call-in booking for faster care.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow h-100 p-4">
                    <i class="bi bi-person-lines-fill text-success display-4"></i>
                    <h5 class="mt-3">Meet Our Team</h5>
                    <p class="text-muted">Personalized consultation with experienced doctors.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow h-100 p-4">
                    <i class="bi bi-heart-pulse text-danger display-4"></i>
                    <h5 class="mt-3">Recover Safely</h5>
                    <p class="text-muted">Follow-up support and recovery guidance for every patient.</p>
                </div>
            </div>
        </div>
    </section>

   
    <section class="container py-5">
        <h2 class="text-center mb-5">Our Achievements</h2>
        <div class="row g-4 text-center achievements-row">
            <div class="col-md-3"><div class="card shadow h-100 p-4 achievement-card"><i class="bi bi-award text-warning display-4"></i><h3 class="mt-3 text-primary">15+</h3><p class="mb-0">Years of trusted care</p></div></div>
            <div class="col-md-3"><div class="card shadow h-100 p-4 achievement-card"><i class="bi bi-people text-success display-4"></i><h3 class="mt-3 text-primary">50,000+</h3><p class="mb-0">Patients cared for</p></div></div>
            <div class="col-md-3"><div class="card shadow h-100 p-4 achievement-card"><i class="bi bi-heart-pulse text-danger display-4"></i><h3 class="mt-3 text-primary">10,000+</h3><p class="mb-0">Successful treatments</p></div></div>
            <div class="col-md-3"><div class="card shadow h-100 p-4 achievement-card"><i class="bi bi-star text-info display-4"></i><h3 class="mt-3 text-primary">4.9/5</h3><p class="mb-0">Patient satisfaction</p></div></div>
        </div>
    </section>

    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-5">Certifications &amp; Standards</h2>
            <div class="row g-4 justify-content-center text-center">
                <div class="col-md-4"><div class="card shadow h-100 p-4"><i class="bi bi-patch-check-fill text-primary display-4"></i><h5 class="mt-3">Quality Healthcare Certified</h5><p class="text-muted mb-0">Our care processes follow recognised healthcare quality standards.</p></div></div>
                <div class="col-md-4"><div class="card shadow h-100 p-4"><i class="bi bi-shield-check text-success display-4"></i><h5 class="mt-3">Patient Safety Excellence</h5><p class="text-muted mb-0">Strong safety, hygiene and infection-control practices across the hospital.</p></div></div>
                <div class="col-md-4"><div class="card shadow h-100 p-4"><i class="bi bi-cpu text-info display-4"></i><h5 class="mt-3">Digital Health Ready</h5><p class="text-muted mb-0">Secure digital records and technology-supported patient services.</p></div></div>
            </div>
        </div>
    </section>

    <section class="bg-light py-5">
        <div class="container">

            <h2 class="text-center mb-5">Why Choose Us?</h2>

            <div class="row text-center">

                <div class="col-md-4">
                    <h4>👨‍⚕️ Expert Doctors</h4>
                    <p>Experienced specialists providing quality treatment.</p>
                </div>

                <div class="col-md-4">
                    <h4>🏥 Modern Equipment</h4>
                    <p>Advanced medical equipment for accurate diagnosis.</p>
                </div>

                <div class="col-md-4">
                    <h4>🕒 24×7 Service</h4>
                    <p>Emergency services available day and night.</p>
                </div>

            </div>

        </div>
    </section>

    <script src="js/script.js"></script>
    <script>
        document.querySelectorAll('a').forEach(function (link) {
            if (link.textContent.trim() === 'Privacy Policy') link.href = 'privacy-policy.php';
        });
    </script>
    <?php include_once('footer.php'); ?>
