<!DOCTYPE html>
<html lang="en">
<head>

<!-- buttons -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.1/css/buttons.dataTables.min.css">


<?php include VIEWPATH.'includes/header.php'; ?>
</head>
<?php include VIEWPATH.'includes/menu.php'; ?>
<body>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Liste des dépenses</h1>
    <a href="<?php echo base_url().'entretien/Entretien/add'; ?>" class="d-sm-inline-block btn btn-sm btn-danger shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Nouveau</a>
</div>
    
<div class="card shadow mb-4">
    <div class="card-body">

  <ul class="nav nav-tabs" id="myTab" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="vehicule-tab" data-toggle="tab" data-target="#vehicule" type="button" role="tab" aria-controls="vehicule" aria-selected="true">Véhicules</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="chauffeur-tab" data-toggle="tab" data-target="#chauffeur" type="button" role="tab" aria-controls="chauffeur" aria-selected="false">Chauffeurs</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="autres-tab" data-toggle="tab" data-target="#autres" type="button" role="tab" aria-controls="autres" aria-selected="false">Autres</button>
  </li>
</ul>

<div class="tab-content" id="myTabContent">
<!-- vehicules -->
<div class="tab-pane fade show active" id="vehicule" role="tabpanel" aria-labelledby="vehicule-tab">

        <div class="table-responsive">

  <form id="monFormulaire" action="<?php echo base_url().'entretien/Entretien'; ?>" method="post">
  <div class="form-row">
    <div class="form-group col-md-3">
      <label for="inputEmail4">Véhicule</label>
      <select id="VEHICULE_ID" class="form-control" name="VEHICULE_ID" id="VEHICULE_ID" onchange="getvehicule()">
        <option value=''>-selectionner-</option>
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
    </div>
    <div class="form-group col-md-3">
      <label for="inputPassword4">Type de dépense</label>
      <select  class="form-control" name="TYPE_ENTRETIEN_ID" id="TYPE_ENTRETIEN_ID" onchange="getvehicule()">
      <option value=''>-selectionner-</option>
        <?php
        foreach ($depenses as $type_entretien) {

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

    <div class="form-group col-md-3">
      <label for="DEBUT">Date début</label>
      <input type="date" class="form-control" name="DEBUT" id="DEBUT" value="<?php echo set_value('DEBUT'); ?>" onchange="getvehicule()">
    </div>

    <div class="form-group col-md-3">
      <label for="FIN">Date fin</label>
      <input type="date" class="form-control" name="FIN" id="FIN" value="<?php echo set_value('FIN'); ?>" max="<?=date('Y-m-d')?>" onchange="getvehicule()">
    </div>
  </div>

</form>



            <table class="table table-bordered table-hover table-striped" id="mytable">
            <?=$this->session->flashdata('msg');?>
            <thead>
                    <tr>
                      <th style="width: 2px">#</th>
                      <th>VEHICULE</th>
                      <th>TYPE</th>
                      <th>PRIX&nbsp;&nbsp;</th>
                      <th>DATE</th>
                      <th>UTILISATEUR</th>
                      <th>ENREGISTRE</th>
                      <th>STATUT</th>
                      <th>FACTURE</th>
                      <th>ACTIONS</th>
                    </tr>
                  </thead>

              <tfoot>
            <tr>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            </tr>
        </tfoot>

            </table>
        </div>
      </div>

<!-- chauffeurs -->
<div class="tab-pane fade" id="chauffeur" role="tabpanel" aria-labelledby="chauffeur-tab">

<div class="table-responsive">


<form id="monFormulaire" action="<?php echo base_url().'entretien/Entretien'; ?>" method="post">
  <div class="form-row">
    <div class="form-group col-md-4">
      <label for="inputEmail4">Chauffeur</label>
      <select id="CHAUFFEUR_ID" class="form-control" name="CHAUFFEUR_ID" value="<?php echo set_value('CHAUFFEUR_ID');?>" onchange="getchauffeur()">
        <option value=''>-selectionner-</option>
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


    <div class="form-group col-md-4">
      <label for="DEBUT">Date début</label>
      <input type="date" class="form-control" name="DEBUTC" id="DEBUTC" value="<?php echo set_value('DEBUTC'); ?>" onchange="getchauffeur()">
    </div>

    <div class="form-group col-md-4">
      <label for="FIN">Date fin</label>
      <input type="date" class="form-control" name="FINC" id="FINC" value="<?php echo set_value('FINC'); ?>" max="<?=date('Y-m-d')?>" onchange="getchauffeur()">
    </div>
  </div>

</form>



    <table class="table table-bordered table-hover table-striped" id="mytablechauffeur">
    <?=$this->session->flashdata('msg');?>
    <thead>
            <tr>
              <th style="width: 2px">#</th>
              <th>CHAUFFEUR</th>
              <th>TYPE</th>
              <th>PRIX&nbsp;&nbsp;</th>
              <th>DATE</th>
              <th>UTILISATEUR</th>
              <th>COMMENTAIRE</th>
              <th>ENREGISTRE</th>
              <th>STATUT</th>
              <th>FACTURE</th>
              <th>ACTIONS</th>
              
            </tr>
          </thead>

          <tfoot>
            <tr>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            </tr>
        </tfoot>

    </table>
</div>
</div>

<!-- autres depenses -->
<div class="tab-pane fade" id="autres" role="tabpanel" aria-labelledby="autres-tab">

<div class="table-responsive">


<form id="monFormulaire" action="<?php echo base_url().'entretien/Entretien'; ?>" method="post">
  <div class="form-row">

    <div class="form-group col-md-6">
      <label for="DEBUT">Date début</label>
      <input type="date" class="form-control" name="DEBUTA" id="DEBUTA" value="<?php echo set_value('DEBUTA'); ?>" onchange="getautre()">
    </div>

    <div class="form-group col-md-6">
      <label for="FIN">Date fin</label>
      <input type="date" class="form-control" name="FINA" id="FINA" value="<?php echo set_value('FINA'); ?>" max="<?=date('Y-m-d')?>" onchange="getautre()">
    </div>
  </div>

</form>


    <table class="table table-bordered table-hover table-striped" id="mytableautres">
    <?=$this->session->flashdata('msg');?>
    <thead>
            <tr>
              <th style="width: 2px">#</th>
              <th>TYPE</th>
              <th>COMMENTAIRE</th>
              <th>PRIX&nbsp;&nbsp;</th>
              <th>DATE</th>
              <th>UTILISATEUR</th>
              <th>ENREGISTRE</th>
              <th>STATUT</th>
              <th>FACTURE</th>
              <th>ACTIONS</th>
              
            </tr>
          </thead>

          <tfoot>
            <tr>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            </tr>
        </tfoot>

    </table>
</div>
</div>

</div>


  </div>
</div>

</body>
<?php include VIEWPATH.'includes/footer.php';?>
</html>

<script type="text/javascript">
 $('#msg').delay('slow').fadeOut(10000);
$(document).ready(function(){
  getvehicule();
  getchauffeur();
  getautre();
});
</script>

<script>
function getvehicule(){
    var row_count ="1000000";
    var VEHICULE_ID = $('#VEHICULE_ID').val()
    var vehicule=0;
    if (VEHICULE_ID!='') {
    vehicule=VEHICULE_ID;
    }
    var TYPE_ENTRETIEN_ID = $('#TYPE_ENTRETIEN_ID').val()
    var client=0;
    if (TYPE_ENTRETIEN_ID!='') {
      client=TYPE_ENTRETIEN_ID;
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

      footerCallback: function ( row, data, start, end, display ) {
            var api = this.api(), data;
 
            // Remove the formatting to get integer data for summation
            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
 
            // Total over all pages
            total = api
                .column( 3 )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
 
            // Total over this page
            pageTotal = api
                .column( 3, { page: 'current'} )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
 
            // Update footer
            $( api.column( 3 ).footer() ).html(
                ''+pageTotal +' / '+ total +' FBU'
            );
        },


      "processing":true,
      "destroy" : true,
      "serverSide":true,
      "order":[],
      "ajax":{
        url:"<?php echo base_url('entretien/Entretien/Listing/');?>"+vehicule+"/"+client+"/"+debut+"/"+fin,
        type:"POST",
      },
      lengthMenu: [[10,50, 100, row_count], [10,50, 100, "All"]],
      pageLength: 5,
      "columnDefs":[{
        "targets":[],
        "orderable":false
      }],

      dom: 'Bfrtlip',
      buttons: [
      'excel', 'pdf', 'print'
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
  }
</script>

<script>
function getchauffeur(){
  $('#msg').delay('slow').fadeOut(10000);
    var row_count ="1000000";

    var CHAUFFEUR_ID = $('#CHAUFFEUR_ID').val()
    var chauf=0;
    if (CHAUFFEUR_ID!='') {
      chauf=CHAUFFEUR_ID;
    }

    var DEBUT = $('#DEBUTC').val()
    var debut=0;
    if (DEBUT!='') {
      debut=DEBUT;
    }

    var FIN = $('#FINC').val()
    var fin=0;
    if (FIN!='') {
      fin=FIN;
    }

    $("#mytablechauffeur").DataTable({

      footerCallback: function ( row, data, start, end, display ) {
            var api = this.api(), data;
 
            // Remove the formatting to get integer data for summation
            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
 
            // Total over all pages
            total = api
                .column( 3 )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
 
            // Total over this page
            pageTotal = api
                .column( 3, { page: 'current'} )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
 
            // Update footer
            $( api.column( 3 ).footer() ).html(
                ''+pageTotal +' / '+ total +' FBU'
            );
        },

      "processing":true,
      "destroy" : true,
      "serverSide":true,
      "order":[],
      "ajax":{
        url:"<?php echo base_url('entretien/Entretien/listingdepenseschauffeur/');?>"+chauf+"/"+debut+"/"+fin,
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
      'excel', 'pdf', 'print'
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
  }
</script>


<script>
function getautre()
  {
    $('#msg').delay('slow').fadeOut(10000);
    var row_count ="1000000";

    var DEBUT = $('#DEBUTA').val()
    var debut=0;
    if (DEBUT!='') {
      debut=DEBUT;
    }

    var FIN = $('#FINA').val()
    var fin=0;
    if (FIN!='') {
      fin=FIN;
    }

    $("#mytableautres").DataTable({

      footerCallback: function ( row, data, start, end, display ) {
            var api = this.api(), data;
 
            // Remove the formatting to get integer data for summation
            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
 
            // Total over all pages
            total = api
                .column( 3 )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
 
            // Total over this page
            pageTotal = api
                .column( 3, { page: 'current'} )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
 
            // Update footer
            $( api.column( 3 ).footer() ).html(
                ''+pageTotal +' / '+ total +' FBU'
            );
        },


      "processing":true,
      "destroy" : true,
      "serverSide":true,
      "order":[],
      "ajax":{
        url:"<?php echo base_url('entretien/Entretien/listingautresdepenses/');?>"+debut+"/"+fin,
        type:"POST",
      },
      lengthMenu: [[10,50, 100, row_count], [10,50, 100, "All"]],
      pageLength: 10,
      "columnDefs":[{
        "targets":[],
        "orderable":false
      }],

      dom: 'Bfrtip',
      buttons: [
                    'excel', 'pdf', 'print'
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
  }

  function getdatas()
  {
    var formulaire = document.getElementById('monFormulaire');
    formulaire.submit();
  }

</script>

<script src="https://code.jquery.com/jquery-3.3.1.js"></script>
  <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/1.6.1/js/dataTables.buttons.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.flash.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
  <script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.html5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.print.min.js"></script>








