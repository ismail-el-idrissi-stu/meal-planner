<?php
require_once __DIR__ . '/../dao/IngredientDao.php';

Flight::route('GET /ingredients', function() {
  $dao = new IngredientDao();
  Flight::json($dao->get_all());
});

Flight::route('GET /ingredients/@id', function($id) {
  $dao = new IngredientDao();
  Flight::json($dao->get_by_id($id));
});

Flight::route('POST /ingredients', function() {
  $dao = new IngredientDao();
  $data = Flight::request()->data->getData();
  Flight::json($dao->insert($data));
});

Flight::route('PUT /ingredients/@id', function($id) {
  $dao = new IngredientDao();
  $data = Flight::request()->data->getData();
  Flight::json($dao->update($id, $data));
});

Flight::route('DELETE /ingredients/@id', function($id) {
  $dao = new IngredientDao();
  Flight::json($dao->delete($id));
});
