<?php

Flight::set('flight.views.path', 'app/');

Flight::route('/', function(){
    Flight::render('Views/index.php');
});

Flight::route('/register', function(){
    Flight::render('Views/register.php');
});

Flight::route('/login', function(){
    Flight::render('Views/login.php');
});

Flight::route('/home', function(){
    Flight::render('Views/home.php');
});

Flight::route('/orders', function(){
    Flight::render('Views/orders.php');
});

Flight::route('/order/@id', function($id){
    Flight::render('Views/more-order-details.php', array('id' => $id));
});

Flight::route('/add-order', function(){
    Flight::render('Views/admin-add-order.php');
});

Flight::route('/update-order/@id', function($id){
    Flight::render('Views/update-order.php', array('id' => $id));
});

Flight::route('/create-order', function(){
    Flight::render('Views/user-add-order.php');
});

Flight::route('/report', function(){
    Flight::render('Views/report.php');
});

Flight::route('/report/@start/@end?', function($start, $end){
    Flight::render('Views/generated-report.php', array('start' => $start, 'end' => $end));
});

Flight::route('/send-payment/@id', function($id){
    Flight::render('Views/make-payment.php', array('id' => $id));
});

Flight::route('/size-chart', function(){
    Flight::render('Views/size-chart.php');
});

Flight::route('/accounts', function(){
    Flight::render('Views/accounts.php');
});

Flight::route('/customer/history/@id', function($id){
    Flight::render('Views/customer-history.php', array('id' => $id));
});

Flight::route('/settings', function(){
    Flight::render('Views/settings.php');
});

Flight::route('/messages', function(){
    Flight::render('Views/messages.php');
});

Flight::route('/message/@id', function($id){
    Flight::render('Views/view-message.php', array('id' => $id));
});

Flight::route('/profile', function(){
    Flight::render('Views/profile.php');
});

Flight::route('/logout', function(){
    Flight::render('Views/logout.php');
});

// Flight::route('/not-found', function(){
//   Flight::render('views/404.php');
// });

// Flight::map('notFound', function () {
//   Flight::redirect('/not-found');
// });