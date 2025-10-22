<!DOCTYPE html>
<html lang="en">
<head>
  <?php include VIEWPATH.'includes/header.php'; ?>
</head>
<?php include VIEWPATH.'includes/menu.php'; ?>
<body>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Modification véhicule </h1>
    <a href="<?php echo base_url().'ihm/Vehicules/'; ?>" class="d-sm-inline-block btn btn-sm btn-danger shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Liste</a>
</div>
  <div class="card shadow mb-4">
    <div class="card-body">
 
<form action="<?php echo base_url().'ihm/Vehicules/update' ?>" method="post" enctype="multipart/form-data">

<input type="hidden" class="form-control" id="VEHICULE_ID" name="VEHICULE_ID" value="<?php echo $datas['VEHICULE_ID']; ?>">

  <div class="form-row">

    <div class="form-group col-md-6">
      <label for="Plaque">Plaque <span style="color:red">*<span></label>
      <input type="text" class="form-control" id="PLAQUE" placeholder="Plaque" name="PLAQUE" value="<?php echo $datas['PLAQUE']; ?>">
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('PLAQUE'); ?><span></div>
    </div>

    <div class="form-group col-md-6">
      <label for="prix">Prix journalier <span style="color:red">*<span></label>
      <input type="number" class="form-control" min="20000" id="prix" placeholder="500 000" name="PRIX_JOURNALIER" value="<?php echo $datas['PRIX_JOURNALIER']; ?>">
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('PRIX_JOURNALIER'); ?><span></div>
    </div>
  </div>

  <div class="form-row">
    <div class="form-group col-md-6">
      <label for="inputState">Marque <span style="color:red">*<span></label>
      <select id="inputState" class="form-control" name="MARQUE_ID" value="<?php echo set_value('MARQUE_ID');?>">
        <option selected>-selectionner-</option>
        <?php foreach($marque as $marques){
          if($marques['MARQUE_ID']==$MARQUE_ID) { ?>
            <option selected value="<?=$marques['MARQUE_ID']?>"><?=$marques['DESCRIPTION']?></option>
            <?php } else { ?>
              <option value="<?=$marques['MARQUE_ID']?>"><?=$marques['DESCRIPTION']?></option>
            <?php
            }
            }
            ?>
      </select>
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('MARQUE_ID'); ?><span></div>
    </div>
    <div class="form-group col-md-6">
      <label for="inputZip">Modèle <span style="color:red">*<span></label>
      <select id="inputState" class="form-control" name="MODELE_ID" value="<?php echo set_value('MODELE_ID');?>">
        <option selected>-selectionner-</option>
        <?php foreach ($modele as $modeles){
        if($modeles['MODELE_ID']==$MODELE_ID) { ?>
          <option selected value="<?=$modeles['MODELE_ID']?>"><?=$modeles['DESCRIPTION']?></option>
          <?php } else { ?>
            <option value="<?=$modeles['MODELE_ID']?>"><?=$modeles['DESCRIPTION']?></option>
        <?php
        }
      }
        ?>
      </select>
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('MODELE_ID'); ?><span></div>
    </div>
  </div>

  <div class="form-row">
    <div class="form-group col-md-6">
      <label for="inputState">Type de consommation <span style="color:red">*<span></label>
      <select id="inputState" class="form-control" name="CONSOMMATION_ID" value="<?php echo set_value('CONSOMMATION_ID'); ?>">
      <option selected>-selectionner-</option>
        <?php
        foreach ($consommation as $consommations) {

        if($consommations['CONSOMMATION_ID']==$CONSOMMATION_ID) { ?>
          <option selected value="<?=$consommations['CONSOMMATION_ID']?>"><?=$consommations['DESCRIPTION']?></option>
          <?php } else { ?>
            <option value="<?=$consommations['CONSOMMATION_ID']?>"><?=$consommations['DESCRIPTION']?></option>
          <?php
          }
          }
          ?>
      </select>
    <div class="col-sm-10"><span style="color:red"><?php echo form_error('CONSOMMATION_ID'); ?><span></div>
    </div>
    <div class="form-group col-md-6">
      <label for="PHOTO">Photo du véhicule <span style="color:red">*<span> <img src="<?php echo base_url().'uploads/doc_vehicule/'.$datas['PHOTO'] ?>" width="10%" height="10%"></label>
      <input type="file" class="form-control" id="PHOTO" name="PHOTO" value="<?php $datas['PHOTO']; ?>" accept=".png, .jpeg, .jpg">
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('PHOTO'); ?><span></div>
    </div>
  </div>

  <div class="form-row">
    <div class="form-group col-md-6">
      <label for="CARTE_ROSE">Photo carte rose <span style="color:red">*<span><img src="<?php echo base_url().'uploads/doc_vehicule/'.$datas['CARTE_ROSE'] ?>" width="10%" height="10%"></label>
      <input type="file" class="form-control" id="CARTE_ROSE" name="CARTE_ROSE" value="<?php echo $datas['CARTE_ROSE']; ?>" accept=".png, .jpeg, .jpg">
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('CARTE_ROSE'); ?><span></div>
    </div>
    <div class="form-group col-md-6">
      <label for="CONTTROLE_TECHNIQUE">Photo contrôle technique <span style="color:red">*<span><img src="<?php echo base_url().'uploads/doc_vehicule/'.$datas['CONTTROLE_TECHNIQUE'] ?>" width="10%" height="10%"></label>
      <input type="file" class="form-control" id="CONTTROLE_TECHNIQUE" name="CONTTROLE_TECHNIQUE" value="<?php echo $datas['CONTTROLE_TECHNIQUE']; ?>" accept=".png, .jpeg, .jpg">
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('CONTTROLE_TECHNIQUE'); ?><span></div>
    </div>
  </div>

  <div class="form-row">
    <div class="form-group col-md-6">
      <label for="ASSURANCE">Photo assurance <span style="color:red">*<span><img src="<?php echo base_url().'uploads/doc_vehicule/'.$datas['ASSURANCE'] ?>" width="10%" height="10%"></label>
      <input type="file" class="form-control" id="ASSURANCE" name="ASSURANCE" value="<?php echo $datas['ASSURANCE']; ?>" accept=".png, .jpeg, .jpg">
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('ASSURANCE'); ?><span></div>
    </div>
    <div class="form-group col-md-6">
      <label for="REDOVANCE_ROUTIERE">Photo redevance routière <span style="color:red">*<span><img src="<?php echo base_url().'uploads/doc_vehicule/'.$datas['REDOVANCE_ROUTIERE'] ?>" width="10%" height="10%"></label>
      <input type="file" class="form-control" id="REDOVANCE_ROUTIERE" name="REDOVANCE_ROUTIERE" value="<?php echo $datas['REDOVANCE_ROUTIERE']; ?>" accept=".png, .jpeg, .jpg">
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('REDOVANCE_ROUTIERE'); ?><span></div>
    </div>
  </div>

  <button type="submit" class="btn btn-primary">Modifier</button>
</form>
        </div>
  </div>
  </body>
<?php include VIEWPATH.'includes/footer.php';?>
</html>