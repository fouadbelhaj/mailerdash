<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campaign Preview - MailerDash</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fb;
            padding: 20px;
        }
        
        .preview-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .preview-header {
            background: linear-gradient(to right, #4361ee, #3a0ca3);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .preview-content {
            padding: 20px;
        }
        
        .email-preview {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            min-height: 400px;
            background: white;
        }
    </style>
</head>
<body>
    <div class="preview-container">
        <div class="preview-header">
            <h1><i class="fas fa-eye"></i> Campaign Preview</h1>
            <div>
                <a href="{{ route('email-campaigns.index') }}" class="btn btn-light">
                    <i class="fas fa-arrow-left"></i> Back to Campaigns
                </a>
            </div>
        </div>
        
        <div class="preview-content">
            <h5>Email Preview</h5>
            <div class="email-preview">
                <div class="p-4">
                    <h3>Welcome to MailerDash!</h3>
                    <p>This is a preview of your email campaign.</p>
                    <p>Your email content will appear here once you create a campaign.</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
