<?php require_once "includes/config.php"; ?>
<!DOCTYPE HTML>
<html>
	<head>
		<title>Martinez | Portfolio</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
		<link rel="stylesheet" href="assets/css/main.css" />
		<noscript><link rel="stylesheet" href="assets/css/noscript.css" /></noscript>
	</head>
	<body class="is-preload">
		<!-- Wrapper -->
			<div id="wrapper">

				<!-- Header -->
					<header id="header">
						
						<div class="content">
							<div class="inner">
								<h1>Portfolio</h1>
								<p>Martinez, Krysler Rynner M.<br/>UCOS 4-2</p>
							</div>
						</div>
						<nav>
							<ul>
								<li><a href="#about">About</a></li>
								<li><a href="#technical">Technical</a></li>
								<li><a href="#projects">Projects</a></li>
								<li><a href="#education">Education</a></li>
								<li><a href="admin/login.php">Admin</a></li>
							</ul>
						</nav>
					</header>

				<!-- Main -->
					<div id="main">

						<!-- About Section -->
						<article id="about">
							<h2 class="major">About</h2>

							<?php
							$about = $conn->query("SELECT * FROM about WHERE is_active = 1 ORDER BY display_order LIMIT 1");
							if($about->num_rows > 0):
								$row = $about->fetch_assoc();
							?>

							<?php if(!empty($row['image'])): ?>
							<span class="image main" style="max-width:50%;margin:0 auto 2rem auto;border:2px solid #ffffff;">
								<img src="uploads/<?php echo $row['image']; ?>" alt="">
							</span>
							<?php endif; ?>

							<p><?php echo nl2br($row['content']); ?></p>

							<?php endif; ?>

							<!-- Social Icons -->
							<ul class="icons">
								<li><a href="https://www.facebook.com/Krysler24Martinez" class="icon brands fa-facebook-f"><span class="label">Facebook</span></a></li>
								<li><a href="https://github.com/Rynnnnnnnn" class="icon brands fa-github"><span class="label">GitHub</span></a></li>
							</ul>
						</article>

						<!-- Technical Skills -->
						<article id="technical">
							<h2 class="major">Technical Skills</h2>
							<div class="skill-cards-container">

							<?php
							$categories = $conn->query("SELECT DISTINCT category FROM skills WHERE is_active = 1 ORDER BY category");
							while($cat = $categories->fetch_assoc()):
							?>
								<div class="skill-category-card">
									<h3><?php echo $cat['category']; ?></h3>
									<ul>
									<?php
									$skills = $conn->query("SELECT name, image_url FROM skills WHERE category='".$cat['category']."' AND is_active=1 ORDER BY display_order");
									while($skill = $skills->fetch_assoc()):
									?>
										<li>
											<?php if(!empty($skill['image_url'])): ?>
												<img src="uploads/<?php echo $skill['image_url']; ?>" alt="<?php echo htmlspecialchars($skill['name']); ?>" style="max-width:30px; vertical-align:middle; margin-right:10px;">
											<?php endif; ?>
											<?php echo $skill['name']; ?>
										</li>
									<?php endwhile; ?>
									</ul>
								</div>
							<?php endwhile; ?>

							</div>
						</article>

						<!-- Projects Section -->
						<article id="projects">
							<h2 class="major">Projects</h2>

							<?php
							$projects = $conn->query("SELECT * FROM projects WHERE is_active = 1 ORDER BY display_order");
							
							while($p = $projects->fetch_assoc()):
							?>
								<div class="project-card">
									<h3><?php echo $p['title']; ?></h3>

									<?php if(!empty($p['image_url'])): ?>
										<img src="uploads/<?php echo $p['image_url']; ?>" 
										alt="Project Image" 
										style="width:55%; display:block; margin:0 auto 10px; border-radius:10px;">
									<?php endif; ?>

									<?php echo nl2br($p['description']); ?>
									
									<div class="tags">
										<?php
										$tags = explode(",", $p['tags']);
										foreach($tags as $t){
											echo "<span class='tag'>".trim($t)."</span>";
										}
										?>
									</div>

									<?php if($p['link']): ?>
										<a href="<?php echo $p['link']; ?>" target="_blank">Link</a>
									<?php endif; ?>
								</div>
							<?php endwhile; ?>
						</article>

						<!-- Education & Certification -->
						<article id="education">
							<h2 class="major">Education and Certification</h2>

							<div class="skill-cards-container">

							<!-- Education -->
							<div class="skill-category-card">
								<h3>Education Background</h3>
								<ul>
								<?php
								$edu = $conn->query("SELECT *, image_url FROM education WHERE is_active = 1 AND is_certification = 0 ORDER BY display_order");
								while($e = $edu->fetch_assoc()):
								?>
									<li style="margin-bottom:20px; list-style:none;">
										<!-- Bigger image above text -->
										<?php if(!empty($e['image_url'])): ?>
											<div style="text-align:center; margin-bottom:10px;">
												<img src="uploads/<?php echo $e['image_url']; ?>" 
													alt="<?php echo htmlspecialchars($e['degree']); ?>" 
													style="width:300px; height:200px; object-fit:cover; border-radius:10px;">
											</div>
										<?php endif; ?>
										<strong><?php echo $e['degree']; ?></strong>
										(<?php echo $e['start_date']." - ".$e['end_date']; ?>)<br>
										<?php echo $e['institution']; ?><br>
										<?php echo nl2br($e['description']); ?>
									</li>
								<?php endwhile; ?>
								</ul>
							</div>

							<!-- Certifications -->
							<div class="skill-category-card">
								<h3>Certifications</h3>
								<ul>
								<?php
								$certs = $conn->query("SELECT *, image_url FROM education WHERE is_active = 1 AND is_certification = 1 ORDER BY display_order");
								while($c = $certs->fetch_assoc()):
								?>
									<li style="margin-bottom:15px; list-style:none;">
										<!-- Bigger image above text -->
										<?php if(!empty($c['image_url'])): ?>
											<div style="text-align:center; margin-bottom:10px;">
												<img src="uploads/<?php echo $c['image_url']; ?>" 
													alt="<?php echo htmlspecialchars($c['degree']); ?>" 
													style="width:300px; height:200px; object-fit:cover; border-radius:10px;">
											</div>
										<?php endif; ?>
										<strong><?php echo $c['degree']; ?></strong><br>
										<?php echo $c['institution']; ?><br>
										<?php echo nl2br($c['description']); ?>
									</li>
								<?php endwhile; ?>
								</ul>
							</div>
							</div>

						</article>

					</div>
				<!-- Footer -->
				<footer id="footer"></footer>
			</div>

		<!-- BG -->
		<div id="bg"></div>

		<!-- Scripts -->
		<script src="assets/js/jquery.min.js"></script>
		<script src="assets/js/browser.min.js"></script>
		<script src="assets/js/breakpoints.min.js"></script>
		<script src="assets/js/util.js"></script>
		<script src="assets/js/main.js"></script>

	</body>
</html>
