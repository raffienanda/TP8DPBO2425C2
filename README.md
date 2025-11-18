#TP8DPBO2425C2

#Sistem Manajemen Dosen dan Mata Kuliah (PHP-MVC)



Proyek ini adalah implementasi sederhana dari **Sistem Manajemen Dosen dan Mata Kuliah** yang dibangun dengan arsitektur **Model-View-Controller (MVC)** menggunakan PHP Native dan MySQLi.



-----



## 1\. Tema Website



Sistem ini dirancang untuk mengelola data akademik dasar, yaitu:



  * Mencatat dan mengelola **Daftar Dosen (Lecturers)**.

  * Mencatat dan mengelola **Daftar Mata Kuliah (Courses)**.

  * Mencatat hubungan **Dosen-Mata Kuliah**, menunjukkan mata kuliah yang diajarkan oleh masing-masing dosen.



Aplikasi ini menggunakan framework **Bootstrap 5** untuk tata letak dan gaya antarmuka.



-----



## 2\. Struktur Database



Database yang digunakan adalah **`tp_mvc25`**. Database ini terdiri dari 3 tabel utama:



| Tabel | Deskripsi | Kunci Utama | Kunci Asing (Foreign Key) |

| :--- | :--- | :--- | :--- |

| `lecturers` | Data Dosen (ID, Nama, NIDN, Kontak, Tanggal Bergabung) | `id` | - |

| `courses` | Data Mata Kuliah (ID, Nama, Kode Unik, SKS) | `id` | - |

| `lecturer_courses` | Menghubungkan Dosen dan Mata Kuliah (Relasi Many-to-Many) | `(lecturer_id, course_id)` | `lecturer_id` (ke `lecturers.id`), `course_id` (ke `courses.id`) |



> File **`tpmvc25.sql`** berisi skema lengkap pembuatan tabel.



-----



## 3\. Struktur & Alur Program (CRUD)



### A. Arsitektur



Aplikasi dibangun menggunakan pola **Model-View-Controller (MVC)** sederhana:



  * **`index.php`**: Berfungsi sebagai **Router** utama. Menerima parameter `?route=controller/action` untuk menentukan controller dan method yang akan dijalankan.

  * **`controllers/`**: Berisi kelas **Controller** (`LecturerController.php`, `CourseController.php`) yang mengatur alur aplikasi dan memproses permintaan pengguna.

  * **`models/`**: Berisi kelas **Model** (`LecturerModel.php`, `CourseModel.php`) yang bertanggung jawab untuk logika bisnis dan interaksi dengan database.

  * **`views/`**: Berisi **View** (tampilan HTML) yang dimuat oleh Controller untuk ditampilkan ke pengguna.

  * **`controllers/Database.php`**: Mengelola koneksi ke database.



### B. Implementasi CRUD



Setiap entitas (`lecturers` dan `courses`) memiliki implementasi **CRUD (Create, Read, Update, Delete)** yang lengkap melalui Controller dan Model yang sesuai.



### C. Koneksi Database & Pencegahan Keamanan



  * **Koneksi Database**: Menggunakan ekstensi **MySQLi** untuk terhubung ke database.

  * **Pencegahan SQL Injection**: Pada operasi **CREATE, UPDATE, dan DELETE** di dalam Model, input dari pengguna dibersihkan menggunakan fungsi **`$this->conn->real_escape_string()`** untuk mencegah serangan SQL Injection.

    > *Catatan: Proyek ini menggunakan MySQLi dengan `real_escape_string()` untuk keamanan, berbeda dari referensi alur yang menyebutkan PDO Prepared Statement.*

  * **Operasi Kompleks**: Operasi Read (seperti `getAllCourses`) menyertakan `LEFT JOIN` dan `GROUP_CONCAT` untuk menampilkan nama dosen yang terkait dengan setiap mata kuliah.



### D. Pencegahan Duplikasi Data (PRG Pattern)



Untuk menghindari duplikasi data saat pengguna me-refresh halaman setelah mengirim formulir, semua operasi yang mengubah data (`store`, `update`, `delete`) diimplementasikan menggunakan pola **Post-Redirect-Get (PRG)**. Setelah operasi berhasil, Controller akan melakukan pengalihan (`header("Location: ...")`) kembali ke halaman daftar.



-----



## 4\. Dokumentasi



### Kebutuhan Sistem



  * Web Server (Apache/Nginx)

  * PHP (versi yang mendukung MySQLi, disarankan PHP 7.x atau lebih baru)

  * MySQL/MariaDB



### Langkah Instalasi



1.  **Siapkan Database**: Buat database baru di MySQL dengan nama **`tp_mvc25`**.

2.  **Impor Skema**: Impor file **`tpmvc25.sql`** ke database yang baru dibuat.

3.  **Konfigurasi Koneksi**: Edit file **`controllers/Database.php`** dan sesuaikan detail koneksi (host, username, password) jika berbeda dari konfigurasi default (`localhost`, `root`, `""`).



<!-- end list -->



```php

// controllers/Database.php

private $host = "localhost";

private $username = "root";

private $password = ""; // Sesuaikan dengan password database Anda

private $db_name = "tp_mvc25";

```



4.  **Akses Aplikasi**: Buka aplikasi melalui browser Anda (misalnya `http://localhost/nama_folder_proyek/index.php`).

