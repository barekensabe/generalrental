<!DOCTYPE html>
<html lang="en">
<head>
  <?php include VIEWPATH.'includes/header.php'; ?>
</head>
<?php include VIEWPATH.'includes/menu.php'; ?>
<body>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Modification d'un chauffeur</h1>
    <a href="<?php echo base_url().'ihm/Chauffeurs/'; ?>" class="d-sm-inline-block btn btn-sm btn-danger shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Liste</a>
</div>
  <div class="card shadow mb-4">
    <div class="card-body">
 
        <form action="<?php echo base_url().'ihm/Chauffeurs/update' ?>" method="post">
        <input type="hidden" class="form-control" name="CHAUFFEUR_ID"  value="<?php echo $datas['CHAUFFEUR_ID']; ?>">

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Nom <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="text" class="form-control" name="NOM"  value="<?php echo $datas['NOM']; ?>"></div>
                <div class="col-sm-10"><span style="color:red"><?php echo form_error('NOM'); ?><span></div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Prénom <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="text" class="form-control" name="PRENOM"  value="<?php echo $datas['PRENOM']; ?>"></div>
                <?php echo form_error('PRENOM'); ?>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Téléphone <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="number" class="form-control" name="TEL" placeholder="71234567" value="<?php echo $datas['TEL']; ?>"></div>
                <?php echo form_error('TEL'); ?>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">E-mail</label>
                <div class="col-sm-10"><input type="email" class="form-control" name="EMAIL" placeholder="test@gmail.com" value="<?php echo $datas['EMAIL']; ?>"></div>
                <?php echo form_error('EMAIL'); ?>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">CNI <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="text" class="form-control" name="CNI" placeholder="531.1406/3249" value="<?php echo $datas['CNI']; ?>"></div>
                <?php echo form_error('CNI'); ?>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Date de naissance <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="date" class="form-control" name="DATE_NAISSANCE" value="<?php echo $datas['DATE_NAISSANCE']; ?>"></div>
                <?php echo form_error('DATE_NAISSANCE'); ?>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Numéro de permis <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="text" class="form-control" name="PERMIS_CONDUIRE" placeholder="531.1406/3249" value="<?php echo $datas['PERMIS_CONDUIRE']; ?>"></div>
                <?php echo form_error('PERMIS_CONDUIRE'); ?>
            </div>


            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Addresse actuelle <span style="color:red">*<span></label>
                <div class="col-sm-10">
                <textarea class="form-control" name="ADRESSE" rows="3" placeholder="4189 Nunc Road"><?php echo $datas['ADRESSE']; ?></textarea>
                </div>
            </div>

     
            <div class="form-group row">
                <div class="col-sm-10 offset-sm-2">
                    <button type="submit" class="btn btn-primary">Modifier</button>
                </div>
            </div>
        </form>
        </div>
  </div>
  </body>
<?php include VIEWPATH.'includes/footer.php';?>
</html>








