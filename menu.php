<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JM REFRESH - Menu</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
    :root {
    --bg: #EDF1F7;
    --accent: #5C6BC0;
    --text-dark: #1A237E;
    --text-muted: #8892b0;
    --white: #FFFFFF;
    --nm-light: 8px 8px 16px rgba(0, 0, 0, 0.05), -8px -8px 16px #ffffff;
    --nm-inset: inset 4px 4px 8px rgba(0, 0, 0, 0.05), inset -4px -4px 8px #ffffff;
}

body {
    background-color: var(--bg);
    font-family: 'Segoe UI', Roboto, sans-serif;
    margin: 0;
    display: flex;
    flex-direction: column;
    height: 100vh;
    align-items: center;
    overflow: hidden;
    user-select: none;
    transition: background 1s ease;
}

.top-nav {
    width: 100%;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 80px;
    background: var(--white);
    box-sizing: border-box;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
    z-index: 100;
}

.logo {
    font-size: 1.4rem;
    font-weight: 900;
    color: var(--text-dark);
    text-decoration: none;
    letter-spacing: 2px;
}

.nav-links {
    display: flex;
    gap: 40px;
}

.nav-link {
    font-weight: 700;
    color: #8892b0;
    text-decoration: none;
    font-size: 0.8rem;
    text-transform: uppercase;
    transition: 0.3s;
    position: relative;
    padding: 8px 0;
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

.nav-link:hover {
    color: var(--text-dark);
}

.nav-link:hover::after {
    width: 100%;
}

.nav-link.active {
    color: var(--text-dark);
}

.nav-link.active::after {
    width: 100%;
    background-color: var(--text-dark);
}

.page-container {
    display: flex;
    align-items: stretch;
    justify-content: center;
    gap: 25px;
    margin-top: 30px;
    height: 78vh;
}

.side-bar {
    width: 90px;
    background: var(--white);
    border-radius: 40px;
    box-shadow: var(--nm-light);
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 30px 0;
    justify-content: space-between;
}

.menu-icons {
    display: flex;
    flex-direction: column;
    gap: 20px;
    align-items: center;
}

.side-icon {
    width: 55px;
    height: 55px;
    background: #f8f9ff;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: 0.3s;
    position: relative;
    text-decoration: none;
    box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.03), -4px -4px 10px #ffffff;
}

.side-icon svg {
    width: 24px;
    height: 24px;
    fill: #7e86b3;
    transition: 0.3s;
    z-index: 2;
}

.side-icon.active {
    box-shadow: var(--nm-inset);
}

.side-icon.active svg {
    fill: var(--accent);
}

.tooltip {
    position: absolute;
    left: 70px;
    background: var(--text-dark);
    color: white;
    padding: 8px 14px;
    border-radius: 12px;
    font-size: 0.7rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    white-space: nowrap;
    opacity: 0;
    transform: translateX(-10px) scale(0.8);
    pointer-events: none;
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    z-index: 1;
}

.tooltip::before {
    content: '';
    position: absolute;
    left: -4px;
    top: 50%;
    transform: translateY(-50%);
    border-top: 5px solid transparent;
    border-bottom: 5px solid transparent;
    border-right: 5px solid var(--text-dark);
}

.side-icon:hover .tooltip {
    opacity: 1;
    transform: translateX(0) scale(1);
}

.profile-trigger {
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 55px;
    height: 55px;
    background: var(--text-dark);
    border-radius: 50%;
    box-shadow: 0 10px 20px rgba(26, 35, 126, 0.2);
    transition: 0.3s;
    border: none;
}

.profile-trigger:hover {
    transform: scale(1.05);
    opacity: 0.9;
}

.overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, 0.45);
    backdrop-filter: blur(8px);
    z-index: 9998;
    justify-content: center;
    align-items: center;
}

.overlay.open {
    display: flex;
}

