<?php
session_start();
include('../config.php');

$blog_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$blog = null;

// Fetch blog data
if($blog_id > 0) {
    $result = mysqli_query($conn, "SELECT * FROM blogs WHERE id = $blog_id");
    if(mysqli_num_rows($result) > 0) {
        $blog = mysqli_fetch_assoc($result);
    }
}

if(!$blog) {
    die("Blog post not found!");
}

// Format dates
$created_date = date('F j, Y', strtotime($blog['created_at']));
$updated_date = date('F j, Y', strtotime($blog['updated_at']));

// Check if image exists
$image_path = !empty($blog['image_path']) ? "../" . $blog['image_path'] : '';
$image_exists = !empty($image_path) && file_exists($image_path);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview: <?php echo htmlspecialchars($blog['title']); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f5f5f5;
        }
        
        .preview-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            min-height: 100vh;
            box-shadow: 0 0 30px rgba(0,0,0,0.1);
        }
        
        .preview-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .preview-title {
            font-size: 16px;
            opacity: 0.9;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .preview-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }
        
        .control-btn {
            padding: 8px 15px;
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            text-decoration: none;
            color: #495057;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .control-btn:hover {
            background: #e9ecef;
            border-color: #3498db;
            color: #3498db;
        }
        
        .btn-close {
            background: #dc3545;
            color: white;
            border-color: #dc3545;
        }
        
        .btn-close:hover {
            background: #c82333;
            border-color: #c82333;
            color: white;
        }
        
        .blog-content {
            padding: 40px;
        }
        
        .featured-image {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .no-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
            margin-bottom: 30px;
        }
        
        .blog-title {
            font-size: 36px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 20px;
            line-height: 1.3;
        }
        
        .blog-meta {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
            color: #7f8c8d;
            font-size: 14px;
            flex-wrap: wrap;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .blog-status {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-published {
            background: #d4edda;
            color: #155724;
        }
        
        .status-draft {
            background: #fff3cd;
            color: #856404;
        }
        
        .blog-excerpt {
            font-size: 18px;
            color: #7f8c8d;
            line-height: 1.6;
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #3498db;
        }
        
        .blog-body {
            font-size: 16px;
            line-height: 1.8;
            color: #444;
        }
        
        .blog-body h2 {
            color: #2c3e50;
            margin: 30px 0 15px;
            font-size: 24px;
        }
        
        .blog-body h3 {
            color: #34495e;
            margin: 25px 0 12px;
            font-size: 20px;
        }
        
        .blog-body p {
            margin-bottom: 20px;
        }
        
        .blog-body ul, .blog-body ol {
            margin-left: 20px;
            margin-bottom: 20px;
        }
        
        .blog-body li {
            margin-bottom: 10px;
        }
        
        .blog-body strong {
            color: #2c3e50;
        }
        
        .blog-body em {
            color: #7f8c8d;
        }
        
        .blog-body a {
            color: #3498db;
            text-decoration: none;
        }
        
        .blog-body a:hover {
            text-decoration: underline;
        }
        
        .blog-footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .print-only {
            display: none;
        }
        
        @media print {
            .preview-controls {
                display: none;
            }
            
            .print-only {
                display: block;
                text-align: center;
                margin-bottom: 20px;
                color: #7f8c8d;
                font-size: 12px;
            }
        }
        
        @media (max-width: 768px) {
            .blog-content {
                padding: 20px;
            }
            
            .blog-title {
                font-size: 28px;
            }
            
            .blog-excerpt {
                font-size: 16px;
            }
            
            .preview-controls {
                flex-direction: column;
                gap: 10px;
                align-items: stretch;
            }
            
            .control-btn {
                justify-content: center;
            }
        }
        
        .markdown-content {
            white-space: pre-wrap;
            font-family: inherit;
        }
        
        .markdown-content h1, .markdown-content h2, .markdown-content h3 {
            margin-top: 1.5em;
            margin-bottom: 0.5em;
        }
        
        .markdown-content ul, .markdown-content ol {
            padding-left: 1.5em;
        }
        
        .markdown-content code {
            background: #f8f9fa;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
        }
        
        .markdown-content blockquote {
            border-left: 4px solid #3498db;
            padding-left: 20px;
            margin-left: 0;
            color: #7f8c8d;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="preview-container">
        <!-- Preview Header -->
        <div class="preview-header">
            <h1 class="preview-title">
                <i class="fas fa-eye"></i> Blog Post Preview
            </h1>
            <p style="opacity: 0.8; font-size: 14px;">
                This is how your blog post will appear to visitors
            </p>
        </div>
        
        <!-- Preview Controls -->
        <div class="preview-controls">
            <div style="display: flex; gap: 10px;">
                <a