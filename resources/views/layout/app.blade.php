<!DOCTYPE html>
<html>
<head>
    <title>Showroom Mobil</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
        }

        body{
            background:#f5f5f5;
        }

        nav{
            background:#111827;
            color:white;
            padding:20px;
        }

        .hero{
            background:linear-gradient(to right,#111827,#374151);
            color:white;
            text-align:center;
            padding:70px 20px;
        }

        .hero h1{
            font-size:40px;
            margin-bottom:10px;
        }

        .container{
            width:90%;
            margin:auto;
            padding:40px 0;
        }

        .grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:20px;
        }

        .card{
            background:white;
            border-radius:10px;
            overflow:hidden;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
        }

        .card img{
            width:100%;
            height:180px;
            object-fit:cover;
        }

        .card-body{
            padding:15px;
        }

        .harga{
            color:green;
            font-weight:bold;
            margin:10px 0;
        }

        .btn{
            background:#111827;
            color:white;
            padding:10px 15px;
            text-decoration:none;
            border-radius:5px;
            display:inline-block;
        }

        footer{
            background:#111827;
            color:white;
            text-align:center;
            padding:20px;
            margin-top:30px;
        }
    </style>
</head>
<body>

<nav>
    <h2>Showroom Mobil</h2>
</nav>

@yield('content')

<footer>
    <p>© 2026 Showroom Mobil</p>
</footer>

</body>
</html>