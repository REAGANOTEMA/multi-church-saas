<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset your {{ config('kingdom.name') }} password</title>
</head>
<body style="margin:0;padding:0;background-color:#f8f5ee;color:#263241;font-family:Arial,Helvetica,sans-serif;">
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f8f5ee;">
        <tr>
            <td align="center" style="padding:24px 12px;">
                <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="max-width:600px;border:1px solid #0b1f3a;background-color:#ffffff;">
                    <tr>
                        <td>@include('emails.brand-header')</td>
                    </tr>
                    <tr>
                        <td style="padding:36px 32px;">
                            <p style="margin:0 0 20px;font-family:Georgia,serif;font-size:26px;line-height:1.3;color:#0b1f3a;">Reset your password</p>
                            <p style="margin:0 0 16px;font-size:15px;line-height:1.7;color:#263241;">
                                @if (! empty($user?->name))Hello {{ $user->name }},<br>@endif
                                We received a request to reset your {{ config('kingdom.name') }} password.
                            </p>
                            <p style="margin:0 0 28px;font-size:15px;line-height:1.7;color:#263241;">
                                Use the button below to choose a new password. This link expires soon and can be used once.
                            </p>
                            <p style="margin:0 0 28px;">
                                <a href="{{ $url }}" style="display:inline-block;padding:14px 26px;background-color:#0b1f3a;color:#f8f5ee;font-size:14px;font-weight:bold;text-decoration:none;">Reset password</a>
                            </p>
                            <p style="margin:0;font-size:13px;line-height:1.7;color:#263241;">
                                If the button does not work, copy this address into your browser:<br>
                                <a href="{{ $url }}" style="color:#0b1f3a;word-break:break-all;">{{ $url }}</a>
                            </p>
                            <p style="margin:28px 0 0;padding-top:20px;border-top:1px solid #0b1f3a;font-size:13px;line-height:1.7;color:#263241;">
                                If you did not request a password reset, you can ignore this message. Your password will remain unchanged.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 32px;background-color:#061629;color:#f8f5ee;">
                            <p style="margin:0;font-family:Georgia,serif;font-size:16px;color:#f8f5ee;">{{ config('kingdom.name') }}</p>
                            <p style="margin:10px 0 0;font-size:12px;line-height:1.7;color:#e2c96f;">
                                {{ config('kingdom.developer') }} ·
                                <a href="{{ config('kingdom.developer_url') }}" style="color:#e2c96f;">{{ config('kingdom.developer_url') }}</a> ·
                                <a href="tel:{{ config('kingdom.developer_phone') }}" style="color:#e2c96f;">{{ config('kingdom.developer_phone') }}</a>
                            </p>
                            <p style="margin:10px 0 0;font-size:12px;line-height:1.7;color:#f8f5ee;">
                                {{ config('kingdom.scriptures.colossians.0') }} — {{ config('kingdom.scriptures.colossians.1') }} ({{ config('kingdom.bible_translation') }})
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
