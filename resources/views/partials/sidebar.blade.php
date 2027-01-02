<aside
  id="sidebarMenu"
  class="sidebar offcanvas-lg offcanvas-start bg-dark text-white p-3"
  tabindex="-1"
  aria-labelledby="sidebarLabel"
>
  <div class="offcanvas-header border-bottom border-secondary">
    <h5 id="sidebarLabel" class="offcanvas-title fw-semibold">Menu</h5>
    <button
      type="button"
      class="btn-close btn-close-white"
      data-bs-dismiss="offcanvas"
      data-bs-target="#sidebarMenu"
      aria-label="Close"
    ></button>
  </div>

  <div class="offcanvas-body d-flex flex-column p-0 pt-lg-2">
    <ul class="nav nav-pills flex-column gap-1">
      <li class="nav-item">
        <a href="#" class="nav-link">
          <x-icons.chart-line />
          Dashboard
        </a>
      </li>

      {{-- Orders and Suppliers --}}
      <li class="nav-item">
        <button
          class="nav-link btn-toggle d-flex align-items-center gap-2 w-100 text-start"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#ordersSuppliersSubmenu"
          aria-expanded="{{ request()->routeIs('suppliers.*', 'purchasing.*', 'orders.*') ? 'true' : 'false' }}"
          aria-controls="ordersSuppliersSubmenu"
        >
          <x-icons.truck-fast />
          <span>Achats et Fournisseurs</span>
        </button>
        <div @class(['collapse', 'show' => request()->routeIs('suppliers.*', 'purchasing.*', 'orders.*')]) id="ordersSuppliersSubmenu">
          <ul class="nav flex-column ms-3 mt-1 gap-1">
            <li>
              <a href="{{ route('suppliers.index') }}"
                @class(['nav-link py-1 small', 'active' => request()->routeIs('suppliers.*')])
                @if (request()->routeIs('suppliers.*')) aria-current="page" @endif>
                Fournisseurs
              </a>
            </li>
            <li>
              <a href="{{ route('purchasing.dashboard') }}"
                @class(['nav-link py-1 small', 'active' => request()->routeIs('purchasing.*')])
                @if (request()->routeIs('purchasing.*')) aria-current="page" @endif>
                Suivi des achats
              </a>
            </li>
            <li>
              <a href="{{ route('orders.index') }}"
                @class(['nav-link py-1 small', 'active' => request()->routeIs('orders.*') && ! request()->routeIs('orders.history')])
                @if (request()->routeIs('orders.*') && ! request()->routeIs('orders.history')) aria-current="page" @endif>
                Commandes
              </a>
            </li>
            
            <li>
              <a href="{{ route('orders.history') }}"
                @class(['nav-link py-1 small', 'active' => request()->routeIs('orders.history')])
                @if (request()->routeIs('orders.history')) aria-current="page" @endif>
                Historique des commandes
              </a>
            </li>
          </ul>
        </div>
      </li>
      {{-- Users --}}
      <li class="nav-item">
        <button
          class="nav-link btn-toggle d-flex align-items-center gap-2 w-100 text-start"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#usersSubmenu"
          aria-expanded="{{ request()->routeIs('users.*') ? 'true' : 'false' }}"
          aria-controls="usersSubmenu"
        >
          <x-icons.users />
          <span>Utilisateurs</span>
        </button>
        <div @class(['collapse', 'show' => request()->routeIs('users.*')]) id="usersSubmenu">
          <ul class="nav flex-column ms-3 mt-1 gap-1">
            <li>
              <a href="{{ route('users.index') }}"
                @class(['nav-link py-1 small', 'active' => request()->routeIs('users.*') && ! request()->routeIs('users.create')])
                @if (request()->routeIs('users.*') && ! request()->routeIs('users.create')) aria-current="page" @endif>
                Liste des utilisateurs
              </a>
            </li>
            <li>
              <a href="{{ route('users.create') }}"
                @class(['nav-link py-1 small', 'active' => request()->routeIs('users.create')])
                @if (request()->routeIs('users.create')) aria-current="page" @endif>
                Ajouter un utilisateur
              </a>
            </li>
          </ul>
        </div>
      </li>
    </ul>
  </div>
</aside>