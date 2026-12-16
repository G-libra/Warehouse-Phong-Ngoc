<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Core\Config;
use PHPMailer\PHPMailer\PHPMailer;

final class Mailer
{
    /**
     * Gửi email thông qua SMTP.
     *
     * @throws \RuntimeException
     */
    public static function send(
        string $toEmail,
        string $toName,
        string $subject,
        string $htmlBody,
        ?string $textBody = null
    ): void {
        $config = Config::all();

        $mailConfig =
            is_array($config['mail'] ?? null)
                ? $config['mail']
                : [];

        $host =
            trim(
                (string) (
                    $mailConfig['host']
                    ?? ''
                )
            );

        $port =
            (int) (
                $mailConfig['port']
                ?? 587
            );

        $username =
            trim(
                (string) (
                    $mailConfig['username']
                    ?? ''
                )
            );

        $password =
            (string) (
                $mailConfig['password']
                ?? ''
            );

        $encryption =
            strtolower(
                trim(
                    (string) (
                        $mailConfig['encryption']
                        ?? 'tls'
                    )
                )
            );

        $from =
            trim(
                (string) (
                    $mailConfig['from']
                    ?? ''
                )
            );

        $fromName =
            trim(
                (string) (
                    $mailConfig['from_name']
                    ?? ''
                )
            );


        /*
         * ==========================================================
         * VALIDATE SMTP CONFIG
         * ==========================================================
         */

        if ($host === '') {
            throw new \RuntimeException(
                'SMTP chưa được cấu hình: MAIL_HOST đang trống.'
            );
        }

        if (
            $port < 1
            || $port > 65535
        ) {
            throw new \RuntimeException(
                'Cấu hình SMTP không hợp lệ: MAIL_PORT phải nằm trong khoảng 1-65535.'
            );
        }

        if ($from === '') {
            throw new \RuntimeException(
                'Địa chỉ email người gửi chưa được cấu hình: MAIL_FROM_ADDRESS đang trống.'
            );
        }

        if (
            !filter_var(
                $from,
                FILTER_VALIDATE_EMAIL
            )
        ) {
            throw new \RuntimeException(
                'Địa chỉ email người gửi không hợp lệ.'
            );
        }

        if (
            !filter_var(
                $toEmail,
                FILTER_VALIDATE_EMAIL
            )
        ) {
            throw new \RuntimeException(
                'Địa chỉ email người nhận không hợp lệ.'
            );
        }

        if (
            !in_array(
                $encryption,
                [
                    '',
                    'tls',
                    'ssl',
                ],
                true
            )
        ) {
            throw new \RuntimeException(
                'MAIL_ENCRYPTION không hợp lệ. Chỉ hỗ trợ: tls, ssl hoặc để trống.'
            );
        }

        if (
            $username !== ''
            && $password === ''
        ) {
            throw new \RuntimeException(
                'SMTP_USERNAME đã được cấu hình nhưng SMTP_PASSWORD đang trống.'
            );
        }

        if (
            $username === ''
            && $password !== ''
        ) {
            throw new \RuntimeException(
                'SMTP_PASSWORD đã được cấu hình nhưng SMTP_USERNAME đang trống.'
            );
        }


        /*
         * ==========================================================
         * CREATE PHPMailer
         * ==========================================================
         */

        $mail =
            new PHPMailer(true);

        try {

            $mail->CharSet =
                'UTF-8';

            $mail->Encoding =
                'base64';

            $mail->isSMTP();

            $mail->Host =
                $host;

            $mail->Port =
                $port;

            $mail->SMTPAuth =
                $username !== '';

            if ($mail->SMTPAuth) {

                $mail->Username =
                    $username;

                $mail->Password =
                    $password;
            }


            /*
             * SMTP encryption.
             *
             * tls -> STARTTLS
             * ssl -> SMTPS
             * none -> không mã hóa
             */
            if ($encryption === 'ssl') {

                $mail->SMTPSecure =
                    PHPMailer::ENCRYPTION_SMTPS;

                $mail->SMTPAutoTLS =
                    false;

            } elseif ($encryption === 'tls') {

                $mail->SMTPSecure =
                    PHPMailer::ENCRYPTION_STARTTLS;

                $mail->SMTPAutoTLS =
                    true;

            } else {

                $mail->SMTPSecure =
                    false;

                $mail->SMTPAutoTLS =
                    false;
            }


            $mail->Timeout =
                20;

            $mail->SMTPDebug =
                0;

            $mail->Debugoutput =
                static function (
                    string $message,
                    int $level
                ): void {
                    error_log(
                        '[PHPMailer]['
                        . $level
                        . '] '
                        . $message
                    );
                };


            /*
             * From.
             */
            $mail->setFrom(
                $from,
                $fromName !== ''
                    ? $fromName
                    : 'Công Ty TNHH Phong Ngọc'
            );


            /*
             * To.
             */
            $mail->addAddress(
                $toEmail,
                $toName
            );


            /*
             * Message.
             */
            $mail->Subject =
                $subject;

            $mail->isHTML(true);

            $mail->Body =
                $htmlBody;

            $mail->AltBody =
                $textBody
                ?? strip_tags(
                    str_replace(
                        [
                            '<br>',
                            '<br/>',
                            '<br />',
                            '</p>',
                        ],
                        PHP_EOL,
                        $htmlBody
                    )
                );


            /*
             * Send.
             */
            $mail->send();

        } catch (\Throwable $e) {

            error_log(
                '[Mailer] SMTP send failed'
                . ' | host=' . $host
                . ' | port=' . $port
                . ' | encryption=' . (
                    $encryption !== ''
                        ? $encryption
                        : 'none'
                )
                . ' | auth=' . (
                    $mail->SMTPAuth
                        ? 'yes'
                        : 'no'
                )
                . ' | from=' . $from
                . ' | to=' . $toEmail
                . ' | error=' . $e->getMessage()
            );

            throw new \RuntimeException(
                'Không thể gửi email: '
                . $e->getMessage(),
                0,
                $e
            );
        }
    }


