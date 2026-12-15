<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>{{ $heading }}</title>
</head>
<body style="margin:0;padding:24px;background-color:#FFF8FA;font-family:Arial,Helvetica,sans-serif;color:#4A3B42;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:520px;margin:0 auto;background-color:#FFFFFF;border:1px solid #EADDE2;border-top:3px solid #B85C80;">
        <tr>
            <td style="padding:24px 28px 16px;background-color:#FFF8FA;border-bottom:1px solid #EADDE2;">
                <p style="margin:0 0 6px;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#9E4A6C;font-weight:bold;">
                    BLOOMIE FASHION
                </p>
                <h1 style="margin:0;font-family:Georgia,'Times New Roman',serif;font-size:22px;font-weight:600;color:#2B1E24;">
                    {{ $heading }}
                </h1>
            </td>
        </tr>
        <tr>
            <td style="padding:24px 28px;font-size:15px;line-height:1.65;">
                <p style="margin:0 0 14px;">Xin chào <strong>{{ $recipientName }}</strong>,</p>
                <p style="margin:0 0 20px;">{{ $intro }}</p>

                <div style="margin:0 0 20px;padding:18px 20px;background-color:#FCEBF1;border:1px solid #F6CFDD;text-align:center;">
                    <span style="display:block;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#9E4A6C;margin-bottom:6px;">
                        Mã xác nhận OTP của bạn
                    </span>
                    <span style="font-family:Consolas,'Courier New',monospace;font-size:32px;font-weight:700;letter-spacing:8px;color:#2B1E24;">
                        {{ $otp }}
                    </span>
                </div>

                <p style="margin:0 0 10px;font-size:13.5px;color:#7A6670;">
                    Mã OTP có hiệu lực trong <strong>5 phút</strong> và chỉ dùng được tối đa 5 lần nhập.
                </p>
                <p style="margin:0;font-size:13.5px;color:#7A6670;">
                    Nếu bạn không thực hiện yêu cầu này, hãy bỏ qua email và không chia sẻ mã cho bất kỳ ai.
                </p>
            </td>
        </tr>
        <tr>
            <td style="padding:14px 28px;background-color:#FBF6F0;border-top:1px solid #EADDE2;font-size:12px;color:#7A6670;text-align:center;">
                {{ config('shop.name') }} · {{ config('shop.slogan') }}
            </td>
        </tr>
    </table>
</body>
</html>
