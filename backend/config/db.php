<?php
class DB {
  public static function conn() {
    $host = "127.0.0.1";
    $db   = "meal_planner";
    $user = "root";      // XAMPP default user
    $pass = "";          // XAMPP default password is empty
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

    $opt = [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    return new PDO($dsn, $user, $pass, $opt);
  }
}