# Use Case Diagram — SILOGIN (Sistem Informasi Logistik SPPG)

## Actor & Role

| Actor | Role di Sistem | Deskripsi |
|-------|---------------|-----------|
| **Pimpinan** | Kepala SPPG | Monitoring & approval rencana, kelola user |
| **Akuntansi** | Staff Akuntansi | Perencanaan, data master, monitoring |
| **Logistik** | Admin Logistik | Operasional lapangan: penerimaan & penggunaan |

---

## 1. Use Case Pimpinan

```
@startuml
left to right direction
actor "Pimpinan" as pimpinan

rectangle "Sistem SILOGIN" {
  usecase "Login" as UC1
  usecase "Lihat Dashboard\nPimpinan" as UC2
  usecase "Review & Approve\nRencana" as UC3
  usecase "Lihat Detail\nRencana" as UC4
  usecase "Kirim Catatan\nRevisi" as UC5
  usecase "Lihat Laporan\nJejak" as UC6
  usecase "Kelola User" as UC7
  usecase "Buat User" as UC8
  usecase "Edit User" as UC9
  usecase "Nonaktifkan\nUser" as UC10
  usecase "Export Laporan" as UC11
  usecase "Export PDF" as UC12
  usecase "Export Excel" as UC13
}

pimpinan --> UC1
pimpinan --> UC2
pimpinan --> UC3
pimpinan --> UC6
pimpinan --> UC7
pimpinan --> UC11

UC3 --> UC4 : include
UC3 --> UC5 : extend
UC7 --> UC8 : include
UC7 --> UC9 : include
UC7 --> UC10 : include
UC11 --> UC12 : extend
UC11 --> UC13 : extend
@enduml
```

### Spesifikasi Use Case Pimpinan

| ID | Use Case | Actor | Deskripsi | Include | Extend |
|----|----------|-------|-----------|---------|--------|
| UC1 | Login | Pimpinan | Autentikasi ke sistem | - | - |
| UC2 | Lihat Dashboard Pimpinan | Pimpinan | Melihat ringkasan operasional: rencana butuh review, penggunaan hari ini, stok menipis, grafik | - | - |
| UC3 | Review & Approve Rencana | Pimpinan | Menyetujui atau menolak rencana yang diajukan akuntansi | UC4 | UC5 |
| UC4 | Lihat Detail Rencana | Pimpinan | Melihat isi lengkap rencana (bahan, jumlah, harga, supplier) | - | - |
| UC5 | Kirim Catatan Revisi | Pimpinan | Memberikan catatan jika rencana perlu direvisi | - | - |
| UC6 | Lihat Laporan Jejak | Pimpinan | Melihat riwayat pergerakan bahan dari rencana hingga penggunaan | - | - |
| UC7 | Kelola User | Pimpinan | Mengelola akun pengguna sistem | UC8, UC9 | UC10 |
| UC8 | Buat User | Pimpinan | Menambahkan user baru | - | - |
| UC9 | Edit User | Pimpinan | Mengubah data user | - | - |
| UC10 | Nonaktifkan User | Pimpinan | Menonaktifkan akun user (tidak dihapus) | - | - |
| UC11 | Export Laporan | Pimpinan | Mengexport laporan jejak | - | UC12, UC13 |
| UC12 | Export PDF | Pimpinan | Export ke format PDF | - | - |
| UC13 | Export Excel | Pimpinan | Export ke format Excel | - | - |

---

## 2. Use Case Akuntansi

