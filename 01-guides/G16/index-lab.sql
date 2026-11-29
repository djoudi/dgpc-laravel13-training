-- Dedicated disposable database only. No persistent changes.
BEGIN;
CREATE TEMP TABLE perf_stocks(id bigint PRIMARY KEY, warehouse_id int, quantity int);
INSERT INTO perf_stocks SELECT i, (i % 1000)+1, i % 100 FROM generate_series(1,200000) i;
ANALYZE perf_stocks;
EXPLAIN (ANALYZE, BUFFERS) SELECT * FROM perf_stocks WHERE warehouse_id=42;
CREATE INDEX ON perf_stocks(warehouse_id);
ANALYZE perf_stocks;
EXPLAIN (ANALYZE, BUFFERS) SELECT * FROM perf_stocks WHERE warehouse_id=42;
ROLLBACK;
