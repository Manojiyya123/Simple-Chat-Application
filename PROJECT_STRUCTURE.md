# Project Structure Documentation

## Directory Layout

```
chat-application/
│
├── app/                           # Application Code
│   ├── Console/
│   │   └── Kernel.php            # Console kernel for Artisan commands
│   ├── Exceptions/
│   │   └── Handler.php           # Global exception handler
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php # Authentication (login, register, logout)
│   │   │   └── ChatController.php # Chat operations and messaging
│   │   ├── Middleware/
│   │   │   ├── Authenticate.php
│   │   │   ├── EncryptCookies.php
│   │   │   ├── PreventRequestsDuringMaintenance.php
│   │   │   ├── RedirectIfAuthenticated.php
│   │   │   ├── TrimStrings.php
│   │   │   ├── TrustProxies.php
│   │   │   └── VerifyCsrfToken.php
│   │   └── Kernel.php            # HTTP kernel config
│   └── Models/
│       ├── User.php              # User model with chat relations
│       └── Message.php           # Message model
│
├── bootstrap/
│   └── app.php                   # Application bootstrapping
│
├── config/                        # Configuration Files
│   ├── app.php                   # Application configuration
│   ├── database.php              # Database connections
│   └── session.php               # Session configuration
│
├── database/
│   ├── migrations/
│   │   ├── 2014_10_12_000000_create_users_table.php
│   │   └── 2024_03_25_000000_create_messages_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php    # Main seeder
│       └── UsersTableSeeder.php  # Demo users creation
│
├── public/
│   ├── .htaccess                 # URL rewriting rules
│   └── index.php                 # Application entry point
│
├── resources/
│   └── views/                    # Blade Templates
│       ├── auth/
│       │   ├── login.blade.php   # Login page
│       │   └── register.blade.php # Registration page
│       ├── chat/
│       │   ├── index.blade.php   # Main chat interface
│       │   └── conversation.blade.php # Single conversation partial
│       └── layouts/
│           └── app.blade.php     # Master layout template
│
├── routes/
│   ├── console.php               # Console route definitions
│   └── web.php                   # Web route definitions
│
├── storage/                       # Application Storage
│   ├── app/                      # Files uploaded by users
│   ├── framework/
│   │   ├── cache/               # Cache files
│   │   ├── sessions/            # Session files
│   │   └── views/               # Compiled views
│   └── logs/                    # Application logs
│
├── .env.example                  # Environment template
├── .gitignore                    # Git ignore rules
├── composer.json                 # Project dependencies
├── README.md                     # Full documentation
├── SETUP.md                      # Quick setup guide
└── PROJECT_STRUCTURE.md          # This file
```

## Key Files Explanation

### Models (`app/Models/`)
- **User.php**: Defines user attributes and relationships with messages
  - Methods: `sentMessages()`, `receivedMessages()`, `getConversationWith()`
  - Full-text relationships with Message model

- **Message.php**: Defines message attributes and relationships
  - Methods: `sender()`, `receiver()`, `isFromCurrentUser()`
  - Timestamps for tracking message creation time

### Controllers (`app/Http/Controllers/`)
- **AuthController.php**: Handles user authentication
  - `showLogin()`: Display login form
  - `login()`: Process login credentials
  - `showRegistration()`: Display registration form
  - `register()`: Process user registration
  - `logout()`: Log out authenticated user

- **ChatController.php**: Handles chat operations
  - `index()`: Display chat dashboard
  - `sendMessage()`: Process new message
  - `getMessages()`: Retrieve conversation messages
  - `getUsers()`: Get available users
  - `loadConversation()`: Load specific conversation via AJAX

### Migrations (`database/migrations/`)
- **create_users_table.php**: Creates users table with email uniqueness
- **create_messages_table.php**: Creates messages table with foreign keys

### Views (`resources/views/`)
- **layouts/app.blade.php**: Master template with global CSS styling
- **auth/login.blade.php**: User login interface
- **auth/register.blade.php**: New account registration form
- **chat/index.blade.php**: Main chat interface with sidebar and message area
- **chat/conversation.blade.php**: Conversation partial template (loaded via AJAX)

### Routes (`routes/web.php`)
| Method | Route | Controller | Purpose |
|--------|-------|-----------|---------|
| GET | `/` | AuthController@showLogin | Show login form |
| POST | `/login` | AuthController@login | Process login |
| GET | `/register` | AuthController@showRegistration | Show registration |
| POST | `/register` | AuthController@register | Create account |
| POST | `/logout` | AuthController@logout | Logout current user |
| GET | `/chat` | ChatController@index | Chat dashboard |
| POST | `/chat/send` | ChatController@sendMessage | Send message |
| GET | `/chat/messages/{id}` | ChatController@getMessages | Get messages |
| GET | `/chat/users` | ChatController@getUsers | Get user list |
| GET | `/chat/conversation/{id}` | ChatController@loadConversation | Load conversation |

## Database Schema

### Users Table
```sql
Column Name        | Type           | Notes
-------------------|----------------|-------------------
id                | bigint unsigned | Primary Key
name              | varchar(255)   | User full name
email             | varchar(255)   | Unique email
password          | varchar(255)   | Hashed password
remember_token    | varchar(100)   | OAuth token
created_at        | timestamp      | Creation timestamp
updated_at        | timestamp      | Last update timestamp
```

### Messages Table
```sql
Column Name        | Type           | Notes
-------------------|----------------|-------------------
id                | bigint unsigned | Primary Key
sender_id         | bigint unsigned | Foreign Key → users.id
receiver_id       | bigint unsigned | Foreign Key → users.id
message           | longtext       | Message content
created_at        | timestamp      | Message timestamp
updated_at        | timestamp      | Last update timestamp
```

## Key Features Implementation

### 1. Authentication System
- Implemented in `AuthController.php` using Laravel built-in authentication
- Uses bcrypt for password hashing
- Session-based authentication with middleware protection

### 2. Chat Functionality
- Real-time message sending via AJAX
- Conversation history stored in database
- Messages displayed in chronological order
- Different styling for sent/received messages

### 3. User Interface
- Responsive WhatsApp-inspired design
- Real-time message loading without page refresh
- User search functionality
- Message timestamps

### 4. Security
- CSRF protection on all forms
- Input validation on all endpoints
- Password hashing using bcrypt
- Database foreign key constraints
- SQL injection prevention (using Eloquent ORM)

## How Data Flows

1. **User Registration**
   - Form → `AuthController@register()` → Validate → Store in DB → Redirect to Chat

2. **Message Sending**
   - JS Form Event → `ChatController@sendMessage()` → Validate → Store → JSON Response
   - JS Receives JSON → Updates UI → Fetches New Messages

3. **Conversation Loading**
   - User Click → JS Calls `ChatController@loadConversation()` → Returns Partial View
   - Partial Rendered → JS Attaches Event Handlers

## Customization Points

- **Message Model**: Add encryption, file attachments, reactions
- **User Model**: Add profile pictures, status, last seen
- **Controllers**: Add rate limiting, message scheduling
- **Views**: Add dark mode, emojis, media preview
- **Migrations**: Add indexes for better performance

---

**Project Version**: 1.0  
**Last Updated**: March 25, 2026
