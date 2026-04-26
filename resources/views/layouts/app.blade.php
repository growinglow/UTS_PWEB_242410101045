<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Lirelle')</title>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <style>
        *{margin:0; padding:0;box-sizing:border-box;font-family:'Lora', serif;}
        body{background-color:#e8f0ff;color:#BAD6EB;min-height:100vh;display:flex;flex-direction:column}
        main{flex:1;padding:2rem}
        .alert{max-width:420px;margin:1rem auto 0;padding:1rem 1.2rem;border-radius:10px;font-size:1rem;text-align:center}
        .alert-error{background-color:#e8f0ff;color:#334EAC;border:1px solid #BAD6EB}
        .alert-success{background-color:#e8f0ff;color:#334EAC;border:1px solid #BAD6EB}
    </style>
</head>
<body>
    <x-navbar/>
    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <main>
        @yield('content')
    </main>
    <x-footer/>
</body>
</html>