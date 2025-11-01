<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>LIST BARANG</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a href="{{  route('barang.index') }}" class="navbar-brand">LIST BARANG</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="{{ route('barang.index') }}" class="nav-link">HOME</a></li>
                    <li class="nav-item"><a href="{{ route('barang.create') }}" class="nav-link">ADD ITEM</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <footer>
        <small>@ {{ date('Y') }} ItemList by ZawSaa</small>
    </footer>
</body>
</html>
