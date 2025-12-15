<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();

$conn = getDB();

// Handle actions
if(isset($_GET['action'])) {
    if($_GET['action'] == 'add') {
        // Add new promotion
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $company_name = sanitize($_POST['company_name']);
            $description = sanitize($_POST['description']);
            $website_url = sanitize($_POST['website_url']);
            $contact_email = sanitize($_POST['contact_email']);
            $contact_phone = sanitize($_POST['contact_phone']);
            $start_date = sanitize($_POST['start_date']);
            $end_date = sanitize($_POST['end_date']);
            $is_active = isset($_POST['is_active']) ? 1 : 0;
            
            $sql = "INSERT INTO promotions (company_name, description, website_url, contact_email, contact_phone, start_date, end_date, is_active) 
                    VALUES ('$company_name', '$description', '$website_url', '$contact_email', '$contact_phone', '$start_date', '$end_date', $is_active)";
            if($conn->query($sql)) {
                echo "<script>alert('Promotion added successfully!'); window.location.href='manage-promotions.php';</script>";
            }
        }
    } elseif($_GET['action'] == 'edit' && isset($_GET['id'])) {
        // Edit promotion
        $id = intval($_GET['id']);
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $company_name = sanitize($_POST['company_name']);
            $description = sanitize($_POST['description']);
            $website_url = sanitize($_POST['website_url']);
            $contact_email = sanitize($_POST['contact_email']);
            $contact_phone = sanitize($_POST['contact_phone']);
            $start_date = sanitize($_POST['start_date']);
            $end_date = sanitize($_POST['end_date']);
            $is_active = isset($_POST['is_active']) ? 1 : 0;
            
            $sql = "UPDATE promotions SET 
                    company_name = '$company_name',
                    description = '$description',
                    website_url = '$website_url',
                    contact_email = '$contact_email',
                    contact_phone = '$contact_phone',
                    start_date = '$start_date',
                    end_date = '$end_date',
                    is_active = $is_active
                    WHERE id = $id";
            if($conn->query($sql)) {
                echo "<script>alert('Promotion updated!'); window.location.href='manage-promotions.php';</script>";
            }
        }
        $edit_result = $conn->query("SELECT * FROM promotions WHERE id = $id");
        $edit_promo = $edit_result->fetch_assoc();
    } elseif($_GET['action'] == 'delete' && isset($_GET['id'])) {
        // Delete promotion
        $id = intval($_GET['id']);
        $conn->query("DELETE FROM promotions WHERE id = $id");
        echo "<script>alert('Promotion deleted!'); window.location.href='manage-promotions.php';</script>";
    } elseif($_GET['action'] == 'toggle' && isset($_GET['id'])) {
        // Toggle active status
        $id = intval($_GET['id']);
        $result = $conn->query("SELECT is_active FROM promotions WHERE id = $id");
        $promo = $result->fetch_assoc();
        $new_status = $promo['is_active'] ? 0 : 1;
        $conn->query("UPDATE promotions SET is_active = $new_status WHERE id = $id");
        echo "<script>alert('Status updated!'); window.location.href='manage-promotions.php';</script>";
    }
}

