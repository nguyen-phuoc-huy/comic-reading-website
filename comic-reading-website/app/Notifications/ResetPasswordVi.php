<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * Email "Đặt lại mật khẩu" bằng tiếng Việt (thay cho email tiếng Anh mặc định của Laravel).
 * Cách tạo liên kết và kiểm tra token vẫn do lớp ResetPassword gốc xử lý.
 */
class ResetPasswordVi extends ResetPassword
{
    protected function buildMailMessage($url)
    {
        $broker = config('auth.defaults.passwords');
        $expire = (int) config("auth.passwords.{$broker}.expire", 60);

        return (new MailMessage)
            ->subject('Đặt lại mật khẩu - ' . config('app.name'))
            ->view('emails.reset-password', [
                'url'     => $url,
                'expire'  => $expire,
                'appName' => config('app.name'),
            ]);
    }
}
