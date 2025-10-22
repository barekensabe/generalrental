<!DOCTYPE html>
<html lang="en">
<head>
  <?php include VIEWPATH.'includes/header.php'; ?>
</head>
<?php include VIEWPATH.'includes/menu.php'; ?>
<body>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Modification d'une dépense</h1>
    <a href="<?php echo base_url().'entretien/Entretien/'; ?>" class="d-sm-inline-block btn btn-sm btn-danger shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Liste</a>
</div>
  <div class="card shadow mb-4">
    <div class="card-body">
 
  <form action="<?php echo base_url().'entretien/Entretien/update' ?>" method="post" enctype="multipart/form-data">

  <input type="hidden" class="form-control" id="ENTRETIEN_ID" name="ENTRETIEN_ID" value="<?php echo $datas['ENTRETIEN_ID']; ?>">

  <div class="form-group row">
      <label class="col-sm-2 col-form-label">Type dépense<span style="color:red">*<span></label>
         <div class="col-sm-10">
      <select  class="form-control" name="TYPE_ENTRETIEN_ID" id="TYPE_ENTRETIEN_ID" onchange="getinput()">
      <option selected>-selectionner-</option>
        <?php
        foreach ($type_entretien as $type_entretien) {

        if($type_entretien['TYPE_ENTRETIEN_ID']==$TYPE_ENTRETIEN_ID) { ?>
          <option selected value="<?=$type_entretien['TYPE_ENTRETIEN_ID']?>"><?=$type_entretien['DESCRIPTION']?></option>
          <?php } else { ?>
            <option value="<?=$type_entretien['TYPE_ENTRETIEN_ID']?>"><?=$type_entretien['DESCRIPTION']?></option>
          <?php
          }
          }
          ?>
      </select>
  </div>
    <div class="col-sm-10"><span style="color:red"><?php echo form_error('TYPE_ENTRETIEN_ID'); ?><span></div>
    </div>


  <div class="form-group row" id="VEHICULE_ID" style="display:none">
    <label class="col-sm-2 col-form-label">Véhicule<span style="color:red">*<span></label>
         <div class="col-sm-10">
      <select  class="form-control" name="VEHICULE_ID" >
      <option selected>--Sélectionner--</option>
        <?php
        foreach ($vehicules as $vehicule) {

        if($vehicule['VEHICULE_ID']==$VEHICULE_ID) { ?>
          <option selected value="<?=$vehicule['VEHICULE_ID']?>"><?=$vehicule['MARQUE'].'-'.$vehicule['MODELE'].'-'.$vehicule['PLAQUE'].'-'.$vehicule['CONSOMMATION']?></option>
          <?php } else { ?>
            <option value="<?=$vehicule['VEHICULE_ID']?>"><?=$vehicule['MARQUE'].'-'.$vehicule['MODELE'].'-'.$vehicule['PLAQUE'].'-'.$vehicule['CONSOMMATION']?></option>
          <?php
          }
          }
          ?>
      </select>
    </div>
    <div class="col-sm-10"><span style="color:red"><?php echo form_error('VEHICULE_ID'); ?><span></div>
    </div>


    <div class="form-group row" id="CHAUFFEUR" style="display:none">
    <label class="col-sm-2 col-form-label">Chauffeur<span style="color:red">*<span></label>
         <div class="col-sm-10">
         <select id="CHAUFFEUR_ID" class="form-control" name="CHAUFFEUR_ID" value="<?php echo set_value('CHAUFFEUR_ID');?>">
        <option selected>--sélectionner--</option>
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
    </div>
    <div class="col-sm-10"><span style="color:red"><?php echo form_error('VEHICULE_ID'); ?><span></div>
    </div>


         <div class="form-group row"  id="divlilometrage" style="display:none">
                <label class="col-sm-2 col-form-label">kilométrage de retour <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="number" class="form-control" id="KILOMETRAGE" name="KILOMETRAGE" placeholder="1245" value="<?php echo $datas['KILOMETRAGE_RETOUR']; ?>"></div>
                <div class="col-sm-10"><span style="color:red"><?php echo form_error('KILOMETRAGE'); ?><span></div>
            </div>


            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Prix <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="number" class="form-control" name="PRIX" placeholder="0" value="<?php echo $datas['PRIX']; ?>"></div>
                <div class="col-sm-10"><span style="color:red"><?php echo form_error('PRIX'); ?><span></div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Date de dépense <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="date" max="<?=date('Y-m-d')?>" class="form-control" id="DATE_ACTION" name="DATE_ACTION" value="<?php echo $datas['DATE_ACTION']; ?>" onchange="getDatesuivant()"></div>
                <div class="col-sm-10"><span style="color:red"><?php echo form_error('DATE_ACTION'); ?><span></div>
              </div>

              <div class="form-group row"  id="ECHEANCE" style="display:none">
                <label class="col-sm-2 col-form-label">Date echéance <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="date"  class="form-control" id="NEXTYEAR" name="ECHEANCE" value="<?php echo $datas['ECHEANCE']; ?>"></div>
              </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Preuve <span style="color:red">*<span></label>
                <div class="col-sm-10"><input type="file" class="form-control" name="FACTURE" accept=".png, .jpeg, .jpg"></div>
                <div class="col-sm-10"><span style="color:red"><?php echo form_error('FACTURE'); ?><span></div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Commentaire <span style="color:red">*<span></label>
                <div class="col-sm-10"><textarea class="form-control" name="COMMENTAIRE" placeholder="ok" ><?php echo $datas['COMMENTAIRE']; ?> </textarea></div>
                <div class="col-sm-10"><span style="color:red"><?php echo form_error('COMMENTAIRE'); ?><span></div>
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

