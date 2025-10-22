<!DOCTYPE html>
<html lang="en">
<head>
  <?php include VIEWPATH.'includes/header.php'; ?>
</head>
<?php include VIEWPATH.'includes/menu.php'; ?>
<body>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Modification d'un client </h1>
    <a href="<?php echo base_url().'ihm/Clients/'; ?>" class="d-none d-sm-inline-block btn btn-sm btn-danger shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Liste</a>
</div>
  <div class="card shadow mb-4">
    <div class="card-body">
 
<form action="<?php echo base_url().'ihm/Clients/update' ?>" method="post" enctype="multipart/form-data">

<input type="hidden" class="form-control" id="CLIENT_ID" name="CLIENT_ID" value="<?php echo $datas['CLIENT_ID']; ?>">


     <div class="form-group row">
      <label class="col-sm-2">Type <span style="color:red">*<span></label>
        <select class="form-control" name="TYPE_ID" id="TYPE_ID" onchange="getinput()">
        <option selected>-selectionner-</option>
        <?php foreach($type as $types){
          if($types['TYPE_ID']==$TYPE_ID) { ?>
            <option selected value="<?=$types['TYPE_ID']?>"><?=$types['DESCRIPTION']?></option>
            <?php } else { ?>
              <option value="<?=$types['TYPE_ID']?>"><?=$types['DESCRIPTION']?></option>
            <?php
            }
            }
            ?>
      </select>
        
        <div class="col-sm-10"><span style="color:red"><?php echo form_error('TYPE_ID'); ?><span></div>
     </div>

  <div class="form-row">
    <div class="form-group col-md-6">
      <label for="NOM">Nom <span style="color:red">*<span></label>
      <input type="text" class="form-control" id="NOM" placeholder="Socar" name="NOM" value="<?php echo $datas['NOM']; ?>">
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('NOM'); ?><span></div>
    </div>

    <div class="form-group col-md-6" id="PRENOM">
      <label for="PRENOM">Prénom <span style="color:red">*<span></label>
      <input type="text" class="form-control"  placeholder="Vie" name="PRENOM" value="<?php echo $datas['PRENOM']; ?>">
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('PRENOM'); ?><span></div>
    </div>
  </div>


  <div class="form-row">
    <div class="form-group col-md-6">
      <label for="TEL">Téléphone <span style="color:red">*<span></label>
      <input type="text" class="form-control" id="TEL" placeholder="71234450" name="TEL" value="<?php echo $datas['TEL']; ?>">
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('TEL'); ?><span></div>
    </div>

    <div class="form-group col-md-6">
      <label for="EMAIL">Email</label>
      <input type="email" class="form-control"  placeholder="socar@gmail.com" name="EMAIL" value="<?php echo $datas['EMAIL']; ?>">
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('EMAIL'); ?><span></div>
    </div>
  </div>

  <div class="form-row" id="IDENTIFICATION" style="display: none;">
<div class="form-group col-md-6">
  <label for="NIF">NIF</label>
  <input type="text" class="form-control" id="NIF" placeholder="NIF" name="NIF" value="<?php echo $datas['NIF']; ?>">
  <div class="col-sm-10"><span style="color:red"><?php echo form_error('NIF'); ?><span></div>
</div>

<div class="form-group col-md-6">
  <label for="prix">RC </label>
  <input type="text" class="form-control" placeholder="500" name="RC" value="<?php echo $datas['RC']; ?>">
  <div class="col-sm-10"><span style="color:red"><?php echo form_error('RC'); ?><span></div>
</div>
</div>


  <div class="form-row">

    <!-- <div class="form-group col-md-6">
      <label for="prix">Date de naissance <span style="color:red">*<span></label>
      <input type="date" class="form-control" name="DATE_NAISSANCE" value="<?php echo $datas['DATE_NAISSANCE']; ?>" id="dateNaissance" max="<?php echo date('Y-m-d'); ?>" onchange="validerDateNaissance()">
      <div class="col-sm-10" id="erreurdate" style="color:red"><span style="color:red"><?php echo form_error('DATE_NAISSANCE'); ?><span></div>
    </div> -->

  
    <div class="form-group col-md-6" id="CNI">
      <label for="CNI">CNI</label>
      <input type="text" class="form-control" placeholder="CNI" name="CNI" value="<?php echo $datas['CNI']; ?>">
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('CNI'); ?><span></div>
    </div>

    <div class="form-group col-md-6">
  <label for="ADRESSE">Adresse <span style="color:red">*<span></label>
  <input type="text" class="form-control" id="ADRESSE" placeholder="kabondo" name="ADRESSE" value="<?php echo $datas['ADRESSE']; ?>">
  <div class="col-sm-10"><span style="color:red"><?php echo form_error('ADRESSE'); ?><span></div>
</div>
  </div>

<button type="submit" class="btn btn-primary">Modifier</button>
</form>
  </div>
  </div>
  </body>
<?php include VIEWPATH.'includes/footer.php';?>
</html>

<script>
  $(document).ready(function()
  {
    getinput()
   
  });
</script>


<script>

function getinput()
{
  var TYPE = $('#TYPE_ID').val();

  if (TYPE==1) {
   $('#PRENOM').show();
   $('#IDENTIFICATION').hide();
   $('#CNI').show();
  }
  else{
    $('#PRENOM').hide();
    $('#IDENTIFICATION').show();
    $('#CNI').hide();
  }
}

//validation de la date de naissance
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

