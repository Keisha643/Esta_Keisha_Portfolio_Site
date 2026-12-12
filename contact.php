<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Me</title>
    <link href="css/grid.css" rel="stylesheet">
    <link href="css/main.css" rel="stylesheet">
</head>

<body>


    <!-- HEADER -->
    <?php include("includes/header.php"); ?>


    <main>
    <!-- CONTACT HERO -->
    <section id="contact-hero" class="center-grid-con">
        <div class="contact-hero">

            <div class="page-heading">
                <h1>Get In Touch</h1>
                <p>Whether you have a project, opportunity, or just want to connect, I'd love to hear from you.
                </p>
            </div>
        </div>
    </section>


    <!-- CONTACT INFORMATION -->
    <section id="contact-info">
        <div class="grid-con">

            <article class="contact-details center-grid-con">
                <h2>Contact Information</h2>
                <ul class="center-grid-con">
                    <li>
                        <strong>Email:</strong>
                        <a href="mailto:keishaemylainep@gmail.com">keishaemylainep@gmail.com</a>
                    </li>

                    <li>
                        <strong>Phone Number:</strong>
                        <a href="tel:+15488814166">(+1) 548-881-4166</a>
                    </li>

                    <li>
                        <strong>GitHub:</strong>
                        <a href="https://github.com/Keisha643">github.com/Keisha643</a>
                    </li>

                    <li>
                        <strong>Location:</strong>
                        London, Ontario
                    </li>
                </ul>
            </article>
        </div>
    </section>


    <!-- CONTACT FORM -->
    <section id="contact-form-section" class="center-grid-con">
        <div class="contact-form">

            <article>
                <h2>Send a Message</h2>
                <form action="includes/sendmail.php" method="POST">

                    <?php if(isset($_GET['success'])) : ?>
                        <div class="success-message">Thank you! Your message has been sent successfully.</div>
                    <?php endif; ?>

                        <?php if(isset($_GET['error'])) : ?>
                            <div class="error-message">Please complete all required fields.</div>
                        <?php endif; ?>

                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            required
                            aria-required="true">
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            required
                            aria-required="true">
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input
                            type="text"
                            id="subject"
                            name="subject">
                    </div>

                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea
                            id="message"
                            name="message"
                            rows="6"
                            required
                            aria-required="true">
                        </textarea>
                    </div>

                    <button type="submit">
                        Send Message
                    </button>
                </form>
            </article>
        </div>
    </section>


    <!-- FAQ -->
    <section id="contact-faq" class="center-grid-con">
        <div class="contact-faq">
            <h2>Frequently Asked Questions</h2>
            <details>
                <summary>Are you available for freelance work?</summary>

                <p>I am open to discussing freelance and collaborative opportunities depending on project scope and timeline.</p>
            </details>

            <details>
                <summary>What services do you offer?</summary>

                <p>Web design, front-end development, branding, and interactive media projects.</p>
            </details>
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