<?php
require_once __DIR__ . '/../dao/UserDao.php';

Flight::route('GET /users', function() {
  $dao = new UserDao();
  Flight::json($dao->get_all());
});

Flight::route('GET /users/@id', function($id) {
  $dao = new UserDao();
  Flight::json($dao->get_by_id($id));
});

Flight::route('POST /users', function() {
  $dao = new UserDao();
  $data = Flight::request()->data->getData();
  // expect: name, email, password_hash, role
  Flight::json($dao->insert($data));
});

Flight::route('PUT /users/@id', function($id) {
  $dao = new UserDao();
  $data = Flight::request()->data->getData();
  Flight::json($dao->update($id, $data));
});

Flight::route('DELETE /users/@id', function($id) {
  $dao = new UserDao();
  Flight::json($dao->delete($id));
});
