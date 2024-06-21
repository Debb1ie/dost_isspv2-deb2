{{-- <!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body>
    <h1>{{ config('app.name') }} - Reset Password</h1>
    <p>You are receiving this email because we received a password reset request for your account.</p>
    <p>
        <a href="{{ $url }}">Reset Password</a>
    </p>
    <p>This password reset link will expire in {{ $count }} minutes.</p>
    <p>If you did not request a password reset, no further action is required.</p>
    <p>testing</p>
</body>
</html> --}}
<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            -webkit-text-size-adjust: none;
            background-color: #104c84;
            height: 100%;
            line-height: 1.4;
            margin: 0;
            padding: 0;
            width: 100% !important;
            font-family: Arial, Helvetica, sans-serif;
        }

        @media only screen and (max-width: 600px) {
            .message-container {
                width: 600px !important;
            }
        }

        .message-container {
            width: 80%;
            margin-top: 50px;
            margin-bottom: 50px;
            padding: 50px;
            padding-bottom: 0;
            background-color: #f4f4fc;
        }

        .header {
            text-align: center;
            line-height: 3px;
        }

        p.title {
            font-weight: bold;
        }

        p.address {
            font-size: 12px;
        }

        h1 {
            font-weight: 500;
        }

        .message {
            line-height: 1;
        }

        .message p {
            font-size: 14px;
        }

        .footer {
            font-size: 10px;
            color: dimgray;
            line-height: 10px;
        }
    </style>
</head>
<body>
    <div class="message-container">
        <!-- Header -->
        <div class="header">
            <img src="{{ asset('storage/assets/logo.png') }}" alt="Logo" width="100px">
            <p class="title">Department of Science and Technology</p>
            <p class="address">DOST Compound, Gen. Santos Avenue Bicutan, Taguig City</p>
        </div>

        <!-- Message -->
        <div class="message">
            <br>
            <h1 style="text-align: center;">Reset Password</h1>
            <br>
            <p>Dear Ma'am/Sir <b>{{ $lname }}</b>,</p><br>
            <p>You are receiving this email because we received a password reset request for your account.</p><br>
            <p>
                Kindly click this <a href="{{ $url }}">Reset Password</a> link as it will expire in {{ $count }} minutes.
            </p><br>
            <p>If you did not request a password reset, no further action is required.</p><br>
            <p>Thank you.</p>
            <p>#1DOST4U</p>
        </div>

        <!-- Footer -->
        <br>
        <div class="footer">
            <p style="font-weight: bold; text-align: center;">***This is a system generated message. DO NOT REPLY TO THIS EMAIL.***</p>
            <p style="text-align: justify; line-height: 1.2;">DISCLAIMER: If you received this email by mistake and didn't initiate such request, please disregard and delete this email immediately; do not use it for any purpose, nor disclose its contents to anyone. This email (including any attachment/s) is confidential and/or may also be legally privileged. The sender cannot guarantee that email transmissions are secure or error-free as information may be corrupted, arrive late, incomplete, or contain viruses, and therefore does not accept any liability for any errors or omissions in the content of this message.</p>
        </div>
    </div>
</body>
</html>
