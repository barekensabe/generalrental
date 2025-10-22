<!DOCTYPE html>
<html lang="en">
<head>
  <?php include VIEWPATH.'includes/header.php'; ?>
</head>
<?php include VIEWPATH.'includes/menu.php'; ?>
<body>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Affectation d'un chauffeur sur <?=$datas['PLAQUE']?></h1>
    <a href="<?php echo base_url().'ihm/Vehicules/'; ?>" class="d-sm-inline-block btn btn-sm btn-danger shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Liste</a>
</div>
  <div class="card shadow mb-4">
    <div class="card-body">
 
<form action="<?php echo base_url().'ihm/Vehicules/affectation' ?>" method="post" enctype="multipart/form-data">

<input type="hidden" class="form-control" name="VEHICULE_ID" value="<?php echo $datas['VEHICULE_ID']; ?>">

  <div class="form-row">
    <div class="form-group col-md-6">
      <label for="CHAUFFEUR_ID">Chauffeur <span style="color:red">*<span></label>
      <select id="CHAUFFEUR_ID" class="form-control" name="CHAUFFEUR_ID" value="<?php echo set_value('CHAUFFEUR_ID');?>">
        <option selected>-selectionner-</option>
        <?php foreach($chauffeur as $chauffeurs){
          if($chauffeurs['CHAUFFEUR_ID']==$CHAUFFEUR_ID) { ?>
            <option selected value="<?=$chauffeurs['CHAUFFEUR_ID']?>"><?=$chauffeurs['NOM'].' '.$chauffeurs['PRENOM']?></option>
            <?php } else { ?>
              <option value="<?=$chauffeurs['CHAUFFEUR_ID']?>"><?=$chauffeurs['NOM'].' '.$chauffeurs['PRENOM']?></option>
            <?php
            }
            }
            ?>
      </select>
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('CHAUFFEUR_ID'); ?><span></div>
    </div>

    <div class="form-group col-md-6">
      <label for="prix">Date <span style="color:red">*<span></label>
      <input type="date" class="form-control" name="DATE_ACTION" value="<?php echo set_value('DATE_ACTION'); ?>">
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('DATE_ACTION'); ?><span></div>
    </div>
  </div>




  <button type="submit" class="btn btn-primary">Affecter</button>
</form>
        </div>
  </div>
  </body>
<?php include VIEWPATH.'includes/footer.php';?>
</html>