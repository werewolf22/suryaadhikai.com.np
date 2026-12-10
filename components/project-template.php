<?php
/**
 * Reusable individual project page. Expects these variables to already
 * be set by index.php before this file is included:
 *   $project      — the matched entry from projects-data.php
 *   $projects     — the full project list (for prev/next)
 *   $projectIndex — $project's position within $projects
 */

$total = count($projects);
$prevProject = $projects[($projectIndex - 1 + $total) % $total];
$nextProject = $projects[($projectIndex + 1) % $total];
?>
<article class="project-page">

    <div class="project-hero" data-animate>
        <p class="project-back-link"><a href="index.php">&larr; Back to all projects</a></p>
        <h1><?php echo htmlspecialchars($project['title']); ?></h1>
        <img src="<?php echo htmlspecialchars($project['hero_image']); ?>"
             alt="<?php echo htmlspecialchars(($project['title'] ?? 'Project') . ' hero image'); ?>"
             loading="eager" decoding="async" width="640" height="360">

        <ul class="tech-badges" style="justify-content: center;">
            <?php foreach ($project['tech'] as $tech): ?>
                <li><?php echo htmlspecialchars($tech); ?></li>
            <?php endforeach; ?>
        </ul>

        <div class="project-hero-links">
            <?php if (!empty($project['github'])): ?>
                <a class="portfolio-button" target="_blank" rel="noopener" href="<?php echo htmlspecialchars($project['github']); ?>">GitHub</a>
            <?php endif; ?>
            <?php if (!empty($project['demo'])): ?>
                <a class="portfolio-button" target="_blank" rel="noopener" href="<?php echo htmlspecialchars($project['demo']); ?>">Live Demo</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="project-timeline" data-animate>
        <?php
        $sections = [
            'Overview'            => $project['overview'],
            'Problem'             => $project['problem'],
            'Solution'            => $project['solution'],
            'Architecture'        => $project['architecture'],
            'Challenges'          => $project['challenges'],
            'Lessons Learned'     => $project['lessons'],
            'Future Improvements' => $project['future'],
        ];
        $delay = 0;
        foreach ($sections as $heading => $body):
            $delay += 80;
        ?>
            <section class="project-section" data-animate data-animate-delay="<?php echo $delay; ?>">
                <h2><?php echo htmlspecialchars($heading); ?></h2>
                <p><?php echo nl2br(htmlspecialchars($body)); ?></p>
            </section>
        <?php endforeach; ?>

        <section class="project-section" data-animate data-animate-delay="<?php echo $delay + 80; ?>">
            <h2>Screenshots</h2>
            <?php if (!empty($project['screenshots'])): ?>
                <div class="project-screenshots">
                    <?php foreach ($project['screenshots'] as $i => $shot): ?>
                        <img src="<?php echo htmlspecialchars($shot); ?>"
                             alt="<?php echo htmlspecialchars(($project['title'] ?? 'Project') . ' screenshot ' . ($i + 1)); ?>"
                             loading="lazy" decoding="async">
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p><em>Screenshots coming soon.</em></p>
            <?php endif; ?>
        </section>
    </div>

    <nav class="project-nav" aria-label="Other projects">
        <a class="prev" href="?iproject-id=<?php echo urlencode($prevProject['id']); ?>">
            &larr; Previous<br><strong><?php echo htmlspecialchars($prevProject['title']); ?></strong>
        </a>
        <a class="next" href="?iproject-id=<?php echo urlencode($nextProject['id']); ?>">
            Next &rarr;<br><strong><?php echo htmlspecialchars($nextProject['title']); ?></strong>
        </a>
    </nav>

</article>
