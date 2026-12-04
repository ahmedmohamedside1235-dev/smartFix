@php $me=auth()->user(); $name=$me->name ?? 'Admin'; @endphp
<header class="topbar">
 <button class="icon-btn mobile-toggle" data-drawer aria-label="Open menu"><i class="fa-solid fa-bars"></i></button>
 <div class="topbar-title"><div class="crumbs">FIXWELL / @yield('crumb','Overview')</div><h1 class="fs-5 m-0">@yield('heading','Dashboard')</h1></div>
 <div class="search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" placeholder="Search orders, fixers, clients…" aria-label="Global search"><kbd>/</kbd></div>
 <div class="d-flex gap-2 ms-auto">
  <button class="icon-btn theme-toggle" data-theme-toggle aria-label="Toggle theme"><i class="fa-solid fa-sun sun"></i><i class="fa-solid fa-moon moon"></i></button>
  <div class="dropdown"><button class="icon-btn" data-bs-toggle="dropdown" aria-label="Notifications"><i class="fa-regular fa-bell"></i></button>
   <ul class="dropdown-menu dropdown-menu-end p-2" style="min-width:260px"><li class="px-2 py-1 eyebrow">Notifications · demo</li>
    <li><a class="dropdown-item" href="#">7 fixers awaiting approval</a></li><li><a class="dropdown-item" href="#">Order #1042 was refused</a></li></ul></div>
  <div class="dropdown"><button class="icon-btn" data-bs-toggle="dropdown" aria-label="Account"><span class="mono">{{ strtoupper(mb_substr($name,0,1)) }}</span></button>
   <ul class="dropdown-menu dropdown-menu-end"><li class="px-3 py-1 fw-semibold">{{ $name }}</li><li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item" href="{{ Route::has('admin.profile') ? route('admin.profile') : '#' }}"><i class="fa-regular fa-id-badge me-2"></i>My info</a></li>
    @if(Route::has('admin.logout'))<li><form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit" class="dropdown-item"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Log out</button></form></li>@endif</ul></div>
 </div>
</header>
