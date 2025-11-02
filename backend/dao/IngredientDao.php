<?php
require_once __DIR__ . '/BaseDao.php';

class IngredientDao extends BaseDao {
  public function __construct() {
    parent::__construct('ingredients', 'ingredient_id');
  }
}
