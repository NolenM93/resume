<?php
// Load resume configuration
$resume_data = include 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $resume_data['site_config']['title']; ?></title>
    <meta name="description" content="<?php echo $resume_data['site_config']['description']; ?>">
    <meta name="keywords" content="<?php echo $resume_data['site_config']['keywords']; ?>">
    <meta name="author" content="<?php echo $resume_data['site_config']['author']; ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <header class="header">
            <div class="header-content">
                <h1 class="name"><?php echo $resume_data['personal_info']['name']; ?></h1>
                <p class="title"><?php echo $resume_data['personal_info']['title']; ?></p>
                
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:<?php echo $resume_data['personal_info']['email']; ?>">
                            <?php echo $resume_data['personal_info']['email']; ?>
                        </a>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <a href="tel:<?php echo $resume_data['personal_info']['phone']; ?>">
                            <?php echo $resume_data['personal_info']['phone']; ?>
                        </a>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo $resume_data['personal_info']['location']; ?></span>
                    </div>
                    <div class="contact-item">
                        <i class="fab fa-linkedin"></i>
                        <a href="https://<?php echo $resume_data['personal_info']['linkedin']; ?>" target="_blank">
                            LinkedIn
                        </a>
                    </div>
                    <div class="contact-item">
                        <i class="fab fa-github"></i>
                        <a href="https://<?php echo $resume_data['personal_info']['github']; ?>" target="_blank">
                            GitHub
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Professional Summary -->
            <section class="section">
                <h2 class="section-title">Professional Summary</h2>
                <p class="summary"><?php echo $resume_data['summary']; ?></p>
            </section>

            <!-- Experience -->
            <section class="section">
                <h2 class="section-title">Professional Experience</h2>
                <?php foreach ($resume_data['experience'] as $job): ?>
                <div class="experience-item">
                    <div class="job-header">
                        <h3 class="job-title"><?php echo $job['title']; ?></h3>
                        <span class="job-period"><?php echo $job['period']; ?></span>
                    </div>
                    <div class="company-info">
                        <span class="company"><?php echo $job['company']; ?></span>
                        <span class="location"><?php echo $job['location']; ?></span>
                    </div>
                    <ul class="responsibilities">
                        <?php foreach ($job['responsibilities'] as $responsibility): ?>
                        <li><?php echo $responsibility; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endforeach; ?>
            </section>

            <!-- Education -->
            <section class="section">
                <h2 class="section-title">Education</h2>
                <?php foreach ($resume_data['education'] as $edu): ?>
                <div class="education-item">
                    <div class="degree-header">
                        <h3 class="degree"><?php echo $edu['degree']; ?></h3>
                        <span class="edu-year"><?php echo $edu['year']; ?></span>
                    </div>
                    <div class="institution-info">
                        <span class="institution"><?php echo $edu['institution']; ?></span>
                        <span class="edu-location"><?php echo $edu['location']; ?></span>
                    </div>
                    <?php if (isset($edu['gpa'])): ?>
                    <p class="gpa">GPA: <?php echo $edu['gpa']; ?></p>
                    <?php endif; ?>
                    <?php if (isset($edu['relevant_courses']) && !empty($edu['relevant_courses'])): ?>
                    <div class="relevant-courses" style="margin: 0.5rem 0; color: #4a5568;">
                        <strong>Relevant Coursework:</strong> <?php echo implode(', ', $edu['relevant_courses']); ?>
                    </div>
                    <?php endif; ?>
                    <?php if (isset($edu['honors']) && !empty($edu['honors'])): ?>
                    <p class="honors"><?php echo $edu['honors']; ?></p>
                    <?php endif; ?>
                    <?php if (isset($edu['additional_info']) && !empty($edu['additional_info'])): ?>
                    <p class="honors" style="margin-top: 0.5rem; font-style: italic;"><?php echo $edu['additional_info']; ?></p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </section>

            <!-- Skills -->
            <section class="section">
                <h2 class="section-title">Skills</h2>
                <div class="skills-container">
                    <?php foreach ($resume_data['skills'] as $category => $skills): ?>
                    <div class="skill-category">
                        <h3 class="skill-category-title"><?php echo $category; ?></h3>
                        <div class="skill-tags">
                            <?php foreach ($skills as $skill): ?>
                            <span class="skill-tag"><?php echo $skill; ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Projects -->
            <?php if (!empty($resume_data['projects'])): ?>
            <section class="section">
                <h2 class="section-title">Notable Projects</h2>
                <?php foreach ($resume_data['projects'] as $project): ?>
                <div class="project-item">
                    <h3 class="project-name"><?php echo $project['name']; ?></h3>
                    <?php if (isset($project['period'])): ?>
                    <span class="project-period" style="color: #667eea; font-weight: 500; font-size: 0.9rem;"><?php echo $project['period']; ?></span>
                    <?php endif; ?>
                    <p class="project-description"><?php echo $project['description']; ?></p>
                    <div class="project-technologies">
                        <?php foreach ($project['technologies'] as $tech): ?>
                        <span class="tech-tag"><?php echo $tech; ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php if (isset($project['highlights']) && !empty($project['highlights'])): ?>
                    <div class="project-highlights" style="margin-top: 1rem;">
                        <strong>Key Features:</strong>
                        <ul style="margin: 0.5rem 0; padding-left: 1.5rem;">
                            <?php foreach ($project['highlights'] as $highlight): ?>
                            <li><?php echo $highlight; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    <?php if (isset($project['url'])): ?>
                    <a href="<?php echo $project['url']; ?>" class="project-link" target="_blank">
                        <i class="fas fa-external-link-alt"></i> View Project
                    </a>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </section>
            <?php endif; ?>

            <!-- Certifications -->
            <?php if (!empty($resume_data['certifications'])): ?>
            <section class="section">
                <h2 class="section-title">Certifications</h2>
                <ul class="certifications-list">
                    <?php foreach ($resume_data['certifications'] as $cert): ?>
                    <li><?php echo $cert; ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>
            <?php endif; ?>

            <!-- Interests -->
            <?php if (!empty($resume_data['interests'])): ?>
            <section class="section">
                <h2 class="section-title">Interests & Personal</h2>
                <div class="interests-container" style="background: #f7fafc; padding: 1.5rem; border-radius: 8px; border: 1px solid #e2e8f0;">
                    <p style="color: #4a5568; line-height: 1.6; margin: 0;">
                        <strong>Interests:</strong> <?php echo implode(', ', $resume_data['interests']); ?>
                    </p>
                </div>
            </section>
            <?php endif; ?>
        </main>

        <!-- Footer -->
        <footer class="footer">
            <p>&copy; <?php echo date('Y'); ?> <?php echo $resume_data['personal_info']['name']; ?>. All rights reserved.</p>
            <div class="footer-actions">
                <button onclick="window.print()" class="print-btn">
                    <i class="fas fa-print"></i> Print Resume
                </button>
                <a href="download.php" class="download-btn">
                    <i class="fas fa-download"></i> Download PDF
                </a>
            </div>
        </footer>
    </div>

    <script src="script.js"></script>
</body>
</html>