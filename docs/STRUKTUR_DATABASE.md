# Struktur dan relasi database

```mermaid
erDiagram
    users ||--o{ materis : "mengunggah"
    mata_pelajarans ||--o{ materis : "mengelompokkan"
    kategoris ||--o{ materis : "mengelompokkan"
    materis ||--o{ unduhans : "dicatat"
    users { bigint id PK
            string name
            string email
            string password
            string role }
    mata_pelajarans { bigint id PK
            string kode
            string nama
            string warna }
    kategoris { bigint id PK
            string nama }
    materis { bigint id PK
            bigint user_id FK
            bigint mata_pelajaran_id FK
            bigint kategori_id FK
            string judul
            string file_path
            int jumlah_unduhan }
    unduhans { bigint id PK
            bigint materi_id FK
            string ip }
```

| Tabel | Fungsi | Relasi |
|---|---|---|
| users | Akun admin dan guru (login) | 1 user → banyak materi |
| mata_pelajarans | Master mata pelajaran | 1 mapel → banyak materi |
| kategoris | Master jenis materi | 1 kategori → banyak materi |
| materis | Materi + file yang diunggah | belongsTo user, mapel, kategori |
| unduhans | Log setiap unduhan (untuk grafik) | belongsTo materi |
