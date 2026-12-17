<?php include_once('header.php'); ?>

    <section class="bg-primary text-white text-center py-5">
        <div class="container">
            <h1 class="display-5 fw-bold">Our Doctors</h1>
            <p class="lead">Meet Our Experienced Medical Specialists</p>
        </div>
    </section>

    <section class="doctor-search-section py-4">
        <div class="container">
            <div class="row align-items-center g-3">
                <div class="col-md-6">
                    <div class="input-group shadow-sm rounded overflow-hidden">
                        <span class="input-group-text bg-white border-0"><i class="bi bi-search"></i></span>
                        <input type="search" class="form-control border-0 doctor-search" placeholder="Search by name, specialty or availability">
                    </div>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="btn-group" role="group" aria-label="Doctor filters">
                        <button type="button" class="btn btn-outline-primary active" data-filter="All">All</button>
                        <button type="button" class="btn btn-outline-primary" data-filter="Cardiology">Cardiology</button>
                        <button type="button" class="btn btn-outline-primary" data-filter="Neurology">Neurology</button>
                        <button type="button" class="btn btn-outline-primary" data-filter="Pediatrics">Pediatrics</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php
    $doctor_result = mysqli_query($conn, "SELECT * FROM tbldoctor ORDER BY insert_time DESC");
    ?>
    <div class="container py-5">

        <div class="row g-4 doctors-grid">
            <?php if ($doctor_result && mysqli_num_rows($doctor_result) > 0): ?>
                <?php while ($doctor = mysqli_fetch_assoc($doctor_result)):
                    $doctorName = htmlspecialchars($doctor['doctor_name'], ENT_QUOTES, 'UTF-8');
                    $specialization = htmlspecialchars($doctor['specialization'], ENT_QUOTES, 'UTF-8');
                    $department = htmlspecialchars($doctor['department'], ENT_QUOTES, 'UTF-8');
                    $availability = htmlspecialchars($doctor['availability'], ENT_QUOTES, 'UTF-8');
                    $imagePath = str_replace('../', '', $doctor['doctor_image']);
                    $imagePath = $imagePath ?: 'img/img4.jpg';
                ?>
                <div class="col-md-4">
                    <div class="card doctor-card shadow h-100" data-specialty="<?php echo $department; ?>">
                        <img src="<?php echo htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8'); ?>" class="doctor-photo" alt="<?php echo $doctorName; ?>">
                        <div class="card-body text-center">
                            <h4><?php echo $doctorName; ?></h4>
                            <p class="text-primary doctor-specialty"><?php echo $specialization; ?></p>
                            <p>Experience: <?php echo (int) $doctor['experience']; ?> Years</p>
                            <p><i class="bi bi-calendar-check text-success me-1"></i>Availability: <?php echo $availability; ?></p>
                            <a href="appointments.php?doctor=<?php echo rawurlencode($doctor['doctor_name']); ?>&department=<?php echo rawurlencode($doctor['department']); ?>" class="btn btn-primary">Book Appointment</a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
 

            <?php endif; ?>
        </div>

    </div>

    <?php include_once('footer.php'); ?>
