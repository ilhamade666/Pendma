# 🧪 TESTING & VERIFICATION GUIDE

## Step-by-Step Testing Instructions

### 1️⃣ Access Login Page

**Step 1: Open Browser**
- Kunjungi: http://127.0.0.1:8000/admin/login

**Expected Result:**
- ✅ Login page loads
- ✅ Page title: "Login Admin - PENDMA"
- ✅ Lock icon (🔐) visible
- ✅ Form fields: Email & Password
- ✅ Login button visible
- ✅ Back to home link visible
- ✅ Demo credentials info visible

---

### 2️⃣ Test Invalid Login

**Step 1: Enter Invalid Credentials**
- Email: test@example.com
- Password: wrongpassword

**Step 2: Click Login**

**Expected Result:**
- ❌ Page does NOT redirect
- ✅ Error message appears: "Email atau password tidak sesuai."
- ✅ Email field retains entered value
- ✅ Password field is cleared
- ✅ Error message displayed in red box

---

### 3️⃣ Test Valid Login (Admin)

**Step 1: Enter Valid Admin Credentials**
- Email: admin@pendma.id
- Password: password123

**Step 2: Click Login Button**

**Expected Result:**
- ✅ Page redirects to dashboard
- ✅ URL changes to: http://127.0.0.1:8000/admin/dashboard
- ✅ Success message: "✓ Login berhasil!"
- ✅ Dashboard loads with admin content
- ✅ Admin name displayed: "Administrator"
- ✅ Last login timestamp shown (or "Pertama kali" jika belum pernah)

---

### 4️⃣ Dashboard Verification

**On Dashboard Page, Check:**

**Header Section:**
- ✅ Title: "👨‍💼 Dashboard Admin"
- ✅ Admin name displayed: "Administrator"
- ✅ Role shown: "Admin"
- ✅ "Logout" button visible

**Statistics Cards:**
- ✅ "📋 Total Layanan" = 13
- ✅ "📢 Pengumuman" = 6
- ✅ "📧 Permohonan" = 0
- ✅ "👤 Admin" = 2

**Menu Section:**
- ✅ "📚 Menu Utama" header
- ✅ 6 menu items visible:
  1. 🔗 Lihat Website
  2. 📋 Kelola Layanan
  3. 📢 Kelola Pengumuman
  4. 📧 Lihat Permohonan
  5. 👥 Kelola Admin
  6. ⚙️ Pengaturan

**Info Section:**
- ✅ Laravel Version displayed
- ✅ PHP Version displayed
- ✅ Environment: local
- ✅ Database: mysql

---

### 5️⃣ Test Logout

**Step 1: Click Logout Button**

**Expected Result:**
- ✅ Page redirects to login page
- ✅ URL changes to: http://127.0.0.1:8000/admin/login
- ✅ Success message appears: "✓ Logout berhasil!"
- ✅ Session is cleared
- ✅ Can login again with new credentials

---

### 6️⃣ Test Protected Routes

**Step 1: Try to Access Dashboard Without Login**
- Logout first (if currently logged in)
- Directly visit: http://127.0.0.1:8000/admin/dashboard

**Expected Result:**
- ✅ Page does NOT show dashboard
- ✅ Automatically redirects to: http://127.0.0.1:8000/admin/login
- ✅ Middleware protection working

---

### 7️⃣ Test Admin Button in Navbar

**Step 1: Go to Home Page**
- Visit: http://127.0.0.1:8000/

**Step 2: Look for Admin Button**
- Check navbar/header area
- Should see "🔐 Admin" button on the right

**Step 3: Click Admin Button**

**Expected Result:**
- ✅ Button is clickable
- ✅ Navigates to: http://127.0.0.1:8000/admin/login
- ✅ Login form loads

---

### 8️⃣ Test Moderator Login

**Step 1: Enter Moderator Credentials**
- Email: moderator@pendma.id
- Password: password123

**Step 2: Click Login**

**Expected Result:**
- ✅ Login successful
- ✅ Redirects to dashboard
- ✅ Admin name shows: "Moderator"
- ✅ Role field still shows "Admin" (note: in this version role is just for database)
- ✅ Dashboard loads normally

---

### 9️⃣ Test "Lihat Website" from Dashboard

**Step 1: On Dashboard, Click "Lihat Website" Menu Item**

**Expected Result:**
- ✅ Opens new tab/window
- ✅ URL: http://127.0.0.1:8000/list_layanan
- ✅ Services list page loads
- ✅ 13 services displayed

---

### 🔟 Test Browser Back Button After Login

**Step 1: Login to Dashboard**

**Step 2: Click Browser Back Button**

**Expected Result:**
- ✅ Can navigate back to previous page
- ✅ Session remains active
- ✅ Can go forward to dashboard again

