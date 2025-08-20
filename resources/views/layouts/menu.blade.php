<li class="nav-item {{ Request::is('admin/home*') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('admin.dashboard') !!}">
        <i class="fas fa-home"></i>
        <span class="nav-text">Dashboard</span>
    </a>
</li>

@can('read users')
    <li class="nav-item {{ Request::is('admin/users*') ? 'active' : '' }}">
        <a class="nav-link" href="{!! route('users.index') !!}">
            <i class="fas fa-user-md"></i>
            <span class="nav-text">Pengguna</span>
        </a>
    </li>
@endcan

@can('read tags')
    <li class="nav-item {{ Request::is('admin/tags*') ? 'active' : '' }}">
        <a class="nav-link" href="{!! route('tags.index') !!}">
            <i class="fas fa-tags"></i>
            <span class="nav-text">{{ucfirst(config('settings.tags_label_plural'))}}</span>
        </a>
    </li>
@endcan

@can('viewAny',\App\Document::class)
    <li class="nav-item {{ Request::is('admin/documents*') ? 'active' : '' }}">
        <a class="nav-link" href="{!! route('documents.index') !!}">
            <i class="fas fa-folder-medical"></i>
            <span class="nav-text">{{ucfirst(config('settings.document_label_plural'))}}</span>
        </a>
    </li>
@endcan

@if(auth()->user()->is_super_admin)
    <li class="nav-item has-submenu {{ Request::is('admin/advanced*') ? 'active' : '' }}">
        <a class="nav-link" href="#" data-bs-toggle="collapse" data-bs-target="#advancedMenu" aria-expanded="false">
            <i class="fas fa-cogs"></i>
            <span class="nav-text">Pengaturan Lanjutan</span>
            <i class="fas fa-chevron-down submenu-arrow"></i>
        </a>
        <div class="collapse submenu {{ Request::is('admin/advanced*') ? 'show' : '' }}" id="advancedMenu">
            <ul class="nav flex-column ms-3">
                <li class="nav-item {{ Request::is('admin/advanced/settings*') ? 'active' : '' }}">
                    <a class="nav-link" href="{!! route('settings.index') !!}">
                        <i class="fas fa-sliders-h"></i>
                        <span class="nav-text">Pengaturan Sistem</span>
                    </a>
                </li>
                <li class="nav-item {{ Request::is('admin/advanced/custom-fields*') ? 'active' : '' }}">
                    <a class="nav-link" href="{!! route('customFields.index') !!}">
                        <i class="fas fa-list-alt"></i>
                        <span class="nav-text">Field Kustom</span>
                    </a>
                </li>
                <li class="nav-item {{ Request::is('admin/advanced/file-types*') ? 'active' : '' }}">
                    <a class="nav-link" href="{!! route('fileTypes.index') !!}">
                        <i class="fas fa-file-medical"></i>
                        <span class="nav-text">Tipe {{ucfirst(config('settings.file_label_singular'))}}</span>
                    </a>
                </li>
            </ul>
        </div>
    </li>
@endif

