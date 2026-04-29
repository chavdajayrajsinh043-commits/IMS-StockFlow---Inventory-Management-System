-- Virtual code columns for IMS entities
-- Run this file after your existing database schema is created.

USE db_sf_ims;

ALTER TABLE products
    ADD COLUMN IF NOT EXISTS product_code VARCHAR(9) AS (CONCAT('PRO-', LPAD(product_id, 4, '0'))) VIRTUAL;

ALTER TABLE suppliers
    ADD COLUMN IF NOT EXISTS supplier_code VARCHAR(9) AS (CONCAT('SUP-', LPAD(supplier_id, 4, '0'))) VIRTUAL;

ALTER TABLE customers
    ADD COLUMN IF NOT EXISTS customer_code VARCHAR(9) AS (CONCAT('CUS-', LPAD(customer_id, 4, '0'))) VIRTUAL;

ALTER TABLE purchases
    ADD COLUMN IF NOT EXISTS purchase_code VARCHAR(10) AS (CONCAT('PUR-', LPAD(purchase_id, 4, '0'))) VIRTUAL;

ALTER TABLE sales
    ADD COLUMN IF NOT EXISTS sale_code VARCHAR(9) AS (CONCAT('SAL-', LPAD(sale_id, 4, '0'))) VIRTUAL;

ALTER TABLE users
    ADD COLUMN IF NOT EXISTS user_code VARCHAR(8) AS (CONCAT('USR-', LPAD(user_id, 4, '0'))) VIRTUAL;

ALTER TABLE stock
    ADD COLUMN IF NOT EXISTS stock_code VARCHAR(10) AS (CONCAT('STK-', LPAD(stock_id, 4, '0'))) VIRTUAL;
