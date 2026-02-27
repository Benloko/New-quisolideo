<?php
include '../includes/header.php';
include '../includes/config.php';
echo '<h2>Gestion de la galerie</h2>';
echo '<p>Ajouter, modifier ou supprimer des images de la galerie.</p>';
echo '<a href="ajouter-image.php" class="btn btn-success mb-3">Ajouter une image</a>';

$stmt = $pdo->query('SELECT * FROM galerie ORDER BY date_upload DESC');
echo '<table class="table table-bordered"><thead><tr><th>Image</th><th>Description</th><th>Actions</th></tr></thead><tbody>';
while ($row = $stmt->fetch()) {
	echo '<tr>';
	echo '<td><img src="' . htmlspecialchars($row['image_url']) . '" alt="Image" style="max-width:100px;"></td>';
	echo '<td>' . htmlspecialchars($row['description']) . '</td>';
	echo '<td>';
	echo '<a href="modifier-image.php?id=' . $row['id'] . '" class="btn btn-warning btn-sm me-2">Modifier</a>';
	echo '<a href="supprimer-image.php?id=' . $row['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Supprimer cette image ?\')">Supprimer</a>';
	echo '</td>';
	echo '</tr>';
}
echo '</tbody></table>';
include '../includes/footer.php';
