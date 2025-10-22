<!DOCTYPE html>
<html lang="en">
<head>
  <?php include VIEWPATH.'includes/header.php'; ?>
</head>
<?php include VIEWPATH.'includes/menu.php'; ?>
<body>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Traitement d'une location de <?=$client['NOM']?> <?=$client['PRENOM']?></h1>
    <a href="<?php echo base_url().'ihm/Locations/liste'; ?>" class="d-sm-inline-block btn btn-sm btn-danger shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Liste</a>
</div>
  <div class="card shadow mb-4">
    <div class="card-body">
 
<form action="<?php echo base_url().'pdf/Pdf/index' ?>" method="post" enctype="multipart/form-data" target="_blank">

<input type='hidden' id='LOCATION_ID' name='LOCATION_ID' value='<?=$client['LOCATION_ID']?>'>
                 
  <div class="form-row">


    <div class="form-group col-md-3">
    <label for='CATEGORIE'>Catégorie <span style='color:red'>*</span> </label>
                          <select class='form-control' name='CATEGORIE' id='CATEGORIE' onchange='getinput()' required>
                          <option value=''>--Selectionner--</option>
                          <option value='0'>Proforma</option>
                          <option value='1'>Facture</option>
                          </select>
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('CATEGORIE'); ?><span></div>
    </div>


    <div class="form-group col-md-3">
    <label for='NUMERO'>Numéro <span style='color:red'>*</span></label>
    <input class='form-control' type='text' id='NUMERO' name='NUM' value='' required>
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('NUM'); ?><span></div>
    </div>


  <div class="form-group col-md-3" id='divnumero' style="display: none;">

                <label for='NUM_BON'>Numéro du bon de commande <span style='color:red'>*</span></label>
               <input class='form-control' type='text' id='NUM_BON' name='NUM_BON' value='N/A' required>
            
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('NUM_BON'); ?><span></div>
    </div>
    </div>


    <div class="form-group col-md-3">
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    </div>


        


  
</form>
        </div>
  </div>
  </body>
<?php include VIEWPATH.'includes/footer.php';?>
</html>

<script>
function getinput()
  {

var categorie=$('#CATEGORIE').val();
var locationid=$('#LOCATION_ID').val()
if (categorie==1) {
  $('#divnumero').show()
  }
else{
  $('#divnumero').hide()
  }

  $.post('<?php echo base_url();?>ihm/Locations/getnumero',
  {
    categorie:categorie,locationid:locationid
   },
    function(data)
    {
    $('#NUMERO').val(data);
    });
  };



</script>