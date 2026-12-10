<?php
/**
 * Site header. Rendered on every page (home and individual project pages).
 */
?>
<header class="navbar">
    <a href="/" aria-label="Surya Adhikari home">
        <img src="images/SURYA-LOGO.png" alt="">
    </a>
    <span class="navbar-title">Surya Adhikari</span>
    <div style="display: flex; align-items: center; gap: 0.5em;">
        <button type="button" class="theme-toggle" aria-label="Toggle dark mode" aria-pressed="false">
            <svg class="theme-icon-light" aria-hidden="true" viewBox="0 0 24 24">
                <path d="M12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-13a1 1 0 0 0 1-1V1a1 1 0 0 0-2 0v2a1 1 0 0 0 1 1zm0 18a1 1 0 0 0-1 1v2a1 1 0 0 0 2 0v-2a1 1 0 0 0-1-1zM4.22 4.22a1 1 0 0 0-1.41 0l-1.42 1.41a1 1 0 0 0 1.41 1.41l1.42-1.41a1 1 0 0 0 0-1.41zm15.56 15.56a1 1 0 0 0 1.41 0l1.42-1.42a1 1 0 0 0-1.41-1.41l-1.42 1.41a1 1 0 0 0 0 1.42zM1 13h2a1 1 0 0 0 0-2H1a1 1 0 0 0 0 2zm20 0h2a1 1 0 0 0 0-2h-2a1 1 0 0 0 0 2zM4.22 19.78a1 1 0 0 0 0 1.41l1.42 1.42a1 1 0 0 0 1.41-1.41l-1.42-1.42a1 1 0 0 0-1.41 0zM19.78 4.22a1 1 0 0 0 0-1.41l-1.42-1.42a1 1 0 0 0-1.41 1.41l1.42 1.42a1 1 0 0 0 1.41 0z"/>
            </svg>
            <svg class="theme-icon-dark" aria-hidden="true" viewBox="0 0 24 24">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
            </svg>
        </button>
        <a href="blog"><button type="button" class="portfolio-button" style="margin-top: 0">Blog</button></a>
    </div>
</header>
