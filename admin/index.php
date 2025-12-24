<?php
require_once '../config.php';
require_once '../includes/functions.php';
require_admin_login();

$members = read_json_file('members.json');
$programs = read_json_file('programs.json');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard – <?php echo sanitize_output(SITE_NAME); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-header {
            background: var(--secondary-color);
            color: var(--primary-color);
            padding: 20px;
            margin-bottom: 30px;
        }
        .admin-header h1 {
            margin: 0;
            font-size: 28px;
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
            transition: var(--transition);
        }
        .admin-nav a:hover {
            background: var(--primary-color);
            color: var(--secondary-color);
        }
        .admin-nav a.active {
            background: var(--primary-color);
            color: var(--secondary-color);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .stat-card {
            background: var(--white);
            padding: 25px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            text-align: center;
        }
        .stat-card h3 {
            color: var(--text-light);
            font-size: 14px;
            margin-bottom: 10px;
        }
        .stat-card .number {
            font-size: 36px;
            font-weight: 700;
            color: var(--primary-color);
        }
        .table-container {
            background: var(--white);
            border-radius: 12px;
            box-shadow: var(--shadow);
            overflow-x: auto;
            margin-bottom: 30px;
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
            color: var(--text-color);
        }
        .btn-small {
            padding: 6px 12px;
            font-size: 14px;
            margin: 0 5px;
        }
        .btn-danger {
            background: #e74c3c;
            color: white;
        }
        .btn-danger:hover {
            background: #c0392b;
        }
        .btn-edit {
            background: var(--primary-color);
            color: var(--secondary-color);
        }
        .btn-edit:hover {
            background: #e6c035;
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <div class="container">
            <h1>Admin Dashboard</h1>
            <p>Welcome, <?php echo sanitize_output($_SESSION['admin_username']); ?> | <a href="logout.php" style="color: var(--primary-color);">Logout</a></p>
        </div>
    </div>

    <div class="container">
        <div class="admin-nav">
            <a href="index.php" class="active">Dashboard</a>
            <a href="members.php">Manage Members</a>
            <a href="programs.php">Manage Programs</a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Members</h3>
                <div class="number"><?php echo count($members); ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Programs</h3>
                <div class="number"><?php echo count($programs); ?></div>
            </div>
        </div>

        <div class="table-container">
            <h2 style="padding: 20px 20px 0;">Recent Members</h2>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($members)): ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 30px;">No members found. <a href="members.php">Add a member</a></td>
                        </tr>
                    <?php else: ?>
                        <?php foreach (array_slice(array_reverse($members), 0, 5) as $member): ?>
                            <tr>
                                <td><?php echo sanitize_output($member['name'] ?? ''); ?></td>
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

        <div class="table-container">
            <h2 style="padding: 20px 20px 0;">Recent Programs</h2>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($programs)): ?>
                        <tr>
                            <td colspan="3" style="text-align: center; padding: 30px;">No programs found. <a href="programs.php">Add a program</a></td>
                        </tr>
                    <?php else: ?>
                        <?php foreach (array_slice(array_reverse($programs), 0, 5) as $program): ?>
                            <tr>
                                <td><?php echo sanitize_output($program['title'] ?? ''); ?></td>
                                <td><?php echo sanitize_output(substr($program['description'] ?? '', 0, 100)) . '...'; ?></td>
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
</body>
</html>

