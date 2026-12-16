<?php
session_start();
require __DIR__ . '/db.php';

if (empty($_SESSION['is_admin'])) {
    header('Location: login.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save_profile') {
        savePortfolioData($_POST);
        $message = 'Profile updated.';
    } elseif ($action === 'add_project') {
        addProject($_POST['title'], $_POST['description'], $_POST['tech_stack'], $_POST['github_url']);
        $message = 'Project added.';
    } elseif ($action === 'delete_project') {
        deleteProject((int) $_POST['id']);
        $message = 'Project deleted.';
    } elseif ($action === 'add_experience') {
        addExperience($_POST['role'], $_POST['organization'], $_POST['period'], $_POST['description']);
        $message = 'Experience added.';
    } elseif ($action === 'delete_experience') {
        deleteExperience((int) $_POST['id']);
        $message = 'Experience deleted.';
    } elseif ($action === 'add_education') {
        addEducation($_POST['school'], $_POST['program'], $_POST['location'], $_POST['period']);
        $message = 'Education added.';
    } elseif ($action === 'delete_education') {
        deleteEducation((int) $_POST['id']);
        $message = 'Education deleted.';
    } elseif ($action === 'add_certification') {
        addCertification($_POST['title'], $_POST['issuer'], $_POST['date_earned']);
        $message = 'Certification added.';
    } elseif ($action === 'delete_certification') {
        deleteCertification((int) $_POST['id']);
        $message = 'Certification deleted.';
    }
}

