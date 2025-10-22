<!DOCTYPE html>
<html lang="en">
<head>
  <?php include VIEWPATH.'includes/header.php'; ?>
</head>
<?php include VIEWPATH.'includes/menu.php'; ?>
<body>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Location d'un véhicule</h1>
    <a href="<?php echo base_url().'ihm/Locations/liste'; ?>" class="d-sm-inline-block btn btn-sm btn-danger shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Liste</a>
</div>
  <div class="card shadow mb-4">
    <div class="card-body">
 
<form action="<?php echo base_url().'ihm/Locations/louer' ?>" method="post" enctype="multipart/form-data">


  <div class="form-row">
    <div class="form-group col-md-3">
      <label for="CLIENT_ID">Client <span style="color:red">*<span></label>
      <select id="CLIENT_ID" class="form-control" name="CLIENT_ID" value="<?php echo set_value('CLIENT_ID');?>" onchange="getclient()">
        <?php foreach($client as $client){
          if($client['CLIENT_ID']==$CLIENT_ID) { ?>
            <option selected value="<?=$client['CLIENT_ID']?>"><?=$client['NOM'].' '.$client['PRENOM']?></option>
            <?php } else { ?>
              <option value="<?=$client['CLIENT_ID']?>"><?=$client['NOM'].' '.$client['PRENOM']?></option>
            <?php
            }
            }
            ?>
       <option value="0">Nouveau</option>
      </select>
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('CLIENT_ID'); ?><span></div>
    </div>

    <div class="form-group col-md-3">
      <label for="DEVISE">Devise <span style="color:red">*<span></label>
      <select class='form-control' name='DEVISE' required >
          <option value='FBU'>FBU</option>
            <option value='USD'>USD</option>
            <option value='EURO'>EURO</option>
        </select>
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('DEVISE'); ?><span></div>
    </div>


    <div class="form-group col-md-3">
      <label for="MONTANT_AVANCE">Montant avance</label>
      <input type="number" class="form-control" name="MONTANT_AVANCE" value="<?php echo set_value('MONTANT_AVANCE'); ?>">
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('MONTANT_AVANCE'); ?><span></div>
    </div>


  <div class="form-group col-md-3">
      <label for="WEEKEND_INCLUS">Weekend inclus ? <span style="color:red">*<span></label>
      <select class='form-control' name='WEEKEND_INCLUS' required >
          <option value='1'>OUI</option>
            <option value='0'>NON</option>
        </select>
      <div class="col-sm-10"><span style="color:red"><?php echo form_error('WEEKEND_INCLUS'); ?><span></div>
    </div>
    </div>


              
          <!-- DEBUT CART -->
      <br>
        <table class="table table-bordered table-responsive">
          <thead>
            <th>
                <label for="exampleInputEmail1" class="col-lg-12 col-md-12 col-sm-12">Véhicule <span style="color:red">*<span></label>
              </th>

              <th>
                <label for="Prix" class="col-lg-12 col-md-12 col-sm-12">Prix/Jour <span style="color:red">*<span></label>
              </th>

              <th>
                <label for="Destination" class="col-lg-9 col-md-9 col-sm-9">Destination <span style="color:red">*<span></label>
              </th>

              
              <th>
                <label for="Debut" class="col-lg-9 col-md-9 col-sm-9">Début <span style="color:red">*<span></label>
              </th>

                  
              <th>
                <label for="fin" class="col-lg-9 col-md-9 col-sm-9">Fin <span style="color:red">*<span></label>
              </th>

          </thead>
          <tbody>
           <td>
           <select id="VEHICULE_ID" class="form-control" name="VEHICULE_ID" id="VEHICULE_ID" onchange="getprix()">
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
          <font color='red' id="errorvehicule"></font>
         </td>

         <td>
         <input type="text" class="form-control" name="PRIX" id="PRIX" value="<?php echo set_value('PRIX'); ?>">
          <font color='red' id="errorprix"></font>
         </td>

         <td>
         <textarea class="form-control" name="DESTINATION" id="DESTINATION"><?php echo set_value('DESTINATION'); ?> </textarea>
          <font color='red' id="errordestination"></font>
         </td>

          <td>
          <input type="date" class="form-control" name="DEBUT" id="DEBUT" value="<?php echo set_value('DEBUT'); ?>">
          <font color='red' id="errordebut"></font>
         </td>

         <td>
         <input type="date" class="form-control" name="FIN" id="FIN" value="<?php echo set_value('FIN'); ?>">
          <font color='red' id="errorfin"></font>
         </td>

          <td>
            <button type="button" name="btnadd" class="btn btn-primary" id="btnadd">Ajouter</button>
           </td>
          </tbody>

          </table>

        <div id="divdata" style="margin-left: 0px;width: auto;"></div>

        <div id="divsubmit" style="display: none;"> <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>


  
