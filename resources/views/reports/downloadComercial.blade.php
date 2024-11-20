<table>
    <thead>
        <tr>
            <th style="text-align: center;">{{ $date }}</th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th><strong>PISO</strong></th>
            <th>0.015</th>
        </tr>
        <tr>
            <th>Nombre del producto</th>
            <th style="background-color: #28a745; color: white; text-align: center;">INICIO</th>
            <th style="background-color: #28a745; color: white; text-align: center;">INGRESO</th>
            <th style="background-color: #2850a7; color: white; text-align: center;">V.SIS</th>
            <th style="background-color: #2850a7; color: white; text-align: center;">V.NO REC.</th>
            <th style="background-color: #2850a7; color: white; text-align: center;">CONSUMO</th>
            <th style="background-color: #a72828; color: white; text-align: center;">MERMA</th>
            <th style="background-color: #a72828; color: white; text-align: center;">DESHIDRATACION</th>
            <th style="background-color: #28a745; color: white; text-align: center;">FINAL</th>
            <th style="background-color: #28a745; color: white; text-align: center;">CUADERNO</th>
            <th style="background-color: #28a745; color: white; text-align: center;">CONTROLLER</th>
            <th></th>
            <th style="background-color: #2850a7; color: white; text-align: center;">DIF</th>
            <th style="background-color: #2850a7; color: white; text-align: center;">OBSERVACION</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($groupedProducts as $productId => $productData)
            <tr>
                <td>{{ $productData['product'] }}</td>
                <td> {{ $productData['stockInicial'] }} </td>
                <td> {{ $productData['ingreso'] }} </td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td> {{ $productData['stockFinal'] }} </td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        @endforeach
    </tbody>
</table>
