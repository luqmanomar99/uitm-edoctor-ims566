# Pusat Kesihatan UiTM — e-Doctor Portal (Laravel Edition · IMS566)

Semua fail v2 (PHP biasa) telah ditukar kepada struktur **Laravel (MVC + Blade + Eloquent + Migrations + Seeder + CSRF + Validation + Pagination + DomPDF Ready)**.

## Cara Pasang (Salin & Tampal ke Projek Laravel Kau)

1. **Ekstrak** isi ZIP ini dan salin folder `app`, `database`, `public`, `resources`, dan `routes` terus masuk ke dalam:
   `C:\laragon\www\uitm-edoctor-laravel\`
   *(Pilih **Replace the files in the destination** bila Windows tanya untuk ganti `routes/web.php`, `app/Models/User.php`, `database/migrations/0001_01_01_000000_create_users_table.php`, dan `database/seeders/DatabaseSeeder.php`.)*

2. **Masukkan 10 gambar** projek (jika ada) ke dalam:
   `C:\laragon\www\uitm-edoctor-laravel\public\images\`

3. **Sediakan database kosong** di HeidiSQL:
   - Hidupkan **Start All** di Laragon (Apache + MySQL).
   - Cipta database baru bernama `uitm_edoctor_laravel_db` (`utf8mb4_unicode_ci`).
   - Kemas kini fail `.env` dalam folder `uitm-edoctor-laravel`:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=uitm_edoctor_laravel_db
     DB_USERNAME=root
     DB_PASSWORD=
     ```

4. **Jalankan Migrate & Seed dalam Terminal Laragon** (bukan PowerShell VS Code jika `php` belum masuk PATH):
   ```bash
   cd C:\laragon\www\uitm-edoctor-laravel
   php artisan migrate:fresh --seed
   ```
   *(Tidak perlu lagi `setup_demo_passwords.php` — semua 5 akaun demo terus siap dengan password `password123`!)*

5. **(Disyorkan untuk markah penuh Export PDF)** Pasang pakej **DomPDF**:
   ```bash
   composer require barryvdh/laravel-dompdf
   ```

6. **Jalankan server & uji di Google Chrome**:
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000`

## Akaun Demo (Password: `password123`)
- Student 1: `2024889123` (Luqman Bin Omar)
- Student 2: `2024112233` (Nur Aisyah Binti Rahman)
- Medical Doctor: `DR1001` (Dr. Aina Sofea)
- Stress Consultant: `CS2001` (En. Amirul Hakim)
- Quit Smoking & Vape Consultant: `QS3001` (Pn. Farah Nadia)

## Push ke GitHub (Lepas Dah Uji Elok)
```bash
git init
git add .
git commit -m "Complete Laravel migration for Pusat Kesihatan UiTM e-Doctor"
git branch -M main
git remote add origin https://github.com/luqmanomar99/uitm-edoctor-ims566.git
git push -u origin main
# (Nota: jika repo GitHub masih ada fail v2 lama, guna `git push -u origin main --force` hanya jika pasti mahu gantikan semua kod lama.)
```
