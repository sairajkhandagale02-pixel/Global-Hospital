document.addEventListener("DOMContentLoaded", function () {
    const profileButton = document.getElementById('profileMenuButton');
    const profileDropdown = profileButton ? profileButton.closest('.profile-dropdown') : null;

    if (profileButton && profileDropdown) {
        profileButton.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            const isOpen = profileDropdown.classList.toggle('profile-menu-open');
            profileButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        document.addEventListener('click', function (event) {
            if (!profileDropdown.contains(event.target)) {
                profileDropdown.classList.remove('profile-menu-open');
                profileButton.setAttribute('aria-expanded', 'false');
            }
        });
    }

    const currentPage = window.location.pathname.split("/").pop().toLowerCase();
    if (sessionStorage.getItem("globalHospitalLoggedIn") === "true") {
        // Match login.php links even when they contain a query string.
        document.querySelectorAll('a[href*="login.php"]').forEach(function (button) {
            if ((button.getAttribute("href") || "").indexOf("role=admin") !== -1 ||
                button.dataset.profileReady === "true") {
                return;
            }
            button.dataset.profileReady = "true";
            const username = sessionStorage.getItem("globalHospitalUsername") || "User";
            const initial = username.charAt(0).toUpperCase();
            button.innerHTML = '<span class="user-avatar" title="Logged-in user">' + initial + '</span>' +
                '<span class="profile-name">' + username + '</span>' +
                '<i class="bi bi-caret-down-fill ms-1"></i>';
            button.href = "#";
            button.classList.add("profile-button");
            button.setAttribute("aria-label", "Open user menu");
            const menu = document.createElement("div");
            menu.className = "user-menu";
            const logout = document.createElement("a");
            logout.href = "#";
            logout.className = "user-menu-logout";
            logout.innerHTML = '<i class="bi bi-box-arrow-right me-2"></i>Logout';
            menu.appendChild(logout);
            button.parentElement.classList.add("user-menu-wrap");
            button.parentElement.appendChild(menu);
            button.addEventListener("click", function (event) {
                event.preventDefault();
                menu.classList.toggle("show");
            });
            logout.addEventListener("click", function (event) {
                event.preventDefault();
                sessionStorage.removeItem("globalHospitalLoggedIn");
                sessionStorage.removeItem("globalHospitalUsername");
                sessionStorage.removeItem("globalHospitalRole");
                window.location.href = "./index.php";
            });
        });
    }
});

// Make the Privacy Policy link work from every page that uses the shared script.
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll("a").forEach(function (link) {
        if (link.textContent.trim() === "Privacy Policy") {
            link.href = "privacy-policy.php";
        }
        if (link.textContent.trim() === "Terms of Service") {
            link.href = "terms-of-service.php";
        }
    });
});

function setupDoctorFilters() {
    const filterButtons = document.querySelectorAll('.doctor-search-section .btn-group button');
    const searchInput = document.querySelector('.doctor-search-section .doctor-search');
    const cards = document.querySelectorAll('.doctors-grid .doctor-card');
    let currentFilter = 'All';

    if (!cards.length || !filterButtons.length || !searchInput) {
        return;
    }

    function filterDoctors(filter, searchTerm) {
        const normalizedSearch = (searchTerm || '').trim().toLowerCase();

        cards.forEach(function (card) {
            const specialty = card.getAttribute('data-specialty') || '';
            const bodyText = card.textContent.toLowerCase();
            const matchesFilter = filter === 'All' || specialty.toLowerCase() === filter.toLowerCase();
            const matchesSearch = normalizedSearch === '' || bodyText.indexOf(normalizedSearch) !== -1;
            const show = matchesFilter && matchesSearch;
            const wrapper = card.closest('.col-md-4');
            if (wrapper) {
                wrapper.style.display = show ? '' : 'none';
            }
        });
    }

    filterButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            filterButtons.forEach(function (btn) {
                btn.classList.remove('active');
            });
            button.classList.add('active');
            currentFilter = button.getAttribute('data-filter') || 'All';
            filterDoctors(currentFilter, searchInput.value);
        });
    });

    searchInput.addEventListener('input', function () {
        filterDoctors(currentFilter, searchInput.value);
    });

    filterDoctors(currentFilter, searchInput.value);
}