---

## 📱 Responsive Design Testing

### Desktop (1920x1080)
- ✅ Login form centered
- ✅ All elements visible
- ✅ No horizontal scroll
- ✅ Buttons properly sized

### Tablet (768x1024)
- ✅ Form responsive
- ✅ Touch-friendly button size
- ✅ Layout adjusts
- ✅ Readable text

### Mobile (375x667)
- ✅ Form full width
- ✅ Large touch targets
- ✅ No overflow
- ✅ Readable on small screen

---

## 🔐 Security Verification

### Password Security Check

**In Database (Terminal):**
```sql
SELECT email, password FROM admins LIMIT 1;
```

**Expected Result:**
- ✅ Password is NOT readable plain text
- ✅ Password starts with `$2y$10$` (bcrypt hash)
- ✅ Each password unique even for same input

---

### Session Security Check

**In Browser DevTools (F12):**
1. Open DevTools → Application → Cookies
2. Look for session cookies

**Expected Result:**
- ✅ Session cookie exists
- ✅ Cookie has HttpOnly flag (if visible)
- ✅ Cookie has Secure flag (on HTTPS)
- ✅ Session data not exposed

---

### CSRF Protection Check

**In Login Form (View Page Source):**
1. Right-click on login form → View Page Source
2. Look for CSRF token

**Expected Result:**
- ✅ Form contains: `<input name="_token" value="...">`
- ✅ CSRF token is present
- ✅ Token looks like random hash

---

## 🐛 Common Issues & Solutions

### Issue: "Database Error"

**Symptom**: Error about unknown database 'laravel'

**Solution**:
```bash
C:\xampp\mysql\bin\mysql -u root -e "CREATE DATABASE IF NOT EXISTS laravel;"
php artisan migrate --force
```

---

### Issue: "Column not found" on login attempt

**Symptom**: SQL error about missing columns

**Solution**:
```bash
php artisan migrate:refresh --seed
```

---

### Issue: Login button does nothing

**Symptom**: Clicking login doesn't work, form still visible

**Solution**:
1. Check form method in source
2. Verify route exists: `route('admin.login')`
3. Clear cache: `php artisan cache:clear`

---

### Issue: Can't logout

**Symptom**: Logout button doesn't work

**Solution**:
1. Check form method (should be POST)
2. Verify CSRF token present
3. Check middleware in Kernel.php

---

### Issue: Forgot admin password

**Solution Using Tinker:**
```bash
php artisan tinker
> use App\Models\Admin;
> $admin = Admin::where('email', 'admin@pendma.id')->first();
> $admin->password = bcrypt('newpassword123');
> $admin->save();
> exit
```

---

## ✅ Comprehensive Test Checklist

- [ ] Login page accessible
- [ ] Login page displays correctly
- [ ] Invalid credentials show error
- [ ] Valid admin credentials work
- [ ] Valid moderator credentials work
- [ ] Dashboard loads after login
- [ ] Dashboard shows correct admin name
- [ ] Dashboard statistics display
- [ ] Logout clears session
- [ ] Protected routes redirect to login
- [ ] Admin button visible in navbar
- [ ] Admin button navigation works
- [ ] "Lihat Website" link works
- [ ] Responsive on desktop
- [ ] Responsive on tablet
- [ ] Responsive on mobile
- [ ] Error messages clear & helpful
- [ ] Last login time updates
- [ ] Password is hashed in DB
- [ ] Session works correctly
- [ ] CSRF token present
- [ ] Back button works after login
- [ ] Can navigate between pages after login

---

## 📊 Test Results

**Date**: _____________
**Tester**: _____________
**Status**: [ ] Pass [ ] Fail

| Test | Result | Notes |
|------|--------|-------|
| Login page loads | ✅/❌ | |
| Admin login works | ✅/❌ | |
| Moderator login works | ✅/❌ | |
| Dashboard displays | ✅/❌ | |
| Logout works | ✅/❌ | |
| Protected routes | ✅/❌ | |
| Admin button visible | ✅/❌ | |
| Responsive design | ✅/❌ | |
| Error messages | ✅/❌ | |
| Security features | ✅/❌ | |

---

## 🎯 Performance Notes

- Login page load time: ~200-500ms
- Dashboard load time: ~300-600ms
- Database query time: <50ms
- Password hashing time: ~1-2 seconds (bcrypt is slow intentionally for security)

---

## 📝 Notes for Developers

- All timestamps in UTC/GMT
- Session timeout: 120 minutes (adjustable in config/session.php)
- Password min length: 1 character (for demo, recommended 8+ for production)
- Email validation: Built-in Laravel validation
- CSRF protection: Automatic in web middleware

---

**Test Created**: 2025-11-25
**Last Updated**: 2025-11-25
**Version**: 1.0
