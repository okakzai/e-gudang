<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="./" class="brand-link">
      <img src="{{ asset('img/majuappz-favicon.png') }}" alt="{{ config('app.name') }}" class="brand-image" style="opacity: .8">
      <span class="brand-text font-weight-light">{{ config('app.slug') }}</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="./" class="nav-link">
              <i class="nav-icon fas fa-home"></i>
              <p>Dashboard</p>
            </a>
          </li>

          <li class="nav-header">SUPER ADMIN</li>
          <li class="nav-item">
            <a wire:navigate href="{{ route('superadmin.user.list') }}" class="nav-link @yield('menuSuperadminUser')">
              <i class="nav-icon fas fa-user"></i>
              <p>User</p>
            </a>
          </li>
          <li class="nav-item">
            <a wire:navigate href="{{ route('superadmin.kategori.list') }}" class="nav-link @yield('menuSuperadminKategori')">
              <i class="nav-icon fas fa-list"></i>
              <p>Kategori</p>
            </a>
          </li>
          <li class="nav-item">
            <a wire:navigate href="{{ route('superadmin.barang.list') }}" class="nav-link @yield('menuSuperadminBarang')">
              <i class="nav-icon fas fa-warehouse"></i>
              <p>Barang</p>
            </a>
          </li>

          <li class="nav-header">ADMIN</li>
          <li class="nav-item">
            <a href="#" class="nav-link @yield('menuAdminBarang')">
              <i class="nav-icon fas fa-warehouse"></i>
              <p>Barang</p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>