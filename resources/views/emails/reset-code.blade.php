<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>كود إعادة تعيين كلمة المرور</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .container {
            background-color: #f9f9f9;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
        }
        .code {
            font-size: 32px;
            font-weight: bold;
            color: #4F46E5;
            background-color: #E0E7FF;
            display: inline-block;
            padding: 15px 30px;
            border-radius: 8px;
            letter-spacing: 5px;
            margin: 20px 0;
        }
        .warning {
            background-color: #FEF3C7;
            border-right: 4px solid #F59E0B;
            padding: 15px;
            margin-top: 20px;
            font-size: 14px;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>إعادة تعيين كلمة المرور</h2>
        <p>مرحباً،</p>
        <p>لقد تلقينا طلباً لإعادة تعيين كلمة المرور الخاصة بحسابك. استخدم الكود التالي لإكمال العملية:</p>

        <div class="code">
            {{ $code }}
        </div>

        <p><strong>هذا الكود صالح لمدة 60 دقيقة فقط.</strong></p>

        <div class="warning">
            <strong>⚠️ تنبيه أمني</strong><br>
            إذا لم تكن أنت من طلب إعادة تعيين كلمة المرور، يرجى تجاهل هذا البريد الإلكتروني.
        </div>

        <div class="footer">
            <p>هذا بريد إلكتروني آلي، يرجى عدم الرد عليه.</p>
            <p>&copy; {{ date('Y') }} تطبيقك. جميع الحقوق محفوظة.</p>
        </div>
    </div>
</body>
</html>
