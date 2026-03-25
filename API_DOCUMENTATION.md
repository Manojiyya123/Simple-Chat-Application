# API Documentation

## Base URL
```
http://localhost:8000
```

## Authentication Endpoints

### 1. Login
Display login form
```
GET /
```
**Response**: HTML form

### 2. Login (POST)
Process user login
```
POST /login
```
**Parameters**:
```json
{
  "email": "user1@example.com",
  "password": "password"
}
```
**Success Response**: Redirect to `/chat`  
**Error Response**: Redirect with error messages

### 3. Register
Display registration form
```
GET /register
```
**Response**: HTML form

### 4. Register (POST)
Create new user account
```
POST /register
```
**Parameters**:
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```
**Success Response**: Redirect to `/chat`  
**Error Response**: Redirect with validation errors

### 5. Logout
Terminate user session
```
POST /logout
```
**Authentication**: Required (logged-in user)  
**Response**: Redirect to login page

---

## Chat Endpoints

*All chat endpoints require authentication*

### 1. Chat Dashboard
Get main chat interface
```
GET /chat
```
**Parameters** (optional):
```
?user_id=2  (Auto-select user in conversation)
```
**Response**: HTML page with user list and chat interface

### 2. Send Message
Send message to another user (AJAX)
```
POST /chat/send
```
**Headers**:
```
Content-Type: application/x-www-form-urlencoded
X-Requested-With: XMLHttpRequest
```
**Parameters**:
```json
{
  "receiver_id": 2,
  "message": "Hello! How are you?"
}
```
**Success Response**:
```json
{
  "success": true,
  "message": "Message sent successfully",
  "data": {
    "id": 1,
    "sender_id": 1,
    "receiver_id": 2,
    "message": "Hello! How are you?",
    "created_at": "2024-03-25T10:30:00.000000Z",
    "updated_at": "2024-03-25T10:30:00.000000Z"
  }
}
```
**Error Response**:
```json
{
  "success": false,
  "errors": {
    "message": ["Message field is required"]
  }
}
```

### 3. Get Messages
Retrieve conversation messages
```
GET /chat/messages/{userId}
```
**Parameters**:
- `userId`: ID of the user to get conversation with

**Success Response**:
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "sender_id": 1,
      "receiver_id": 2,
      "message": "Hello!",
      "created_at": "2024-03-25T10:30:00.000000Z",
      "updated_at": "2024-03-25T10:30:00.000000Z",
      "sender": {
        "id": 1,
        "name": "User One",
        "email": "user1@example.com"
      }
    }
  ]
}
```

### 4. Get Users
Get list of available users
```
GET /chat/users
```
**Success Response**:
```json
{
  "success": true,
  "data": [
    {
      "id": 2,
      "name": "User Two",
      "email": "user2@example.com",
      "created_at": "2024-03-25T10:00:00.000000Z"
    },
    {
      "id": 3,
      "name": "User Three",
      "email": "user3@example.com",
      "created_at": "2024-03-25T10:00:00.000000Z"
    }
  ]
}
```

### 5. Load Conversation
Load conversation HTML partial (AJAX)
```
GET /chat/conversation/{userId}
```
**Parameters**:
- `userId`: ID of the user to load conversation with

**Response**: HTML partial (chat header + messages + input area)

---

## Error Responses

### 401 Unauthorized
```json
{
  "message": "Unauthenticated"
}
```
**Status Code**: 401

### 422 Validation Error
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email field is required."],
    "password": ["The password field is required."]
  }
}
```
**Status Code**: 422

### 404 Not Found
```json
{
  "message": "Not Found"
}
```
**Status Code**: 404

---

## Request Headers

### For AJAX Requests
```
X-Requested-With: XMLHttpRequest
Content-Type: application/x-www-form-urlencoded
```

### CSRF Token
All POST requests require CSRF token:
```html
<input type="hidden" name="_token" value="{{ csrf_token() }}">
```

---

## Rate Limiting

Currently no rate limiting implemented. For production, consider:
```php
Route::post('/chat/send', ...)->middleware('throttle:60,1'); // 60 per minute
```

---

## Example JavaScript Request

### Send Message
```javascript
fetch('/chat/send', {
  method: 'POST',
  headers: {
    'X-Requested-With': 'XMLHttpRequest',
    'Content-Type': 'application/x-www-form-urlencoded'
  },
  body: new URLSearchParams({
    _token: document.querySelector('input[name="_token"]').value,
    receiver_id: 2,
    message: 'Hello!'
  })
})
.then(response => response.json())
.then(data => {
  if(data.success) {
    console.log('Message sent!');
  }
});
```

### Load Conversation
```javascript
fetch('/chat/conversation/2')
  .then(response => response.text())
  .then(html => {
    document.querySelector('.chat-main').innerHTML = html;
  });
```

---

## Demo Accounts

### Account 1
- Email: user1@example.com
- Password: password
- ID: 1

### Account 2
- Email: user2@example.com
- Password: password
- ID: 2

### Account 3
- Email: user3@example.com
- Password: password
- ID: 3

---

## Status Codes

| Code | Meaning |
|------|---------|
| 200 | OK - Request successful |
| 201 | Created - Resource created |
| 400 | Bad Request - Invalid parameters |
| 401 | Unauthorized - Authentication required |
| 403 | Forbidden - Permission denied |
| 404 | Not Found - Resource not found |
| 422 | Unprocessable Entity - Validation failed |
| 500 | Internal Server Error |

---

**API Version**: 1.0  
**Last Updated**: March 25, 2026
