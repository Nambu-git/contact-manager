<!doctype html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css','resources/css/style.css' ,'resources/js/app.js'])
</head>

<body>
    <div class="adminContentsArea">
        <div class="leftContents">

        </div>
        <div class="rightContents">
            <main class="adminMain">
                <div class="adminMainFlex">
                </div>
                <div class="contentsArea">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>

</html>