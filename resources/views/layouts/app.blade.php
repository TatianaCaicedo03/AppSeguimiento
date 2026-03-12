
<!DOCTYPE html>
<html>
<head>
    <title> GESTION Y SEGUIMIENTO A ETAPA PRODUCTIVA </title>

</head>
<body>

    <div class="container">
        <style>

            body{
                background:#f4f6f9;
            }

            .sidebar{
                position:fixed;
                left:0;
                top:0;
                width:220px;
                height:100%;
                background:#3c4b64;
                color:white;
                padding-top:20px;
            }

            .sidebar h4{
                text-align:center;
                margin-bottom:30px;
            }

            .sidebar a{
                display:block;
                color:white;
                padding:12px 20px;
                text-decoration:none;
                font-size:14px;
            }

            .sidebar a:hover{
                background:#2f3b52;
            }

            .main-content{
                margin-left:220px;
                padding:30px;
            }

            .card-box{
                background:white;
                border-radius:8px;
                padding:15px;
                display:flex;
                align-items:center;
                box-shadow:0 2px 6px rgba(0,0,0,0.1);
            }

            .card-icon{
                width:45px;
                height:45px;
                border-radius:6px;
                display:flex;
                align-items:center;
                justify-content:center;
                color:white;
                font-size:20px;
                margin-right:15px;
            }

            .bg1{background:#17a2b8;}
            .bg2{background:#dc3545;}
            .bg3{background:#28a745;}
            .bg4{background:#ffc107;}

        </style>
        @yield('content')
</div>
</body>
</html>