<script>
  
  $(document).ready(function()
  {
    getinput()
  });
</script>

<script>
function getinput()
  {
var typeentretien=$('#TYPE_ENTRETIEN_ID').val()
if (typeentretien==2 || typeentretien==3) {
  $('#ECHEANCE').show()
  $('#divlilometrage').hide()
  $('#CHAUFFEUR').hide()
  $('#VEHICULE_ID').show()
  }
else if (typeentretien==1) {
  $('#ECHEANCE').hide()
  $('#divlilometrage').show()
  $('#CHAUFFEUR').hide()
  $('#VEHICULE_ID').show()
  }
  else if (typeentretien==6) {
  $('#ECHEANCE').hide()
  $('#divlilometrage').hide()
  $('#CHAUFFEUR').show()
  $('#VEHICULE_ID').hide()
  }
  else if (typeentretien==7) {
  $('#ECHEANCE').hide()
  $('#divlilometrage').hide()
  $('#CHAUFFEUR').hide()
  $('#VEHICULE_ID').hide()
  }

else{
  $('#ECHEANCE').hide()
  $('#divlilometrage').hide()
  $('#CHAUFFEUR').hide()
  $('#VEHICULE_ID').show()
}
  };
</script>

<script>

    function getNextYearDate(date) {
    const currentYear = date.getFullYear();
    const currentMonth = date.getMonth();
    const currentDate = date.getDate();

    const nextYearDate = new Date(currentYear + 1, currentMonth, currentDate);

    return nextYearDate;
}

function getDatesuivant()
{
// Exemple d'utilisation de la fonction
var datesaisie=$('#DATE_ACTION').val()
const maDate = new Date(datesaisie);
const dateAnneeSuivante = getNextYearDate(maDate);
const dateObj = new Date(dateAnneeSuivante);
const jours = dateObj.getDate().toString().padStart(2, '0');
const mois = (dateObj.getMonth() + 1).toString().padStart(2, '0'); // Les mois commencent à 0
const annee = dateObj.getFullYear();
const heures = dateObj.getHours().toString().padStart(2, '0');
const minutes = dateObj.getMinutes().toString().padStart(2, '0');
const secondes = dateObj.getSeconds().toString().padStart(2, '0');
const dateFormatee = `${annee}-${mois}-${jours}`;
$('#NEXTYEAR').val(dateFormatee);
}

</script>









