<?php
/**
 * Projects Overview panel: collapsed by default, slid open by the
 * Web Apps floating button (js/script.js handles the height/opacity
 * transition). Contains the project carousel — each card links to
 * this same index.php with ?iproject-id=<project-id>, which is what
 * routes to components/project-template.php (see index.php).
 */
$projects = require __DIR__ . '/projects-data.php';
?>
<section id="projects-overview" class="projects-panel" aria-hidden="true">
    <div class="projects-panel-inner">
        <h2>Projects Overview</h2>

        <div class="carousel" data-carousel>
            <div class="carousel-viewport">
                <div class="carousel-track">
                    <?php foreach ($projects as $project): ?>
                        <a class="project-card" href="?iproject-id=<?php echo urlencode($project['id']); ?>">
                            <div class="project-card-thumb">
                                <img
                                    src="<?php echo htmlspecialchars($project['thumbnail']); ?>"
                                    alt="<?php echo htmlspecialchars(($project['title'] ?? 'Project') . ' thumbnail'); ?>"
                                    loading="eager"
                                    decoding="async"
                                    width="640" height="360">
                            </div>
                            <div class="project-card-body">
                                <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                                <p><?php echo htmlspecialchars($project['summary']); ?></p>
                                <ul class="tech-badges">
                                    <?php foreach ($project['tech'] as $tech): ?>
                                        <li><?php echo htmlspecialchars($tech); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="carousel-controls">
                <button type="button" class="carousel-prev" aria-label="Previous project">&#8249;</button>
                <button type="button" class="carousel-next" aria-label="Next project">&#8250;</button>
            </div>
        </div>
    </div>
</section>
