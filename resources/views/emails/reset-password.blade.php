<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إعادة تعيين كلمة المرور</title>
    <style>
        body {
            font-family: 'Tajawal', Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background-color: #4CAF50;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eeeeee;
            color: #666666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>إعادة تعيين كلمة المرور</h2>
        
        <p>مرحباً،</p>
        
        <p>لقد تلقينا طلباً لإعادة تعيين كلمة المرور لحسابك. إذا كنت أنت من أرسل هذا الطلب، يمكنك إعادة تعيين كلمة المرور الخاصة بك بالضغط على الزر أدناه:</p>
        
        <div style="text-align: center;">
            <a href="{{ $resetLink }}" class="button">إعادة تعيين كلمة المرور</a>
        </div>
        
        <p>إذا لم يعمل الزر أعلاه، يمكنك نسخ الرابط التالي ولصقه في المتصفح:</p>
        <p style="direction: ltr; text-align: left;">{{ $resetLink }}</p>
        
        <p>إذا لم تطلب إعادة تعيين كلمة المرور، يمكنك تجاهل هذا البريد الإلكتروني.</p>
        
        <div class="footer">
            <p>مع تحيات،<br>فريق الدعم</p>
        </div>
    </div>
</body>
</html>