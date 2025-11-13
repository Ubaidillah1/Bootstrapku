<?php
session_start();
include 'koneksi_pgsql.php';

$search_column = $_GET['search_column'] ?? 'nama';
$search_value = $_GET['search_value'] ?? '';

if (isset($_GET['delete_nim'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        $delete_nim = $_GET['delete_nim'];
        $delete_sql = "DELETE FROM mahasiswa WHERE nim = $1";
        $delete_result = pg_query_params($koneksi, $delete_sql, array($delete_nim));
        
        if ($delete_result) {
            $success = "Data mahasiswa dengan NIM $delete_nim berhasil dihapus!";
        } else {
            $error = "Gagal menghapus data: " . pg_last_error($koneksi);
        }
    } else {
        $error = "Anda tidak memiliki izin untuk menghapus data!";
    }
}

// Build SQL query based on search
$sql = 'SELECT * FROM mahasiswa';
$params = [];

if (!empty($search_value)) {
    if ($search_column === 'created_at') {
        // Search by date part only for created_at
        $sql .= " WHERE DATE($search_column) = $1";
        $params[] = $search_value;
    } else {
        $sql .= " WHERE $search_column ILIKE $1";
        $params[] = "%$search_value%";
    }
}

$sql .= ' ORDER BY nim';
$result = pg_query_params($koneksi, $sql, $params);

if (!$result) {
    die('Query gagal: ' . pg_last_error($koneksi));
}

$total_mahasiswa = pg_num_rows($result);

$columns_sql = "SELECT column_name FROM information_schema.columns WHERE table_name = 'mahasiswa' ORDER BY ordinal_position";
$columns_result = pg_query($koneksi, $columns_sql);
$available_columns = [];
while ($column = pg_fetch_assoc($columns_result)) {
    $available_columns[] = $column['column_name'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - PostgreSQL</title>
    <link rel="stylesheet" href="stylesheet.css">
    <style>
        .database-header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .database-stats {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: var(--glass);
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid rgba(100, 255, 218, 0.1);
            min-width: 150px;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: var(--text-light);
            font-size: 0.9rem;
        }
        
        .search-container {
            background: var(--glass);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(100, 255, 218, 0.1);
            margin-bottom: 30px;
        }
        
        .search-form {
            display: grid;
            grid-template-columns: 200px 1fr auto;
            gap: 15px;
            align-items: end;
        }
        
        .form-group {
            margin-bottom: 0;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text);
            font-weight: 500;
        }
        
        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid rgba(100, 255, 218, 0.2);
            border-radius: 8px;
            background: rgba(10, 25, 47, 0.5);
            color: var(--text);
        }
        
        .search-button {
            padding: 12px 24px;
            background: var(--primary);
            color: var(--secondary);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .search-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(100, 255, 218, 0.3);
        }
        
        .reset-button {
            padding: 12px 24px;
            background: transparent;
            color: var(--text-light);
            border: 1px solid rgba(100, 255, 218, 0.2);
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .reset-button:hover {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text);
        }
        
        .database-table-container {
            background: var(--glass);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(100, 255, 218, 0.1);
            margin-bottom: 30px;
            overflow-x: auto;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(10, 25, 47, 0.5);
            border-radius: 15px;
            overflow: hidden;
        }
        
        .data-table th {
            background: var(--gradient);
            color: var(--secondary);
            padding: 15px;
            text-align: center;
            font-weight: 600;
            font-size: 1rem;
            border: none;
        }
        
        .data-table td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid rgba(100, 255, 218, 0.1);
            color: var(--text);
            font-size: 0.9rem;
        }
        
        .data-table tr:last-child td {
            border-bottom: none;
        }
        
        .data-table tr:hover {
            background: rgba(100, 255, 218, 0.05);
            transition: background 0.3s ease;
        }
        
        .nim-cell {
            font-weight: 600;
            color: var(--primary);
        }
        
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .action-cell {
            display: flex;
            gap: 8px;
            justify-content: center;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 0.85rem;
        }
        
        .btn-primary {
            background: var(--primary);
            color: var(--secondary);
        }
        
        .btn-warning {
            background: #ffd93d;
            color: var(--secondary);
        }
        
        .btn-danger {
            background: #ff6b6b;
            color: white;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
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
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-light);
        }
        
        .empty-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .search-info {
            text-align: center;
            margin-bottom: 20px;
            color: var(--text-light);
            font-style: italic;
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

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-aktif {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
        }

        .status-lulus {
            background: rgba(59, 130, 246, 0.2);
            color: #3b82f6;
        }

        .status-cuti {
            background: rgba(245, 158, 11, 0.2);
            color: #f59e0b;
        }

        .status-do {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
        }

        .timestamp {
            font-size: 0.8rem;
            color: var(--text-light);
        }
        
        @media (max-width: 768px) {
            .database-stats {
                flex-direction: column;
                align-items: center;
            }
            
            .stat-card {
                width: 100%;
                max-width: 200px;
            }
            
            .search-form {
                grid-template-columns: 1fr;
            }
            
            .database-table-container {
                padding: 15px;
            }
            
            .data-table {
                font-size: 0.8rem;
            }
            
            .data-table th,
            .data-table td {
                padding: 8px 4px;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }

            .action-cell {
                flex-direction: column;
                gap: 5px;
            }

            .btn {
                width: 100%;
                justify-content: center;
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
                    <span class="logo-icon">📊</span>
                    Data Mahasiswa
                </div>
                <ul class="nav-links">
                    <li><a href="index.php" class="nav-link">← Back to Dashboard</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="data-section">
        <div class="container">
            <div class="database-header">
                <h1 class="section-title">Database Mahasiswa</h1>
                <p class="section-subtitle">
                    Data mahasiswa yang tersimpan dalam database PostgreSQL
                </p>
            </div>

            <?php if (isset($success)): ?>
                <div class="message success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="database-stats">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_mahasiswa; ?></div>
                    <div class="stat-label">Total Mahasiswa</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo date('Y'); ?></div>
                    <div class="stat-label">Tahun Aktif</div>
                </div>
            </div>

            <!-- Search Form -->
            <div class="search-container">
                <h3 style="color: var(--primary); margin-bottom: 20px; text-align: center;">Pencarian Mahasiswa</h3>
                <form class="search-form" method="GET" action="">
                    <div class="form-group">
                        <label for="search_column">Cari Berdasarkan</label>
                        <select id="search_column" name="search_column">
                            <?php foreach ($available_columns as $column): ?>
                                <?php if ($column !== 'id'): ?>
                                    <option value="<?php echo $column; ?>" <?php echo ($search_column === $column) ? 'selected' : ''; ?>>
                                        <?php echo ucfirst(str_replace('_', ' ', $column)); ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="search_value">Kata Kunci</label>
                        <?php if ($search_column === 'created_at'): ?>
                            <input type="date" id="search_value" name="search_value" value="<?php echo htmlspecialchars($search_value); ?>">
                        <?php else: ?>
                            <input type="text" id="search_value" name="search_value" placeholder="Masukkan kata kunci pencarian..." value="<?php echo htmlspecialchars($search_value); ?>">
                        <?php endif; ?>
                    </div>
                    
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="search-button">Cari</button>
                        <a href="data_mahasiswa_pgsql.php" class="reset-button">Reset</a>
                    </div>
                </form>
                
                <?php if (!empty($search_value)): ?>
                    <div class="search-info">
                        Menampilkan hasil pencarian untuk "<strong><?php echo htmlspecialchars($search_value); ?></strong>" 
                        dalam kolom <strong><?php echo htmlspecialchars($search_column); ?></strong>
                        <?php if ($total_mahasiswa > 0): ?>
                            - Ditemukan <?php echo $total_mahasiswa; ?> hasil
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="database-table-container">
                <?php if ($total_mahasiswa > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <?php 
                                // Get column names from first row, excluding id
                                $first_row = pg_fetch_assoc($result);
                                pg_result_seek($result, 0); // Reset pointer
                                foreach (array_keys($first_row) as $column): 
                                    if ($column === 'id') continue;
                                ?>
                                    <th><?php echo ucfirst(str_replace('_', ' ', $column)); ?></th>
                                <?php endforeach; ?>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($row = pg_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $no . "</td>";
                                foreach ($row as $key => $value) {
                                    if ($key === 'id') continue;
                                    
                                    if ($key === 'nim') {
                                        echo "<td class='nim-cell'>" . htmlspecialchars($value) . "</td>";
                                    } elseif ($key === 'status') {
                                        $status_class = 'status-aktif';
                                        if ($value === 'Lulus') $status_class = 'status-lulus';
                                        if ($value === 'Cuti') $status_class = 'status-cuti';
                                        if ($value === 'Drop Out') $status_class = 'status-do';
                                        echo "<td><span class='status-badge $status_class'>" . htmlspecialchars($value) . "</span></td>";
                                    } elseif ($key === 'created_at') {
                                        $date = new DateTime($value);
                                        echo "<td class='timestamp'>" . $date->format('d M Y H:i') . "</td>";
                                    } else {
                                        echo "<td>" . htmlspecialchars($value) . "</td>";
                                    }
                                }
                                echo "<td class='action-cell'>";
                                if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
                                    echo "<a href='edit_mahasiswa.php?nim=" . htmlspecialchars($row['nim']) . "' class='btn btn-warning'>✏️ Edit</a>";
                                    echo "<a href='data_mahasiswa_pgsql.php?delete_nim=" . htmlspecialchars($row['nim']) . "' class='btn btn-danger' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\")'>🗑️ Hapus</a>";
                                } else {
                                    echo "<span class='btn btn-warning' style='opacity:0.5; cursor:not-allowed;' title='Hanya admin yang dapat mengedit'>✏️ Edit</span>";
                                }
                                echo "</td>";
                                echo "</tr>";
                                $no++;
                            }
                            ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">📭</div>
                        <h3>Data Tidak Ditemukan</h3>
                        <p>
                            <?php if (!empty($search_value)): ?>
                                Tidak ada data mahasiswa yang sesuai dengan pencarian "<strong><?php echo htmlspecialchars($search_value); ?></strong>" 
                                dalam kolom <strong><?php echo htmlspecialchars($search_column); ?></strong>.
                            <?php else: ?>
                                Tidak ada data mahasiswa yang tersimpan dalam database.
                            <?php endif; ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="action-buttons">
                <a href="index.php" class="back-button">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M19 12H5M5 12L12 19M5 12L12 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Kembali ke Dashboard
                </a>
                <a href="tambah_mahasiswa.php" class="btn btn-primary">
                    <span>Tambah Data Baru</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="database_manager.php?table=mahasiswa" class="btn btn-warning">
                    <span>Kelola Database</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" stroke="currentColor" stroke-width="2"/>
                        <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke="currentColor" stroke-width="2"/>
                    </svg>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <script src="javascript.js"></script>
    <script>
        // Auto-focus on search input
        document.addEventListener('DOMContentLoaded', function() {
            const searchValue = document.getElementById('search_value');
            if (searchValue && searchValue.type !== 'date') {
                searchValue.focus();
            }
        });

        // Dynamic search form
        const searchColumn = document.getElementById('search_column');
        const searchValue = document.getElementById('search_value');

        searchColumn.addEventListener('change', function() {
            const column = this.value;
            const newSearchValue = document.createElement('input');
            newSearchValue.type = column === 'created_at' ? 'date' : 'text';
            newSearchValue.id = 'search_value';
            newSearchValue.name = 'search_value';
            newSearchValue.value = '<?php echo htmlspecialchars($search_value); ?>';
            
            let placeholder = 'Masukkan kata kunci pencarian...';
            
            switch(column) {
                case 'nim':
                    placeholder = 'Contoh: 202201001...';
                    break;
                case 'nama':
                    placeholder = 'Contoh: Budi, Santoso...';
                    break;
                case 'kelas':
                    placeholder = 'Contoh: A, B, TI-1...';
                    break;
                case 'agama':
                    placeholder = 'Contoh: Islam, Kristen...';
                    break;
                case 'alamat':
                    placeholder = 'Contoh: Jakarta, Surabaya...';
                    break;
                case 'created_at':
                    placeholder = '';
                    break;
                case 'status':
                    placeholder = 'Contoh: Aktif, Lulus, Cuti...';
                    break;
                case 'jalur_masuk':
                    placeholder = 'Contoh: SNMPTN, SBMPTN, Mandiri...';
                    break;
            }
            
            newSearchValue.placeholder = placeholder;
            
            // Replace the search value input
            searchValue.parentNode.replaceChild(newSearchValue, searchValue);
            
            // Update reference
            searchValue = newSearchValue;
        });
    </script>
</body>
</html>