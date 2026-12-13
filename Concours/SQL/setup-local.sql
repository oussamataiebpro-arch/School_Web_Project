-- Installation locale uniquement (à exécuter en root).
CREATE DATABASE IF NOT EXISTS concours CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
CREATE USER IF NOT EXISTS 'usr_concours'@'localhost' IDENTIFIED BY 'secret_password';
GRANT ALL PRIVILEGES ON concours.* TO 'usr_concours'@'localhost';