document.addEventListener('DOMContentLoaded', function () {
    setupDoctorFilters();
});

function appointmentValidation() {

    const name = document.getElementById("appointmentName").value.trim();
    const mobile = document.getElementById("appointmentMobile").value.trim();
    const doctor = document.getElementById("appointmentDoctor").value;
    const department = document.getElementById("appointmentDepartment").value;
    const date = document.getElementById("appointmentDate").value;
    const time = document.getElementById("appointmentTime").value;
    const reason = document.getElementById("appointmentReason").value.trim();

    const contactMethodEl = document.getElementById("appointmentContactMethod");
    const appointmentTypeEl = document.getElementById("appointmentType");
    const contactMethod = contactMethodEl ? contactMethodEl.value : '';
    const appointmentType = appointmentTypeEl ? appointmentTypeEl.value : '';

    var letters_expression = /^[A-Za-z\s]+$/;
    var number_expression = /^[0-9]+$/;

    if (name === '') {
        alert("Please Enter Patient Name");
        document.getElementById("appointmentName").focus();
        return false;
    }

    else if (!letters_expression.test(name)) {
        alert("Patient Name should contain only alphabets");
        document.getElementById("appointmentName").value = "";
        document.getElementById("appointmentName").focus();
        return false;
    }

    else if (mobile === '') {
        alert("Please Enter Mobile Number");
        document.getElementById("appointmentMobile").focus();
        return false;
    }

    else if (!number_expression.test(mobile)) {
        alert("Mobile Number should contain only digits");
        document.getElementById("appointmentMobile").value = "";
        document.getElementById("appointmentMobile").focus();
        return false;
    }

    else if (mobile.length != 10) {
        alert("Mobile Number must be 10 digits");
        document.getElementById("appointmentMobile").value = "";
        document.getElementById("appointmentMobile").focus();
        return false;
    }

    else if (doctor === "") {
        alert("Please Select Doctor");
        document.getElementById("appointmentDoctor").focus();
        return false;
    }

    else if (department === "") {
        alert("Please Select Department");
        document.getElementById("appointmentDepartment").focus();
        return false;
    }

    else if (date === "") {
        alert("Please Select Appointment Date");
        document.getElementById("appointmentDate").focus();
        return false;
    }

    else if (time === "") {
        alert("Please Select Appointment Time");
        document.getElementById("appointmentTime").focus();
        return false;
    }

    else if (reason === "") {
        alert("Please Enter Reason for Visit");
        document.getElementById("appointmentReason").focus();
        return false;
    }

    else if (reason.length < 5) {
        alert("Reason must contain at least 5 characters");
        document.getElementById("appointmentReason").focus();
        return false;
    }

    return true;
}

function loadAppointmentRecords() {
    const recordsBody = document.getElementById('appointmentRecordsBody');

    if (!recordsBody) {
        return;
    }

    fetch('getappoinment.php')
        .then(function (response) {
            return response.json();
        })
        .then(function (data) {
            recordsBody.innerHTML = '';

            if (!data.success || !data.appointments.length) {
                const emptyRow = document.createElement('tr');
                emptyRow.innerHTML = '<td colspan="8" class="text-center text-muted py-4">No appointments scheduled for today.</td>';
                recordsBody.appendChild(emptyRow);
                return;
            }

            data.appointments.forEach(function (appointment, index) {
                const row = document.createElement('tr');
                const values = [
                    index + 1,
                    appointment.name,
                    appointment.mobile,
                    appointment.email,
                    appointment.doctor,
                    appointment.department,
                    new Date(appointment.date + 'T' + appointment.time).toLocaleString([], {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    }),
                    appointment.status
                ];

                values.forEach(function (value, valueIndex) {
                    const cell = document.createElement('td');
                    if (valueIndex === 7) {
                        const statusBadge = document.createElement('span');
                        const status = (value || 'Pending').toLowerCase();
                        statusBadge.className = 'badge bg-' + (status === 'confirmed' ? 'success' : (status === 'cancelled' ? 'danger' : 'warning'));
                        statusBadge.textContent = value || 'Pending';
                        cell.appendChild(statusBadge);
                    } else {
                        cell.textContent = value || '-';
                    }
                    row.appendChild(cell);
                });

                recordsBody.appendChild(row);
            });
        })
        .catch(function () {
            recordsBody.innerHTML = '<tr><td colspan="8" class="text-center text-danger py-4">Unable to load appointment records.</td></tr>';
        });
}

