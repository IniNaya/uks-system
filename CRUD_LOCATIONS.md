# Lokasi CRUD (Create, Read, Update, Delete) - Sistem UKS

Dokumentasi ini menjelaskan lokasi semua file CRUD untuk setiap entitas dalam aplikasi.

## 📁 Struktur Umum

### Controllers
**Lokasi:** `uks-system/app/Http/Controllers/`

### Views
**Lokasi:** `uks-system/resources/views/`

### Routes
**Lokasi:** `uks-system/routes/web.php`

---

## 1. 📚 SISWA (Students)

### Controller
- **File:** `app/Http/Controllers/SiswaController.php`
- **Methods:**
  - `index()` - Menampilkan daftar siswa (READ)
  - `create()` - Form tambah siswa (CREATE - Form)
  - `store()` - Simpan data siswa baru (CREATE - Action)
  - `show($siswa)` - Detail siswa (READ - Detail)
  - `edit($siswa)` - Form edit siswa (UPDATE - Form)
  - `update($siswa)` - Update data siswa (UPDATE - Action)
  - `destroy($siswa)` - Hapus siswa (DELETE)

### Views
- **Index (List):** `resources/views/siswa/index.blade.php`
- **Create (Form):** `resources/views/siswa/create.blade.php`
- **Show (Detail):** `resources/views/siswa/show.blade.php`
- **Edit (Form):** `resources/views/siswa/edit.blade.php`

### Routes
```php
// READ - List
GET  /siswa                    -> siswa.index

// READ - Detail
GET  /siswa/{siswa}            -> siswa.show

// CREATE
GET  /siswa/create             -> siswa.create
POST /siswa                    -> siswa.store

// UPDATE
GET  /siswa/{siswa}/edit       -> siswa.edit
PATCH /siswa/{siswa}           -> siswa.update

// DELETE
DELETE /siswa/{siswa}          -> siswa.destroy
```

---

## 2. 🏥 KUNJUNGAN (Visits)

### Controller
- **File:** `app/Http/Controllers/KunjunganController.php`
- **Methods:**
  - `index()` - Menampilkan daftar kunjungan (READ)
  - `create()` - Form tambah kunjungan (CREATE - Form)
  - `store()` - Simpan kunjungan baru (CREATE - Action)
  - `show($kunjungan)` - Detail kunjungan (READ - Detail)
  - `edit($kunjungan)` - Form edit kunjungan (UPDATE - Form)
  - `update($kunjungan)` - Update kunjungan (UPDATE - Action)
  - `destroy($kunjungan)` - Hapus kunjungan (DELETE)
  - `export()` - Export ke Excel

### Views
- **Index (List):** `resources/views/kunjungan/index.blade.php`
- **Create (Form):** `resources/views/kunjungan/create.blade.php`
- **Show (Detail):** `resources/views/kunjungan/show.blade.php`
- **Edit (Form):** `resources/views/kunjungan/edit.blade.php`

### Routes
```php
// READ - List
GET  /kunjungan                -> kunjungan.index

// READ - Detail
GET  /kunjungan/{kunjungan}    -> kunjungan.show

// CREATE
GET  /kunjungan/create         -> kunjungan.create
POST /kunjungan                -> kunjungan.store

// UPDATE
GET  /kunjungan/{kunjungan}/edit -> kunjungan.edit
PATCH /kunjungan/{kunjungan}    -> kunjungan.update

// DELETE
DELETE /kunjungan/{kunjungan}   -> kunjungan.destroy

// EXPORT
GET  /kunjungan/export/excel    -> kunjungan.export
```

---

## 3. 📋 ATURAN (Rules)

### Controller
- **File:** `app/Http/Controllers/AturanController.php`
- **Methods:**
  - `index()` - Menampilkan daftar aturan (READ)
  - `create()` - Form tambah aturan (CREATE - Form)
  - `store()` - Simpan aturan baru (CREATE - Action)
  - `show($aturan)` - Detail aturan (READ - Detail)
  - `edit($aturan)` - Form edit aturan (UPDATE - Form)
  - `update($aturan)` - Update aturan (UPDATE - Action)
  - `destroy($aturan)` - Hapus aturan (DELETE)

### Views
- **Index (List):** `resources/views/aturan/index.blade.php`
- **Create (Form):** `resources/views/aturan/create.blade.php`
- **Show (Detail):** `resources/views/aturan/show.blade.php`
- **Edit (Form):** `resources/views/aturan/edit.blade.php`

### Routes
```php
// READ - List
GET  /aturan                   -> aturan.index

// READ - Detail
GET  /aturan/{aturan}          -> aturan.show

// CREATE
GET  /aturan/create            -> aturan.create
POST /aturan                   -> aturan.store

// UPDATE
GET  /aturan/{aturan}/edit     -> aturan.edit
PATCH /aturan/{aturan}         -> aturan.update

// DELETE
DELETE /aturan/{aturan}        -> aturan.destroy
```

---

## 4. 🔍 DIAGNOSA (Diagnosis)

### Controller
- **File:** `app/Http/Controllers/DiagnosaController.php`
- **Methods:**
  - `index($kunjungan_id)` - Form diagnosa (CREATE - Form)
  - `proses($kunjungan_id)` - Proses diagnosa (CREATE - Action)
  - `hasil($kunjungan_id)` - Hasil diagnosa (READ - Detail)

