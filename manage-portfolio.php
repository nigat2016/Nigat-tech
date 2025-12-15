<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();

$conn = getDB();

// Handle actions
if(isset($_GET['action'])) {
    if($_GET['action'] == 'add') {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = sanitize($_POST['title']);
            $description = sanitize($_POST['description']);
            $category = sanitize($_POST['category']);
            $tags = sanitize($_POST['tags']);
            $client_name = sanitize($_POST['client_name']);
            $live_url = sanitize($_POST['live_url']);
            $code_url = sanitize($_POST['code_url']);
            $completion_date = sanitize($_POST['completion_date']);
            $featured = isset($_POST['featured']) ? 1 : 0;
            $display_order = intval($_POST['display_order']);
            
            // Handle image upload
            $image_path = '';
            if(isset($_FILES['project_image']) && $_FILES['project_image']['error'] == 0) {
                $upload_dir = '../assets/images/portfolio/';
                if(!file_exists($upload_dir)) mkdir($upload_dir, 0755, true);
                
                $file_name = time() . '_' . basename($_FILES['project_image']['name']);
                $target_file = $upload_dir . $file_name;
                
                if(move_uploaded_file($_FILES['project_image']['tmp_name'], $target_file)) {
                    $image_path = 'assets/images/portfolio/' . $file_name;
                }
            }
            
            $sql = "INSERT INTO portfolio_projects (title, description, category, tags, client_name, 
                    live_url, code_url, completion_date, featured, display_order, image_path) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssssiis", $title, $description, $category, $tags, $client_name,
                             $live_url, $code_url, $completion_date, $featured, $display_order, $image_path);
            
            if($stmt->execute()) {
                echo "<script>alert('Project added successfully!'); window.location.href='manage-portfolio.php';</script>";
            }
        }
    }
    elseif($_GET['action'] == 'delete' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $conn->query("DELETE FROM portfolio_projects WHERE id = $id");
        echo "<script>alert('Project deleted!'); window.location.href='manage-portfolio.php';</script>";
    }
    elseif($_GET['action'] == 'toggle_featured' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $conn->query("UPDATE portfolio_projects SET featured = NOT featured WHERE id = $id");
        echo "<script>alert('Featured status updated!'); window.location.href='manage-portfolio.php';</script>";
    }
}

// Get all projects
$result = $conn->query("SELECT * FROM portfolio_projects ORDER BY display_order, created_at DESC");
$projects = [];
while($row = $result->fetch_assoc()) {
    $projects[] = $row;
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Portfolio</title>
    <style>
        /* Add admin styles for portfolio management */
        .portfolio-admin {
            padding: 20px;
        }
        
        .portfolio-form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .portfolio-grid-admin {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .portfolio-item-admin {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="portfolio-admin">
        <h1><i class="fas fa-briefcase"></i> Manage Portfolio</h1>
        
        <?php if(isset($_GET['action']) && $_GET['action'] == 'add'): ?>
            <!-- Add Project Form -->
            <div class="portfolio-form">
                <h2>Add New Project</h2>
                <form method="POST" action="?action=add" enctype="multipart/form-data">
                    <!-- Form fields for project details -->
                    <input type="text" name="title" placeholder="Project Title" required>
                    <textarea name="description" placeholder="Project Description" required></textarea>
                    <!-- Add more fields as needed -->
                    <button type="submit">Add Project</button>
                </form>
            </div>
        <?php else: ?>
            <!-- Projects List -->
            <a href="?action=add" class="btn btn-primary">Add New Project</a>
            
            <div class="portfolio-grid-admin">
                <?php foreach($projects as $project): ?>
                    <div class="portfolio-item-admin">
                        <h3><?php echo $project['title']; ?></h3>
                        <p><?php echo substr($project['description'], 0, 100); ?>...</p>
                        <div class="actions">
                            <a href="?action=toggle_featured&id=<?php echo $project['id']; ?>">
                                <?php echo $project['featured'] ? 'Unfeature' : 'Feature'; ?>
                            </a>
                            <a href="?action=delete&id=<?php echo $project['id']; ?>" 
                               onclick="return confirm('Delete this project?')">Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>