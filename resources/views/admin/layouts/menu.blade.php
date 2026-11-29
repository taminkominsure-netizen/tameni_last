<aside class="left-sidebar">
    <div class="scroll-sidebar">
        <nav class="sidebar-nav">
            <ul id="sidebarnav">
                {{-- User Profile --}}
                <li class="nav-small-cap">
                    <i class="mdi mdi-dots-horizontal"></i>
                    <span class="hide-menu">Personal</span>
                </li>

                {{-- Home (Dashboard - Insurance Requests Table) --}}
                <li class="sidebar-item">
                    <a class="sidebar-link waves-effect waves-dark" href="{{ route('super_admin.dashboard') }}">
                        <i class="mdi mdi-home"></i>
                        <span>Home - Dashboard</span>
                    </a>
                </li>

                {{-- Insurances --}}
                <li class="sidebar-item">
                    <a href="{{ route('super_admin.insurances-index') }}" class="sidebar-link">
                        <i class="mdi mdi-shield-check"></i>
                        <span class="hide-menu">Insurances</span>
                    </a>
                </li>
            </ul>
        </nav>

    </div>

</aside>
