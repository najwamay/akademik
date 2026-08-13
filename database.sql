/* Membuat tabel */
create database db_akademik;

use db_akademik;

CREATE TABLE `mahasiswa` (
    `id_mahasiswa` int(11) NOT NULL auto_increment,
    `nama` varchar(100),
    `nim` varchar(10),
    `alamat` varchar(255),
    `tgl_lahir` date,
    `gender` varchar(15),
    `usia` int(2),
    PRIMARY KEY (`id_mahasiswa`)
);