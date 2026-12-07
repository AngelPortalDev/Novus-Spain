<!doctype html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>New contact message</title></head>
<body style="margin:0;padding:0;background:#f4f6f9;font-family:Arial,Helvetica,sans-serif;color:#333333;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f4f6f9;border-collapse:collapse;"><tr><td align="center" style="padding:20px 10px;">
<table role="presentation" width="650" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:650px;background:#ffffff;border:1px solid #dddddd;border-radius:8px;border-collapse:collapse;">
<tr><td align="center" style="padding:20px;"><img src="https://one.novuseducation.es/static/assets/img/authentication/Novus-Logo.png" alt="Novus Education" width="190" style="width:190px;max-width:100%;height:auto;display:block;border:0;"></td></tr>
<tr><td height="5" style="height:5px;background:#C80E1E;font-size:0;line-height:0;">&nbsp;</td></tr>
<tr><td style="padding:25px 30px;font-size:14px;line-height:1.6;">
<p style="margin:0 0 6px;font-size:16px;font-weight:bold;color:#C80E1E;">NEW CONTACT MESSAGE</p>
<h1 style="margin:0 0 20px;font-size:24px;line-height:1.25;color:#17243a;">New message from the Contact Us form</h1>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse;border:1px solid #dddddd;">
<tr><td width="35%" style="padding:11px 13px;border-bottom:1px solid #eeeeee;background:#fafafa;font-weight:bold;">Name</td><td style="padding:11px 13px;border-bottom:1px solid #eeeeee;">{{ $enquiry['name'] }}</td></tr>
<tr><td width="35%" style="padding:11px 13px;border-bottom:1px solid #eeeeee;background:#fafafa;font-weight:bold;">Email</td><td style="padding:11px 13px;border-bottom:1px solid #eeeeee;">{{ $enquiry['email'] }}</td></tr>
<tr><td width="35%" style="padding:11px 13px;border-bottom:1px solid #eeeeee;background:#fafafa;font-weight:bold;">Phone</td><td style="padding:11px 13px;border-bottom:1px solid #eeeeee;">{{ $enquiry['phone'] ?: 'Not provided' }}</td></tr>
<tr><td width="35%" style="padding:11px 13px;background:#fafafa;font-weight:bold;">Subject</td><td style="padding:11px 13px;">{{ $enquiry['subject'] }}</td></tr>
</table>
<p style="margin:20px 0 7px;font-weight:bold;color:#C80E1E;">Message</p>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse;"><tr><td align="left" style="padding:14px;border:1px solid #dddddd;background:#fafafa;white-space:pre-wrap;text-align:left;vertical-align:top;">{{ $enquiry['message'] }}</td></tr></table>
<p style="margin:22px 0 0;padding-top:15px;border-top:1px solid #dddddd;color:#555555;">You can reply directly to this email to contact {{ $enquiry['name'] }}.</p>
</td></tr><tr><td height="4" style="height:4px;background:#C80E1E;font-size:0;line-height:0;">&nbsp;</td></tr>
<tr><td style="padding:18px 30px;text-align:center;color:#777777;font-size:12px;line-height:1.5;">Novus Education · Contact Us<br><a href="mailto:info@novuseducation.es" style="color:#C80E1E;text-decoration:none;">info@novuseducation.es</a></td></tr>
</table></td></tr></table></body></html>
