<script src="app/views/estilos/js/bootstap.js"></script>
<link rel ="stylesheet" href="app/views/estilos/css/bootstap.css">

<?php 
require_once __DIR__ . '/app/controllers/UserController.php';

$userController = new UserController();

$userController-> getAllUsers();
?>