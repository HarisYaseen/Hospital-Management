<?php
require_once __DIR__ . '/../functions/auth.php';
require_once __DIR__ . '/pharmacy/config/db.php';

$error = "";

// Fetch settings from database
$hospitalName = "BSMC";
$hospitalPhone = "";
$hospitalAddress = "";
$hospitalLogo = "";

$res = $conn->query("SELECT * FROM settings LIMIT 1");
if ($res && $res->num_rows > 0) {
    $settings = $res->fetch_assoc();
    $hospitalName = !empty($settings['hospital_name']) ? $settings['hospital_name'] : "BSMC";
    $hospitalPhone = $settings['hospital_phone'] ?? "";
    $hospitalAddress = $settings['hospital_address'] ?? "";
    $hospitalLogo = $settings['hospital_logo'] ?? "";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (login($username, $password)) {
        redirect_by_role();
    } else {
        $error = "Invalid login details";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($hospitalName); ?> - Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Arial, sans-serif;
}

/* Background */
body {
    min-height: 100vh;
    background: linear-gradient(135deg, #4b0082, #8a2be2, #da70d6);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    overflow-y: auto;
    padding: 20px;
    position: relative;
}

/* Animated Background Pattern */
body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: 
        radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(255,255,255,0.1) 0%, transparent 50%);
    pointer-events: none;
    z-index: 0;
}

/* Moving Background Text */
.moving-text {
    position: fixed;
    top: 15%;
    white-space: nowrap;
    font-size: 60px;
    font-weight: bold;
    color: rgba(255,255,255,0.15);
    animation: moveRightLeft 12s linear infinite;
    letter-spacing: 8px;
    z-index: 0;
}

@keyframes moveRightLeft {
    0%   { transform: translateX(100vw); }
    100% { transform: translateX(-100%); }
}

/* Main Container */
.login-container {
    width: 100%;
    max-width: 480px;
    display: flex;
    flex-direction: column;
    align-items: center;
    z-index: 1;
    position: relative;
}

/* Logo Section */
.logo-section {
    text-align: center;
    margin-bottom: 30px;
    animation: fadeInDown 0.8s ease-out;
}

.logo-wrapper {
    display: inline-block;
    margin-bottom: 20px;
    padding: 15px;
    background: rgba(255,255,255,0.2);
    border-radius: 20px;
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 32px rgba(0,0,0,0.2);
    transition: transform 0.3s ease;
}

.logo-wrapper:hover {
    transform: scale(1.05);
}

.logo-section img {
    max-width: 150px;
    max-height: 150px;
    width: auto;
    height: auto;
    border-radius: 10px;
    display: block;
}

.logo-placeholder {
    width: 150px;
    height: 150px;
    background: rgba(255,255,255,0.3);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 60px;
    color: rgba(255,255,255,0.8);
}

/* Hospital Info Section */
.hospital-info {
    text-align: center;
    color: #fff;
    margin-bottom: 25px;
    animation: fadeInUp 0.8s ease-out 0.2s both;
}

.hospital-name {
    font-size: 32px;
    font-weight: bold;
    margin-bottom: 15px;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3), 0 0 20px rgba(255,255,255,0.3);
    letter-spacing: 1px;
}

.hospital-details {
    display: flex;
    flex-direction: column;
    gap: 8px;
    font-size: 15px;
    opacity: 0.95;
}

.hospital-details .detail-item {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.hospital-details .detail-item i {
    font-size: 14px;
    opacity: 0.9;
}

/* Login Box */
.login-box {
    width: 100%;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    padding: 40px 35px;
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.3);
    text-align: center;
    border: 1px solid rgba(255,255,255,0.2);
    animation: fadeInUp 0.8s ease-out 0.4s both;
}

.login-box h2 {
    color: #fff;
    margin-bottom: 25px;
    font-size: 26px;
    text-shadow: 0 0 10px #c084fc;
    font-weight: 600;
}

