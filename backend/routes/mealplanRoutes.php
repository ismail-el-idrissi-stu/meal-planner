<?php
require_once __DIR__ . '/../dao/MealplanDao.php';

Flight::route('GET /mealplans', function() {
  $dao = new MealplanDao();
  Flight::json($dao->get_all());
});

Flight::route('GET /mealplans/@id', function($id) {
  $dao = new MealplanDao();
  Flight::json($dao->get_by_id($id));
});

Flight::route('POST /mealplans', function() {
  $dao = new MealplanDao();
  $data = Flight::request()->data->getData();
  Flight::json($dao->insert($data));
});

Flight::route('PUT /mealplans/@id', function($id) {
  $dao = new MealplanDao();
  $data = Flight::request()->data->getData();
  Flight::json($dao->update($id, $data));
});

Flight::route('DELETE /mealplans/@id', function($id) {
  $dao = new MealplanDao();
  Flight::json($dao->delete($id));
});
