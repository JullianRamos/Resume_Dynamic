<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require 'db.php';

$about = $conn->query('SELECT * FROM about LIMIT 1')->fetch_assoc();
$skills = $conn->query('SELECT * FROM skills ORDER BY id ASC');
$projects = $conn->query('SELECT * FROM projects ORDER BY id ASC');
$education = $conn->query('SELECT * FROM education ORDER BY id ASC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Resume - Dynamic</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="container inner">
        <div>
            <span class="chip">Resume</span>
            <h1>Jullian Rafael P. Ramos</h1>
            <p class="tagline">Aspiring Network Engineer</p>
        </div>
        <nav class="nav-links">
            <a href="#about">About</a>
            <a href="#skills">Skills</a>
            <a href="#projects">Projects</a>
            <a href="#education">Education</a>
            <a href="admin.php">Edit Resume</a>
            <a href="logout.php" class="btn-logout">Logout</a>
        </nav>
    </div>
</header>

<main class="container">
    <div class="layout">
        <div class="column">
            <section id="about" class="card">
                <div class="card-inner">
                    <h2>About Yourself</h2>
                    <p><?php echo nl2br(htmlspecialchars($about['content'] ?? '')); ?></p>
                    <?php if (!empty($about['image_path'])): ?>
                        <div class="media">
                            <img src="<?php echo htmlspecialchars($about['image_path']); ?>" alt="About image" />
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <section id="projects" class="card">
                <div class="card-inner">
                    <h2>Projects</h2>
                    <?php while ($row = $projects->fetch_assoc()): ?>
                        <article class="project">
                            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                            <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                            <p><strong>Technologies:</strong> <?php echo htmlspecialchars($row['technologies']); ?></p>
                        </article>
                    <?php endwhile; ?>
                </div>
            </section>
        </div>

        <div class="column">
            <section id="skills" class="card">
                <div class="card-inner">
                    <h2>Technical Skills</h2>
                    <ul>
                        <?php while ($row = $skills->fetch_assoc()): ?>
                            <li><strong><?php echo htmlspecialchars($row['category']); ?>:</strong> <?php echo htmlspecialchars($row['details']); ?></li>
                        <?php endwhile; ?>
                    </ul>
                </div>
            </section>

            <section id="education" class="card">
                <div class="card-inner">
                    <h2>Education & Certifications</h2>
                    <ul>
                        <?php while ($row = $education->fetch_assoc()): ?>
                            <li>
                                <strong><?php echo htmlspecialchars($row['title']); ?></strong> –
                                <?php echo htmlspecialchars($row['institution']); ?> (<?php echo htmlspecialchars($row['year']); ?>)
                                <?php if (!empty($row['details'])): ?>
                                    <br><?php echo nl2br(htmlspecialchars($row['details'])); ?>
                                <?php endif; ?>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                </div>
            </section>
        </div>
    </div>
</main>

<footer class="site-footer">
    <div class="container">
        <p>&copy; <span id="year"></span> Jullian Rafael P. Ramos. Dynamic Resume.</p>
    </div>
    <script>
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>
</footer>
</body>
</html>
