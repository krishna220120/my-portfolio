



<!DOCTYPE html>
<html>
<head>
    <title>Krishna Portfolio</title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    >

    <!-- Font Awesome -->

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    />

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f5f7ff;
        }

        /* Navbar */

        .navbar{
            background:white;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand{
            font-size:30px;
            font-weight:bold;
            color:#5b4dff !important;
        }

        .nav-link{
            font-size:18px;
            margin-left:15px;
            color:#111827 !important;
        }

        /* Hero */

        .hero{
            width:100%;
            /* min-height:100vh; */
            display:flex;
            justify-content:center;
            align-items:center;
            padding:80px 0;
        }

        .hero-text h1{
            font-size:65px;
            font-weight:bold;
            color:#111827;
        }

        .hero-text h2{
            font-size:35px;
            color:#5b4dff;
            margin:20px 0;
        }

        .hero-text p{
            font-size:20px;
            color:#6b7280;
            line-height:35px;
        }

        .btn-main{
            background:#5b4dff;
            color:white;
            padding:12px 30px;
            border:none;
            border-radius:10px;
            text-decoration:none;
            font-size:18px;
            margin-right:15px;
        }

        .btn-main:hover{
            background:#4338ca;
            color:white;
        }

        .hero-image img{
            width:100%;
            border-radius:20px;
        }

        /* Section */

        section{
            padding:80px 0;
        }

        .section-title{
            text-align:center;
            margin-bottom:50px;
        }

        .section-title h1{
            font-size:50px;
            color:#111827;
            font-weight:bold;
        }

        /* About */

  .about-box{
    background:white;
    padding:50px;
    border-radius:20px;
    box-shadow:0 5px 25px rgba(0,0,0,0.1);
}

.about-box p{
    font-size:19px;
    line-height:35px;
    color:#4b5563;
}

.about-box strong{
    color:#5b4dff;
}

        /* Skills */

       .skill-card{
    background:white;
    padding:40px 20px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 5px 25px rgba(0,0,0,0.08);
    transition:0.3s;
    margin-bottom:30px;
    height:100%;
}

.skill-card:hover{
    transform:translateY(-10px);
}

.skill-card i{
    font-size:60px;
    color:#5b4dff;
    margin-bottom:20px;
}

.skill-card h3{
    font-size:30px;
    font-weight:700;
    color:#111827;
}
        /* Projects */

#projects{
    background:#f5f7ff;
    padding:80px 0;
}

.project-card{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    transition:0.3s;
    margin-bottom:30px;
    height:100%;
    display:flex;
    flex-direction:column;
}

.project-card:hover{
    transform:translateY(-8px);
}

.project-card img{
    width:100%;
    height:220px;
    /* object-fit:cover; */
    background:#212529;
    padding:10px;
    border-bottom:1px solid #eee;
}

.project-content{
    padding:25px;
    flex:1;
    display:flex;
    flex-direction:column;
}

.project-content h3{
    font-size:28px;
    font-weight:700;
    margin-bottom:15px;
    color:#111827;
}

.project-content p{
    color:#6b7280;
    line-height:28px;
    font-size:16px;
}

.section-title h1{
    font-size:55px;
    font-weight:700;
    margin-bottom:50px;
    color:#111827;
    text-align:center;
}
        /* Contact */

      #contact{
    padding:100px 0;
    background:#f5f7ff;
}

.contact-wrapper{
    margin-top:50px;
}

.contact-card{
    background:white;
    padding:40px 30px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 5px 25px rgba(0,0,0,0.08);
    transition:0.3s;
    margin-bottom:30px;
    height:100%;
}

.contact-card:hover{
    transform:translateY(-10px);
}

