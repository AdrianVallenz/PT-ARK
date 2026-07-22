<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balasan dari PT Andalan Reka Karya</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
            line-height: 1.6;
        }
        .wrapper {
            max-width: 620px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
        }
        .header {
            background: linear-gradient(135deg, #c8102e 0%, #9b0e24 100%);
            padding: 36px 40px;
            text-align: center;
        }
        .header-logo {
            font-size: 11px;
            font-weight: 700;
            color: rgba(255,255,255,0.7);
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        .header h1 {
            color: #ffffff;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.3px;
        }
        .body {
            padding: 40px;
        }
        .greeting {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }
        .intro-text {
            font-size: 14px;
            color: #475569;
            margin-bottom: 28px;
        }
        .section-title {
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 10px;
            margin-top: 24px;
        }
        .message-box {
            background: #f8fafc;
            border-left: 4px solid #94a3b8;
            border-radius: 0 8px 8px 0;
            padding: 18px 20px;
        }
        .message-box p {
            font-size: 13px;
            color: #475569;
            white-space: pre-wrap;
            line-height: 1.7;
        }
        .reply-box {
            background: #fef2f2;
            border-left: 4px solid #c8102e;
            border-radius: 0 8px 8px 0;
            padding: 18px 20px;
        }
        .reply-box p {
            font-size: 14px;
            color: #1e293b;
            white-space: pre-wrap;
            line-height: 1.8;
            font-weight: 500;
        }
        .divider {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 28px 0;
        }
        .footer {
            background: #0f172a;
            padding: 28px 40px;
            text-align: center;
        }
        .footer .company-name {
            font-size: 13px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 4px;
        }
        .footer .company-sub {
            font-size: 11px;
            color: #64748b;
        }
        .footer .footer-contact {
            margin-top: 16px;
            font-size: 11px;
            color: #475569;
        }
        .footer .footer-contact a {
            color: #c8102e;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Header -->
        <div class="header">
            <div class="header-logo">PT Andalan Reka Karya</div>
            <h1>Pesan Balasan Hubungi Kami</h1>
        </div>

        <!-- Body -->
        <div class="body">
            <p class="greeting">Halo {{ $submission->name }},</p>
            <p class="intro-text">terimakasih telah menghubungi kami.</p>

            <!-- Original Message -->
            <div class="section-title">Isi Pesan Yang Disampaikan:</div>
            <div class="message-box">
                <p>{{ $submission->message }}</p>
            </div>

            <!-- Admin Reply -->
            <div class="section-title">Balasan Dari Admin:</div>
            <div class="reply-box">
                <p>{{ $replyMessage }}</p>
            </div>

            <hr class="divider">

            <p style="font-size: 13px; color: #64748b; text-align: center;">
                Jika Anda memiliki pertanyaan lebih lanjut, silakan balas email ini atau hubungi kami melalui <a href="mailto:andalanrekakarya@gmail.com" style="color: #c8102e; text-decoration: none;">andalanrekakarya@gmail.com</a>.
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p class="company-name">PT Andalan Reka Karya</p>
            <p class="company-sub">Intelligent Transportation System (ITS)</p>
            <div class="footer-contact">
                <a href="mailto:andalanrekakarya@gmail.com">andalanrekakarya@gmail.com</a>
                &nbsp;·&nbsp;
                Jl. Duren No.94b, Griyan, Baturan, Kec. Colomadu, Kabupaten Karanganyar, Jawa Tengah 57171, Indonesia
            </div>
        </div>
    </div>
</body>
</html>
