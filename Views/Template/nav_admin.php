    <!-- Sidebar menu-->
    <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
    <aside class="app-sidebar">
      <div class="app-sidebar__user"><img width="50px" height="50px" class="app-sidebar__user-avatar" src="<?= media();?>images/user.png" alt="User Image">
        <div>
          <p class="app-sidebar__user-name"><a href="<?= base_url(); ?>/usuarios/perfil" style="text-decoration: none;"></a><?= $_SESSION['userData']['nombres'] ?></p>
          <p class="app-sidebar__user-designation"><?= $_SESSION['userData']['nombrerol'] ?></p>
        </div>
      </div>
      <ul class="app-menu">
        <li>
          <a class="app-menu__item" href="<?= base_url(); ?>" target="_blank">
            <i class="app-menu__icon fa fas fa-globe" aria-hidden="true"></i>
            <span class="app-menu__label">Ver sistio web</span>
          </a>
        </li>
        <?php if(!empty($_SESSION['permisos'][MDASHBOARD]['r'])) { ?>
          <li>
            <a class="app-menu__item" href="<?= base_url(); ?>/dashboard">
              <i class="app-menu__icon fa fa-dashboard"></i>
              <span class="app-menu__label">Dashboard</span>
            </a>
          </li>
        <?php } ?>
        <?php if(!empty($_SESSION['permisos'][MUSUARIOS]['r'])) { ?>
          <li class="treeview">
            <a class="app-menu__item" href="#" data-toggle="treeview">
              <i class="app-menu__icon fa fa-users" aria-hidden="true"></i>
              <span class="app-menu__label">Usuarios</span><i class="treeview-indicator fa fa-angle-right"></i>
            </a>
            <ul class="treeview-menu">
              <li><a class="treeview-item" href="<?= base_url(); ?>/usuarios"><i class="icon fa-solid fa-users-gear"></i> Usuarios</a></li>
              <li><a class="treeview-item" href="<?= base_url(); ?>/roles"><i class="icon fa-solid fa-address-book"></i> Roles</a></li>
            </ul>
          </li>
        <?php } ?>
        <?php if(!empty($_SESSION['permisos'][MCLIENTES]['r'])) { ?>
          <li>
            <a class="app-menu__item" href="<?= base_url(); ?>/clientes">
              <i class="app-menu__icon fa fa-user" aria-hidden="true"></i>
              <span class="app-menu__label">Clientes</span>
            </a>
          </li>
        <?php } ?>
        <?php if(!empty($_SESSION['permisos'][MPRODUCTOS]['r']) || !empty($_SESSION['permisos'][MCATEGORIAS]['r'])) { ?>
          <li class="treeview">
          <a class="app-menu__item" href="#" data-toggle="treeview">
            <i class="app-menu__icon fa-solid fa-basket-shopping"></i>
            <span class="app-menu__label">Tienda</span><i class="treeview-indicator fa fa-angle-right"></i>
          </a>
            <ul class="treeview-menu">
              <?php if(!empty($_SESSION['permisos'][MPRODUCTOS]['r'])) { ?>
              <li><a class="treeview-item" href="<?= base_url(); ?>/productos"><i class="app-menu__icon fa fa-archive"></i> Productos/Servicios</a></li>
              <?php } ?>
              <?php if(!empty($_SESSION['permisos'][MCATEGORIAS]['r'])) { ?>
              <li><a class="treeview-item" href="<?= base_url(); ?>/categorias"><i class="icon fa-solid fa-box-tissue"></i> Categorias</a></li>
              <?php } ?>
            </ul>
          </li>
        <?php } ?>
        <?php if(!empty($_SESSION['permisos'][MPEDIDOS]['r'])) { ?>
          <li>
            <a class="app-menu__item" href="<?= base_url(); ?>/pedidos">
              <i class="app-menu__icon fa-solid fa-box" aria-hidden="true"></i>
              <span class="app-menu__label">Pedidos</span>
            </a>
          </li>
        <?php } ?>
        <?php if(!empty($_SESSION['permisos'][MCOTIZACIONES]['r'])) { ?>
          <li>
            <a class="app-menu__item" href="<?= base_url(); ?>/cotizaciones">
              <i class="app-menu__icon fa-solid fa-screwdriver-wrench" aria-hidden="true"></i>
              <span class="app-menu__label">Cotizaciones</span>
            </a>
          </li>
        <?php } ?>
        <?php if(!empty($_SESSION['permisos'][MESTADOCUENTA]['r'])) { ?>
          <li class="treeview">
          <a class="app-menu__item" href="#" data-toggle="treeview">
            <i class="app-menu__icon fa-solid fa-table"></i>
            <span class="app-menu__label">Estado de Cuenta</span><i class="treeview-indicator fa fa-angle-right"></i>
          </a>
            <ul class="treeview-menu">
              <?php if(!empty($_SESSION['permisos'][MESTADOCUENTA]['r'])) { ?>
              <li><a class="treeview-item" href="<?= base_url(); ?>/ec"><i class="app-menu__icon fa fa-solid fa-folder-open"></i> Registros</a></li>
              <?php } ?>
              <?php if(!empty($_SESSION['permisos'][MEMPRESAS]['r'])) { ?>
              <li><a class="treeview-item" href="<?= base_url(); ?>/empresas"><i class="icon fa-solid fa-building"></i> Empresas</a></li>
              <?php } ?>
            </ul>
          </li>
        <?php } ?>
        <?php if(!empty($_SESSION['permisos'][MSUSCRIPTORES]['r'])) { ?>
          <li>
            <a class="app-menu__item" href="<?= base_url(); ?>/suscriptores">
              <i class="app-menu__icon fas fa-user-tie" aria-hidden="true"></i>
              <span class="app-menu__label">Suscriptores</span>
            </a>
          </li>
        <?php } ?>
        <?php if(!empty($_SESSION['permisos'][MDCONTACTOS]['r'])) { ?>
          <li>
            <a class="app-menu__item" href="<?= base_url(); ?>/contactos">
              <i class="app-menu__icon fas fa-envelope" aria-hidden="true"></i>
              <span class="app-menu__label">Mensajes</span>
            </a>
          </li>
        <?php } ?>
        <?php if(!empty($_SESSION['permisos'][MPAGINAS]['r'])) { ?>
          <li>
            <a class="app-menu__item" href="<?= base_url(); ?>/paginas">
              <i class="app-menu__icon fas fa-file-alt" aria-hidden="true"></i>
              <span class="app-menu__label">Páginas</span>
            </a>
          </li>
        <?php } ?>
        <li>
          <a class="app-menu__item" href="<?= base_url(); ?>/logout">
            <i class="app-menu__icon fa fa-sign-out" aria-hidden="true"></i>
            <span class="app-menu__label">Logout</span>
          </a>
        </li>
      </ul>
    </aside>