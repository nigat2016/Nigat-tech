<?php
session_start();

// Check if logged in
if(!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit();
}

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_post'])) {
    $title = htmlspecialchars($_POST['title']);
    $content = htmlspecialchars($_POST['content']);
    $excerpt = htmlspecialchars($_POST['excerpt']);
    $category = htmlspecialchars($_POST['category']);
    
    // In a real system, this would save to database
    // For now, we'll just show a success message
    $success = "Blog post '$title' has been added successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Blog Posts - Nigat Tech</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fb;
        }
        
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .admin-header {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .admin-header h1 {
            color: #2563eb;
            margin-bottom: 10px;
        }
        
        .admin-nav {
            display: flex;
            gap: 15px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        .admin-nav a {
            padding: 10px 20px;
            background: #f8fafc;
            border-radius: 5px;
            text-decoration: none;
            color: #333;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        
        .admin-nav a:hover {
            background: #2563eb;
            color: white;
        }
        
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 500;
            color: #333;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .form-group textarea {
            min-height: 200px;
            resize: vertical;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: #7c3aed;
        }
        
        .btn-success {
            background: #10b981;
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border: 1px solid transparent;
        }
        
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-color: #a7f3d0;
        }
        
        .alert-info {
            background: #dbeafe;
            color: #1e40af;
            border-color: #bfdbfe;
        }
        
        .posts-table {
            width: 100%;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .posts-table th,
        .posts-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .posts-table th {
            background: #f8fafc;
            font-weight: 600;
            color: #1e293b;
        }
        
        .posts-table tr:hover {
            background: #f8fafc;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 0.85rem;
        }
        
        .btn-danger {
            background: #ef4444;
        }
        
        .btn-warning {
            background: #f59e0b;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #64748b;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #cbd5e1;
        }
        
        @media (max-width: 768px) {
            .admin-container {
                padding: 10px;
            }
            
            .admin-nav {
                flex-direction: column;
            }
            
            .admin-nav a {
                justify-content: center;
            }
            
            .posts-table {
                display: block;
                overflow-x: auto;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1><i class="fas fa-newspaper"></i> Manage Blog Posts</h1>
            <p>Welcome, <?php echo $_SESSION['admin_name']; ?>! Post daily technology news and updates here.</p>
            
            <div class="admin-nav">
                <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="../pages/blog.php" target="_blank"><i class="fas fa-eye"></i> View Blog</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        
        <?php if(isset($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['action']) && $_GET['action'] == 'add'): ?>
            <!-- Add Post Form -->
            <div class="form-container">
                <h2 style="color: #2563eb; margin-bottom: 25px;">Add New Blog Post</h2>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="title">Post Title *</label>
                        <input type="text" id="title" name="title" required placeholder="Enter post title">
                    </div>
                    
                    <div class="form-group">
                        <label for="excerpt">Short Description *</label>
                        <textarea id="excerpt" name="excerpt" required placeholder="Brief summary of the post (shown on homepage)" rows="3"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="content">Full Content *</label>
                        <textarea id="content" name="content" required placeholder="Write your blog post content here..." rows="10"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="category">Category *</label>
                        <select id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="Technology News">Technology News</option>
                            <option value="Software Updates">Software Updates</option>
                            <option value="Web Development">Web Development</option>
                            <option value="Mobile Apps">Mobile Apps</option>
                            <option value="Security">Security</option>
                            <option value="Tutorial">Tutorial</option>
                            <option value="Business">Business</option>
                        </select>
                    </div>
                    
                    <div style="display: flex; gap: 15px; margin-top: 30px;">
                        <button type="submit" name="add_post" class="btn btn-success">
                            <i class="fas fa-paper-plane"></i> Publish Post
                        </button>
                        <a href="manage-posts.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <!-- Posts List and Add Button -->
            <div style="text-align: right; margin-bottom: 20px;">
                <a href="?action=add" class="btn btn-success">
                    <i class="fas fa-plus"></i> Add New Post
                </a>
            </div>
            
            <!-- Existing Posts Table -->
            <table class="posts-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- In a real system, posts would come from database -->
                    <!-- For now, showing empty state -->
                    <tr>
                        <td colspan="5" class="empty-state">
                            <i class="fas fa-newspaper"></i>
                            <h3>No blog posts yet</h3>
                            <p>Click "Add New Post" to create your first blog post.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <!-- Instructions -->
            <div class="form-container">
                <h3 style="color: #2563eb; margin-bottom: 15px;">How to Post Daily Tech News:</h3>
                <ol style="margin-left: 20px; line-height: 1.8;">
                    <li><strong>Click "Add New Post"</strong> button above</li>
                    <li><strong>Fill in the form:</strong>
                        <ul style="margin-left: 20px; margin-top: 10px;">
                            <li>Title: Clear and descriptive title</li>
                            <li>Short Description: Brief summary (shows on homepage)</li>
                            <li>Content: Full article with details</li>
                            <li>Category: Choose relevant category</li>
                        </ul>
                    </li>
                    <li><strong>Click "Publish Post"</strong> to save</li>
                    <li><strong>View your post</strong> on the website blog page</li>
                </ol>
                
                <div class="alert alert-info" style="margin-top: 20px;">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Note:</strong> In this demo version, posts are not saved to database. 
                    In the full version, they would be stored and displayed on the website.
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
    // Form validation
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        if(form) {
            form.addEventListener('submit', function(e) {
                const title = document.getElementById('title');
                const excerpt = document.getElementById('excerpt');
                const content = document.getElementById('content');
                const category = document.getElementById('category');
                
                if(!title.value.trim() || !excerpt.value.trim() || !content.value.trim() || !category.value) {
                    e.preventDefault();
                    alert('Please fill all required fields!');
                }
            });
        }
    });
    </script>
</body>
</html>