<!DOCTYPE html>
<html lang="en">
<head>
  <?php include VIEWPATH.'includes/header.php'; ?>
</head>
<?php include VIEWPATH.'includes/menu.php'; ?>
<body>

<p><marquee behavior="scroll" direction="left" id="myMarquee"><h2>Bienvenue sur notre plateforme de gestion des locations de véhicules.<h2></marquee></p>
<center><img src="<?php echo base_url().'assets/img/welcom.jpg'; ?>" alt="Image de bienvenue"></center>


</body>
<?php include VIEWPATH.'includes/footer.php';?>
</html>

<script>
// Fonction pour déplacer le texte du marquee à intervalles réguliers
function moveMarquee() {
    var marquee = document.getElementById('myMarquee');
    marquee.scrollLeft += 10; // Déplacement d'un pixel à la fois
}

// Appeler la fonction moveMarquee() toutes les 50 millisecondes
setInterval(moveMarquee, 100); // Interval de 50 millisecondes (20 fois par seconde)
</script>









