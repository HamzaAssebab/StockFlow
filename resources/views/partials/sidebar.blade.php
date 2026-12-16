<nav class="sidebar">
    <p class="sidebar-role">Responsable des achats</p>

    <ul class="sidebar-menu">
        <li>
            <a href="#" class="{{ request()->is('/') ? 'active' : '' }}">Tableau de bord</a>
        </li>
        <li>
            <a href="{{ route('suppliers.index') }}" class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}">Fournisseurs</a>
        </li>
        <li>
            <a href="#">Commandes d'achats</a>
        </li>
        <li>
            <a href="#">Historique des commandes</a>
        </li>
        <li>
            <a href="#">Profil</a>
        </li>
        <li>
            <a href="#">Déconnexion</a>
        </li>
    </ul>
</nav>