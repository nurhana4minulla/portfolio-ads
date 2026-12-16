<?php
require __DIR__ . '/db.php';

$data        = getPortfolioData();
$projects    = getProjects();
$experiences = getExperiences();
$educations     = getEducations();
$certifications = getCertifications();
$skills         = array_filter(array_map('trim', explode(',', $data['skills'] ?? '')));

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($data['name']) ?> — Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <header class="site-header">
        <div class="container nav-bar">
            <a href="#top" class="logo"><?= e($data['logo']) ?></a>
            <button class="menu-toggle" id="menu-toggle" aria-label="Toggle Menu" aria-expanded="false">
                MENU
            </button>
            <nav class="nav-links" id="nav-links">
                <a href="#about"><span>01</span> About</a>
                <a href="#projects"><span>02</span> Projects</a>
                <a href="#experience"><span>03</span> Experience</a>
                <a href="#contact"><span>04</span> Contact</a>
                <a href="admin.php" class="nav-admin">CMS</a>
            </nav>
        </div>
    </header>

    <main id="top">
        <!-- HERO -->
        <section class="hero-section">
            <div class="container hero-grid">
                <div class="hero-content">
                    <p class="mono-tag"><?= e($data['location']) ?> &bull; AVAILABLE FOR OPPORTUNITIES</p>
                    <h1><?= e($data['name']) ?></h1>
                    <h2 class="hero-role"><?= e($data['title']) ?></h2>
                    <p class="hero-intro"><?= nl2br(e($data['intro'])) ?></p>
                    <div class="button-row">
                        <a href="#projects" class="btn btn-primary">View Selected Work &darr;</a>
                        <a href="#contact" class="btn btn-outline">Get in Touch</a>
                    </div>
                </div>

                <div class="hero-photo-frame">
                    <div class="photo-meta">
                        <span>PORTRAIT</span>
                        <span>BSCS</span>
                    </div>
                    <div class="photo-wrap">
                        <img src="img/picture.png" alt="<?= e($data['name']) ?>">
                    </div>
                </div>
            </div>
        </section>

        <!-- 01 / ABOUT & SKILLS -->
        <section id="about" class="grid-section">
            <div class="container">
                <div class="section-header">
                    <span class="section-num">01 /</span>
                    <h2>About &amp; Skills</h2>
                </div>
                <div class="two-col-grid">
                    <div class="grid-cell">
                        <p class="cell-label">BACKGROUND</p>
                        <p class="body-copy"><?= nl2br(e($data['about'])) ?></p>
                    </div>
                    <div class="grid-cell">
                        <p class="cell-label">TECHNICAL STACK</p>
                        <div class="tag-list">
                            <?php foreach ($skills as $skill): ?>
                                <span class="tag"><?= e($skill) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 02 / SELECTED PROJECTS -->
        <section id="projects" class="grid-section">
            <div class="container">
                <div class="section-header">
                    <span class="section-num">02 /</span>
                    <h2>Selected Projects</h2>
                </div>
                <div class="project-list">
                    <?php foreach ($projects as $index => $proj): ?>
                        <?php $tags = array_filter(array_map('trim', explode(',', $proj['tech_stack']))); ?>
                        <article class="project-row">
                            <div class="project-index"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></div>
                            <div class="project-main">
                                <h3><?= e($proj['title']) ?></h3>
                                <p><?= nl2br(e($proj['description'])) ?></p>
                                <div class="tag-list compact">
                                    <?php foreach ($tags as $t): ?>
                                        <span class="tag"><?= e($t) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="project-action">
                                <a href="<?= e($proj['github_url']) ?>" target="_blank" rel="noopener" class="arrow-link">
                                    Source &nearr;
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- 03 / EXPERIENCE & EDUCATION -->
        <section id="experience" class="grid-section">
            <div class="container">
                <div class="section-header">
                    <span class="section-num">03 /</span>
                    <h2>Experience &amp; Education</h2>
                </div>

                <div class="exp-list">
                    <?php foreach ($experiences as $exp): ?>
                        <div class="exp-row">
                            <div class="exp-meta">
                                <span class="mono-tag"><?= e($exp['period']) ?></span>
                                <p class="exp-org"><?= e($exp['organization']) ?></p>
                            </div>
                            <div class="exp-body">
                                <h3><?= e($exp['role']) ?></h3>
                                <p><?= nl2br(e($exp['description'])) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="two-col-grid edu-grid">
                    <div class="grid-cell">
                        <p class="cell-label">EDUCATION</p>
                        <?php foreach ($educations as $edu): ?>
                            <div class="edu-item">
                                <h3><?= e($edu['school']) ?></h3>
                                <p class="muted-line"><?= e($edu['program']) ?></p>
                                <p class="muted-line"><?= e($edu['location']) ?> &bull; <?= e($edu['period']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="grid-cell">
                        <p class="cell-label">CERTIFICATIONS &amp; TRAINING</p>
                        <?php foreach ($certifications as $cert): ?>
                            <div class="edu-item">
                                <h3><?= e($cert['title']) ?></h3>
                                <p class="muted-line"><?= e($cert['issuer']) ?> &bull; <?= e($cert['date_earned']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- 04 / CONTACT -->
        <section id="contact" class="grid-section contact-section">
            <div class="container contact-bar">
                <div>
                    <span class="section-num">04 / CONTACT</span>
                    <h2>Let’s build something.</h2>
                </div>
                <div class="contact-links">
                    <a href="mailto:<?= e($data['email']) ?>" class="btn btn-primary"><?= e($data['email']) ?></a>
                    <a href="<?= e($data['linkedin']) ?>" target="_blank" rel="noopener" class="btn btn-outline">LinkedIn &nearr;</a>
                    <a href="<?= e($data['github']) ?>" target="_blank" rel="noopener" class="btn btn-outline">GitHub &nearr;</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-bar">
            <p><?= e($data['footer']) ?></p>
            <p class="mono-tag"><?= e($data['location']) ?></p>
        </div>
    </footer>

    <script>
        const menuToggle = document.getElementById('menu-toggle');
        const navLinks = document.getElementById('nav-links');

        menuToggle.addEventListener('click', () => {
            const isOpen = navLinks.classList.toggle('is-open');
            menuToggle.setAttribute('aria-expanded', isOpen);
            menuToggle.textContent = isOpen ? 'CLOSE' : 'MENU';
        });

        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('is-open');
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.textContent = 'MENU';
            });
        });
    </script>

</body>
</html>