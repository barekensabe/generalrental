<!DOCTYPE html>
<html lang="en">
<head>
  <?php include VIEWPATH.'includes/header.php'; ?>
</head>
<?php include VIEWPATH.'includes/menu.php'; ?>
<body>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Nouveau utilisateur</h1>
    <a href="<?php echo base_url().'users/Users/'; ?>" class="d-sm-inline-block btn btn-sm btn-danger shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Liste</a>
</div>
  <div class="card shadow mb-4">
    <div class="card-body">
 
        <form action="<?php echo base_url().'users/Users/save' ?>" method="post">
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Nom <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="text" class="form-control" name="NOM" placeholder="nelly" value="<?php echo set_value('NOM'); ?>"></div>
                <div class="col-sm-10"><span style="color:red"><?php echo form_error('NOM'); ?><span></div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Prénom <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="text" class="form-control" name="PRENOM" placeholder="nene" value="<?php echo set_value('PRENOM'); ?>"></div>
                <div class="col-sm-10"><span style="color:red"><?php echo form_error('PRENOM'); ?><span></div>
            </div>


               <div class="form-group row">
      <label class="col-sm-2 col-form-label">Profil <span style="color:red">*<span></label>
      <div class="col-sm-10">  
      <select  class="form-control" name="PROFIL_ID" value="<?php echo set_value('PROFIL_ID'); ?>">
      <option selected>-selectionner-</option>
        <?php
        foreach ($profil as $profil) {

        if($profil['PROFIL_ID']==$PROFIL_ID) { ?>
          <option selected value="<?=$profil['PROFIL_ID']?>"><?=$profil['DESCRIPTION']?></option>
          <?php } else { ?>
            <option value="<?=$profil['PROFIL_ID']?>"><?=$profil['DESCRIPTION']?></option>
          <?php
          }
          }
          ?>
      </select>
  </div>
    <div class="col-sm-10"><span style="color:red"><?php echo form_error('PROFIL_ID'); ?><span></div>
    </div>


            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Téléphone <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="number" class="form-control" name="TEL" placeholder="71203661" value="<?php echo set_value('TEL'); ?>"></div>
                <div class="col-sm-10"><span style="color:red"><?php echo form_error('TEL'); ?><span></div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Nom d'utilisateur <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="text" class="form-control" name="USERNAME" placeholder="nene" value="<?php echo set_value('USERNAME'); ?>"></div>
                <?php echo form_error('USERNAME'); ?>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Mot de passe <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="text" class="form-control" name="PWD" placeholder="nene@2023" value="<?php echo set_value('PWD'); ?>"></div>
                <div class="col-sm-10"><span style="color:red"><?php echo form_error('PWD'); ?><span></div>
            </div>

            

          <div class="form-group row">
      <label class="col-sm-2 col-form-label">Statut <span style="color:red">*<span></label>
         <div class="col-sm-10">  
      <select  class="form-control" name="STATUT_ID" >
      <option selected>-selectionner-</option>
        <?php
        foreach ($statut as $statut) {

        if($statut['STATUT_ID']==$STATUT_ID) { ?>
          <option selected value="<?=$statut['STATUT_ID']?>"><?=$statut['DESCRIPTION']?></option>
          <?php } else { ?>
            <option value="<?=$statut['STATUT_ID']?>"><?=$statut['DESCRIPTION']?></option>
          <?php
          }
          }
          ?>
      </select>
  </div>
    <div class="col-sm-10"><span style="color:red"><?php echo form_error('STATUT_ID'); ?><span></div>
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









