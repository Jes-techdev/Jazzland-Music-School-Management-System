<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activate Your Student Account</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6;">

    <h2>Welcome to Jazzland Music School!</h2>

    <p>Hello {{ $student->first_name }},</p>

    <p>
        Your student portal account has been created.
        To get started, please verify your email address by clicking
        the activation button below. Once activated, you can log in
        using your student username and the password you created
        during registration.
    </p>

    <p>
        Your student username is:
        <strong>{{ $student->user->username }}</strong>
    </p>

    <p>
        Click the button below to verify your email address and
        activate your student account:
    </p>

    <p style="margin: 25px 0;">
        <a href="{{ $activationUrl }}"
           style="background-color: #1d4ed8; color: #ffffff;
                  padding: 12px 22px; text-decoration: none;
                  border-radius: 5px; display: inline-block;">
            Activate My Student Account
        </a>
    </p>

    <p>
        This activation link expires after 30 minutes and can only
        be used while your account is pending.
    </p>

    <p>
        If you did not expect this email, please contact
        Jazzland Music School.
    </p>

    <p>
        Kind regards,<br>
        <strong>Jazzland Music School</strong>
    </p>

</body>
</html>
