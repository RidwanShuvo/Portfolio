<?php
// Define site information
$site_title = "Md.Ridwanur Rahman Shuvo - Portfolio Website";
$site_description = "Hi There, I'm Ridwan Shuvo, a web developer with strong technical skills. Take a look at this portfolio website and feel free to connect with me.";
$site_keywords = "Web Developer, Portfolio, MERN Stack, HTML, CSS, JavaScript, PHP, MySQL, MongoDB";

// Process contact form if submitted
$contact_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $contact_message = processContactForm();
}

function processContactForm() {
    // Basic validation and processing
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));
    
    // Validate required fields
    if (empty($name) || empty($email) || empty($message)) {
        return '<div class="alert alert-danger">Please fill all required fields.</div>';
    }
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return '<div class="alert alert-danger">Please enter a valid email address.</div>';
    }
    
    // In a real application, you would send an email here or save to database
    // For now, we'll just return a success message
    return '<div class="alert alert-success">Thank you for your message! I will get back to you soon.</div>';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge" >
  <meta name="viewport" content="width=device-width, initial-scale=1.0" >

  <!-- Primary Meta Tags -->
  <title><?php echo $site_title; ?></title>
  <link rel="shortcut icon" href="assets/img/favicon.ico">
  <meta name="title" content="<?php echo $site_title; ?>">
  <meta name="description" content="<?php echo $site_description; ?>">
  <meta name="keywords" content="<?php echo $site_keywords; ?>">
  <meta name="robots" content="INDEX, FOLLOW">
  <meta name="robots" content="index, follow"/>
  <meta name="p:domain_verify" content="24bac6e1fbf1750de40d59bb788d9dd9"/>
  <meta name="p:domain_verify" content="24bac6e1fbf1750de40d59bb788d9dd9"/>
  <meta name="msvalidate.01" content="1A92FC2EC113F8616A21D76DA684A133" />
  <meta name="yandex-verification" content="fe6a06c57be84984" />
  <meta name="yandex-verification" content="39e29790ebc96010" />
  <meta name="facebook-domain-verification" content="3pkgruuk3kzlsn3jdfehgbd4sem1qb" />
  <meta name="google-site-verification" content="tTMVzrqoAcZ0jIPOokXcTMAEaj5XHbk2aQcAFyjAtf0" />
  <meta name="google-site-verification" content="uziThFIJ1huzKLCKv-DChPbWZTRRFqmmdA6pcA-dqzs" />
  <meta name="google-site-verification" content="fVqw6aziPBBMvC50fkQ3A6y38AhIfhUhfDyIzqqdGTs" />
  <meta name="google-site-verification" content="0xx-nlxp3UCpu_YITeTuMA4ld0Jup5hg69j-QNot0aU" />
  <meta name="google-site-verification" content="YZkjOzwrUSuP4dJNNznzDnp1oGqYsVN9KuQPaZ9Q61o" />
  <meta name="norton-safeweb-site-verification" content="2xno70lnqo1ajcykeat10qud6lat0xlkc2bskxz0k9ma74g0bn-kprra5ev6bwui2s6-2394l0ryopjet7yt3hs8tokilug2cfhocw3r0nlj2t1xx690tgu82t59wtwi" />

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/icofont/icofont.min.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/venobox/venobox.css" rel="stylesheet">
  <link href="assets/vendor/owl.carousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
  
  <style>
    /* Additional custom styles for centering and layout fixes */
    .hero-container {
      text-align: center;
    }
    
    .contact .info {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
    }
    
    .contact .info > div {
      width: 100%;
      margin-bottom: 20px;
    }
    
    .contact iframe {
      width: 100%;
      height: 300px;
      border: 0;
      border-radius: 8px;
    }
    
    .text-center {
      text-align: center;
      margin: 20px 0;
    }
    
    .text-center form {
      display: inline-block;
    }
    
    .profile-icon {
      border-radius: 50%;
      transition: transform 0.3s;
    }
    
    .profile-icon:hover {
      transform: scale(1.1);
    }
    
    .card {
      margin-bottom: 20px;
      border: none;
      border-radius: 10px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    }
    
    .card-content {
      padding: 20px;
    }
  </style>
  
  <script>
  var isNS = (navigator.appName == "Netscape") ? 1 : 0;
  if(navigator.appName == "Netscape") document.captureEvents(Event.MOUSEDOWN||Event.MOUSEUP);
  function mischandler(){
  return false;
  }
  function mousehandler(e){
  var myevent = (isNS) ? e : event;
  var eventbutton = (isNS) ? myevent.which : myevent.button;
  if((eventbutton==2)||(eventbutton==3)) return false;
  }
  document.oncontextmenu = mischandler;
  document.onmousedown = mousehandler;
  document.onmouseup = mousehandler;
  </script>

