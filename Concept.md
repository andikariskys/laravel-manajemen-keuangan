Baik. Dengan batasan yang Anda tetapkan—**website**, **multi-user tanpa admin**, **fokus hanya pencatatan**, dan **memiliki beberapa sumber keuangan**—maka fitur sebaiknya dipersempit ke **MVP (Minimum Viable Product)** yang stabil, aman, dan mudah digunakan.

Di bawah ini adalah **daftar fitur yang *harus ada*** (bukan nice-to-have), disesuaikan dengan kebutuhan tersebut.

---

## 1. Manajemen Akun Pengguna (Wajib)

Karena multi-user dan berbasis web, ini tidak bisa dihindari.

### 1.1 Autentikasi Pengguna

* Registrasi (email + password)
* Login / logout
* Hashing password (keamanan dasar)
* Setiap user **hanya dapat mengakses datanya sendiri**

> Tidak perlu role, admin, atau manajemen user lanjutan.

---

## 2. Manajemen Sumber Keuangan (Sangat Penting)

Ini adalah pengganti konsep “saldo global”.

### 2.1 Sumber Keuangan (Accounts)

Contoh:

* Rekening BCA
* Dompet Tunai
* E-Wallet (OVO, GoPay, dll.)

Field minimum:

* Nama sumber keuangan
* Tipe (bank / cash / e-wallet – opsional tapi membantu)
* Saldo awal

Fungsi:

* CRUD (Create, Read, Update, Delete)
* Set salah satu sebagai default

---

## 3. Pencatatan Transaksi (Inti Aplikasi)

### 3.1 Transaksi Pemasukan

Field minimum:

* Tanggal
* Jumlah
* Sumber keuangan
* Kategori pemasukan
* Catatan (opsional)

### 3.2 Transaksi Pengeluaran

Field minimum:

* Tanggal
* Jumlah
* Sumber keuangan
* Kategori pengeluaran
* Catatan (opsional)

> Secara teknis bisa satu tabel `transactions` dengan field `type = income | expense`.

---

## 4. Kategori Transaksi (Wajib tapi Sederhana)

### 4.1 Kategori Pengeluaran

Contoh default:

* Makan
* Transportasi
* Tagihan
* Hiburan

### 4.2 Kategori Pemasukan

Contoh:

* Gaji
* Usaha
* Bonus

Ketentuan:

* Kategori terpisah antara pemasukan dan pengeluaran
* User boleh menambah/mengedit kategori sendiri
* Kategori **bersifat per-user**, bukan global

---

## 5. Ringkasan Pencatatan (Minimal tapi Perlu)

Karena fokus hanya pencatatan, **tidak perlu analisis kompleks**, namun ringkasan dasar tetap dibutuhkan agar data “terbaca”.

### 5.1 Ringkasan Bulanan

* Total pemasukan bulan terpilih
* Total pengeluaran bulan terpilih
* Selisih (tidak perlu disebut “laba/rugi”)

### 5.2 Daftar Transaksi

* Urut berdasarkan tanggal
* Filter:

  * Bulan / tahun
  * Sumber keuangan
  * Jenis transaksi (pemasukan/pengeluaran)

---

## 6. Perhitungan Saldo (Otomatis & Transparan)

Karena ada banyak sumber keuangan, ini krusial.

* Saldo sumber keuangan =
  `saldo awal + total pemasukan – total pengeluaran`
* Saldo **tidak disimpan manual**, tapi dihitung dari transaksi
* Tampilkan:

  * Saldo per sumber keuangan
  * Total saldo seluruh sumber

---

## 7. Struktur Fitur MVP (Ringkas)

Jika dirangkum, **fitur wajib MVP Anda adalah**:

1. Autentikasi user (login & register)
2. CRUD sumber keuangan
3. CRUD kategori (income & expense)
4. CRUD transaksi
5. Ringkasan bulanan sederhana
6. Filter transaksi
7. Perhitungan saldo otomatis

Tanpa:

* Budgeting
* Reminder
* Grafik kompleks
* Ekspor data
* Admin panel

---

## 8. Saran Teknis Awal (Singkat)

Agar tidak melebar:

* Gunakan **1 tabel transaksi**
* Semua data **selalu memiliki `user_id`**
* Jangan simpan saldo akhir, hitung saat query
* Pisahkan:

  * `accounts`
  * `categories`
  * `transactions`
  * `users`

Jika Anda ingin, langkah berikutnya saya bisa bantu:

* Menyusun **skema database sederhana**
* Membuat **user flow halaman per halaman**
* Menentukan **endpoint API inti** untuk MVP

Tinggal beri tahu bagian mana yang ingin didalami.
