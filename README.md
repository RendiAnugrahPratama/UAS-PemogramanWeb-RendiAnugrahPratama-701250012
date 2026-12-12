# UAS Pemrograman Web 2 - Sistem Pengelolaan Parkir Mobil

## Identitas
- **Nama:** Rendi Anugrah Pratama
- **NIM:** 701250012
- **Mata Kuliah:** Pemrograman Web 2
- **Semester:** III
- **Kampus:** UIN Sulthan Thaha Saifuddin Jambi

## Deskripsi
Aplikasi web berbasis PHP (OOP) untuk mengelola parkir mobil. Pengguna dapat
mendaftarkan mobil yang masuk, melihat daftar mobil yang sedang parkir, dan
memproses mobil keluar beserta perhitungan biaya parkir.

## Fitur
- Input plat nomor dan jenis mobil (Mobil Kecil, SUV, Truk)
- Pengecekan kapasitas parkir (maksimal 5 mobil)
- Validasi plat kosong, plat ganda, dan jenis mobil tidak valid
- Perhitungan biaya parkir otomatis berdasarkan jenis mobil dan durasi
- Struk parkir saat mobil keluar
- Tabel daftar mobil yang sedang parkir

## Tarif
| Jenis Mobil | Tarif per Jam |
|-------------|---------------|
| Mobil Kecil | Rp 3.000 |
| SUV         | Rp 5.000 |
| Truk        | Rp 8.000 |

Durasi dibulatkan ke atas, minimal 1 jam.

## Penerapan Konsep
- **OOP:** 3 class (`Kendaraan`, `Tarif`, `Parkir`) dengan object, property,
  method, dan enkapsulasi (property `private` + getter)
- **Logika:** `if` dan `switch-case` untuk validasi dan penentuan tarif
- **Perulangan:** `foreach` untuk pencarian dan penampilan daftar kendaraan
- **Styling:** Bootstrap 5

## Struktur File
- `classes.php` : class Kendaraan, Tarif, dan Parkir
- `index.php`   : form input, proses, dan tampilan output

## Cara Menjalankan
1. Install XAMPP, lalu Start **Apache**.
2. Letakkan folder project di `htdocs`.
3. Buka browser: `http://localhost/NAMA-FOLDER-PROJECT`

## Teknologi
PHP, Bootstrap 5, Git, GitHub