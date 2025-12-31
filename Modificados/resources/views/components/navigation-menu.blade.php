<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

<!-- Sidebar - Brand -->
<a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
<img class="img-profile rounded-circle w-25"
    src="{{ asset('images/logo-ferreyanca-gris.png') }}">

    <div class="sidebar-brand-text mx-3">Sistema Ferreyanca</div>
</a>

<!-- Divider -->
<hr class="sidebar-divider my-0">

<!-- Nav Item - Dashboard -->
<li class="nav-item active">
    <a class="nav-link" href="index.html">
        <i class="fas fa-fw fa-tachometer-alt"></i>
        <span>Dashboard</span></a>
</li>

<!-- Divider -->
<hr class="sidebar-divider">

<!-- Heading -->
<div class="sidebar-heading">
    Interface
</div>

<!-- Nav Item - Categorias -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('categorias.index') }}">
    <i class="fa-solid fa-tag"></i>
        <span>Categorías</span></a>
</li>

<!-- Nav Item - Marcas -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('marcas.index') }}">
    <i class="fa-solid fa-tag"></i>
        <span>Marcas</span></a>
</li>

<!-- Nav Item - Presentaciones -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('presentaciones.index') }}">
    <i class="fa-solid fa-tag"></i>
        <span>Presentaciones</span></a>
</li>

<!-- Nav Item - Productos -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('productos.index') }}">
    <i class="fa-solid fa-tag"></i>
        <span>Productos</span></a>
</li>

<!-- Nav Item - Tiendas -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('tiendas.index') }}">
    <i class="fa-solid fa-tag"></i>
        <span>Tiendas</span></a>
</li>

<!-- Nav Item - Stock -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('stock.index') }}">
    <i class="fa-solid fa-tag"></i>
        <span>Inventario</span></a>
</li>

<!-- Nav Item - Stock -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('stock_movimientos.index') }}">
    <i class="fa-solid fa-tag"></i>
        <span>Movimientos de Inventario</span></a>
</li>

<!-- Nav Item - Proveedores -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('proveedores.index') }}">
    <i class="fa-solid fa-tag"></i>
        <span>Proveedores</span></a>
</li>

<!-- Nav Item - Clientes -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('clientes.index') }}">
    <i class="fa-solid fa-tag"></i>
        <span>Clientes</span></a>
</li>

<!-- Nav Item - Compras -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('compras.index') }}">
    <i class="fa-solid fa-tag"></i>
        <span>Compras</span></a>
</li>

<!-- Nav Item - Ventas -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('ventas.index') }}">
    <i class="fa-solid fa-tag"></i>
        <span>Ventas</span></a>
</li>

<!-- Nav Item - Arqueo de Caja -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('arqueos.index') }}">
    <i class="fa-solid fa-tag"></i>
        <span>Arqueo de Caja</span></a>
</li>

<!-- Nav Item - Empleados -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('empleados.index') }}">
    <i class="fa-solid fa-tag"></i>
        <span>Empleados</span></a>
</li>

<!-- Nav Item - Nomina -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('nominas.index') }}">
    <i class="fa-solid fa-tag"></i>
        <span>Nomina</span></a>
</li>

<!-- Nav Item - Horas Extras -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('horas_extras.index') }}">
    <i class="fa-solid fa-tag"></i>
        <span>Horas Extras</span></a>
</li>


<!-- Nav Item - Pages Collapse Menu -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
        aria-expanded="true" aria-controls="collapseTwo">
        <i class="fas fa-fw fa-cog"></i>
        <span>Components</span>
    </a>
    <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Custom Components:</h6>
            <a class="collapse-item" href="buttons.html">Buttons</a>
            <a class="collapse-item" href="cards.html">Cards</a>
        </div>
    </div>
</li>

<!-- Nav Item - Utilities Collapse Menu -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
        aria-expanded="true" aria-controls="collapseUtilities">
        <i class="fas fa-fw fa-wrench"></i>
        <span>Utilities</span>
    </a>
    <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
        data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Custom Utilities:</h6>
            <a class="collapse-item" href="utilities-color.html">Colors</a>
            <a class="collapse-item" href="utilities-border.html">Borders</a>
            <a class="collapse-item" href="utilities-animation.html">Animations</a>
            <a class="collapse-item" href="utilities-other.html">Other</a>
        </div>
    </div>
</li>

<!-- Divider -->
<hr class="sidebar-divider">

<!-- Heading -->
<div class="sidebar-heading">
    Addons
</div>

<!-- Nav Item - Pages Collapse Menu -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages"
        aria-expanded="true" aria-controls="collapsePages">
        <i class="fas fa-fw fa-folder"></i>
        <span>Pages</span>
    </a>
    <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Login Screens:</h6>
            <a class="collapse-item" href="login.html">Login</a>
            <a class="collapse-item" href="register.html">Register</a>
            <a class="collapse-item" href="forgot-password.html">Forgot Password</a>
            <div class="collapse-divider"></div>
            <h6 class="collapse-header">Other Pages:</h6>
            <a class="collapse-item" href="404.html">404 Page</a>
            <a class="collapse-item" href="blank.html">Blank Page</a>
        </div>
    </div>
</li>

<!-- Nav Item - Charts -->
<li class="nav-item">
    <a class="nav-link" href="charts.html">
        <i class="fas fa-fw fa-chart-area"></i>
        <span>Charts</span></a>
</li>

<!-- Nav Item - Tables -->
<li class="nav-item">
    <a class="nav-link" href="tables.html">
        <i class="fas fa-fw fa-table"></i>
        <span>Tables</span></a>
</li>

<!-- Divider -->
<hr class="sidebar-divider d-none d-md-block">

<!-- Sidebar Toggler (Sidebar) -->
<div class="text-center d-none d-md-inline">
    <button class="rounded-circle border-0" id="sidebarToggle"></button>
</div>

<!-- Sidebar Message -->
<div class="sidebar-card d-none d-lg-flex">
    <img class="sidebar-card-illustration mb-2" src=" " alt="...">
    <p class="text-center mb-2"><strong>SB Admin Pro</strong> is packed with premium features, components, and more!</p>
    <a class="btn btn-success btn-sm" href="https://startbootstrap.com/theme/sb-admin-pro">Upgrade to Pro!</a>
</div>

</ul>