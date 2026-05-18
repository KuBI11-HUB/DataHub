<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: Pages/dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DataHub — API-Powered Dashboard</title>
    <link rel="stylesheet" href="Assets/CSS/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="icon" type="image/x-icon" href="../Assets/Images/favicon.ico">
    <style>
        .body{
            background-color:var(--bg);
        }
        /* Landing-only styles */
        .hero {
            min-height: calc(100vh - 60px);
            display: flex;
            align-items: center;
            padding: 4rem 2rem;
            max-width: 1100px;
            
            margin: 0 auto;
            gap: 4rem;
        }

        .hero-text { flex: 1; max-width: 520px; }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--blue-light);
            border: 1px solid var(--blue-pale);
            color: var(--blue);
            padding: 0.3rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            margin-bottom: 1.5rem;
        }

        .hero-title {
            font-size: clamp(2.2rem, 5vw, 3.5rem);
            font-weight: 700;
            letter-spacing: -0.04em;
            line-height: 1.1;
            color: var(--text);
            margin-bottom: 1.25rem;
        }

        .hero-title span { color: var(--blue); }

        .hero-sub {
            font-size: 1rem;
            color: var(--text2);
            line-height: 1.7;
            margin-bottom: 2rem;
            max-width: 420px;
        }

        .hero-actions { display: flex; gap: 0.75rem; flex-wrap: wrap; }

        .hero-visual {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Features section */
        .features { 
            background: var(--blue);
            border-top: 1px solid var(--border);
            padding: 5rem 2rem;
        }

        .features-inner { max-width: 1100px; margin: 0 auto; }

        .features-header { color:var(--text); text-align: center; margin-bottom: 3rem; }
        .features-header h2 {color:var(--white); font-size: 2rem; font-weight: 700; letter-spacing: -0.03em; margin-bottom: 0.5rem; }
        .features-header p { font-size: 0.9rem; color: var(--text); text-align: center; }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px,1fr));
            gap: 1rem;
        }

        .feature-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.5rem;
            box-shadow: var(--shadow);
            transition: all 0.2s;
        }


        
        .feature-card:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); }

        .feature-icon {
            width: 40px; height: 40px;
            background: var(--blue-light);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }

        .feature-card h3 { font-size: 0.92rem; font-weight: 700; margin-bottom: 0.4rem; }
        .feature-card p { font-size: 0.8rem; color: var(--text2); line-height: 1.6; }




        /* API section */
        .api-section {
            padding: 5rem 2rem;
            max-width: 1100px;
            margin: 0 auto;
        }

        .api-grid {
            display: grid;
            grid-template-columns: repeat(2,1fr);
            gap: 1rem;
            margin-top: 2.5rem; 
        }

        .api-card {
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.25rem 1.5rem;
            display: flex;
            border-color: #000000;
            align-items: center;
            gap: 1rem;
            box-shadow: var(--shadow);
            transition: all 0.2s;
        }

        .api-header{
            color:var();
        }

        .api-card:hover { border-color: var(--blue); box-shadow: var(--shadow-md); }

        .api-dot {
            width: 10px; height: 10px;
            background: #22C55E;
            border-radius: 50%;
            box-shadow: 0 0 0 3px rgba(34,197,94,0.2);
            flex-shrink: 0;
        }

        .api-url { font-family: monospace; font-size: 0.82rem; color: var(--blue); font-weight: 600; }
        .api-desc { font-size: 0.78rem; color: var(--text2); margin-top: 0.15rem; }

        @media (max-width: 900px) {
            .hero { flex-direction: column; text-align: center; padding: 3rem 1.5rem; }
            .hero-actions { justify-content: center; }
            .hero-sub { margin-left: auto; margin-right: auto; }
            .api-grid { grid-template-columns: 1fr; }
        }

        .footer {
            background-color: var(--text);
            color: var(--white);
            text-align: center;
            padding: 1.25rem 2rem;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="logo">Data<span>Hub</span></div>
    <ul class="navbar-links">
        <li><a href="#features">Features</a></li>
        <li><a href="#api">API</a></li>
        <li><a href="Pages/login.php">Sign In</a></li>
        <li><a href="Pages/register.php" class="btn-nav">Sign Up</a></li>
    </ul>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-text">
        
        <h1 class="hero-title">Login.<br>Fetch.<br><span>Display.</span></h1>
        <p class="hero-sub">A secure PHP web application that connects authenticated users to live DummyJSON API data — products, users, carts, and posts.</p>
        <div class="hero-actions">
            <a href="Pages/register.php" class="btn btn-primary btn-lg">Get Started</a>
            <a href="Pages/login.php" class="btn btn-secondary btn-lg">Sign In</a>
        </div>
    </div>

    <div class="hero-visual">
        <img src="Assets/Images/undraw_data-reports_l2u3.svg" alt="Dashboard illustration" style="max-width:480px;width:100%;">
    </div>
</section>

<!-- FEATURES -->
<section class="features" id="features">
    <div class="features-inner">
        <div class="features-header">
            <h2>Everything you need</h2>
            <p style="color:white;">Built with simplicity and security in mind</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-lock" style="color: #2563eb;"></i></div>
                <h3>Secure Authentication</h3>
                <p>PHP sessions, bcrypt password hashing, and prepared statements to prevent SQL injection.</p>
            </div>  
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-globe" style="color: #2563eb;"></i></div>
                <h3>Live API Data</h3>
                <p>Fetches real-time data from DummyJSON API using PHP's file_get_contents() and json_decode().</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" ><i class="fa-solid fa-cart-arrow-down" style= "color: #2563eb;"></i></div>
                <h3>Cart Management</h3>     
                <p>View per-user shopping carts with itemized product breakdown and total pricing.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-database" style="color: #2563eb;"></i></div>
                <h3>MySQL Database</h3>
                <p>User accounts stored securely in MySQL. Passwords always hashed — never plain text.</p>
            </div>
        </div>
    </div>
</section>


<!-- API ENDPOINTS -->
<section id="api">
    <div class="api-section">
        <div class="features-header" style="text-align:center;">
            <h2 style="color:#000000;" >4 Live API Endpoints</h2    >
            <p>All data is fetched in real-time from DummyJSON — no manual data entry needed</p>
        </div>
        <div class="api-grid">
            <div class="api-card">
                <div class="api-dot"></div>
                <div>
                    <div class="api-url">dummyjson.com/products</div>
                    <div class="api-desc">30 products with images, categories, prices, and stock</div>
                </div>
            </div>
            <div class="api-card">
                <div class="api-dot"></div>
                <div>
                    <div class="api-url">dummyjson.com/users</div>
                    <div class="api-desc">20 user profiles with avatars, email, and phone</div>
                </div>
            </div>
            <div class="api-card">
                <div class="api-dot"></div>
                <div>
                    <div class="api-url">dummyjson.com/carts</div>
                    <div class="api-desc">Shopping carts matched to each user by userId</div>
                </div>
            </div>
            <div class="api-card">
                <div class="api-dot"></div>
                <div>
                    <div class="api-url">dummyjson.com/posts</div>
                    <div class="api-desc">20 posts with tags, body text, and reactions</div>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    <strong>DataHub</strong> &nbsp;|&nbsp; &copy; <?= date('Y') ?> ITP07 Final Project &nbsp;|&nbsp; Powered by <span>DummyJSON API</span>
</footer>

</body>
</html>
