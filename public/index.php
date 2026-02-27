<?php
// Page d'accueil
include '../includes/header.php';
// Announcement banner (latest active annonce) - safe DB access
try {
	include '../includes/config.php';
	$stmt = $pdo->query("SELECT * FROM annonces WHERE (date_expiration IS NULL OR date_expiration >= CURDATE()) ORDER BY date_creation DESC LIMIT 1");
	$ann = $stmt->fetch();
	if ($ann) {
		$title = htmlspecialchars($ann['titre']);
		$content = htmlspecialchars($ann['contenu']);
		echo '<div class="alert alert-info alert-dismissible fade show" role="alert">';
		echo "<strong>{$title}</strong> - <span class=\"small\">{$content}</span> ";
		echo '<a href="/pages/annonces.php" class="alert-link">Lire toutes les annonces</a>';
		echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
		echo '</div>';
	}
} catch (Exception $e) {
	// DB absent or inaccessible — skip announcement banner
}
// close the container opened in header so the hero can be full-bleed
echo '</div>';
echo '<section class="hero">';
	echo '<div class="hero-overlay"></div>';
	echo '<div class="container">';
	echo '<div class="row align-items-center" style="min-height:72vh;">';
	echo '<div class="col-md-6">';
	echo '<h1 class="display-4"> Lancez votre projet. Changez demain.</h1>';
	echo '<p class="lead">Formations pratiques, mentorat dédié et opportunités concrètes pour transformer votre idée en entreprise à impact.</p>';
	echo '<div class="hero-ctas">';
	echo '<a href="/pages/a-propos.php" class="btn btn-outline-light btn-hero-outline me-3" aria-label="Savoir plus">⬇️ Savoir plus</a>';
	echo '<a href="/pages/formations.php" class="btn btn-outline-light btn-hero-outline">🤝 Découvrir nos formations</a>';
	echo '</div>';
echo '</div>';
echo '</div>';
echo '</div>';
echo '</section>';

// reopen container for the page content below the hero
echo '<div class="container mt-4">';
echo '<div class="row">';
echo '<div class="col-md-4">';
echo '<div class="card mb-4">';
echo '<div class="card-body">';
echo '<h5 class="card-title text-success">Formations</h5>';
echo '<p class="card-text">Programmes pour jeunes entrepreneurs: ateliers pratiques, mentorat et accompagnement.</p>';
echo '</div></div></div>';

echo '<div class="col-md-4">';
echo '<div class="card mb-4">';
echo '<div class="card-body">';
echo '<h5 class="card-title text-success">Accompagnement</h5>';
echo '<p class="card-text">Appui à la création d\'entreprises, réseau de partenaires et accès aux marchés.</p>';
echo '</div></div></div>';

echo '<div class="col-md-4">';
echo '<div class="card mb-4">';
echo '<div class="card-body">';
echo '<h5 class="card-title text-success">Galerie</h5>';
echo '<p class="card-text">Découvrez nos réalisations en art graphique, artisanat et projets locaux.</p>';
echo '</div></div></div>';
echo '</div>';
include '../includes/footer.php';
