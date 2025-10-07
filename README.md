# PHP Registration System

A complete PHP registration system with form validation, data sanitization, and secure data storage.

## Features

- **HTML Registration Form**: Clean, responsive form with client-side validation
- **PHP Form Processing**: Server-side validation and sanitization
- **Input Sanitization**: All user inputs are properly sanitized to prevent XSS attacks
- **Password Security**: Passwords are hashed using PHP's `password_hash()` function
- **Data Storage**: User data is stored in a PHP file (for demonstration purposes)
- **Success/Error Pages**: User-friendly response pages
- **User Management**: View all registered users

## Files Structure

- `index.html` - Registration form
- `process_registration.php` - Form processing script
- `success.php` - Success response page
- `error.php` - Error response page
- `view_users.php` - Display all registered users
- `user_data.php` - Data storage file (created automatically)

## Key Features Demonstrated

### 1. POST Method Usage
- Form uses `method="POST"` for secure data transmission
- PHP script checks `$_SERVER["REQUEST_METHOD"]` to ensure POST method
- Redirects to form if accessed via GET

### 2. Input Sanitization
- `trim()` - Removes whitespace
- `stripslashes()` - Removes backslashes
- `htmlspecialchars()` - Converts special characters to HTML entities
- Email validation using `filter_var()`
- Password strength validation with regex

### 3. Data Storage
- User data stored in PHP array format
- Passwords hashed with `password_hash()`
- Duplicate email prevention
- Registration timestamp and IP address tracking

### 4. Security Features
- Input validation and sanitization
- Password hashing
- XSS prevention
- SQL injection prevention (though using file storage)
- CSRF protection through POST method

## Usage Instructions

1. **Start a local PHP server**:
   ```bash
   php -S localhost:8000
   ```

2. **Access the registration form**:
   - Open `http://localhost:8000/index.html`

3. **Fill out the registration form**:
   - All fields marked with * are required
   - Password must be at least 8 characters with uppercase, lowercase, and number
   - Email must be valid format

4. **View registered users**:
   - Access `http://localhost:8000/view_users.php`

## Form Validation Rules

- **First Name**: Required, minimum 2 characters
- **Last Name**: Required, minimum 2 characters
- **Email**: Required, valid email format, unique
- **Phone**: Optional, valid phone format if provided
- **Password**: Required, minimum 8 characters with uppercase, lowercase, and number
- **Confirm Password**: Must match password

## Security Considerations

- All inputs are sanitized and validated
- Passwords are hashed before storage
- Email uniqueness is checked
- XSS prevention through `htmlspecialchars()`
- Proper error handling and user feedback

## Production Recommendations

For production use, consider:
- Using a proper database (MySQL, PostgreSQL) instead of file storage
- Implementing CSRF tokens
- Adding rate limiting
- Using HTTPS
- Implementing proper session management
- Adding email verification
- Using prepared statements for database queries
