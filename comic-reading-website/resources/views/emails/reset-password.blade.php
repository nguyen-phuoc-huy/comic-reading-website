<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đặt lại mật khẩu</title>
</head>
<body style="margin:0;padding:24px 12px;background:#f4f6f8;font-family:Arial,Helvetica,sans-serif;color:#212529;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                       style="max-width:560px;background:#ffffff;border-radius:8px;">
                    <tr>
                        <td style="background:#212529;color:#ffffff;padding:18px 32px;border-radius:8px 8px 0 0;font-size:20px;font-weight:bold;">
                            {{ $appName }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;font-size:15px;line-height:1.6;">
                            <p style="margin:0 0 16px;">Xin chào,</p>
                            <p style="margin:0 0 16px;">
                                Chúng tôi nhận được yêu cầu đặt lại mật khẩu cho tài khoản dùng địa chỉ email này.
                                Bấm vào nút bên dưới để tạo mật khẩu mới:
                            </p>

                            <p style="text-align:center;margin:28px 0;">
                                <a href="{{ $url }}"
                                   style="background:#0d6efd;color:#ffffff;text-decoration:none;padding:12px 28px;border-radius:6px;display:inline-block;font-weight:bold;">
                                    Đặt lại mật khẩu
                                </a>
                            </p>

                            <p style="margin:0 0 16px;">
                                Liên kết này sẽ hết hạn sau <strong>{{ $expire }} phút</strong>.
                                Nếu bạn không yêu cầu đặt lại mật khẩu, hãy bỏ qua email này, mật khẩu của bạn vẫn an toàn.
                            </p>

                            <p style="margin:24px 0 0;font-size:12px;color:#6c757d;border-top:1px solid #e9ecef;padding-top:16px;">
                                Nếu nút không bấm được, hãy sao chép địa chỉ dưới đây dán vào trình duyệt:<br>
                                <a href="{{ $url }}" style="color:#0d6efd;word-break:break-all;">{{ $url }}</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
