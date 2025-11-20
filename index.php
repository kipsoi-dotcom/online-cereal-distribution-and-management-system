<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>OCDMS – Cereal Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(rgba(0,0,0,.6), rgba(0,0,0,.6)),
                        url('https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=1200&q=60');
            background-size: cover;
            background-position: center;
            color: white;
            font-family: 'Poppins', sans-serif;
        }
        .hero {
            padding: 140px 0;
            text-align: center;
        }
        .hero h1 {
            font-size: 3.2rem;
            font-weight: 700;
            color: #E8FFCF;
            text-shadow: 1px 1px 4px rgba(0,0,0,.7);
        }
        .hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: auto;
            color: #e6e6e6;
        }
        .feature-box {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.15);
            padding: 25px;
            border-radius: 16px;
            backdrop-filter: blur(10px);
            transition: .3s;
        }
        .feature-box:hover {
            background: rgba(255,255,255,0.15);
            transform: translateY(-5px);
        }
        .feature-icon {
            font-size: 40px;
            margin-bottom: 15px;
            color: #B9FF66;
        }
        footer {
            margin-top: 80px;
            padding: 20px 0;
            text-align: center;
            background: rgba(0,0,0,0.6);
            color: #ccc;
        }
        .btn-start {
            background: #B9FF66;
            padding: 12px 32px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            color: #064E13;
            text-decoration: none;
            transition: .3s;
        }
        .btn-start:hover {
            background: #d4ffa1;
        }
    </style>

</head>
<body>

<div class="hero">
    <h1>🌾 Online Cereal Distribution & Management System</h1>
    <p>A modern, efficient and automated solution for managing cereal stock, sales, reporting and distribution — designed for accuracy, transparency, and top agricultural performance.</p>
    <a href="login.php" class="btn-start mt-4">🚀 Enter System</a>
</div>

<div class="container mt-5">
    <div class="row g-4">

        <div class="col-md-4">
            <div class="feature-box text-center">
                <div class="feature-icon">📦</div>
                <h5>Product Management</h5>
                <p>Add, update and monitor cereal stock with real-time inventory levels.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-box text-center">
                <div class="feature-icon">💰</div>
                <h5>Sales Processing</h5>
                <p>Record transactions, track customers and generate instant receipts.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-box text-center">
                <div class="feature-icon">📊</div>
                <h5>Visual Reports</h5>
                <p>View charts, summaries and detailed analytics of your system activity.</p>
            </div>
        </div>

    </div>
</div>

<footer>
    © 2025 OCDMS — Developed by Kipsoi | Kabarak University  
    <br>Smart Agriculture • Reliable Management • Modern Cereal Solutions
</footer>

</body>
</html>
