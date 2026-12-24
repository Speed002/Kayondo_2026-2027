<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>400 Bad Request - KayondoBodaLoans</title>

    <link rel="shortcut icon" href="{{ asset('images/logo.png')}}" type="image/x-icon">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #1c374d;
            color: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }


        .container {
            width: 100%;
            max-width: 500px;
            text-align: center;
            background: #254660;
            border-radius: 20px;
            padding: 45px 35px;
            border: 1px solid rgba(148,163,184,0.2);
            box-shadow:
                0 20px 40px rgba(0,0,0,0.35),
                inset 0 1px rgba(255,255,255,0.05);
        }


        .logo {
            width: 55px;
            height: 55px;
            margin-bottom: 15px;
            object-fit: contain;
        }


        h1 {
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }


        .error-code {
            font-size: 72px;
            line-height: 1;
            font-weight: 700;
            letter-spacing: -3px;
            color: #38bdf8;
        }


        .title {
            font-size: 18px;
            font-weight: 600;
            color: #ffffff;
            margin-top: 10px;
        }


        p {
            margin: 15px 0 30px;
            color: #cbd5e1;
            font-size: 14px;
        }


        a {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            background: #0284c7;
            color: white;

            padding: 10px 22px;
            border-radius: 10px;

            text-decoration: none;
            font-size: 14px;
            font-weight: 600;

            transition: 0.2s ease;
        }


        a:hover {
            background: #0369a1;
            transform: translateY(-1px);
        }


        .footer {
            margin-top: 25px;
            font-size: 11px;
            color: #94a3b8;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>

        <img
            src="{{ asset('images/logo.png')}}"
            class="logo"
            alt="Kayondo Boda Loans"
        >

        <span class="error-code">
            400
        </span>

    </h1>


    <div class="title">
        Bad Request
    </div>


    <p>
        Sorry, the request could not be processed.
        Please try again or return to your dashboard.
    </p>


    <a href="{{ url('/dashboard') }}">
        Return to Dashboard
    </a>


    <div class="footer">
        KayondoBodaLoans
    </div>

</div>


</body>
</html>