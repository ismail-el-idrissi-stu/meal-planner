<?php
require __DIR__ . '/vendor/autoload.php';

require __DIR__ . '/routes/common.php';
require __DIR__ . '/routes/userRoutes.php';
require __DIR__ . '/routes/categoryRoutes.php';
require __DIR__ . '/routes/recipeRoutes.php';
require __DIR__ . '/routes/ingredientRoutes.php';
require __DIR__ . '/routes/mealplanRoutes.php';

Flight::start();
