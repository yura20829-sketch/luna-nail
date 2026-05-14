<?php
// includes/config.php

// Включить вывод ошибок (отключить когда сайт на продакшене)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Настройки базы данных
define('DB_HOST', 'localhost');
define('DB_USER', 'root');     // стандартный логин XAMPP
define('DB_PASS', '');         // стандартный пароль XAMPP (пустой)
define('DB_NAME', 'luna_nail');

// Начинаем сессию для хранения данных пользователя
session_start();

// Функция подключения к БД
function getDB() {
    static $db = null;
    
    if ($db === null) {
        try {
            $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            if ($db->connect_error) {
                throw new Exception("Ошибка подключения: " . $db->connect_error);
            }
            $db->set_charset("utf8mb4");
        } catch (Exception $e) {
            die("Ошибка подключения к БД: " . $e->getMessage());
        }
    }
    return $db;
}
?>