    /**
     * Gửi OTP đặt lại mật khẩu.
     *
     * OTP chỉ tồn tại trong email.
     * Không gửi link reset password.
     *
     * @throws \RuntimeException
     */
    public static function sendPasswordResetOtpEmail(
        string $toEmail,
        string $toName,
        string $otp,
        int $expiresInMinutes = 5
    ): void {
        $subject =
            'Mã OTP đặt lại mật khẩu';

        $safeName =
            htmlspecialchars(
                $toName !== ''
                    ? $toName
                    : 'bạn',
                ENT_QUOTES,
                'UTF-8'
            );

        $safeOtp =
            htmlspecialchars(
                $otp,
                ENT_QUOTES,
                'UTF-8'
            );

        $htmlBody = <<<HTML
<!doctype html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Mã OTP đặt lại mật khẩu</title>
</head>

<body
    style="
        margin:0;
        padding:0;
        background:#f4f6f5;
        font-family:Arial,Helvetica,sans-serif;
        color:#14171F;
    "
>
    <div
        style="
            max-width:600px;
            margin:30px auto;
            background:#ffffff;
            border:1px solid #e1e5e3;
            border-radius:10px;
            overflow:hidden;
        "
    >

        <div
            style="
                padding:22px 24px;
                background:#1F4B43;
                color:#ffffff;
            "
        >
            <div
                style="
                    font-size:20px;
                    font-weight:700;
                "
            >
                Công Ty TNHH Phong Ngọc
            </div>

            <div
                style="
                    margin-top:5px;
                    font-size:13px;
                    opacity:.8;
                "
            >
                Xác minh đặt lại mật khẩu
            </div>
        </div>


        <div
            style="
                padding:24px;
                font-size:14px;
                line-height:1.7;
            "
        >

            <p>
                Xin chào {$safeName},
            </p>

            <p>
                Chúng tôi nhận được yêu cầu đặt lại mật khẩu
                cho tài khoản của bạn.
            </p>

            <p>
                Mã OTP của bạn là:
            </p>

            <div
                style="
                    margin:24px 0;
                    padding:18px;
                    background:#f4f6f5;
                    border:1px solid #e1e5e3;
                    border-radius:8px;
                    text-align:center;
                    letter-spacing:8px;
                    font-size:32px;
                    line-height:1;
                    font-weight:700;
                    color:#1F4B43;
                "
            >
                {$safeOtp}
            </div>

            <p>
                Mã OTP có hiệu lực trong
                <strong>{$expiresInMinutes} phút</strong>
                và chỉ được sử dụng một lần.
            </p>

            <p>
                Nếu bạn không yêu cầu đặt lại mật khẩu,
                hãy bỏ qua email này.
            </p>

        </div>


        <div
            style="
                padding:16px 24px;
                border-top:1px solid #e1e5e3;
                color:#6b7280;
                font-size:12px;
            "
        >
            Email được gửi tự động từ hệ thống.
            Vui lòng không trả lời trực tiếp email này.
        </div>

    </div>
</body>

</html>
HTML;


        $textBody =
            "Xin chào {$toName},\n\n"
            . "Chúng tôi nhận được yêu cầu đặt lại mật khẩu "
            . "cho tài khoản của bạn.\n\n"
            . "Mã OTP của bạn là: "
            . $otp
            . "\n\n"
            . "Mã OTP có hiệu lực trong "
            . $expiresInMinutes
            . " phút và chỉ được sử dụng một lần.\n\n"
            . "Nếu bạn không yêu cầu đặt lại mật khẩu, "
            . "hãy bỏ qua email này.";

        self::send(
            $toEmail,
            $toName,
            $subject,
            $htmlBody,
            $textBody
        );
    }


