{!! Form::open(['route' => ['tags.destroy', $id], 'method' => 'delete']) !!}
<div class='btn-group' role="group">
    <a href="{{ route('tags.show', $id) }}" class='btn btn-outline-primary btn-sm' title="Lihat">
        <i class="fas fa-eye"></i>
    </a>
    @can('update tags')
        <a href="{{ route('tags.edit', $id) }}" class='btn btn-outline-secondary btn-sm' title="Edit">
            <i class="fas fa-edit"></i>
        </a>
    @endcan
    @can('delete tags')
        {!! Form::button('<i class="fas fa-trash"></i>', [
            'type' => 'submit',
            'class' => 'btn btn-outline-danger btn-sm',
            'title' => 'Hapus',
            'onclick' => "return conformDel(this,event)"
        ]) !!}
    @endcan
</div>
{!! Form::close() !!}
