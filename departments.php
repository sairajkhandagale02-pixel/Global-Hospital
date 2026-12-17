<?php include_once('header.php'); ?>

<section class="hero text-center py-5 bg-light">
    <div class="container">
        <h1 class="display-4 fw-bold">Hospital Departments</h1>
        <p class="lead mx-auto">Explore our specialized medical departments and choose the right care for your needs.</p>
        <div class="d-flex justify-content-center gap-2 flex-wrap mt-4">
            <a href="#departments" class="btn btn-outline-primary">All Departments</a>
            <a href="#services" class="btn btn-outline-primary">Services</a>
            <a href="#booking" class="btn btn-outline-primary">How to Book</a>
        </div>
    </div>
</section>
 <?php 
    $sql = 'select * from tbldepartment';
    $result = mysqli_query($conn,$sql);
    ?>
<section id="departments" class="container py-5">
    <div class="row g-4">
        <?php 
            while ($row = mysqli_fetch_assoc($result)) {
                $image=str_replace('../','',$row['image']);
                $department_name=$row['department_name'];
                $department_icon=$row['department_icon'];
                $department_description=$row['department_description'];
                $services=$row['services'];
                $doctor_name=$row['doctor_name'];
                $opening_hours=$row['opening_hours'];
                $status=$row['status'];
               
            ?>
        <div class="col-md-3">
            <div class="card department-card shadow h-100 text-center p-4">
                <i class="<?php echo $department_icon; ?> department-icon text-danger"></i>
                <h4 class="mt-3"><?php echo $department_name; ?></h4>
                <p><?php echo $department_description; ?></p>
                <p><?php echo $services; ?></p>
                <div class="d-flex justify-content-center gap-2 mt-3">
                    <a href="#cardiology" class="btn btn-outline-primary btn-sm">Learn More</a>
                    <a href="appointments.php?department=Cardiology" class="btn btn-primary btn-sm">Book Appointment</a>
                </div>
            </div>
        </div>
        <?php } ?>
       
    </div>
</section>

<section id="services" class="container py-5">
    <h2 class="text-center mb-4">Department Services &amp; Specialists</h2>
    <div class="row g-4">
        <div class="col-lg-4" id="cardiology">
            <div class="card shadow-sm h-100 p-4">
                <h4>Cardiology</h4>
                <p>Expert care for heart and vascular conditions.</p>
                <ul class="list-unstyled">
                    <li>• ECG &amp; stress test</li>
                    <li>• Heart consultation</li>
                    <li>• Cardiac monitoring</li>
                    <li>• Angiography support</li>
                </ul>
                <p class="mb-0"><strong>Lead Doctor:</strong> Dr. N. Sastri</p>
            </div>
        </div>
        <div class="col-lg-4" id="neurology">
            <div class="card shadow-sm h-100 p-4">
                <h4>Neurology</h4>
                <p>Care for brain, spine and nervous system disorders.</p>
                <ul class="list-unstyled">
                    <li>• Stroke care</li>
                    <li>• EEG diagnostics</li>
                    <li>• Migraine management</li>
                    <li>• Neuro rehabilitation</li>
                </ul>
                <p class="mb-0"><strong>Lead Doctor:</strong> Dr. Sumit Singh</p>
            </div>
        </div>
        <div class="col-lg-4" id="orthopedics">
            <div class="card shadow-sm h-100 p-4">
                <h4>Orthopedics</h4>
                <p>Advanced care for bones, joints and mobility.</p>
                <ul class="list-unstyled">
                    <li>• Fracture treatment</li>
                    <li>• Joint replacement</li>
                    <li>• Physiotherapy support</li>
                    <li>• Sports injury care</li>
                </ul>
                <p class="mb-0"><strong>Lead Doctor:</strong> Dr. Chetan Puram</p>
            </div>
        </div>
        <div class="col-lg-4" id="pediatrics">
            <div class="card shadow-sm h-100 p-4">
                <h4>Pediatrics</h4>
                <p>Comprehensive child healthcare and wellness.</p>
                <ul class="list-unstyled">
                    <li>• Child wellness checks</li>
                    <li>• Vaccinations</li>
                    <li>• Nutrition counseling</li>
                    <li>• Pediatric emergencies</li>
                </ul>
                <p class="mb-0"><strong>Lead Doctor:</strong> Dr. N.P. Singh</p>
            </div>
        </div>
        <div class="col-lg-4" id="ent">
            <div class="card shadow-sm h-100 p-4">
                <h4>ENT</h4>
                <p>Specialized treatment for ear, nose and throat care.</p>
                <ul class="list-unstyled">
                    <li>• Hearing assessment</li>
                    <li>• Sinus treatment</li>
                    <li>• Allergy care</li>
                    <li>• Throat surgery support</li>
                </ul>
                <p class="mb-0"><strong>Lead Doctor:</strong> Dr. N. Vishnu Swaroop Reddy</p>
            </div>
        </div>
        <div class="col-lg-4" id="general-medicine">
            <div class="card shadow-sm h-100 p-4">
                <h4>General Medicine</h4>
                <p>Primary care and comprehensive medical consultation.</p>
                <ul class="list-unstyled">
                    <li>• Routine checkups</li>
                    <li>• Chronic disease care</li>
                    <li>• Infection management</li>
                    <li>• Preventive health screening</li>
                </ul>
                <p class="mb-0"><strong>Lead Doctor:</strong> General Physician Team</p>
            </div>
        </div>
        <div class="col-lg-4" id="icu">
            <div class="card shadow-sm h-100 p-4">
                <h4>ICU</h4>
                <p>24&nbsp;&times;&nbsp;7 intensive care with advanced monitoring.</p>
                <ul class="list-unstyled">
                    <li>• Critical care support</li>
                    <li>• Life support systems</li>
                    <li>• Post-operative monitoring</li>
                    <li>• Multi-disciplinary care</li>
                </ul>
                <p class="mb-0"><strong>Lead Doctor:</strong> On-call critical care specialists</p>
            </div>
        </div>
        <div class="col-lg-4" id="emergency">
            <div class="card shadow-sm h-100 p-4">
                <h4>Emergency</h4>
                <p>Immediate response and ambulance services for emergencies.</p>
                <ul class="list-unstyled">
                    <li>• 24&nbsp;&times;&nbsp;7 emergency care</li>
                    <li>• Ambulance support</li>
                    <li>• Trauma response</li>
                    <li>• Rapid diagnostics</li>
                </ul>
                <p class="mb-0"><strong>Lead Doctor:</strong> Emergency response team</p>
            </div>
        </div>
    </div>
