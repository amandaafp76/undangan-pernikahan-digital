CREATE TABLE rsvp (

    id INT AUTO_INCREMENT PRIMARY KEY,

    nama VARCHAR(100),

    status ENUM('Hadir','Tidak Hadir'),

    jumlah INT,

    pesan TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);