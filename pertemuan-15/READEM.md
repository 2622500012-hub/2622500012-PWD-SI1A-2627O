# PWD – Pertemuan 14 (UPDATE II) 
 
## Identitas Pengembangan 
 - Mata kuliah: Pemrograman Web Dasar - Pertemuan: 14 - Topik: CRUD – UPDATE II: Validasi dan Penyimpanan Perubahan Data - Direktori pengembangan: `pertemuan-14/` - Baseline: Kode final P13 
 
## Ruang Lingkup P14 
 
Pengembangan P14 melanjutkan aplikasi P13 dengan menambahkan proses validasi dan penyimpanan 
perubahan data melalui operasi UPDATE pada tabel `tbl_kontak_nim`. 
 
Ruang lingkup pengembangan meliputi: 
 
1. Pemrosesan formulir edit menggunakan metode POST. 
2. Validasi primary key dan data masukan di sisi peladen. 
3. Normalisasi masukan sebelum penyimpanan. 
4. Penyimpanan perubahan menggunakan MySQLi Prepared Statement. 
5. Penerapan PRG dan flash message berbasis session. 
6. Pemertahanan nilai masukan ketika validasi atau UPDATE tidak berhasil. 
7. Pengujian UPDATE dan verifikasi hasil melalui READ. 
8. Dokumentasi dan pengelolaan perkembangan kode menggunakan Git/GitHub. 
 
Operasi CREATE dan READ dari P13 tetap dipertahankan. Operasi DELETE tidak termasuk dalam pembahasan 
P14. 
 
## Catatan Tahapan Pengembangan 
 
**Tahap A – Pendahuluan** 
 - Posisi P14: Melanjutkan proses UPDATE dari pemilihan data dan formulir edit pada P13. - Fokus pengembangan: Validasi dan penyimpanan perubahan data. - Status: Ruang lingkup pengembangan telah dipahami. - Perubahan kode: Belum dilakukan pada tahap ini. 

 Identitas
Mata Kuliah: Pemrograman Web Dasar
Pertemuan: 14
Nama: Stella Lindi Adeviani
NIM: 2622500012
Program Studi: Sistem Informasi
Kelas: SI1A
Tahun Akademik: 2026/2027
Tujuan
Mengembangkan aplikasi P13 dengan menambahkan fitur UPDATE untuk mengubah data kontak yang sudah tersimpan di database.
Pengembangan
Fitur yang diterapkan:
Formulir edit menggunakan metode POST.
Validasi dan normalisasi data.
Pemeriksaan ID data.
Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
Penggunaan session dan pola PRG.
Mempertahankan nilai formulir ketika terjadi kesalahan.
Memisahkan formulir tambah dan edit.
Memeriksa hasil perubahan melalui READ.
Database
Nama database: db_pwd_2622500012
Nama tabel: tbl_kontak_2622500012
Primary key: id
 Pengujian
Fitur edit data: [Berhasil]
Validasi data: [Berhasil]
Penyimpanan UPDATE: [Berhasil]
Pesan status: [Berhasil]
Hasil perubahan tampil pada READ: [Ya]
Kesimpulan
Pada P14, aplikasi P13 dikembangkan dengan menambahkan fitur UPDATE untuk mengubah data kontak. Fitur CREATE dan READ tetap dipertahankan, sedangkan DELETE belum dibahas.
 File Database
Hasil ekspor database disimpan dengan nama db_pwd_2622500012.sql.

