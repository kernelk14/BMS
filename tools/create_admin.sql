-- Admin account creation
-- uname: admin
-- passwd: password_hash('secret', PASSWORD_BCRYPT)
INSERT INTO users (uname, passwd)
VALUES ('admin', '$2y$10$Oe9BAYlJ4sWRVxa2O.vqJ.aAVqzjrjSsa8Tlq0rBrsRN9j9YNtLN6')
ON DUPLICATE KEY UPDATE passwd = VALUES(passwd);
