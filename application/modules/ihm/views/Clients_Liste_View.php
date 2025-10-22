<!DOCTYPE html>
<html lang="en">
<head>
  <?php include VIEWPATH.'includes/header.php'; ?>
</head>
<?php include VIEWPATH.'includes/menu.php'; ?>
<body>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Liste des clients</h1>
    <a href="<?php echo base_url().'ihm/Clients/add'; ?>" class="d-sm-inline-block btn btn-sm btn-danger shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Nouveau</a>
</div>


    
<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped" id="mytable">
            <?=$this->session->flashdata('msg');?>
            <thead>
                    <tr>
                      <th style="width: 2px">#</th>
                      <th>TYPE</th>
                      <th>CLIENT</th>
                      <th>CONTACTS</th>
                      <th>IDENTIFICATION</th>
                      <th>ADRESSE</th>
                      <th>ENREGISTRE</th>
                      <th>STATUT</th>
                      <th>ACTIONS</th>
                      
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
    var row_count ="1000000";

    $("#mytable").DataTable({
      "processing":true,
      "destroy" : true,
      "serverSide":true,
      "orderable":true,
      "order": [[6,"desc"]],
      "ajax":{
        url:"<?php echo base_url('ihm/Clients/Listing/');?>",
        type:"POST",
      },
      lengthMenu: [[10,50, 100, row_count], [10,50, 100, "All"]],
      pageLength: 10,
      "columnDefs":[{
        "targets":[6]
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
</script>