### Views
- **Form:** `resources/views/diagnosa/form.blade.php`
- **Hasil:** `resources/views/diagnosa/hasil.blade.php`

### Routes
```php
// CREATE - Form
GET  /diagnosa/{kunjungan_id}           -> diagnosa.form

// CREATE - Action
POST /diagnosa/proses/{kunjungan_id}    -> diagnosa.proses

// READ - Hasil
GET  /diagnosa/hasil/{kunjungan_id}     -> diagnosa.hasil
```

---

## 5. 👤 USER (Users) - Admin Only

### Controller
- **File:** `app/Http/Controllers/UserController.php`
- **Methods:**
  - `index()` - Menampilkan daftar user (READ)
  - `edit($user)` - Form edit user (UPDATE - Form)
  - `update($user)` - Update user (UPDATE - Action)

### Views
- **Index (List):** `resources/views/users/index.blade.php`
- **Edit (Form):** `resources/views/users/edit.blade.php`

### Routes
```php
// READ - List
GET  /users                    -> users.index

// UPDATE
GET  /users/{user}/edit        -> users.edit
PATCH /users/{user}            -> users.update
```

---

## 6. 🔐 ROLE & PERMISSION - Admin Only

### Controller
- **File:** `app/Http/Controllers/RoleController.php`
- **Methods:**
  - `index()` - Menampilkan daftar role (READ)
  - `create()` - Form tambah role (CREATE - Form)
  - `store()` - Simpan role baru (CREATE - Action)
  - `show($role)` - Detail role (READ - Detail)
  - `edit($role)` - Form edit role (UPDATE - Form)
  - `update($role)` - Update role (UPDATE - Action)
  - `destroy($role)` - Hapus role (DELETE)

### Views
- **Index (List):** `resources/views/roles/index.blade.php`
- **Create (Form):** `resources/views/roles/create.blade.php`
- **Edit (Form):** `resources/views/roles/edit.blade.php`

### Routes
```php
// Menggunakan Resource Route
Route::resource('roles', RoleController::class);
// Akan menghasilkan:
// GET    /roles              -> roles.index
// GET    /roles/create       -> roles.create
// POST   /roles              -> roles.store
// GET    /roles/{role}       -> roles.show
// GET    /roles/{role}/edit  -> roles.edit
// PUT    /roles/{role}       -> roles.update
// DELETE /roles/{role}       -> roles.destroy
```

---

## 7. 👤 PROFILE (User Profile)

### Controller
- **File:** `app/Http/Controllers/ProfileController.php`
- **Methods:**
  - `edit()` - Form edit profil (UPDATE - Form)
  - `update()` - Update profil (UPDATE - Action)
  - `destroy()` - Hapus akun (DELETE)

### Views
- **Edit:** `resources/views/profile/edit.blade.php`
- **Partials:**
  - `resources/views/profile/partials/update-profile-information-form.blade.php`
  - `resources/views/profile/partials/update-password-form.blade.php`
  - `resources/views/profile/partials/delete-user-form.blade.php`

### Routes
```php
// UPDATE - Form
GET  /profile                  -> profile.edit

// UPDATE - Action
PATCH /profile                 -> profile.update

// DELETE
DELETE /profile                -> profile.destroy
```

---

## 📝 Catatan Penting

### Permission Middleware
Semua route CRUD dilindungi dengan permission middleware:
- `permission:view students` - Untuk melihat siswa
- `permission:manage students` - Untuk create/update/delete siswa
- `permission:view visits` - Untuk melihat kunjungan
- `permission:manage visits` - Untuk create/update/delete kunjungan
- `permission:view rules` - Untuk melihat aturan
- `permission:manage rules` - Untuk create/update/delete aturan
- `role:admin` - Untuk user management dan role management

### File Routes Utama
Semua route didefinisikan di: `uks-system/routes/web.php`

### Model Files
Model files berada di: `uks-system/app/Models/`
- `Siswa.php`
- `Kunjungan.php`
- `Aturan.php`
- `User.php` (default Laravel)
- `Role.php` (Spatie Permission)
- `Permission.php` (Spatie Permission)

---

## 🗂️ Struktur Folder Lengkap

```
uks-system/
├── app/
│   └── Http/
│       └── Controllers/
│           ├── SiswaController.php
│           ├── KunjunganController.php
│           ├── AturanController.php
│           ├── DiagnosaController.php
│           ├── UserController.php
│           ├── RoleController.php
│           └── ProfileController.php
│
├── resources/
│   └── views/
│       ├── siswa/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── show.blade.php
│       │   └── edit.blade.php
│       ├── kunjungan/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── show.blade.php
│       │   └── edit.blade.php
│       ├── aturan/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── show.blade.php
│       │   └── edit.blade.php
│       ├── diagnosa/
│       │   ├── form.blade.php
│       │   └── hasil.blade.php
│       ├── users/
│       │   ├── index.blade.php
│       │   └── edit.blade.php
│       ├── roles/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   └── edit.blade.php
│       └── profile/
│           ├── edit.blade.php
│           └── partials/
│
└── routes/
    └── web.php
```

---

**Terakhir diperbarui:** {{ date('Y-m-d') }}


