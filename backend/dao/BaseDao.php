<?php
require_once __DIR__ . '/../config/db.php';

class BaseDao {
  protected $conn;
  protected $table;
  protected $idField;

  public function __construct($table, $idField) {
    $this->conn = DB::conn();
    $this->table = $table;
    $this->idField = $idField;
  }

  public function get_all() {
    $stmt = $this->conn->query("SELECT * FROM {$this->table}");
    return $stmt->fetchAll();
  }

  public function get_by_id($id) {
    $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE {$this->idField} = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch();
  }

  public function insert($data) {
    $keys = array_keys($data);
    $cols = implode(", ", $keys);
    $vals = ":" . implode(", :", $keys);
    $sql = "INSERT INTO {$this->table} ($cols) VALUES ($vals)";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute($data);
    $lastId = $this->conn->lastInsertId();
    return $this->get_by_id($lastId);
  }

  public function update($id, $data) {
    $sets = implode(", ", array_map(fn($k) => "$k = :$k", array_keys($data)));
    $data['id'] = $id;
    $sql = "UPDATE {$this->table} SET $sets WHERE {$this->idField} = :id";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute($data);
    return $this->get_by_id($id);
  }

  public function delete($id) {
    $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE {$this->idField} = :id");
    $stmt->execute(['id' => $id]);
    return ['status' => 'deleted'];
  }
}
