<?php
require_once '../config.php';
require_once '../includes/functions.php';
require_admin_login();

$programs = read_json_file('programs.json');
$error = '';
$success = '';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $programs = array_filter($programs, function($p) use ($id) {
        return ($p['id'] ?? 0) !== $id;
    });
    $programs = array_values($programs);
    write_json_file('programs.json', $programs);
    header('Location: programs.php?success=1');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $title = sanitize_input($_POST['title'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');
    $center = sanitize_input($_POST['center'] ?? '');
    $location = sanitize_input($_POST['location'] ?? '');
    $date_organized = sanitize_input($_POST['date_organized'] ?? '');
    $image = sanitize_input($_POST['image'] ?? '');
    $slug = sanitize_input($_POST['slug'] ?? '');
    
    if (empty($title) || empty($description)) {
        $error = 'Title and Description are required!';
    } else {
        // Handle file upload
        $upload_dir = '../assets/images/programs/';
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
                // Generate safe filename from slug or title
                $name_slug = !empty($slug) ? $slug : strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $title));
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
                    $image = 'assets/images/programs/' . $filename;
                } else {
                    $error = 'Failed to upload image. Please try again.';
                }
            }
        }
        
        if (empty($error)) {
            $next_id = 1;
            if (count($programs) > 0) {
                $ids = array_column($programs, 'id');
                $next_id = !empty($ids) ? max($ids) + 1 : 1;
            }
            
            // Preserve existing image if no new upload and no manual path provided
            if ($id > 0 && empty($image)) {
                $existing_index = array_search($id, array_column($programs, 'id'));
                if ($existing_index !== false) {
                    $image = $programs[$existing_index]['image'] ?? '';
                }
            }
            
            // Auto-generate slug if not provided
            if (empty($slug)) {
                $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $title));
                $slug = trim($slug, '-');
            }
            
            $program = [
                'id' => $id > 0 ? $id : $next_id,
                'title' => $title,
                'description' => $description,
                'center' => $center,
                'location' => $location,
                'date_organized' => $date_organized,
                'image' => $image,
                'slug' => $slug,
                'created_at' => $id > 0 ? ($programs[array_search($id, array_column($programs, 'id'))]['created_at'] ?? date('Y-m-d H:i:s')) : date('Y-m-d H:i:s')
            ];
            
            if ($id > 0) {
                $index = array_search($id, array_column($programs, 'id'));
                if ($index !== false) {
                    $programs[$index] = $program;
                }
                $success = 'Program updated successfully!';
            } else {
                $programs[] = $program;
                $success = 'Program added successfully!';
            }
            
            write_json_file('programs.json', $programs);
            header('Location: programs.php?success=1');
            exit;
        }
    }
}

// Get program for editing
$edit_program = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    foreach ($programs as $program) {
        if (($program['id'] ?? 0) === $edit_id) {
            $edit_program = $program;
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
    <title>Manage Programs – Admin</title>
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
        .form-group textarea {
            min-height: 120px;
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
            max-width: 300px;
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
            max-width: 200px;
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
            <h1>Manage Programs</h1>
            <p><a href="index.php" style="color: var(--primary-color);">← Dashboard</a> | <a href="logout.php" style="color: var(--primary-color);">Logout</a></p>
        </div>
    </div>

    <div class="container">
        <div class="admin-nav">
            <a href="index.php">Dashboard</a>
            <a href="members.php">Manage Members</a>
            <a href="programs.php" class="active">Manage Programs</a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo sanitize_output($error); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo sanitize_output($success); ?></div>
        <?php endif; ?>

        <div class="form-container">
            <h2><?php echo $edit_program ? 'Edit Program' : 'Add New Program'; ?></h2>
            <form method="POST" action="" enctype="multipart/form-data">
                <?php if ($edit_program): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_program['id']; ?>">
                <?php endif; ?>
                <div class="form-group">
                    <label>Title *</label>
                    <input type="text" name="title" value="<?php echo sanitize_output($edit_program['title'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label>Description *</label>
                    <textarea name="description" class="form-group textarea" style="width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px; font-family: inherit; min-height: 120px;" required><?php echo sanitize_output($edit_program['description'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Center</label>
                    <input type="text" name="center" value="<?php echo sanitize_output($edit_program['center'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" value="<?php echo sanitize_output($edit_program['location'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Date Organized</label>
                    <input type="text" name="date_organized" value="<?php echo sanitize_output($edit_program['date_organized'] ?? ''); ?>" placeholder="e.g., June 16, 2025">
                </div>
                <div class="form-group">
                    <label>Upload Image</label>
                    <input type="file" name="image_file" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" onchange="previewImage(this)">
                    <small style="display: block; margin-top: 5px; color: #666;">Accepted formats: JPEG, PNG, GIF, WebP (Max 5MB)</small>
                    <div id="imagePreview" class="image-preview" style="display: none;"></div>
                    <?php if ($edit_program && !empty($edit_program['image'])): ?>
                        <div class="current-image">
                            <strong>Current Image:</strong><br>
                            <img src="../<?php echo sanitize_output($edit_program['image']); ?>" alt="Current image" onerror="this.style.display='none'">
                        </div>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Or Enter Image Path Manually (e.g., assets/images/programs/program-name.jpg)</label>
                    <input type="text" name="image" value="<?php echo sanitize_output($edit_program['image'] ?? ''); ?>" placeholder="Leave empty if uploading file above">
                </div>
                <div class="form-group">
                    <label>Slug (URL-friendly name)</label>
                    <input type="text" name="slug" value="<?php echo sanitize_output($edit_program['slug'] ?? ''); ?>" placeholder="e.g., computer-training">
                </div>
                <button type="submit" class="btn btn-primary"><?php echo $edit_program ? 'Update Program' : 'Add Program'; ?></button>
                <?php if ($edit_program): ?>
                    <a href="programs.php" class="btn" style="background: var(--bg-light);">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-container">
            <h2 style="padding: 20px 20px 0;">All Programs</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Center</th>
                        <th>Location</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($programs)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 30px;">No programs found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($programs as $program): ?>
                            <tr>
                                <td><?php echo $program['id']; ?></td>
                                <td><?php echo sanitize_output($program['title'] ?? ''); ?></td>
                                <td><?php echo sanitize_output($program['center'] ?? ''); ?></td>
                                <td><?php echo sanitize_output($program['location'] ?? ''); ?></td>
                                <td><?php echo sanitize_output($program['date_organized'] ?? ''); ?></td>
                                <td>
                                    <a href="programs.php?edit=<?php echo $program['id']; ?>" class="btn btn-small btn-edit">Edit</a>
                                    <a href="programs.php?delete=<?php echo $program['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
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

