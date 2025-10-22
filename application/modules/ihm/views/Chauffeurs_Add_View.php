<!DOCTYPE html>
<html lang="en">
<head>
  <?php include VIEWPATH.'includes/header.php'; ?>
</head>
<?php include VIEWPATH.'includes/menu.php'; ?>
<body>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Nouveau chauffeur</h1>
    <a href="<?php echo base_url().'ihm/Chauffeurs/'; ?>" class="d-sm-inline-block btn btn-sm btn-danger shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Liste</a>
</div>
  <div class="card shadow mb-4">
    <div class="card-body">
 
        <form action="<?php echo base_url().'ihm/Chauffeurs/Save' ?>" method="post">
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Nom <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="text" class="form-control" name="NOM" placeholder="keza" value="<?php echo set_value('NOM'); ?>"></div>
                <div class="col-sm-10"><span style="color:red"><?php echo form_error('NOM'); ?><span></div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Prénom <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="text" class="form-control" name="PRENOM" placeholder="John" value="<?php echo set_value('PRENOM'); ?>"></div>
                <div class="col-sm-10"><span style="color:red"><?php echo form_error('PRENOM'); ?><span></div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Téléphone <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="number" class="form-control" name="TEL" placeholder="71234567" value="<?php echo set_value('TEL'); ?>"></div>
                <div class="col-sm-10"><span style="color:red"><?php echo form_error('TEL'); ?><span></div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">E-mail</label>
                <div class="col-sm-10"><input type="email" class="form-control" name="EMAIL" placeholder="test@gmail.com" value="<?php echo set_value('EMAIL'); ?>"></div>
                <?php echo form_error('EMAIL'); ?>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">CNI <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="text" class="form-control" name="CNI" placeholder="531.1406/3249" value="<?php echo set_value('CNI'); ?>"></div>
                <div class="col-sm-10"><span style="color:red"><?php echo form_error('CNI'); ?><span></div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Date de naissance <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="date" class="form-control" name="DATE_NAISSANCE" value="<?php echo set_value('DATE_NAISSANCE'); ?>" id="dateNaissance" max="<?php echo date('Y-m-d'); ?>" onchange="validerDateNaissance()"></div>
                <div class="col-sm-10" id="erreurdate" style="color:red"><span style="color:red"><?php echo form_error('DATE_NAISSANCE'); ?><span></div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Numéro de permis <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="text" class="form-control" name="PERMIS_CONDUIRE" placeholder="531.1406/3249" value="<?php echo set_value('PERMIS_CONDUIRE'); ?>"></div>
                <div class="col-sm-10"><span style="color:red"><?php echo form_error('PERMIS_CONDUIRE'); ?><span></div>
            </div>


            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Addresse actuelle <span style="color:red">*<span></label>
                <div class="col-sm-10">
                <textarea class="form-control" name="ADRESSE" rows="3" placeholder="4189 Nunc Road"><?php echo set_value('ADRESSE'); ?></textarea>
                </div>
                <div class="col-sm-10"><span style="color:red"><?php echo form_error('ADRESSE'); ?><span></div>
            </div>

     
            <div class="form-group row">
                <div class="col-sm-10 offset-sm-2">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </div>
        </form>
        </div>
  </div>
  </body>
<?php include VIEWPATH.'includes/footer.php';?>
</html>

//validation de la date de naissance
 <script>
function validerDateNaissance() {
            var dateNaissance = new Date(document.getElementById('dateNaissance').value);
            var dateActuelle = new Date();
            var ageMinimum = 18; // Âge minimum requis
            var ageDiff = dateActuelle.getFullYear() - dateNaissance.getFullYear();
            if (ageDiff < ageMinimum ||
                (ageDiff === ageMinimum && dateActuelle.getMonth() < dateNaissance.getMonth()) ||
                (ageDiff === ageMinimum && dateActuelle.getMonth() === dateNaissance.getMonth() && dateActuelle.getDate() < dateNaissance.getDate())) {
                document.getElementById('erreurdate').innerText = "Vous devez avoir au moins 18 ans.";
                document.getElementById('dateNaissance').value = "";
            }
        }
    </script>