// Get all promotions
$result = $conn->query("SELECT * FROM promotions ORDER BY created_at DESC");
$promotions = [];
while($row = $result->fetch_assoc()) {
    $promotions[] = $row;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Promotions - Nigat Tech</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f7fb; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { background: white; padding: 20px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header h1 { color: #2563eb; margin-bottom: 10px; }
        .form-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .form-group textarea { min-height: 100px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .promotions-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px; }
        .promotion-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .promotion-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .status-badge { padding: 3px 10px; border-radius: 20px; font-size: 0.85rem; font-weight: 500; }
        .active-badge { background: #d1fae5; color: #065f46; }
        .inactive-badge { background: #f1f5f9; color: #64748b; }
        .btn { display: inline-block; padding: 10px 20px; background: #2563eb; color: white; text-decoration: none; border-radius: 5px; margin-right: 10px; }
        .btn-sm { padding: 5px 10px; font-size: 0.85rem; }
        .btn-success { background: #10b981; }
        .btn-warning { background: #f59e0b; }
        .btn-danger { background: #ef4444; }
        .btn-secondary { background: #7c3aed; }
        .checkbox-group { display: flex; align-items: center; gap: 10px; }
        .checkbox-group input { width: auto; }
        .back-link { display: inline-block; margin-top: 20px; color: #666; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-bullhorn"></i> Manage Promotions</h1>
            <p>Welcome, <?php echo $_SESSION['admin_name']; ?>! | <a href="dashboard.php">Dashboard</a> | <a href="logout.php">Logout</a></p>
        </div>
        
        <?php if(isset($_GET['action']) && ($_GET['action'] == 'add' || ($_GET['action'] == 'edit' && isset($edit_promo)))): ?>
            <!-- Add/Edit Form -->
            <div class="form-container">
                <h2><?php echo isset($edit_promo) ? 'Edit Promotion' : 'Add New Promotion'; ?></h2>
                <form method="POST" action="?action=<?php echo isset($edit_promo) ? 'edit&id=' . $edit_promo['id'] : 'add'; ?>">
                    <div class="form-group">
                        <label>Company Name *</label>
                        <input type="text" name="company_name" value="<?php echo isset($edit_promo) ? htmlspecialchars($edit_promo['company_name']) : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Description *</label>
                        <textarea name="description" required><?php echo isset($edit_promo) ? htmlspecialchars($edit_promo['description']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Website URL</label>
                            <input type="url" name="website_url" value="<?php echo isset($edit_promo) ? htmlspecialchars($edit_promo['website_url']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Contact Email</label>
                            <input type="email" name="contact_email" value="<?php echo isset($edit_promo) ? htmlspecialchars($edit_promo['contact_email']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Contact Phone</label>
                            <input type="tel" name="contact_phone" value="<?php echo isset($edit_promo) ? htmlspecialchars($edit_promo['contact_phone']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Active Status</label>
                            <div class="checkbox-group">
                                <input type="checkbox" name="is_active" id="is_active" value="1" <?php echo (isset($edit_promo) && $edit_promo['is_active']) ? 'checked' : ''; ?>>
                                <label for="is_active">Active Promotion</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" name="start_date" value="<?php echo isset($edit_promo) ? $edit_promo['start_date'] : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>End Date</label>
                            <input type="date" name="end_date" value="<?php echo isset($edit_promo) ? $edit_promo['end_date'] : ''; ?>">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> <?php echo isset($edit_promo) ? 'Update Promotion' : 'Save Promotion'; ?>
                    </button>
                    <a href="manage-promotions.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        <?php else: ?>
            <!-- Promotions List -->
            <div style="text-align: right; margin-bottom: 20px;">
                <a href="?action=add" class="btn btn-success"><i class="fas fa-plus"></i> Add New Promotion</a>
                <a href="dashboard.php" class="btn">Back to Dashboard</a>
            </div>
            
            <?php if(!empty($promotions)): ?>
                <div class="promotions-grid">
                    <?php foreach($promotions as $promo): ?>
                        <div class="promotion-card">
                            <div class="promotion-header">
                                <h3 style="margin: 0; color: #2563eb;"><?php echo htmlspecialchars($promo['company_name']); ?></h3>
                                <span class="status-badge <?php echo $promo['is_active'] ? 'active-badge' : 'inactive-badge'; ?>">
                                    <?php echo $promo['is_active'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </div>
                            
                            <p style="margin-bottom: 15px; line-height: 1.6;"><?php echo htmlspecialchars(substr($promo['description'], 0, 150)) . '...'; ?></p>
                            
                            <div style="margin-bottom: 15px; font-size: 0.9rem;">
                                <?php if($promo['contact_email']): ?>
                                    <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($promo['contact_email']); ?></p>
                                <?php endif; ?>
                                <?php if($promo['contact_phone']): ?>
                                    <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($promo['contact_phone']); ?></p>
                                <?php endif; ?>
                                <?php if($promo['website_url']): ?>
                                    <p><i class="fas fa-globe"></i> <?php echo htmlspecialchars($promo['website_url']); ?></p>
                                <?php endif; ?>
                                <?php if($promo['start_date'] || $promo['end_date']): ?>
                                    <p><i class="fas fa-calendar"></i> 
                                        <?php echo $promo['start_date'] ? date('M d, Y', strtotime($promo['start_date'])) : 'Not set'; ?> 
                                        to 
                                        <?php echo $promo['end_date'] ? date('M d, Y', strtotime($promo['end_date'])) : 'Not set'; ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                            
                            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                <a href="?action=edit&id=<?php echo $promo['id']; ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="?action=toggle&id=<?php echo $promo['id']; ?>" class="btn btn-sm <?php echo $promo['is_active'] ? 'btn-secondary' : 'btn-success'; ?>">
                                    <i class="fas fa-power-off"></i> <?php echo $promo['is_active'] ? 'Deactivate' : 'Activate'; ?>
                                </a>
                                <a href="?action=delete&id=<?php echo $promo['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this promotion?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 40px; background: white; border-radius: 10px; margin-top: 20px;">
                    <i class="fas fa-bullhorn" style="font-size: 3rem; color: #666; margin-bottom: 20px;"></i>
                    <h3>No promotions yet</h3>
                    <p>Add your first promotion using the "Add New Promotion" button.</p>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <a href="<?php echo SITE_URL; ?>pages/promotions.php" target="_blank" class="back-link">
            <i class="fas fa-external-link-alt"></i> View Promotions Page
        </a>
    </div>
</body>
</html>