<?php
/**
 * Homepage hero: profile intro, About/Achievements/Contact content,
 * the vertical tech-nav ("HTML / CSS / JS / PHP") that lives beside the
 * wolf artwork, and the Web Apps button (lower-right of the hero, below
 * the tech nodes) that opens the Projects Overview panel (rendered by
 * components/projects.php).
 *
 * Order in the DOM is: tech-nav, hero card, web-apps toggle. On desktop
 * the nav and toggle are pulled out of flow (position: absolute, scoped
 * to .hero-layout) so this order doesn't matter visually; below 1300px
 * they fall back into normal flow, which is what makes "nav above hero,
 * toggle below hero" work with plain CSS (see the max-width: 1300px
 * rule in style.css) with no JS reordering needed.
 */
$techLinks = [
    ['label' => 'HTML', 'href' => 'https://github.com/werewolf22/html_css'],
    ['label' => 'CSS',  'href' => 'https://github.com/werewolf22/html_css'],
    ['label' => 'JS',   'href' => 'https://github.com/werewolf22/js-exercises'],
    ['label' => 'PHP',  'href' => 'https://github.com/werewolf22/100-Algorithms-milestone'],
];
?>
<div class="hero-layout">

    <nav class="tech-nav" aria-label="Technology skills">
        <?php foreach ($techLinks as $tech): ?>
            <a class="tech-node" target="_blank" rel="noopener"
               href="<?php echo htmlspecialchars($tech['href']); ?>"
               aria-label="Open Surya's <?php echo htmlspecialchars($tech['label']); ?> skill repository (opens in new tab)">
                <span class="node-dot" aria-hidden="true"></span>
                <span class="node-label" aria-hidden="true"><?php echo htmlspecialchars($tech['label']); ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="hero">
        <div id="hero-header">
            <div class="hero-img-wrapper">
                <img src="images/profile-pic-web.jpeg" alt="Surya Adhikari - Web Developer" width="270" height="270">
            </div>

            <div>
                <header>
                    <h1>Welcome! I'm Surya Adhikari, a Web Developer and Blogger</h1>
                    <p>I have a passion for crafting engaging, creative, research intensive and technical content. With over 6 years of experience in web development, I specialize in HTML, CSS, JavaScript, and PHP. Explore my website and blog to discover my projects and insights.</p>
                </header>
            </div>
        </div>

        <!-- About Me Section -->
        <section id="about" data-animate>
            <h2>About Me</h2>
            <p>I am a highly skilled Web Developer with over 6 years of experience in designing, developing, and deploying dynamic web applications. Proficient in PHP, Laravel, JavaScript, and MySQL, with expertise in both front-end and back-end technologies. I am adept at building scalable, secure, and maintainable applications, including custom CMS and SaaS solutions.</p>
            <p>With a strong understanding of the software development lifecycle, object-oriented design, and modern web frameworks, I have contributed to various innovative projects. I am also experienced in collaborating with cross-functional teams to deliver optimized, user-friendly systems.</p>
            <p>As a problem-solver with solid DevOps and server management skills, I am eager to contribute to innovative projects that push the boundaries of web development.</p>
        </section>

        <!-- Key Achievements Section -->
        <section id="achievements" data-animate data-animate-delay="100">
            <h2>Key Achievements</h2>
            <ul>
                <li>Successfully led the development of multiple large-scale web applications, including a property management system (HMS) and a travel management system (TMS), driving business growth and efficiency.</li>
                <li>Developed and deployed a custom CMS application, ensuring seamless content management and integration with external systems, hosted on Contabo and DataHub servers.</li>
                <li>Optimized database performance for business reporting needs, improving system responsiveness and handling large datasets effectively.</li>
                <li>Contributed to the creation of a job recommendation system using machine learning algorithms as part of a group project, enhancing user functionality and system performance.</li>
                <li>Demonstrated strong debugging and problem-solving skills by resolving critical production issues and enhancing application performance across various projects.</li>
            </ul>
        </section>

        <!-- Contact Me Section with Social Media Icons -->
        <section id="contact" data-animate data-animate-delay="200">
            <h2>Contact Me</h2>
            <span class="contact-hint">Feel free to reach out to me.</span>
            <div class="social-icons">
                <a href="https://x.com/werewolf939" target="_blank" rel="noopener" class="social-icon" aria-label="Surya Adhikari on X (Twitter)">
                    <i class="fab fa-twitter" aria-hidden="true"></i>
                </a>
                <a href="https://github.com/werewolf22" target="_blank" rel="noopener" class="social-icon" aria-label="Surya Adhikari on GitHub">
                    <i class="fab fa-github" aria-hidden="true"></i>
                </a>
            </div>
        </section>
    </div>

    <button type="button" class="web-apps-toggle" data-projects-toggle aria-expanded="false" aria-controls="projects-overview">
        <span>Web Apps</span>
        <span class="chevron" aria-hidden="true">▾</span>
    </button>

</div>