.profile-modal {
    width: 360px;
    background: #fff;
    border: 1px solid rgba(0, 0, 0, 0.05);
    border-radius: 28px;
    padding: 36px 30px 28px;
    text-align: center;
    box-shadow: 0 40px 100px rgba(0, 0, 0, 0.18);
    animation: modalIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

@keyframes modalIn {
    from {
        transform: scale(0.85);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

.profile-avatar {
    width: 72px;
    height: 72px;
    background: linear-gradient(135deg, #1A237E, #3A7BD5);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 18px;
    box-shadow: 0 10px 30px rgba(26, 35, 126, 0.25);
}

.modal-title {
    margin: 0 0 20px;
    font-size: 20px;
    font-weight: 800;
    color: #1A237E;
    border-bottom: 2px solid rgba(26, 35, 126, 0.08);
    padding-bottom: 14px;
}

.info-group {
    background: #f8fafc;
    padding: 13px 15px;
    border-radius: 14px;
    margin-bottom: 10px;
    text-align: left;
    border: 1px solid rgba(0, 0, 0, 0.04);
    transition: 0.3s;
}

.info-group:hover {
    background: #fff;
    border-color: #3A7BD5;
    transform: translateX(4px);
}

.info-group label {
    display: block;
    font-size: 10px;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    font-weight: 700;
}

.info-group p {
    margin: 4px 0 0;
    font-size: 14px;
    color: #1e293b;
    font-weight: 600;
}

.profile-actions {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.btn-close-profile {
    flex: 1;
    padding: 13px;
    background: #f1f5f9;
    color: #64748b;
    border: none;
    border-radius: 14px;
    font-weight: 700;
    font-size: 0.85rem;
    cursor: pointer;
    transition: 0.3s;
}

.btn-close-profile:hover {
    background: #e2e8f0;
    color: #1A237E;
}

.btn-logout {
    flex: 1;
    padding: 13px;
    background: linear-gradient(90deg, #ef4444, #dc2626);
    color: white;
    border: none;
    border-radius: 14px;
    font-weight: 700;
    font-size: 0.85rem;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 6px 20px rgba(239, 68, 68, 0.25);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

.btn-logout:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(239, 68, 68, 0.35);
}

.btn-go-login {
    display: block;
    width: 100%;
    padding: 14px;
    background: linear-gradient(90deg, #1A237E, #3A7BD5);
    color: white;
    text-decoration: none;
    border-radius: 14px;
    font-weight: 700;
    border: none;
    cursor: pointer;
    transition: 0.3s;
    box-sizing: border-box;
    text-align: center;
}

.btn-go-login:hover {
    opacity: 0.9;
}

.logout-confirm-modal {
    width: 320px;
    background: #fff;
    border-radius: 24px;
    padding: 36px 28px;
    text-align: center;
    box-shadow: 0 40px 100px rgba(0, 0, 0, 0.2);
    animation: modalIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.logout-icon {
    width: 64px;
    height: 64px;
    background: linear-gradient(135deg, #fef2f2, #fee2e2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
}

.logout-confirm-modal h3 {
    font-size: 18px;
    font-weight: 800;
    color: #1A237E;
    margin: 0 0 8px;
}

.logout-confirm-modal p {
    color: #64748b;
    font-size: 14px;
    margin: 0 0 24px;
    line-height: 1.5;
}

.confirm-row {
    display: flex;
    gap: 10px;
}

.btn-cancel-logout {
    flex: 1;
    padding: 13px;
    background: #f1f5f9;
    color: #64748b;
    border: none;
    border-radius: 14px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
}

.btn-cancel-logout:hover {
    background: #e2e8f0;
}

.btn-do-logout {
    flex: 1;
    padding: 13px;
    background: linear-gradient(90deg, #ef4444, #dc2626);
    color: white;
    border: none;
    border-radius: 14px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-do-logout:hover {
    opacity: 0.9;
    transform: translateY(-1px);
}

.main-shell {
    background: var(--white);
    width: 1100px;
    border-radius: 40px;
    box-shadow: 0 40px 100px rgba(0, 0, 0, 0.06);
    display: flex;
    overflow: hidden;
}

.image-view-container {
    flex: 1.5;
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #ffffff 0%, #f4f7ff 100%);
    border-right: 1px solid #F0F2F8;
}

.pagination {
    position: absolute;
    right: 25px;
    top: 50%;
    transform: translateY(-50%);
    display: flex;
    flex-direction: column;
    gap: 15px;
    z-index: 25;
}

.dot {
    width: 38px;
    height: 38px;
    background: var(--white);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    font-weight: 800;
    color: #b8c1d1;
    box-shadow: var(--nm-light);
    cursor: pointer;
    transition: 0.4s;
}

.drink-display {
    position: absolute;
    width: 80%;
    height: 60%;
    display: flex;
    justify-content: center;
    align-items: center;
    transition: all 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
    opacity: 0;
    transform: scale(0.4);
    filter: blur(10px);
}

.drink-display.active {
    opacity: 1;
    transform: scale(1.1);
    filter: blur(0);
    z-index: 10;
}

.drink-display.prev-peek {
    opacity: 0.1;
    transform: scale(0.6) translateY(-300px);
}

.drink-display.next-peek {
    opacity: 0.1;
    transform: scale(0.6) translateY(300px);
}

.boba-img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    filter: drop-shadow(0 20px 40px rgba(0, 0, 0, 0.1));
}

.info-panel-container {
    flex: 1;
    background: #FAFBFF;
    padding: 50px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.text-group h1 {
    color: var(--text-dark);
    font-size: 3rem;
    margin: 0;
    font-weight: 900;
}

.text-group p {
    color: #6e768f;
    font-size: 1.1rem;
    margin-top: 15px;
    line-height: 1.6;
}

.price-card {
    background: var(--white);
    padding: 30px;
    border-radius: 35px;
    box-shadow: var(--nm-light);
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.price-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-weight: 600;
    color: var(--text-muted);
}

.total-row {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    margin-top: 10px;
    padding-top: 20px;
    border-top: 2px dashed #edf2f7;
}

.total-label {
    font-weight: 800;
    color: var(--text-dark);
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 1.5px;
}

.total-amount {
    font-size: 2.8rem;
    font-weight: 900;
    color: var(--accent);
    line-height: 1;
    font-variant-numeric: tabular-nums;
}

.buy-btn {
    width: 100%;
    padding: 16px;
    border: none;
    border-radius: 20px;
    background: linear-gradient(135deg, var(--text-dark), var(--accent));
    color: white;
    font-size: 1rem;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 10px 30px rgba(26, 35, 126, 0.25);
    margin-top: 4px;
}

.buy-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 16px 40px rgba(26, 35, 126, 0.35);
}

.buy-btn:active {
    transform: translateY(0);
}

.buy-modal {
    width: 400px;
    background: #fff;
    border-radius: 28px;
    padding: 36px 30px;
    text-align: center;
    box-shadow: 0 40px 100px rgba(0, 0, 0, 0.18);
    animation: modalIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.buy-modal-img {
    width: 130px;
    height: 130px;
    object-fit: contain;
    margin-bottom: 16px;
    mix-blend-mode: multiply;
}

.buy-modal h2 {
    font-size: 22px;
    font-weight: 800;
    color: #1A237E;
    margin: 0 0 6px;
}

.buy-subtitle {
    color: #8892b0;
    font-size: 0.9rem;
    margin: 0 0 20px;
}

.order-summary {
    background: #f8fafc;
    border-radius: 18px;
    padding: 18px;
    margin-bottom: 20px;
    text-align: left;
}

.order-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    font-weight: 600;
    color: #475569;
    font-size: 0.92rem;
    border-bottom: 1px dashed #e2e8f0;
}

.order-row:last-child {
    border-bottom: none;
    font-weight: 800;
    color: #1A237E;
    font-size: 1rem;
    padding-top: 12px;
}

.order-row span:last-child {
    color: var(--accent);
}

.buy-modal-actions {
    display: flex;
    gap: 10px;
}

.btn-confirm-order {
    flex: 1;
    padding: 15px;
    background: linear-gradient(135deg, #1A237E, #5C6BC0);
    color: white;
    border: none;
    border-radius: 16px;
    font-weight: 800;
    font-size: 0.95rem;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 8px 24px rgba(26, 35, 126, 0.25);
}

.btn-confirm-order:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(26, 35, 126, 0.35);
}

.btn-cancel-order {
    flex: 1;
    padding: 15px;
    background: #f1f5f9;
    color: #64748b;
    border: none;
    border-radius: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
}

.btn-cancel-order:hover {
    background: #e2e8f0;
}

.success-overlay {
    z-index: 10001;
}

.success-modal {
    width: 340px;
    background: #fff;
    border-radius: 28px;
    padding: 48px 32px;
    text-align: center;
    box-shadow: 0 40px 100px rgba(0, 0, 0, 0.2);
    animation: successPop 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

@keyframes successPop {
    0% {
        transform: scale(0.5);
        opacity: 0;
    }
    70% {
        transform: scale(1.05);
        opacity: 1;
    }
    100% {
        transform: scale(1);
        opacity: 1;
    }
}

.success-icon {
    width: 90px;
    height: 90px;
    background: linear-gradient(135deg, #10b981, #059669);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 24px;
    box-shadow: 0 16px 40px rgba(16, 185, 129, 0.35);
}

.success-modal h2 {
    font-size: 24px;
    font-weight: 900;
    color: #1A237E;
    margin: 0 0 10px;
}

.success-modal p {
    color: #64748b;
    font-size: 0.95rem;
    margin: 0 0 28px;
    line-height: 1.5;
}

.btn-success-close {
    width: 100%;
    padding: 15px;
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    border: none;
    border-radius: 16px;
    font-weight: 800;
    font-size: 1rem;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);
}

.btn-success-close:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 32px rgba(16, 185, 129, 0.4);
}
</style>
</head>
<body>

<header class="top-nav">
    <a href="home.php" class="logo">JM REFRESH</a>
    <nav class="nav-links">
        <a href="home.php"       class="nav-link">HOME</a>
        <a href="bestseller.php" class="nav-link">BEST SELLER</a>
        <a href="menu.php"       class="nav-link active" style="color:var(--accent);">MENU</a>
        <a href="aboutus.php"    class="nav-link">ABOUT US</a>
    </nav>
</header>

<div class="page-container">

    <aside class="side-bar">
        <div class="menu-icons">
            <a href="menu.php" class="side-icon active">
                <svg viewBox="0 0 24 24"><path d="M18.3,5.71L12,12L5.71,5.71A1,1 0 0,0 4.29,7.12L11,13.83V21H13V13.83L19.71,7.12A1,1 0 0,0 18.3,5.71M12,2A1,1 0 0,0 11,3V4H13V3A1,1 0 0,0 12,2Z"/></svg>
                <span class="tooltip">Milkshakes</span>
            </a>
            <a href="burgermenu.php" class="side-icon">
                <svg viewBox="0 0 24 24"><path d="M11,13H13V15H11V13M12,2C15.89,2 19,3.13 19,4.5V5H5V4.5C5,3.13 8.11,2 12,2M19,17.5C19,18.88 15.89,20 12,20C8.11,20 5,18.88 5,17.5V17H19V17.5M19,7V11H5V7H19M19,13V15H17V13H15V15H13V13H11V15H9V13H7V15H5V13H19Z"/></svg>
                <span class="tooltip">Burgers</span>
            </a>
            <a href="snacks.php" class="side-icon">
                <svg viewBox="0 0 24 24"><path d="M7,2H9V10H7V2M11,2H13V10H11V2M15,2H17V10H15V2M4,12L5.5,22H18.5L20,12H4M6.7,14H17.3L16.4,20H7.6L6.7,14Z"/></svg>
                <span class="tooltip">Fries</span>
            </a>
        </div>
        <button class="profile-trigger" onclick="openProfile()">
            <svg viewBox="0 0 24 24" width="28" height="28" fill="white"><path d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z"/></svg>
        </button>
    </aside>

    
    <div class="overlay" id="profileOverlay" onclick="closeProfile()">
        <div class="profile-modal" onclick="event.stopPropagation()">
            <?php if (isset($_SESSION['user_fname'])): ?>
                <div class="profile-avatar">
                    <svg viewBox="0 0 24 24" width="36" height="36" fill="white"><path d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z"/></svg>
                </div>
                <h2 class="modal-title">Account Details</h2>
                <div class="info-group">
                    <label>Full Name</label>
                    <p><?php echo htmlspecialchars($_SESSION['user_fname'] . ' ' . $_SESSION['user_lname']); ?></p>
                </div>
                <div class="info-group">
                    <label>Email Address</label>
                    <p><?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                </div>
                <div class="info-group">
                    <label>Home Address</label>
                    <p><?php echo htmlspecialchars($_SESSION['user_address']); ?></p>
                </div>
                <div class="profile-actions">
                    <button class="btn-close-profile" onclick="closeProfile()">Close</button>
                    <button class="btn-logout" onclick="openLogoutConfirm()">
                        <svg viewBox="0 0 24 24" width="15" height="15" fill="white"><path d="M17,17.25V14H10V10H17V6.75L22.25,12L17,17.25M13,2A2,2 0 0,1 15,4V8H13V4H4V20H13V16H15V20A2,2 0 0,1 13,22H4A2,2 0 0,1 2,20V4A2,2 0 0,1 4,2H13Z"/></svg>
                        Logout
                    </button>
                </div>
            <?php else: ?>
                <div class="profile-avatar">
                    <svg viewBox="0 0 24 24" width="36" height="36" fill="white"><path d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z"/></svg>
                </div>
                <h2 class="modal-title">Not Logged In</h2>
                <p style="color:#aaa; margin-bottom:20px; font-size:14px;">Please sign in to view your profile.</p>
                <a href="home.php" class="btn-go-login">Go to Login</a>
                <button class="btn-close-profile" onclick="closeProfile()" style="width:100%; margin-top:10px;">Close</button>
            <?php endif; ?>
        </div>
    </div>

   
    <div class="overlay" id="logoutConfirmOverlay" onclick="closeLogoutConfirm()">
        <div class="logout-confirm-modal" onclick="event.stopPropagation()">
            <div class="logout-icon">
                <svg viewBox="0 0 24 24" width="32" height="32" fill="#ef4444"><path d="M17,17.25V14H10V10H17V6.75L22.25,12L17,17.25M13,2A2,2 0 0,1 15,4V8H13V4H4V20H13V16H15V20A2,2 0 0,1 13,22H4A2,2 0 0,1 2,20V4A2,2 0 0,1 4,2H13Z"/></svg>
            </div>
            <h3>Log Out?</h3>
            <p>Are you sure you want to log out of your account?</p>
            <div class="confirm-row">
                <button class="btn-cancel-logout" onclick="closeLogoutConfirm()">Cancel</button>
                <a href="logout.php" class="btn-do-logout">Log Out</a>
            </div>
        </div>
    </div>

    
    <div class="overlay" id="buyOverlay" onclick="closeBuyModal()">
        <div class="buy-modal" onclick="event.stopPropagation()">
            <img id="buyModalImg" src="" alt="" class="buy-modal-img">
            <h2 id="buyModalTitle">Item Name</h2>
            <p class="buy-subtitle" id="buyModalDesc">Description</p>
            <div class="order-summary">
                <div class="order-row"><span>Price</span><span id="buyModalPrice">$0.00</span></div>
                <div class="order-row"><span>Delivery</span><span>$2.45</span></div>
                <div class="order-row"><span>Total</span><span id="buyModalTotal">$0.00</span></div>
            </div>
            <div class="buy-modal-actions">
                <button class="btn-cancel-order" onclick="closeBuyModal()">Cancel</button>
                <button class="btn-confirm-order" onclick="confirmOrder()">Confirm Order</button>
            </div>
        </div>
    </div>


    <div class="overlay success-overlay" id="successOverlay">
        <div class="success-modal">
            <div class="success-icon">
                <svg viewBox="0 0 24 24" width="44" height="44" fill="white"><path d="M21,7L9,19L3.5,13.5L4.91,12.09L9,16.17L19.59,5.59L21,7Z"/></svg>
            </div>
            <h2>Order Placed!</h2>
            <p>Your order has been confirmed successfully. Get ready for a delicious meal!</p>
            <button class="btn-success-close" onclick="closeSuccess()">Awesome, Thanks!</button>
        </div>
    </div>

    
    <main class="main-shell">
        <div class="image-view-container" id="scrollArea">
            <div class="pagination">
                <div class="dot active" data-index="0">1</div>
                <div class="dot" data-index="1">2</div>
                <div class="dot" data-index="2">3</div>
                <div class="dot" data-index="3">4</div>
                <div class="dot" data-index="4">5</div>
            </div>
            <div class="drink-display active" data-title="Blueberry Chill" data-desc="Fresh forest berries blended to perfection." data-price="5.99" data-color="#E0C3FC" data-grad="#8EC5FC">
                <img src="/images/blueberry.png" class="boba-img">
            </div>
            <div class="drink-display" data-title="Kiwi Kick" data-desc="Zesty kiwi splash with a hint of lime." data-price="5.25" data-color="#D4E157" data-grad="#AFB42B">
                <img src="/images/kiwi.png" class="boba-img">
            </div>
            <div class="drink-display" data-title="Mango Bliss" data-desc="Pure Alphonso mango nectar." data-price="5.50" data-color="#F9FEA5" data-grad="#FFC371">
                <img src="/images/mango.png" class="boba-img">
            </div>
            <div class="drink-display" data-title="Raspberry Glow" data-desc="Wild raspberry infusion with fresh mint." data-price="4.95" data-color="#FCE4EC" data-grad="#FF0844">
                <img src="/images/raspberries.png" class="boba-img">
            </div>
            <div class="drink-display" data-title="Apple Zen" data-desc="Organic Fuji apple blend, light and crisp." data-price="4.50" data-color="#D4FC79" data-grad="#96E6A1">
                <img src="/images/apple.png" class="boba-img">
            </div>
        </div>

        <div class="info-panel-container">
            <div class="text-group">
                <h1 id="dTitle">Blueberry Chill</h1>
                <p id="dDesc">Fresh forest berries blended to perfection.</p>
            </div>
            <div class="price-card">
                <div class="price-row"><span>Price</span><span id="sub">$0.00</span></div>
                <div class="price-row"><span>Delivery</span><span>$2.45</span></div>
                <div class="total-row">
                    <span class="total-label">Total Amount</span>
                    <span class="total-amount" id="total">$0.00</span>
                </div>
                <button class="buy-btn" onclick="openBuyModal()">Buy Now</button>
            </div>
        </div>
    </main>

</div>

<script>
function openProfile()        { document.getElementById('profileOverlay').classList.add('open'); }
function closeProfile()       { document.getElementById('profileOverlay').classList.remove('open'); }
function openLogoutConfirm()  { closeProfile(); document.getElementById('logoutConfirmOverlay').classList.add('open'); }
function closeLogoutConfirm() { document.getElementById('logoutConfirmOverlay').classList.remove('open'); }

function openBuyModal() {
    const $a = $('.drink-display.active');
    const price = parseFloat($a.data('price'));
    document.getElementById('buyModalImg').src = $a.find('.boba-img').attr('src');
    document.getElementById('buyModalTitle').textContent = $a.data('title');
    document.getElementById('buyModalDesc').textContent  = $a.data('desc');
    document.getElementById('buyModalPrice').textContent = '$' + price.toFixed(2);
    document.getElementById('buyModalTotal').textContent = '$' + (price + 2.45).toFixed(2);
    document.getElementById('buyOverlay').classList.add('open');
}
function closeBuyModal() { document.getElementById('buyOverlay').classList.remove('open'); }
function confirmOrder()  { closeBuyModal(); document.getElementById('successOverlay').classList.add('open'); }
function closeSuccess()  { document.getElementById('successOverlay').classList.remove('open'); }

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') { closeProfile(); closeBuyModal(); closeSuccess(); closeLogoutConfirm(); }
});

$(document).ready(function () {
    let idx = 0;
    const $drinks = $('.drink-display');
    const $dots   = $('.dot');
    const deliveryFee = 2.45;
    let isScrolling = false;

    function updateCarousel() {
        $drinks.removeClass('active prev-peek next-peek');
        $dots.removeClass('active').css('background', 'transparent');
        $drinks.eq(idx).addClass('active');
        $drinks.eq((idx - 1 + $drinks.length) % $drinks.length).addClass('prev-peek');
        $drinks.eq((idx + 1) % $drinks.length).addClass('next-peek');
        const $active = $drinks.eq(idx);
        const c1 = $active.data('color'), c2 = $active.data('grad');
        const p  = parseFloat($active.data('price'));
        $dots.eq(idx).addClass('active').css('background', c2);
        $('#dTitle').text($active.data('title'));
        $('#dDesc').text($active.data('desc'));
        $('#sub').text('$' + p.toFixed(2));
        $('#total').text('$' + (p + deliveryFee).toFixed(2));
        document.body.style.background = `radial-gradient(circle at center, ${c1}66 0%, ${c2}22 100%)`;
        $('.total-amount').css('color', c2);
    }

    $dots.click(function () { idx = $(this).data('index'); updateCarousel(); });

    const scrollArea = document.getElementById('scrollArea');
    if (scrollArea) {
        scrollArea.addEventListener('wheel', (e) => {
            e.preventDefault();
            if (isScrolling) return;
            isScrolling = true;
            idx = e.deltaY > 0 ? (idx + 1) % $drinks.length : (idx - 1 + $drinks.length) % $drinks.length;
            updateCarousel();
            setTimeout(() => { isScrolling = false; }, 850);
        }, { passive: false });
    }
    updateCarousel();
});
</script>
</body>
</html>