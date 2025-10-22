<!DOCTYPE html>
<html lang="en">
<head>
  <?php include VIEWPATH.'includes/header.php'; ?>
</head>
<?php include VIEWPATH.'includes/menu.php'; ?>
<body>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Modification d'un utilisateur</h1>
    <a href="<?php echo base_url().'users/Users/'; ?>" class="d-sm-inline-block btn btn-sm btn-danger shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Liste</a>
</div>
  <div class="card shadow mb-4">
    <div class="card-body">
 
        <form action="<?php echo base_url().'users/Users/update' ?>" method="post">
        <input type="hidden" class="form-control" name="USER_ID"  value="<?php echo $datas['USER_ID']; ?>">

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
                <label class="col-sm-2 col-form-label">Profil <span style="color:red">*<span></label>
                <div class="col-sm-10">
                    <select class="form-control" name="PROFIL_ID">
                              <option value="">--Choisir--</option>

                            <?php 

                            foreach($profil as $value) {
                                if($value['PROFIL_ID']==$datas['PROFIL_ID']){
                        
                            ?>
                              <option selected value="<?=$value['PROFIL_ID']?>"><?=$value['DESCRIPTION']?></option>
                            <?php 

                             }else{  ?>
                              <option  value="<?=$value['PROFIL_ID']?>"><?=$value['DESCRIPTION']?></option>

                             <?php  }  }
                           ?>


                    </select>
                </div>
                <div class="col-sm-10"><span style="color:red"><?php echo form_error('DESCRIPTION'); ?><span></div>
            </div>


            

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Téléphone <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="number" class="form-control" name="TEL" placeholder="71203661" value="<?php echo $datas['TEL']; ?>"></div>
                <?php echo form_error('TEL'); ?>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">User Name</label>
                <div class="col-sm-10"><input type="email" class="form-control" name="USERNAME" placeholder="test@gmail.com" value="<?php echo $datas['USERNAME']; ?>"></div>
                <?php echo form_error('USERNAME'); ?>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">PWD <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="text" class="form-control" name="PWD" placeholder="12345" value="<?php echo $datas['PWD']; ?>"></div>
                <?php echo form_error('PWD'); ?>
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