</form>
        </div>
  </div>
  </body>
<?php include VIEWPATH.'includes/footer.php';?>
</html>


<script>
     $(document).ready(function(){

      $('#btnadd').click(function(){

        var VEHICULE_ID=$('#VEHICULE_ID').val();
        var PRIX=$('#PRIX').val();
        var DESTINATION=$('#DESTINATION').val();
        var DEBUT=$('#DEBUT').val();
        var FIN=$('#FIN').val();
        var form= new FormData();
      
     form.append("VEHICULE_ID", VEHICULE_ID);
     form.append("PRIX", PRIX);
     form.append("DESTINATION", DESTINATION);
     form.append("DEBUT", DEBUT);
     form.append("FIN", FIN);

         if (Number(VEHICULE_ID)==0)
         {
         $('#errorvehicule').html('Le nom du vehicule est obligatoire');
         }
         else if (Number(VEHICULE_ID)>0)
         {
         $('#errorvehicule').html('');
         }

         if (Number(PRIX)<0)
         {
         $('#errorprix').html('Le prix est obligatoire');
         }
         else if (Number(PRIX)>0)
         {
         $('#errorprix').html('');
         }

         if(DESTINATION != "")
        {
         $('#errordestination').html('');
        }
        else if(DESTINATION == ""){
        $('#errordestination').html('La destination est obligatoire');
        }

        if(DEBUT != "")
        {
         $('#errordebut').html('');
        }
        else if(DEBUT == ""){
        $('#errordebut').html('La date debut est obligatoire');
        }

        if(FIN != "")
        {
         $('#errorfin').html('');
        }
        else if(FIN == ""){
        $('#errorfin').html('La date fin est obligatoire');
        }

        if(DEBUT != "" && FIN != "" && Number(VEHICULE_ID)>0 && Number(PRIX)>0 && DESTINATION != "")
        {

          $.ajax({
                       url: "<?php echo base_url('ihm/Locations/addcart/');?>",
                       type: "POST",
                       data: form,
                       processData: false,
                       contentType: false,
                       success: function(data){
                      $('#divdata').html(data);
                      $('#divsubmit').show();
                      $('#VEHICULE_ID').val('');
                      $('#PRIX').val('');
                      $('#DESTINATION').val('');
                      $('#DEBUT').val('');
                      $('#FIN').val('');
                    
                         }
                      });
       }

      });
     });

  function remove_ct(id_row){

  var rowid=$('#rowid'+id_row).val();
    $.post('<?php echo base_url();?>ihm/Locations/remove_cart',
    {
    rowid:rowid
    },
    function(data)
    {
    $('#divdata').html(data);
    });

}

function getprix()
{
  var vehicule=$('#VEHICULE_ID').val();
  $.post('<?php echo base_url();?>ihm/Locations/getprix',
  {
    vehicule:vehicule
   },
    function(data)
    {
    $('#PRIX').val(data);
    });
}

function getclient()
{
  var client=$('#CLIENT_ID').val();
      if(client=="0"){
        var url= "<?php echo base_url('ihm/Clients/add/1');?>";
        window.location.href = url;
      }
}

</script>