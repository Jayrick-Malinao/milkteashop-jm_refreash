<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>J&S Refresh - Centered & Navigated</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;700;900&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <style>
       :root {
    --primary-green: #1e3932;
    --bg-neutral: #f1ebe1;
    --text-main: #2d2d2d;
    --fruit-theme: #5b67a5;
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Montserrat', sans-serif;
    background-color: var(--bg-neutral);
    overflow: hidden;
    height: 100vh;
    width: 100vw;
    display: flex;
    flex-direction: column;
    transition: background-color 1.2s ease;
}

.topo-wave {
    position: absolute;
    width: 150%;
    height: 150%;
    top: -25%;
    left: -25%;
    background: var(--fruit-theme);
    filter: blur(140px);
    border-radius: 50%;
    opacity: 0.18;
    z-index: 0;
    transition: background 1.5s ease;
    animation: moveWave 30s infinite alternate ease-in-out;
}

@keyframes moveWave {
    from {
        transform: translate(0, 0) rotate(0deg);
    }
    to {
        transform: translate(5%, 5%) rotate(10deg);
    }
}

header {
    width: 100%;
    max-width: 1400px;
    margin: 0 auto;
    padding: 40px 60px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    z-index: 100;
}

.logo {
    font-weight: 900;
    font-size: 1.5rem;
    color: var(--primary-green);
    letter-spacing: -1px;
}

nav {
    display: flex;
    gap: 40px;
    align-items: center;
}

.nav-link {
    text-decoration: none;
    color: var(--text-main);
    font-weight: 700;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 2px;
    position: relative;
    padding-bottom: 6px;
    transition: color 0.4s ease;
}

.nav-link::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    bottom: 0;
    left: 0;
    background-color: var(--fruit-theme);
    transition: width 0.4s cubic-bezier(0.19, 1, 0.22, 1), background-color 1.5s ease;
}

.nav-link:hover {
    color: var(--fruit-theme);
}

.nav-link:hover::after,
.nav-link.active::after {
    width: 100%;
}

.nav-link.active {
    color: var(--fruit-theme);
}

.signup-btn {
    border: 2px solid var(--fruit-theme);
    padding: 12px 30px;
    border-radius: 50px;
    font-weight: 900;
    text-decoration: none;
    color: var(--fruit-theme);
    font-size: 0.8rem;
    transition: all 0.5s ease;
    margin-bottom: 8px;
}

.signup-btn:hover {
    background-color: var(--fruit-theme);
    color: white;
}

.page-wrapper {
    flex: 1;
    width: 90%;
    max-width: 1400px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 40px;
    position: relative;
    z-index: 10;
}

.text-side {
    padding-left: 5vw;
    transition: all 0.8s ease;
}

.text-side h1 {
    font-size: clamp(3rem, 8vh, 5rem);
    line-height: 0.85;
    font-weight: 900;
    color: var(--primary-green);
}

.text-side h1 span {
    font-weight: 300;
    display: block;
    font-size: 0.4em;
    letter-spacing: 10px;
    color: var(--text-main);
    text-transform: uppercase;
}

.price {
    font-size: 2.8rem;
    font-weight: 900;
    margin: 20px 0;
    color: var(--fruit-theme);
    transition: color 1.2s ease;
}

.description {
    max-width: 440px;
    line-height: 1.8;
    color: #444;
    font-size: 1.1rem;
}

.image-side {
    position: relative;
    height: 75vh;
    width: 100%;
    display: grid;
    place-items: center;
}

.img-stack {
    grid-area: 1 / 1;
    width: 100%;
    height: 100%;
    display: grid;
    place-items: center;
    transition: all 1.4s cubic-bezier(0.19, 1, 0.22, 1);
    opacity: 0;
}

.img-stack img {
    grid-area: 1 / 1;
    max-width: 85%;
    max-height: 70vh;
    object-fit: contain;
}

.main-bottle {
    z-index: 5;
    filter: drop-shadow(40px 50px 70px rgba(0, 0, 0, 0.15));
}

.bg-slices {
    z-index: 2;
    opacity: 0.6;
    transform: scale(1.25);
}

.img-stack.active {
    opacity: 1;
    transform: scale(1);
}

.img-stack.hidden {
    opacity: 0;
    transform: scale(0) translate(50%, -50%) rotate(40deg);
}

.img-stack.exit {
    opacity: 0;
    transform: scale(0.5) translate(-100%, 100%) rotate(-30deg);
}

    </style>
