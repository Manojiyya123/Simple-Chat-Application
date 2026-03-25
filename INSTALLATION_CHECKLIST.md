# Installation Checklist

Use this checklist to verify your Laravel Chat Application is correctly set up and ready to run.

---

## Pre-Installation Requirements

- [ ] PHP 8.0 or higher installed
- [ ] MySQL 5.7+ running
- [ ] Composer installed globally
- [ ] Git installed (for version control)
- [ ] Text editor or IDE available
- [ ] Command line/Terminal access

### Verify Requirements
```bash
php --version            # Should be 8.0+
mysql --version          # Should be 5.7+
composer --version       # Should be 2.0+
git --version           # Should be 2.0+
```

---

## Installation Steps Checklist

### Step 1: Project Setup
- [ ] Navigate to project directory: `cd d:\Projects\PHP_23CSR123`
- [ ] Verify `.gitignore` exists
- [ ] Verify `composer.json` exists
- [ ] Verify `.env.example` exists

### Step 2: Install Dependencies
- [ ] Run: `composer install`
- [ ] Verify `vendor/` directory created
- [ ] Verify installation completed without errors

### Step 3: Environment Configuration
- [ ] Copy `.env.example` to `.env`: `cp .env.example .env`
- [ ] Verify `.env` file created
- [ ] Generate application key: `php artisan key:generate`
- [ ] Verify `APP_KEY` populated in `.env`

### Step 4: Database Configuration
- [ ] Open `.env` file in editor
- [ ] Set `DB_DATABASE=chat_app`
- [ ] Set `DB_USERNAME=root` (or your MySQL user)
- [ ] Set `DB_PASSWORD` (your MySQL password if any)
- [ ] Verify MySQL is running: `mysql -u root -p`

### Step 5: Run Migrations
- [ ] Execute: `php artisan migrate`
- [ ] Verify output shows migrations ran successfully
- [ ] Check MySQL: `USE chat_app; SHOW TABLES;`
- [ ] Verify `users` and `messages` tables exist

### Step 6: Seed Demo Data (Optional)
- [ ] Execute: `php artisan db:seed`
- [ ] Verify output shows seeding completed
- [ ] Check database: `SELECT * FROM users;`
- [ ] Verify 3 demo users created

### Step 7: Start Development Server
- [ ] Execute: `php artisan serve`
- [ ] Verify output: "Server running on http://localhost:8000"
- [ ] Open browser and visit: http://localhost:8000

### Step 8: Verify Application
- [ ] [ ] Login page displays correctly
- [ ] [ ] Registration page accessible via link
- [ ] [ ] Can register new account
- [ ] [ ] Can login with credentials
- [ ] [ ] Chat page displays with user list
- [ ] [ ] Can send messages
- [ ] [ ] Messages persist after refresh

---

## Directory Structure Verification

Verify the following files and folders exist:

### Application Code
- [ ] `app/Models/User.php` exists
- [ ] `app/Models/Message.php` exists
- [ ] `app/Http/Controllers/AuthController.php` exists
- [ ] `app/Http/Controllers/ChatController.php` exists
- [ ] `app/Http/Kernel.php` exists
- [ ] `app/Http/Middleware/` folder exists with files
- [ ] `app/Console/Kernel.php` exists
- [ ] `app/Exceptions/Handler.php` exists

### Configuration
- [ ] `config/app.php` exists
- [ ] `config/database.php` exists
- [ ] `config/session.php` exists
- [ ] `.env` file exists (after copying)
- [ ] `bootstrap/app.php` exists

### Database
- [ ] `database/migrations/2014_10_12_000000_create_users_table.php` exists
- [ ] `database/migrations/2024_03_25_000000_create_messages_table.php` exists
- [ ] `database/seeders/DatabaseSeeder.php` exists
- [ ] `database/seeders/UsersTableSeeder.php` exists

### Views
- [ ] `resources/views/layouts/app.blade.php` exists
- [ ] `resources/views/auth/login.blade.php` exists
- [ ] `resources/views/auth/register.blade.php` exists
- [ ] `resources/views/chat/index.blade.php` exists
- [ ] `resources/views/chat/conversation.blade.php` exists

### Routes
- [ ] `routes/web.php` exists
- [ ] `routes/console.php` exists

### Public
- [ ] `public/index.php` exists
- [ ] `public/.htaccess` exists

