<!DOCTYPE html>
<html lang="en">
<head>
  <?php include VIEWPATH.'includes/header.php'; ?>
</head>
<?php include VIEWPATH.'includes/menu.php'; ?>
<body>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Nouveau Profil</h1>
    <a href="<?php echo base_url().'profil/Profil/'; ?>" class="d-sm-inline-block btn btn-sm btn-danger shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Liste</a>
</div>
  <div class="card shadow mb-4">
    <div class="card-body">
 
        <form action="<?php echo base_url().'profil/Profil/save' ?>" method="post">
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Description <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="text" class="form-control" name="DESCRIPTION" placeholder="caissier" value="<?php echo set_value('DESCRIPTION'); ?>"></div>
                <div class="col-sm-10"><span style="color:red"><?php echo form_error('DESCRIPTION'); ?><span></div>
            </div>
           <div class="form-group row">
                <label class="col-sm-2 col-form-label">Gestion des véhicules <span style="color:red">*<span></label>
                <!-- qui sera initialement sélectionnée -->
                <div class="col-sm-10"><select name="GVEH" class="form-control"> 
                  <option value="1">OUI</option>
                  <option value="0" selected>Non</option>
               
                </select></div>
              </div>

 
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Gestion des clients <span style="color:red">*<span></label>
                <!-- qui sera initialement sélectionnée -->
                <div class="col-sm-10"><select name="GCL" class="form-control"> 
                  <option value="1">OUI</option>
                  <option value="0" selected>NON</option>
               
                </select></div>
            </div>


            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Gestion des dépenses <span style="color:red">*<span></label>
                <!-- qui sera initialement sélectionnée -->
                <div class="col-sm-10"><select name="DEPENSES" class="form-control"> 
                  <option value="1">OUI</option>
                  <option value="0" selected>NON</option>
               
                </select></div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Gestion des chauffeurs <span style="color:red">*<span></label>
                <!-- qui sera initialement sélectionnée -->
                <div class="col-sm-10"><select name="CHAUFFEURS" class="form-control"> 
                  <option value="1">OUI</option>
                  <option value="0" selected>NON</option>
               
                </select></div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Gestion des locations <span style="color:red">*<span></label>
                <!-- qui sera initialement sélectionnée -->
                <div class="col-sm-10"><select name="LOCATIONS" class="form-control"> 
                  <option value="1">OUI</option>
                  <option value="0" selected>NON</option>
               
                </select></div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Gestion des utilisateurs et droits <span style="color:red">*<span></label>
                <!-- qui sera initialement sélectionnée -->
                <div class="col-sm-10"><select name="ADMINISTRATION" class="form-control"> 
                  <option value="1">OUI</option>
                  <option value="0" selected>NON</option>
               
                </select></div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Tableau de Bord <span style="color:red">*<span></label>
                <!-- qui sera initialement sélectionnée -->
                <div class="col-sm-10"><select name="TBD" class="form-control"> 
                  <option value="1">OUI</option>
                  <option value="0" selected>NON</option>
               
                </select></div>
            </div>



            
          <div class="form-group row">
      <label class="col-sm-2 col-form-label">Statut <span style="color:red">*<span></label>
         <div class="col-sm-10">  
      <select  class="form-control" name="STATUT_ID" >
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