function enquiryValidation() {
    const enquiryForm = document.getElementById('enquiryForm');

    if (enquiryForm && enquiryForm.dataset.userLoggedIn !== 'true') {
        alert("Please Login First");
        window.location.href = "login.php?role=user";
        return false;
    }

    const msgEl = document.getElementById('messageBox');

    function showMsg(text, type) {
        if (msgEl) {
            msgEl.className = 'alert ' + (type === 'success' ? 'alert-success' : 'alert-danger');
            msgEl.textContent = text;
            msgEl.classList.remove('d-none');
        } else {
            alert(text);
        }
    }

    const name = document.getElementById("full_name").value.trim();
    const email = document.getElementById("email").value.trim();
    const mobile = document.getElementById("mobile").value.trim();
    const subject = document.getElementById("subject").value.trim();
    const message = document.getElementById("message").value.trim();

    var letters_expression = /^[A-Za-z\s]+$/;
    var number_expression = /^[0-9]+$/;
    var email_expression = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (name === "") {
        showMsg("Please Enter Your Name", 'error');
        document.getElementById("full_name").focus();
        return false;
    }

    if (!letters_expression.test(name)) {
        showMsg("Name should contain only alphabet characters", 'error');
        document.getElementById("full_name").focus();
        return false;
    }

    if (email === "") {
        showMsg("Please Enter Email Address", 'error');
        document.getElementById("email").focus();
        return false;
    }

    if (!email_expression.test(email)) {
        showMsg("Please Enter a Valid Email Address", 'error');
        document.getElementById("email").focus();
        return false;
    }

    if (mobile === "") {
        showMsg("Please Enter Mobile Number", 'error');
        document.getElementById("mobile").focus();
        return false;
    }

    if (!number_expression.test(mobile)) {
        showMsg("Mobile Number should contain only digits", 'error');
        document.getElementById("mobile").focus();
        return false;
    }

    if (mobile.length != 10) {
        showMsg("Mobile Number must be exactly 10 digits", 'error');
        document.getElementById("mobile").focus();
        return false;
    }

    if (subject === "") {
        showMsg("Please Enter Subject", 'error');
        document.getElementById("subject").focus();
        return false;
    }

    if (!letters_expression.test(subject)) {
        showMsg("Subject should contain only alphabet characters", 'error');
        document.getElementById("subject").focus();
        return false;
    }

    if (subject.length < 3) {
        showMsg("Subject must contain at least 3 characters", 'error');
        document.getElementById("subject").focus();
        return false;
    }

    if (message === "") {
        showMsg("Please Enter Your Message", 'error');
        document.getElementById("message").focus();
        return false;
    }

    if (message.length < 10) {
        showMsg("Message must contain at least 10 characters", 'error');
        document.getElementById("message").focus();
        return false;
    }

    return true;
}

