<?php
require_once __DIR__ . '/BaseDao.php';

class MealplanDao extends BaseDao {
  public function __construct() {
    parent::__construct('mealplans', 'plan_id');
  }
}
