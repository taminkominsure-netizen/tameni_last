<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    {{-- Use Bootstrap from CDN instead of missing local file --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Insurance System</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,600" rel="stylesheet">

    <!-- Styles -->
    <style>
        html,
        body {
            background-color: #fff;
            color: #636b6f;
            font-family: 'Nunito', sans-serif;
            font-weight: 200;
            height: 100vh;
            margin: 0;
        }

        .full-height {
            height: 100vh;
        }

        .flex-center {
            align-items: center;
            display: flex;
            justify-content: center;
        }

        .position-ref {
            position: relative;
        }

        .top-right {
            position: absolute;
            right: 10px;
            top: 18px;
        }

        .content {
            text-align: center;
        }

        .title {
            font-size: 84px;
        }

        .links>a {
            color: #636b6f;
            padding: 0 25px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .1rem;
            text-decoration: none;
            text-transform: uppercase;
        }

        .m-b-md {
            margin-bottom: 30px;
        }
    </style>
</head>

<body>
    <div class="flex-center position-ref full-height">
        <div class="content">
            <div class="title m-b-md ">
                {{-- Use available default image instead of missing blueray_logo.jpg --}}
                <img class="img-thumbnail image-preview" style="border: 1px solid #3ea23e; width: 20% !important;" src="{{ asset('style_files/shared/images_default/default.jpg') }}" alt="Support Ticket">
            </div>
            <div class="m-b-md-12">
                <h1 style="color: blue;">Insurance System</h1>
                <hr>
                <h1 style="color: blue;">Ticket Number : ( @isset ($end_error_ticket){{ $end_error_ticket->id }}@endisset )</h1>
                <hr>
                <h2 style="color:red">Please contact the technical support department to solve this problem</h2>
                {{-- <h2 style="color: royalblue;">Landline :+962 6 534 2861 || Mobile : +962 79 851 7788 || E-mail : support@bluerayws.com</h2> --}}
                <h2><a href="{{ route('super_admin.dashboard') }}">Back To Dashboard Page</a></h2>
            </div>
        </div>
    </div>
</body>

</html>