<!-- app/Views/emails/reject_email.php -->
<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">
    <title>Bizflo 회원가입 승인 거절 안내</title>
    <style>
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
                        <td align="center" style="background-color: #dc504b; padding: 20px 0;">
                            <h1 style="font-size: 36px; font-weight: bold; color: #ffffff; margin: 0;">Bizflo</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color: #ffffff; padding: 40px 30px;">
                            <table width="100%">
                                <tr>
                                    <td align="center" style="font-size: 24px; font-weight: bold; color: #333333; padding-bottom: 25px;">
                                        회원가입 신청이 거절되었습니다.
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 16px; color: #555555; padding-bottom: 20px;">
                                        안녕하세요, <span style="color: #5542D4; font-weight: bold;"><?= $username ?></span> 님.
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 16px; color: #555555; padding-bottom: 10px;">
                                        Bizflo 회원가입 신청을 신중하게 검토하였으나, 안타깝게도 가입 승인이 어렵게 되었습니다.
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 16px; color: #555555; padding-bottom: 30px;">
                                        거절 사유는 다음과 같습니다.
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="padding-bottom: 30px;">
                                        <div style="display:inline-block; padding: 12px 20px; background-color: #f5f5f5; color: #d43f3a; border-radius: 4px; font-weight: bold; font-size: 14px; border-left: 4px solid #d43f3a; text-align: left; width: 93%;">
                                            거절사유 : <?= nl2br($reason) ?>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 15px; color: #555555; padding-bottom: 20px;">
                                        혹시 이 결정에 대해 문의사항이 있으시거나, 추가적인 정보 제공을 원하시면 언제든지 저희 고객센터로 연락 주시기 바랍니다.
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 15px; color: #555555;">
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