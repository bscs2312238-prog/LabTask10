<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Test Result - {{ config('app.name') }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .container {
            max-width: 600px;
            width: 100%;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        
        .header {
            background: {{ $success ? 'linear-gradient(135deg, #28a745 0%, #20c997 100%)' : 'linear-gradient(135deg, #dc3545 0%, #c82333 100%)' }};
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }
        
        .content {
            padding: 40px;
        }
        
        .message {
            background: {{ $success ? '#d4edda' : '#f8d7da' }};
            border-left: 4px solid {{ $success ? '#28a745' : '#dc3545' }};
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .message h2 {
            color: {{ $success ? '#155724' : '#721c24' }};
            margin-bottom: 10px;
        }
        
        .message p {
            color: {{ $success ? '#155724' : '#721c24' }};
            line-height: 1.6;
        }
        
        .info-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .info-box h3 {
            color: #667eea;
            margin-bottom: 10px;
        }
        
        .info-box p {
            color: #666;
            line-height: 1.6;
        }
        
        .error-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .error-box h3 {
            color: #856404;
            margin-bottom: 10px;
        }
        
        .error-box code {
            background: white;
            padding: 10px;
            border-radius: 4px;
            display: block;
            margin-top: 10px;
            font-family: 'Courier New', monospace;
            color: #721c24;
            word-break: break-all;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            margin-top: 10px;
        }
        
        .btn:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }
        
        .btn-secondary {
            background: #6c757d;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="icon">
                @if($success)
                    ✅
                @else
                    ❌
                @endif
            </div>
            <h1>{{ $success ? 'Email Sent Successfully!' : 'Email Failed to Send' }}</h1>
        </div>
        
        <div class="content">
            <div class="message">
                <h2>{{ $message }}</h2>
                <p>{{ $note ?? '' }}</p>
            </div>
            
            <div class="info-box">
                <h3>📧 Email Details</h3>
                <p><strong>To:</strong> {{ $email }}</p>
                @if($success)
                    <p style="margin-top: 10px;">The test email has been sent. Please check your inbox and spam folder.</p>
                @endif
            </div>
            
            @if(!$success && isset($error))
                <div class="error-box">
                    <h3>⚠️ Error Details</h3>
                    <p>{{ $hint ?? '' }}</p>
                    <code>{{ $error }}</code>
                </div>
            @endif
            
            <div style="text-align: center; margin-top: 30px;">
                <a href="/" class="btn">← Back to Home</a>
                @if($success)
                    <a href="/test-email" class="btn btn-secondary" style="margin-left: 10px;">Send Another Test</a>
                @else
                    <a href="/test-email" class="btn btn-secondary" style="margin-left: 10px;">Try Again</a>
                @endif
            </div>
        </div>
    </div>
</body>
</html>


