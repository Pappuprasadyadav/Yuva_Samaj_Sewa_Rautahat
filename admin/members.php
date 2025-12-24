<?php
require_once '../config.php';
require_once '../includes/functions.php';
require_admin_login();

$members = read_json_file('members.json');
$error = '';
$success = '';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $members = array_filter($members, function($m) use ($id) {
        return ($m['id'] ?? 0) !== $id;
    });
    $members = array_values($members); // Re-index array
    write_json_file('members.json', $members);
    $success = 'Member deleted successfully!';
    header('Location: members.php?success=1');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $name = sanitize_input($_POST['name'] ?? '');
    $name_nepali = sanitize_input($_POST['name_nepali'] ?? '');
    $role = sanitize_input($_POST['role'] ?? '');
    $image = sanitize_input($_POST['image'] ?? '');
    
    if (empty($name) || empty($role)) {
        $error = 'Name and Role are required!';
    } else {
        // Handle file upload
        $upload_dir = '../assets/Member/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['image_file'];
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $max_size = 5 * 1024 * 1024; // 5MB
            
            if (!in_array($file['type'], $allowed_types)) {
                $error = 'Invalid file type. Only JPEG, PNG, GIF, and WebP images are allowed.';
            } elseif ($file['size'] > $max_size) {
                $error = 'File size too large. Maximum size is 5MB.';
            } else {
                // Generate safe filename
                $name_slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $name));
                $name_slug = trim($name_slug, '-');
                $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = $name_slug . '.' . $extension;
                $filepath = $upload_dir . $filename;
                
                // If file exists, add timestamp
                if (file_exists($filepath)) {
                    $filename = $name_slug . '-' . time() . '.' . $extension;
                    $filepath = $upload_dir . $filename;
                }
                
                if (move_uploaded_file($file['tmp_name'], $filepath)) {
                    $image = 'assets/Member/' . $filename;
                } else {
                    $error = 'Failed to upload image. Please try again.';
                }
            }
        }
        
        if (empty($error)) {
            $next_id = 1;
            if (count($members) > 0) {
                $ids = array_column($members, 'id');
                $next_id = !empty($ids) ? max($ids) + 1 : 1;
            }
            
            // Preserve existing image if no new upload and no manual path provided
            if ($id > 0 && empty($image)) {
                $existing_index = array_search($id, array_column($members, 'id'));
                if ($existing_index !== false) {
                    $image = $members[$existing_index]['image'] ?? '';
                }
            }
            
            $member = [
                'id' => $id > 0 ? $id : $next_id,
                'name' => $name,
                'name_nepali' => $name_nepali,
                'role' => $role,
                'image' => $image,
                'created_at' => $id > 0 ? ($members[array_search($id, array_column($members, 'id'))]['created_at'] ?? date('Y-m-d H:i:s')) : date('Y-m-d H:i:s')
            ];
            
            if ($id > 0) {
                // Update existing
                $index = array_search($id, array_column($members, 'id'));
                if ($index !== false) {
                    $members[$index] = $member;
                }
                $success = 'Member updated successfully!';
            } else {
                // Add new
                $members[] = $member;
                $success = 'Member added successfully!';
            }
            
            write_json_file('members.json', $members);
            header('Location: members.php?success=1');
            exit;
        }
    }
}

// Get member for editing
$edit_member = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    foreach ($members as $member) {
        if (($member['id'] ?? 0) === $edit_id) {
            $edit_member = $member;
            break;
        }
    }
}

