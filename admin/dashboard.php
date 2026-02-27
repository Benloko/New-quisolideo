<?php
include '../includes/header.php';
session_start();
if (!isset($_SESSION['admin'])) {
	header('Location: login.php');
	exit;
}
echo '<h2>Administration - Tableau de bord</h2>';
echo '<ul class="list-group mb-4">';
echo '<li class="list-group-item"><a href="articles.php">Gérer les articles</a></li>';
echo '<li class="list-group-item"><a href="formations.php">Gérer les formations</a></li>';
echo '<li class="list-group-item"><a href="annonces.php">Gérer les annonces</a></li>';
echo '<li class="list-group-item"><a href="partenaires.php">Gérer les partenaires</a></li>';
echo '<li class="list-group-item"><a href="galerie.php">Gérer la galerie</a></li>';
echo '</ul>';
include '../includes/footer.php';
