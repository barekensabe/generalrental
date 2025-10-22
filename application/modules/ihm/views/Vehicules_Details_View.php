<!DOCTYPE html>
<html lang="en">
<head>
  <?php include VIEWPATH.'includes/header.php'; ?>
</head>
<?php include VIEWPATH.'includes/menu.php'; ?>
<body>


  <!-- Content Row -->
  <div class="row">

  <input class="form-control" type="hidden" name="VEHICULE_ID" id="VEHICULE_ID" value="<?=$datas['VEHICULE_ID'];?>">

    <!-- Jumlah Mobil -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-primary shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><?=$datas['VEHICULE']?></div>
              <div class="h5 mb-0 font-weight-bold text-gray-800"><?=$datas['PLAQUE'] ?></div>
            </div>
            <div class="col-auto">
              <i class="fas fa-car fa-2x text-gray-500"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Jumlah Kostumer -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-info shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Clients</div>
              <div class="row no-gutters align-items-center">
                <div class="col-auto">
                  <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?=$datasclients['NBR_CLIENT'] ?></div>
                </div>
              </div>
            </div>
            <div class="col-auto">
              <i class="fas fa-users fa-2x text-gray-500"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Jumlah Transaksi -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-success shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Locations Terminées</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800"><?=$dataslocations['NBR'].' / '.number_format($dataslocations['MONTANT'], 0, '', ' '); ?></div>
            </div>
            <div class="col-auto">
              <i class="fas fa-money-bill-alt fa-2x text-gray-500"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Transaksi Selesai -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-danger shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Dépenses</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800"><?=$entretiens['NBR'].' / '.number_format($entretiens['MONTANT'], 0, '', ' '); ?></div>
            </div>
            <div class="col-auto">
              <i class="fas fa-check-double fa-2x text-gray-500"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Content Row -->

  <div class="row">

    
    
    <!-- Status Mobil -->
    <div class="col-6">
      <div class="card shadow mb-4">
        <!-- Card Header - Dropdown -->
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-danger">Documents</h6>
        
        </div>
        <!-- Card Body -->
        <ul class="list-group list-group-flush">
 <a href="#" class="list-group-item list-group-item-action" data-toggle="modal" data-target="#carterose"><i class="fas fa-car" data-toggle="modal" data-target="#carterose"></i> Carte Rose </a>
 <a href="admin/mobil" class="list-group-item list-group-item-action" data-toggle="modal" data-target="#controle"><i class="fas fa-car" data-toggle="modal" data-target="#controle"></i> Contrôle technique </a>
     </ul>
      </div>
    </div>

  
       <!-- Status Kostumer -->
    <div class="col-6">
      <div class="card shadow mb-4">
        <!-- Card Header - Dropdown -->
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-danger">Autres documents</h6>
       
        </div>
        <!-- Card Body -->
        
  <ul class="list-group list-group-flush">
 <a href="admin/mobil" class="list-group-item list-group-item-action" data-toggle="modal" data-target="#assurance"><i class="fas fa-car" data-toggle="modal" data-target="#assurance"></i> Assurance </a>
 <a href="admin/mobil" class="list-group-item list-group-item-action" data-toggle="modal" data-target="#redovance"><i class="fas fa-car" data-toggle="modal" data-target="#redovance"></i> Redevance routière </a>       
  </ul>
        
      </div>
    </div>

        
  </div> <!-- Row ends ---->

  <!-- BEGIN TABS -->

  <ul class="nav nav-tabs" id="myTab" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="location-tab" data-toggle="tab" data-target="#location" type="button" role="tab" aria-controls="location" aria-selected="true">Locations</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="entretien-tab" data-toggle="tab" data-target="#entretien" type="button" role="tab" aria-controls="entretien" aria-selected="false">Entretiens</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="chauffeur-tab" data-toggle="tab" data-target="#chauffeur" type="button" role="tab" aria-controls="chauffeur" aria-selected="false">Chauffeurs</button>
  </li>
</ul>

<div class="tab-content" id="myTabContent">
  <div class="tab-pane fade show active" id="location" role="tabpanel" aria-labelledby="location-tab">
         <div class="card-body">
              <div class="table-responsive">
                <table class="table table-hover" id="listelocation" width="100%">
                  <thead>
                    <tr>
                    <th>#</th>
                      <th>Véhicule</th>
                      <th>Client</th>
                      <th>Destination</th>
                      <th>Période</th>
                      <th>Montant</th>
                      <th>Utilisateur</th>
                      <th>Statut</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                </table>
              </div>
            </div>
    </div>


  <div class="tab-pane fade" id="entretien" role="tabpanel" aria-labelledby="entretien-tab">

  <div class="card-body">
              <div class="table-responsive">
                <table class="table table-hover" id="listeentretien" width="100%">
                  <thead>
                    <tr>
                    <th>#</th>
                    <th>Véhicule </th>
                      <th>Type</th>
                      <th>Prix</th>
                      <th>Date</th>
                      <th>Facture</th>
                      <th>Utilisateur</th>
                    </tr>
                  </thead>
                </table>
              </div>
            </div>
  </div>

  <div class="tab-pane fade" id="chauffeur" role="tabpanel" aria-labelledby="chauffeur-tab">

  <div class="table-responsive">
                <table class="table table-hover" id="listechauffeur" width="100%">
                  <thead>
                    <tr>
                    <th>#</th>
                      <th>Nom&nbsp;&&nbsp;Prénom</th>
                      <th>Véhicule </th>
                      <th>Téléphone </th>
                      <th>Adresse</th>
                      <th>Début</th>
                      <th>Fin</th>
                      <th>Utilisateur</th>
                      <th>Statut</th>
                    </tr>
                  </thead>
                </table>
              </div>
            </div>
