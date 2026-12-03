<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Edukasi Gender') | Edukasi Kesetaraan Gender</title>
    
    <link rel="stylesheet" href="{{ asset('assets/fontsource-poppins-5.2.6/poppins.css') }}" integrity="sha384-nwg8gpr+C6TEsKzESgpXYPHaDiwywyr9E3xysc/dQv4kc5m4pH99mMNS4ow45FFa" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-5.3.3/bootstrap.min.css') }}" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-icons-1.11.1/bootstrap-icons.css') }}" integrity="sha384-4LISF5TTJX/fLmGSxO53rV4miRxdg84mZsxmO8Rx5jGtp/LbrixFETvWa5a6sESd" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" integrity="sha384-gU73vTER84dkgXDMZy7xgysfKucgdjqNNb481Zqbe1OMnC4XKz6cr/F/+HBNh3ZL" crossorigin="anonymous">
</head>
<body class="d-flex flex-column min-vh-100">

    {{-- Header --}}
    @include('partials.header')

    {{-- Konten --}}
    <main class="container my-4 flex-grow-1">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')

    <script src="{{ asset('assets/bootstrap-5.3.3/bootstrap.bundle.min.js') }}" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="{{ asset('js/confirm.js') }}" integrity="sha384-Q8V9LwUVkN0avGhI+tDEX/ehyHQe5fvBAymKOfg71QHhym1yl7tOEBlu8zM+YAZZ" crossorigin="anonymous"></script>
</body>
</html>