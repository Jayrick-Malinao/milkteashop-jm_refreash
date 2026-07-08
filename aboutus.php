<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - JM REFRESH</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
       :root {
    --bg: #EDF1F7;
    --accent: #D1913C;
    --text-dark: #1A237E;
    --text-muted: #8892b0;
    --white: rgba(255, 255, 255, 0.9);
    --primary: #5C6BC0;
    --nm-light: 8px 8px 16px rgba(0, 0, 0, 0.05), -8px -8px 16px #ffffff;
}

body {
    background: linear-gradient(135deg, #EDF1F7 0%, #D1D9E6 100%);
    background-attachment: fixed;
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    padding: 0;
    color: var(--text-dark);
}

.top-nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 80px;
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
}

.logo {
    font-size: 1.5rem;
    font-weight: 900;
    text-decoration: none;
    color: var(--text-dark);
    letter-spacing: 2px;
}

.nav-links {
    display: flex;
    gap: 30px;
}

.nav-link {
    text-decoration: none;
    color: #8892b0;
    font-weight: 700;
    font-size: 0.9rem;
    text-transform: uppercase;
    position: relative;
    padding: 8px 0;
    transition: 0.3s;
}

.nav-link:hover,
.nav-link.active {
    color: var(--text-dark);
}

.nav-link::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 2px;
    background-color: var(--accent);
    transition: 0.3s;
}

.nav-link:hover::after,
.nav-link.active::after {
    width: 100%;
}

.about-container {
    max-width: 1100px;
    margin: 40px auto;
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 40px;
}

.glass-card {
    background: var(--white);
    backdrop-filter: blur(15px);
    padding: 50px;
    border-radius: 40px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.05);
}

.shop-intro {
    display: flex;
    align-items: center;
    gap: 50px;
}

.shop-text {
    flex: 1;
}

.shop-text h1 {
    font-size: 3rem;
    font-weight: 900;
    margin-bottom: 20px;
    background: linear-gradient(to right, var(--text-dark), var(--accent));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.shop-text p {
    line-height: 1.8;
    color: var(--text-muted);
    font-size: 1.1rem;
}

.image-placeholder {
    width: 400px;
    height: 300px;
    background-image: url(/images/shoppicture.jpg);
    background-size: 100% 100%;
    border-radius: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    color: #adb5bd;
    box-shadow: var(--nm-light);
}

.owner-section {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 30px;
}

.owner-card {
    background: var(--white);
    padding: 30px;
    border-radius: 35px;
    text-align: center;
    box-shadow: var(--nm-light);
    border: 1px solid white;
}

.owner-img {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    background: var(--text-dark);
    margin: 0 auto 20px;
    border: 5px solid white;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.owner-img svg {
    width: 80px;
    fill: white;
}

.owner-card h2 {
    margin: 10px 0 5px;
    color: var(--text-dark);
}

.owner-card span {
    color: var(--accent);
    font-weight: 800;
    text-transform: uppercase;
    font-size: 0.8rem;
    letter-spacing: 1px;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.info-item {
    padding: 30px;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 25px;
    text-align: center;
    transition: 0.3s;
    border: 1px solid transparent;
}

.info-item:hover {
    transform: translateY(-5px);
    background: white;
    border-color: var(--accent);
}

.info-item .icon {
    font-size: 2rem;
    margin-bottom: 15px;
    display: block;
}

.info-item h4 {
    margin: 0 0 10px;
    color: var(--text-dark);
    font-size: 1.2rem;
}

.info-item p {
    margin: 0;
    color: var(--text-muted);
    font-size: 0.9rem;
    font-weight: 500;
}

.map-box {
    width: 100%;
    height: 300px;
    background: #dee2e6;
    border-radius: 30px;
    margin-top: 30px;
    overflow: hidden;
    border: 5px solid white;
    box-shadow: var(--nm-light);
}

@media (max-width: 900px) {
    .shop-intro,
    .owner-section,
    .info-grid {
        grid-template-columns: 1fr;
        flex-direction: column;
    }

    .top-nav {
        padding: 20px 30px;
    }
}
    </style>
</head>
<body>

<header class="top-nav">
    <a href="home.php" class="logo">JM REFRESH</a>
    <nav class="nav-links">
        <a href="home.php" class="nav-link">HOME</a>
        <a href="signup.php" class="nav-link">MENU</a>
        <a href="aboutus.php" class="nav-link active">About Us</a>
    </nav>
</header>

<div class="about-container">
    
    <section class="glass-card shop-intro">
        <div class="shop-text">
            <span>EST. 2024</span>
            <h1>Refreshing your day, one sip at a time.</h1>
            <p>
                Welcome to JM Refresh! We started with a simple mission: to provide high-quality, handcrafted beverages and snacks that bring a spark of joy to your busy day. Whether you're craving a creamy milktea, a bold burger, or our signature golden fries, we use only the freshest ingredients to ensure every order is perfect.
            </p>
        </div>
        <div class="image-placeholder">
            
    </section>

    <div class="owner-section">
        <div class="owner-card">
            <div class="owner-img">
                <svg viewBox="0 0 24 24"><path d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z" /></svg>
            </div>
            <h2>JAYRICK</h2>
            <h2>MALINAO</h2>
            <span>Founder & CEO</span>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 15px;">"A refresh isn't just a drink; it's a moment of clarity."</p>
        </div>

        <section class="glass-card">
            <h3 style="margin-top: 0;">Our Commitment</h3>
            <p style="color: var(--text-muted); line-height: 1.6;">
                At JM Refresh, we believe in community. Our shop is more than just a business—it's a place where friends meet, students study, and families treat themselves. We are dedicated to sustainable sourcing and supporting local suppliers whenever possible.
            </p>
            <hr style="border: none; border-top: 1px solid #eee; margin: 25px 0;">
            <div class="info-grid">
                <div class="info-item">
                    <span class="icon">📞</span>
                    <h4>Contact</h4>
                    <p>+63 912 345 6789<br>hello@jsrefresh.com</p>
                </div>
                <div class="info-item">
                    <span class="icon">📍</span>
                    <h4>Location</h4>
                    <p>123 Refresh St.<br>Pilar, Bicol, PH</p>
                </div>
                <div class="info-item">
                    <span class="icon">🕒</span>
                    <h4>Hours</h4>
                    <p>Mon - Sun<br>9:00 AM - 10:00 PM</p>
                </div>
            </div>
        </section>
    </div>

    <section class="glass-card" style="padding: 20px;">
    <h3 style="text-align: center; margin-bottom: 20px;">Find Us On The Map</h3>
    <div class="map-box">
        <div style="
            width: 100%; 
            height: 100%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            background-image: url('/images/location.jpg'); 
            background-size: 100% 100%; 
            background-position: center; 
            background-repeat: no-repeat;
            
        ">
            </div>
    </div>
</section>

</div>



</body>
</html>