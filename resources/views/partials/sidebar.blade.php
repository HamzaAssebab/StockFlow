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
        <a href="#" class="nav-link" aria-current="page">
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
          aria-expanded="false"
          aria-controls="ordersSuppliersSubmenu"
        >
          <x-icons.truck-fast />
          <span>Achats et Fournisseurs</span>
        </button>
        <div class="collapse" id="ordersSuppliersSubmenu">
          <ul class="nav flex-column ms-3 mt-1 gap-1">
            <li>
              <a href="{{ route("suppliers.index") }}" class="nav-link py-1 small">
                Fournisseurs
              </a>
            </li>
            <li>
              <a href="{{ route('purchasing.dashboard') }}" class="nav-link py-1 small">
                Suivi des achats
              </a>
            </li>
            <li>
              <a href="{{ route("orders.index") }}" class="nav-link py-1 small">
                Commandes
              </a>
            </li>
            
            <li>
              <a href="{{ route('orders.history') }}" class="nav-link py-1 small">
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
          aria-expanded="false"
          aria-controls="usersSubmenu"
        >
          <x-icons.users />
          <span>Utilisateurs</span>
        </button>
        <div class="collapse" id="usersSubmenu">
          <ul class="nav flex-column ms-3 mt-1 gap-1">
            <li>
              <a href="{{ route("users.index") }}" class="nav-link py-1 small">
                Liste des utilisateurs
              </a>
            </li>
            <li>
              <a href="{{ route("users.create") }}" class="nav-link py-1 small">
                Ajouter un utilisateur
              </a>
            </li>
          </ul>
        </div>
      </li>
    </ul>
  </div>
</aside>