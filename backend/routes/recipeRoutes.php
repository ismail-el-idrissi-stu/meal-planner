<?php
require_once __DIR__ . '/../dao/RecipeDao.php';

Flight::route('GET /recipes', function() {
  $dao = new RecipeDao();
  Flight::json($dao->get_all());
});

Flight::route('GET /recipes/@id', function($id) {
  $dao = new RecipeDao();
  Flight::json($dao->get_by_id($id));
});

Flight::route('POST /recipes', function() {
  $dao = new RecipeDao();
  $data = Flight::request()->data->getData();
  Flight::json($dao->insert($data));
});

Flight::route('PUT /recipes/@id', function($id) {
  $dao = new RecipeDao();
  $data = Flight::request()->data->getData();
  Flight::json($dao->update($id, $data));
});

Flight::route('DELETE /recipes/@id', function($id) {
  $dao = new RecipeDao();
  Flight::json($dao->delete($id));
});