### Documentation
- [ ] `README.md` exists
- [ ] `SETUP.md` exists
- [ ] `PROJECT_STRUCTURE.md` exists
- [ ] `API_DOCUMENTATION.md` exists
- [ ] `TESTING.md` exists
- [ ] `DEPLOYMENT.md` exists
- [ ] `PROJECT_SUMMARY.md` exists

---

## Database Verification

### Users Table
```bash
php artisan tinker
>>> DB::table('users')->get()
```
Should show 3 demo users.

### Messages Table
```bash
php artisan tinker
>>> DB::table('messages')->get()
```
Should show structure columns.

### Check Relationships
```bash
php artisan tinker
>>> $user = User::find(1)
>>> $user->sentMessages()->count()
>>> $user->receivedMessages()->count()
```
Should not error.

---

## Feature Testing

### Authentication Features
- [ ] Login with valid credentials works
- [ ] Login with invalid credentials shows error
- [ ] Registration with new email works
- [ ] Registration with duplicate email shows error
- [ ] Logout works and redirects to login
- [ ] Protected pages redirect to login when not authenticated

### Chat Features
- [ ] User list displays all users except current
- [ ] Can select user from list
- [ ] Chat window displays for selected user
- [ ] Can type and send message
- [ ] Sent message appears immediately
- [ ] Message appears in correct conversation
- [ ] Message search filters user list
- [ ] Page refresh keeps message history

### UI/UX
- [ ] Layout displays correctly
- [ ] Colors are correct (green theme)
- [ ] Buttons are clickable
- [ ] Forms are functional
- [ ] Error messages display
- [ ] Success messages display
- [ ] Responsive on mobile (optional)

---

## Performance Checklist

- [ ] Page loads in < 2 seconds
- [ ] Database queries execute quickly
- [ ] No console errors in browser
- [ ] No warning logs in Laravel logs
- [ ] Memory usage reasonable
- [ ] No infinite loops or hangs

---

## Security Checklist

- [ ] CSRF tokens present on forms
- [ ] Passwords hashed in database
- [ ] Authentication middleware working
- [ ] SQL injection prevention working
- [ ] Input validation working
- [ ] Sessions stored securely
- [ ] Sensitive data not exposed

---

## Browser Compatibility

Test in:
- [ ] Chrome/Chromium
- [ ] Firefox
- [ ] Safari (if on Mac)
- [ ] Edge

All should display correctly.

---

## Common Issues & Solutions

### Issue: "SQLSTATE[HY000] [2002]"
- [ ] MySQL is running
- [ ] Database credentials correct in `.env`
- [ ] Database exists: `CREATE DATABASE chat_app;`

### Issue: "Class 'User' not found"
- [ ] Run: `composer dump-autoload`
- [ ] Run: `php artisan cache:clear`

### Issue: Port 8000 already in use
- [ ] Run: `php artisan serve --port=8001`

### Issue: Messages not appearing
- [ ] Run: `php artisan migrate:refresh --seed`
- [ ] Check browser console for errors
- [ ] Clear browser cache

### Issue: Login fails
- [ ] Check user exists: `SELECT * FROM users;`
- [ ] Reset password: `php artisan tinker` → `User::find(1)->update(['password' => Hash::make('password')])`

---

## Final Verification Command

Run all these to verify everything works:

```bash
# 1. Check PHP version
php --version

# 2. Verify migrations ran
php artisan migrate:status

# 3. Check database
mysql -u root chat_app -e "SHOW TABLES;"

# 4. Verify models
php artisan tinker
>>> User::count()
>>> Message::count()

# 5. Clear cache
php artisan cache:clear

# 6. Start server
php artisan serve
```

---

## Sign-Off

When all items are checked:

- ✅ Installation Complete
- ✅ Database Setup Complete
- ✅ Features Working
- ✅ Application Running
- ✅ Ready to Use

---

## Next Steps

1. **Create account** or login with demo credentials
2. **Send messages** to other accounts
3. **Test features** using TESTING.md guide
4. **Explore code** and understand architecture
5. **Deploy to production** using DEPLOYMENT.md when ready
6. **Add enhancements** for learning purposes

---

## Support Resources

- **README.md** - Complete documentation
- **SETUP.md** - Quick setup guide
- **API_DOCUMENTATION.md** - API reference
- **TESTING.md** - Testing procedures
- **DEPLOYMENT.md** - Production deployment
- **PROJECT_STRUCTURE.md** - Architecture details

---

**Checklist Version**: 1.0  
**Last Updated**: March 25, 2026  

**When complete, you're ready to start using the Chat Application!** 🎉
