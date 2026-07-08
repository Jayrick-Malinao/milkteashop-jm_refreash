<?php
session_start();
$host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "refresh_db";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = mysqli_connect($host, $db_user, $db_pass, $db_name);
    
    if (!$conn) { 
        echo "Database Connection Failed: " . mysqli_connect_error(); 
        exit; 
    }

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $action = $_POST['action'];

    if ($action == "signup") {
        $fname = mysqli_real_escape_string($conn, $_POST['fname']);
        $mname = mysqli_real_escape_string($conn, $_POST['mname']);
        $lname = mysqli_real_escape_string($conn, $_POST['lname']);
        $address = mysqli_real_escape_string($conn, $_POST['address']);
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) { 
            echo "Email already registered."; 
        } else {
            $sql = "INSERT INTO users (firstname, middlename, lastname, address, email, password) 
                    VALUES ('$fname', '$mname', '$lname', '$address', '$email', '$pass')";
            echo (mysqli_query($conn, $sql)) ? "success" : "Registration Failed";
        }
    } else {
        $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
        if ($u = mysqli_fetch_assoc($res)) {
            if (password_verify($_POST['password'], $u['password'])) {
                
                $_SESSION['user_fname'] = $u['firstname'];
                $_SESSION['user_lname'] = $u['lastname'];
                $_SESSION['user_email'] = $u['email'];
                $_SESSION['user_address'] = $u['address'];
                echo "success"; 
            } else { echo "Incorrect password."; }
        } else { echo "Account not found."; }
    }
    mysqli_close($conn); 
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>JM REFRESH | MEMBER ACCESS</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@800&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { 
            --navy: #1a2b3c; 
            --berry: #5a67d8; 
            --bg-grad: radial-gradient(circle at top right, #fdfbfb, #dcd9f8);
            --bg-grad-login: radial-gradient(circle at top right, #ebf4ff, #d9e2ec);
        }
        
        * { 
            box-sizing: border-box; 
        }
        body, html { 
            margin: 0; padding: 0; height: 100vh; width: 100%; 
            background: var(--bg-grad);
            font-family: 'Inter', sans-serif; 
            display: flex; justify-content: center; align-items: center; 
            transition: background 1s ease;
            overflow: hidden;
        }

        .glass-container { 
            width: 1050px; height: 600px; display: flex; 
            background: rgba(255, 255, 255, 0.4); 
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            border-radius: 50px; 
            overflow: hidden;
            box-shadow: 0 40px 100px rgba(0,0,0,0.05); 
        }

        .brand-panel { 
            width: 35%; 
            padding: 60px; 
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
            background: rgba(255, 255, 255, 0.2); 
            border-right: 1px solid rgba(255, 255, 255, 0.3);
        }

        .form-panel { 
            width: 65%; 
            padding: 30px 70px; 
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
            overflow-y: auto;
        }

        .hero-title { 
            font-family: 'Montserrat'; 
            font-size: 2.8rem; 
            line-height: 1; 
            color: var(--navy); 
            margin-bottom: 20px; 
        }

        .hero-title span { 
            color: var(--berry); 
        }

        .name-row {
             display: grid;
              grid-template-columns: 1fr 1fr 1fr; 
              gap: 15px; 
              margin-bottom: 15px; 
            }

        .input-group {
             margin-bottom: 15px; 
        
            }
        .input-group label {  
            display: block; 
            font-size: 0.65rem; 
            font-weight: 700; 
            color: #777; 
            margin-bottom: 6px; 
            text-transform: uppercase; 
            letter-spacing: 1px; 
        }

        .input-group input { 
            width: 100%;
             background: rgba(255, 255, 255, 0.7); 
             border: 1.5px solid transparent; 
            padding: 12px 16px; 
            border-radius: 12px; 
            font-size: 0.9rem; 
            transition: 0.3s; 
            color: var(--navy);
        
        }

        .input-group input:focus { 
            outline: none; 
            border-color: var(--berry); 
            background: #fff; 
            box-shadow: 0 5px 15px rgba(90, 103, 216, 0.1); 
        }

        .btn-refresh { 
            background: var(--navy); 
            color: #fff;
             border: none; 
             width: 100%; 
            padding: 16px;
             border-radius: 50px; 
             font-weight: 700; 
             cursor: pointer; 
            margin-top: 20px;
             transition: 0.4s;
              font-family: 'Inter'; 
              letter-spacing: 1px;
        }

        .btn-refresh:hover { 
            background: var(--berry); 
            transform: translateY(-3px); 
            box-shadow: 0 10px 20px rgba(90, 103, 216, 0.2); 
        }

        .toggle-area {
             text-align: center; 
             margin-top: 25px;
              font-size: 0.85rem; 
              color: #666; 
            }

        .switch-link { 
            color: var(--berry);
            font-weight: 600;
            cursor: pointer;
            text-decoration: none; 
            border-bottom: 2px solid var(--berry); 
        }

        .home-btn {
            position: absolute; top: 30px; left: 30px; padding: 10px 20px;
            background: #fff; border-radius: 50px; color: var(--navy); text-decoration: none;
            font-size: 0.75rem; font-weight: 700; box-shadow: 0 5px 15px rgba(0,0,0,0.03); z-index: 10;
        }

        /* CUSTOM MODAL STYLING */
        #popup-overlay {
            position: fixed; 
            top: 0; left: 0; 
            width: 100%; 
            height: 100%;
            background: rgba(15, 23, 42, 0.4); 
            backdrop-filter: blur(10px);
            display: none; 
            justify-content: center; 
            align-items: center; 
            z-index: 2000;
        }

        .custom-popup {
            background: rgba(255, 255, 255, 0.95); 
            width: 400px; padding: 40px; 
            border-radius: 40px; 
            text-align: center; 
            border: 1px solid rgba(255,255,255,0.8);
            box-shadow: 0 30px 60px rgba(0,0,0,0.12);
        }

        .popup-icon-box {
             width: 50px;
              height: 50px; 
              margin: 0 auto 20px; 
            }

        .popup-title {
             font-family: 'Montserrat'; 
             font-size: 1.1rem; 
             color: var(--navy); 
             margin-bottom: 8px; 
             letter-spacing: 1px; 
            }

        .popup-msg { 
            font-size: 0.85rem; 
            color: #64748b; 
            margin-bottom: 30px; 
            line-height: 1.6; 
        }

        .popup-btn {
            background: var(--navy); 
            color: #fff; 
            border: none; 
            padding: 12px 40px; 
            border-radius: 100px; 
            font-weight: 700; 
            cursor: pointer; 
            transition: 0.3s;
        }

        .popup-btn:hover { 
            background: var(--berry);
         }

    </style>

</head>
<body>

    <a href="home.php" class="home-btn">← MENU</a>

    <div id="popup-overlay">
        <div class="custom-popup">
            <div id="popup-icon" class="popup-icon-box"></div>
            <h3 class="popup-title" id="popup-title">NOTIFICATION</h3>
            <p class="popup-msg" id="popup-message">Description goes here.</p>
            <button class="popup-btn" id="popup-close">CONTINUE</button>
        </div>
    </div>

    <div class="glass-container">
        <div class="brand-panel">
            <div style="font-family:'Montserrat'; font-size:0.8rem; letter-spacing:3px; color:#aaa;">JM REFRESH</div>
            <h1 class="hero-title">BERRY<br><span>SYNC</span></h1>
            <p style="color:#666; font-size:0.9rem; line-height:1.7;">Complete your profile to synchronize your preferences with our forest-picked antioxidant blends.</p>
        </div>

        <div class="form-panel" id="ui-wrapper">
            <h2 id="ui-header" style="font-family:'Montserrat'; font-size:1.6rem; margin-bottom:30px;">CREATE ACCOUNT</h2>
            <form id="refreshForm">
                <input type="hidden" name="action" id="action-trigger" value="signup">
                <div id="signup-fields">
                    <div class="name-row">
                        <div class="input-group">
                            <label>First Name</label>
                            <input type="text" name="fname" placeholder="First">
                        </div>
                        <div class="input-group">
                            <label>Middle Name</label>
                            <input type="text" name="mname" placeholder="Middle">
                        </div>
                        <div class="input-group">
                            <label>Last Name</label>
                            <input type="text" name="lname" placeholder="Last">
                        </div>
                    </div>
                    <div class="input-group">
                        <label>Delivery Address</label>
                        <input type="text" name="address" placeholder="Unit, Street, City, Region">
                    </div>
                </div>
                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required placeholder="name@email.com">
                </div>
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn-refresh" id="main-btn">JOIN</button>
            </form>
            <div class="toggle-area">
                <span id="hint-text">Already verified?</span>
                <span class="switch-link" id="ui-toggle">Log In</span>
            </div>
        </div>
    </div>

    <script>
    $(document).ready(function() {
        let state = 'signup';
        let redirectUrl = null;

        
        const icons = {
            success: `<svg viewBox="0 0 24 24" fill="none" stroke="#2ecc71" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>`,
            info: `<svg viewBox="0 0 24 24" fill="none" stroke="#5a67d8" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>`,
            error: `<svg viewBox="0 0 24 24" fill="none" stroke="#e74c3c" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>`
        };

        function showPopup(title, msg, type, redirect = false) {
            $('#popup-title').text(title);
            $('#popup-message').html(msg);
            $('#popup-icon').html(icons[type]);
            redirectUrl = redirect ? "menu.php" : null;
            $('#popup-overlay').css('display', 'flex').hide().fadeIn(200);
        }

        $('#popup-close').click(function() {
            $('#popup-overlay').fadeOut(200, function() {
                if (redirectUrl) window.location.href = redirectUrl;
            });
        });

        $('#ui-toggle').click(function() {
            $('#ui-wrapper').fadeOut(400, function() {
                if (state === 'signup') {
                    $('#ui-header').text('WELCOME BACK');
                    $('#signup-fields').hide();
                    $('#main-btn').text('ACCESS ACCOUNT');
                    $('#hint-text').text('New member?');
                    $('#ui-toggle').text('Sign Up');
                    $('#action-trigger').val('login');
                    state = 'login';
                } else {
                    $('#ui-header').text('CREATE ACCOUNT');
                    $('#signup-fields').show();
                    $('#main-btn').text('JOIN');
                    $('#hint-text').text('Already verified?');
                    $('#ui-toggle').text('Log In');
                    $('#action-trigger').val('signup');
                    state = 'signup';
                }
                $('#ui-wrapper').fadeIn(400); 
            });
        });

        $('#refreshForm').submit(function(e) {
            e.preventDefault();
            const b = $('#main-btn');
            const currentAction = $('#action-trigger').val(); 
            b.text('SYNCHRONIZING...').prop('disabled', true);

            setTimeout(function() {
                $.ajax({
                    type: 'POST',
                    url: window.location.href,
                    data: $('#refreshForm').serialize(),
                    success: function(response) {
                        const res = response.trim();
                        
                        if (res === "success") {
                            if (currentAction === "signup") {
                              
                                showPopup("SYNC SUCCESSFUL", "Account created successfully.<br>Please log in to continue.", "success", false);
                                $('#ui-toggle').click();
                                $('#refreshForm')[0].reset(); 
                            } else {
                               
                                showPopup("SYNC SUCCESSFUL", "Profile verified.<br> Welcome to the JM Refresh.", "success", true);
                            }
                        } else if (res === "Email already registered.") {
                            showPopup("ACCOUNT DETECTED", "This email is saved in our system.", "info", false);
                            if(state === 'signup') $('#ui-toggle').click(); 
                        } else {
                            showPopup("SYNC FAILED", res, "error", false);
                        }
                   
                        b.text(state === 'signup' ? 'JOIN' : 'ACCESS ACCOUNT').prop('disabled', false);
                    },
                    error: function() {
                        showPopup("NETWORK ERROR", "Unable to reach server.<br> Try again.", "error", false);
                        b.text(state === 'signup' ? 'JOIN' : 'ACCESS ACCOUNT').prop('disabled', false);
                    }
                });
            }, 2000); 
        });
    });
</script>
</body>
</html>