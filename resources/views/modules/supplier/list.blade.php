@if(count($rows) > 0)

<div class="grid-wrapper">
<table class="wms-table">

    <thead>
        <tr>
            <th></th>
            @foreach(array_keys($rows[0]->getAttributes()) as $column)
                <th>{{ $column }}</th>
            @endforeach
        </tr>
    </thead>

    <tbody>
        @foreach($rows as $row)
        <tr onclick="loadDetail('{{ url()->current() }}/{{ $row->getKey() }}')">
            <td><input type="checkbox"></td>

            @foreach($row->getAttributes() as $value)
                <td>{{ $value }}</td>
            @endforeach

        </tr>
        @endforeach
    </tbody>

</table>
</div>

@endif