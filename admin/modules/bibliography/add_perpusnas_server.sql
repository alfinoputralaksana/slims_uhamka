-- Script untuk menambahkan server Perpusnas ke database SLiMS
-- Server Type: 4 = MARC SRU server

INSERT IGNORE INTO `mst_servers` (`name`, `uri`, `server_type`, `input_date`, `last_update`) 
VALUES (
    'Perpustakaan Nasional RI (Perpusnas)',
    'https://opac.perpusnas.go.id/sru.aspx',
    4,
    NOW(),
    NOW()
);

