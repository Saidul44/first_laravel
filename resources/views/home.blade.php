
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare Hospital | Quality Healthcare</title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary: #1769e0;
            --dark: #12315b;
            --light: #f3f8ff;
            --text: #64748b;
        }

        body {
            font-family: Arial, sans-serif;
            color: #25344a;
        }

        a {
            text-decoration: none;
        }

        .navbar {
            background: #fff;
            padding: 17px 0;
        }

        .navbar-brand {
            font-size: 25px;
            font-weight: 800;
            color: var(--primary);
        }

        .navbar-nav .nav-link {
            color: #334155;
            font-weight: 600;
            margin: 0 9px;
        }

        .navbar-nav .nav-link:hover {
            color: var(--primary);
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            padding: 11px 23px;
            border-radius: 7px;
        }

        /* Hero */
        .hero {
            background: var(--light);
            padding: 90px 0;
            overflow: hidden;
        }

        .hero h1 {
            font-size: 52px;
            font-weight: 800;
            color: var(--dark);
            line-height: 1.2;
        }

        .hero h1 span {
            color: var(--primary);
        }

        .hero p {
            color: var(--text);
            font-size: 17px;
            line-height: 1.8;
            margin: 22px 0;
        }

        .hero-img {
            width: 100%;
            height: 420px;
            object-fit: cover;
            border-radius: 20px;
        }

        /* General Sections */
        .section-padding {
            padding: 80px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-title span {
            color: var(--primary);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 1px;
        }

        .section-title h2 {
            font-size: 35px;
            font-weight: 800;
            color: var(--dark);
            margin-top: 10px;
        }

        .section-title p {
            color: var(--text);
            max-width: 600px;
            margin: 12px auto 0;
        }

        /* Statistics */
        .stats {
            background: var(--primary);
            color: white;
            padding: 35px 0;
        }

        .stat-item h2 {
            font-size: 35px;
            font-weight: 800;
        }

        .stat-item p {
            margin: 0;
            opacity: .85;
        }

        /* Service Cards */
        .service-card {
            background: white;
            border: 1px solid #e8eef7;
            border-radius: 12px;
            padding: 30px 25px;
            height: 100%;
            transition: .3s;
        }

        .service-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 30px rgba(0,0,0,.08);
        }

        .service-icon {
            width: 60px;
            height: 60px;
            background: #e9f2ff;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .service-card h5 {
            font-weight: 700;
            color: var(--dark);
        }

        .service-card p {
            color: var(--text);
            line-height: 1.7;
        }

        /* About */
        .about-img {
            width: 100%;
            height: 420px;
            object-fit: cover;
            border-radius: 15px;
        }

        .about-content h2 {
            color: var(--dark);
            font-size: 36px;
            font-weight: 800;
        }

        .about-content p {
            color: var(--text);
            line-height: 1.8;
        }

        .check-item {
            margin-bottom: 13px;
            font-weight: 600;
        }

        .check-item i {
            color: #16a34a;
            margin-right: 10px;
        }

        /* Doctors */
        .doctor-card {
            border: 1px solid #e8eef7;
            border-radius: 12px;
            overflow: hidden;
            background: white;
            height: 100%;
            transition: .3s;
        }

        .doctor-card:hover {
            box-shadow: 0 10px 25px rgba(0,0,0,.08);
            transform: translateY(-5px);
        }

        .doctor-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .doctor-info {
            padding: 22px;
            text-align: center;
        }

        .doctor-info h5 {
            font-weight: 700;
            color: var(--dark);
        }

        .doctor-info p {
            color: var(--primary);
            margin-bottom: 12px;
        }

        /* Appointment */
        .appointment-section {
            background: var(--light);
        }

        .appointment-box {
            background: white;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 5px 25px rgba(0,0,0,.04);
        }

        .form-control, .form-select {
            padding: 12px;
            border-color: #dbe3ee;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 .2rem rgba(23,105,224,.1);
        }

        /* Contact */
        .contact-card {
            background: white;
            border: 1px solid #e8eef7;
            padding: 25px;
            border-radius: 12px;
            height: 100%;
        }

        .contact-card i {
            font-size: 28px;
            color: var(--primary);
            margin-bottom: 15px;
        }

        /* Footer */
        footer {
            background: #10294c;
            color: #cbd5e1;
            padding: 60px 0 20px;
        }

        footer h5 {
            color: white;
            font-weight: 700;
            margin-bottom: 20px;
        }

        footer a {
            color: #cbd5e1;
            display: block;
            margin-bottom: 12px;
        }

        footer a:hover {
            color: white;
        }

        .footer-bottom {
            border-top: 1px solid #334a69;
            margin-top: 35px;
            padding-top: 20px;
        }

        @media(max-width: 991px) {
            .hero h1 {
                font-size: 40px;
            }

            .hero-img {
                margin-top: 35px;
                height: 350px;
            }
        }

        @media(max-width: 576px) {
            .hero {
                padding: 55px 0;
            }

            .hero h1 {
                font-size: 34px;
            }

            .section-padding {
                padding: 55px 0;
            }

            .section-title h2 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top shadow-sm">
    <div class="container">

        <a class="navbar-brand" href="#">
            <i class="bi bi-hospital"></i> MediCare
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="#doctors">Doctors</a></li>
                <li class="nav-item"><a class="nav-link" href="#appointment">Appointment</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            </ul>

            <a href="#appointment" class="btn btn-primary">
                Book Appointment
            </a>

        </div>
    </div>
</nav>


<!-- Hero Section -->
<section class="hero" id="home">
    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <span class="badge bg-primary-subtle text-primary px-3 py-2">
                    Welcome to MediCare Hospital
                </span>

                <h1 class="mt-4">
                    Your Health Is Our
                    <span>First Priority</span>
                </h1>

                <p>
                    We provide quality healthcare services with experienced
                    doctors, modern medical equipment and compassionate care.
                    Your health and well-being are our top priorities.
                </p>

                <div class="d-flex gap-3 flex-wrap">
                    <a href="#appointment" class="btn btn-primary">
                        Book Appointment <i class="bi bi-arrow-right"></i>
                    </a>

                    <a href="#services" class="btn btn-outline-primary px-4 py-2">
                        Our Services
                    </a>
                </div>

                <div class="d-flex gap-4 mt-5">
                    <div>
                        <h4 class="fw-bold text-primary mb-0">24/7</h4>
                        <small class="text-muted">Emergency Care</small>
                    </div>

                    <div>
                        <h4 class="fw-bold text-primary mb-0">50+</h4>
                        <small class="text-muted">Expert Doctors</small>
                    </div>

                    <div>
                        <h4 class="fw-bold text-primary mb-0">10K+</h4>
                        <small class="text-muted">Happy Patients</small>
                    </div>
                </div>

            </div>

            <div class="col-lg-6">
                <img class="hero-img"
                    src="https://images.unsplash.com/photo-1624727828489-a1e03b79bba8?w=1000"
                    alt="Hospital medical care">
            </div>

        </div>
    </div>
</section>


<!-- Statistics -->
<section class="stats">
    <div class="container">
        <div class="row text-center g-4">

            <div class="col-6 col-md-3 stat-item">
                <h2>50+</h2>
                <p>Expert Doctors</p>
            </div>

            <div class="col-6 col-md-3 stat-item">
                <h2>250+</h2>
                <p>Hospital Beds</p>
            </div>

            <div class="col-6 col-md-3 stat-item">
                <h2>15+</h2>
                <p>Departments</p>
            </div>

            <div class="col-6 col-md-3 stat-item">
                <h2>10K+</h2>
                <p>Happy Patients</p>
            </div>

        </div>
    </div>
</section>


<!-- About Us -->
<section class="section-padding" id="about">
    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <img class="about-img"
                    src="https://images.unsplash.com/photo-1586773860418-d37222d8fce3?w=1000"
                    alt="Hospital building">
            </div>

            <div class="col-lg-6 about-content">

                <span class="text-primary fw-bold">ABOUT OUR HOSPITAL</span>

                <h2 class="mt-3">
                    Providing The Best Medical Care For Your Family
                </h2>

                <p class="mt-3">
                    MediCare Hospital is committed to delivering exceptional
                    healthcare services. Our experienced medical team uses
                    modern technology to provide personalized treatment
                    for every patient.
                </p>

                <div class="mt-4">
                    <div class="check-item">
                        <i class="bi bi-check-circle-fill"></i>
                        Experienced and professional doctors
                    </div>

                    <div class="check-item">
                        <i class="bi bi-check-circle-fill"></i>
                        Modern medical equipment
                    </div>

                    <div class="check-item">
                        <i class="bi bi-check-circle-fill"></i>
                        24/7 emergency medical services
                    </div>

                    <div class="check-item">
                        <i class="bi bi-check-circle-fill"></i>
                        Affordable healthcare services
                    </div>
                </div>

                <a href="#contact" class="btn btn-primary mt-4">
                    Learn More
                </a>

            </div>
        </div>

    </div>
</section>


<!-- Services -->
<section class="section-padding bg-light" id="services">
    <div class="container">

        <div class="section-title">
            <span>Our Services</span>
            <h2>Our Medical Services</h2>
            <p>
                We offer comprehensive healthcare services to meet
                all your medical needs.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-heart-pulse"></i>
                    </div>
                    <h5>Cardiology</h5>
                    <p>Complete heart care, cardiac diagnosis and treatment by experienced specialists.</p>
                    <a href="#appointment" class="text-primary fw-bold">Learn More →</a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-brain"></i>
                    </div>
                    <h5>Neurology</h5>
                    <p>Advanced diagnosis and treatment of brain and nervous system disorders.</p>
                    <a href="#appointment" class="text-primary fw-bold">Learn More →</a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-bandaid"></i>
                    </div>
                    <h5>Orthopedics</h5>
                    <p>Specialized treatment for bones, joints, muscles and injuries.</p>
                    <a href="#appointment" class="text-primary fw-bold">Learn More →</a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-activity"></i>
                    </div>
                    <h5>General Medicine</h5>
                    <p>Comprehensive medical consultations and general health checkups.</p>
                    <a href="#appointment" class="text-primary fw-bold">Learn More →</a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-person-heart"></i>
                    </div>
                    <h5>Gynecology</h5>
                    <p>Professional women's healthcare, maternity and reproductive health services.</p>
                    <a href="#appointment" class="text-primary fw-bold">Learn More →</a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-eyedropper"></i>
                    </div>
                    <h5>Diagnostic Center</h5>
                    <p>Modern laboratory testing and diagnostic imaging services.</p>
                    <a href="#appointment" class="text-primary fw-bold">Learn More →</a>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- Doctors -->
<section class="section-padding" id="doctors">
    <div class="container">

        <div class="section-title">
            <span>Our Medical Team</span>
            <h2>Meet Our Expert Doctors</h2>
            <p>Our dedicated specialists are here to provide the best care.</p>
        </div>

        <div class="row g-4">

            <div class="col-lg-3 col-md-6">
                <div class="doctor-card">
                    <img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=600" alt="Doctor">
                    <div class="doctor-info">
                        <h5>Dr. Hasan Ahmed</h5>
                        <p>Cardiologist</p>
                        <small class="text-muted">MBBS, MD (Cardiology)</small>
                        <div class="mt-3">
                            <a href="#appointment" class="btn btn-outline-primary btn-sm">Book Appointment</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="doctor-card">
                    <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=600" alt="Doctor">
                    <div class="doctor-info">
                        <h5>Dr. Fatima Islam</h5>
                        <p>Neurologist</p>
                        <small class="text-muted">MBBS, FCPS (Neurology)</small>
                        <div class="mt-3">
                            <a href="#appointment" class="btn btn-outline-primary btn-sm">Book Appointment</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="doctor-card">
                    <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?w=600" alt="Doctor">
                    <div class="doctor-info">
                        <h5>Dr. Kamal Hossain</h5>
                        <p>Medicine Specialist</p>
                        <small class="text-muted">MBBS, FCPS (Medicine)</small>
                        <div class="mt-3">
                            <a href="#appointment" class="btn btn-outline-primary btn-sm">Book Appointment</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="doctor-card">
                    <img src="https://images.unsplash.com/photo-1594824476967-48c8b964273f?w=600" alt="Doctor">
                    <div class="doctor-info">
                        <h5>Dr. Nusrat Jahan</h5>
                        <p>Gynecologist</p>
                        <small class="text-muted">MBBS, FCPS (Gynecology)</small>
                        <div class="mt-3">
                            <a href="#appointment" class="btn btn-outline-primary btn-sm">Book Appointment</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- Appointment -->
<section class="section-padding appointment-section" id="appointment">
    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-5">
                <span class="text-primary fw-bold">ONLINE APPOINTMENT</span>

                <h2 class="fw-bold mt-3" style="font-size:38px;color:#12315b">
                    Book Your Doctor Appointment
                </h2>

                <p class="text-muted mt-3" style="line-height:1.8">
                    Schedule an appointment with our experienced doctors.
                    Fill out the form and our team will contact you to
                    confirm your appointment.
                </p>

                <div class="mt-4">
                    <h5 class="fw-bold">
                        <i class="bi bi-telephone-fill text-primary me-2"></i>
                        Emergency Hotline
                    </h5>
                    <h3 class="text-primary">+880 1700-000000</h3>
                </div>
            </div>

            <div class="col-lg-7">

                <div class="appointment-box">

                    <h4 class="fw-bold mb-4">Appointment Form</h4>

                    <form id="appointmentForm">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" placeholder="Enter your name" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" placeholder="01XXXXXXXXX" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" placeholder="example@email.com">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Select Department</label>
                                <select class="form-select" required>
                                    <option value="">Choose Department</option>
                                    <option>Cardiology</option>
                                    <option>Neurology</option>
                                    <option>Orthopedics</option>
                                    <option>General Medicine</option>
                                    <option>Gynecology</option>
                                    <option>Diagnostic Center</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Appointment Date</label>
                                <input type="date" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Preferred Time</label>
                                <input type="time" class="form-control" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Message</label>
                                <textarea class="form-control" rows="3" placeholder="Describe your problem"></textarea>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100">
                                    Submit Appointment Request
                                    <i class="bi bi-arrow-right ms-2"></i>
                                </button>
                            </div>

                        </div>

                    </form>

                </div>

            </div>
        </div>

    </div>
</section>


<!-- Contact -->
<section class="section-padding" id="contact">
    <div class="container">

        <div class="section-title">
            <span>Get In Touch</span>
            <h2>Contact Our Hospital</h2>
            <p>We are always ready to help you and your family.</p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="contact-card text-center">
                    <i class="bi bi-geo-alt"></i>
                    <h5 class="fw-bold">Our Location</h5>
                    <p class="text-muted mb-0">Dhaka, Bangladesh</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-card text-center">
                    <i class="bi bi-telephone"></i>
                    <h5 class="fw-bold">Phone Number</h5>
                    <p class="text-muted mb-0">+880 1700-000000</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-card text-center">
                    <i class="bi bi-envelope"></i>
                    <h5 class="fw-bold">Email Address</h5>
                    <p class="text-muted mb-0">info@medicare.com</p>
                </div>
            </div>

        </div>

    </div>
</section>


<!-- Footer -->
<footer>
    <div class="container">

        <div class="row g-4">

            <div class="col-lg-4">
                <h4 class="text-white fw-bold">
                    <i class="bi bi-hospital"></i> MediCare
                </h4>

                <p class="mt-3">
                    Providing quality healthcare services with modern
                    technology, experienced doctors and compassionate care.
                </p>

                <div class="d-flex gap-3 mt-4">
                    <a href="#"><i class="bi bi-facebook fs-5"></i></a>
                    <a href="#"><i class="bi bi-instagram fs-5"></i></a>
                    <a href="#"><i class="bi bi-linkedin fs-5"></i></a>
                    <a href="#"><i class="bi bi-youtube fs-5"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-4">
                <h5>Quick Links</h5>
                <a href="#home">Home</a>
                <a href="#about">About Us</a>
                <a href="#services">Services</a>
                <a href="#doctors">Our Doctors</a>
                <a href="#contact">Contact</a>
            </div>

            <div class="col-lg-3 col-md-4">
                <h5>Our Services</h5>
                <a href="#services">Cardiology</a>
                <a href="#services">Neurology</a>
                <a href="#services">Orthopedics</a>
                <a href="#services">General Medicine</a>
                <a href="#services">Diagnostic Center</a>
            </div>

            <div class="col-lg-3 col-md-4">
                <h5>Opening Hours</h5>
                <p>Saturday - Thursday</p>
                <p>Morning: 8:00 AM - 2:00 PM</p>
                <p>Evening: 4:00 PM - 10:00 PM</p>
                <p class="text-info fw-bold">Emergency: 24/7</p>
            </div>

        </div>

        <div class="footer-bottom text-center">
            <p class="mb-0">
                © 2026 MediCare Hospital. All Rights Reserved.
            </p>
        </div>

    </div>
</footer>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Appointment form demo
    document.getElementById('appointmentForm').addEventListener('submit', function(e) {

        e.preventDefault();

        alert('Your appointment request has been submitted successfully!');

        this.reset();

    });

    // Set minimum appointment date to today
    document.querySelector('input[type="date"]').min =
        new Date().toISOString().split('T')[0];
</script>

</body>
</html>
