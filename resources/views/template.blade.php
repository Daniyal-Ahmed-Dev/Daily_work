<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car website -  @yield('title') Page</title>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="{{ asset ('css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{ asset ('css/style.css')}}">
    <script src="{{ asset ('js/bootstrap.min.js')}}"></script>
    <script src="{{ asset ('js/style.js')}}"></script>

</head>

<body>
    @includeif('header')

    @includeif('slider')

    @yield('home')
    @yield('about')
    @yield('contact')
    @yield('gallery')


    
    @includeif('footer')


</body>

</html>