-- =====================================================================
-- create_user.sql  -  Optional: a MySQL account only for BookNest
-- ---------------------------------------------------------------------
-- Least privilege (Week 13): this account can read and change rows of the
-- booknest database. It cannot drop tables or open other databases, so a
-- mistake in the code can never do that either.
--
-- 1. Write your own password below, then import this file in phpMyAdmin
--    after booknest.sql.
-- 2. Put the same name and password into config/config.php
--    (DB_USER and DB_PASS).
-- =====================================================================
CREATE USER IF NOT EXISTS 'booknest_app'@'localhost' IDENTIFIED BY 'write-your-own-password';

GRANT SELECT, INSERT, UPDATE, DELETE ON booknest.* TO 'booknest_app'@'localhost';
