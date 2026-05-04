<!DOCTYPE html>
<html lang="nl">
<head>
	<meta charset="UTF-8">
	<title>Studentenclub THOR</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Studentenclub THOR — Studentikoze vriendenclub sinds 2012">
	<meta name="theme-color" content="#0b0b0f">

	<!-- Google Fonts -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

	<!-- Bootstrap 5.3 -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

	<!-- Font Awesome 6 -->
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

	<!-- Custom Styles -->
	<link href="<?php echo URL; ?>css/myCss.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-xl navbar-dark">
	<div class="container-fluid">
		<div class="d-flex align-items-center">
			<a href="<?php echo URL; ?>" class="navbar-brand">
				<img class="bannerLogo" src="<?php echo URL; ?>img/schild.png" alt="THOR" />
			</a>
			<a href="<?php echo URL; ?>" class="navbar-brand">THOR</a>
		</div>

		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button>

		<div class="collapse navbar-collapse justify-content-end" id="navbarMain">
			<ul class="navbar-nav align-items-xl-center gap-1">

				<!-- De Club -->
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">
						<i class="fa-solid fa-shield-halved"></i> De Club
					</a>
					<ul class="dropdown-menu">
						<li><a class="dropdown-item" href="<?php echo URL; ?>club"><i class="fa-solid fa-scroll"></i> Beginselen</a></li>
						<li><a class="dropdown-item" href="<?php echo URL; ?>club/Praesidia"><i class="fa-solid fa-users"></i> Praesidia</a></li>
						<li><a class="dropdown-item" href="<?php echo URL; ?>club/Geschiedenis"><i class="fa-solid fa-landmark"></i> Geschiedenis</a></li>
						<li><a class="dropdown-item" href="<?php echo URL; ?>club/Jaarboeken"><i class="fa-solid fa-book"></i> Jaarboeken</a></li>
						<li><a class="dropdown-item" href="<?php echo URL; ?>club/Kiesboeken"><i class="fa-solid fa-book-open"></i> Kiesboeken</a></li>
					</ul>
				</li>

				<!-- Club Boom -->
				<li class="nav-item">
					<a class="nav-link" href="<?php echo URL; ?>boom"><i class="fa-solid fa-sitemap"></i> Club Boom</a>
				</li>

				<!-- Cantussen -->
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">
						<i class="fa-solid fa-music"></i> Cantussen
					</a>
					<ul class="dropdown-menu">
						<li><a class="dropdown-item" href="<?php echo URL; ?>Cantus"><i class="fa-solid fa-book-bookmark"></i> Liederenboekjes</a></li>
						<li><a class="dropdown-item" href="<?php echo URL; ?>Cantus/liederen"><i class="fa-solid fa-guitar"></i> Liederen</a></li>
					</ul>
				</li>

				<!-- Evenementen -->
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">
						<i class="fa-solid fa-calendar-days"></i> Evenementen
					</a>
					<ul class="dropdown-menu">
						<li><a class="dropdown-item" href="<?php echo URL; ?>Evenementen"><i class="fa-solid fa-calendar-check"></i> Data</a></li>
						<li><a class="dropdown-item" href="<?php echo URL; ?>Evenementen/fotos"><i class="fa-solid fa-images"></i> Foto's</a></li>
						<li><a class="dropdown-item" href="<?php echo URL; ?>Evenementen/thorDeLouvain"><i class="fa-solid fa-trophy"></i> Thor de Louvain</a></li>
					</ul>
				</li>

				<!-- Algemeen -->
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">
						<i class="fa-solid fa-file-lines"></i> Algemeen
					</a>
					<ul class="dropdown-menu">
						<li><a class="dropdown-item" href="<?php echo URL; ?>Algemeen"><i class="fa-solid fa-gavel"></i> Statuten</a></li>
					</ul>
				</li>

				<?php if(isset($_COOKIE["thorsessionid"])){ ?>

				<!-- Ab-Actis (logged in) -->
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">
						<i class="fa-solid fa-pen-nib"></i> A A
					</a>
					<ul class="dropdown-menu">
						<li><a class="dropdown-item" href="<?php echo URL; ?>abactis"><i class="fa-solid fa-user"></i> Persoon</a></li>
						<li><a class="dropdown-item" href="<?php echo URL; ?>abactis/peter"><i class="fa-solid fa-people-arrows"></i> Peter - meters</a></li>
						<li><a class="dropdown-item" href="<?php echo URL; ?>abactis/aanwezig"><i class="fa-solid fa-clipboard-check"></i> Aanwezigheden</a></li>
						<li><a class="dropdown-item" href="<?php echo URL; ?>abactis/titel"><i class="fa-solid fa-medal"></i> Titels</a></li>
						<li><a class="dropdown-item" href="<?php echo URL; ?>abactis/Verslagen"><i class="fa-solid fa-file-contract"></i> Verslagen</a></li>
						<li><a class="dropdown-item" href="<?php echo URL; ?>abactis/Alumni"><i class="fa-solid fa-graduation-cap"></i> Alumni</a></li>
					</ul>
				</li>

				<!-- Schachtenmeester (logged in) -->
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">
						<i class="fa-solid fa-hammer"></i> SM
					</a>
					<ul class="dropdown-menu">
						<li><a class="dropdown-item" href="<?php echo URL; ?>schachtenmeester"><i class="fa-solid fa-users-rectangle"></i> Schachten</a></li>
						<li><a class="dropdown-item" href="<?php echo URL; ?>schachtenmeester/Doop"><i class="fa-solid fa-droplet"></i> Doop</a></li>
						<li><a class="dropdown-item" href="<?php echo URL; ?>schachtenmeester/Ontgroening"><i class="fa-solid fa-star"></i> Ontgroening</a></li>
						<li><a class="dropdown-item" href="<?php echo URL; ?>schachtenmeester/Schachtencursus"><i class="fa-solid fa-chalkboard-user"></i> Schachtencursus</a></li>
					</ul>
				</li>

				<!-- Quaestor (logged in) -->
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">
						<i class="fa-solid fa-coins"></i> Q
					</a>
					<ul class="dropdown-menu">
						<li><a class="dropdown-item" href="<?php echo URL; ?>quaestor"><i class="fa-solid fa-users-rectangle"></i> Schachten</a></li>
						<li><a class="dropdown-item" href="<?php echo URL; ?>quaestor/Doop"><i class="fa-solid fa-droplet"></i> Doop</a></li>
						<li><a class="dropdown-item" href="<?php echo URL; ?>quaestor/Ontgroening"><i class="fa-solid fa-star"></i> Ontgroening</a></li>
						<li><a class="dropdown-item" href="<?php echo URL; ?>quaestor/Schachtencursus"><i class="fa-solid fa-chalkboard-user"></i> Schachtencursus</a></li>
					</ul>
				</li>

				<!-- Heimdall (logged in) -->
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">
						<i class="fa-solid fa-eye"></i> Heimdall
					</a>
					<ul class="dropdown-menu">
						<li><a class="dropdown-item" href="<?php echo URL; ?>Heimdall"><i class="fa-solid fa-ranking-star"></i> Rangen</a></li>
						<li><a class="dropdown-item" href="<?php echo URL; ?>Heimdall/Uitleg"><i class="fa-solid fa-circle-info"></i> Uitleg</a></li>
					</ul>
				</li>

				<!-- User Menu (logged in) -->
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">
						<i class="fa-solid fa-circle-user"></i>
					</a>
					<ul class="dropdown-menu dropdown-menu-end">
						<li><a class="dropdown-item" href="<?php echo URL; ?>Profile"><i class="fa-solid fa-id-card"></i> Profiel</a></li>
						<li><hr class="dropdown-divider" style="border-color: var(--color-border);"></li>
						<li><a class="dropdown-item" href="<?php echo URL; ?>logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
					</ul>
				</li>

				<?php } else { ?>

				<!-- Login (logged out) -->
				<li class="nav-item">
					<a class="nav-link" href="<?php echo URL; ?>login">
						<i class="fa-solid fa-right-to-bracket"></i> Login
					</a>
				</li>

				<?php } ?>

			</ul>
		</div>
	</div>
</nav>

<!-- Main Content Wrapper -->
<main>
