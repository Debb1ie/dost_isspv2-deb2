<!DOCTYPE html>
<html>
<head>
    <title>User Invitation</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            -webkit-text-size-adjust: none;
            /* background-color: #104c84; */
            line-height: 1.4;
            margin: 0;
            padding: 0;
            height: 100%;
            width: 100% !important;
            font-family: Arial, Helvetica, sans-serif;
        }

        @media only screen and (max-width: 600px) {
            .message-container {
                width: 600px !important;
            }
        }

        .message-container {
            width: 100%;
            /* width: 80%;
            margin-top: 50px;
            margin-bottom: 50px; */
            background-color: white;
        }

        .header {
            display: flex;
            flex-direction: row;
            justify-content:space-between;
            align-items: center;
            line-height: 3px;
            background-color: #f2f2f2;
            padding: 25px 50px;
        }

        p.title {
            font-weight: bold;
        }

        p.address {
            font-size: 12px;
        }

        h1 {
            color: #1b7090;
            font-weight: 900;
            text-shadow: -1px 1px 2px rgba(0, 0, 0, 0.5), 
                1px -1px 0 rgba(255, 255, 255, 0.9);
        }

        h2 {
            color: #1b7090;
        }

        .message {
            line-height: 2;
            padding: 0 50px;
        }

        .message p {
            font-size: 14px;
        }

        .footer {
            font-size: 10px;
            color: dimgray;
            line-height: 10px;
            padding: 0 50px;
        }
        .button {
            background-color: #1b7090;
            border: none;
            color: white;
            padding: 10px 50px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            border-radius: 8px;
            cursor: pointer;
        }

    </style>
</head>
<body>
    <div class="message-container">
        <!-- Header -->
        <div class="header">
            <div style="width: 150px;display: flex; flex-direction: row; align-items: center;" >
                <img src="{{ config('app.url') }}/storage/assets/dost_logo.png" alt="DOST Logo" width="60px">
                <img src="{{ config('app.url') }}/storage/assets/dost_dx.png" alt="DOST DX Logo" width="70px">
            </div>
            <div style="width: 100%; padding-left: 20px;">
                <h1 class="title">ISSP Integrated System</h1>
            </div>
            <div style="width: 80px; display: flex; justify-content: end;"> 
                <img src="{{ config('app.url') }}/storage/assets/bagong_pilipinas.png" style="mix-blend-mode: multiply;" alt="Bagong Pilipinas Logo" width="70px" >
            </div>
        </div>

        <!-- Message -->
        <div class="message">
            <h2 style="text-align: center;">User Invitation</h2>
            <p>Dear <b>Mr./Ms. {{ $lname }}</b>,</p>
            <p>You have been invited to become a user of the <b>DOST ISSP Integrated System.</b></p>
            <p>Your temporary account details are as follows:</p>
            <div style="line-height: 0.5; margin: 25px 0;">
                <p><b>Username:</b> {{ $email }}</p>
                <p><b>Password:</b> {{ $password }}</p>
            </div>
            <div style="line-height: 1; margin: 20px 0;">
                <p>To begin, click the button or link below </p>
                <a href="{{ $url }}"><button class="button">Login to ISSP Integrated System</button></a>
                <p><a href="{{ $url }}" style="font-size: 10; color: #3092ca;">Click here to access the ISSP Integrated System</a></p>
            </div>
            <p>Thank you and have a productive day ahead!</p>
            <p><b>#1DOST4U</b></p>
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
