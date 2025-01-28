<table>
    <thead>
    <tr style="font-weight:bold">
        <th>NRP</th>
        <th>NO. REK</th>
        <th>NAMA</th>
        @foreach($pot as $item)
            <th>{{$item}}</th>
        @endforeach
        <th>TOTAL TUNKIN</th>
        <th>TOTAL POTONGAN TUNKIN</th>
        <th>TOTAL TERIMA</th>
    </tr>
    </thead>
    <tbody>
    @foreach($datas as $key => $data)
        @php
            $total_pot = 0;
            $total_tunkin = 0;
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
                    if($item != 'TOTAL_TUNKIN') {
                        $total_pot += $data[$item];
                    }
                    $total_tunkin = $data['TOTAL_TUNKIN'];
                @endphp
                <th>{{$data[$item]}}</th>
            @endforeach
            <td>{{$total_tunkin}}</td>
            <td>{{$total_pot}}</td>
            <td>{{$total_tunkin-$total_pot}}</td>
        </tr>
    @endforeach
    </tbody>
</table>
