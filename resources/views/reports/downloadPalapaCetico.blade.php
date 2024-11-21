<table>
    <thead>
        <tr>
            <th><h1 class="font-bold">{{$nameModule}}</h1></th>
        </tr>
        <tr>
            <th style="text-align: center;">{{ $date }}</th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
        </tr>
        <tr>
            <th>Nombre del producto</th>
            <th style="background-color: #28a745; color: white; text-align: center;">S. INICIAL</th>
            <th style="background-color: #28a745; color: white; text-align: center;">INGRESO</th>
            <th style="background-color: #2850a7; color: white; text-align: center;">VENTA</th>
            <th style="background-color: #2850a7; color: white; text-align: center;">SALIDA</th>
            <th style="background-color: #2850a7; color: white; text-align: center;">S. FINAL</th>
            <th style="background-color: #a77b28; color: white; text-align: center;">CUADERNO</th>
            <th style="background-color: #a77b28; color: white; text-align: center;">CONTROLLER</th>
            <th style="background-color: #2874a7; color: white; text-align: center;">DIFERENCIA</th>
            <th></th>
            <th style="background-color: #2874a7; color: white; text-align: center;">CONVERSION</th>
            <th style="background-color: #2874a7; color: white; text-align: center;">PESO FRITO</th>
            <th style="background-color: #2874a7; color: white; text-align: center;">UOM</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($groupedProducts as $productId => $productData)
            <tr>
                <td> {{ $productData['product'] }} </td>
                <td> {{ $productData['stockInicial'] }} </td>
                <td> {{ $productData['ingreso'] }} </td>
                <td> {{ $productData['venta'] }} </td>
                <td> {{ $productData['salida'] }} </td>
                <td> {{ $productData['stockFinal'] }} </td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        @endforeach
    </tbody>
</table>
