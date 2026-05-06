<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Welcome to the POS System Team</title>
</head>

<body style="margin:0;padding:0;background:#eef2ff;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#eef2ff;padding:30px 15px;">
<tr>
<td align="center">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:680px;background:rgba(255,255,255,0.96);border:1px solid #dbeafe;border-radius:18px;overflow:hidden;">

<tr>
<td style="background:linear-gradient(135deg,#0f172a,#1e3a8a,#7c3aed);padding:34px 26px;text-align:center;">
<div style="width:64px;height:64px;line-height:64px;margin:0 auto 14px;background:rgba(255,255,255,0.14);border-radius:16px;font-size:28px;font-weight:700;color:#ffffff;">
P
</div>

<h1 style="margin:0;font-size:28px;color:#ffffff;">
Welcome to POS System
</h1>

<p style="margin:10px 0 0;font-size:14px;color:#dbeafe;line-height:1.7;">
Your account has been verified successfully
</p>
</td>
</tr>

<tr>
<td style="padding:34px 28px;">

<p style="margin:0 0 16px;font-size:15px;line-height:1.8;">
Hello <strong>{{ $user->name }}</strong>,
</p>

<p style="margin:0 0 16px;font-size:15px;line-height:1.8;">
Welcome to the <strong>POS System Team</strong> 🎉
</p>

<p style="margin:0 0 16px;font-size:15px;line-height:1.8;color:#334155;">
Your email has been successfully verified and your account is now active.
You can start managing products, customers, billing, and order operations with a modern retail workflow.
</p>

<p style="margin:0 0 22px;font-size:15px;line-height:1.8;color:#334155;">
We’re excited to have you onboard and wish you a productive journey with us.
</p>

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:0 0 22px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;">
<tr>
<td style="padding:18px 20px;">

<p style="margin:0 0 8px;font-size:14px;font-weight:700;color:#0f172a;">
Account Details
</p>

<p style="margin:0;font-size:14px;line-height:1.9;color:#475569;">
<strong>Name:</strong> {{ $user->name }}<br>
<strong>Email:</strong> {{ $user->email }}<br>
<strong>Role:</strong> {{ ucfirst($user->role) }}
</p>

</td>
</tr>
</table>

<table role="presentation" cellspacing="0" cellpadding="0" style="margin:0 0 24px;">
<tr>
<td align="center" style="border-radius:12px;background:linear-gradient(135deg,#2563eb,#7c3aed);">
<a href="{{ url('/') }}"
style="display:inline-block;padding:14px 22px;color:#ffffff;text-decoration:none;font-size:14px;font-weight:700;">
Login & Start Now
</a>
</td>
</tr>
</table>

<hr style="border:none;border-top:1px solid #e2e8f0;margin:0 0 18px;">

<p style="margin:0;font-size:13px;line-height:1.8;color:#64748b;">
POS System Team<br>
Smart Retail Billing & Management
</p>

</td>
</tr>

</table>

</td>
</tr>
</table>

</body>
</html>