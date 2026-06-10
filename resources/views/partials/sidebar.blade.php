<div class="deznav">
    <div class="deznav-scroll">
        <ul class="metismenu" id="menu">
            <li class="{{ request()->is('dashboard') ? 'mm-active' : '' }}">
                <a href="{{ url('/dashboard') }}" class="ai-icon" aria-expanded="false">
                    <i class="flaticon-381-networking"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li class="{{ request()->is('categories*') ? 'mm-active' : '' }}">
                <a href="{{ url('/categories') }}" class="ai-icon" aria-expanded="false">
                    <i class="flaticon-381-television"></i>
                    <span class="nav-text">Categories</span>
                </a>
            </li>
            <li class="{{ request()->is('leads*') ? 'mm-active' : '' }}">
                <a href="{{ url('/leads') }}" class="ai-icon" aria-expanded="false">
                    <i class="flaticon-381-controls-3"></i>
                    <span class="nav-text">Leads</span>
                </a>
            </li>
            <li class="{{ request()->is('users*') ? 'mm-active' : '' }}">
                <a href="{{ url('/users') }}" class="ai-icon" aria-expanded="false">
                    <i class="flaticon-381-user-9"></i>
                    <span class="nav-text">Users</span>
                </a>
            </li>
            <li class="{{ request()->is('salaries*') ? 'mm-active' : '' }}">
                <a href="{{ url('/salaries') }}" class="ai-icon" aria-expanded="false">
                    <i class="flaticon-381-notepad"></i>
                    <span class="nav-text">Salaries</span>
                </a>
            </li>
            <li class="{{ request()->is('attendances*') ? 'mm-active' : '' }}">
                <a href="{{ url('/attendances') }}" class="ai-icon" aria-expanded="false">
                    <i class="flaticon-381-calendar-1"></i>
                    <span class="nav-text">Attendance</span>
                </a>
            </li>
        </ul>
    </div>
</div>
