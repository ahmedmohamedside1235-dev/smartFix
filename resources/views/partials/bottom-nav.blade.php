@php $bn=[['admin.dashboard','fa-gauge-high','Home'],['admin.fixers.index','fa-screwdriver-wrench','Fixers'],['admin.orders.index','fa-clipboard-list','Orders'],['admin.transactions.index','fa-coins','Money']]; @endphp
<nav class="bottomnav" aria-label="Quick navigation">
 @foreach($bn as [$r,$ic,$lb])<a class="bn-i {{ Route::has($r) && request()->routeIs($r) ? 'active' : '' }}" href="{{ Route::has($r) ? route($r) : '#' }}" @if(Route::has($r) && request()->routeIs($r)) aria-current="page" @endif><i class="fa-solid {{ $ic }}"></i><span>{{ $lb }}</span></a>@endforeach
 <button type="button" class="bn-i" data-drawer aria-label="Open full menu" aria-expanded="false"><i class="fa-solid fa-bars-staggered"></i><span>More</span></button>
</nav>
