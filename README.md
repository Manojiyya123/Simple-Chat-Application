# Simple Chat Application (WhatsApp Web Inspired)

A simplified chat application built with Laravel that allows users to send and receive real-time messages. This project demonstrates fundamental Laravel concepts including authentication, database relationships, and MVC architecture.

## Features

✅ **User Authentication**
- Simple registration and login system
- Email-based login
- Session management
- Secure password hashing

✅ **Chat Interface**
- User list with search functionality
- Chat window with message history
- Real-time message display
- Different styling for sent and received messages
- Message timestamps in chronological order
- Persistent message storage

✅ **Messaging Functionality**
- Send text messages between users
- View conversation history
- Messages persist after page refresh
- Input validation
- Error handling

## Tech Stack

### Backend
- **PHP** 8.0+
- **Laravel** 9.x
- **MySQL** Database

### Frontend
- **Blade** Templates
- **HTML5** & **CSS3**
- **JavaScript** (Vanilla for dynamic interactions)
- **Responsive Design**

## Project Structure

```
chat-application/
├── app/
│   ├── Models/
│   │   ├── User.php          # User model with chat relationships
│   │   └── Message.php       # Message model
│   └── Http/
│       └── Controllers/
│           ├── AuthController.php  # Authentication logic
│           └── ChatController.php  # Chat operations
├── database/
│   ├── migrations/
│   │   ├── 2014_10_12_000000_create_users_table.php
│   │   └── 2024_03_25_000000_create_messages_table.php
│   └── seeders/
│       └── UsersTableSeeder.php    # Demo user creation
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php       # Main layout
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       └── chat/
│           ├── index.blade.php     # Main chat interface
│           └── conversation.blade.php
├── routes/
│   └── web.php                     # Application routes
├── .env.example                    # Environment template
└── README.md                       # This file
```

## Installation & Setup

### Prerequisites
- PHP 8.0 or higher
- Composer
- MySQL 5.7+ or MariaDB
- Node.js & npm (optional, for asset compilation)

### Step 1: Clone Repository
```bash
git clone https://github.com/yourusername/chat-application.git
cd chat-application
```

### Step 2: Install Dependencies
```bash
composer install
```

### Step 3: Environment Setup
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 4: Database Configuration
Edit the `.env` file with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=chat_app
DB_USERNAME=root
DB_PASSWORD=
```

### Step 5: Run Migrations
```bash
php artisan migrate
```

### Step 6: Seed Demo Users (Optional)
```bash
php artisan db:seed
```

This creates 3 demo users:
- **user1@example.com** | password: `password`
- **user2@example.com** | password: `password`
- **user3@example.com** | password: `password`

### Step 7: Start Development Server
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Usage

### First Time Setup
1. Open `http://localhost:8000` in your browser
2. Click "Register here" to create a new account or use a demo account
3. Login with your credentials
4. Select a user from the sidebar to start chatting

### Demo Account Login
1. Email: `user1@example.com`
2. Password: `password`
3. Click Login

### Sending Messages
1. Select a user from the left sidebar
2. Type your message in the input box at the bottom
3. Click "Send" or press Enter
4. Messages appear instantly in the chat window

### Features in Action
- **Search Users**: Use the search box to find users quickly
- **Message History**: All messages are saved in the database
- **Persistent Storage**: Messages remain visible after page refresh
- **Message Timestamps**: Each message shows when it was sent

## Database Schema

### Users Table
```sql
- id (Primary Key)
- name (String)
- email (String, Unique)
- password (String)
- created_at (Timestamp)
- updated_at (Timestamp)
```

### Messages Table
```sql
- id (Primary Key)
- sender_id (Foreign Key → users.id)
- receiver_id (Foreign Key → users.id)
- message (LongText)
- created_at (Timestamp)
- updated_at (Timestamp)
```

## API Routes

### Authentication
- `GET /` - Show login form
- `POST /login` - Process login
- `GET /register` - Show registration form
- `POST /register` - Process registration
- `POST /logout` - Logout user

### Chat Operations
- `GET /chat` - Chat dashboard
- `POST /chat/send` - Send message (AJAX)
- `GET /chat/messages/{userId}` - Get conversation (API)
- `GET /chat/users` - Get all users (API)
- `GET /chat/conversation/{userId}` - Load conversation (AJAX)

## Security Features

✅ CSRF Protection
- All forms include CSRF tokens
- Blade directive `@csrf` ensures protection

✅ Input Validation
- Registration & login validation
- Message content validation
- Receiver ID validation

✅ Authentication Middleware
- Protected routes require authentication
- Session-based authentication

✅ Password Security
- Passwords hashed using bcrypt
- Never stored in plain text

✅ Database Relations
- Foreign key constraints
- Cascade delete on user removal

## File Upload Structure

### Views Directory
```
resources/views/
├── layouts/app.blade.php      # Global styles and structure
├── auth/
│   ├── login.blade.php         # Login form
│   └── register.blade.php      # Registration form
└── chat/
    ├── index.blade.php         # Main chat interface
    └── conversation.blade.php # Conversation partial
```

### CSS Styling
- **Built-in CSS** in Blade templates
- **Responsive Design** for mobile and desktop
- **WhatsApp-inspired UI** with green color scheme (#075E54)
- **Message Bubbles** with different colors for sent/received

## Troubleshooting

### "SQLSTATE[HY000] [2002] No such file or directory"
- Ensure MySQL is running
- Check database connection in `.env`

### "Class 'App\Models\User' not found"
- Run `composer dump-autoload`
- Verify `app/Models/User.php` exists

### Messages not appearing
- Check if database tables are created: `php artisan migrate`
- Verify user is logged in
- Check browser console for JavaScript errors

### Port 8000 already in use
```bash
php artisan serve --port=8001
```

## Development Tips

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Create New Message
Through the chat interface or manually:
```php
Message::create([
    'sender_id' => 1,
    'receiver_id' => 2,
    'message' => 'Hello!'
]);
```

### Tinker Shell
```bash
php artisan tinker
>>> User::all()
>>> Message::latest()->first()
```

## Future Enhancements

🔄 **Real-time Updates**
- WebSocket integration with Laravel Echo
- Live message notifications

💾 **Media Support**
- Image uploads
- File sharing

🔔 **Notifications**
- Unread message counts
- Desktop notifications

👥 **Group Chats**
- Multiple user conversations
- Group management

## Notes

- This is a simplified implementation designed for learning Laravel fundamentals
- For production use, consider adding:
  - Rate limiting
  - Message encryption
  - User presence indicators
  - Read receipts
  - Message editing/deletion

## License

This project is open source and available under the MIT License.

## Support

For issues or questions, please create an issue in the repository.

## Author

Built as a Full Stack Developer Task for PHP/Laravel (Fresher Level)

---

**Last Updated**: March 25, 2026