function patientValidation() {
    const name = document.getElementById("patientName").value.trim();
    const mobile = document.getElementById("patientMobile").value.trim();
    const age = Number(document.getElementById("patientAge").value);
    const gender = document.getElementById("patientGender").value;
    const bloodGroup = document.getElementById("patientBloodGroup").value;
    const disease = document.getElementById("patientDisease").value.trim();
    const doctor = document.getElementById("patientDoctor").value;
    const address = document.getElementById("patientAddress").value.trim();

    var letters_expression = /^[A-Za-z\s]+$/;
    var number_expression = /^[0-9]+$/;

    if (name === '') {
        alert('Please Enter Your Name');
        document.getElementById("patientName").value = "";
        document.getElementById("patientName").focus();
        return false;
    }
    else if (!letters_expression.test(name)) {
        alert('Name should contain only alphabet characters');
        document.getElementById("patientName").value = "";
        document.getElementById("patientName").focus();
        return false;
    }
    else if (mobile === '') {
        alert('Please Enter Mobile Number');
        document.getElementById("patientMobile").focus();
        return false;
    }
    else if (!number_expression.test(mobile)) {
        alert('Mobile Number field required only Numeric');
        document.getElementById("patientMobile").value = "";
        document.getElementById("patientMobile").focus();
        return false;
    }
    else if (mobile.length != 10) {
        alert('Mobile Number must be 10 digits');
        document.getElementById("patientMobile").value = "";
        document.getElementById("patientMobile").focus();
        return false;
    }
    else if (document.getElementById("patientAge").value === "") {
        alert("Please Enter Age");
        document.getElementById("patientAge").value = "";
        document.getElementById("patientAge").focus();
        return false;
    }
    else if (age < 1 || age > 120) {
        alert("Age must be between 1 and 120.");
        document.getElementById("patientAge").value = "";
        document.getElementById("patientAge").focus();
        return false;
    }
    else if (gender === "") {
        alert("Please Select Gender");
        document.getElementById("patientGender").focus();
        return false;
    }
    else if (bloodGroup === "") {
        alert("Please Select Blood Group");
        document.getElementById("patientBloodGroup").focus();
        return false;
    }
    else if (disease === "") {
        alert("Please Enter Disease");
        document.getElementById("patientDisease").value = "";
        document.getElementById("patientDisease").focus();
        return false;
    }
    else if (!letters_expression.test(disease)) {
        alert("Disease Name should contain only alphabet characters");
        document.getElementById("patientDisease").value = "";
        document.getElementById("patientDisease").focus();
        return false;
    }
    else if (doctor === "") {
        alert("Please Select Doctor");
        document.getElementById("patientDoctor").focus();
        return false;
    }
    else if (address === "") {
        alert("Please Enter Address");
        document.getElementById("patientAddress").focus();
        return false;
    }
    else if (address.length < 10) {
        alert("Address must contain at least 10 characters");
        document.getElementById("patientAddress").focus();
        return false;
    }
    alert("Patient Registration Successful!");
    return true;
}

function syncAppointmentDepartment() {
    const doctorField = document.getElementById("appointmentDoctor");
    const departmentField = document.getElementById("appointmentDepartment");
    const selectedDoctor = doctorField.options[doctorField.selectedIndex];
    const department = selectedDoctor ? selectedDoctor.dataset.department || "" : "";

    departmentField.value = department;
    departmentField.disabled = Boolean(department);
    updateAppointmentSummary();
}

function updateAppointmentSummary() {
    const values = {
        summaryDoctor: document.getElementById("appointmentDoctor")?.value,
        summaryDepartment: document.getElementById("appointmentDepartment")?.value,
        summaryDate: document.getElementById("appointmentDate")?.value,
        summaryTime: document.getElementById("appointmentTime")?.value
    };

    Object.entries(values).forEach(([id, value]) => {
        const summary = document.getElementById(id);
        if (summary) summary.textContent = value || "None selected";
    });
}

function preselectAppointmentDetails() {
    const params = new URLSearchParams(window.location.search);
    const doctor = params.get("doctor");
    const doctorField = document.getElementById("appointmentDoctor");

    if (doctor && doctorField) {
        const doctorOption = Array.from(doctorField.options).find(
            option => option.value === doctor || option.textContent.trim() === doctor
        );

        if (doctorOption) {
            doctorField.value = doctorOption.value;
        }
    }

    syncAppointmentDepartment();
}

