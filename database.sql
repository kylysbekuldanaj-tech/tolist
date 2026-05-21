-- =========================
-- FILE: database.sql
-- =========================

CREATE DATABASE todo_app;

USE todo_app;

CREATE TABLE users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    password VARCHAR(100)
);

CREATE TABLE tasks(
    id INT AUTO_INCREMENT PRIMARY KEY,
    user VARCHAR(100),
    task VARCHAR(255),
    task_date DATE,
    status VARCHAR(20)
);