

<!DOCTYPE html>
<html>

<head>
    <title>Laravel</title>
</head>

<body>

    <h1>This is a Heading {{ $product['name'] }}</h1>
    <p>Il y a {{ $product['nombre'] }} en stock</p>
    <p>Disponibilité :{{ $product['Etat'] }} </p>


    @if($product['nombre'] > 40)

        <span style="color :green">En stock</span>
    @elseif($product['nombre'] > 0)
        <span style="color :orange"><strong>limité</strong> </span>
    @else
        <span style="color :red">Rupture de stock</span>
    @endif


</body>

</html>