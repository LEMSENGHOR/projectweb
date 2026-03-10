<?php
require_once 'config.php';

// Get parameters
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sort_column = isset($_GET['sort']) ? $_GET['sort'] : 'id';
$sort_order = isset($_GET['order']) ? $_GET['order'] : 'ASC';

// Allowed sort columns
$allowed_columns = ['id', 'title', 'isbn', 'category', 'page_number', 'unit_price'];
if (!in_array($sort_column, $allowed_columns)) {
    $sort_column = 'id';
}

// Calculate offset
$offset = ($page - 1) * $limit;

// Build query
$where = '';
if (!empty($search)) {
    $search_term = $conn->real_escape_string($search);
    $where = "WHERE title LIKE '%{$search_term}%' 
              OR isbn LIKE '%{$search_term}%' 
              OR category LIKE '%{$search_term}%'";
}

// Get total records
$count_query = "SELECT COUNT(*) as total FROM books $where";
$count_result = $conn->query($count_query);
$total_records = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_records / $limit);

// Get books
$query = "SELECT * FROM books $where ORDER BY $sort_column $sort_order LIMIT $limit OFFSET $offset";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background-color: #f5f5f5;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        h1 {
            font-size: 24px;
            margin-bottom: 15px;
            color: #333;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .left-controls {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background-color: #007bff;
            color: white;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .entries-control {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
        }

        .entries-control select {
            padding: 5px 10px;
            border: 1px solid #ccc;
            border-radius: 3px;
        }

        .search-section {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-section input {
            padding: 5px 10px;
            border: 1px solid #ccc;
            border-radius: 3px;
            width: 200px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        thead {
            background-color: #f8f9fa;
        }

        th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
            border: 1px solid #dee2e6;
            cursor: pointer;
            position: relative;
        }

        th:hover {
            background-color: #e9ecef;
        }

        th.sortable::after {
            content: " ↕";
            color: #999;
            font-size: 12px;
        }

        td {
            padding: 12px;
            border: 1px solid #dee2e6;
        }

        tbody tr:hover {
            background-color: #f8f9fa;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .actions a {
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
        }

        .actions a:hover {
            text-decoration: underline;
        }

        .actions a.delete {
            color: #dc3545;
        }

        .footer-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
        }

        .showing-info {
            font-size: 14px;
            color: #666;
        }

        .pagination {
            display: flex;
            gap: 5px;
        }

        .pagination button,
        .pagination a {
            padding: 5px 10px;
            border: 1px solid #dee2e6;
            background-color: white;
            cursor: pointer;
            border-radius: 3px;
            font-size: 14px;
            text-decoration: none;
            color: #333;
        }

        .pagination button:hover,
        .pagination a:hover {
            background-color: #f8f9fa;
        }

        .pagination button.active,
        .pagination a.active {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }

        .pagination button:disabled {
            cursor: not-allowed;
            opacity: 0.5;
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 0;
            border-radius: 5px;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .modal-header {
            padding: 15px 20px;
            background-color: #007bff;
            color: white;
            border-radius: 5px 5px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 20px;
        }

        .close {
            color: white;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            border: none;
            background: none;
        }

        .close:hover {
            opacity: 0.8;
        }

        .modal-body {
            padding: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #007bff;
        }

        .modal-footer {
            padding: 15px 20px;
            border-top: 1px solid #dee2e6;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        .alert {
            padding: 12px 20px;
            margin-bottom: 15px;
            border-radius: 4px;
            display: none;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        #id-column { width: 50px; text-align: center; }
        #isbn-column { width: 150px; }
        #category-column { width: 120px; }
        #page-number-column { width: 120px; text-align: right; }
        #unit-price-column { width: 100px; text-align: right; }
        #actions-column { width: 140px; }
        
        td:nth-child(5), td:nth-child(6) { text-align: right; }
    </style>
</head>
<body>
    <div class="container">
        <h1>List of Books</h1>
        
        <div id="alertBox" class="alert"></div>
        
        <div class="header-section">
            <div class="left-controls">
                <button class="btn btn-primary" onclick="openAddModal()">Add New Book</button>
                <div class="entries-control">
                    <select id="entriesPerPage" onchange="changeEntriesPerPage()">
                        <option value="10" <?php echo $limit == 10 ? 'selected' : ''; ?>>10</option>
                        <option value="25" <?php echo $limit == 25 ? 'selected' : ''; ?>>25</option>
                        <option value="50" <?php echo $limit == 50 ? 'selected' : ''; ?>>50</option>
                        <option value="100" <?php echo $limit == 100 ? 'selected' : ''; ?>>100</option>
                    </select>
                    <span>entries per page</span>
                </div>
            </div>
            <div class="search-section">
                <label for="searchInput">Search:</label>
                <input type="text" id="searchInput" value="<?php echo htmlspecialchars($search); ?>" placeholder="">
            </div>
        </div>

        <table id="bookTable">
            <thead>
                <tr>
                    <th id="id-column" class="sortable" onclick="sortTable('id')">ID</th>
                    <th class="sortable" onclick="sortTable('title')">Title</th>
                    <th id="isbn-column" class="sortable" onclick="sortTable('isbn')">ISBN</th>
                    <th id="category-column" class="sortable" onclick="sortTable('category')">Category</th>
                    <th id="page-number-column" class="sortable" onclick="sortTable('page_number')">Page Number</th>
                    <th id="unit-price-column" class="sortable" onclick="sortTable('unit_price')">Unit Price</th>
                    <th id="actions-column">Actions</th>
                </tr>
            </thead>
            <tbody id="bookTableBody">
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo htmlspecialchars($row['isbn']); ?></td>
                        <td><?php echo htmlspecialchars($row['category']); ?></td>
                        <td><?php echo $row['page_number']; ?></td>
                        <td><?php echo number_format($row['unit_price'], 2); ?></td>
                        <td class="actions">
                            <a href="#" onclick="openEditModal(<?php echo $row['id']; ?>); return false;">Edit</a> | 
                            <a href="#" class="delete" onclick="deleteBook(<?php echo $row['id']; ?>); return false;">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">No books found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="footer-section">
            <div class="showing-info">
                Showing <?php echo $result->num_rows > 0 ? $offset + 1 : 0; ?> 
                to <?php echo min($offset + $limit, $total_records); ?> 
                of <?php echo $total_records; ?> entries
            </div>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>&limit=<?php echo $limit; ?>&search=<?php echo urlencode($search); ?>">«</a>
                <?php else: ?>
                    <button disabled>«</button>
                <?php endif; ?>
                
                <?php
                $start_page = max(1, $page - 2);
                $end_page = min($total_pages, $page + 2);
                
                for ($i = $start_page; $i <= $end_page; $i++):
                ?>
                    <a href="?page=<?php echo $i; ?>&limit=<?php echo $limit; ?>&search=<?php echo urlencode($search); ?>" 
                       class="<?php echo $i == $page ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
                
                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?php echo $page + 1; ?>&limit=<?php echo $limit; ?>&search=<?php echo urlencode($search); ?>">»</a>
                <?php else: ?>
                    <button disabled>»</button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Add/Edit Book Modal -->
    <div id="bookModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Add New Book</h2>
                <button class="close" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="bookForm">
                    <input type="hidden" id="bookId" name="id">
                    
                    <div class="form-group">
                        <label for="title">Title *</label>
                        <input type="text" id="title" name="title" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="isbn">ISBN *</label>
                        <input type="text" id="isbn" name="isbn" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="category">Category *</label>
                        <select id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="IT">IT</option>
                            <option value="Programming">Programming</option>
                            <option value="Database">Database</option>
                            <option value="Web">Web</option>
                            <option value="DevOps">DevOps</option>
                            <option value="Cloud">Cloud</option>
                            <option value="AI">AI</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="page_number">Page Number *</label>
                        <input type="number" id="page_number" name="page_number" min="1" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="unit_price">Unit Price *</label>
                        <input type="number" id="unit_price" name="unit_price" step="0.01" min="0" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                <button class="btn btn-primary" onclick="saveBook()">Save Book</button>
            </div>
        </div>
    </div>

    <script>
        let searchTimeout;
        
        // Search functionality with debounce
        document.getElementById('searchInput').addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                const searchValue = this.value;
                window.location.href = `?page=1&limit=<?php echo $limit; ?>&search=${encodeURIComponent(searchValue)}`;
            }, 500);
        });

        function changeEntriesPerPage() {
            const limit = document.getElementById('entriesPerPage').value;
            window.location.href = `?page=1&limit=${limit}&search=<?php echo urlencode($search); ?>`;
        }

        function sortTable(column) {
            const currentSort = '<?php echo $sort_column; ?>';
            const currentOrder = '<?php echo $sort_order; ?>';
            let newOrder = 'ASC';
            
            if (column === currentSort && currentOrder === 'ASC') {
                newOrder = 'DESC';
            }
            
            window.location.href = `?page=<?php echo $page; ?>&limit=<?php echo $limit; ?>&search=<?php echo urlencode($search); ?>&sort=${column}&order=${newOrder}`;
        }

        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Add New Book';
            document.getElementById('bookForm').reset();
            document.getElementById('bookId').value = '';
            document.getElementById('bookModal').style.display = 'block';
        }

        function openEditModal(id) {
            document.getElementById('modalTitle').textContent = 'Edit Book';
            document.getElementById('bookModal').style.display = 'block';
            
            // Fetch book data
            fetch(`api.php?action=get&id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('bookId').value = data.book.id;
                        document.getElementById('title').value = data.book.title;
                        document.getElementById('isbn').value = data.book.isbn;
                        document.getElementById('category').value = data.book.category;
                        document.getElementById('page_number').value = data.book.page_number;
                        document.getElementById('unit_price').value = data.book.unit_price;
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        function closeModal() {
            document.getElementById('bookModal').style.display = 'none';
        }

        function saveBook() {
            const formData = new FormData(document.getElementById('bookForm'));
            const id = document.getElementById('bookId').value;
            const action = id ? 'update' : 'create';
            
            formData.append('action', action);
            
            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.message, 'success');
                    closeModal();
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    showAlert(data.message, 'error');
                }
            })
            .catch(error => {
                showAlert('An error occurred', 'error');
                console.error('Error:', error);
            });
        }

        function deleteBook(id) {
            if (!confirm('Are you sure you want to delete this book?')) {
                return;
            }
            
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);
            
            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.message, 'success');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    showAlert(data.message, 'error');
                }
            })
            .catch(error => {
                showAlert('An error occurred', 'error');
                console.error('Error:', error);
            });
        }

        function showAlert(message, type) {
            const alertBox = document.getElementById('alertBox');
            alertBox.textContent = message;
            alertBox.className = `alert alert-${type}`;
            alertBox.style.display = 'block';
            
            setTimeout(() => {
                alertBox.style.display = 'none';
            }, 3000);
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('bookModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>
