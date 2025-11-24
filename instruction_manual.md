🚀 DEVELOPMENT COMMANDS
=======================

PROJECT SERVE
-------------
php artisan project:serve                    # Default dengan animasi
php artisan project:serve --port=3000        # Dengan port custom
php artisan project:serve --no-npm           # Tanpa NPM
php artisan project:serve --simple           # Mode sederhana

PROJECT SETUP
-------------
php artisan project:setup                    # Default dengan animasi keren
php artisan project:setup --simple           # Mode sederhana
php artisan project:setup --no-npm --fresh   # Skip NPM dan fresh database
php artisan project:setup --no-npm           # Hanya composer dan database

👥 USER MANAGEMENT COMMANDS
===========================

USER CREATE
-----------
php artisan user:create                      # Mode interaktif normal
php artisan user:create --quick --name="John Doe" --role=admin  # Mode cepat
php artisan user:create --name="Budi Santoso" # Dengan nama spesifik

USER DELETE
-----------
php artisan user:delete --role=admin         # Berdasarkan role
php artisan user:delete --search="john"      # Berdasarkan pencarian
php artisan user:delete --id=123 --force     # Langsung dengan ID + force
php artisan user:delete --limit=100 --role=guru # Custom limit

USER INSPECT
------------
php artisan user:inspect --id=1              # Search by ID detail lengkap
php artisan user:inspect --email=admin@domain.com # Search by email
php artisan user:inspect --search="john" --role=admin --limit=20 # Filter search
php artisan user:inspect --role=guru --limit=50 # List user role tertentu
php artisan user:inspect --export=json --role=admin # Export ke JSON
php artisan user:inspect --export=csv --limit=1000 # Export ke CSV

💾 BACKUP COMMANDS
==================

BACKUP ALL DATA
---------------
php artisan backup:all excel                 # Backup Excel saja
php artisan backup:all pdf                   # Backup PDF saja
php artisan backup:all both                  # Backup kedua format
php artisan backup:all excel --compress      # Dengan kompresi ZIP
php artisan backup:all both --path=mybackup/ --filename=report # Custom path
php artisan backup:all excel --chunk-size=5000 # Chunk size untuk data besar

🎯 QUICK REFERENCE BY CATEGORY
==============================

DEVELOPMENT:
  project:serve    - Jalankan development server
  project:setup    - Setup project otomatis

USER MANAGEMENT:
  user:create      - Buat user baru
  user:delete      - Hapus user
  user:inspect     - Cek & cari user

DATA MANAGEMENT:
  backup:all       - Backup data ke Excel/PDF

✨ Semua commands memiliki fitur animasi profesional,
   error handling yang elegant, dan berbagai options
   untuk flexibility! 🚀

MAKE MODULE COMMAND
==================

php artisan make:module {name} --level=basic
php artisan make:module {name} --level=advanced
php artisan make:module {name} --level=premium

DELETE MODULE COMMAND
==================
# Dry run - lihat apa yang akan dihapus
php artisan delete:module Product --dry-run

# Skip migration
php artisan delete:module Product --keep-migration

# Force delete tanpa konfirmasi
php artisan delete:module Product --force

# Hapus dengan konfirmasi
php artisan delete:module Product

# Lihat dulu apa yang akan dihapus
php artisan delete:module Product --dry-run

# Hapus tanpa konfirmasi, keep migration
php artisan delete:module Product --force --keep-migration

DOCTOR CHECT UP
==================

# Cek saja
php artisan project:doctor

# Cek dan auto-fix
php artisan project:doctor --fix

# Detail verbose
php artisan project:doctor --verbose

# Skip database check
php artisan project:doctor --skip-db