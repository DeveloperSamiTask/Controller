<table>
    <thead>
        <tr>
            <th style="text-align: center;">{{ $date }}</th>
            @foreach ($kiosks as $kiosk)
                @for ($i=1; $i<=7; $i++)
                    <th style="text-align: center;">{{ $kiosk->name }}</th>
                @endfor
            @endforeach
        </tr>
        <tr>
            <th>Nombre del producto</th>
            @foreach ($kiosks as $kiosk)
                <th style="background-color: #28a745; color: white; text-align: center;">Stock Inicial</th>
                <th style="background-color: #28a745; color: white; text-align: center;">Ingreso</th>
                <th style="background-color: #a72828; color: white; text-align: center;">Salida</th>
                <th style="background-color: #a72828; color: white; text-align: center;">Venta</th>
                <th style="background-color: #94a728; color: white; text-align: center;">Stock Final</th>
                <th style="background-color: #28a745; color: white; text-align: center;">Conteo Controller</th>
                <th style="background-color: #a78928; color: white; text-align: center;">Diferencia</th>
                <th ></th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach ($groupedProducts as $productId => $productData)
            <tr>
                <td>{{ $productData['product'] }}</td>
                @foreach ($productData['kiosks'] as $kioskId => $kioskData)
                    <td> {{ $kioskData['stockInicial'] }} </td>
                    <td> {{ $kioskData['ingreso'] }} </td>
                    <td> {{ $kioskData['salida'] }} </td>
                    <td> {{ $kioskData['venta'] }} </td>
                    <td> {{ $kioskData['stockFinal'] }} </td>
                    <td>  </td>
                    <td>  </td>
                    <td>  </td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>