.contact-icon{
    width:80px;
    height:80px;
    background:linear-gradient(135deg,#6c63ff,#4f46e5);
    color:white;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    margin:0 auto 25px;
    font-size:30px;
}

.contact-card h3{
    font-size:30px;
    font-weight:700;
    margin-bottom:15px;
    color:#111827;
}

.contact-card p{
    color:#6b7280;
    font-size:18px;
    line-height:30px;
}

.section-title h1{
    font-size:55px;
    font-weight:700;
    text-align:center;
    color:#111827;
}

.contact-link{
    text-decoration:none;
    color:#5b4dff;
    font-weight:600;
    transition:0.3s;
}

.contact-link:hover{
    color:#4338ca;
}
        /* Footer */

        footer{
            background:#111827;
            color:white;
            text-align:center;
            padding:20px;
        }

        @media(max-width:768px){

            .hero-text h1{
                font-size:45px;
            }

            .hero-text h2{
                font-size:28px;
            }

            .hero-text p{
                font-size:18px;
            }

            .section-title h1{
                font-size:40px;
            }

            .hero-image{
                margin-top:40px;
            }

        }

      .btn-main{
    background:linear-gradient(135deg,#6c63ff,#4f46e5);
    color:white;
    padding:14px 28px;
    border:none;
    border-radius:14px;
    text-decoration:none;
    font-size:17px;
    font-weight:600;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    transition:0.3s ease;
    box-shadow:0 5px 15px rgba(92,99,255,0.3);
}

.btn-main:hover{
    background:linear-gradient(135deg,#4f46e5,#4338ca);
    transform:translateY(-3px);
    color:white;
    box-shadow:0 8px 20px rgba(92,99,255,0.4);
}

    </style>

</head>
<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg fixed-top">

    <div class="container">

        <a class="navbar-brand" href="#">
            Krishna Rohit
        </a>

        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="#home">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#about">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#skills">Skills</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#projects">Projects</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#contact">Contact</a>
                </li>
                <a
                href="{{ asset('resume.pdf') }}"
                download
                class="btn-main"
                >
                <i class="fa-solid fa-download"></i>
                Resume
                </a>

            </ul>

        </div>

    </div>

</nav>

<!-- Hero -->

<section class="hero" id="home">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <div class="hero-text">

                   <h1>Hi, I'm Krishna 👋</h1>

                    <h2>PHP Laravel & CodeIgniter Developer</h2>

                    <p>
                        Passionate Web Developer with
                        3.6 years of experience in
                        PHP, Laravel, CodeIgniter,
                        React JS, REST API development,
                        and responsive web applications.
                        Skilled in building scalable,
                        secure, and user-friendly web solutions.
                    </p>

                    <div class="mt-4">

                        <a href="#contact" class="btn-main">
                            Contact Me
                        </a>

                        <a href="#projects" class="btn-main">
                            My Projects
                        </a>

                       

                    </div>

                </div>

            </div>

            <div class="col-lg-6">

                <div class="hero-image">

                    <img
                      src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=1000"
                    >

                </div>

            </div>

        </div>

    </div>

</section>

<!-- About -->

<section id="about">

    <div class="container">

        <div class="section-title">
            <h1>About Me</h1>
        </div>

        <div class="about-box">

           <p>
                Hello! I'm <strong>Krishna Rohit</strong>,
                a passionate and dedicated
                <strong>PHP Laravel Developer</strong>
                with <strong>3.6 years of experience</strong>
                in developing modern web applications,
                REST APIs, and responsive user interfaces.
            </p>

            <br>

            <p>
                I specialize in building scalable and
                secure applications using
                <strong>Laravel</strong>,
                <strong>CodeIgniter</strong>,
                <strong>MySQL</strong>,
                 <strong>React JS</strong>,
                and modern frontend technologies.
            </p>

            <br>

            <p>
                I have worked on multiple real-world projects
                including authentication systems,
                Third Party Integrations,
                Payment Gateways,
                API integrations,
                and admin dashboards.
            </p>

            <br>

            <p>
                I enjoy solving problems,
                learning new technologies,
                and creating user-friendly,
                high-performance web applications.
            </p>

        </div>

    </div>

</section>

<!-- Skills -->

<section id="skills">

    <div class="container">

        <div class="section-title">
            <h1>My Skills</h1>
        </div>

        <div class="row  g-4">
           <div class="col-md-3">
                <div class="skill-card">
                    <i class="fa-brands fa-php"></i>
                    <h3>PHP</h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="skill-card">
                    <i class="fa-brands fa-laravel"></i>
                    <h3>Laravel</h3>
                </div>
            </div>
            <div class="col-md-3">

            <div class="skill-card">

                <i class="fa-solid fa-code"></i>

                <h3>CodeIgniter</h3>

            </div>

        </div>

            <div class="col-md-3">
                <div class="skill-card">
                    <i class="fa-brands fa-react"></i>
                    <h3>React JS</h3>
                </div>
            </div>


            <div class="col-md-3">
                <div class="skill-card">
                    <i class="fa-solid fa-database"></i>
                    <h3>MySQL</h3>
                </div>
            </div>
            <div class="col-md-3">

            <div class="skill-card">

                <i class="fa-brands fa-html5"></i>

                <h3>HTML</h3>

            </div>

        </div>


        <div class="col-md-3">

            <div class="skill-card">

                <i class="fa-brands fa-css3-alt"></i>

                <h3>CSS</h3>

            </div>

        </div>
        <div class="col-md-3">

        <div class="skill-card">

            <i class="fa-brands fa-js"></i>

            <h3>JavaScript</h3>

        </div>

    </div>
    <div class="col-md-3">

    <div class="skill-card">

        <i class="fa-brands fa-bootstrap"></i>

        <h3>Bootstrap</h3>

    </div>

</div>
        </div>

    </div>

</section>

<!-- Projects -->

<section id="projects">

    <div class="container">

        <div class="section-title">
            <h1>My Projects</h1>
        </div>

        <div class="row">
            <div class="col-lg-4">

    <div class="project-card">

        <a
          href="https://bhaikakauniv.edu.in/"
          target="_blank"
        >

            <img
              src="{{ asset('images/bhaikaka_logo_new.png') }}"
              alt="Bhaikaka University Website"
            >

        </a>

        <div class="project-content">

            <h3>Bhaikaka University Website</h3>

            <p>
                Modern university website developed
                with responsive design,
                educational information management,
                and professional user interface.
            </p>

        </div>

    </div>

</div>
<div class="col-lg-4">

    <div class="project-card">

        <a
          href="https://20microns.com"
          target="_blank"
        >

            <img
              src="{{ asset('images/20microns.png') }}"
              alt="20 Microns Website"
            >

        </a>

        <div class="project-content">

            <h3>20 Microns Website</h3>

            <p>
                Professional industrial minerals
                and chemicals company website
                developed with responsive UI,
                corporate design,
                and product showcase features.
            </p>

        </div>

    </div>

</div>

<div class="col-lg-4">

    <div class="project-card">

        <a
          href="https://www.jcgroup.org/"
          target="_blank"
        >

            <img
              src="{{ asset('images/jcgroup.png') }}"
              alt="JC Group Website"
            >

        </a>

        <div class="project-content">

            <h3>JC Group Website</h3>

            <p>
                Professional corporate business website
                developed with responsive design,
                company profile management,
                and modern user interface.
            </p>

        </div>

    </div>

</div>
            <div class="col-lg-4">

                <div class="project-card">

                  <a
                    href="https://coralpt.com"
                    target="_blank"
                    >

                        <img
                        src="{{ asset('images/coralpt-logo.svg') }}"
                        alt="CoralPT Website"
                        >

                    </a>


                    <div class="project-content">

                     <h3>CoralPT Website</h3>

                        <p>
                            Corporate industrial website developed
                            with modern responsive design,
                            product showcase,
                            and professional UI.
                        </p>

                      
                    </div>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="project-card">

                     <a
                        href="https://shreelight.com"
                        target="_blank"
                        >

                            <img
                            src="{{ asset('images/shreelight-logo.svg') }}"
                            alt="ShreeLight Website"
                            >

                        </a>

                    <div class="project-content">

                         <h3>ShreeLight Website</h3>

                        <p>
                            Modern electrical products company website
                            developed with responsive design,
                            product showcase,
                            and professional business UI.
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="project-card">

                   <a
                    href="https://matrimony.imavadodara.org/"
                    target="_blank"
                    >

                        <img
                        src="{{ asset('images/metrimonial.png') }}"
                        alt="Matrimony Website"
                        >

                    </a>

                    <div class="project-content">

                          <h3>Matrimony Website</h3>

                        <p>
                            Modern matrimony web application
                            developed with responsive UI,
                            user registration,
                            profile management,
                            and matchmaking features.
                        </p>

                    </div>

                </div>

            </div>
            

        </div>

    </div>

</section>

<!-- Contact -->

<section id="contact">

    <div class="container">

        <div class="section-title">
            <h1>Contact Me</h1>
        </div>

        <div class="contact-wrapper">

            <div class="row">

                <!-- Email -->

                <div class="col-md-4">

                    <div class="contact-card">

                        <div class="contact-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>

                        <h3>Email</h3>

                        <p>
                            krishnarohit221@gmail.com
                        </p>

                    </div>

                </div>

                <!-- Phone -->

                <div class="col-md-4">

                    <div class="contact-card">

                        <div class="contact-icon">
                            <i class="fa-solid fa-phone"></i>
                        </div>

                        <h3>Phone</h3>

                        <p>
                            +91 7202994953
                        </p>

                    </div>

                </div>

                <!-- GitHub -->

                <div class="col-md-4">

                    <div class="contact-card">

                        <div class="contact-icon">
                            <i class="fa-brands fa-github"></i>
                        </div>

                        <h3>GitHub</h3>

                      <p>
                        <a
                        href="https://github.com/krishna220120"
                        target="_blank"
                        class="contact-link"
                        >
                            github.com/krishna220120
                        </a>
                    </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- Footer -->

<footer>

<p>
    © <script>document.write(new Date().getFullYear())</script> Krishna Portfolio. All Rights Reserved.
</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

