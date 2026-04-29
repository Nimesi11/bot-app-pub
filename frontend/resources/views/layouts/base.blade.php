<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="/bootstrap/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/TableDnD/0.9.1/jquery.tablednd.js" integrity="sha256-d3rtug+Hg1GZPB7Y/yTcRixO/wlI78+2m08tosoRn7A=" crossorigin="anonymous"></script>
    <style>
        html,
        body {
            height: 100%;
        }

        .sidebar {
            height: 100%;
            position: sticky;
            top: 0;
            z-index: 100;
            padding-top: 1rem;
            padding-bottom: 1rem;
        }

        .content {
            flex: 1;
            padding: 1rem;
            margin-left: 300px;
        }
    </style>
</head>
<body class="d-flex">
    @section('menu')
    @show
    @section('content')
    @show
    <script src="/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
