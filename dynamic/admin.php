<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require 'db.php';

$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_about'])) {
        $content = $_POST['about_content'] ?? '';
        $imagePath = null;

        if (!empty($_FILES['about_image']['name'])) {
            $target = $uploadDir . basename($_FILES['about_image']['name']);
            if (move_uploaded_file($_FILES['about_image']['tmp_name'], $target)) {
                $imagePath = $target;
            }
        }

        $result = $conn->query('SELECT id FROM about LIMIT 1');
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $id = (int)$row['id'];
            if ($imagePath) {
                $stmt = $conn->prepare('UPDATE about SET content = ?, image_path = ? WHERE id = ?');
                $stmt->bind_param('ssi', $content, $imagePath, $id);
            } else {
                $stmt = $conn->prepare('UPDATE about SET content = ? WHERE id = ?');
                $stmt->bind_param('si', $content, $id);
            }
            $stmt->execute();
        } else {
            $stmt = $conn->prepare('INSERT INTO about (content, image_path) VALUES (?, ?)');
            $stmt->bind_param('ss', $content, $imagePath);
            $stmt->execute();
        }
    }

    if (isset($_POST['add_skill'])) {
        $category = $_POST['category'] ?? '';
        $details = $_POST['details'] ?? '';
        $stmt = $conn->prepare('INSERT INTO skills (category, details) VALUES (?, ?)');
        $stmt->bind_param('ss', $category, $details);
        $stmt->execute();
    }

    if (isset($_POST['update_skill'])) {
        $id = (int)($_POST['skill_id'] ?? 0);
        $category = $_POST['category'] ?? '';
        $details = $_POST['details'] ?? '';
        $stmt = $conn->prepare('UPDATE skills SET category = ?, details = ? WHERE id = ?');
        $stmt->bind_param('ssi', $category, $details, $id);
        $stmt->execute();
    }

    if (isset($_POST['delete_skill'])) {
        $id = (int)($_POST['skill_id'] ?? 0);
        $stmt = $conn->prepare('DELETE FROM skills WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }

    if (isset($_POST['add_project'])) {
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $technologies = $_POST['technologies'] ?? '';
        $stmt = $conn->prepare('INSERT INTO projects (title, description, technologies) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $title, $description, $technologies);
        $stmt->execute();
    }

    if (isset($_POST['update_project'])) {
        $id = (int)($_POST['project_id'] ?? 0);
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $technologies = $_POST['technologies'] ?? '';
        $stmt = $conn->prepare('UPDATE projects SET title = ?, description = ?, technologies = ? WHERE id = ?');
        $stmt->bind_param('sssi', $title, $description, $technologies, $id);
        $stmt->execute();
    }

    if (isset($_POST['delete_project'])) {
        $id = (int)($_POST['project_id'] ?? 0);
        $stmt = $conn->prepare('DELETE FROM projects WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }

    if (isset($_POST['add_education'])) {
        $title = $_POST['title'] ?? '';
        $institution = $_POST['institution'] ?? '';
        $year = $_POST['year'] ?? '';
        $details = $_POST['details'] ?? '';
        $stmt = $conn->prepare('INSERT INTO education (title, institution, year, details) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $title, $institution, $year, $details);
        $stmt->execute();
    }

    if (isset($_POST['update_education'])) {
        $id = (int)($_POST['education_id'] ?? 0);
        $title = $_POST['title'] ?? '';
        $institution = $_POST['institution'] ?? '';
        $year = $_POST['year'] ?? '';
        $details = $_POST['details'] ?? '';
        $stmt = $conn->prepare('UPDATE education SET title = ?, institution = ?, year = ?, details = ? WHERE id = ?');
        $stmt->bind_param('ssssi', $title, $institution, $year, $details, $id);
        $stmt->execute();
    }

    if (isset($_POST['delete_education'])) {
        $id = (int)($_POST['education_id'] ?? 0);
        $stmt = $conn->prepare('DELETE FROM education WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }
}

$about = $conn->query('SELECT * FROM about LIMIT 1')->fetch_assoc();
$skills = $conn->query('SELECT * FROM skills ORDER BY id DESC');
$projects = $conn->query('SELECT * FROM projects ORDER BY id DESC');
$education = $conn->query('SELECT * FROM education ORDER BY id DESC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Dynamic Resume</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="container inner">
        <div>
            <span class="chip">Admin</span>
            <h1>Admin Panel</h1>
            <p class="tagline">Manage your dynamic resume content</p>
        </div>
        <nav class="nav-links">
            <a href="index.php">View Resume</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>
</header>

<main class="container">
    <section class="card">
        <h2>About Yourself</h2>
        <form method="post" enctype="multipart/form-data">
            <textarea name="about_content" rows="6" required><?php echo htmlspecialchars($about['content'] ?? ''); ?></textarea>
            <p>Current image/GIF:
                <?php if (!empty($about['image_path'])): ?>
                    <br><img src="<?php echo htmlspecialchars($about['image_path']); ?>" alt="About image" class="thumb">
                <?php else: ?>
                    None
                <?php endif; ?>
            </p>
            <label>Upload new image/GIF
                <input type="file" name="about_image" accept="image/*">
            </label>
            <button type="submit" name="update_about">Save About Section</button>
        </form>
    </section>

    <section class="card">
        <h2>Technical Skills</h2>
        <form method="post" class="inline-form">
            <input type="text" name="category" placeholder="Category (e.g. Languages)" required>
            <input type="text" name="details" placeholder="Details" required>
            <button type="submit" name="add_skill">Add Skill</button>
        </form>
        <table class="data-table">
            <thead>
                <tr><th>ID</th><th>Category</th><th>Details</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php while ($row = $skills->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td colspan="3">
                        <form method="post" class="inline-form">
                            <input type="hidden" name="skill_id" value="<?php echo $row['id']; ?>">
                            <input type="text" name="category" value="<?php echo htmlspecialchars($row['category']); ?>" required>
                            <input type="text" name="details" value="<?php echo htmlspecialchars($row['details']); ?>" required>
                            <button type="submit" name="update_skill">Update</button>
                            <button type="submit" name="delete_skill" onclick="return confirm('Delete this skill?');">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </section>

    <section class="card">
        <h2>Projects</h2>
        <form method="post">
            <input type="text" name="title" placeholder="Project title" required>
            <textarea name="description" rows="3" placeholder="Project description" required></textarea>
            <input type="text" name="technologies" placeholder="Technologies used" required>
            <button type="submit" name="add_project">Add Project</button>
        </form>
        <table class="data-table">
            <thead>
                <tr><th>ID</th><th>Project</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php while ($row = $projects->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="project_id" value="<?php echo $row['id']; ?>">
                            <input type="text" name="title" value="<?php echo htmlspecialchars($row['title']); ?>" required>
                            <textarea name="description" rows="2" required><?php echo htmlspecialchars($row['description']); ?></textarea>
                            <input type="text" name="technologies" value="<?php echo htmlspecialchars($row['technologies']); ?>" required>
                            <button type="submit" name="update_project">Update</button>
                            <button type="submit" name="delete_project" onclick="return confirm('Delete this project?');">Delete</button>
                        </form>
                    </td>
                    <td></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </section>

    <section class="card">
        <h2>Education & Certifications</h2>
        <form method="post">
            <input type="text" name="title" placeholder="Title (e.g. BS in Computer Science)" required>
            <input type="text" name="institution" placeholder="Institution" required>
            <input type="text" name="year" placeholder="Year" required>
            <textarea name="details" rows="2" placeholder="Details (optional)"></textarea>
            <button type="submit" name="add_education">Add Education/Certification</button>
        </form>
        <table class="data-table">
            <thead>
                <tr><th>ID</th><th>Education / Certification</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php while ($row = $education->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="education_id" value="<?php echo $row['id']; ?>">
                            <input type="text" name="title" value="<?php echo htmlspecialchars($row['title']); ?>" required>
                            <input type="text" name="institution" value="<?php echo htmlspecialchars($row['institution']); ?>" required>
                            <input type="text" name="year" value="<?php echo htmlspecialchars($row['year']); ?>" required>
                            <textarea name="details" rows="2"><?php echo htmlspecialchars($row['details']); ?></textarea>
                            <button type="submit" name="update_education">Update</button>
                            <button type="submit" name="delete_education" onclick="return confirm('Delete this entry?');">Delete</button>
                        </form>
                    </td>
                    <td></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </section>
</main>
</body>
</html>
