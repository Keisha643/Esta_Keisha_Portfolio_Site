<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keisha Emylaine Esta's Portfolio</title>
    <link href="css/grid.css" rel="stylesheet">
    <link href="css/main.css" rel="stylesheet">
</head>

<body>


    <!-- HEADER (PHP) -->
    <?php include("includes/header.php"); ?>


    <main>
    <!-- HERO -->
        <section id="hero" class="full-width-grid-con">
            <div class="hero-content">
                <h2 class="grid-con">Hello, <span>I'm Keisha Emylaine Esta</span></h2>
                <p>A Designer and Front-end Developer passionate about creating engaging visual experiences.</p>

                <a href="projects.php" class="home-btn">View My Work</a>
            </div>

            <div class="hero-image">
                    <img src="images/Profile Photo.png" alt="Photo of Keisha Emylaine Esta">
            </div>
            <div class="hero-blob"></div>
        </section>


        <!-- ABOUT PREVIEW -->
         <section id="about-preview" class="center-grid-con">
            <div class="about-me">
                    <h2>About Me</h2>
                    <p>My name is Keisha Emylaine Esta, a 20 years old Designer and Front-end Developer.</p>

                    <a href="about.php" class="learn-btn">Learn More</a>
            </div>
         </section>


        <!-- SKILLS -->
          <section id="skills" class="grid-con center-grid-con">
            <h2 class="col-span-full">Skills</h2>
                <div class="skill-card l-col-start-2 l-col-end-4">
                    <img src="images/html5-logo.svg" alt="HTML5 Logo">
                    <h3>HTML5</h3>
                </div>
                <div class="skill-card l-col-start-4 l-col-end-6">

                    <img src="images/css3-logo.svg" alt="CSS3 Logo">
                    <h3>CSS3</h3>
                </div>
                <div class="skill-card l-col-start-6 l-col-end-8">
                    <img src="images/sass-logo.svg" alt="Sass Logo">
                    <h3>Sass</h3>
                </div>
                <div class="skill-card l-col-start-8 l-col-end-10">
                    <img src="images/javascript-logo.svg" alt="JavaScript Logo">
                    <h3>JavaScript</h3>
                </div>
                <div class="skill-card l-col-start-10 l-col-end-12">
                    <img src="images/gsap-logo.svg" alt="GSAP Logo">
                    <h3>GSAP</h3>
                </div>
          </section>

          <section id="tools" class="grid-con center-grid-con">
            <h2 class="col-span-full">Tools</h2>
                <div class="skill-card col-span-2 m-col-span-3 l-col-span-2">
                    <img src="images/figma-logo.svg" alt="Figma Logo">
                    <h3>Figma</h3>
                </div>
                <div class="skill-card col-span-2 m-col-span-3 l-col-span-2">
                    <img src="images/cinema-4d-logo.svg" alt="Cinema 4D">
                    <h3>Cinema 4D</h3>
                </div>
                <div class="skill-card col-span-2 m-col-span-3 l-col-span-2">
                    <img src="images/github-logo.svg" alt="GitHub Logo">
                    <h3>GitHub</h3>
                </div>
                <div class="skill-card col-span-2 m-col-span-3 l-col-span-2">
                    <img src="images/adobe-photoshop-logo.svg" alt="Adobe Photoshop Logo">
                    <h3>Adobe Photoshop</h3>
                </div>
                <div class="skill-card col-span-2 m-col-span-3 l-col-span-2">
                    <img src="images/adobe-illustrator-logo.svg" alt="Adobe Illustrator Logo">
                    <h3>Adobe Illustrator</h3>
                </div>
                <div class="skill-card col-span-2 m-col-span-3 l-col-span-2">
                    <img src="images/adobe-after-effects-logo.svg" alt="Adobe AfterEffects">
                    <h3>Adobe After Effects</h3>
                </div>
          </section>


        <!-- CTA -->
          <section id="cta">
            <div class="center-grid-con">
                <h2>Let's Work Together!</h2>
                <p>Interested in collaborating or learning more about my work?</p>
                <a href="contact.php" class="contact-btn">Contact Me</a>
            </div>
          </section>
    </main>


    <!-- FOOTER -->
         <?php include("includes/footer.php"); ?>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>