<?php
// Start Streamlit app via shell command if not running
$check = @file_get_contents("http://localhost:8501");
$running = ($check !== false);

if (!$running) {
    // Start Streamlit in background
    $cmd = 'start /B "" "C:\Users\HP\.local\bin\uv.exe" run streamlit run "' . __DIR__ . '\app\main.py" --server.port 8501 --server.headless true > NUL 2>&1';
    pclose(popen($cmd, 'r'));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="4;url=http://localhost:8501">
    <title>LeadGen AI Engine - Loading...</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: linear-gradient(135deg, #0f0c1b 0%, #15102a 50%, #06020f 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
            color: white;
        }
        .logo {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        h1 {
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(45deg, #00f2fe 0%, #4facfe 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }
        p {
            color: #a29db5;
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }
        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid rgba(79, 172, 254, 0.2);
            border-top-color: #4facfe;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 1.5rem;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .btn {
            background: linear-gradient(45deg, #7f00ff, #e100ff);
            color: white;
            padding: 0.8rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            box-shadow: 0 4px 15px rgba(225, 0, 255, 0.4);
            transition: all 0.2s;
        }
        .btn:hover {
            box-shadow: 0 6px 20px rgba(225, 0, 255, 0.6);
            transform: translateY(-2px);
        }
        .status {
            margin-top: 1.5rem;
            font-size: 0.9rem;
            color: #00ff66;
        }
    </style>
</head>
<body>
    <div class="logo">🚀</div>
    <h1>LeadGen AI Engine</h1>
    <p>App start ho rahi hai... thoda wait karo</p>
    <div class="spinner"></div>
    <a class="btn" href="http://localhost:8501">App Kholein →</a>
    <p class="status">
        <?php echo $running ? "✅ App pehle se chal rahi hai — Click karo!" : "⏳ App start ho rahi hai (3-5 seconds)..."; ?>
    </p>
    <script>
        // Auto redirect after 4 seconds
        setTimeout(() => {
            window.location.href = "http://localhost:8501";
        }, 4000);
    </script>
</body>
</html>