```
@startuml
left to right direction
actor "Akuntansi" as akuntansi

rectangle "Sistem SILOGIN" {
  usecase "Login" as UC1
  usecase "Lihat Dashboard\nAkuntansi" as UC2
  usecase "Kelola Rencana" as UC3
  usecase "Buat Rencana" as UC4
  usecase "Edit Rencana" as UC5
  usecase "Hapus Rencana" as UC6
  usecase "Submit Rencana\nuntuk Approval" as UC7
  usecase "Lihat Penerimaan" as UC8
  usecase "Lihat Penggunaan" as UC9
  usecase "Kelola Master\nBahan" as UC10
  usecase "Tambah Bahan" as UC11
  usecase "Edit Bahan" as UC12
  usecase "Nonaktifkan\nBahan" as UC13
  usecase "Kelola Supplier" as UC14
  usecase "Tambah Supplier" as UC15
  usecase "Edit Supplier" as UC16
  usecase "Kelola Satuan" as UC17
  usecase "Lihat Laporan\nJejak" as UC18
  usecase "Export Laporan" as UC19
  usecase "Export PDF" as UC20
  usecase "Export Excel" as UC21
  usecase "Export Word" as UC22
}

akuntansi --> UC1
akuntansi --> UC2
akuntansi --> UC3
akuntansi --> UC8
akuntansi --> UC9
akuntansi --> UC10
akuntansi --> UC14
akuntansi --> UC17
akuntansi --> UC18
akuntansi --> UC19

UC3 --> UC4 : include
UC3 --> UC5 : include
UC3 --> UC6 : extend
UC3 --> UC7 : include
UC10 --> UC11 : include
UC10 --> UC12 : include
UC10 --> UC13 : extend
UC14 --> UC15 : include
UC14 --> UC16 : include
UC19 --> UC20 : extend
UC19 --> UC21 : extend
UC19 --> UC22 : extend
@enduml
```

### Spesifikasi Use Case Akuntansi

| ID | Use Case | Actor | Deskripsi | Include | Extend |
|----|----------|-------|-----------|---------|--------|
| UC1 | Login | Akuntansi | Autentikasi ke sistem | - | - |
| UC2 | Lihat Dashboard Akuntansi | Akuntansi | Melihat ringkasan rencana, penggunaan selesai, total pengeluaran | - | - |
| UC3 | Kelola Rencana | Akuntansi | Mengelola data rencana pembelian bahan | UC4, UC5, UC7 | UC6 |
| UC4 | Buat Rencana | Akuntansi | Membuat rencana baru dengan detail bahan, supplier, harga | - | - |
| UC5 | Edit Rencana | Akuntansi | Mengubah rencana yang masih draft | - | - |
| UC6 | Hapus Rencana | Akuntansi | Menghapus rencana (hanya status draft) | - | - |
| UC7 | Submit untuk Approval | Akuntansi | Mengirim rencana ke pimpinan untuk disetujui | - | - |
| UC8 | Lihat Penerimaan | Akuntansi | Melihat data penerimaan barang oleh logistik | - | - |
| UC9 | Lihat Penggunaan | Akuntansi | Melihat data penggunaan bahan oleh logistik | - | - |
| UC10 | Kelola Master Bahan | Akuntansi | Mengelola data master bahan baku | UC11, UC12 | UC13 |
| UC11 | Tambah Bahan | Akuntansi | Menambahkan bahan baru ke database | - | - |
| UC12 | Edit Bahan | Akuntansi | Mengubah data bahan (nama, satuan, kategori, dll) | - | - |
| UC13 | Nonaktifkan Bahan | Akuntansi | Menonaktifkan bahan (tidak dihapus, untuk histori) | - | - |
| UC14 | Kelola Supplier | Akuntansi | Mengelola data supplier/pemasok | UC15, UC16 | - |
| UC15 | Tambah Supplier | Akuntansi | Menambahkan supplier baru | - | - |
| UC16 | Edit Supplier | Akuntansi | Mengubah data supplier | - | - |
| UC17 | Kelola Satuan | Akuntansi | Mengelola data satuan bahan | - | - |
| UC18 | Lihat Laporan Jejak | Akuntansi | Melihat riwayat pergerakan bahan | - | - |
| UC19 | Export Laporan | Akuntansi | Mengexport laporan ke berbagai format | - | UC20, UC21, UC22 |
| UC20 | Export PDF | Akuntansi | Export ke format PDF | - | - |
| UC21 | Export Excel | Akuntansi | Export ke format Excel | - | - |
| UC22 | Export Word | Akuntansi | Export ke format Word | - | - |

---

## 3. Use Case Logistik

