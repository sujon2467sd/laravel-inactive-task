# Laravel Inactive User Reminder System

This is a Laravel application that automatically detects inactive users and sends them a reminder message using Queues and Task Scheduling.

## Features
- Configurable inactivity period (Default: 7 days).
- Uses Laravel Queues to handle jobs in the background.
- Prevents duplicate reminders for the same user on the same day.
- Logs every sent reminder in the application log.

---

## Run the Application
 project সেটআপ করার পর কমান্ড দুটি চালান। তারপর লগে ম্যাসেজ দেখবেন।
১. php artisan users:detect-inactive
২. php artisan queue:work


আমি কি কি করেছি?
1)ইউজার লগইন করলে যেন সময় সেভ হয় সেই লজিক:app/Http/Controllers/Auth/AuthenticatedSessionController.php
2)ইনঅ্যাক্টিভ ইউজার খুঁজে বের করার মেইন কমান্ড:app/Console/Commands/DetectInactiveUsers.php
3)রিমাইন্ডার পাঠানোর জন্য আলাদা একটি জব app/Jobs/SendInactiveReminderJob.php
4)কমান্ডটি যেন প্রতিদিন অটোমেটিক চলে সেই ব্যবস্থা routes/console.php (Schedule::command('users:detect-inactive')->daily();)
