<!DOCTYPE html>
<html lang="en">
<head>
  <?php include VIEWPATH.'includes/header.php'; ?>
</head>
<?php include VIEWPATH.'includes/menu.php'; ?>
<body>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Liste des locations</h1>
    <a href="<?php echo base_url().'ihm/Locations/location'; ?>" class="d-sm-inline-block btn btn-sm btn-danger shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Nouveau</a>
</div>

    
<div class="card shadow mb-4">
    <div class="card-body">
     <div class="table-responsive">
<form id="monFormulaire" action="<?php echo base_url().'ihm/Locations/liste'; ?>" method="post">
  <div class="form-row">

    <div class="form-group col-md-3">
      <label for="inputPassword4">Client</label>
      <select id="CLIENT_ID" class="form-control" name="CLIENT_ID" id="CLIENT_ID" onchange="getdatas()">
        <option value=''>-selectionner-</option>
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
    </div>

    <div class="form-group col-md-3">
      <label for="DEBUT">Date début</label>
      <input type="date" class="form-control" name="DEBUT" id="DEBUT" value="<?php echo set_value('DEBUT'); ?>" onchange="getdatas()">
    
    </div>

    <div class="form-group col-md-3">
      <label for="FIN">Date fin</label>
      <input type="date" class="form-control" name="FIN" id="FIN" value="<?php echo set_value('FIN'); ?>" max="<?=date('Y-m-d')?>" onchange="getdatas()">
     
    </div>


  </div>

</form>
            <table class="table table-bordered table-hover table-striped" id="mytable">
            <?=$this->session->flashdata('msg');?>
            <thead>
                    <tr>
                      <th>#</th>
                      <th>Client</th>
                      <th>Montant</th>
                      <th>Avance</th>
                      <th>Reste</th>
                      <th>Devise</th>
                      <th>Utilisateur</th>
                      <th>Statut</th>
                      <th>Date</th>
                      <th>Véhicule</th>
                      <th>Actions</th>
                      
                    </tr>
                  </thead>

            </table>
        </div>
    </div>
</div>

</body>
<?php include VIEWPATH.'includes/footer.php';?>
</html>

<script>
  $('#msg').delay('slow').fadeOut(10000);
  $(document).ready(function()
  {
    //getinput()
    var row_count ="1000000";

    var CLIENT_ID = $('#CLIENT_ID').val()
    var client=0;
    if (CLIENT_ID!='') {
      client=CLIENT_ID;
    }

    var DEBUT = $('#DEBUT').val()
    var debut=0;
    if (DEBUT!='') {
      debut=DEBUT;
    }

    var FIN = $('#FIN').val()
    var fin=0;
    if (FIN!='') {
      fin=FIN;
    }

    $("#mytable").DataTable({
      "processing":true,
      "destroy" : true,
      "serverSide":true,
      "order":[],
      "ajax":{
        url: "<?php echo base_url('ihm/Locations/Listinglocations/');?>"+client+"/"+debut+"/"+fin,
        type:"POST",
      },
      lengthMenu: [[10,50, 100, row_count], [10,50, 100, "All"]],
      pageLength: 10,
      "columnDefs":[{
        "targets":[],
        "orderable":false
      }],

      dom: 'Bfrtlip',
      buttons: [
      'pdf', 'print'
      ],
      language: {
        "sProcessing":     "Traitement en cours...",
        "sSearch":         "Rechercher&nbsp;:",
        "sLengthMenu":     "Afficher _MENU_ &eacute;l&eacute;ments",
        "sInfo":           "Affichage de l'&eacute;l&eacute;ment _START_ &agrave; _END_ sur _TOTAL_ &eacute;l&eacute;ments",
        "sInfoEmpty":      "Affichage de l'&eacute;l&eacute;ment 0 &agrave; 0 sur 0 &eacute;l&eacute;ment",
        "sInfoFiltered":   "(filtr&eacute; de _MAX_ &eacute;l&eacute;ments au total)",
        "sInfoPostFix":    "",
        "sLoadingRecords": "Chargement en cours...",
        "sZeroRecords":    "Aucun &eacute;l&eacute;ment &agrave; afficher",
        "sEmptyTable":     "Aucune donn&eacute;e disponible dans le tableau",
        "oPaginate": {
          "sFirst":      "Premier",
          "sPrevious":   "Pr&eacute;c&eacute;dent",
          "sNext":       "Suivant",
          "sLast":       "Dernier"
        },
        "oAria": {
          "sSortAscending":  ": activer pour trier la colonne par ordre croissant",
          "sSortDescending": ": activer pour trier la colonne par ordre d&eacute;croissant"
        }
      }

    });
  });

  function getdatas()
  {
    var formulaire = document.getElementById('monFormulaire');
    formulaire.submit();
  }

</script>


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

