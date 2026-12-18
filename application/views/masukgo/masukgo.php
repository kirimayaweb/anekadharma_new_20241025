<?php
if (function_exists('login_security_headers')) {
    login_security_headers();
}
?>
<?php
$login_device_block = isset($login_device_block) ? $login_device_block : array('blocked' => false);
$login_is_blocked = !empty($login_device_block['blocked']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <title>Aneka Dharma - Login</title>
    <style>
        :root { color-scheme: light; }
        * { box-sizing: border-box; }
        html, body { min-height: 100%; }
        body.login-page {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            background: linear-gradient(145deg, #071b3d 0%, #0b4775 55%, #087d82 100%);
        }
        .login-box { width: 100%; max-width: 390px; }
        .login-logo { margin: 0 0 18px; text-align: center; }
        .login-logo a { color: #fff; text-decoration: none; font-size: 26px; font-weight: 400; }
        .login-logo b { font-weight: 800; }
        .login-box-body {
            position: relative;
            padding: 24px;
            padding-top: 70px;
            border-radius: 16px;
            background: rgba(255,255,255,.98);
            box-shadow: 0 18px 45px rgba(2,15,41,.32);
        }
        .login-brand-trigger {
            position: absolute;
            z-index: 3;
            top: -18px;
            left: -14px;
            width: 68px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3px;
            overflow: hidden;
            border: 3px solid #f3d16b;
            border-radius: 50%;
            background: linear-gradient(145deg,#fff8d7,#d4ae45,#fff3bb,#bb8b1c,#f7e6a3);
            box-shadow: 0 0 12px rgba(255,210,63,.55), 0 8px 24px rgba(0,15,46,.28);
        }
        .login-brand-trigger img {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            object-fit: cover;
            animation: login-brand-spin 8s linear infinite;
        }
        .login-border-trail {
            position: absolute;
            z-index: 2;
            inset: 0;
            width: 100%;
            height: 100%;
            overflow: visible;
            pointer-events: none;
        }
        .login-border-trail path {
            fill: none;
            vector-effect: non-scaling-stroke;
            stroke-linejoin: round;
        }
        .login-border-trail .border-base {
            stroke: #ffd447;
            stroke-width: 2.1px;
            opacity: .92;
        }
        .login-border-trail .border-glow {
            stroke: #fff5a8;
            stroke-width: 3.2px;
            stroke-linecap: round;
            stroke-dasharray: 62 38;
            filter: drop-shadow(0 0 2px #ffdf58) drop-shadow(0 0 5px rgba(255,196,32,.75));
            animation: login-border-trail 7s linear infinite;
        }
        .login-brand-trigger {
            animation: login-logo-cycle 7s linear infinite;
        }
        @keyframes login-brand-spin {
            to { transform: rotate(360deg); }
        }
        @keyframes login-border-trail {
            to { stroke-dashoffset: -100; }
        }
        @keyframes login-logo-cycle {
            0%, 78% {
                box-shadow: 0 0 12px rgba(255,210,63,.55), 0 8px 24px rgba(0,15,46,.28);
                filter: brightness(1);
            }
            80% { box-shadow: 0 0 22px rgba(255,220,70,1), 0 8px 24px rgba(0,15,46,.28); filter: brightness(1.12); }
            82% { box-shadow: 0 0 8px rgba(255,210,63,.35), 0 8px 24px rgba(0,15,46,.28); filter: brightness(.95); }
            84% { box-shadow: 0 0 22px rgba(255,220,70,1), 0 8px 24px rgba(0,15,46,.28); filter: brightness(1.12); }
            86% { box-shadow: 0 0 8px rgba(255,210,63,.35), 0 8px 24px rgba(0,15,46,.28); filter: brightness(.95); }
            88% { box-shadow: 0 0 22px rgba(255,220,70,1), 0 8px 24px rgba(0,15,46,.28); filter: brightness(1.12); }
            90% { box-shadow: 0 0 8px rgba(255,210,63,.35), 0 8px 24px rgba(0,15,46,.28); filter: brightness(.95); }
            92% { box-shadow: 0 0 22px rgba(255,220,70,1), 0 8px 24px rgba(0,15,46,.28); filter: brightness(1.12); }
            94% { box-shadow: 0 0 8px rgba(255,210,63,.35), 0 8px 24px rgba(0,15,46,.28); filter: brightness(.95); }
            96% { box-shadow: 0 0 22px rgba(255,220,70,1), 0 8px 24px rgba(0,15,46,.28); filter: brightness(1.12); }
            100% { box-shadow: 0 0 12px rgba(255,210,63,.55), 0 8px 24px rgba(0,15,46,.28); filter: brightness(1); }
        }
        .login-box-msg { margin: 0 0 16px; color: #52657e; font-size: 15px; text-align: center; }
        .form-group { margin: 0 0 12px; }
        .form-control {
            width: 100%;
            height: 50px;
            padding: 10px 14px;
            border: 1px solid #cfd9e6;
            border-radius: 10px;
            background: #f8faff;
            color: #17345a;
            font-size: 16px;
            outline: none;
        }
        .form-control:focus { border-color: #327fce; box-shadow: 0 0 0 3px rgba(50,127,206,.13); background: #fff; }
        .login-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 18px; }
        .btn {
            min-height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            border: 0;
            border-radius: 10px;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-danger { background: #d93d5c; }
        .btn-primary { background: #245da8; }
        .security-blocked .form-control,
        .security-blocked .btn { pointer-events: none; filter: grayscale(.55); opacity: .58; }
        .security-blocked-message { margin: 0 0 14px; color: #b42318; font-size: 14px; text-align: center; font-weight: 700; }
        @media (max-width: 400px) {
            body.login-page { align-items: flex-start; padding-top: 64px; }
            .login-logo a { font-size: 22px; }
            .login-box-body { padding: 20px 16px; }
            .login-actions { grid-template-columns: 1fr; }
        }
        @media (prefers-reduced-motion: reduce) {
            .login-brand-trigger img,
            .login-brand-trigger,
            .login-border-trail .border-glow {
                animation: none;
            }
        }
    </style>
</head>
<body class="login-page" data-login-blocked="<?php echo $login_is_blocked ? '1' : '0'; ?>">
    <div class="login-box<?php echo $login_is_blocked ? ' security-blocked' : ''; ?>">
        <div class="login-logo"><a href="#"><b>Aneka Dharma</b> Apps</a></div>
        <div class="login-box-body">
            <svg class="login-border-trail" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                <path class="border-base" pathLength="100" d="M54 0 H84 A16 16 0 0 1 100 16 V84 A16 16 0 0 1 84 100 H16 A16 16 0 0 1 0 84 V16 A16 16 0 0 1 16 0 H54 Z"></path>
                <path class="border-glow" pathLength="100" d="M54 0 H84 A16 16 0 0 1 100 16 V84 A16 16 0 0 1 84 100 H16 A16 16 0 0 1 0 84 V16 A16 16 0 0 1 16 0 H54 Z"></path>
            </svg>
            <span class="login-brand-trigger" id="loginBrandTrigger" aria-hidden="true">
                <img src="<?php echo base_url(); ?>assets/anekadharma_macosstyle/anekadharma-mobile-logo.jpg" alt="">
            </span>
            <?php
            $this->load->helper('login_security');
            $message = login_flash_message('Silahkan login untuk masuk ke aplikasi');
            ?>
            <p class="login-box-msg"><?php echo html_escape($message); ?></p>
            <?php if ($login_is_blocked) { ?>
                <p class="security-blocked-message">Silahkan mencoba login setelah 24 jam lagi.</p>
            <?php } ?>
            <?php echo form_open('Anekadharmamasuk/cheklogin'); ?>
            <?php echo login_csrf_field(); ?>
            <input type="hidden" name="device_token" id="loginDeviceToken">
            <input type="hidden" name="device_properties" id="loginDeviceProperties">
            <input type="hidden" name="elapsed_seconds" id="loginElapsedSeconds" value="0">
            <input type="hidden" name="long_input_confirmed" id="longInputConfirmed" value="0">
            <div class="form-group">
                <input type="email" class="form-control" name="email" placeholder="Email" autocomplete="username" autocapitalize="none" required autofocus>
            </div>
            <div class="form-group">
                <input type="password" class="form-control" name="password" placeholder="Password" autocomplete="current-password" required>
            </div>
            <div class="login-actions">
                <button type="submit" class="btn btn-danger">Masuk</button>
                <?php echo anchor('Anekadharmamasuk/forgotpassword', 'Lupa Password', array('class' => 'btn btn-primary')); ?>
            </div>
            </form>
        </div>
    </div>
    <script src="<?php echo base_url(); ?>assets/js/login-security.js" defer></script>
</body>
</html>