    /**
     * Phương thức cũ được giữ lại để không gây lỗi
     * nếu còn code cũ đang gọi.
     *
     * @deprecated Luồng mới dùng OTP.
     *
     * @throws \RuntimeException
     */
    public static function sendPasswordResetEmail(
        string $toEmail,
        string $toName,
        string $token
    ): void {
        $appUrl =
            rtrim(
                (string) Config::get(
                    'app.url',
                    'http://localhost:8080'
                ),
                '/'
            );

        $resetUrl =
            $appUrl
            . '/reset-password?token='
            . rawurlencode($token);

        $subject =
            'Đặt lại mật khẩu tài khoản';

        $safeName =
            htmlspecialchars(
                $toName !== ''
                    ? $toName
                    : 'bạn',
                ENT_QUOTES,
                'UTF-8'
            );

        $safeUrl =
            htmlspecialchars(
                $resetUrl,
                ENT_QUOTES,
                'UTF-8'
            );

        $htmlBody = <<<HTML
<!doctype html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đặt lại mật khẩu</title>
</head>

<body
    style="
        margin:0;
        padding:0;
        background:#f4f6f5;
        font-family:Arial,Helvetica,sans-serif;
        color:#14171F;
    "
>
    <div
        style="
            max-width:600px;
            margin:30px auto;
            background:#ffffff;
            border:1px solid #e1e5e3;
            border-radius:10px;
            overflow:hidden;
        "
    >

        <div
            style="
                padding:22px 24px;
                background:#1F4B43;
                color:#ffffff;
            "
        >
            <div
                style="
                    font-size:20px;
                    font-weight:700;
                "
            >
                Công Ty TNHH Phong Ngọc
            </div>
        </div>

        <div
            style="
                padding:24px;
                font-size:14px;
                line-height:1.7;
            "
        >

            <p>
                Xin chào {$safeName},
            </p>

            <p>
                Chúng tôi nhận được yêu cầu đặt lại mật khẩu
                cho tài khoản của bạn.
            </p>

            <p>
                Nhấn vào nút bên dưới để tạo mật khẩu mới:
            </p>

            <p style="margin:24px 0;">

                <a
                    href="{$safeUrl}"
                    style="
                        display:inline-block;
                        padding:12px 20px;
                        background:#C2571B;
                        color:#ffffff;
                        text-decoration:none;
                        border-radius:6px;
                        font-weight:600;
                    "
                >
                    Đặt lại mật khẩu
                </a>

            </p>

            <p>
                Nếu nút không hoạt động, bạn có thể sao chép
                đường dẫn sau vào trình duyệt:
            </p>

            <p
                style="
                    word-break:break-all;
                    padding:12px;
                    background:#f4f6f5;
                    border-radius:6px;
                    font-size:12px;
                "
            >
                {$safeUrl}
            </p>

        </div>

    </div>
</body>

</html>
HTML;

        $textBody =
            "Xin chào {$toName},\n\n"
            . "Mở liên kết sau để đặt lại mật khẩu:\n"
            . $resetUrl
            . "\n\n"
            . "Nếu bạn không yêu cầu đặt lại mật khẩu, "
            . "hãy bỏ qua email này.";

        self::send(
            $toEmail,
            $toName,
            $subject,
            $htmlBody,
            $textBody
        );
    }
}