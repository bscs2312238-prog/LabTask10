<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }} - Books API</title>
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
            color: #333;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .header p {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        .content {
            padding: 40px;
        }
        
        .status-card {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 8px;
        }
        
        .status-card h2 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 1.5rem;
        }
        
        .status-card p {
            color: #666;
            line-height: 1.6;
        }
        
        .api-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .api-endpoint {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        
        .api-endpoint:hover {
            border-color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
        }
        
        .method {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 0.85rem;
            margin-right: 10px;
        }
        
        .method.get { background: #28a745; color: white; }
        .method.post { background: #007bff; color: white; }
        .method.put { background: #ffc107; color: #333; }
        .method.delete { background: #dc3545; color: white; }
        
        .endpoint-url {
            font-family: 'Courier New', monospace;
            color: #667eea;
            font-weight: 600;
            margin: 10px 0;
            word-break: break-all;
        }
        
        .description {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.5;
        }
        
        .test-section {
            background: #e7f3ff;
            padding: 30px;
            border-radius: 8px;
            margin-top: 30px;
            border: 2px solid #b3d9ff;
        }
        
        .test-section h3 {
            color: #0066cc;
            margin-bottom: 15px;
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
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .info-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        
        .info-box h4 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        
        .info-box p {
            color: #666;
            font-size: 0.9rem;
        }
        
        .success-badge {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-left: 10px;
        }
        
        @media (max-width: 768px) {
            .header h1 {
                font-size: 2rem;
            }
            
            .content {
                padding: 20px;
            }
            
            .api-info {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Laravel Books API</h1>
            <p>RESTful API Application - Fully Functional</p>
        </div>
        
        <div class="content">
            <div class="status-card">
                <h2>✅ Application Status: Running <span class="success-badge">ACTIVE</span></h2>
                <p>Your Laravel application is up and running! The Books API is ready to use. All CRUD endpoints are configured and working properly.</p>
            </div>
            
            <div class="info-grid">
                <div class="info-box">
                    <h4>🚀 Laravel Version</h4>
                    <p>{{ app()->version() }}</p>
                </div>
                <div class="info-box">
                    <h4>🌐 Environment</h4>
                    <p>{{ app()->environment() }}</p>
                </div>
                <div class="info-box">
                    <h4>📅 PHP Version</h4>
                    <p>{{ PHP_VERSION }}</p>
                </div>
                <div class="info-box">
                    <h4>🔧 App Name</h4>
                    <p>{{ config('app.name', 'Laravel') }}</p>
                </div>
            </div>
            
            <div style="margin-top: 40px;">
                <h2 style="color: #667eea; margin-bottom: 20px; font-size: 1.8rem;">📡 API Endpoints</h2>
                <p style="color: #666; margin-bottom: 20px;">All endpoints are available at: <code style="background: #f8f9fa; padding: 4px 8px; border-radius: 4px;">/api/books</code></p>
                
                <div class="api-info">
                    <div class="api-endpoint">
                        <span class="method get">GET</span>
                        <div class="endpoint-url">/api/books</div>
                        <div class="description">Retrieve all books from the database</div>
                    </div>
                    
                    <div class="api-endpoint">
                        <span class="method get">GET</span>
                        <div class="endpoint-url">/api/books/{id}</div>
                        <div class="description">Get a specific book by ID</div>
                    </div>
                    
                    <div class="api-endpoint">
                        <span class="method post">POST</span>
                        <div class="endpoint-url">/api/books</div>
                        <div class="description">Create a new book entry</div>
                    </div>
                    
                    <div class="api-endpoint">
                        <span class="method put">PUT</span>
                        <div class="endpoint-url">/api/books/{id}</div>
                        <div class="description">Update an existing book</div>
                    </div>
                    
                    <div class="api-endpoint">
                        <span class="method delete">DELETE</span>
                        <div class="endpoint-url">/api/books/{id}</div>
                        <div class="description">Delete a book from the database</div>
                    </div>
                </div>
            </div>
            
            <div class="test-section">
                <h3>🧪 Test Email Functionality</h3>
                <p style="color: #666; margin-bottom: 15px;">Test if your Gmail SMTP configuration is working correctly.</p>
                <a href="/test-email" class="btn">Test Email Sending</a>
                <p style="color: #666; font-size: 0.85rem; margin-top: 10px;">This will send a test email to verify your mail configuration.</p>
            </div>
            
            <div style="margin-top: 40px; padding: 20px; background: #fff3cd; border-radius: 8px; border-left: 4px solid #ffc107;">
                <h3 style="color: #856404; margin-bottom: 10px;">📝 Quick Start Guide</h3>
                <ul style="color: #856404; line-height: 2; margin-left: 20px;">
                    <li>Use Postman or any API client to test the endpoints</li>
                    <li>Base URL: <code style="background: white; padding: 2px 6px; border-radius: 3px;">http://localhost:8000/api/books</code></li>
                    <li>All endpoints return JSON responses</li>
                    <li>Check <code>POSTMAN_API_TESTING.md</code> for detailed testing instructions</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>


