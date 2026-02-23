@foreach($rows as $row)
<div class="row-item"
onclick="loadDetail('{{ url()->current() }}/{{ $row->getKey() }}')">

<b>{{ $row->getKey() }}</b><br>
{{ $row->name ?? '-' }}

</div>
@endforeach