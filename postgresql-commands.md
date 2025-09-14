# PostgreSQL Quick Reference for Laravel Database

## Basic Database Commands

### Show all tables
\dt

### Show table structure
\d table_name
# Example: \d posts

### Show all databases
\l

### Show current database
\c

### Exit PostgreSQL
\q

## Laravel-Specific Queries

### Check migrations table
SELECT * FROM migrations;

### Check users table
\d users
SELECT * FROM users;

### Check posts table (if you created it)
\d posts
SELECT * FROM posts;

### Show all table contents
SELECT * FROM table_name LIMIT 10;

## Useful SQL Commands

### Count records
SELECT COUNT(*) FROM table_name;

### Show table sizes
SELECT 
    schemaname,
    tablename,
    attname,
    n_distinct,
    correlation
FROM pg_stats 
WHERE schemaname = 'public';

### Show database size
SELECT pg_size_pretty(pg_database_size('laravel'));

## Connection Info
- Database: laravel
- User: laravel
- Host: localhost (from your machine) or postgres (from Docker)
- Port: 5432