/* Inputs */
input {
    width: 100%;
    padding: 14px 16px;
    margin: 12px 0;
    border: none;
    border-radius: 10px;
    outline: none;
    font-size: 15px;
    background: rgba(255,255,255,0.95);
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

input:focus {
    background: #fff;
    box-shadow: 0 4px 12px rgba(160, 100, 255, 0.4);
    transform: translateY(-2px);
}

input::placeholder {
    color: #999;
}

/* Button */
button {
    width: 100%;
    padding: 14px;
    border: none;
    background: linear-gradient(135deg, #7b2ff7, #9b5cff);
    color: #fff;
    font-size: 17px;
    font-weight: 600;
    border-radius: 10px;
    cursor: pointer;
    margin-top: 15px;
    box-shadow: 0 4px 15px rgba(160, 100, 255, 0.6);
    transition: all 0.3s ease;
    letter-spacing: 0.5px;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(160, 100, 255, 0.8);
    background: linear-gradient(135deg, #8b3ff8, #ab6cff);
}

button:active {
    transform: translateY(0);
}

/* Error message */
.error {
    color: #ffb3b3;
    margin-bottom: 15px;
    font-size: 14px;
    padding: 10px;
    background: rgba(255,0,0,0.2);
    border-radius: 8px;
    border: 1px solid rgba(255,0,0,0.3);
    animation: shake 0.5s ease;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-10px); }
    75% { transform: translateX(10px); }
}

/* Animations */
@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive Design */
@media (max-width: 600px) {
    .hospital-name {
        font-size: 26px;
    }
    
    .logo-section img,
    .logo-placeholder {
        width: 120px;
        height: 120px;
    }
    
    .login-box {
        padding: 30px 25px;
    }
    
    .moving-text {
        font-size: 40px;
    }
}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<!-- Fullscreen Toggle Button -->
<button onclick="toggleFullScreen()" style="position: fixed; top: 20px; right: 20px; background: rgba(255,255,255,0.3); border: 1px solid rgba(255,255,255,0.5); color: white; padding: 8px 12px; border-radius: 8px; cursor: pointer; z-index: 9999; font-size: 14px; backdrop-filter: blur(10px);"><i class="fas fa-expand"></i></button>

<!-- Moving Background Text -->
<div class="moving-text"><?php echo htmlspecialchars($hospitalName); ?> • <?php echo htmlspecialchars($hospitalName); ?> • <?php echo htmlspecialchars($hospitalName); ?></div>

<!-- Main Container -->
<div class="login-container">
    
    <!-- Logo Section -->
    <div class="logo-section">
        <div class="logo-wrapper">
            <?php if (!empty($hospitalLogo) && file_exists(__DIR__ . '/' . $hospitalLogo)): ?>
                <img src="<?php echo htmlspecialchars($hospitalLogo); ?>" alt="<?php echo htmlspecialchars($hospitalName); ?> Logo">
            <?php else: ?>
                <div class="logo-placeholder">
                    <i class="fas fa-hospital"></i>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Hospital Info Section -->
    <div class="hospital-info">
        <div class="hospital-name"><?php echo htmlspecialchars($hospitalName); ?></div>
        <div class="hospital-details">
            <?php if (!empty($hospitalPhone)): ?>
                <div class="detail-item">
                    <i class="fas fa-phone-alt"></i>
                    <span><?php echo htmlspecialchars($hospitalPhone); ?></span>
                </div>
            <?php endif; ?>
            <?php if (!empty($hospitalAddress)): ?>
                <div class="detail-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span><?php echo htmlspecialchars($hospitalAddress); ?></span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Login Box -->
    <div class="login-box">
        <h2>Login</h2>

        <?php if (!empty($error)) { ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php } ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Enter Username" required autocomplete="username">
            <input type="password" name="password" placeholder="Enter Password" required autocomplete="current-password">
            <button type="submit">Login</button>
        </form>
    </div>
</div>

<script>
function toggleFullScreen() {
    if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen().catch(err => {
            console.log('Fullscreen request failed:', err);
        });
    } else {
        if (document.exitFullscreen) {
            document.exitFullscreen();
        }
    }
}
</script>

</body>
</html>