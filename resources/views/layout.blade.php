<!DOCTYPE html>
<html>
<head>
    <title>BestOfBeauty</title>

    <style>

        body{
            font-family: Arial;
            background:#fff0f5;
            padding:20px;
        }

        .container{
            background:white;
            padding:20px;
            border-radius:12px;
        }

        h1{
            color:#ff69b4;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th, td{
            border:1px solid #ddd;
            padding:10px;
            text-align:center;
        }

        th{
            background:pink;
        }

        a, button{
            background:#ff69b4;
            color:white;
            padding:8px 12px;
            text-decoration:none;
            border:none;
            border-radius:8px;
            cursor:pointer;
        }

        input, textarea{
            width:100%;
            padding:10px;
            margin-top:5px;
            margin-bottom:15px;
            border-radius:8px;
            border:1px solid #ccc;
        }

        img{
            border-radius:10px;
        }

    </style>
</head>
<body>

<div class="container">

    @yield('content')

</div>

</body>
</html>