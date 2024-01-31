<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Routes for user registration
$routes->get('register', 'Auth::register');
$routes->post('register/process', 'Auth::registerProcess');

// Routes for food truck owner registration
$routes->get('foodtruckregister', 'Auth::foodtruckRegister');
$routes->post('foodtruckregister/process', 'Auth::foodtruckRegisterProcess');


// Route for login
$routes->get('login', 'Auth::login');
$routes->post('login/process', 'Auth::loginProcess');
$routes->get('dashboard', 'Dashboard::index');
$routes->get('logout', 'Auth::logout');

$routes->get('foodtruck/view', 'FoodTruck::index'); 
$routes->post('foodtruck/updateProfile', 'FoodTruck::updateProfile');
$routes->get('foodtruck/viewMeals', 'FoodItemManager::viewMeals');
$routes->get('foodtruck/viewMealsFrom/(:num)', 'FoodItemManager::viewMealsFrom/$1');

// Routes for food item management
$routes->get('meals/create', 'FoodItemManager::createMeal');
$routes->get('meals/edit/(:num)', 'FoodItemManager::editMeal/$1');
$routes->post('meals/edit/(:num)', 'FoodItemManager::editMeal/$1');
$routes->get('meals/delete/(:num)', 'FoodItemManager::deleteMeal/$1');
$routes->get('meal/(:num)', 'FoodItemManager::viewMeal/$1');



// Routes for food truck list
$routes->get('foodtrucks', 'FoodTruckList::index');
$routes->get('foodtrucks/profile/(:num)', 'FoodTruckList::profile/$1');
$routes->get('foodtrucks/filter', 'FoodTruckList::filter');

// Routes for order management
$routes->get('order/addtobasket/(:num)', 'OrderManager::addtobasket/$1');
$routes->get('order/removeFromBasket/(:num)', 'OrderManager::removeFromBasket/$1');
$routes->get('order/checkout', 'OrderManager::checkout');
$routes->get('order/overview', 'OrderManager::orderOverview');
$routes->post('order/placeOrder', 'OrderManager::placeOrder');

$routes->get('order/viewOrders', 'OrderManager::viewOrders');
$routes->post('order/updateStatus/(:num)', 'OrderManager::updateStatus/$1');
// Order leave review
$routes->post('review/add/(:num)', 'Review::placeReview/$1');
$routes->get('placeReview/(:num)', 'Review::reviewPrompt/$1');
$routes->get('edit-review/(:num)', 'Review::editReview/$1');
$routes->post('update-review/(:num)', 'Review::updateReview/$1');

//Notification routes
$routes->get('notifications/delete/(:num)', 'Notifications::delete/$1');


// Routes for statistics
$routes->get('statistics', 'Statistics::index');


// routes for chat
$routes->get('chatoverview', 'ChatController::overview');
$routes->get('chat/view', 'ChatController::viewChat');
$routes->get('chatfoodtruck/view', 'ChatController::viewChatFoodtruck');
$routes->post('chat/send', 'ChatController::sendMessage');
$routes->post('chatfoodtruck/send', 'ChatController::sendMessageFT');

// routes for accessibility
$routes->get('accessibility', 'Accessibility::index');






