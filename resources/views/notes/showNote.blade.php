<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artigo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f5f9; 
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }
        
        .box {
            background: white;
            max-width: 300px;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin: 100px auto;
            font-family: Arial, sans-serif;
        }
        
        .head {
            margin-bottom: 20px;
        }
        
        .head h1 {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            font-family: Arial, sans-serif;
        }
        
        .info p {
            margin-bottom: 10px;
            line-height: 1.6;
            font-family: Arial, sans-serif;
        }
        
        .info b {
            color: #2563eb;
        }
        
        .back-button {
            display: flex;
            justify-content: center;
            align-items: center;
            background: #2563eb;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            margin: 20px 0;
            font-family: Arial, sans-serif;
        }
        
        .back-button:hover {
            background: #1d4ed8;
        }
    </style>
</head>
<body>
    <div class="box">
        <div class="head">
            <h1>My Personal Information</h1>
        </div>

        <div class="info"> 
            <p><b>Name:</b> Jade B. Artigo</p>
            <p><b>Adress:</b> Tabugon, Liloan, Southern Leyte</p>
            <p><b>Program:</b> BS InfoTech</p>
            <p><b>Major:</b> Programming</p>
            <p><b>Section:</b> A</p>
        </div>

        <a href="{{ route('login') }}" class="back-button">← Back to Home</a>
    </div>
</body>
</html>