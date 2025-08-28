<div id="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-graduation-cap"></i> Edutrace
    </div>
    <ul class="sidebar-nav mt-4">
        <li class="sidebar-item">
            <a href="{{ url('/') }}" class="sidebar-link {{ request()->is('/') ? 'active' : '' }}">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </li>
        <li class="sidebar-item">
            <a href="{{ url('/schools') }}" class="sidebar-link {{ request()->is('schools*') ? 'active' : '' }}">
                <i class="fas fa-school"></i> Schools
            </a>
        </li>
        <li class="sidebar-item">
            <a href="{{ url('/students') }}" class="sidebar-link {{ request()->is('students*') ? 'active' : '' }}">
                <i class="fas fa-user-graduate"></i> Students
            </a>
        </li>
        <li class="sidebar-item">
            <a href="{{ url('/teachers') }}" class="sidebar-link {{ request()->is('teachers*') ? 'active' : '' }}">
                <i class="fas fa-chalkboard-teacher"></i> Teachers
            </a>
        </li>
        <li class="sidebar-item">
            <a href="{{ url('/courses') }}" class="sidebar-link {{ request()->is('courses*') ? 'active' : '' }}">
                <i class="fas fa-book"></i> Courses
            </a>
        </li>
        <li class="sidebar-item">
            <a href="{{ url('/reports') }}" class="sidebar-link {{ request()->is('reports*') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i> Reports
            </a>
        </li>
        <li class="sidebar-item">
            <a href="{{ url('/settings') }}" class="sidebar-link {{ request()->is('settings*') ? 'active' : '' }}">
                <i class="fas fa-cog"></i> Settings
            </a>
        </li>
    </ul>
</div>
