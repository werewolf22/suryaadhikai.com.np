<?php
/**
 * Single entry point for the site. Homepage and individual project
 * pages are both served from here: ?iproject-id=<id> routes to the
 * matching entry in components/projects-data.php, rendered through
 * components/project-template.php. No query string = homepage.
 */

$projects = require __DIR__ . '/components/projects-data.php';

$project = null;
$projectIndex = null;
if (isset($_GET['iproject-id'])) {
    foreach ($projects as $i => $candidate) {
        if ($candidate['id'] === $_GET['iproject-id']) {
            $project = $candidate;
            $projectIndex = $i;
            break;
        }
    }
}

// Per-page SEO metadata: specific to the project when one is selected,
// otherwise the site-wide defaults.
if ($project) {
    $pageTitle = $project['title'] . ' | Surya Adhikari';
    $pageDescription = $project['summary'];
} else {
    $pageTitle = "Surya Adhikari | Freelance Full-Stack Developer & Blogger in Nepal - HTML, CSS, JavaScript, PHP";
    $pageDescription = "Surya Adhikari - A Nepali Web Developer and Blogger based in Kathmandu, Nepal with 6+ years of experience in full-stack development. Specializing in HTML, CSS, JavaScript, and PHP, I build dynamic web apps and share insights through creative and research writing. Explore my website for freelance and software engineering projects.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO Metadata -->
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta name="keywords" content="Kathmandu, Nepal, Surya Adhikari, Nepali, Web Developer, Full-stack Web Developer, Blogger, Freelance developer Nepal, HTML, CSS, JavaScript, PHP, Creative writing, Research writing, Web Apps">
    <meta name="author" content="Surya Adhikari">

    <!-- Open Graph Metadata -->
    <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta property="og:image" content="https://suryaadhikari.com.np/images/profile-pic-web.jpeg">
    <meta property="og:url" content="https://suryaadhikari.com.np">
    <meta property="og:type" content="website">

    <!-- Twitter Metadata -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta name="twitter:image" content="https://suryaadhikari.com.np/images/profile-pic-web.jpeg">

    <link rel="icon" href="images/SURYA-LOGO.png" type="image/png" />
    <link href="https://fonts.googleapis.com/css?family=Dancing+Script|Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">

    <meta name="google-site-verification" content="o2OhzCNtTLpDsGzClLVlXqpu5zO32FZyZ-JQiEFihZw" />

    <title><?php echo htmlspecialchars($pageTitle); ?></title>
</head>
<body>
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <!-- Preloader -->
    <div id="preloader">
        <div class="loader">
            <div class="ring"></div>
            <span>Simple Living, Programming Thinking</span>
        </div>
    </div>
    <div id="main-content" style="display: none;">
        <?php include __DIR__ . '/components/header.php'; ?>

        <main id="main">
            <?php if ($project): ?>
                <?php include __DIR__ . '/components/project-template.php'; ?>
            <?php else: ?>
                <?php include __DIR__ . '/components/hero.php'; ?>
                <?php include __DIR__ . '/components/projects.php'; ?>
            <?php endif; ?>
        </main>

        <?php include __DIR__ . '/components/footer.php'; ?>
    </div>
    <script> document.documentElement.classList.add('js-animate'); </script>
    <script type="module" src="js/script.js"></script>
</body>
</html>
