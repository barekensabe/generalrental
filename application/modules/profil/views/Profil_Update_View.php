<!DOCTYPE html>
<html lang="en">
<head>
  <?php include VIEWPATH.'includes/header.php'; ?>
</head>
<?php include VIEWPATH.'includes/menu.php'; ?>
<body>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Modification d'un profil</h1>
    <a href="<?php echo base_url().'profil/Profil/'; ?>" class="d-sm-inline-block btn btn-sm btn-danger shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Liste</a>
</div>
  <div class="card shadow mb-4">
    <div class="card-body">
 
        <form action="<?php echo base_url().'profil/Profil/update' ?>" method="post">
        <input type="hidden" class="form-control" name="PROFIL_ID"  value="<?php echo $datas['PROFIL_ID']; ?>">

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Description <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="text" class="form-control" name="DESCRIPTION"  value="<?php echo $datas['DESCRIPTION']; ?>"></div>
                <div class="col-sm-10"><span style="color:red"><?php echo form_error('DESCRIPTION'); ?><span></div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Gestion des vehicules <span style="color:red">*<span></label>
                <!-- qui sera initialement sélectionnée -->
                <div class="col-sm-10"><select name="GVEH" class="form-control"> 
                 <?php if($datas['GVEH']==1){ echo "<option selected value='1'>OUI</option> <option value='0'>NON</option>";}
                 if($datas['GVEH']==0){ echo " <option selected value='0'>NON</option> <option value='1'>OUI</option>";} ?>
                 ?>

                </select></div>
              </div>


           <div class="form-group row">
                <label class="col-sm-2 col-form-label">Gestion des clients <span style="color:red">*<span></label>
                <!-- qui sera initialement sélectionnée -->
                <div class="col-sm-10"><select name="GCL" class="form-control">
                <?php if($datas['GCL']==1){ echo "<option selected value='1'>OUI</option> <option value='0'>NON</option>";}
                 if($datas['GCL']==0){ echo " <option selected value='0'>NON</option> <option value='1'>OUI</option>";} ?>
                 ?>
               
                </select>
              </div>
            </div>


            
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Gestion des dépenses <span style="color:red">*<span></label>
                <!-- qui sera initialement sélectionnée -->
                <div class="col-sm-10"><select name="DEPENSES" class="form-control"> 
                <?php if($datas['DEPENSES']==1){ echo "<option selected value='1'>OUI</option> <option value='0'>NON</option>";}
                 if($datas['DEPENSES']==0){ echo " <option selected value='0'>NON</option> <option value='1'>OUI</option>";} ?>
                 ?>
               
                </select></div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Gestion des chauffeurs <span style="color:red">*<span></label>
                <!-- qui sera initialement sélectionnée -->
                <div class="col-sm-10"><select name="CHAUFFEURS" class="form-control"> 
                <?php if($datas['CHAUFFEURS']==1){ echo "<option selected value='1'>OUI</option> <option value='0'>NON</option>";}
                 if($datas['CHAUFFEURS']==0){ echo " <option selected value='0'>NON</option> <option value='1'>OUI</option>";} ?>
                 ?>
               
                </select></div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Gestion des locations <span style="color:red">*<span></label>
                <!-- qui sera initialement sélectionnée -->
                <div class="col-sm-10"><select name="LOCATIONS" class="form-control"> 
                <?php if($datas['LOCATIONS']==1){ echo "<option selected value='1'>OUI</option> <option value='0'>NON</option>";}
                 if($datas['LOCATIONS']==0){ echo " <option selected value='0'>NON</option> <option value='1'>OUI</option>";} ?>
                 ?>
               
                </select></div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Gestion des utilisateurs et droits <span style="color:red">*<span></label>
                <!-- qui sera initialement sélectionnée -->
                <div class="col-sm-10"><select name="ADMINISTRATION" class="form-control"> 
                <?php if($datas['ADMINISTRATION']==1){ echo "<option selected value='1'>OUI</option> <option value='0'>NON</option>";}
                 if($datas['ADMINISTRATION']==0){ echo " <option selected value='0'>NON</option> <option value='1'>OUI</option>";} ?>
                 ?>
               
                </select></div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Tableau de Bord <span style="color:red">*<span></label>
                <!-- qui sera initialement sélectionnée -->
                <div class="col-sm-10"><select name="TBD" class="form-control"> 
                <?php if($datas['TBD']==1){ echo "<option selected value='1'>OUI</option> <option value='0'>NON</option>";}
                 if($datas['TBD']==0){ echo " <option selected value='0'>NON</option> <option value='1'>OUI</option>";} ?>
                 ?>
               
                </select></div>
            </div>

              <div class="form-group row">
                <label class="col-sm-2 col-form-label">Statut <span style="color:red">*<span></label>
                <div class="col-sm-10">
                    <select class="form-control" name="STATUT_ID">
                              <option value="">--Choisir--</option>

                            <?php 

                            foreach($statut as $value) {
                                if($value['STATUT_ID']==$datas['STATUT_ID']){
                        
                            ?>
                              <option selected value="<?=$value['STATUT_ID']?>"><?=$value['DESCRIPTION']?></option>
                            <?php 

                             }else{  ?>
                              <option  value="<?=$value['STATUT_ID']?>"><?=$value['DESCRIPTION']?></option>

                             <?php  }  }
                           ?>


                    </select>
                </div>
                <div class="col-sm-10"><span style="color:red"><?php echo form_error('DESCRIPTION'); ?><span></div>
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








