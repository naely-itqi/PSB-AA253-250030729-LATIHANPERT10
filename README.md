

---

## 1. Tabel Matriks Hasil Pengujian API (8 Skenario Sukses & Gagal)

Sesuai dengan instruksi poin 2 dan 4 pada slide latihan, berikut adalah pencatatan matriks status kode dan isi respons JSON:

| No | Skenario Pengujian | Hasil Diharapkan (Status & JSON) | Hasil Aktual (Status & JSON) | Keterangan |
|---|---|---|---|---|
| 1 | GET semua data buku dengan API Key valid | `200 OK`<br>Daftar array data novel roman lengkap | `200 OK`<br>Daftar array data novel roman lengkap | **Lolos / Berhasil** |
| 2 | POST login dengan username & password benar | `200 OK`<br>`{"token": "..."}` | `200 OK`<br>`{"token": "6b18cacd3db5..."}` | **Lolos / Berhasil** |
| 3 | POST tambah buku dengan Bearer Token valid | `201 Created`<br>`{"id": 7, "pesan": "Data buku dibuat"}` | `201 Created`<br>`{"id": 7, "pesan": "Data buku dibuat"}` | **Lolos / Berhasil** |
| 4 | PUT ubah data buku ID 7 dengan token valid | `200 OK`<br>`{"pesan": "Data buku diubah"}` | `200 OK`<br>`{"pesan": "Data buku diubah"}` | **Lolos / Berhasil** |
| 5 | GET semua data buku dengan API Key salah / tanpa key | `401 Unauthorized`<br>`{"error": "API key tidak valid"}` | `401 Unauthorized`<br>`{"error": "API key tidak valid"}` | **Lolos / Berhasil** |
| 6 | POST login dengan folder URL salah (`pert 9-10`) | `404 Not Found`<br>Halaman HTML internal Apache | `404 Not Found`<br>Halaman HTML internal Apache | **Lolos / Berhasil** |
| 7 | POST tambah buku salah ketik token (salah 1 huruf) | `401 Unauthorized`<br>`{"error": "Token tidak valid..."}` | `401 Unauthorized`<br>`{"error": "Token tidak valid..."}` | **Lolos / Berhasil** |
| 8 | DELETE hapus data buku dengan ID tidak terdaftar (999) | `404 Not Found`<br>`{"error": "Data buku tidak ditemukan"}` | `404 Not Found`<br>`{"error": "Data buku tidak ditemukan"}` | **Lolos / Berhasil** |

---

## 2. Dokumentasi Bukti Eksekusi 3 Skenario Utama via cURL (Slide Poin 3)

Berikut adalah tangkapan log baris perintah beserta data kembalian (*response body*) asli dari server Apache/XAMPP saat pengujian dilakukan di Command Prompt laptop:

### Skenario A: GET Buku dengan API Key Valid (Sukses)
* **Perintah cURL:**
  ```bash
  curl -i -X GET "http://localhost/AA253/pert%209%2C10/api/buku.php" -H "X-API-KEY: abc123"
  ```
* **Hasil Tangkapan Respon:** `HTTP/1.1 200 OK`
  ```json
  [
    {"id":1,"judul":"Laskar Pelangi","penulis":"Andrea Hirata","tahun":2005},
    {"id":2,"judul":"Bumi Manusia","penulis":"Pramoedya Ananta Toer","tahun":1980},
    {"id":3,"judul":"Laut Bercerita","penulis":"Leila S. Chudori","tahun":2017},
    {"id":4,"judul":"Negeri 5 Menara","penulis":"Ahmad Fuadi","tahun":2009},
    {"id":6,"judul":"Dilan 1990","penulis":"Pidi Baiq","tahun":2014},
    {"id":7,"judul":"Perahu Kertas","penulis":"Dee Lestari","tahun":2009}
  ]
  ```

### Skenario B: POST Login Admin Mendapatkan Token (Sukses)
* **Perintah cURL:**
  ```bash
  curl -i -X POST "http://localhost/AA253/pert%209%2C10/api/login.php" -H "Content-Type: application/json" -d "{\"username\":\"admin\",\"password\":\"password\"}"
  ```
* **Hasil Tangkapan Respon:** `HTTP/1.1 200 OK`
  ```json
  {"token":"6b18cacd3db5153febd795776139868679e57f102fa84a29b82730e290981af7"}
  ```

### Skenario C: POST Tambah Buku dengan Bearer Token Valid (Sukses)
* **Perintah cURL:**
  ```bash
  curl -i -X POST "http://localhost/AA253/pert%209%2C10/api/buku.php" -H "Content-Type: application/json" -H "Authorization: Bearer 6b18cacd3db5153febd795776139868679e57f102fa84a29b82730e290981af7" -d "{\"judul\":\"Perahu Kertas\",\"penulis\":\"Dee Lestari\",\"tahun\":2009}"
  ```
* **Hasil Tangkapan Respon:** `HTTP/1.1 201 Created`
  ```json
  {"id":7,"pesan":"Data buku dibuat"}
  ```
