<aside class="col-md-3 col-lg-2 bg-body-tertiary border-end min-vh-100 p-3">
    <p class="text-info fw-semibold mb-4">Responsable des achats</p>

    <ul class="nav nav-pills flex-column gap-1">
        <li class="nav-item">
            <a href="#" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Tableau de bord</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('suppliers.index') }}" class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">Fournisseurs</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('orders.index') }}" class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">Commandes d'achats</a>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link">Historique des commandes</a>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link">Profil</a>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link">Déconnexion</a>
        </li>
    </ul>
</aside>