</head>
<body>

    <div class="topo-wave"></div>

    <header>
        <div class="logo">JM REFRESH</div>
        <nav>
            <a href="home.php" class="nav-link active">Home</a>
            <a href="signup.php" class="nav-link">Menu</a>
            <a href="aboutus.php" class="nav-link">About Us</a>
            <a href="signup.php" class="signup-btn">Sign Up</a>
        </nav>
    </header>

    <div class="page-wrapper">
        <div class="text-side" id="content-block">
            <h1 id="title">BLUEBERRY <span>CHILL</span></h1>
            <p class="price" id="price">$5.99</p>
            <div class="description" id="desc">
                Experience the deep, vibrant essence of forest-picked blueberries. A smooth, antioxidant-rich blend designed to keep you cool and focused.
            </div>
        </div>

        <div class="image-side">
            <div class="img-stack active" id="slot-1">
                <img src="/images/blueberrybg.png" class="bg-slices">
                <img src="/images/blueberry.png" class="main-bottle">
            </div>
            <div class="img-stack hidden" id="slot-2">
                <img src="/images/applebg.png" class="bg-slices">
                <img src="/images/apple.png" class="main-bottle">
            </div>
        </div>
    </div>

    <script>
        const products = [
            { 
                title: 'BLUEBERRY <span>CHILL</span>', 
                price: '$5.99', 
                theme: '#5b67a5', 
                desc: 'Experience the deep, vibrant essence of forest-picked blueberries. A smooth, antioxidant-rich blend for ultimate focus.', 
                main: '/images/blueberry.png', 
                bg: '/images/blueberrybg.png' 
            },

            { 
                title: 'APPLE <span>ZEN</span>',
                 price: '$4.50', 
                 theme: '#d9a35e', 
                 desc: 'A crisp journey through the orchard. Cold-pressed Fuji apples blended with sparkling tea for a clean, aligned finish.', 
                 main: '/images/apple.png', 
                 bg: '/images/applebg.png' 
                },

            { 
                title: 'RASPBERRY <span>GLOW</span>', 
                price: '$4.95', 
                theme: '#c44d4d', 
                desc: 'Bold, tart, and bright. Fresh muddled raspberries with a hibiscus base for a natural glow that lasts all day.', 
                main: '/images/raspberries.png', 
                bg: '/images/raspberriesbg.png'
             },

            { 
                title: 'KIWI <span>KICK</span>', 
                price: '$5.25', 
                theme: '#7ca942', 
                desc: 'Zesty and revitalizing. Sun-ripened kiwis blended with a touch of mint to spark your senses and energize your day.', 
                main: '/images/kiwi.png', 
                bg: '/images/kiwibg.png' 
            },

            { 
                title: 'MANGO <span>BLISS</span>', 
                price: '$5.50', 
                theme: '#f4a261', 
                desc: 'Pure tropical paradise. Velvety Alphonso mangoes smoothed into a golden nectar for a moment of total serenity.', 
                main: '/images/mango.png', 
                bg: '/images/mangobg.png' }
        ];

        let idx = 0;
        let activeSlot = 1;

        
        $('.nav-link').click(function(e) {
            
            if ($(this).attr('href') === "#") {
                e.preventDefault();
            }
            $('.nav-link').removeClass('active');
            $(this).addClass('active');
        });

        function rotateProduct() {
            idx = (idx + 1) % products.length;
            const nextIdx = (idx + 1) % products.length;
            const p = products[idx];
            const pNext = products[nextIdx];

            const cur = activeSlot === 1 ? $('#slot-1') : $('#slot-2');
            const next = activeSlot === 1 ? $('#slot-2') : $('#slot-1');

            cur.removeClass('active').addClass('exit');
            next.removeClass('hidden').addClass('active');

            document.documentElement.style.setProperty('--fruit-theme', p.theme);
            
            $('#content-block').css({'opacity': '0', 'transform': 'translateX(-20px)'});
            
            setTimeout(() => {
                $('#title').html(p.title);
                $('#price').text(p.price);
                $('#desc').text(p.desc);
                $('#content-block').css({'opacity': '1', 'transform': 'translateX(0)'});

                cur.removeClass('exit').addClass('hidden');
                cur.find('.main-bottle').attr('src', pNext.main);
                cur.find('.bg-slices').attr('src', pNext.bg);
                
                activeSlot = activeSlot === 1 ? 2 : 1;
            }, 800);
        }

        setInterval(rotateProduct, 5000);
    </script>
</body>
</html>