</section>

<section id="booking" class="container py-5 bg-light rounded-4">
    <h2 class="text-center mb-4">How to Book an Appointment</h2>
    <div class="row g-4 text-center">
        <div class="col-md-3">
            <div class="p-4 border rounded h-100">
                <i class="bi bi-search fs-1 text-primary"></i>
                <h5 class="mt-3">Choose a Department</h5>
                <p>Select the specialty that matches your medical need.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-4 border rounded h-100">
                <i class="bi bi-people fs-1 text-success"></i>
                <h5 class="mt-3">Pick a Doctor</h5>
                <p>Choose from our experienced team or use the recommended specialist.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-4 border rounded h-100">
                <i class="bi bi-calendar-check fs-1 text-danger"></i>
                <h5 class="mt-3">Select Date &amp; Time</h5>
                <p>Book a slot that fits your schedule using the online form.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-4 border rounded h-100">
                <i class="bi bi-check2-circle fs-1 text-warning"></i>
                <h5 class="mt-3">Confirm Your Visit</h5>
                <p>Receive your appointment details and prepare for your consultation.</p>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <h2 class="text-center mb-4">Why Our Departments?</h2>
    <div class="row g-4 text-center">
        <div class="col-md-3">
            <div class="p-4 border rounded h-100">
                <i class="bi bi-person-badge fs-1 text-primary"></i>
                <h5 class="mt-3">Specialist Care</h5>
                <p>Qualified specialists available across every team.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-4 border rounded h-100">
                <i class="bi bi-shield-lock fs-1 text-success"></i>
                <h5 class="mt-3">Safe Treatment</h5>
                <p>High quality standards and modern hospital safety.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-4 border rounded h-100">
                <i class="bi bi-gear-wide-connected fs-1 text-info"></i>
                <h5 class="mt-3">Advanced Technology</h5>
                <p>Latest diagnostic and treatment equipment.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-4 border rounded h-100">
                <i class="bi bi-clock fs-1 text-danger"></i>
                <h5 class="mt-3">24/7 Support</h5>
                <p>Emergency and critical care available around the clock.</p>
            </div>
        </div>
    </div>
</section>

<footer class="text-center py-4 bg-white border-top">
    <div class="container">
        <p class="mb-0">&copy; 2026 Global Hospital | All Rights Reserved</p>
    </div>
</footer>

<?php include_once('footer.php'); ?>
<script src="js/script.js"></script>
</body>

</html>