<?php
session_start();
include 'koneksi_pgsql.php';

// Cek login dan role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$success = '';
$error = '';

// Handle table operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_column'])) {
        // Tambah kolom baru
        $table_name = $_POST['table_name'];
        $column_name = $_POST['column_name'];
        $data_type = $_POST['data_type'];
        $constraints = $_POST['constraints'];
        
        try {
            $sql = "ALTER TABLE $table_name ADD COLUMN $column_name $data_type $constraints";
            $result = pg_query($koneksi, $sql);
            
            if ($result) {
                $success = "Kolom $column_name berhasil ditambahkan ke tabel $table_name";
            } else {
                $error = "Gagal menambah kolom: " . pg_last_error($koneksi);
            }
        } catch (Exception $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
    elseif (isset($_POST['drop_column'])) {
        // Hapus kolom
        $table_name = $_POST['table_name'];
        $column_name = $_POST['column_name'];
        
        try {
            $sql = "ALTER TABLE $table_name DROP COLUMN $column_name";
            $result = pg_query($koneksi, $sql);
            
            if ($result) {
                $success = "Kolom $column_name berhasil dihapus dari tabel $table_name";
            } else {
                $error = "Gagal menghapus kolom: " . pg_last_error($koneksi);
            }
        } catch (Exception $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
    elseif (isset($_POST['rename_column'])) {
        // Ganti nama kolom
        $table_name = $_POST['table_name'];
        $old_name = $_POST['old_name'];
        $new_name = $_POST['new_name'];
        
        try {
            $sql = "ALTER TABLE $table_name RENAME COLUMN $old_name TO $new_name";
            $result = pg_query($koneksi, $sql);
            
            if ($result) {
                $success = "Kolom $old_name berhasil diubah menjadi $new_name";
            } else {
                $error = "Gagal mengubah nama kolom: " . pg_last_error($koneksi);
            }
        } catch (Exception $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
    elseif (isset($_POST['modify_column'])) {
        $table_name = $_POST['table_name'];
        $column_name = $_POST['column_name'];
        $new_data_type = $_POST['new_data_type'];
        
        try {
            $sql = "ALTER TABLE $table_name ALTER COLUMN $column_name TYPE $new_data_type";
            $result = pg_query($koneksi, $sql);
            
            if ($result) {
                $success = "Tipe data kolom $column_name berhasil diubah menjadi $new_data_type";
            } else {
                $error = "Gagal mengubah tipe data: " . pg_last_error($koneksi);
            }
        } catch (Exception $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
    elseif (isset($_POST['add_row'])) {
        $table_name = $_POST['table_name'];
        $columns = $_POST['columns'];
        $values = $_POST['values'];
        
        try {
            $sql = "INSERT INTO $table_name ($columns) VALUES ($values)";
            $result = pg_query($koneksi, $sql);
            
            if ($result) {
                $success = "Data berhasil ditambahkan ke tabel $table_name";
            } else {
                $error = "Gagal menambah data: " . pg_last_error($koneksi);
            }
        } catch (Exception $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
    elseif (isset($_POST['delete_row'])) {
        // Hapus baris
        $table_name = $_POST['table_name'];
        $condition = $_POST['condition'];
        
        try {
            $sql = "DELETE FROM $table_name WHERE $condition";
            $result = pg_query($koneksi, $sql);
            
            if ($result) {
                $success = "Data berhasil dihapus dari tabel $table_name";
            } else {
                $error = "Gagal menghapus data: " . pg_last_error($koneksi);
            }
        } catch (Exception $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
    elseif (isset($_POST['update_row'])) {
        // Update baris
        $table_name = $_POST['table_name'];
        $set_values = $_POST['set_values'];
        $condition = $_POST['condition'];
        
        try {
            $sql = "UPDATE $table_name SET $set_values WHERE $condition";
            $result = pg_query($koneksi, $sql);
            
            if ($result) {
                $success = "Data berhasil diperbarui di tabel $table_name";
            } else {
                $error = "Gagal memperbarui data: " . pg_last_error($koneksi);
            }
        } catch (Exception $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
    elseif (isset($_POST['custom_query'])) {
        // Eksekusi query kustom
        $custom_query = $_POST['custom_query'];
        
        try {
            $result = pg_query($koneksi, $custom_query);
            
            if ($result) {
                if (pg_num_rows($result) > 0) {
                    $_SESSION['query_result'] = [];
                    while ($row = pg_fetch_assoc($result)) {
                        $_SESSION['query_result'][] = $row;
                    }
                }
                $success = "Query berhasil dieksekusi";
            } else {
                $error = "Gagal mengeksekusi query: " . pg_last_error($koneksi);
            }
        } catch (Exception $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}

// Get all tables
$tables_sql = "SELECT table_name FROM information_schema.tables WHERE table_schema = 'public' ORDER BY table_name";
$tables_result = pg_query($koneksi, $tables_sql);

// Get table structure if selected
$table_structure = [];
$table_data = [];
if (isset($_GET['table'])) {
    $selected_table = $_GET['table'];
    
    // Get columns info
    $columns_sql = "SELECT column_name, data_type, is_nullable, column_default 
                   FROM information_schema.columns 
                   WHERE table_name = '$selected_table' 
                   ORDER BY ordinal_position";
    $columns_result = pg_query($koneksi, $columns_sql);
    
    while ($column = pg_fetch_assoc($columns_result)) {
        $table_structure[] = $column;
    }
    
    // Get table data
    $data_sql = "SELECT * FROM $selected_table LIMIT 100";
    $data_result = pg_query($koneksi, $data_sql);
    
    while ($row = pg_fetch_assoc($data_result)) {
        $table_data[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Manager - Student Database System</title>
    <link rel="stylesheet" href="stylesheet.css">
    <style>
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .database-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .manager-grid {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        .sidebar {
            background: var(--glass);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(100, 255, 218, 0.1);
            height: fit-content;
        }

        .main-content {
            background: var(--glass);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(100, 255, 218, 0.1);
        }

        .table-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .table-item {
            padding: 15px;
            margin-bottom: 10px;
            background: rgba(10, 25, 47, 0.5);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .table-item:hover {
            border-color: var(--primary);
            transform: translateX(5px);
        }

        .table-item.active {
            border-color: var(--primary);
            background: rgba(100, 255, 218, 0.1);
        }

        .table-icon {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        .operation-section {
            margin-bottom: 30px;
            padding: 20px;
            background: rgba(10, 25, 47, 0.3);
            border-radius: 15px;
        }

        .operation-title {
            color: var(--primary);
            margin-bottom: 20px;
            font-size: 1.3rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text);
            font-weight: 500;
        }

        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid rgba(100, 255, 218, 0.2);
            border-radius: 8px;
            background: rgba(10, 25, 47, 0.5);
            color: var(--text);
            font-family: monospace;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--secondary);
        }

        .btn-danger {
            background: #ff6b6b;
            color: white;
        }

        .btn-warning {
            background: #ffd93d;
            color: var(--secondary);
        }

        .btn-success {
            background: #22c55e;
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(10, 25, 47, 0.5);
            border-radius: 15px;
            overflow: hidden;
            margin-top: 20px;
        }

        .data-table th {
            background: var(--gradient);
            color: var(--secondary);
            padding: 15px;
            text-align: left;
            font-weight: 600;
            border: none;
        }

        .data-table td {
            padding: 12px 15px;
            border-bottom: 1px solid rgba(100, 255, 218, 0.1);
            color: var(--text);
            font-family: monospace;
            font-size: 0.9rem;
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .data-table tr:hover {
            background: rgba(100, 255, 218, 0.05);
        }

        .message {
            margin: 20px 0;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            font-weight: 500;
        }

        .message.success {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .message.error {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            padding: 12px 25px;
            border: 1px solid var(--primary);
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .back-button:hover {
            background: var(--primary);
            color: var(--secondary);
        }

        .tab-navigation {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(100, 255, 218, 0.1);
            padding-bottom: 10px;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 10px 20px;
            background: transparent;
            border: 1px solid rgba(100, 255, 218, 0.2);
            color: var(--text);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .tab-btn.active {
            background: var(--primary);
            color: var(--secondary);
            border-color: var(--primary);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .column-actions {
            display: flex;
            gap: 5px;
            margin-top: 10px;
        }

        .structure-table td:last-child {
            min-width: 200px;
        }

        @media (max-width: 1024px) {
            .manager-grid {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                order: 2;
            }
            
            .main-content {
                order: 1;
            }
            
            .tab-navigation {
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <!-- Loading Screen -->
    <div class="loading-screen">
        <div class="loading-spinner"></div>
    </div>

    <header>
        <div class="container">
            <nav>
                <div class="logo">
                    <span class="logo-icon">⚙️</span>
                    Database Manager
                </div>
                <ul class="nav-links">
                    <li><a href="dashboard.php" class="nav-link">← Back to Dashboard</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="data-section">
        <div class="container">
            <div class="database-header">
                <h1 class="section-title">Advanced Database Management</h1>
                <p class="section-subtitle">
                    Kelola struktur dan data database secara lengkap
                </p>
            </div>

            <?php if ($success): ?>
                <div class="message success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="manager-grid">
                <!-- Sidebar - Table List -->
                <div class="sidebar">
                    <h3 style="color: var(--primary); margin-bottom: 20px;">Database Tables</h3>
                    <ul class="table-list">
                        <?php while ($table = pg_fetch_assoc($tables_result)): ?>
                            <li class="table-item <?php echo (isset($_GET['table']) && $_GET['table'] === $table['table_name']) ? 'active' : ''; ?>" 
                                onclick="window.location.href='database_manager.php?table=<?php echo $table['table_name']; ?>'">
                                <span class="table-icon">📊</span>
                                <?php echo htmlspecialchars($table['table_name']); ?>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                </div>

                <!-- Main Content -->
                <div class="main-content">
                    <?php if (isset($_GET['table'])): ?>
                        <div class="tab-navigation">
                            <button class="tab-btn active" onclick="switchTab('structure')">Structure</button>
                            <button class="tab-btn" onclick="switchTab('data')">Data</button>
                            <button class="tab-btn" onclick="switchTab('columns')">Manage Columns</button>
                            <button class="tab-btn" onclick="switchTab('operations')">Data Operations</button>
                            <button class="tab-btn" onclick="switchTab('query')">SQL Query</button>
                        </div>

                        <!-- Table Structure -->
                        <div id="structure" class="tab-content active">
                            <h3 class="operation-title">Table Structure: <?php echo $_GET['table']; ?></h3>
                            <?php if (!empty($table_structure)): ?>
                                <table class="data-table structure-table">
                                    <thead>
                                        <tr>
                                            <th>Column Name</th>
                                            <th>Data Type</th>
                                            <th>Nullable</th>
                                            <th>Default</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($table_structure as $column): ?>
                                            <tr>
                                                <td><strong><?php echo htmlspecialchars($column['column_name']); ?></strong></td>
                                                <td><?php echo htmlspecialchars($column['data_type']); ?></td>
                                                <td><?php echo htmlspecialchars($column['is_nullable']); ?></td>
                                                <td><?php echo htmlspecialchars($column['column_default'] ?? 'NULL'); ?></td>
                                                <td>
                                                    <div class="column-actions">
                                                        <button class="btn btn-warning" onclick="openRenameModal('<?php echo $column['column_name']; ?>')" style="padding: 6px 12px; font-size: 12px;">Rename</button>
                                                        <button class="btn btn-success" onclick="openModifyModal('<?php echo $column['column_name']; ?>', '<?php echo $column['data_type']; ?>')" style="padding: 6px 12px; font-size: 12px;">Modify</button>
                                                        <button class="btn btn-danger" onclick="openDropModal('<?php echo $column['column_name']; ?>')" style="padding: 6px 12px; font-size: 12px;">Drop</button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <p>No structure information available.</p>
                            <?php endif; ?>
                        </div>

                        <!-- Table Data -->
                        <div id="data" class="tab-content">
                            <h3 class="operation-title">Table Data: <?php echo $_GET['table']; ?></h3>
                            <?php if (!empty($table_data)): ?>
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <?php foreach (array_keys($table_data[0]) as $column): ?>
                                                <th><?php echo htmlspecialchars($column); ?></th>
                                            <?php endforeach; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($table_data as $row): ?>
                                            <tr>
                                                <?php foreach ($row as $value): ?>
                                                    <td><?php echo htmlspecialchars($value ?? 'NULL'); ?></td>
                                                <?php endforeach; ?>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <p>No data available in this table.</p>
                            <?php endif; ?>
                        </div>

                        <!-- Column Management -->
                        <div id="columns" class="tab-content">
                            <h3 class="operation-title">Column Management: <?php echo $_GET['table']; ?></h3>
                            
                            <!-- Add Column -->
                            <div class="operation-section">
                                <h4>Add New Column</h4>
                                <form method="POST">
                                    <input type="hidden" name="table_name" value="<?php echo $_GET['table']; ?>">
                                    <div class="form-group">
                                        <label for="column_name">Column Name</label>
                                        <input type="text" id="column_name" name="column_name" placeholder="nama_kolom_baru" required pattern="[a-zA-Z_][a-zA-Z0-9_]*" title="Column name must start with a letter or underscore">
                                    </div>
                                    <div class="form-group">
                                        <label for="data_type">Data Type</label>
                                        <select id="data_type" name="data_type" required>
                                            <option value="VARCHAR(255)">VARCHAR(255)</option>
                                            <option value="TEXT">TEXT</option>
                                            <option value="INTEGER">INTEGER</option>
                                            <option value="SERIAL">SERIAL</option>
                                            <option value="BOOLEAN">BOOLEAN</option>
                                            <option value="DATE">DATE</option>
                                            <option value="TIMESTAMP">TIMESTAMP</option>
                                            <option value="DECIMAL(10,2)">DECIMAL(10,2)</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="constraints">Constraints (Optional)</label>
                                        <input type="text" id="constraints" name="constraints" placeholder="DEFAULT NULL, NOT NULL, etc.">
                                    </div>
                                    <button type="submit" name="add_column" class="btn btn-primary">Add Column</button>
                                </form>
                            </div>

                            <!-- Quick Column Templates -->
                            <div class="operation-section">
                                <h4>Quick Column Templates</h4>
                                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px; margin-bottom: 20px;">
                                    <button type="button" class="btn btn-outline" onclick="fillColumnTemplate('email', 'VARCHAR(255)', 'NOT NULL')">Email Column</button>
                                    <button type="button" class="btn btn-outline" onclick="fillColumnTemplate('phone', 'VARCHAR(20)', 'DEFAULT NULL')">Phone Column</button>
                                    <button type="button" class="btn btn-outline" onclick="fillColumnTemplate('created_at', 'TIMESTAMP', 'DEFAULT CURRENT_TIMESTAMP')">Timestamp Column</button>
                                    <button type="button" class="btn btn-outline" onclick="fillColumnTemplate('is_active', 'BOOLEAN', 'DEFAULT true')">Boolean Column</button>
                                </div>
                            </div>
                        </div>

                        <!-- Data Operations -->
                        <div id="operations" class="tab-content">
                            <h3 class="operation-title">Data Operations: <?php echo $_GET['table']; ?></h3>
                            
                            <!-- Add Row -->
                            <div class="operation-section">
                                <h4>Add New Row</h4>
                                <form method="POST">
                                    <input type="hidden" name="table_name" value="<?php echo $_GET['table']; ?>">
                                    <div class="form-group">
                                        <label for="columns">Columns (comma-separated)</label>
                                        <input type="text" id="columns" name="columns" placeholder="column1, column2, column3" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="values">Values (comma-separated, use quotes for strings)</label>
                                        <input type="text" id="values" name="values" placeholder="'value1', 123, 'value3'" required>
                                    </div>
                                    <button type="submit" name="add_row" class="btn btn-primary">Add Row</button>
                                </form>
                            </div>

                            <!-- Update Row -->
                            <div class="operation-section">
                                <h4>Update Row</h4>
                                <form method="POST">
                                    <input type="hidden" name="table_name" value="<?php echo $_GET['table']; ?>">
                                    <div class="form-group">
                                        <label for="set_values">SET Clause</label>
                                        <input type="text" id="set_values" name="set_values" placeholder="column1 = 'new_value', column2 = 456" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="condition">WHERE Condition</label>
                                        <input type="text" id="condition" name="condition" placeholder="id = 1" required>
                                    </div>
                                    <button type="submit" name="update_row" class="btn btn-warning">Update Row</button>
                                </form>
                            </div>

                            <!-- Delete Row -->
                            <div class="operation-section">
                                <h4>Delete Row</h4>
                                <form method="POST" onsubmit="return confirm('Are you sure you want to delete this row?');">
                                    <input type="hidden" name="table_name" value="<?php echo $_GET['table']; ?>">
                                    <div class="form-group">
                                        <label for="delete_condition">WHERE Condition</label>
                                        <input type="text" id="delete_condition" name="condition" placeholder="id = 1" required>
                                    </div>
                                    <button type="submit" name="delete_row" class="btn btn-danger">Delete Row</button>
                                </form>
                            </div>
                        </div>

                        <!-- SQL Query -->
                        <div id="query" class="tab-content">
                            <h3 class="operation-title">Custom SQL Query</h3>
                            <form method="POST">
                                <div class="form-group">
                                    <label for="custom_query">SQL Query</label>
                                    <textarea id="custom_query" name="custom_query" placeholder="SELECT * FROM <?php echo $_GET['table']; ?> WHERE ..." required></textarea>
                                </div>
                                <button type="submit" name="custom_query" class="btn btn-primary">Execute Query</button>
                            </form>

                            <?php if (isset($_SESSION['query_result'])): ?>
                                <div style="margin-top: 30px;">
                                    <h4>Query Result:</h4>
                                    <?php if (!empty($_SESSION['query_result'])): ?>
                                        <table class="data-table">
                                            <thead>
                                                <tr>
                                                    <?php foreach (array_keys($_SESSION['query_result'][0]) as $column): ?>
                                                        <th><?php echo htmlspecialchars($column); ?></th>
                                                    <?php endforeach; ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($_SESSION['query_result'] as $row): ?>
                                                    <tr>
                                                        <?php foreach ($row as $value): ?>
                                                            <td><?php echo htmlspecialchars($value ?? 'NULL'); ?></td>
                                                        <?php endforeach; ?>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    <?php else: ?>
                                        <p>No results returned.</p>
                                    <?php endif; ?>
                                </div>
                                <?php unset($_SESSION['query_result']); ?>
                            <?php endif; ?>
                        </div>

                    <?php else: ?>
                        <div style="text-align: center; padding: 60px 20px; color: var(--text-light);">
                            <div style="font-size: 4rem; margin-bottom: 20px; opacity: 0.5;">📊</div>
                            <h3>Select a Table</h3>
                            <p>Choose a table from the sidebar to view and manage its data.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div style="text-align: center; margin-top: 40px;">
                <a href="dashboard.php" class="back-button">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M19 12H5M5 12L12 19M5 12L12 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Back to Dashboard
                </a>
            </div>
        </div>
    </section>

    <!-- Modals for Column Operations -->
    <div id="renameModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeRenameModal()">&times;</span>
            <h3 style="color: var(--primary); margin-bottom: 20px;">Rename Column</h3>
            <form method="POST">
                <input type="hidden" name="table_name" value="<?php echo $_GET['table'] ?? ''; ?>">
                <input type="hidden" id="rename_old_name" name="old_name">
                <div class="form-group">
                    <label for="rename_new_name">New Column Name</label>
                    <input type="text" id="rename_new_name" name="new_name" required pattern="[a-zA-Z_][a-zA-Z0-9_]*">
                </div>
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="button" class="btn btn-outline" onclick="closeRenameModal()" style="flex: 1;">Cancel</button>
                    <button type="submit" name="rename_column" class="btn btn-warning" style="flex: 1;">Rename Column</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modifyModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModifyModal()">&times;</span>
            <h3 style="color: var(--primary); margin-bottom: 20px;">Modify Column Type</h3>
            <form method="POST">
                <input type="hidden" name="table_name" value="<?php echo $_GET['table'] ?? ''; ?>">
                <input type="hidden" id="modify_column_name" name="column_name">
                <div class="form-group">
                    <label for="modify_data_type">New Data Type</label>
                    <select id="modify_data_type" name="new_data_type" required>
                        <option value="VARCHAR(255)">VARCHAR(255)</option>
                        <option value="TEXT">TEXT</option>
                        <option value="INTEGER">INTEGER</option>
                        <option value="BIGINT">BIGINT</option>
                        <option value="BOOLEAN">BOOLEAN</option>
                        <option value="DATE">DATE</option>
                        <option value="TIMESTAMP">TIMESTAMP</option>
                        <option value="DECIMAL(10,2)">DECIMAL(10,2)</option>
                    </select>
                </div>
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="button" class="btn btn-outline" onclick="closeModifyModal()" style="flex: 1;">Cancel</button>
                    <button type="submit" name="modify_column" class="btn btn-success" style="flex: 1;">Modify Column</button>
                </div>
            </form>
        </div>
    </div>

    <div id="dropModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeDropModal()">&times;</span>
            <h3 style="color: var(--primary); margin-bottom: 20px;">Drop Column</h3>
            <form method="POST" onsubmit="return confirm('Are you absolutely sure you want to drop this column? This action cannot be undone!');">
                <input type="hidden" name="table_name" value="<?php echo $_GET['table'] ?? ''; ?>">
                <input type="hidden" id="drop_column_name" name="column_name">
                <div class="form-group">
                    <p style="color: #ff6b6b; font-weight: 600; text-align: center;">
                        ⚠️ WARNING: This will permanently delete the column and all its data!
                    </p>
                    <p>You are about to drop column: <strong id="drop_column_display"></strong></p>
                </div>
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="button" class="btn btn-outline" onclick="closeDropModal()" style="flex: 1;">Cancel</button>
                    <button type="submit" name="drop_column" class="btn btn-danger" style="flex: 1;">Drop Column</button>
                </div>
            </form>
        </div>
    </div>

    <script src="javascript.js"></script>
    <script>
        // Tab switching function
        function switchTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all tab buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabName).classList.add('active');
            
            // Activate selected tab button
            event.target.classList.add('active');
        }

        // Modal functions
        function openRenameModal(columnName) {
            document.getElementById('rename_old_name').value = columnName;
            document.getElementById('rename_new_name').value = columnName;
            document.getElementById('renameModal').style.display = 'block';
        }

        function closeRenameModal() {
            document.getElementById('renameModal').style.display = 'none';
        }

        function openModifyModal(columnName, currentType) {
            document.getElementById('modify_column_name').value = columnName;
            document.getElementById('modify_data_type').value = currentType;
            document.getElementById('modifyModal').style.display = 'block';
        }

        function closeModifyModal() {
            document.getElementById('modifyModal').style.display = 'none';
        }

        function openDropModal(columnName) {
            document.getElementById('drop_column_name').value = columnName;
            document.getElementById('drop_column_display').textContent = columnName;
            document.getElementById('dropModal').style.display = 'block';
        }

        function closeDropModal() {
            document.getElementById('dropModal').style.display = 'none';
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const modals = ['renameModal', 'modifyModal', 'dropModal'];
            modals.forEach(modalId => {
                const modal = document.getElementById(modalId);
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            });
        }

        // Column template filler
        function fillColumnTemplate(name, type, constraints) {
            document.getElementById('column_name').value = name;
            document.getElementById('data_type').value = type;
            document.getElementById('constraints').value = constraints;
        }

        // Auto-fill examples based on selected table
        document.addEventListener('DOMContentLoaded', function() {
            const tableName = '<?php echo $_GET['table'] ?? ''; ?>';
            if (tableName) {
                // Set example for custom query
                document.getElementById('custom_query').placeholder = `SELECT * FROM ${tableName} WHERE ...`;
                
                // Set example for insert
                document.getElementById('columns').placeholder = `column1, column2, column3`;
                document.getElementById('values').placeholder = `'value1', 123, 'value3'`;
                
                // Set examples for update and delete
                document.getElementById('set_values').placeholder = `column1 = 'new_value', column2 = 456`;
                document.getElementById('condition').placeholder = `id = 1`;
                document.getElementById('delete_condition').placeholder = `id = 1`;
            }
        });
    </script>
</body>
</html>