document.addEventListener("DOMContentLoaded", function () {
    const appointmentForm = document.getElementById("appointmentForm");
    const patientForm = document.getElementById("patientForm");
    const doctorField = document.getElementById("appointmentDoctor");

    loadAppointmentRecords();

    if (appointmentForm) {
        preselectAppointmentDetails();
    }

    if (doctorField) {
        doctorField.addEventListener("change", syncAppointmentDepartment);
    }

    ["appointmentDepartment", "appointmentDate", "appointmentTime"].forEach(function (id) {
        const field = document.getElementById(id);
        if (field) field.addEventListener("change", updateAppointmentSummary);
    });

    updateAppointmentSummary();

    if (appointmentForm) {
        appointmentForm.addEventListener("submit", function (event) {
            event.preventDefault();

            if (appointmentForm.dataset.userLoggedIn !== "true") {
                alert("Please Login First");
                window.location.href = "login.php?role=user";
                return;
            }

            if (!appointmentValidation()) {
                return;
            }

            const formData = new FormData();
            formData.append("name", document.getElementById("appointmentName").value.trim());
            formData.append("mobile", document.getElementById("appointmentMobile").value.trim());
            formData.append("email", document.getElementById("appointmentEmail").value.trim());
            formData.append("address", document.getElementById("appointmentAddress").value.trim());
            formData.append("doctor", document.getElementById("appointmentDoctor").value);
            formData.append("department", document.getElementById("appointmentDepartment").value);
            formData.append("date", document.getElementById("appointmentDate").value);
            formData.append("time", document.getElementById("appointmentTime").value);
            formData.append("reason", document.getElementById("appointmentReason").value.trim());

            const submitBtn = appointmentForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Booking...';

            fetch("save_appointment.php", {
                method: "POST",
                body: formData
            })
            .then(function (response) {
                return response.json();
            })
            .then(function (data) {
                const msgEl = document.getElementById('appointmentMessage');
                if (msgEl) {
                    msgEl.className = 'alert ' + (data.success ? 'alert-success' : 'alert-danger');
                    msgEl.textContent = data.message;
                    msgEl.classList.remove('d-none');
                } else {
                    alert(data.message);
                }

                if (data.success) {
                    appointmentForm.reset();
                    setTimeout(syncAppointmentDepartment, 0);
                    loadAppointmentRecords();
                }
            })
            .catch(function () {
                const msgEl = document.getElementById('appointmentMessage');
                if (msgEl) {
                    msgEl.className = 'alert alert-danger';
                    msgEl.textContent = 'Something went wrong. Please try again.';
                    msgEl.classList.remove('d-none');
                } else {
                    alert("Something went wrong. Please try again.");
                }
            })
            .finally(function () {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });

        appointmentForm.addEventListener("reset", function () {
            setTimeout(function () {
                syncAppointmentDepartment();
                updateAppointmentSummary();
            }, 0);
        });
    }

    if (patientForm) {
        patientForm.addEventListener("submit", function (event) {
            event.preventDefault();

            if (patientValidation()) {
                patientForm.reset();
            }
        });
    }
    // Enquiry form reset hides the message box
    const enquiryForm = document.getElementById('enquiryForm');
    if (enquiryForm) {
        enquiryForm.addEventListener('reset', function () {
            const msg = document.getElementById('messageBox');
            if (msg) msg.classList.add('d-none');
        });
    }
});
function loginValidation(event) {

    var usernameInput = document.getElementById("username");
    var passwordInput = document.getElementById("password");

    var username = usernameInput.value.trim();
    var password = passwordInput.value;


    function showAlertAndFocus(input, message) {
        alert(message);
        input.value = "";
        setTimeout(function () {
            input.focus();
        }, 0);
    }

    if (username === "") {
        showAlertAndFocus(usernameInput, "Please Enter Username");
        return false;
    } else if (password === "") {
        showAlertAndFocus(passwordInput, "Please Enter Password");
        return false;
    } else {
        return true;
    }

}
function registerValidation(event) {

    const fname = document.getElementById("fname");
    const lname = document.getElementById("lname");
    const email = document.getElementById("email");
    const mobile = document.getElementById("mobile");
    const username = document.getElementById("username");
    const role = document.getElementById("role");
    const password = document.getElementById("password");
    const confirm = document.getElementById("confirm");
    const terms = document.getElementById("terms");

    var letters_expression = /^[A-Za-z\s]+$/;
    var number_expression = /^[0-9]+$/;
    var email_expression = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    var pwd_expression = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&.#])[A-Za-z\d@$!%*?&.#]{6,}$/;

    function showAlert(input, message) {
        alert(message);
        input.value = "";
        setTimeout(function () {
            input.focus();
        }, 0);
    }

    if (fname.value.trim() === "") {

        showAlert(fname, "Please Enter First Name");
        return false;

    } else if (!letters_expression.test(fname.value.trim())) {

        showAlert(fname, "First Name should contain only alphabets");
        return false;

    } else if (lname.value.trim() === "") {

        showAlert(lname, "Please Enter Last Name");
        return false;

    } else if (!letters_expression.test(lname.value.trim())) {

        showAlert(lname, "Last Name should contain only alphabets");
        return false;

    } else if (email.value.trim() === "") {

        showAlert(email, "Please Enter Email");
        return false;

    } else if (!email_expression.test(email.value.trim())) {

        showAlert(email, "Please Enter Valid Email");
        return false;

    } else if (mobile.value.trim() === "") {

        showAlert(mobile, "Please Enter Mobile Number");
        return false;

    } else if (!number_expression.test(mobile.value.trim())) {

        showAlert(mobile, "Mobile Number should contain only digits");
        return false;

    } else if (mobile.value.trim().length !== 10) {

        showAlert(mobile, "Mobile Number must be 10 digits");
        return false;

    } else if (username.value.trim() === "") {

        showAlert(username, "Please Enter Username");
        return false;

    } else if (username.value.trim().length < 4) {

        showAlert(username, "Username must contain at least 4 characters");
        return false;

    } else if (role.value === "") {

        alert("Please Select Role");
        role.focus();
        return false;

    } else if (password.value === "") {

        showAlert(password, "Please Enter Password");
        return false;

    } else if (!pwd_expression.test(password.value)) {

        showAlert(
            password,
            "Password must contain uppercase, lowercase, number, special character and minimum 6 characters"
        );

        return false;

    } else if (confirm.value === "") {

        showAlert(confirm, "Please Enter Confirm Password");
        return false;

    } else if (password.value !== confirm.value) {

        alert("Password and Confirm Password do not match");
        confirm.value = "";
        confirm.focus();

        return false;

    } else if (!terms.checked) {

        alert("Please Accept Terms & Conditions");
        terms.focus();

        return false;

    }

    return true;
}
// Keep the same footer on every page, including pages that only have a legacy footer.
document.addEventListener("DOMContentLoaded", function () {
    if (document.querySelector(".site-footer")) return;

    const footer = document.createElement("footer");
    footer.className = "site-footer";
    footer.innerHTML = `
        <div class="container"><div class="row g-4">
            <div class="col-md-3"><h5>Useful Links</h5><a class="footer-link" href="index.php">Home</a><a class="footer-link" href="about.php">About Us</a><a class="footer-link" href="doctors.php">Doctors</a><a class="footer-link" href="Gallery.php">Gallery</a><a class="footer-link" href="contact.php">Contact</a></div>
            <div class="col-md-3"><h5>Our Services</h5><a class="footer-link" href="departments.php">Emergency Care</a><a class="footer-link" href="departments.php">ICU &amp; Critical Care</a><a class="footer-link" href="departments.php">Laboratory</a><a class="footer-link" href="appointments.php">Appointments</a><a class="footer-link" href="Patients.php">Patient Portal</a></div>
            <div class="col-md-3"><h5>Departments</h5><a class="footer-link" href="departments.php">Cardiology</a><a class="footer-link" href="departments.php">Neurology</a><a class="footer-link" href="departments.php">Orthopedics</a><a class="footer-link" href="departments.php">Pediatrics</a></div>
            <div class="col-md-3"><h5>Contact Us</h5><div class="contact-line"><i class="bi bi-geo-alt-fill"></i><strong>Address:</strong> Narayangaon, Maharashtra</div><div class="contact-line"><i class="bi bi-telephone-fill"></i><strong>Emergency:</strong> 1800-123-4567</div><div class="contact-line"><i class="bi bi-envelope-fill"></i><strong>Email:</strong> globalhospital@email.com</div><div class="mt-3"><a class="social-icon" href="#"><i class="bi bi-facebook"></i></a><a class="social-icon" href="#"><i class="bi bi-instagram"></i></a><a class="social-icon" href="https://wa.me/919999999999"><i class="bi bi-whatsapp"></i></a></div></div>
        </div><div class="footer-bottom text-center"><a class="d-inline-block me-3" href="#">Privacy Policy</a><a class="d-inline-block" href="#">Terms of Service</a><p class="mb-0 mt-3">© 2026 Global Hospital | All Rights Reserved</p></div></div>`;
    document.body.appendChild(footer);
});
