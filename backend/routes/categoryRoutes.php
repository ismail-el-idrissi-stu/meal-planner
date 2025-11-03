<?php
require_once __DIR__ . '/../dao/CategoryDao.php';

Flight::route('GET /categories', function() {
  $dao = new CategoryDao();
  Flight::json($dao->get_all());
});

Flight::route('POST /categories', function() {
  $dao = new CategoryDao();
  $data = Flight::request()->data->getData();
  Flight::json($dao->insert($data));
});

Flight::route('PUT /categories/@id', function($id) {
  $dao = new CategoryDao();
  $data = Flight::request()->data->getData();
  Flight::json($dao->update($id, $data));
});

Flight::route('DELETE /categories/@id', function($id) {
  $dao = new CategoryDao();
  Flight::json($dao->delete($id));
});
