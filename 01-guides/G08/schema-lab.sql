-- Run only on a fresh dedicated lab database.
BEGIN;
CREATE TABLE products (id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY, sku text NOT NULL UNIQUE);
CREATE TABLE warehouses (id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY, name text NOT NULL UNIQUE);
CREATE TABLE stocks (id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY, product_id bigint NOT NULL REFERENCES products, warehouse_id bigint NOT NULL REFERENCES warehouses, quantity bigint NOT NULL DEFAULT 0 CHECK(quantity >= 0), UNIQUE(product_id,warehouse_id));
CREATE TABLE stock_movements (id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY, stock_id bigint NOT NULL REFERENCES stocks, delta bigint NOT NULL CHECK(delta <> 0), request_id text NOT NULL UNIQUE, created_at timestamptz NOT NULL DEFAULT now());
CREATE INDEX ON stock_movements(stock_id);
CREATE INDEX ON stocks(warehouse_id);
CREATE FUNCTION post_stock(p_stock bigint,p_delta bigint,p_request text) RETURNS bigint LANGUAGE plpgsql AS $$
DECLARE q bigint;
BEGIN
 IF p_delta IS NULL OR p_delta = 0 OR p_request IS NULL OR btrim(p_request) = '' THEN RAISE EXCEPTION 'Invalid movement'; END IF;
 SELECT quantity INTO STRICT q FROM stocks WHERE id=p_stock FOR UPDATE;
 IF q+p_delta < 0 THEN RAISE EXCEPTION 'Insufficient stock'; END IF;
 INSERT INTO stock_movements(stock_id,delta,request_id) VALUES(p_stock,p_delta,p_request);
 UPDATE stocks SET quantity=q+p_delta WHERE id=p_stock;
 RETURN q+p_delta;
END; $$;
INSERT INTO products(sku) VALUES ('P001');
INSERT INTO warehouses(name) VALUES ('Central');
INSERT INTO stocks(product_id,warehouse_id) VALUES (1,1);
COMMIT;
SELECT post_stock(1,100,'initial');
