<table>
    <thead>
    <tr style="font-weight:bold">
        <th>NRP</th>
        <th>NO. REK</th>
        <th>NAMA</th>
        @foreach($pot as $item)
            <th>{{$item}}</th>
        @endforeach
        <th>TOTAL POTONGAN</th>
    </tr>
    </thead>

    <tbody>
    @foreach($datas as $key => $data)
        @php
            $total_pot = 0;
            $pisah = explode('/', $key);
            $nrp = $pisah[0];
            $nama = $pisah[1];
            $rek = "'".$pisah[2];
        @endphp
        <tr>
            <td>{{ $nrp }}</td>
            <td>{{ $rek }}</td>
            <td>{{ $nama }}</td>
            @foreach($pot as $item)
                @php
                    $total_pot += $data[$item];
                @endphp
                <th>{{$data[$item]}}</th>
            @endforeach
            <td>{{$total_pot}}</td>
        </tr>
    @endforeach
    </tbody>
</table>
