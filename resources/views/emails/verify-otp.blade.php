<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Verify Your Email - POS System</title>
</head>

<body style="margin:0;padding:0;background:#eef2ff;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#eef2ff;padding:30px 15px;">
<tr>
<td align="center">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:680px;background:#ffffff;border:1px solid #dbeafe;border-radius:18px;overflow:hidden;">

<tr>
<td style="background:linear-gradient(135deg,#0f172a,#1e3a8a,#7c3aed);padding:34px 26px;text-align:center;">

<div style="width:64px;height:64px;line-height:64px;margin:0 auto 14px;background:rgba(255,255,255,0.14);border-radius:16px;font-size:28px;font-weight:700;color:#ffffff;">
P
</div>

<h1 style="margin:0;font-size:28px;color:#ffffff;">POS System</h1>

<p style="margin:10px 0 0;font-size:14px;color:#dbeafe;line-height:1.7;">
Email Verification Required
</p>

</td>
</tr>

<tr>
<td style="padding:34px 28px;">

<p style="margin:0 0 16px;font-size:15px;line-height:1.8;">
Hello <strong>{{ $user->name }}</strong>,
</p>

<p style="margin:0 0 16px;font-size:15px;line-height:1.8;color:#334155;">
Thank you for registering in the <strong>POS System</strong>.
To complete your account setup, please verify your email address using the OTP below:
</p>

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:26px 0;">
<tr>
<td align="center">

<div style="display:inline-block;padding:18px 28px;background:#0f172a;color:#38bdf8;border-radius:14px;font-size:32px;font-weight:700;letter-spacing:10px;">
{{ $user->email_otp }}
</div>

</td>
</tr>
</table>

<p style="margin:0 0 14px;font-size:14px;line-height:1.8;color:#334155;">
This OTP is valid for <strong>10 minutes</strong>.
</p>

<p style="margin:0 0 18px;font-size:14px;line-height:1.8;color:#334155;">
If you did not request this registration, you can safely ignore this email.
</p>

<hr style="border:none;border-top:1px solid #e2e8f0;margin:0 0 18px;">

<p style="margin:0;font-size:13px;line-height:1.8;color:#64748b;">
POS System Team<br>
Secure Registration & Verification
</p>

</td>
</tr>

</table>

</td>
</tr>
</table>

</body>
</html>