if (isset($_GET['success'])) {
    $success = 'Operation completed successfully!';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Members – Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-header {
            background: var(--secondary-color);
            color: var(--primary-color);
            padding: 20px;
            margin-bottom: 30px;
        }
        .admin-nav {
            background: var(--bg-light);
            padding: 15px 20px;
            margin-bottom: 30px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        .admin-nav a {
            padding: 10px 20px;
            background: var(--white);
            border-radius: 6px;
            text-decoration: none;
            color: var(--text-color);
            font-weight: 600;
        }
        .admin-nav a:hover, .admin-nav a.active {
            background: var(--primary-color);
            color: var(--secondary-color);
        }
        .form-container {
            background: var(--white);
            padding: 30px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }
        .table-container {
            background: var(--white);
            border-radius: 12px;
            box-shadow: var(--shadow);
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        th {
            background: var(--bg-light);
            font-weight: 600;
        }
        .btn-small {
            padding: 6px 12px;
            font-size: 14px;
            margin: 0 5px;
        }
        .image-preview {
            margin-top: 10px;
            max-width: 200px;
            max-height: 200px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 5px;
        }
        .image-preview img {
            width: 100%;
            height: auto;
            display: block;
        }
        .current-image {
            margin-top: 10px;
            font-size: 14px;
            color: #666;
        }
        .current-image img {
            max-width: 150px;
            max-height: 150px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <div class="container">
            <h1>Manage Members</h1>
            <p><a href="index.php" style="color: var(--primary-color);">← Dashboard</a> | <a href="logout.php" style="color: var(--primary-color);">Logout</a></p>
        </div>
    </div>

    <div class="container">
        <div class="admin-nav">
            <a href="index.php">Dashboard</a>
            <a href="members.php" class="active">Manage Members</a>
            <a href="programs.php">Manage Programs</a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo sanitize_output($error); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo sanitize_output($success); ?></div>
        <?php endif; ?>

        <div class="form-container">
            <h2><?php echo $edit_member ? 'Edit Member' : 'Add New Member'; ?></h2>
            <form method="POST" action="" enctype="multipart/form-data">
                <?php if ($edit_member): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_member['id']; ?>">
                <?php endif; ?>
                <div class="form-group">
                    <label>Name (English) *</label>
                    <input type="text" name="name" value="<?php echo sanitize_output($edit_member['name'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label>Name (Nepali)</label>
                    <input type="text" name="name_nepali" value="<?php echo sanitize_output($edit_member['name_nepali'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Role *</label>
                    <input type="text" name="role" value="<?php echo sanitize_output($edit_member['role'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label>Upload Image</label>
                    <input type="file" name="image_file" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" onchange="previewImage(this)">
                    <small style="display: block; margin-top: 5px; color: #666;">Accepted formats: JPEG, PNG, GIF, WebP (Max 5MB)</small>
                    <div id="imagePreview" class="image-preview" style="display: none;"></div>
                    <?php if ($edit_member && !empty($edit_member['image'])): ?>
                        <div class="current-image">
                            <strong>Current Image:</strong><br>
                            <img src="../<?php echo sanitize_output($edit_member['image']); ?>" alt="Current image" onerror="this.style.display='none'">
                        </div>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Or Enter Image Path Manually (e.g., assets/Member/name.png)</label>
                    <input type="text" name="image" value="<?php echo sanitize_output($edit_member['image'] ?? ''); ?>" placeholder="Leave empty if uploading file above">
                </div>
                <button type="submit" class="btn btn-primary"><?php echo $edit_member ? 'Update Member' : 'Add Member'; ?></button>
                <?php if ($edit_member): ?>
                    <a href="members.php" class="btn" style="background: var(--bg-light);">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-container">
            <h2 style="padding: 20px 20px 0;">All Members</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Name (Nepali)</th>
                        <th>Role</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($members)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 30px;">No members found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($members as $member): ?>
                            <tr>
                                <td><?php echo $member['id']; ?></td>
                                <td><?php echo sanitize_output($member['name'] ?? ''); ?></td>
                                <td><?php echo sanitize_output($member['name_nepali'] ?? ''); ?></td>
                                <td><?php echo sanitize_output($member['role'] ?? ''); ?></td>
                                <td><?php echo sanitize_output($member['image'] ?? ''); ?></td>
                                <td>
                                    <a href="members.php?edit=<?php echo $member['id']; ?>" class="btn btn-small btn-edit">Edit</a>
                                    <a href="members.php?delete=<?php echo $member['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
            }
        }
    </script>
</body>
</html>

