<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <main>
    <h1>SHOP PRODUCTS WITH LARAVEL </h1>
    <ul>
        <li>
            <a href="{{ route('shop.products.index')}}">Index</a>
        </li>
        <li>
            <a href="{{ route('shop.products.latest')}}">Latest</a>
        </li>
        <li>
            <a href="{{ route('shop.product.show')}}">Latest</a>
        </li>

    </ul>
    <form action="{{ route('shop.categories.show')}}" method="GET">
        <select name="category">
            <option value="electroniques">Electroniques</option>
            <option value="clothes">Clothes</option>
            <option value="cook">Cook</option>
            <input type="submit" >
        </select>
    </form>
    <form action="{{route('shop.search')}}" method="GET">
        <input type="text" name="term" placeholder="search ...">
        <input type="submit" value="search">
    </form>

    </main>
</body>
</html>
