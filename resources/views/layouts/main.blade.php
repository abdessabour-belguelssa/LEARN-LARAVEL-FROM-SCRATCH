<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield("title")</title>
</head>
<body>
    <nav>
        <a href="{{route('admin.home')}}">HOME</a><br>
        <a href="{{route('admin.about')}}">ABOUT</a><br>
        <a href="{{route('admin.contact')}}">CONTACT</a><br>
    </nav>
    <main>
        @yield('content')
    </main>
    <footer>
        <div>
           <span> <i><b>Facebook</b></i> Abdesabour Bel</span>
           <span><i><b>Instagram</b></i> Abdesabour_7</span>
           <span> <i><b>platform</b></i> X Abdesabour_7</span>
        </div>
    </footer>
</body>
</html>
