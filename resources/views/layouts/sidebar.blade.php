<!-- Modern Hospital Sidebar -->
<div class="sidebar-header">
    <div class="user-panel-modern">
        <div class="user-image">
            <img src="{{asset(config('settings.system_logo'))}}" class="rounded-circle" alt="User Image"/>
        </div>
        <div class="user-info">
            @if (Auth::guest())
                <p class="user-name">{{config('settings.system_title')}}</p>
            @else
                <p class="user-name">{{ Auth::user()->name}}</p>
                <span class="user-status"><i class="fas fa-circle text-success"></i> Online</span>
            @endif
        </div>
    </div>
</div>

<!-- Search Form -->
<div class="sidebar-search">
    <form action="#" method="get">
        <div class="input-group">
            <input type="text" name="q" class="form-control" placeholder="Cari menu..."/>
            <button type='submit' class="btn btn-primary">
                <i class="fas fa-search"></i>
            </button>
        </div>
    </form>
</div>

<!-- Navigation Menu -->
<nav class="sidebar-nav">
    <ul class="nav flex-column">
        @include('layouts.menu')
    </ul>
</nav>
