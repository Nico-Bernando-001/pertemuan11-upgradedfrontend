-- ======================================================
-- DATABASE : student_portal
-- Portal Mahasiswa Sederhana (Pertemuan 11)
-- ======================================================
-- Cara pakai:
--   phpMyAdmin : tab Import -> pilih file ini -> Go
--   Terminal   : mysql -u root < database/student_portal.sql
--
-- Semua mahasiswa contoh memakai password: password123
-- (disimpan sebagai hash bcrypt via password_hash)
-- ======================================================

CREATE DATABASE IF NOT EXISTS student_portal
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE student_portal;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS mahasiswa;
DROP TABLE IF EXISTS program_studi;
SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------
-- TABEL program_studi
-- kd_prodi = 2 digit, dipakai sebagai awal NIM
-- ------------------------------------------------------
CREATE TABLE program_studi (
  id_prodi   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  kd_prodi   CHAR(2)      NOT NULL,
  nama_prodi VARCHAR(100) NOT NULL,
  PRIMARY KEY (id_prodi),
  UNIQUE KEY uq_kd_prodi (kd_prodi),
  UNIQUE KEY uq_nama_prodi (nama_prodi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------
-- TABEL mahasiswa
-- NIM = kd_prodi + angkatan + nomor urut 3 digit
--       contoh: 11 + 2024 + 001 = 112024001
-- ------------------------------------------------------
CREATE TABLE mahasiswa (
  id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nim      VARCHAR(20)  NOT NULL,
  nama     VARCHAR(100) NOT NULL,
  email    VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  id_prodi INT UNSIGNED NOT NULL,
  created_at TIMESTAMP  NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_nim (nim),
  UNIQUE KEY uq_email (email),
  KEY idx_mahasiswa_prodi (id_prodi),
  CONSTRAINT fk_mahasiswa_prodi
    FOREIGN KEY (id_prodi) REFERENCES program_studi (id_prodi)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------
-- DATA program_studi
-- ------------------------------------------------------
INSERT INTO program_studi (id_prodi, kd_prodi, nama_prodi) VALUES
  (1, '11', 'Teknik Informatika'),
  (2, '12', 'Sistem Informasi'),
  (3, '13', 'Teknik Elektro'),
  (4, '21', 'Manajemen'),
  (5, '22', 'Akuntansi'),
  (6, '31', 'Desain Komunikasi Visual'),
  (7, '41', 'Ilmu Hukum'),
  (8, '42', 'Psikologi'),
  (9, '51', 'Teknik Sipil'),
  (10, '52', 'Arsitektur');

-- ------------------------------------------------------
-- DATA mahasiswa (64 baris)
-- Password : password123
-- ------------------------------------------------------
INSERT INTO mahasiswa (nim, nama, email, password, id_prodi) VALUES
  ('112021001', 'Rizky Pratama', 'rizky.pratama@student.kampus.ac.id', '$2y$10$XLbESxqa9ZKx1uuhmAUZ3egqiA7tGg4ts5an1v4ayHnLETODM8u6i', 1),
  ('112021002', 'Intan Hakim', 'intan.hakim@student.kampus.ac.id', '$2y$10$WONSHa0o.IuvNLIogbmc7eWow.gSdMTdCb7A6q6zv21ZqHfWvdBkG', 1),
  ('112021003', 'Eko Lestari', 'eko.lestari@student.kampus.ac.id', '$2y$10$OuEyfXmiZmonXH2nbvTpwukB0vBq0SM0CVEvLDQpI4mqYoZLtuPYu', 1),
  ('112022001', 'Prasetyo Pratama', 'prasetyo.pratama@student.kampus.ac.id', '$2y$10$3tsm14vEGauz50W5PZEAseuz1rAJaKFQDTkerRhWYkQ93I3whP5Wq', 1),
  ('112022002', 'Jihan Maulana', 'jihan.maulana@student.kampus.ac.id', '$2y$10$FoPgVAAIvfU/Ktf9yjT/nu3fClG2C3hjC4aIHJl0nNKTQIicrn5ri', 1),
  ('112024001', 'Kartika Ramadhan', 'kartika.ramadhan@student.kampus.ac.id', '$2y$10$airDI60FEg2uwPAtMGPJz.4zOHPD.9EWC4N8GIkbrEsQ1X73si.PG', 1),
  ('112025001', 'Cahya Hakim', 'cahya.hakim@student.kampus.ac.id', '$2y$10$CH7kQSALZaDTgNTM5YlLkOzFLP3YGTRu6JiuNH9cDbxXTVHBy1SLu', 1),
  ('122021001', 'Dewi Lestari', 'dewi.lestari@student.kampus.ac.id', '$2y$10$1EWexik5yj9kvIpeUXkPaOkYfnY8N3J.tkzTruZ0qUzDU9Ga76NMy', 2),
  ('122021002', 'Rizky Hidayat', 'rizky.hidayat@student.kampus.ac.id', '$2y$10$yVgu3U6R2Z/3UbcIfXbpW.K3G3XMddeBWT8hE6XndBdba3qQGeebi', 2),
  ('122022001', 'Jihan Saputra', 'jihan.saputra@student.kampus.ac.id', '$2y$10$GLUa7peSksfhGHXb7M1KeecuSFNeRRRphmCiJfmyHqqz9QNB4QMsa', 2),
  ('122023001', 'Jihan Permata', 'jihan.permata@student.kampus.ac.id', '$2y$10$fmQCwZKIVy63S43sZ.pGXO//aqaAANAPc0tNLeQIQTggrhdkMJijC', 2),
  ('122023002', 'Eka Hidayat', 'eka.hidayat@student.kampus.ac.id', '$2y$10$mPgw9ZdMsHUAepsbjEgI3uNQHedxFs7CdiJ6K/QfcDS7HunAHSQ.a', 2),
  ('122025001', 'Wahyu Kusuma', 'wahyu.kusuma@student.kampus.ac.id', '$2y$10$VYTbbr0/KwZNU/8QVC7f/eJCBDNCQy15yx3nXKzOHftJCMw2N2qRu', 2),
  ('122025002', 'Hendra Wibowo', 'hendra.wibowo@student.kampus.ac.id', '$2y$10$4GCzAeIGi5M7TdcGoFNtG.RIqQfgEiVi7V.eDjjT/sKQGkAZAg01G', 2),
  ('132021001', 'Indra Hidayat', 'indra.hidayat@student.kampus.ac.id', '$2y$10$RAHHVW64K84EdpMJIwfqK.POwNQKe4o4TjSrWDVnW9Ug2jaTEeYGm', 3),
  ('132022001', 'Vina Rahayu', 'vina.rahayu@student.kampus.ac.id', '$2y$10$/im11ShnW7Uxuz/uzwfRr.rh9SKLowuUQxOaNAmyL/IxpRq9nZxTq', 3),
  ('132022002', 'Lestari Hakim', 'lestari.hakim@student.kampus.ac.id', '$2y$10$1QTxHMIIXaRtOnbNI/qIN.tNsElxGlKKZ3LpCnOTZ/I9z6Rl/F3/y', 3),
  ('132022003', 'Bayu Nugroho', 'bayu.nugroho@student.kampus.ac.id', '$2y$10$LIN.HyOQjAktIEvAtFdI3.m534d5aUHdH8bUNvGR8IPOg1oUZNRDO', 3),
  ('132023001', 'Naufal Nugroho', 'naufal.nugroho@student.kampus.ac.id', '$2y$10$iA1Fxi/r4uMNl4On4UWxVebkxYKehx8LLJbbtRUko.HpHo/iLaG8C', 3),
  ('132024001', 'Kevin Lestari', 'kevin.lestari@student.kampus.ac.id', '$2y$10$IXx6LdGdVawyATPVkYvyOuL05P5JHPsvSCFTjK6uyM/GS81CL1JCC', 3),
  ('132025001', 'Maya Nugroho', 'maya.nugroho@student.kampus.ac.id', '$2y$10$xIfXvATmFs71hh8sq56eaOIgjwSUheoIeF3gKtXgb7gzWR.iKxzxO', 3),
  ('212021001', 'Citra Saputra', 'citra.saputra@student.kampus.ac.id', '$2y$10$2OwvQzki8rYQmABng1jsfeTFVpBOFY52CPegw/gOt7LmHitypf9Zi', 4),
  ('212022001', 'Farhan Utami', 'farhan.utami@student.kampus.ac.id', '$2y$10$mWgDYTkUi9XtSTq2pP9k/OaegUnAORwtfCPsftviCLnEu9q.piCq2', 4),
  ('212023001', 'Citra Pratama', 'citra.pratama@student.kampus.ac.id', '$2y$10$yV8RYIcrbRSZG0E7Yk3eZ.IoiJ.my3LzF2v4f5MrDZy6J7gOegWlC', 4),
  ('212023002', 'Lestari Wijaya', 'lestari.wijaya@student.kampus.ac.id', '$2y$10$8WC3IoG6c1KXIcOH/sYZce3vEBgOiZ/3kFnkCtcruNimEUE3./lh2', 4),
  ('212024001', 'Wahyu Hidayat', 'wahyu.hidayat@student.kampus.ac.id', '$2y$10$mw8cz82fcyAozND5prmP6OLuppPa3Qb/y8DJ1wEHhq0r4Kw2PVScS', 4),
  ('212025001', 'Ahmad Hakim', 'ahmad.hakim@student.kampus.ac.id', '$2y$10$see2pMA34Q5QqPdq/lzTUOY8SQZyj07iR1MKbBxla16SP5PKkbK3S', 4),
  ('212025002', 'Sari Kusuma', 'sari.kusuma@student.kampus.ac.id', '$2y$10$XA/j1W5omn/dN0sQPc5ThOReTm6X6WYUmA9DnrsF7Lzk8wkn/X9Yu', 4),
  ('222021001', 'Eko Hidayat', 'eko.hidayat@student.kampus.ac.id', '$2y$10$lCIxlxQG2w6JbLqwayOv/OFP3WuFhU09ZGSV4l5mxpz8WlIp/0KZO', 5),
  ('222022001', 'Eko Wijaya', 'eko.wijaya@student.kampus.ac.id', '$2y$10$NXnv0FBFMMIEnN9JUg43ouU4rsWn/jlSiU3OVTwWRkS0WyfhmRm4a', 5),
  ('222023001', 'Putri Firmansyah', 'putri.firmansyah@student.kampus.ac.id', '$2y$10$5NFFrkB7KXnM0tRtdTOdme1G2OlmwWanbvW1BI1mHbEAwU32z/jjm', 5),
  ('222023002', 'Eka Hakim', 'eka.hakim@student.kampus.ac.id', '$2y$10$og9F7LSEGyeul2Dwowr4a.cNKhip9l10B9vlEGGY8dIHj8UaRlm7i', 5),
  ('222024001', 'Hana Hakim', 'hana.hakim@student.kampus.ac.id', '$2y$10$pSMRDicgQOODpTwP5Dfjw.u4YqyyFtt5QTeBZuF7.QvttU3Re7SjG', 5),
  ('222024002', 'Nanda Permata', 'nanda.permata@student.kampus.ac.id', '$2y$10$JXSfCCmTB.iDPQz.h5iB2eyqaXnoQluYPAdSTL2aM5Jg9jEpX3F1.', 5),
  ('312021001', 'Indra Nugroho', 'indra.nugroho@student.kampus.ac.id', '$2y$10$rXEgdwggrWPriz0lV5JDN.COqtOxD5ju9gL.R7i2iqKhTlixSP/7e', 6),
  ('312023001', 'Rizky Susanto', 'rizky.susanto@student.kampus.ac.id', '$2y$10$1FKLgZj5A0o9I3zL/zCX8eUWHnKAADQVpcTtVJka7WcfSAlaQAH3C', 6),
  ('312023002', 'Ahmad Utami', 'ahmad.utami@student.kampus.ac.id', '$2y$10$LQn/AAvZodaY4AAFw6lmPO6Dsi8Ti873ZuiZDKxO2uacVN4SWgEfe', 6),
  ('312023003', 'Hendra Wijaya', 'hendra.wijaya@student.kampus.ac.id', '$2y$10$8gsIvi7YFVcS0/TwLOM.oOFyZutuyoTwS4vf.kPG.RBVwDstsx53C', 6),
  ('312024001', 'Bayu Utami', 'bayu.utami@student.kampus.ac.id', '$2y$10$t0dI2buEubBSXhAbKlOEU.DqJpBOxlh6Eqt/fRpdy1ru6Bb5JVg3u', 6),
  ('312024002', 'Zahra Nugroho', 'zahra.nugroho@student.kampus.ac.id', '$2y$10$0n5Yh1I84knG4FUb5PT6jeOV/cy89.stmdyHYlAM6/ng7zZ6qQWOK', 6),
  ('412021001', 'Mira Wijaya', 'mira.wijaya@student.kampus.ac.id', '$2y$10$31mleGdM0zOioegAtpN6SeGoUibj6Ego4kSCLCB3DLLqrBX.eXyCi', 7),
  ('412023001', 'Bayu Permata', 'bayu.permata@student.kampus.ac.id', '$2y$10$Pkm92p8Gv1/y.ra492iLtetd8F9LI17WbwFvtSEJ1ldUk5ZswSHPS', 7),
  ('412023002', 'Vina Maulana', 'vina.maulana@student.kampus.ac.id', '$2y$10$7B.yuNxdaq9BwX9DijeI8eEFR3B7ais6Bd3mQR4/MlvTo0o1biGmq', 7),
  ('412024001', 'Wahyu Ramadhan', 'wahyu.ramadhan@student.kampus.ac.id', '$2y$10$FRjyhGw/dHh6TvAdHRBP3uMTE76VVbWkqAbtt0Nx672M4W5uWfAT.', 7),
  ('412025001', 'Olivia Anggraini', 'olivia.anggraini@student.kampus.ac.id', '$2y$10$6kQga5o8pvEEq8Ss1p4J2OTdwj4Ig15h8S79XCfDCe3zBbxXeGqyi', 7),
  ('412025002', 'Sari Pratama', 'sari.pratama@student.kampus.ac.id', '$2y$10$.e0G7N5U2VkXXSGwR495C.GTX6d7Lcik6a78Gn0L0nOSfozmVdrVW', 7),
  ('422021001', 'Zahra Utami', 'zahra.utami@student.kampus.ac.id', '$2y$10$UC9iYEEFqSQkyveaL1Rlp.9DNSZJql/5CNTQhfAVY8BaPe.lasVF6', 8),
  ('422022001', 'Putri Utami', 'putri.utami@student.kampus.ac.id', '$2y$10$ZnYrNwgfOba6JAcEZpZNxuFNJeS2dFzzyYWwC9Xu0YjiZZIG2zfn.', 8),
  ('422023001', 'Eka Firmansyah', 'eka.firmansyah@student.kampus.ac.id', '$2y$10$481kkS2jzNyI.no0y5QU4.XmxZm0MJztXFPZN1Ufj1Rt8INAtHMEG', 8),
  ('422023002', 'Naufal Maulana', 'naufal.maulana@student.kampus.ac.id', '$2y$10$7EvAKRC5CV5h/VgtNklCaO44GFQ/MDxCJxb2HSBQ/9v.RbZBFgY1a', 8),
  ('422023003', 'Dewi Nugroho', 'dewi.nugroho@student.kampus.ac.id', '$2y$10$/C7eQS16aP5dJxRX53D44OcpLsVH3zYuUIqPzQ30c1JFQ1WOV2ewS', 8),
  ('422024001', 'Wahyu Wijaya', 'wahyu.wijaya@student.kampus.ac.id', '$2y$10$lTzNQEMhw6Q0VlC6bf3Sbudshpc2hEOIdUGiwEKvM2AD7coKwayiW', 8),
  ('512022001', 'Putri Kusuma', 'putri.kusuma@student.kampus.ac.id', '$2y$10$vIGj0PT16H.DGvbSK6f7cO8U.R44MM8YQ8fWewAHHw.3rY6cC.OvK', 9),
  ('512023001', 'Nanda Saputra', 'nanda.saputra@student.kampus.ac.id', '$2y$10$Su9RFc5/7J7VhJ1BMiWepOltRzPBXjlMa9Y5jUiHPtl0SLYHsmhwC', 9),
  ('512023002', 'Umar Permata', 'umar.permata@student.kampus.ac.id', '$2y$10$wGLxjckkwebrzw5pgU6LAOdWDPvU87k87.5Gwjbqm72EkJj8HQDY6', 9),
  ('512024001', 'Umar Purnomo', 'umar.purnomo@student.kampus.ac.id', '$2y$10$RJZimOKQIEgFoPg9JJUVmOPHaisS1vBiqGpPWDi3gTen7bIlFpxmG', 9),
  ('512024002', 'Gilang Utami', 'gilang.utami@student.kampus.ac.id', '$2y$10$YHVFahRlkHe9506eDRsKKuWLW7E7b/dS/OqlWXzSoobr0pWUkv3N2', 9),
  ('512024003', 'Eko Maulana', 'eko.maulana@student.kampus.ac.id', '$2y$10$YiHNqHpkbf6SixYFES6e8OzJn//3cjeuUE3agUSpcD1RVizhXQmMK', 9),
  ('522021001', 'Zahra Santoso', 'zahra.santoso@student.kampus.ac.id', '$2y$10$1aSupzUb4nCVRyMDbakJcOcFHcxW72JrSKUhACB.krxTq9.VPNL.O', 10),
  ('522023001', 'Vina Saputra', 'vina.saputra@student.kampus.ac.id', '$2y$10$vsWTVvjjWAplJY3yjtcrIukFqj4Or7hAaCHH5w80H.xnHizF7erVS', 10),
  ('522023002', 'Olivia Hidayat', 'olivia.hidayat@student.kampus.ac.id', '$2y$10$SLWqxYwybNxfpchVxoXP0.zAsNDHxIT5KuholCRbWOGb1MV1nKgUC', 10),
  ('522023003', 'Kartika Hidayat', 'kartika.hidayat@student.kampus.ac.id', '$2y$10$YLRu//UYVLyrS4jBPmeSUuK.UrXlGK2s2Fh71JR3/VmMl5i73quSy', 10),
  ('522025001', 'Ahmad Setiawan', 'ahmad.setiawan@student.kampus.ac.id', '$2y$10$Lc9Px4G2xCMcP7yQpLymieCCFOn2dpl0dLO20ywJl5NKo3.odhPXy', 10),
  ('522025002', 'Citra Nugroho', 'citra.nugroho@student.kampus.ac.id', '$2y$10$8qSMARIsSoRayQkH8MV0/u4302iJIrE0kesPQ71DLu4CA2zN59pka', 10);
