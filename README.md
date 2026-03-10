# Book Management System

A complete PHP/MySQL book management system with CRUD operations, search, sorting, and pagination.

## Features

- ✅ Add new books with modal form
- ✅ Edit existing books
- ✅ Delete books with confirmation
- ✅ Real-time search functionality
- ✅ Sortable columns (click on headers)
- ✅ Adjustable entries per page (10, 25, 50, 100)
- ✅ Full pagination support
- ✅ Responsive design
- ✅ AJAX-based operations
- ✅ Form validation
- ✅ Success/error notifications

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- mod_rewrite enabled (optional)

## Installation

### 1. Database Setup

1. Create a new MySQL database:
```sql
CREATE DATABASE book_management;
```

2. Import the database schema:
```bash
mysql -u root -p book_management < setup.sql
```

Or execute the SQL file in phpMyAdmin or your preferred MySQL client.

### 2. Configure Database Connection

Edit `config.php` and update the database credentials:

```php
define('DB_HOST', 'localhost');     // Your database host
define('DB_USER', 'root');          // Your database username
define('DB_PASS', '');              // Your database password
define('DB_NAME', 'book_management'); // Your database name
```

### 3. Deploy Files

Copy all files to your web server directory:

- For XAMPP: `C:\xampp\htdocs\book-management\`
- For WAMP: `C:\wamp\www\book-management\`
- For Linux: `/var/www/html/book-management/`

### 4. File Structure

```
book-management/
├── index.php          # Main application file
├── api.php           # API endpoints for CRUD operations
├── config.php        # Database configuration
├── setup.sql         # Database schema and sample data
└── README.md         # This file
```

### 5. Access the Application

Open your web browser and navigate to:
```
http://localhost/book-management/
```

Or if using a different setup:
```
http://your-server-ip/book-management/
```

## Usage

### Adding a Book

1. Click the "Add New Book" button
2. Fill in all required fields:
   - Title
   - ISBN
   - Category
   - Page Number
   - Unit Price
3. Click "Save Book"

### Editing a Book

1. Click "Edit" link next to any book
2. Modify the fields as needed
3. Click "Save Book"

### Deleting a Book

1. Click "Delete" link next to any book
2. Confirm the deletion in the popup dialog

### Searching

1. Type in the search box at the top right
2. Results will filter automatically after a brief delay
3. Search works across Title, ISBN, and Category fields

### Sorting

1. Click on any column header to sort by that column
2. Click again to reverse the sort order

### Pagination

1. Use the pagination controls at the bottom
2. Change "entries per page" dropdown to adjust how many books are displayed
3. Navigate between pages using the numbered buttons or arrow buttons

## Database Schema

### Books Table

| Column      | Type          | Description                    |
|-------------|---------------|--------------------------------|
| id          | INT           | Primary key, auto-increment    |
| title       | VARCHAR(255)  | Book title                     |
| isbn        | VARCHAR(50)   | ISBN number (unique)           |
| category    | VARCHAR(100)  | Book category                  |
| page_number | INT           | Number of pages                |
| unit_price  | DECIMAL(10,2) | Price of the book              |
| created_at  | TIMESTAMP     | Record creation time           |
| updated_at  | TIMESTAMP     | Last update time               |

## API Endpoints

### GET - Retrieve Book
```
GET api.php?action=get&id={book_id}
```

### POST - Create Book
```
POST api.php
Body: action=create&title=...&isbn=...&category=...&page_number=...&unit_price=...
```

### POST - Update Book
```
POST api.php
Body: action=update&id=...&title=...&isbn=...&category=...&page_number=...&unit_price=...
```

### POST - Delete Book
```
POST api.php
Body: action=delete&id={book_id}
```

## Customization

### Adding New Categories

Edit the category dropdown in `index.php`:

```html
<select id="category" name="category" required>
    <option value="">Select Category</option>
    <option value="IT">IT</option>
    <option value="Programming">Programming</option>
    <!-- Add more categories here -->
</select>
```

### Changing Pagination Options

Edit the entries per page dropdown in `index.php`:

```html
<select id="entriesPerPage" onchange="changeEntriesPerPage()">
    <option value="10">10</option>
    <option value="25">25</option>
    <!-- Add more options here -->
</select>
```

## Troubleshooting

### Database Connection Error

- Check if MySQL service is running
- Verify database credentials in `config.php`
- Ensure the database exists

### Books Not Displaying

- Check if the database has been imported correctly
- Verify the `books` table exists and has data
- Check PHP error logs

### Search Not Working

- Ensure JavaScript is enabled in your browser
- Check browser console for errors
- Verify the search parameter in the URL

### Pagination Issues

- Check the total number of records in the database
- Verify the `$limit` and `$page` parameters
- Clear browser cache

## Security Notes

This is a basic implementation. For production use, consider:

- Implementing user authentication and authorization
- Adding CSRF protection
- Using prepared statements (already implemented)
- Validating and sanitizing all inputs (partially implemented)
- Adding rate limiting
- Using HTTPS
- Implementing proper error handling
- Adding logging functionality

## Sample Data

The `setup.sql` file includes 29 sample books across various categories:
- IT (4 books)
- Programming (9 books)
- Database (3 books)
- Web (5 books)
- DevOps (3 books)
- Cloud (3 books)
- AI (2 books)

## Browser Compatibility

Tested on:
- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## License

This project is open source and available for educational purposes.

## Support

For issues or questions, please check:
1. This README file
2. PHP error logs
3. Browser console for JavaScript errors
4. MySQL logs for database issues

## Version History

- v1.0 (2025) - Initial release
  - Basic CRUD operations
  - Search and pagination
  - Sorting functionality
  - Responsive design
