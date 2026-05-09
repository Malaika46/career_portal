<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Your OTP Code</title>
</head>
<body style="margin: 0; padding: 0; background-color: #F8FAFC; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <table width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #F8FAFC; padding: 40px 0;">
        <tr>
            <td align="center">
                <table width="100%" max-width="600" border="0" cellspacing="0" cellpadding="0" style="max-width: 600px; background-color: #FFFFFF; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border: 1px solid #E2E8F0;">
                    <!-- Header -->
                    <tr>
                        <td align="center" style="background: linear-gradient(135deg, #6366F1 0%, #4F46E5 100%); padding: 30px;">
                            <div style="font-size: 40px; margin-bottom: 10px;">🎓</div>
                            <h1 style="color: #FFFFFF; margin: 0; font-size: 24px; font-weight: 700; letter-spacing: -0.5px;">CareerPath Pakistan</h1>
                        </td>
                    </tr>
                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px;">
                            <h2 style="color: #0F172A; margin-top: 0; font-size: 22px; font-weight: 600;">Verify your email address</h2>
                            <p style="color: #475569; font-size: 16px; line-height: 1.6; margin-bottom: 24px;">
                                Hello!<br><br>
                                Thank you for registering with CareerPath Pakistan. Please use the following One-Time Password (OTP) to complete your registration process.
                            </p>
                            
                            <div style="background-color: #F1F5F9; border: 1px dashed #CBD5E1; border-radius: 8px; padding: 24px; text-align: center; margin-bottom: 24px;">
                                <span style="font-size: 36px; font-weight: 800; color: #4F46E5; letter-spacing: 8px;">{{ $otp }}</span>
                            </div>
                            
                            <p style="color: #64748B; font-size: 14px; line-height: 1.5; margin-bottom: 0;">
                                <strong>Note:</strong> This code will expire in 10 minutes. If you did not request this OTP, please ignore this email or contact support if you have concerns.
                            </p>
                        </td>
                    </tr>
                    <!-- Footer -->
                    <tr>
                        <td align="center" style="background-color: #F8FAFC; padding: 24px; border-top: 1px solid #E2E8F0;">
                            <p style="color: #94A3B8; font-size: 13px; margin: 0; line-height: 1.5;">
                                &copy; {{ date('Y') }} CareerPath Pakistan. All rights reserved.<br>
                                Empowering students to find their perfect career path.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
