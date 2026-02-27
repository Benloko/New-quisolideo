<?php
include '../includes/header.php';
include '../includes/config.php';
echo '<h2>Gestion des partenaires</h2>';
echo '<p>Ajouter, modifier ou supprimer des partenaires.</p>';
echo '<a href="ajouter-partenaire.php" class="btn btn-success mb-3">Ajouter un partenaire</a>';

$stmt = $pdo->query('SELECT * FROM partenaires ORDER BY nom ASC');
echo '<table class="table table-bordered"><thead><tr><th>Nom</th><th>Type</th><th>Actions</th></tr></thead><tbody>';
while ($row = $stmt->fetch()) {
	echo '<tr>';
	echo '<td>' . htmlspecialchars($row['nom']) . '</td>';
	echo '<td>' . htmlspecialchars($row['type']) . '</td>';
	echo '<td>';
	echo '<a href="modifier-partenaire.php?id=' . $row['id'] . '" class="btn btn-warning btn-sm me-2">Modifier</a>';
	echo '<a href="supprimer-partenaire.php?id=' . $row['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Supprimer ce partenaire ?\')">Supprimer</a>';
	echo '</td>';
	echo '</tr>';
}
echo '</tbody></table>';
include '../includes/footer.php';
