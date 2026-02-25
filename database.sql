CREATE TABLE admin (
  admin_id int PRIMARY KEY AUTO_INCREMENT,
  username varchar(50) UNIQUE NOT NULL,
  password varchar(255) NOT NULL,
  created_at timestamp DEFAULT (CURRENT_TIMESTAMP)
);

CREATE TABLE member (
  member_id int PRIMARY KEY AUTO_INCREMENT,
  no_member varchar(20) UNIQUE NOT NULL,
  nama varchar(100) NOT NULL,
  jenis_kelamin varchar(20) NOT NULL,
  email varchar(100) UNIQUE NOT NULL,
  phone varchar(20),
  alamat text,
  tgl_daftar date NOT NULL DEFAULT (CURRENT_DATE()),
  status enum('active','suspended','inactive') DEFAULT 'active',
  created_at timestamp DEFAULT (CURRENT_TIMESTAMP)
);

CREATE TABLE paket_membership (
  paket_id int PRIMARY KEY AUTO_INCREMENT,
  member_id int DEFAULT NULL,
  nama_paket varchar(50) NOT NULL,
  tipe enum('bulanan','tahunan') NOT NULL,
  harga decimal(10,2) NOT NULL,
  durasi_bulan int NOT NULL,
  deskripsi text,
  is_active boolean DEFAULT true
);

CREATE TABLE pembayaran (
  bayar_id int PRIMARY KEY AUTO_INCREMENT,
  member_id int NOT NULL,
  paket_id int NOT NULL,
  tgl_bayar date NOT NULL DEFAULT (CURRENT_DATE()),
  jatuh_tempo date NOT NULL,
  jumlah_bayar decimal(10,2) NOT NULL,
  metode enum('cash','transfer','kartu','ewallet') NOT NULL,
  status enum('pending','paid','overdue') DEFAULT 'pending',
  denda decimal(10,2) DEFAULT 0,
  created_at timestamp DEFAULT (CURRENT_TIMESTAMP)
);

CREATE TABLE aktivitas_member (
  aktivitas_id int PRIMARY KEY AUTO_INCREMENT,
  member_id int,
  tgl_checkin date NOT NULL DEFAULT (CURRENT_DATE()),
  tgl_checkout date,
  jam_masuk time,
  jam_keluar time,
  durasi_menit int DEFAULT 0,
  note varchar(255),
  created_at timestamp DEFAULT (CURRENT_TIMESTAMP)
);

CREATE TABLE laporan_pemasukan (
  laporan_id int PRIMARY KEY AUTO_INCREMENT,
  bulan_tahun varchar(7) UNIQUE NOT NULL,
  total_pembayaran decimal(12,2) DEFAULT 0,
  total_denda decimal(12,2) DEFAULT 0,
  total_pemasukan decimal(12,2) DEFAULT 0,
  jml_member_aktif int DEFAULT 0,
  jml_transaksi int DEFAULT 0,
  periode_mulai date,
  periode_akhir date,
  dibuat_oleh int,
  created_at timestamp DEFAULT (CURRENT_TIMESTAMP)
);

ALTER TABLE admin COMMENT = 'Tabel autentikasi admin';

ALTER TABLE member COMMENT = 'Data pendaftaran member gym';

ALTER TABLE paket_membership COMMENT = 'Jenis-jenis paket membership';

ALTER TABLE pembayaran COMMENT = 'Riwayat transaksi pembayaran';

ALTER TABLE aktivitas_member COMMENT = 'Lacak kehadiran & aktivitas harian member';

ALTER TABLE laporan_pemasukan COMMENT = 'Laporan bulanan pemasukan & statistik';

ALTER TABLE pembayaran ADD FOREIGN KEY (member_id) REFERENCES member (member_id);

ALTER TABLE pembayaran ADD FOREIGN KEY (paket_id) REFERENCES paket_membership (paket_id);

ALTER TABLE paket_membership ADD FOREIGN KEY (member_id) REFERENCES member (member_id);

ALTER TABLE aktivitas_member ADD FOREIGN KEY (member_id) REFERENCES member (member_id);

ALTER TABLE laporan_pemasukan ADD FOREIGN KEY (dibuat_oleh) REFERENCES admin (admin_id);