$data           = getPortfolioData();
$projects       = getProjects();
$experiences    = getExperiences();
$educations     = getEducations();
$certifications = getCertifications();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio CMS — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="admin-body">
    <div class="admin-shell">
        <div class="admin-header">
            <div>
                <p class="mono-tag">CONTENT MANAGEMENT SYSTEM</p>
                <h1>Portfolio Dashboard</h1>
            </div>
            <div class="button-row" style="margin-top: 0;">
                <a href="index.php" class="btn btn-outline">View Live Site &nearr;</a>
                <a href="logout.php" class="btn btn-primary">Log Out</a>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="admin-alert success"><?= e($message) ?></div>
        <?php endif; ?>

        <!-- 01: PROFILE & SKILLS -->
        <section class="admin-panel">
            <h2>01 / Profile &amp; Skills</h2>
            <form method="post" class="admin-form">
                <input type="hidden" name="action" value="save_profile">
                <div class="form-grid">
                    <label>Full Name <input type="text" name="name" value="<?= e($data['name']) ?>"></label>
                    <label>Nav Logo <input type="text" name="logo" value="<?= e($data['logo']) ?>"></label>
                    <label>Role / Title <input type="text" name="title" value="<?= e($data['title']) ?>"></label>
                    <label>Location <input type="text" name="location" value="<?= e($data['location']) ?>"></label>
                    <label class="full-width">Hero Intro <textarea name="intro" rows="2"><?= e($data['intro']) ?></textarea></label>
                    <label class="full-width">About Me <textarea name="about" rows="4"><?= e($data['about']) ?></textarea></label>
                    <label class="full-width">Skills (comma-separated) <input type="text" name="skills" value="<?= e($data['skills']) ?>"></label>
                    <label>Email <input type="email" name="email" value="<?= e($data['email']) ?>"></label>
                    <label>LinkedIn URL <input type="url" name="linkedin" value="<?= e($data['linkedin']) ?>"></label>
                    <label>GitHub URL <input type="url" name="github" value="<?= e($data['github']) ?>"></label>
                    <label>Footer Text <input type="text" name="footer" value="<?= e($data['footer']) ?>"></label>
                </div>
                <button type="submit" class="btn btn-primary" style="margin-top: 20px;">Save Profile Changes</button>
            </form>
        </section>

        <!-- 02: PROJECTS -->
        <section class="admin-panel">
            <h2>02 / Manage Projects</h2>
            <div class="admin-list">
                <?php foreach ($projects as $p): ?>
                    <div class="admin-item">
                        <div>
                            <strong><?= e($p['title']) ?></strong>
                            <p class="muted-line"><?= e($p['tech_stack']) ?></p>
                        </div>
                        <form method="post" onsubmit="return confirm('Delete this project?');">
                            <input type="hidden" name="action" value="delete_project">
                            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

            <form method="post" class="admin-form sub-form">
                <input type="hidden" name="action" value="add_project">
                <h3>Add New Project</h3>
                <div class="form-grid">
                    <label>Project Title <input type="text" name="title" required></label>
                    <label>Tech Stack (comma-separated) <input type="text" name="tech_stack" placeholder="PHP, MySQL, JS" required></label>
                    <label class="full-width">GitHub / Live URL <input type="url" name="github_url" required></label>
                    <label class="full-width">Description <textarea name="description" rows="3" required></textarea></label>
                </div>
                <button type="submit" class="btn btn-primary" style="margin-top: 16px;">+ Add Project</button>
            </form>
        </section>

        <!-- 03: EXPERIENCE -->
        <section class="admin-panel">
            <h2>03 / Manage Experience</h2>
            <div class="admin-list">
                <?php foreach ($experiences as $exp): ?>
                    <div class="admin-item">
                        <div>
                            <strong><?= e($exp['role']) ?></strong> — <?= e($exp['organization']) ?>
                            <p class="muted-line"><?= e($exp['period']) ?></p>
                        </div>
                        <form method="post" onsubmit="return confirm('Delete this experience?');">
                            <input type="hidden" name="action" value="delete_experience">
                            <input type="hidden" name="id" value="<?= (int) $exp['id'] ?>">
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

            <form method="post" class="admin-form sub-form">
                <input type="hidden" name="action" value="add_experience">
                <h3>Add Experience / Practicum</h3>
                <div class="form-grid">
                    <label>Role <input type="text" name="role" placeholder="e.g. Web Development Intern" required></label>
                    <label>Organization <input type="text" name="organization" placeholder="e.g. DTI-IX Regional Office" required></label>
                    <label class="full-width">Period / Label <input type="text" name="period" placeholder="e.g. March 2026 – May 2026" required></label>
                    <label class="full-width">Description <textarea name="description" rows="3" required></textarea></label>
                </div>
                <button type="submit" class="btn btn-primary" style="margin-top: 16px;">+ Add Experience</button>
            </form>
        </section>

        <!-- 04: EDUCATION -->
        <section class="admin-panel">
            <h2>04 / Manage Education</h2>
            <div class="admin-list">
                <?php foreach ($educations as $edu): ?>
                    <div class="admin-item">
                        <div>
                            <strong><?= e($edu['school']) ?></strong>
                            <p class="muted-line"><?= e($edu['program']) ?> &bull; <?= e($edu['period']) ?></p>
                        </div>
                        <form method="post" onsubmit="return confirm('Delete this education entry?');">
                            <input type="hidden" name="action" value="delete_education">
                            <input type="hidden" name="id" value="<?= (int) $edu['id'] ?>">
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

            <form method="post" class="admin-form sub-form">
                <input type="hidden" name="action" value="add_education">
                <h3>Add School / Education</h3>
                <div class="form-grid">
                    <label>School / University <input type="text" name="school" placeholder="e.g. Western Mindanao State University" required></label>
                    <label>Degree / Program <input type="text" name="program" placeholder="e.g. BS in Computer Science" required></label>
                    <label>Location <input type="text" name="location" placeholder="e.g. Zamboanga City, Philippines" required></label>
                    <label>Period / Graduation <input type="text" name="period" placeholder="e.g. 2024 – 2028" required></label>
                </div>
                <button type="submit" class="btn btn-primary" style="margin-top: 16px;">+ Add Education</button>
            </form>
        </section>

        <!-- 05: CERTIFICATIONS -->
        <section class="admin-panel">
            <h2>05 / Manage Certifications</h2>
            <div class="admin-list">
                <?php foreach ($certifications as $cert): ?>
                    <div class="admin-item">
                        <div>
                            <strong><?= e($cert['title']) ?></strong>
                            <p class="muted-line"><?= e($cert['issuer']) ?> &bull; <?= e($cert['date_earned']) ?></p>
                        </div>
                        <form method="post" onsubmit="return confirm('Delete this certification?');">
                            <input type="hidden" name="action" value="delete_certification">
                            <input type="hidden" name="id" value="<?= (int) $cert['id'] ?>">
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

            <form method="post" class="admin-form sub-form">
                <input type="hidden" name="action" value="add_certification">
                <h3>Add Certification</h3>
                <div class="form-grid">
                    <label>Certification / Event Title <input type="text" name="title" placeholder="e.g. DevFest 2025" required></label>
                    <label>Issuer / Organization <input type="text" name="issuer" placeholder="e.g. Google Developer Groups" required></label>
                    <label class="full-width">Date Earned <input type="text" name="date_earned" placeholder="e.g. November 2025" required></label>
                </div>
                <button type="submit" class="btn btn-primary" style="margin-top: 16px;">+ Add Certification</button>
            </form>
        </section>
    </div>
</body>
</html>