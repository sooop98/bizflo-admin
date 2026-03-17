<!-- app/Views/emails/reject_email.php -->
<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">
    <title>Bizflo 회원가입 승인 안내</title>
    <style>
        /* 기본 스타일 리셋 */
        body,
        table,
        td,
        a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }

        table,
        td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #f2f2f5;
        }

        /* 링크 스타일 */
        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }
    </style>
</head>

<body style="background-color: #f2f2f5; margin: 0 !important; padding: 0 !important;">
    <table width="100%">
        <tr>
            <td align="center">
                <table width="100%" style="max-width: 600px;">
                    <tr>
                        <td align="center" valign="top" style="background-color: #5542D4; padding: 20px 0;">
                            <h1 style="font-size: 36px; font-weight: bold; color: #ffffff; margin: 0;">Bizflo</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color: #ffffff; padding: 40px 30px;">
                            <table width="100%">
                                <tr>
                                    <td align="center"
                                        style="font-size: 24px; font-weight: bold; color: #333333; padding-bottom: 25px;">
                                        회원가입이 승인되었습니다!
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 16px; color: #555555; padding-bottom: 20px;">
                                        안녕하세요, <span
                                            style="color: #5542D4; font-weight: bold;"><?= $username ?></span> 님.
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 16px; color: #555555; padding-bottom: 10px;">
                                        Bizflo 회원가입 신청이 성공적으로 승인되었습니다. 이제 Bizflo의 모든 기능을 자유롭게 이용하실 수 있습니다.
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 16px; color: #555555; padding-bottom: 30px;">
                                        아래 버튼을 클릭하여 Bizflo에 로그인하세요.
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="padding-bottom: 30px;">
                                        <table border="0" cellspacing="0" cellpadding="0">
                                            <tr>
                                                <td align="center"
                                                    style="border-radius: 8px; background-color: #5542D4;">
                                                    <a href="http://somsowb.werunicon.com/login" target="_blank"
                                                        style="font-size: 16px; font-family: 'Malgun Gothic', '맑은 고딕', sans-serif; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 14px 28px; border: 1px solid #5542D4; display: inline-block; font-weight: bold;">Bizflo
                                                        로그인하기</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left"
                                        style="font-family: 'Malgun Gothic', '맑은 고딕', sans-serif; font-size: 15px; line-height: 1.6; color: #555555; padding-bottom: 20px;">
                                        로그인에 문제가 있거나 궁금한 점이 있으시면 언제든지 고객센터로 문의해주세요.
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left"
                                        style="font-family: 'Malgun Gothic', '맑은 고딕', sans-serif; font-size: 15px; line-height: 1.6; color: #555555;">
                                        감사합니다.<br>
                                        Bizflo 팀 드림
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="background-color: #e9e9e9; padding: 25px 30px;">
                            <div style="font-size: 13px; color: #888888;">© 2025 Bizflo. All rights reserved.</div>
                            <div style="font-size: 12px; color: #888888;">본 메일은 발신 전용입니다. 문의는 고객센터를 이용해주세요.</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>