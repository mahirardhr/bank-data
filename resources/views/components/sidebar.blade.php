<div class="sidebar">
  <div class="sidebar-header">
    <div>
      <a href="../index.html" class="sidebar-logo"><span>cassie</span></a>
      <small class="sidebar-logo-headline">Responsive Dashboard Template</small>
    </div>
  </div><!-- sidebar-header -->
  <div id="dpSidebarBody" class="sidebar-body">
    <ul class="nav nav-sidebar">
      @foreach ($sidebarMenu as $menu)
          <li class="nav-item">
            <a href="{{ $menu['link'] }}" class="nav-link @if ($menu['is_has_sub_menu']) with-sub @endif @if(request()->segment(1) == $menu['link_group']) active @endif"><i data-feather="{{ $menu['icon'] }}"></i> {{ $menu['name'] }}</a>
            @if ($menu['is_has_sub_menu'] && isset($menu['sub_menu']))
              <nav class="nav nav-sub">
                @foreach ($menu['sub_menu'] as $subMenu)
                  <a href="dashboard-one.html" class="nav-sub-link">Analytics &amp; Monitoring</a>
                @endforeach
              </nav>
            @endif
          </li>
      @endforeach
      {{-- <li class="nav-item show">
        <a href="" class="nav-link with-sub active"><i data-feather="box"></i> Dashboard</a>
        <nav class="nav nav-sub">
          <a href="dashboard-one.html" class="nav-sub-link">Analytics &amp; Monitoring</a>
          <a href="dashboard-two.html" class="nav-sub-link">Projects &amp; Web Services</a>
          <a href="dashboard-three.html" class="nav-sub-link active">Blog &amp; Social Media</a>
        </nav>
      </li>
      <li class="nav-item">
        <a href="" class="nav-link with-sub"><i data-feather="layout"></i> App Pages</a>
        <nav class="nav nav-sub">
          <a href="{{ route('manajemen-menu.index') }}" class="nav-sub-link">Manajemen Menu</a>
          <a href="app-chat.html" class="nav-sub-link">Chat</a>
          <a href="app-mail.html" class="nav-sub-link">Mail</a>
        </nav>
      </li> --}}
    </ul>

    <hr class="mg-t-30 mg-b-25">

    <ul class="nav nav-sidebar">
      <li class="nav-item"><a href="themes.html" class="nav-link"><i data-feather="aperture"></i> Themes</a></li>
      <li class="nav-item"><a href="../docs.html" class="nav-link"><i data-feather="help-circle"></i> Documentation</a></li>
    </ul>


  </div><!-- sidebar-body -->
</div>