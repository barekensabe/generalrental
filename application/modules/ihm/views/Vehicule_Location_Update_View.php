<!DOCTYPE html>
<html lang="en">
<head>
  <?php include VIEWPATH.'includes/header.php'; ?>
</head>
<?php include VIEWPATH.'includes/menu.php'; ?>
<body>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Modification d'une location pour le client <?=$datas['NOM']?> <?=$datas['PRENOM']?></h1>
    <a href="<?php echo base_url().'ihm/Locations/liste'; ?>" class="d-sm-inline-block btn btn-sm btn-danger shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Liste</a>
</div>
  <div class="card shadow mb-4">
    <div class="card-body">
 
<form action="<?php echo base_url().'ihm/Locations/update_location' ?>" method="post" enctype="multipart/form-data">

<input type="hidden" class="form-control" name="LOCATION_DET_ID" value="<?php echo $datas['LOCATION_DET_ID']; ?>">
<input type="hidden" class="form-control" name="VEHICULE_ID" value="<?php echo $datas['VEHICULE_ID']; ?>">
<input type="hidden" class="form-control" name="LOCATION_ID" value="<?php echo $datas['LOCATION_ID']; ?>">

  <div class="form-row">
    <div class="form-group col-md-4">
      <label for="CLIENT_ID">Client <span style="color:red">*<span></label>
      <select id="CLIENT_ID" class="form-control" name="CLIENT_ID" readonly>
        <?php foreach($client as $client){
          if($client['CLIENT_ID']==$CLIENT_ID) { ?>
            <option selected value="<?=$client['CLIENT_ID']?>"><?=$client['NOM'].' '.$client['PRENOM']?></option>
            <?php } else { ?>
              <option value="<?=$client['CLIENT_ID']?>"><?=$client['NOM'].' '.$client['PRENOM']?></option>
            <?php
            }
            }
            ?>
      </select>
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('CLIENT_ID'); ?><span></div>
    </div>

    <div class="form-group col-md-4">
      <label for="CLIENT_ID">Véhicule <span style="color:red">*<span></label>
      <select id="VEHICULE_ID" class="form-control" name="VEHICULE_ID" id="VEHICULE_ID" onchange="getdatas()">
             <option selected>-selectionner-</option>
               <?php foreach($vehicule as $vehicule){
                if($vehicule['VEHICULE_ID']==$VEHICULE_ID) { ?>
                <option selected value="<?=$vehicule['VEHICULE_ID']?>"><?=$vehicule['PLAQUE']?></option>
                <?php } else { ?>
                  <option value="<?=$vehicule['VEHICULE_ID']?>"><?=$vehicule['PLAQUE']?></option>
                 <?php
                }
               }
            ?>
          </select>
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('VEHICULE_ID'); ?><span></div>
    </div>

    <div class="form-group col-md-4">
      <label for="DESTINATION"> Destination<span style="color:red">*<span></label>
      <input type="text" class="form-control" name="DESTINATION" value="<?php echo $datas['DESTINATION']; ?>">
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('DESTINATION'); ?><span></div>
    </div>
  </div>


  <div class="form-row">
  <div class="form-group col-md-4">
      <label for="DEBUT">Date début<span style="color:red">*<span></label>
      <input type="date" class="form-control" name="DEBUT" value="<?= $datas['DEBUT']; ?>">
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('DEBUT'); ?><span></div>
    </div>

    <div class="form-group col-md-4">
      <label for="FIN">Date fin<span style="color:red">*<span></label>
      <input type="date" class="form-control" name="FIN" value="<?php echo $datas['FIN']; ?>">
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('FIN'); ?><span></div>
    </div>

    <div class="form-group col-md-4">
      <label for="PRIX">Prix<span style="color:red">*<span></label>
      <input type="number" class="form-control" name="PRIX" value="<?php echo $datas['PRIX']; ?>">
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('PRIX'); ?><span></div>
    </div>
  </div>

  <div class="form-row">
    <div class="form-group col-md-4">
      <label for="MONTANT_AVANCE">Montant avance</label>
      <input type="number" class="form-control" name="MONTANT_AVANCE" value="<?php echo $datas['MONTANT_AVANCE']; ?>">
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('MONTANT_AVANCE'); ?><span></div>
    </div>

    <div class="form-group col-md-4">
      <label for="STATUT_LOC_ID ">Statut <span style="color:red">*<span></label>
      <select id="STATUT_LOC_ID " class="form-control" name="STATUT_LOC_ID">
        <?php foreach($statut as $statut){
          if($statut['STATUT_LOC_ID']==$STATUT_LOC_ID ) { ?>
            <option selected value="<?=$statut['STATUT_LOC_ID']?>"><?=$statut['DESCRIPTION']?></option>
            <?php } else { ?>
              <option value="<?=$statut['STATUT_LOC_ID']?>"><?=$statut['DESCRIPTION']?></option>
            <?php
            }
            }
            ?>
      </select>
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('STATUT_LOC_ID'); ?><span></div>
    </div>

    <!--<div class="form-group col-md-4">-->
    <!--  <label for="MOTIF"> Motif<span style="color:red">*<span></label>-->
    <!--  <input type="text" class="form-control" name="MOTIF" >-->
    <!--  <div class="col-sm-10"><span style="color:red"><?php echo form_error('MOTIF'); ?><span></div>-->
    <!--</div>-->


   </div>



  <button type="submit" class="btn btn-primary">Modifier</button>
</form>
        </div>
  </div>
  </body>
<?php include VIEWPATH.'includes/footer.php';?>
</html>