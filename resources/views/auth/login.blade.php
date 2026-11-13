<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login SIMONEVKOM</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            min-height: 100%;
            margin: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;

            /* BACKGROUND */
            background-image:
                linear-gradient(
                    rgba(4, 24, 65, 0.38),
                    rgba(4, 24, 65, 0.38)
                ),
                url('{{ asset('image/bg-login.png') }}');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;

            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 30px 15px;
        }

        /* LOGIN CARD */
        .login-card {
            width: 332px;
            min-height: 458px;

            background: #ffffff;

            border-radius: 29px;

            padding: 30px 33px;

            box-shadow: 7px 9px 0 rgba(0, 0, 0, 0.30);
        }

        /* LOGO BANYUMAS */
        .logo {
            width: 82px;
            height: 82px;

            object-fit: contain;

            display: block;

            margin: 0 auto 5px;
        }

        /* TITLE */
        .title {
            font-size: 29px;
            font-weight: 700;

            line-height: 1;

            text-align: center;

            color: #050505;

            margin: 0 0 5px;
        }

        /* SUBTITLE */
        .subtitle {
            font-size: 11px;
            line-height: 1.3;

            text-align: center;

            color: #4b4b4b;

            margin: 0 auto 25px;
        }

        /* ERROR */
        .error-box {
            background: #fee2e2;
            color: #dc2626;

            padding: 9px 12px;

            border-radius: 10px;

            margin-bottom: 15px;

            font-size: 11px;

            line-height: 1.4;
        }

        /* INPUT */
        .input-box {
            width: 100%;
            height: 38px;

            border: none;
            outline: none;

            background: #ededed;

            border-radius: 15px;

            padding: 0 15px;

            font-size: 12px;

            color: #333;

            margin-bottom: 15px;
        }

        .input-box::placeholder {
            color: #777;
        }

        .input-box:focus {
            background: #e8e8e8;

            box-shadow: 0 0 0 2px rgba(11, 50, 112, 0.25);
        }

        /* LUPA PASSWORD */
        .forgot {
            display: block;

            text-align: right;

            font-size: 9px;

            color: #164b87;

            text-decoration: none;

            margin-top: -4px;
            margin-bottom: 20px;
        }

        .forgot:hover {
            text-decoration: underline;
        }

        /* LOGIN BUTTON */
        .login-button {
            width: 135px;
            height: 37px;

            display: block;

            margin: 0 auto 16px;

            border: none;

            border-radius: 20px;

            background: #0b3270;

            color: white;

            font-size: 14px;

            font-weight: 700;

            cursor: pointer;

            transition: 0.2s;
        }

        .login-button:hover {
            background: #08295c;
            transform: translateY(-1px);
        }

        /* BACK BUTTON */
        .back-button {
            width: 135px;
            height: 37px;

            display: block;

            margin: 0 auto;

            border: none;

            border-radius: 20px;

            background: #cbd0e8;

            color: #111;

            font-size: 14px;

            font-weight: 700;

            cursor: pointer;

            transition: 0.2s;
        }

        .back-button:hover {
            background: #b9bfdc;
            transform: translateY(-1px);
        }

        /* RESPONSIVE */
        @media (max-width: 500px) {
            body {
                padding: 20px 15px;
            }

            .login-card {
                width: 88%;
                max-width: 332px;

                padding-left: 28px;
                padding-right: 28px;
            }
        }
    </style>
</head>

<body>

    <!-- LOGIN CARD -->
    <div class="login-card">

        <!-- LOGO BANYUMAS -->
        <img
            src="{{ asset('image/logo-banyumas.png') }}"
            alt="Logo Kabupaten Banyumas"
            class="logo"
        >

        <!-- JUDUL -->
        <h1 class="title">
            SIMONEVKOM
        </h1>

        <!-- SUBTITLE -->
        <p class="subtitle">
            Sistem Informasi Monitoring dan Evaluasi<br>
            Dinas Komunikasi dan Informatika
        </p>

        <!-- ERROR LOGIN -->
        @if ($errors->any())
            <div class="error-box">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- FORM LOGIN -->
        <form
            action="{{ route('login.post') }}"
            method="POST"
        >

            @csrf

            <!-- USERNAME -->
            <input
                type="text"
                name="username"
                value="{{ old('username') }}"
                placeholder="Username"
                required
                autocomplete="username"
                class="input-box"
            >

            <!-- PASSWORD -->
            <input
                type="password"
                name="password"
                placeholder="Password"
                required
                autocomplete="current-password"
                class="input-box"
            >

            <!-- LUPA PASSWORD -->
            <a
                href="#"
                class="forgot"
            >
                Lupa Password
            </a>

            <!-- LOGIN -->
            <button
                type="submit"
                class="login-button"
            >
                LOGIN
            </button>

            <!-- BACK -->
            <button
                type="button"
                class="back-button"
                onclick="window.location.href='{{ route('landing') }}'"
            >
                BACK 
            </button>

        </form>

    </div>

</body>
</html>