```
@startuml
left to right direction
actor "Logistik" as logistik

rectangle "Sistem SILOGIN" {
  usecase "Login" as UC1
  usecase "Lihat Dashboard\nLogistik" as UC2
  usecase "Pilih Rencana" as UC3
  usecase "Kelola\nPenerimaan" as UC4
  usecase "Buat Penerimaan\ndari Rencana" as UC5
  usecase "Upload Foto\nNota & Barang" as UC6
  usecase "Cek Penerimaan" as UC7
  usecase "Selesaikan\nPenerimaan" as UC8
  usecase "Kelola\nPenggunaan" as UC9
  usecase "Buat Penggunaan\ndari Awal" as UC10
  usecase "Clone Penggunaan\n(Antar Tahap)" as UC11
  usecase "Tandai Penggunaan\nSelesai" as UC12
  usecase "Lihat Laporan\nJejak" as UC13
  usecase "Export Laporan" as UC14
  usecase "Export PDF" as UC15
  usecase "Export Excel" as UC16
}

logistik --> UC1
logistik --> UC2
logistik --> UC3
logistik --> UC4
logistik --> UC9
logistik --> UC13
logistik --> UC14

UC4 --> UC5 : include
UC4 --> UC6 : include
UC4 --> UC7 : include
UC4 --> UC8 : include
UC9 --> UC10 : include
UC9 --> UC11 : include
UC9 --> UC12 : include
UC14 --> UC15 : extend
UC14 --> UC16 : extend
@enduml
```

### Spesifikasi Use Case Logistik

| ID | Use Case | Actor | Deskripsi | Include | Extend |
|----|----------|-------|-----------|---------|--------|
| UC1 | Login | Logistik | Autentikasi ke sistem | - | - |
| UC2 | Lihat Dashboard Logistik | Logistik | Melihat rencana siap, penerimaan & penggunaan hari ini | - | - |
| UC3 | Pilih Rencana | Logistik | Memilih rencana yang sudah disetujui untuk dibuat penerimaan | - | - |
| UC4 | Kelola Penerimaan | Logistik | Mengelola penerimaan barang dari supplier | UC5, UC6, UC7, UC8 | - |
| UC5 | Buat Penerimaan dari Rencana | Logistik | Mencatat penerimaan barang berdasarkan rencana yang dipilih | - | - |
| UC6 | Upload Foto | Logistik | Mengupload foto nota, barang baik, rusak, dan timbangan | - | - |
| UC7 | Cek Penerimaan | Logistik | Menandai penerimaan sudah dicek | - | - |
| UC8 | Selesaikan Penerimaan | Logistik | Menyelesaikan penerimaan (stok otomatis bertambah) | - | - |
| UC9 | Kelola Penggunaan | Logistik | Mengelola penggunaan bahan di dapur | UC10, UC11, UC12 | - |
| UC10 | Buat Penggunaan dari Awal | Logistik | Mencatat penggunaan bahan baru (tahap: racik/kitchen/pemorsian/operasional) | - | - |
| UC11 | Clone Penggunaan | Logistik | Menduplikasi penggunaan ke tahap berikutnya dengan inherit detail | - | - |
| UC12 | Tandai Selesai | Logistik | Menandai penggunaan sudah selesai (with time tracking) | - | - |
| UC13 | Lihat Laporan Jejak | Logistik | Melihat riwayat pergerakan bahan | - | - |
| UC14 | Export Laporan | Logistik | Mengexport laporan | - | UC15, UC16 |
| UC15 | Export PDF | Logistik | Export ke format PDF | - | - |
| UC16 | Export Excel | Logistik | Export ke format Excel | - | - |

---

## Relasi Include vs Extend

| Relasi | Makna | Contoh |
|--------|-------|--------|
| **<<include>>** | Wajib dilakukan sebagai bagian dari use case utama | "Review Rencana" **include** "Lihat Detail Rencana" — tidak mungkin review tanpa lihat detail |
| **<<extend>>** | Opsional, dilakukan hanya dalam kondisi tertentu | "Kelola User" **extend** "Nonaktifkan User" — hanya dilakukan jika user perlu dinonaktifkan |
