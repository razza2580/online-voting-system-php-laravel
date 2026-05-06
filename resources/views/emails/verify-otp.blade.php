<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Your Account Verification Code</title>
    <!-- Basic email client compatibility styles (cannot be inlined) -->
    <style type="text/css">
        /* Text size adjustment for mobile browsers */
        body,
        table,
        td,
        a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }

        /* Outlook specific table spacing reset */
        table,
        td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        /* Image rendering mode for Outlook */
        img {
            -ms-interpolation-mode: bicubic;
        }

        /* Apple Data Detectors (phone numbers, addresses) reset */
        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        /* Media queries for responsiveness (cannot be inlined) */
        @media screen and (max-width: 525px) {
            .wrapper {
                width: 100% !important;
                max-width: 100% !important;
            }

            .padding {
                padding: 10px !important;
            }

            .mobile-hide {
                display: none !important;
            }

            .img-max {
                width: 100% !important;
                max-width: 100% !important;
                height: auto !important;
            }

            .column-responsive {
                display: block !important;
                width: 100% !important;
            }

            .otp-code-mobile {
                font-size: 24px !important;
                padding: 8px 15px !important;
            }
        }
    </style>
</head>

<body
    style="margin: 0; padding: 0; background-color: #f6f6f6; font-family: Arial, sans-serif; -webkit-font-smoothing: antialiased; width: 100% !important; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%;">

    <!-- Outer table for background and centering -->
    <table border="0" cellpadding="0" cellspacing="0" width="100%"
        style="border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt;">
        <tr>
            <td align="center" style="padding: 20px 0; mso-table-lspace: 0pt; mso-table-rspace: 0pt;">
                <!-- Main container table -->
                <table border="0" cellpadding="0" cellspacing="0" width="600" class="wrapper"
                    style="border-collapse: collapse; background-color: #ffffff; border-radius: 8px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); mso-table-lspace: 0pt; mso-table-rspace: 0pt;">
                    <tr>
                        <td
                            style="padding: 30px 40px; text-align: center; mso-table-lspace: 0pt; mso-table-rspace: 0pt;">
                            <!-- Header -->
                            <h1
                                style="margin: 0; font-size: 28px; color: #333333; line-height: 1.2; padding-bottom: 15px; border-bottom: 1px solid #eeeeee;">
                                Account Verification
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 20px 40px; mso-table-lspace: 0pt; mso-table-rspace: 0pt;">
                            <!-- Content Area -->
                            <p style="margin: 0 0 15px 0; font-size: 16px; line-height: 1.6; color: #555555;">
                                @auth
                                    Hello {{ auth()->user()->name }},
                                @else
                                    Hello,
                                @endauth
                            </p>
                            <p style="margin: 0 0 20px 0; font-size: 16px; line-height: 1.6; color: #555555;">
                                You have requested a One-Time Password (OTP) to verify your account. Please use the
                                following code:
                            </p>

                            <!-- OTP Code Block -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%"
                                style="border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt;">
                                <tr>
                                    <td align="center"
                                        style="padding: 20px 0; mso-table-lspace: 0pt; mso-table-rspace: 0pt;">
                                        <div style="display: inline-block; background-color: #e3f2fd; padding: 15px 30px; border-radius: 8px; border: 2px dashed #2196f3; font-size: 32px; font-weight: bold; color: #0d47a1; letter-spacing: 3px; user-select: all; cursor: text;"
                                            class="otp-code-mobile">
                                            {{ $otp }}
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <p
                                style="margin: 0 0 20px 0; font-size: 16px; line-height: 1.6; color: #555555; text-align: center;">
                                <strong>Please copy the code above and paste it into the verification field on our
                                    website.</strong>
                            </p>

                            <p style="margin: 0 0 15px 0; font-size: 14px; line-height: 1.6; color: #777777;">
                                This OTP is valid for a limited time (10 minutes). For your security, do not share
                                this code with anyone.
                            </p>
                            <p style="margin: 0; font-size: 14px; line-height: 1.6; color: #777777;">
                                If you did not request this, please ignore this email.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td
                            style="padding: 30px 40px; text-align: center; border-top: 1px solid #eeeeee; mso-table-lspace: 0pt; mso-table-rspace: 0pt;">
                            <!-- Footer -->
                            <p style="margin: 0; font-size: 12px; color: #999999;">
                                &copy; {{ date('Y') }} Online Voting System. All rights reserved.
                            </p>
                            <p style="margin: 10px 0 0 0; font-size: 12px; color: #999999;">
                                This is an automated email, please do not reply.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

</body>

</html>
