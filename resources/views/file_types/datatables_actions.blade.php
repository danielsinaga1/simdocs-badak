{!! Form::open(['route' => ['fileTypes.destroy', $id], 'method' => 'delete']) !!}
<div class='btn-group' role="group">
    <a href="{{ route('fileTypes.show', $id) }}" class='btn btn-outline-primary btn-sm' title="Lihat">
        <i class="fas fa-eye"></i>
    </a>
    <a href="{{ route('fileTypes.edit', $id) }}" class='btn btn-outline-secondary btn-sm' title="Edit">
        <i class="fas fa-edit"></i>
    </a>
    {!! Form::button('<i class="fas fa-trash"></i>', [
        'type' => 'submit',
        'class' => 'btn btn-outline-danger btn-sm',
        'title' => 'Hapus',
        'onclick' => "return conformDel(this,event)"
    ]) !!}
</div>
{!! Form::close() !!}
