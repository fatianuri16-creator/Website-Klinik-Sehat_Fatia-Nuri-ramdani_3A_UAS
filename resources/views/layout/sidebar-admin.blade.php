  <!-- ==========================================
         START: Sidebar Component
         Highly polished, dark-green sticky navigation
         ========================================== -->
  <div class="sidebar-wrapper" id="sidebar">
    <!-- Brand Logo / Identity -->
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
      <i class="bi bi-hospital"></i>
      <span>Admin Klinik Sehat</span>
    </a>

    <!-- Navigation Menu -->
    <div class="flex-grow-1 overflow-y-auto">
      <!-- Group: Menu -->
      <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Menu</div>

        <!-- dashboard -->
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item">
            <a href="{{ route('admin.dashboard') }}" 
               class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
               id="menu-overview">
              <i class="bi bi-grid-fill"></i>
              <span>Dashboard</span>
            </a>
          </li>
        </ul>

        <!-- data pasien -->
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item">
            <a href="{{ route('admin.pasien.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.pasien.index') ?'active':''}}">
                <i class="bi bi-people"></i>
                <span>Data Pasien</span>
            </a>
          </li>
        </ul>

    <!-- data dokter -->
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item">
            <a href="{{ route('admin.dokter.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.dokter.index') ?'active':''}}">
                <i class="bi bi-person-badge"></i>
                <span>Data Dokter</span>
            </a>
          </li>
        </ul>

    <!-- jadwal dokter -->
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item">
            <a href="{{ route('admin.jadwal-dokter.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.jadwal-dokter.index') ?'active':''}}">
                <i class="bi bi-calendar-check"></i>
                <span>Jadwal Dokter</span>
            </a>
          </li>
        </ul>

        <!-- data booking -->
        <ul class="sidebar-menu-list">
            <li class="sidebar-menu-item">
                <a href="{{ route('admin.booking.index') }}"
                  class="sidebar-menu-link {{ request()->routeIs('admin.booking.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i>
                    <span>Data Booking</span>
                </a>
            </li>
        </ul>

      </div>
    </div>

    <!-- Sidebar Profile -->
    <div class="sidebar-profile">

        @if (Auth::user()->foto)
            <img src="{{ asset('storage/' . Auth::user()->foto) }}"
                alt="Administrator"
                class="sidebar-profile-img">
        @else
            <img src="{{ asset('assetsAdmin/images/avatar.png') }}"
                alt="Administrator"
                class="sidebar-profile-img">
        @endif

        <div class="sidebar-profile-info">
            <div class="sidebar-profile-name">
                {{ Auth::user()->name }}
            </div>

            <div class="sidebar-profile-email">
                admin@email.com
            </div>
        </div>

    </div>
  </div>
  <!-- ==========================================
         END: Sidebar Component
         ========================================== -->
