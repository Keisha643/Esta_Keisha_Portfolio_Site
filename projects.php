<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects</title>
    <link href="css/grid.css" rel="stylesheet">
    <link href="css/main.css" rel="stylesheet">
</head>

<body>


    <!-- HEADER -->
    <?php include("includes/header.php"); ?>


    <main>

    <!-- PAGE HERO -->
    <section id="projects-hero" class="center-grid-con">
        <div class="projects-sect">
            <div class="page-heading">
                <h1>My Projects</h1>
                <p>A collection of design and development projects showcasing my skills in interactive media, user experience, and web development.</p>
            </div>
        </div>
    </section>


    <!-- PROJECTS -->
<section id="project-gallery" class="center-grid-con">
    <h2 class="col-span-full">Featured Projects</h2>

    <div class="project-gallery">
        <article class="project-card">
            <div class="project-thumbnail">
                <img src="images/Swerve_Can_Watermelon.jpg" alt="Swerve Can: Watermelon Flavour">
            </div>

            <h3>Swerve Drink Company</h3>
            <p class="project-category">Branding • Cinema 4D • Web Design • Development</p>
            <p>A complete brand identity and responsive website built for a fictional energy drink company.</p>
            <a href="http://127.0.0.1:5500/Esta_Keisha_LVL2_FIP-main/index.html" class="project-btn">View Project</a>
        </article>

        <article class="project-card">
            <div class="project-thumbnail">
                <img src="images/26Audio_img02.jpg" alt="Bluetooth Speaker for 26Audio">
            </div>

            <h3>Bluetooth Promotional Website</h3>
            <p class="project-category">GreenSock • 3D Model</p>
            <p>A 3D Bluetooth Speaker concept created in Cinema4D with animations, colour variants, AR viewing, and a responsive promotional website.</p>
            <a href="http://127.0.0.1:5500/Esta_Keisha_Bluetooth_Speaker_Promotional_Site-main/index.html" class="project-btn">View Project</a>
        </article>

        <article class="project-card">
            <div class="project-thumbnail">
                <img src="images/main-hero-mob.jpg" alt="Main Hero Image from the Website">
            </div>

            <h3>Couples Resort Website</h3>
            <p class="project-category">CSS • SVG • Front-end Development</p>
            <p>Three mobile pages (from the site’s main navigation) and one custom desktop page designed to match the site’s look and feel.</p>
            <a href="http://127.0.0.1:5501/index.html" class="project-btn">View Project</a>
        </article>

    </div>
</section>


    <!-- DESIGN PROCESS -->
    <section id="process" class="center-grid-con">
        <div class="process">
            <h2>My Design Process</h2>
            <article>
                <h3>Research</h3>
                <p>Understanding users, goals, and project requirements.</p>
            </article>

            <article>
                <h3>Design</h3>
                <p>Creating wireframes, prototypes, and visual concepts.</p>
            </article>

            <article>
                <h3>Development</h3>
                <p>Bringing designs to life through code and interaction.</p>
            </article>

            <article>
                <h3>Testing</h3>
                <p>Refining usability and performance across devices.</p>
            </article>
        </div>
    </section>


    <!-- CALL TO ACTION -->
    <section id="projects-cta">
        <div class="center-grid-con">

            <article>
                <h2>Interested in My Work?</h2>
                <p>Explore my projects in more detail or get in touch to discuss future opportunities.</p>
                <a href="contact.php" class="project-btn">Contact Me</a>
            </article>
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