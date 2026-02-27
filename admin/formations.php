<?php
include '../includes/header.php';
session_start();
if (!isset($_SESSION['admin'])) {
	header('Location: login.php');
	exit;
}
include '../includes/config.php';
echo '<h2>Gestion des formations</h2>';
echo '<p>Ajouter, modifier ou supprimer des formations proposées.</p>';
echo '<a href="ajouter-formation.php" class="btn btn-success mb-3">Ajouter une formation</a>';

$stmt = $pdo->query('SELECT * FROM formations ORDER BY date_debut DESC');
echo '<table class="table table-bordered"><thead><tr><th>Intitulé</th><th>Date début</th><th>Date fin</th><th>Actions</th></tr></thead><tbody>';
while ($row = $stmt->fetch()) {
	echo '<tr>';
	echo '<td>' . htmlspecialchars($row['intitulé']) . '</td>';
	echo '<td>' . htmlspecialchars($row['date_debut']) . '</td>';
	echo '<td>' . htmlspecialchars($row['date_fin']) . '</td>';
	echo '<td>';
	echo '<a href="modifier-formation.php?id=' . $row['id'] . '" class="btn btn-warning btn-sm me-2">Modifier</a>';
	echo '<a href="supprimer-formation.php?id=' . $row['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Supprimer cette formation ?\')">Supprimer</a>';
	echo '</td>';
	echo '</tr>';
}
echo '</tbody></table>';
include '../includes/footer.php';
