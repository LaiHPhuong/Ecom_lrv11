<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Error_403</title>
</head>
<body>
    <div class="box404">
        <img src="{{ URL::to('/resources/images/error.svg') }}" class="logo-404" />

        <div class="info_404">
            <div class="title">
                403
            </div>
            <div class="subtitle">
                SORRY, PAGE NOT FOUND 😭
            </div>
            <div class="subtitle2">
                The page you are looking for not available!
            </div>
            <div class="btnback">
                <a href="{{ URL::to('/') }}">
                    Back to home
                </a>
            </div>
        </div>

    </div>


    <style type="text/css">
        body{
            margin: 0;
            padding: 0;

            font-family: "Open Sans", sans-serif;
        }

        @import url('https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap');
        @keyframes floating {
            from {
                transform: translateY(0px);
            }
            65% {
                transform: translateY(15px);
            }
            to {
                transform: translateY(0px);
            }
        }

        .box404{
            position: relative;
            background-image: url( {{ URL::to('/resources/images/bg_404.jpg') }} );
            background-repeat: no-repeat;
            background-size: cover;
            background-position: top center;
            background-attachment: fixed;

            height: 100vh;
            margin: 0;
            overflow: hidden;
        }
        .logo-404 {
            position: absolute;
            margin-left: auto;
            margin-right: auto;
            left: 0;
            right: 0;
            top: 5%;
            width: 450px;

            animation: floating 3s infinite ease-in-out;
        }
        .info_404{
            margin-left: auto;
            margin-right: auto;

            position: absolute;
            bottom: 7%;
            left: 0;
            right: 0;

            width: 500px;
            text-align: center;
            color: #495057;
        }
        .title{
            font-size: 60px;
            font-weight: bold;
        }
        .subtitle{
            margin: 10px 0;
            text-transform: uppercase;
            font-size: 25px;
            font-weight: 500;
        }
        .subtitle2{
            font-size: 14px;
            color: #878a99;
            margin-bottom: 15px;
        }
        .btnback{
            text-align: center;
        }
        .btnback a{
            display: inline-block;
            background: #0ab39c;
            border-radius: 5px;
            padding: 7px 20px;
            color: #fff;
            text-decoration: none;
        }

    </style>


</body>
</html>
