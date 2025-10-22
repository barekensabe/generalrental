<?php
if(empty($this->session->userdata('status')))
{
 redirect(base_url());
}
?>
<body id="page-top">
  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

      <!-- Sidebar - Brand -->
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?php echo base_url(); ?>">
        <div class="sidebar-brand-icon rotate-n-15">
          <i class="fas fa-car-side"></i>
        </div>
        <div class="sidebar-brand-text mx-2"><img src="<?php echo base_url().'assets/img/logo.png'; ?>" alt="logo" width="100%" height="100%"></div>
      </a>

      <!-- Divider -->
      <hr class="sidebar-divider my-0">
    <?php if($this->session->userdata('ADMINISTRATION')==1){?>
      <li class="nav-item">
        <a class="nav-link" href="<?php echo base_url().'users/Users'; ?>">
          <i class="fas fa-cogs"></i>
          <span>Gestion des utilisateurs</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="<?php echo base_url().'profil/Profil'; ?>">
          <i class="fas fa-cogs"></i>
          <span>Gestion des profiles</span>
        </a>
      </li>

      <?php } if($this->session->userdata('TBD')==1) { ?>

      <!-- Nav Item - Dashboard -->
      <li class="nav-item active">
        <a class="nav-link" href="<?php echo base_url().'dashboard/Dashboard'; ?>">
          <i class="fas fa-fw fa-home"></i>
          <span>Dashboard</span></a>
      </li>
      <?php } if($this->session->userdata('GVEH')==1) { ?>


      <!-- Nav Item - Car -->
      <li class="nav-item">
        <a class="nav-link" href="<?php echo base_url().'ihm/Vehicules'; ?>">
          <i class="fas fa-fw fa-car"></i>
          <span>Gestion des véhicules</span>
        </a>
      </li>

      <?php } if($this->session->userdata('CHAUFFEURS')==1) { ?>

      <li class="nav-item">
        <a class="nav-link" href="<?php echo base_url().'ihm/Chauffeurs'; ?>">
          <i class="fas fa-fw fa-users"></i>
          <span>Gestions des chauffeurs</span></a>
      </li>

      <?php } if($this->session->userdata('GCL')==1) { ?>

      <!-- Nav Item - Customer -->
      <li class="nav-item">
        <a class="nav-link" href="<?php echo base_url().'ihm/Clients'; ?>">
          <i class="fas fa-fw fa-users"></i>
          <span>Gestion des clients</span></a>
      </li>

      <?php } if($this->session->userdata('LOCATIONS')==1) { ?>

      <li class="nav-item">
        <a class="nav-link" href="<?php echo base_url().'ihm/Locations/location'; ?>">
          <i class="fas fa-fw fa-users"></i>
          <span>Gestion des Locations</span></a>
      </li>

      <?php } if($this->session->userdata('DEPENSES')==1) { ?>

      <li class="nav-item">
        <a class="nav-link" href="<?php echo base_url().'entretien/Entretien'; ?>">
          <i class="fas fa-fw fa-users"></i>
          <span>Gestion des dépenses</span></a>
      </li>

      <?php } ?>
    

      <!-- Divider -->
      <hr class="sidebar-divider d-none d-md-block">

      

    </ul>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">

        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

          <!-- Sidebar Toggle (Topbar) -->
          <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
            <i class="fa fa-bars"></i>
          </button>

         

          <!-- Topbar Navbar -->
          <ul class="navbar-nav ml-auto">

            <!-- Nav Item - Search Dropdown (Visible Only XS) -->
            <li class="nav-item dropdown no-arrow d-sm-none">
              <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-search fa-fw"></i>
              </a>
              <!-- Dropdown - Messages -->
              <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in" aria-labelledby="searchDropdown">
                <form class="form-inline mr-auto w-100 navbar-search">
                  <div class="input-group">
                    <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                    <div class="input-group-append">
                      <button class="btn btn-primary" type="button">
                        <i class="fas fa-search fa-sm"></i>
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </li>

            

            <!-- Nav Item - User Information -->
            <li class="nav-item dropdown no-arrow">
              <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo $this->session->userdata('NOM').' '.$this->session->userdata('PRENOM'); ?></span>
                <img class="img-profile rounded-circle" src="<?php echo base_url().'assets/img/admin-user.png'; ?>">
              </a>
              <!-- Dropdown - User Information -->
              <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <a class="dropdown-item" href="<?php echo base_url().'admin/ganti_password'; ?>">
                  <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                  Changer Password
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                  <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                  Déconnexion
                </a>
              </div>
            </li>

          </ul>

        </nav>
        <!-- End of Topbar -->
        <!-- Begin Page Content -->
        <div class="container-fluid">