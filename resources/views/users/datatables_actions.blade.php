{!! Form::open(['route' => ['users.destroy', $id], 'method' => 'delete']) !!}
<div class='btn-group' role="group">
    <a href="{{ route('users.show', $id) }}" class='btn btn-outline-primary btn-sm' title="Lihat">
        <i class="fas fa-eye"></i>
    </a>
    @can('update users')
        <a href="{{ route('users.edit', $id) }}" class='btn btn-outline-secondary btn-sm' title="Edit">
            <i class="fas fa-edit"></i>
        </a>
        <a href="{{ route('users.blockUnblock', $id) }}" class='btn btn-outline-warning btn-sm' title="Block/Unblock">
            <i class="fas fa-ban"></i>
        </a>
    @endcan
    @can('delete users')
        {!! Form::button('<i class="fas fa-trash"></i>', [
            'type' => 'submit',
            'title' => 'Hapus',
            'class' => 'btn btn-outline-danger btn-sm',
            'onclick' => "return conformDel(this,event)"
        ]) !!}
    @endcan
</div>
{!! Form::close() !!}
