<h4>Detail</h4>

<hr>

@foreach($data->getAttributes() as $key => $val)
<b>{{ $key }}</b> : {{ $val }} <br>
@endforeach