</head>

<body>

  <!-- ======= Mobile nav toggle button ======= -->
  <button type="button" class="mobile-nav-toggle d-xl-none"><i class="icofont-navigation-menu"></i></button>

  <!-- ======= Header ======= -->
  <header id="header">
    <div class="d-flex flex-column">

      <div class="profile">
        <p><a href="index.php">
          <img src="assets/img/profile-img.jpg" alt="Ridwan Shuvo" class="img-fluid rounded-circle">
          </a></p>
          
        <center><h1 class="text-light"><a href="index.php">Md.Ridwanur Rahman</a></h1></center>
        <div class="social-links mt-3 text-center">
          <a href="https://www.linkedin.com/in/RidwanShuvo" target="_blank" title="LinkedIn @RidwanShuvo" class="linkedin"><i class="bx bxl-linkedin"></i></a>
          <a href="https://github.com/RidwanShuvo" target="_blank" title="GitHub @RidwanShuvo" class="github"><i class="bx bxl-github"></i></a>
          <a href="https://x.com/ridwan_shu90779?t=rGfArgWl679aCzfB--gxKw&s=09" target="_blank" title="Twitter @RidwanShuvo" class="twitter"><i class="bx bxl-twitter"></i></a>
          <a href="https://www.instagram.com/ridwan_shuvo_01" target="_blank" title="Instagram @RidwanShuvo" class="instagram"><i class="bx bxl-instagram"></i></a>
          <a href="https://www.facebook.com/ridwan.shuvo.73" target="_blank" title="Facebook @RidwanShuvo" class="facebook"><i class="bx bxl-facebook"></i></a>
        </div>
      </div>

      <nav class="nav-menu">
        <ul>
          <li><a href="#about"><i class="bx bx-user"></i> <span>About</span></a></li>
          <li><a href="#resume"><i class="bx bx-file"></i> <span>Resume</span></a></li>
          <li><a href="#services"><i class="bx bx-code-block"></i> Projects</a></li>
          <li><a href="#portfolio"><i class="bx bx-award"></i> Certificates</a></li>
          <li><a href="#contact"><i class="bx bx-envelope"></i> Contact</a></li>
        </ul>
      </nav><!-- .nav-menu -->
      <button type="button" class="mobile-nav-toggle d-xl-none"><i class="icofont-navigation-menu"></i></button>

    </div>
  </header><!-- End Header -->

  <!-- ======= Hero Section ======= -->
  <section id="hero" class="d-flex flex-column justify-content-center align-items-center">
    <div class="hero-container" data-aos="fade-in">
      <h2>Welcome to my portfolio</h2>
      <p>I'm <span class="typed" data-typed-items="Md.Ridwanur Rahman Shuvo,Web Developer, Competitive Coder, Engineering Student,Acquiring New Skills"></span></p>
    </div>
  </section><!-- End Hero -->

  <main id="main">

    <!-- ======= About Section ======= -->
    <section id="about" class="about">
      <div class="container">
        <div class="section-title">
          <h2>About</h2>
          <div class="card">
            <div class="card-content">
              <div class="row">
                <div class="col s12 m10"></div>
              </div>
              <ul>
                <li>
                  <p>
                    I am currently pursuing my Bachelor's degree in Computer Science and Engineering at 
                    <strong>Hajee Mohammad Danesh Science and Technology University, Dinajpur</strong>.  
                    I am a passionate <strong>Web Developer</strong> with experience in building dynamic and 
                    responsive applications using the <strong>MERN stack (MongoDB, Express.js, React.js, Node.js)</strong>. On the frontend, I have solid knowledge of <strong>HTML, CSS, JavaScript, React.js, Tailwind CSS, 
                    and Bootstrap</strong>, which helps me create clean and user-friendly interfaces.  
                    I enjoy learning new technologies, improving my problem-solving skills, and working on projects 
                    that solve real-world problems.My goal is to grow as a full-stack developer, contribute to impactful projects, and continue acquiring 
                    new skills to stay updated with the latest trends in technology.
                  </p>
                </li>
                <li>
                  <b>Languages:</b> Python • Java • JavaScript • C • C++ • HTML/CSS • PHP
                </li>
                <li>
                  <b>Databases:</b> MongoDB 
                </li>
                <li>
                  <b>Frameworks:</b> Flask • Django • React.js • Node.js • TensorFlow • PyTorch
                </li>
                <li>
                  <b>Tools & Technologies:</b> Git • Docker • AWS • GCP • Heroku • JIRA
                </li>
                <li>
                  Looking for an opportunity to work in a challenging position combining my skills in Web Development, which provides professional development, interesting experiences and personal growth.
                </li>
                <li><strong>LinkedIn:</strong> <a href="https://www.linkedin.com/in/ridwanshuvo/">LinkedIn.com/RidwanShuvo</a></li>
                <li><strong>GitHub:</strong> <a href="https://github.com/RidwanShuvo">github.com/RidwanShuvo</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section><!-- End About Section -->

    <!-- ======= Skills Section ======= -->
    <section id="skills" class="skills section-bg">
      <div class="container">
        <div class="section-title">
          <h2>Skills</h2>
        </div>

        <div class="row skills-content">
          <div class="col-lg-6" data-aos="fade-up">
            <div class="progress">
              <span class="skill">HTML, CSS, JavaScript <i class="val">90%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div>

            <div class="progress">
              <span class="skill">React.js, Tailwind CSS, Bootstrap <i class="val">85%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div>

            <div class="progress">
              <span class="skill">Node.js & Express.js <i class="val">80%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div>
          </div>

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <div class="progress">
              <span class="skill">MongoDB & MySQL <i class="val">75%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div>

            <div class="progress">
              <span class="skill">C / C++ / Java / Python <i class="val">70%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div>

            <div class="progress">
              <span class="skill">Git & GitHub <i class="val">80%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section><!-- End Skills Section -->

    <!-- ======= Resume Section ======= -->
    <section id="resume" class="resume">
      <div class="container">
        <div class="section-title">
          <h2>Experience</h2>
        </div>
        <div class="row">
          <div class="col-lg-12" data-aos="fade-up">
            <!-- Project / Internship 1 -->
            <div class="card">
              <div class="card-content">
                <div class="row">
                  <div class="col s12 m10"></div>
                </div>
                <ul>
                  <div class="col-md-12 mt-4 mt-md-0 icon-box" data-aos="fade-up">
                    <h4 style="text-align:left;">
                      <a href="#" style="color:#00380d"><b>MERN Stack Projects</b></a>
                    </h4>
                    <h5 style="text-align:left;">Full-Stack Web Developer</h5>
                    <p style="text-align:left;color:rgb(255, 0, 0)">
                      <em>2022 – Present</em>
                    </p>
                    <ul style="text-align:left;">
                      <li>Developed multiple projects using <strong>MongoDB, Express.js, React.js, and Node.js</strong>.</li>
                      <li>Built responsive UIs with <strong>Tailwind CSS, Bootstrap, and React</strong>.</li>
                      <li>Focused on building applications that solve real-world problems and provide user-friendly experiences.</li>
                    </ul>
                  </div>
                </ul>
              </div>
            </div>

            <!-- Project / Open Source -->
            <div class="card">
              <div class="card-content">
                <div class="row">
                  <div class="col s12 m10"></div>
                </div>
                <ul>
                  <div class="col-md-12 mt-4 mt-md-0 icon-box" data-aos="fade-up" data-aos-delay="100">
                    <h4 style="text-align:left;">
                      <a href="https://github.com/RidwanShuvo" target="_blank" style="color:#00410f"><b>Open Source & GitHub</b></a>
                    </h4>
                    <h5 style="text-align:left;">Contributor</h5>
                    <p style="text-align:left;color:rgb(255, 0, 0)">
                      <em>2023 – Present</em>
                </p>
                    <ul style="text-align:left;">
                      <li>Contributed to open-source repositories on GitHub related to web development and problem-solving.</li>
                      <li>Collaborated with developers on <strong>bug fixes, new features, and documentation improvements</strong>.</li>
                    </ul>
                  </div>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section><!-- End Resume Section -->

    <!-- Education section start -->
    <section id="Education" class="Education section-bg">
      <div class="container">
        <div class="section-title">
          <h2>Education</h2>
        </div>

        <div class="row skills-content">
          <div class="col-lg-12" data-aos="fade-up">
            <!-- University -->
            <div class="card">
              <div class="card-content">
                <div class="row">
                  <div class="col s12 m10"></div>
                </div>
                <ul>
                  <div class="col-md-12 mt-4 mt-md-0 icon-box" data-aos="fade-up">
                    <h4 style="text-align:left;">
                      <a href="https://www.hstu.ac.bd/" target="_blank" style="color:#00380d">
                        <b>Hajee Mohammad Danesh Science and Technology University, Dinajpur-5200</b>
                      </a>
                    </h4>
                    <h5 style="text-align:left;">B.Sc. in Computer Science and Engineering</h5>
                    <p style="text-align:left;color:rgb(255, 0, 0)"><em>2021 – Present (Expected Graduation: 2026)</em></p>
                    <ul style="text-align:left;">
                      <li>Currently pursuing undergraduate studies in Computer Science and Engineering.</li>
                    </ul>
                  </div>
                </ul>
              </div>
            </div>

            <!-- College/School (Optional) -->
            <div class="card">
              <div class="card-content">
                <div class="row">
                  <div class="col s12 m10"></div>
                </div>
                <ul>
                  <div class="col-md-12 mt-4 mt-md-0 icon-box" data-aos="fade-up" data-aos-delay="100">
                    <h4 style="text-align:left;">
                      <a href="https://jvbs.edu.bd/" target="_blank" style="color:#00380d">
                        <b>Jaflong Valley Boarding School</b>
                      </a>
                    </h4>
                    <h5 style="text-align:left;">Higher Secondary Certificate (Science)</h5>
                    <p style="text-align:left;color:rgb(255, 0, 0)"><em>Passing Year: 2020</em></p>
                    <ul style="text-align:left;">
                      <li>Group: Science</li>
                      <li>Result: 5.00</li>
                    </ul>
                  </div>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section><!-- End Education Section -->

    <div class="text-center">
      <form action="assets\img\portfolio\Md.Ridwanur Rahman Shuvo_Frontend Developer.pdf" target="_blank">
        <input style="color:rgb(255, 0, 0); font-size:20px; padding: 10px 20px; border-radius: 5px; border: none; background-color: #f0f0f0; cursor: pointer;" type="submit" value="Download RESUME"/>
      </form>
    </div>

    <!-- ======= Projects Section ======= -->
    <section id="services" class="services">
      <div class="container">
        <div class="section-title">
          <h2>Projects</h2>
        </div>

        <div class="row">
          <!-- Research Portal Front -->
          <div class="col-lg-4 col-md-6 icon-box" data-aos="fade-up">
            <div class="icon"><i class="icofont-research"></i></div>
            <h4 class="title">
              <a href="https://github.com/RidwanShuvo/ResearchPortalFront" target="_blank">
                Research Portal
              </a>
            </h4>
            <p class="description">
              A research portal frontend built with modern web technologies, enabling users to explore, manage, and collaborate on research projects.
            </p>
          </div>

          <!-- FundRaise -->
          <div class="col-lg-4 col-md-6 icon-box" data-aos="fade-up" data-aos-delay="100">
            <div class="icon"><i class="icofont-handshake-deal"></i></div>
            <h4 class="title">
              <a href="https://github.com/RidwanShuvo/FundRaise" target="_blank">
                FundRaise
              </a>
            </h4>
            <p class="description">
              A crowdfunding platform where users can create campaigns and raise funds for causes, built with React and backend integration.
            </p>
          </div>

          <!-- GoTrip -->
          <div class="col-lg-4 col-md-6 icon-box" data-aos="fade-up" data-aos-delay="200">
            <div class="icon"><i class="icofont-travelling"></i></div>
            <h4 class="title">
              <a href="https://github.com/RidwanShuvo/Gotrip-main" target="_blank">
                GoTrip
              </a>
            </h4>
            <p class="description">
              A travel booking and management web app that helps users plan and organize trips with interactive features.
            </p>
          </div>

          <!-- Netflix Clone -->
          <div class="col-lg-4 col-md-6 icon-box" data-aos="fade-up" data-aos-delay="300">
            <div class="icon"><i class="icofont-ui-movie"></i></div>
            <h4 class="title">
              <a href="https://github.com/RidwanShuvo/NetflixClone" target="_blank">
                Netflix Clone
              </a>
            </h4>
            <p class="description">
              A Netflix-inspired clone application with movie browsing, trailers, and dynamic UI, built using ReactJS and API integration.
            </p>
          </div>

          <!-- FinGuard -->
          <div class="col-lg-4 col-md-6 icon-box" data-aos="fade-up" data-aos-delay="400">
            <div class="icon"><i class="icofont-shield"></i></div>
            <h4 class="title">
              <a href="https://github.com/RidwanShuvo/FinGuard" target="_blank">
                FinGuard
              </a>
            </h4>
            <p class="description">
              A financial management and security app designed to help users track expenses, manage budgets, and secure transactions.
            </p>
          </div>
        </div>
      </div>
    </section><!-- End Projects Section -->

    <!-- Certificates Section -->
    <section id="portfolio" class="portfolio section-bg">
      <div class="container">
        <div class="section-title">
          <h2>Certificates</h2>
        </div>

        <div class="row">
          <!-- Certificate Card 1 -->
          <div class="col-lg-4 col-md-6 icon-box" data-aos="fade-up">
            <div class="icon"><i class="icofont-certificate-alt-1"></i></div>
            <h4 class="title"><a href="assets/img/portfolio/certificate.pdf" target="_blank">Frontend Developing</a></h4>
            <p class="description">Completed from Creative IT Institute</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ======= Coding Profiles Section ======= -->
    <section id="coding-profiles" class="coding-profiles section-bg">
      <div class="container">
        <div class="section-title">
          <h2>Coding Profiles</h2>
          <p><b style="color:blue;">RidwanShuvo</b> on GitHub and Netlify.</p>
        </div>

        <div class="row justify-content-center">
          <!-- GitHub -->
          <div class="col-lg-3 col-md-4 col-6 text-center" data-aos="fade-up">
            <a href="https://github.com/RidwanShuvo" target="_blank">
              <img src="assets/img/testimonials/testimonials-2.jpg" class="profile-icon" alt="GitHub - RidwanShuvo" style="width:100px;height:100px;">
              <h4 style="color:blue;margin-top:10px;">GITHUB ⇗</h4>
            </a>
          </div>

          <!-- Netlify -->
          <div class="col-lg-3 col-md-4 col-6 text-center" data-aos="fade-up" data-aos-delay="100">
            <a href="https://app.netlify.com/teams/ridwanshuvo/projects" target="_blank">
              <img src="assets/img/testimonials/testimonials-6.png" class="profile-icon" alt="Netlify - RidwanShuvo" style="width:100px;height:100px;">
              <h4 style="color:blue;margin-top:10px;">NETLIFY ⇗</h4>
            </a>
          </div>
        </div>
      </div>
    </section><!-- End Coding Profiles Section -->

    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact">
      <div class="container">
        <div class="section-title">
          <h2>Contact</h2>
          <p>Discuss a project or just want to say hi? My Inbox is open for all.</p>
          <?php echo $contact_message; ?>
        </div>

        <div class="row" data-aos="fade-in">
          <div class="col-lg-8 mx-auto d-flex align-items-stretch">
            <div class="info">
              <div class="address">
                <i class="icofont-google-map"></i>
                <h4>Location:</h4>
                <p>Basherhat, Dinajpur, Rangpur</p>
              </div>

              <div class="email">
                <i class="icofont-envelope"></i>
                <h4>Email:</h4>
                <p><a href="mailto:ridwanshuvo38@gmail.com">ridwanshuvo38@gmail.com</a></p>
              </div>
 
              <div class="phone">
                <i class="icofont-phone"></i>
                <h4>Call:</h4>
                <p>+8801795454044</p>
              </div>

              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d5084.430571056528!2d88.65035151487601!3d25.69663111488295!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39e4ad0c95a61c85%3A0x22c94a2b33a846e4!2sBashar%20Hat!5e0!3m2!1sen!2sbd!4v1755934398606!5m2!1sen!2sbd" frameborder="0" style="border:0; width: 100%; height: 300px;" allowfullscreen></iframe>
            </div>
          </div>
        </div>
      </div>
    </section><!-- End Contact Section -->
  </main><!-- End #main -->

  <a href="#" class="back-to-top"><i class="icofont-simple-up"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/jquery/jquery.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/jquery.easing/jquery.easing.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/waypoints/jquery.waypoints.min.js"></script>
  <script src="assets/vendor/counterup/counterup.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/venobox/venobox.min.js"></script>
  <script src="assets/vendor/owl.carousel/owl.carousel.min.js"></script>
  <script src="assets/vendor/typed.js/typed.min.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  
  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>