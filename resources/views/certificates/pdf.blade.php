<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            background: #0A0A0F;
            color: #F5F5F7;
            margin: 0;
            padding: 36px;
        }
        .frame {
            border: 3px solid #E10600;
            border-radius: 18px;
            padding: 48px;
            text-align: center;
            background: #14141C;
        }
        .brand {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 3px;
            color: #FF3B30;
        }
        .kicker {
            margin-top: 12px;
            font-size: 12px;
            letter-spacing: 4px;
            color: #A1A1AA;
            text-transform: uppercase;
        }
        .name {
            margin: 26px 0 12px;
            font-size: 36px;
            font-weight: bold;
            color: #FFFFFF;
        }
        .course {
            margin: 12px 0 28px;
            font-size: 22px;
            font-weight: bold;
            color: #FF3B30;
        }
        .meta {
            margin-top: 32px;
            border-top: 1px solid #2A2A38;
            padding-top: 20px;
            font-size: 12px;
            color: #D4D4D8;
        }
    </style>
</head>
<body>
    <div class="frame">
        <div class="brand">ALTEREGO</div>
        <div class="kicker">{{ __('ui.certificate_title') }}</div>
        <p style="margin-top:24px;font-size:14px;color:#A1A1AA;">{{ __('ui.certificate_certifies') }}</p>
        <div class="name">{{ $certificate->user->name }}</div>
        <p style="font-size:14px;color:#A1A1AA;">{{ __('ui.certificate_completed_text') }}</p>
        <div class="course">{{ $certificate->course->localized('title') }}</div>

        <div class="meta">
            {{ __('ui.certificate_issued_on') }}: <strong>{{ $certificate->issued_at->format('d M Y') }}</strong>
            &nbsp;&nbsp;|&nbsp;&nbsp;
            {{ __('ui.instructor') }}: <strong>{{ $certificate->course->teacher->name }}</strong>
            &nbsp;&nbsp;|&nbsp;&nbsp;
            {{ __('ui.certificate_code') }}: <strong>{{ $certificate->certificate_code }}</strong>
        </div>
    </div>
</body>
</html>
