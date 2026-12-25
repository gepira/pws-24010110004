# WEBSERVICE API

## Identitas Mahasiswa

- Nama: Ghefira Awalika Romadhona
- NIM: 24010110004

## A. Perhitungan Nomor Provinsi

Nomor akhir NIM: 04

Rumus:

(04 mod 38) + 1 = 5

Berdasarkan hasil perhitungan tersebut, diperoleh nomor provinsi 5, yaitu Provinsi Jambi dengan kode provinsi 15.

## B. Daftar Endpoint City

1. GET `/api/cities` – Menampilkan seluruh data City.
2. POST `/api/cities` – Menambahkan data City.
3. GET `/api/cities/{id}` – Menampilkan detail City.
4. PUT `/api/cities/{id}` – Mengubah data City.
5. PATCH `/api/cities/{id}` – Mengubah data City.
6. DELETE `/api/cities/{id}` – Menghapus data City.
7. GET `/api/provinces/{province}/cities` – Menampilkan City berdasarkan Province.
8. POST `/api/cities/{id}/restore` – Mengembalikan data City yang telah dihapus.

## C. Daftar Endpoint District

1. GET `/api/districts` – Menampilkan seluruh data District.
2. POST `/api/districts` – Menambahkan data District.
3. GET `/api/districts/{id}` – Menampilkan detail District.
4. PUT `/api/districts/{id}` – Mengubah data District.
5. PATCH `/api/districts/{id}` – Mengubah data District.
6. DELETE `/api/districts/{id}` – Menghapus data District.
7. GET `/api/cities/{city}/districts` – Menampilkan District berdasarkan City.
8. POST `/api/districts/{id}/restore` – Mengembalikan data District yang telah dihapus.

## D. Daftar Endpoint Province

1. GET `/api/provinces` – Menampilkan seluruh data Province.
2. POST `/api/provinces` – Menambahkan data Province.
3. GET `/api/provinces/{id}` – Menampilkan detail Province.
4. PUT `/api/provinces/{id}` – Mengubah data Province.
5. PATCH `/api/provinces/{id}` – Mengubah data Province.
6. DELETE `/api/provinces/{id}` – Menghapus data Province.

## E. Autentikasi JWT

Pada tugas ini digunakan autentikasi JWT (JSON Web Token) untuk mengamankan API. Pengguna harus melakukan login untuk mendapatkan token sebelum mengakses endpoint yang dilindungi.

Daftar endpoint autentikasi:

1. POST `/api/auth/login` – Login dan mendapatkan token.
2. GET `/api/auth/me` – Melihat informasi pengguna yang sedang login.
3. POST `/api/auth/refresh` – Memperbarui token.
4. POST `/api/auth/logout` – Logout.

Setiap request ke endpoint yang dilindungi harus menyertakan token melalui Authorization dengan tipe Bearer Token.

Contoh login:

**POST** `/api/auth/login`

```json
{
    "email": "admin@example.com",
    "password": "admin123"
}
```

## F. Hak Akses Pengguna

Terdapat tiga jenis role pengguna, yaitu Admin, Operator, dan User.

| Hak Akses | Admin | Operator | User |
|---|:---:|:---:|:---:|
| Melihat Province | ✓ | ✓ | ✓ |
| Melihat City | ✓ | ✓ | ✓ |
| Melihat District | ✓ | ✓ | ✓ |
| Mengelola Province | ✓ | ✗ | ✗ |
| Mengelola City | ✓ | ✓ | ✗ |
| Mengelola District | ✓ | ✓ | ✗ |
| Restore City | ✓ | ✗ | ✗ |
| Restore District | ✓ | ✗ | ✗ |

Seluruh endpoint GET memerlukan autentikasi. Pengguna tanpa token tidak dapat mengakses endpoint yang dilindungi.

## G. Akun Pengguna

Akun berikut digunakan untuk pengujian autentikasi dan hak akses.

| Role | Email | Password |
|---|---|---|
| Admin | admin@example.com | admin123 |
| Operator | operator@example.com | operator123 |
| User | user@example.com | user123 |

## H. Fitur Restore Data

Fitur restore digunakan untuk mengembalikan data City dan District yang sebelumnya dihapus menggunakan Soft Deletes.

Ketentuan restore:

1. Hanya