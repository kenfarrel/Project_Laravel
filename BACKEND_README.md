# Portfolio Website - Backend Features

Website portfolio Laravel dengan fitur backend lengkap untuk mengelola pesan contact dan admin panel.

## 🚀 Fitur Backend

### 1. Contact Form dengan Database Storage
- Form contact yang berfungsi penuh
- Data tersimpan di database SQLite
- Validasi input (name, email, subject, message)
- Pesan sukses setelah submit

### 2. Admin Panel
- **Login Required**: Akses admin hanya untuk user yang sudah login
- **Message Management**: Lihat semua pesan contact
- **Message Details**: Lihat detail lengkap pesan
- **Mark as Read**: Otomatis mark sebagai read saat dibuka
- **Delete Messages**: Hapus pesan yang tidak diinginkan
- **Reply Options**: Link untuk reply via email atau WhatsApp

### 3. Database Structure
```sql
contact_messages table:
- id (primary key)
- name (string)
- email (string)
- subject (string)
- message (text)
- is_read (boolean, default false)
- created_at (timestamp)
- updated_at (timestamp)
```

## 📁 File Structure

```
app/
├── Http/Controllers/
│   ├── ContactController.php      # Handle contact form submission
│   └── AdminController.php        # Handle admin panel
└── Models/
    └── ContactMessage.php         # Contact message model

database/
├── migrations/
│   └── 2026_01_12_165645_create_contact_messages_table.php
└── seeders/
    └── ContactMessageSeeder.php   # Test data seeder

resources/views/
├── contact.blade.php              # Contact form with backend
└── admin/
    ├── messages.blade.php         # Admin messages list
    └── message-detail.blade.php   # Message detail view

routes/
└── web.php                        # All routes defined
```

## 🔧 Routes

### Public Routes
- `GET /` - Login page
- `GET /dashboard` - Portfolio homepage
- `GET /projects` - Projects page
- `GET /skills` - Skills page
- `GET /contact` - Contact page
- `POST /contact` - Contact form submission

### Authenticated Routes (Admin)
- `GET /admin/messages` - View all messages
- `GET /admin/messages/{id}` - View message details
- `DELETE /admin/messages/{id}` - Delete message
- `POST /logout` - Logout

## 🗄️ Database Setup

Migration sudah dijalankan dan tabel `contact_messages` sudah dibuat.

Untuk menambahkan data test:
```bash
php artisan db:seed --class=ContactMessageSeeder
```

## 📧 Email Notifications (Optional)

Untuk mengaktifkan email notifications, uncomment kode di `ContactController.php`:

```php
// Send email notification (optional)
Mail::raw("New contact message from {$validated['name']} ({$validated['email']}):\n\n{$validated['message']}", function ($message) use ($validated) {
    $message->to('your-email@example.com')
            ->subject('New Contact Message: ' . $validated['subject']);
});
```

Dan pastikan konfigurasi email di `.env` sudah benar.

## 🔒 Security Features

- CSRF protection pada semua form
- Input validation
- Authentication required untuk admin panel
- SQL injection protection (Eloquent ORM)

## 🎯 Cara Penggunaan

1. **Untuk Visitor**:
   - Kunjungi `/contact`
   - Isi form dan submit
   - Pesan akan tersimpan di database

2. **Untuk Admin**:
   - Login ke website
   - Klik "Messages" di navigation
   - Lihat dan kelola pesan contact
   - Reply via email atau WhatsApp

## 📊 Admin Panel Features

- **Dashboard**: Jumlah total pesan
- **Status Indicators**: Read/Unread badges
- **Quick Actions**: View, Reply, Delete
- **Responsive Design**: Works on mobile and desktop
- **Pagination**: Handle banyak pesan

## 🛠️ Development Notes

- Database: SQLite (development)
- Framework: Laravel 11
- Frontend: Tailwind CSS + Font Awesome
- Authentication: Laravel Breeze

## 🚀 Production Deployment

Sebelum deploy ke production:
1. Ganti database ke MySQL/PostgreSQL
2. Setup email configuration
3. Remove test routes jika ada
4. Setup proper authentication guards
5. Add rate limiting untuk contact form

---

**Website siap digunakan dengan backend lengkap!** 🎉