</div>
  

<!-- TABS END -->

  <!-- Modal carte rose -->
  <div class="modal fade" id="carterose" tabindex="-1" role="dialog" aria-labelledby="carteroseLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                         <div class="modal-content">
                           <div class="modal-header">
                             <h5 class="modal-title" id="exampleModalLabel">La carte rose </h5>
                             <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                               <span aria-hidden="true">&times;</span>
                             </button>
                           </div>
                           <div class="modal-body">
                           <img src="<?php echo base_url().'uploads/doc_vehicule/'.$datas['CARTE_ROSE'] ?>" width="100%" height="80%">
                           </div>
                           <div class="modal-footer">
                             <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                           </div>
                         </div>
                       </div>
                  </div>

    <!-- Modal controle technique -->
    <div class="modal fade" id="controle" tabindex="-1" role="dialog" aria-labelledby="controleLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                         <div class="modal-content">
                           <div class="modal-header">
                             <h5 class="modal-title" id="exampleModalLabel">Controle technique </h5>
                             <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                               <span aria-hidden="true">&times;</span>
                             </button>
                           </div>
                           <div class="modal-body">
                           <img src="<?php echo base_url().'uploads/doc_vehicule/'.$datas['CONTTROLE_TECHNIQUE'] ?>" width="100%" height="80%">
                           </div>
                           <div class="modal-footer">
                             <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                           </div>
                         </div>
                       </div>
                  </div>

    <!-- Modal assurance -->
    <div class="modal fade" id="assurance" tabindex="-1" role="dialog" aria-labelledby="assuranceLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                         <div class="modal-content">
                           <div class="modal-header">
                             <h5 class="modal-title" id="exampleModalLabel">L'assurance </h5>
                             <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                               <span aria-hidden="true">&times;</span>
                             </button>
                           </div>
                           <div class="modal-body">
                           <img src="<?php echo base_url().'uploads/doc_vehicule/'.$datas['ASSURANCE'] ?>" width="100%" height="80%">
                           </div>
                           <div class="modal-footer">
                             <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                           </div>
                         </div>
                       </div>
                  </div>

      <!-- Modal redovance -->
      <div class="modal fade" id="redovance" tabindex="-1" role="dialog" aria-labelledby="redovanceLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                         <div class="modal-content">
                           <div class="modal-header">
                             <h5 class="modal-title" id="exampleModalLabel">Redevance routière </h5>
                             <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                               <span aria-hidden="true">&times;</span>
                             </button>
                           </div>
                           <div class="modal-body">
                           <img src="<?php echo base_url().'uploads/doc_vehicule/'.$datas['REDOVANCE_ROUTIERE'] ?>" width="100%" height="80%">
                           </div>
                           <div class="modal-footer">
                             <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                           </div>
                         </div>
                       </div>
                  </div>


</body>
<?php include VIEWPATH.'includes/footer.php';?>
</html>

<script>
  var table;
  $(document).ready(function() {
    var row_count ="1000000";
    var id = $('#VEHICULE_ID').val()
    var vehicule=0
    var client=0
    var debut=0
    var fin=0
    table=$("#listelocation").DataTable({
      "destroy" : true,
      "processing":true,
      "serverSide":true,
      "oreder":[[ 1, 'asc' ]],
      "ajax":{
        url: "<?php echo base_url('ihm/Vehicules/Listing_locatios/');?>"+id +"/"+vehicule+"/"+client+"/"+debut+"/"+fin,
        type:"POST",
        data : { },
        beforeSend : function() {
        }
      },
      lengthMenu: [[10,50, 100, -1], [10,50, 100, "All"]],
      pageLength: 10,
      "columnDefs":[{
        "targets":[],
        "orderable":false
      }],
      dom: 'Bfrtlip',
      buttons: [],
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

    $('#msg').delay(3000).hide('slow');

  });
</script>


<script>
  var table;
  $(document).ready(function() {
    var row_count ="1000000";
    var id = $('#VEHICULE_ID').val()
    table=$("#listeentretien").DataTable({
      "destroy" : true,
      "processing":true,
      "serverSide":true,
      "oreder":[[ 1, 'asc' ]],
      "ajax":{
        url: "<?php echo base_url('ihm/Vehicules/Listing_entretien/');?>"+id,
        type:"POST",
        data : { },
        beforeSend : function() {
        }
      },
      lengthMenu: [[10,50, 100, -1], [10,50, 100, "All"]],
      pageLength: 10,
      "columnDefs":[{
        "targets":[],
        "orderable":false
      }],
      dom: 'Bfrtlip',
      buttons: [],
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

    $('#msg').delay(3000).hide('slow');

  });
</script>


<script>
  var table;
  $(document).ready(function() {
    var row_count ="1000000";
    var id = $('#VEHICULE_ID').val()
    table=$("#listechauffeur").DataTable({
      "destroy" : true,
      "processing":true,
      "serverSide":true,
      "oreder":[[ 1, 'asc' ]],
      "ajax":{
        url: "<?php echo base_url('ihm/Vehicules/Listing_drivers/');?>"+id,
        type:"POST",
        data : { },
        beforeSend : function() {
        }
      },
      lengthMenu: [[10,50, 100, -1], [10,50, 100, "All"]],
      pageLength: 10,
      "columnDefs":[{
        "targets":[],
        "orderable":false
      }],
      dom: 'Bfrtlip',
      buttons: [],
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

    $('#msg').delay(3000).hide('slow');

  });
</script>









