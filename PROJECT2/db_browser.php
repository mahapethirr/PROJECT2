<?php
// Database Browser - Simple interface to view database tables

include 'connection.php';

// Get list of tables
$tables_result = mysqli_query($conn, "SHOW TABLES FROM si_crud");
$tables = [];
while ($row = mysqli_fetch_row($tables_result)) {
    $tables[] = $row[0];
}

// Get selected table from URL parameter
$selected_table = isset($_GET['table']) ? mysqli_real_escape_string($conn, $_GET['table']) : null;
$table_data = [];
$columns = [];

if ($selected_table && in_array($selected_table, $tables)) {
    // Get column info
    $columns_result = mysqli_query($conn, "DESCRIBE $selected_table");
    while ($row = mysqli_fetch_assoc($columns_result)) {
        $columns[] = $row['Field'];
    }
    
    // Get table data
    $data_result = mysqli_query($conn, "SELECT * FROM $selected_table LIMIT 100");
    while ($row = mysqli_fetch_assoc($data_result)) {
        $table_data[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Database Browser</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .header h1 { margin-bottom: 5px; }
        .header p { opacity: 0.8; }
        .content {
            display: flex;
            height: calc(100vh - 200px);
        }
        .sidebar {
            width: 250px;
            background: #f8f9fa;
            border-right: 1px solid #ddd;
            overflow-y: auto;
            padding: 20px 0;
        }
        .sidebar h3 {
            padding: 10px 20px;
            color: #2c3e50;
            font-size: 14px;
            text-transform: uppercase;
            border-bottom: 1px solid #ddd;
        }
        .sidebar a {
            display: block;
            padding: 10px 20px;
            color: #333;
            text-decoration: none;
            border-left: 3px solid transparent;
            transition: all 0.3s;
        }
        .sidebar a:hover {
            background: #e9ecef;
            border-left-color: #667eea;
        }
        .sidebar a.active {
            background: #667eea;
            color: white;
            border-left-color: #667eea;
        }
        .main {
            flex: 1;
            overflow-y: auto;
            padding: 30px;
        }
        .info {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 14px;
        }
        th {
            background: #2c3e50;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover { background: #f5f5f5; }
        .no-data {
            text-align: center;
            color: #999;
            padding: 40px;
        }
        .select-table {
            text-align: center;
            color: #666;
            padding: 40px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🗄️ Database Browser</h1>
            <p>Database: <strong>si_crud</strong></p>
        </div>
        
        <div class="content">
            <div class="sidebar">
                <h3>📊 Tables</h3>
                <?php foreach ($tables as $table): ?>
                    <a href="?table=<?= urlencode($table); ?>" 
                       class="<?= $selected_table === $table ? 'active' : ''; ?>">
                        📋 <?= htmlspecialchars($table); ?>
                    </a>
                <?php endforeach; ?>
            </div>
            
            <div class="main">
                <?php if ($selected_table): ?>
                    <div class="info">
                        <strong>📋 Table:</strong> <code><?= htmlspecialchars($selected_table); ?></code>
                        | <strong>Records:</strong> <?= count($table_data); ?> (limit 100)
                    </div>
                    
                    <?php if (!empty($table_data)): ?>
                        <table>
                            <thead>
                                <tr>
                                    <?php foreach ($columns as $col): ?>
                                        <th><?= htmlspecialchars($col); ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($table_data as $row): ?>
                                    <tr>
                                        <?php foreach ($columns as $col): ?>
                                            <td><?= htmlspecialchars($row[$col] ?? ''); ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="no-data">❌ Tabel kosong atau tidak ada data</div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="select-table">
                        👈 Pilih tabel dari sidebar untuk melihat data
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
