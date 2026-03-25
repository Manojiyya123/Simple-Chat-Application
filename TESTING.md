# Features & Testing Guide

## Application Features

### ✅ User Authentication

#### Registration
- Create new account with name, email, and password
- Email validation (must be unique)
- Password confirmation matching
- Secure password hashing using bcrypt
- Automatic login after registration

#### Login
- Email and password verification
- Session management
- Remember functionality (optional enhancement)
- Error feedback for invalid credentials

#### Logout
- Secure session termination
- Redirect to login page
- Session data clearing

### ✅ Chat Interface

#### User List
- Display all users except current user
- Show user name and email
- Avatar with user's first letter
- Search functionality to filter users
- Active user highlighting
- Clicking user loads conversation

#### Chat Window
- Message history in chronological order
- Auto-scroll to latest messages
- Show timestamps for each message
- Different styling for sent (green) and received (gray) messages
- Empty state message when no messages
- Auto-refresh on message send

#### Message Input
- Text input for message composition
- Send button
- Keyboard support (optional)
- Input validation (no empty messages)
- Disabled state while sending

### ✅ Messaging

#### Send Messages
- Text input validation
- Real-time message sending via AJAX
- Immediate UI update on send
- Persistent database storage
- Error handling and feedback

#### Receive Messages
- Messages from any user appear in conversation
- Automatic conversation loading
- Message ordering by timestamp
- Timezone-aware timestamps

#### Message Storage
- Sender ID tracking
- Receiver ID tracking
- Message text content
- Creation timestamp
- Update timestamp
- Foreign key relationships

### ✅ Database Design

#### Users Table
- Unique email addresses
- Hashed passwords
- Timestamps for account creation
- Support for multiple concurrent users

#### Messages Table
- Foreign key constraints to users
- Indexed queries for performance
- Cascade delete on user removal
- Chronological ordering

---

## Testing Guide

### Prerequisites for Testing
1. MySQL running with database created
2. Laravel application installed and configured
3. Migrations run (`php artisan migrate`)
4. Demo users seeded (`php artisan db:seed`)
5. Development server running (`php artisan serve`)

---

## Manual Testing Scenarios

### Scenario 1: User Registration

**Steps:**
1. Open `http://localhost:8000`
2. Click "Register here"
3. Fill in form:
   - Name: "Test User"
   - Email: "test@example.com"
   - Password: "password123"
   - Confirm: "password123"
4. Click "Create Account"

**Expected Results:**
- Account created in database
- User automatically logged in
- Redirected to chat page
- User appears in "Available Users"
- New user cannot see their own account in sidebar

---

### Scenario 2: User Login

**Steps:**
1. Navigate to `http://localhost:8000`
2. Enter credentials:
   - Email: "user1@example.com"
   - Password: "password"
3. Click "Login"

**Expected Results:**
- Session created
- Redirected to `/chat`
- User name visible in top-right navbar
- User list shows other users (not self)

---

### Scenario 3: Send Message

**Steps:**
1. Login as user1@example.com
2. Click on "User Two" in sidebar
3. Type message: "Hello, how are you?"
4. Click "Send" button

**Expected Results:**
- Message appears immediately in chat
- Message bubble is green (sent color)
- Timestamp shows current time
- Message stored in database
- No validation errors

---

### Scenario 4: Receive Message

**Steps:**
1. Have two browser tabs open (or two browsers)
2. Tab 1: Log in as user1@example.com
3. Tab 2: Log in as user2@example.com
4. Tab 1: Send message to user2
5. Tab 2: Refresh or select user1 conversation

**Expected Results:**
- Tab 2 shows received message
- Message bubble is gray (received color)
- Timestamp matches send time
- Sender name is "User One"

---

### Scenario 5: Message History

**Steps:**
1. Login and send 3-5 messages to a user
2. Refresh the page
3. Click on the same user

**Expected Results:**
- All previous messages reappear
- Messages in correct order (oldest first)
- Timestamps preserved
- Page refresh doesn't lose message history

---

### Scenario 6: Search Users

**Steps:**
1. Login to chat
2. Type "Two" in search box
3. Clear search box

**Expected Results:**
- Only "User Two" visible when searching
- All users visible when search cleared
- Search is case-insensitive
- Real-time filtering as you type

---

### Scenario 7: Multiple Conversations

**Steps:**
1. Login as user1
2. Send message to user2: "Hi User2"
3. Select user3 from list
4. Send message to user3: "Hi User3"
5. Select user2 again

**Expected Results:**
- Each conversation is separate
- Switching between users shows correct message history
- Active user is highlighted in sidebar
- No message mixing between conversations

---

### Scenario 8: Logout Functionality

**Steps:**
1. Login with any account
2. Click "Logout" button
3. Try accessing `/chat` in URL bar

**Expected Results:**
- Session terminated
- Redirected to login page
- Cannot access chat without logging in again
- Session data cleared

---

### Scenario 9: Invalid Input Validation

#### Test 9a: Empty Message
**Steps:**
1. Login and open chat with a user
2. Try to send empty message

**Expected Results:**
- Send button disabled or message rejected
- Error notification shown
- No message sent to database

#### Test 9b: Invalid Login
**Steps:**
1. Enter wrong email or password
2. Click Login

**Expected Results:**
- Error message: "Invalid credentials"
- User not logged in
- Redirected back to login form
- Form data (except password) retained

#### Test 9c: Duplicate Email Registration
**Steps:**
1. Try to register with existing email: "user1@example.com"

**Expected Results:**
- Error message: "Email already exists"
- Account not created
- User remains on registration page

---

### Scenario 10: UI/UX Features

#### Test 10a: Avatar Display
**Steps:**
1. Login and view user list

**Expected Results:**
- Each user has a colored circle with first letter
- Different users can have different colored circles

#### Test 10b: Message Timestamps
**Steps:**
1. Send a message
2. Note the timestamp

**Expected Results:**
- Time shown in HH:MM format
- Matches server time
- Different messages have different times (if sent at different times)

#### Test 10c: Message Styling
**Steps:**
1. Send and receive messages

**Expected Results:**
- Sent messages: Green background, on right side
- Received messages: Gray background, on left side
- Messages are clearly distinguishable

---

## Database Testing

### Test Database Queries

#### Test Users Creation
```bash
php artisan tinker
>>> App\Models\User::all()
>>> App\Models\User::count()
```

#### Test Messages Storage
```bash
php artisan tinker
>>> App\Models\Message::all()
>>> App\Models\Message::where('sender_id', 1)->get()
>>> App\Models\Message::where('receiver_id', 2)->get()
```

#### Test User Relationships
```bash
php artisan tinker
>>> $user = App\Models\User::find(1)
>>> $user->sentMessages()->count()
>>> $user->receivedMessages()->count()
>>> $user->getConversationWith(2)
```

---

## Performance Testing

### Load Testing Queries
1. Send 100 messages between two users
2. Load conversation - should be fast
3. Query all messages - should return quickly

### Session Testing
1. Keep session open for 2 hours
2. Try to send message - should work or redirect for re-authentication

---

## Browser Compatibility Testing

| Browser | Version | Status | Notes |
|---------|---------|--------|-------|
| Chrome | Latest | ✅ | Fully supported |
| Firefox | Latest | ✅ | Fully supported |
| Safari | Latest | ✅ | Fully supported |
| Edge | Latest | ✅ | Fully supported |
| IE11 | Latest | ❌ | Not supported (needs polyfills) |

---

## Security Testing

### Test CSRF Protection
1. Try to send message without CSRF token
2. Should receive error

### Test Authentication
1. Try accessing `/chat` without login
2. Should redirect to login

### Test Session
1. Login in one tab
2. Logout in another tab
3. First tab should detect logout

### Test SQL Injection
1. Try entering SQL in message: `'; DROP TABLE messages; --`
2. Should be escaped and treated as regular text

---

## Checklist for Verification

- [ ] User can register with new account
- [ ] User can login with valid credentials
- [ ] User cannot login with invalid credentials
- [ ] User can send messages
- [ ] Sent messages appear correctly (green, right side)
- [ ] Received messages appear correctly (gray, left side)
- [ ] Message history persists after refresh
- [ ] Users can switch between conversations
- [ ] Messages are chronologically ordered
- [ ] Timestamps are accurate
- [ ] Search filters users correctly
- [ ] Logout works and clears session
- [ ] Empty messages are rejected
- [ ] Invalid credentials show error
- [ ] Duplicate emails rejected on registration
- [ ] Page is responsive on mobile
- [ ] All buttons work correctly
- [ ] Form validation works
- [ ] Database correctly stores data
- [ ] Navigation is intuitive

---

## Common Issues & Solutions

### Issue: Messages not appearing
**Solution**: 
- Check database connection in `.env`
- Run `php artisan migrate` if tables don't exist
- Check browser console for JavaScript errors

### Issue: Login fails but credentials are correct
**Solution**:
- Clear browser cookies
- Clear application cache: `php artisan cache:clear`
- Check database for user record: `php artisan tinker` → `User::all()`

### Issue: Page layout broken
**Solution**:
- Clear browser cache (Ctrl+Shift+Delete)
- Check if CSS is loading
- Verify `.env` APP_DEBUG is true for better errors

### Issue: Slow message sending
**Solution**:
- Check database connection speed
- Verify no N+1 queries in tinker
- Check server logs: `tail storage/logs/laravel.log`

---

**Testing Version**: 1.0  
**Last Updated**: March 25, 2026
