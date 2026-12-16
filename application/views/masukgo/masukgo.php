<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>AnekaDharmaApps</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/adminlte/bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/adminlte/bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/adminlte/bower_components/Ionicons/css/ionicons.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/adminlte/dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/adminlte/plugins/iCheck/square/blue.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

    <!-- sweetalert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- //sweetalert -->

    <style>
        .login-brand-trigger,
        .login-brand-animation,
        .login-border-trail {
            display: none;
        }

        @media (max-width: <?php echo mobile_view_max_width(); ?>) {
            body.login-page {
                position: relative;
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 100vh;
                height: auto;
                padding: 86px 16px 28px;
                overflow-x: hidden;
                background:
                    radial-gradient(circle at 85% 12%, rgba(86, 210, 224, .28), transparent 34%),
                    radial-gradient(circle at 8% 85%, rgba(76, 123, 232, .24), transparent 38%),
                    linear-gradient(145deg, #071b3d 0%, #0b4775 55%, #087d82 100%);
            }

            body.login-page::before,
            body.login-page::after {
                position: fixed;
                z-index: 0;
                width: 230px;
                height: 230px;
                border: 1px solid rgba(255, 255, 255, .09);
                border-radius: 50%;
                content: "";
                pointer-events: none;
            }

            body.login-page::before {
                top: -105px;
                right: -85px;
            }

            body.login-page::after {
                bottom: -135px;
                left: -100px;
                width: 300px;
                height: 300px;
            }

            .login-box {
                position: relative;
                z-index: 1;
                width: 100%;
                max-width: 420px;
                margin: 0 auto;
            }

            .login-logo {
                margin-bottom: 20px;
            }

            .login-logo a {
                color: #fff;
                font-family: "Segoe UI", "Trebuchet MS", sans-serif;
                font-size: clamp(23px, 7vw, 28px);
                font-weight: 400;
                letter-spacing: .01em;
                white-space: nowrap;
                text-shadow: 0 3px 14px rgba(0, 0, 0, .28);
            }

            .login-logo a b {
                font-weight: 800;
            }

            .login-box-body {
                position: relative;
                padding: 70px 22px 24px;
                border: 1px solid rgba(255, 255, 255, .75);
                border-radius: 20px;
                background: rgba(255, 255, 255, .97);
                box-shadow: 0 22px 55px rgba(2, 15, 41, .32);
            }

            .login-box-msg {
                padding: 0 0 18px;
                color: #52657e;
                font-size: 15px;
            }

            .login-box-body .form-group {
                margin-bottom: 15px;
            }

            .login-box-body .form-control {
                height: 50px;
                padding: 10px 42px 10px 15px;
                border: 1px solid #d6e0ee;
                border-radius: 12px;
                background: #f8faff;
                box-shadow: none;
                color: #17345a;
                font-size: 16px;
                transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
            }

            .login-box-body .form-control:focus {
                border-color: #3e86d4;
                background: #fff;
                box-shadow: 0 0 0 3px rgba(62, 134, 212, .14);
            }

            .login-box-body .has-feedback .form-control-feedback {
                top: 0;
                right: 4px;
                height: 50px;
                color: #6883a4;
                line-height: 50px;
            }

            .login-actions {
                display: flex;
                gap: 10px;
                margin: 22px 0 0;
            }

            .login-actions > div {
                float: none;
                width: 50%;
                padding: 0;
            }

            .login-actions .btn {
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 48px;
                padding: 9px 7px;
                border: 0;
                border-radius: 12px;
                font-size: 14px;
                font-weight: 700;
                white-space: nowrap;
                box-shadow: 0 7px 16px rgba(23, 55, 96, .14);
                transition: transform .18s ease, box-shadow .18s ease;
            }

            .login-actions .btn:active {
                transform: translateY(1px);
                box-shadow: 0 3px 9px rgba(23, 55, 96, .16);
            }

            .login-actions .btn-danger {
                background: linear-gradient(135deg, #ef6472, #d93d5c);
            }

            .login-actions .btn-primary {
                background: linear-gradient(135deg, #327fce, #2159a6);
            }

            .login-brand-trigger {
                position: absolute;
                z-index: 21;
                top: -18px;
                left: -20px;
                display: flex;
                align-items: center;
                justify-content: center;
                width: 68px;
                height: 68px;
                padding: 0;
                overflow: hidden;
                border: 3px solid #f3d16b;
                border-radius: 50%;
                background: linear-gradient(145deg, #fff8d7 0%, #d4ae45 25%, #fff3bb 52%, #bb8b1c 78%, #f7e6a3 100%);
                box-shadow:
                    0 0 0 1px rgba(255, 241, 184, .55),
                    0 0 13px 3px rgba(255, 210, 63, .42),
                    0 8px 24px rgba(0, 15, 46, .28),
                    inset 0 1px 3px rgba(255, 255, 255, .98),
                    inset 0 -3px 6px rgba(130, 91, 13, .32);
                color: #14539a;
                cursor: pointer;
                -webkit-tap-highlight-color: transparent;
                animation: login-brand-ring-glow 3s ease-in-out infinite;
            }

            .login-brand-trigger::before,
            .login-brand-trigger::after {
                position: absolute;
                border-radius: 50%;
                content: "";
                pointer-events: none;
            }

            .login-brand-trigger::before {
                z-index: 1;
                inset: 3px;
                background:
                    radial-gradient(ellipse at 31% 21%, rgba(255, 255, 255, .48), transparent 31%),
                    radial-gradient(ellipse at 52% 52%, transparent 48%, rgba(7, 13, 65, .34) 100%);
            }

            .login-brand-trigger::after {
                z-index: 2;
                inset: 0;
                background:
                    linear-gradient(112deg, transparent 38%, rgba(255, 255, 255, .19) 49%, transparent 61%),
                    radial-gradient(ellipse at 70% 82%, rgba(4, 10, 52, .16), transparent 46%);
            }

            .login-brand-trigger.is-animating {
                border-color: #fff0a8;
            }

            .login-brand-trigger:focus-visible {
                outline: 3px solid #ffd45e;
                outline-offset: 3px;
            }

            .login-brand-trigger img {
                position: relative;
                z-index: 0;
                display: block;
                width: 62px;
                height: 62px;
                border-radius: 50%;
                object-fit: cover;
                transform-origin: center;
                backface-visibility: hidden;
                animation: login-brand-logo-orbit 8s linear infinite;
            }

            .login-brand-animation {
                position: fixed;
                z-index: 20;
                top: var(--login-brand-top, 22px);
                left: 0;
                display: block;
                width: 100vw;
                height: 56px;
                overflow: hidden;
                pointer-events: none;
                visibility: hidden;
            }

            .login-brand-animation.is-active {
                visibility: visible;
            }

            .login-brand-animation-text {
                position: absolute;
                top: 4px;
                left: 0;
                display: inline-block;
                padding: 7px 15px;
                border: 1px solid rgba(255, 214, 75, .92);
                border-radius: 22px;
                background: linear-gradient(110deg, rgba(255, 255, 255, .97), rgba(255, 244, 191, .97));
                box-shadow: 0 5px 20px rgba(0, 14, 43, .23), 0 0 12px rgba(255, 210, 48, .55);
                color: #14509b;
                font-family: "Segoe UI", "Trebuchet MS", sans-serif;
                font-size: 16px;
                font-weight: 800;
                letter-spacing: .015em;
                line-height: 1.25;
                white-space: nowrap;
                text-shadow: 0 1px 0 rgba(255, 255, 255, .9);
                animation: login-brand-text-exit 3.2s cubic-bezier(.16, .72, .24, 1) both;
            }

            .login-border-trail {
                position: absolute;
                z-index: 1;
                inset: 0;
                display: block;
                width: 100%;
                height: 100%;
                overflow: visible;
                pointer-events: none;
            }

            .login-border-trail-path {
                fill: none;
                stroke: #ffd447;
                stroke-width: 2.2px;
                stroke-linecap: round;
                stroke-linejoin: round;
                stroke-dasharray: 1000 1000;
                stroke-dashoffset: 1000;
                vector-effect: non-scaling-stroke;
                filter: drop-shadow(0 0 2px rgba(255, 214, 64, .88)) drop-shadow(0 0 5px rgba(255, 197, 45, .55));
                animation: login-border-trail-cycle 8s linear infinite;
            }
        }

        @keyframes login-brand-logo-orbit {
            0% { transform: perspective(180px) rotateY(-8deg) rotateZ(0deg) scale(1.08); }
            50% { transform: perspective(180px) rotateY(8deg) rotateZ(180deg) scale(1.04); }
            100% { transform: perspective(180px) rotateY(-8deg) rotateZ(360deg) scale(1.08); }
        }

        @keyframes login-brand-ring-glow {
            0%, 100% {
                box-shadow:
                    0 0 0 1px rgba(255, 241, 184, .48),
                    0 0 10px 2px rgba(255, 210, 63, .34),
                    0 8px 24px rgba(0, 15, 46, .28),
                    inset 0 1px 3px rgba(255, 255, 255, .98),
                    inset 0 -3px 6px rgba(130, 91, 13, .32);
            }
            50% {
                box-shadow:
                    0 0 0 1px rgba(255, 245, 204, .72),
                    0 0 16px 4px rgba(255, 215, 72, .52),
                    0 8px 24px rgba(0, 15, 46, .28),
                    inset 0 1px 3px rgba(255, 255, 255, .98),
                    inset 0 -3px 6px rgba(130, 91, 13, .32);
            }
        }

        @keyframes login-brand-text-exit {
            0% { opacity: 0; transform: translateX(calc(var(--login-brand-start-x, 45px) - 22px)) scale(.86); }
            14% { opacity: 1; transform: translateX(var(--login-brand-start-x, 45px)) scale(1); }
            78% { opacity: 1; transform: translateX(calc(100vw - 210px)) scale(1); }
            100% { opacity: 0; transform: translateX(100vw) scale(.96); }
        }

        @keyframes login-border-trail-cycle {
            0% { stroke-dashoffset: 1000; opacity: 1; }
            64% { stroke-dashoffset: 0; opacity: 1; }
            66% { stroke-dashoffset: 0; opacity: 0; }
            68% { stroke-dashoffset: 0; opacity: 1; }
            70% { stroke-dashoffset: 0; opacity: 0; }
            72% { stroke-dashoffset: 0; opacity: 1; }
            74% { stroke-dashoffset: 0; opacity: 0; }
            76% { stroke-dashoffset: 0; opacity: 1; }
            78% { stroke-dashoffset: 0; opacity: 0; }
            80% { stroke-dashoffset: 0; opacity: 1; }
            82% { stroke-dashoffset: 0; opacity: 0; }
            100% { stroke-dashoffset: 1000; opacity: 0; }
        }

        @media (prefers-reduced-motion: reduce) {
            .login-brand-trigger,
            .login-brand-trigger img {
                animation: none;
            }

            .login-brand-animation-text {
                animation-duration: .01ms;
                animation-iteration-count: 1;
            }

            .login-border-trail-path {
                animation: none;
                opacity: 0;
            }
        }
    </style>
</head>

<body class="hold-transition login-page">
    <div class="login-brand-animation" id="loginBrandAnimation" aria-live="polite" aria-atomic="true"></div>
    <div class="login-box">
        <div class="login-logo">
            <a href="#"><b>Aneka Dharma</b> Apps</a>
        </div>
        <div class="login-box-body">
            <svg class="login-border-trail" aria-hidden="true" focusable="false">
                <path class="login-border-trail-path" id="loginBorderTrailPath" pathLength="1000"></path>
            </svg>
            <button class="login-brand-trigger" id="loginBrandTrigger" type="button" aria-label="Tampilkan Aneka Dharma Kabupaten Bantul">
                <img src="<?php echo base_url(); ?>assets/anekadharma_macosstyle/anekadharma-mobile-logo.jpg" alt="">
            </button>
            <?php
            $this->load->helper('login_security');
            $message = login_flash_message('Silahkan login untuk masuk ke aplikasi');
            ?>
            <p class="login-box-msg"><?php echo html_escape($message); ?></p>
            <?php echo form_open('Anekadharmamasuk/cheklogin'); ?>
            <?php echo login_csrf_field(); ?>
            <div class="form-group has-feedback">
                <input type="email" class="form-control" name="email" placeholder="Email" maxlength="190" autocomplete="username" required>
                <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
            </div>
            <div class="form-group has-feedback">
                <input type="password" class="form-control" name="password" placeholder="Password" maxlength="128" autocomplete="current-password" required>
                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
            </div>
            <div class="row login-actions">
                <div class="col-xs-4">
                    <button type="submit" class="btn btn-danger btn-block btn-flat"><i class="fa fa-sign-in" aria-hidden="true"></i> Masuk</button>
                </div>
                <div class="col-xs-6">
                    <?php echo anchor('Anekadharmamasuk/forgotpassword', '<i class="fa fa-eye-slash" aria-hidden="true"></i> Lupa Password', array('class' => 'btn btn-primary btn-block btn-flat')); ?>
                </div>
            </div>
            </form>
        </div>



    </div>
    <script src="<?php echo base_url(); ?>assets/adminlte/bower_components/jquery/dist/jquery.min.js"></script>
    <script src="<?php echo base_url(); ?>/assets/adminlte/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="<?php echo base_url(); ?>/assets/adminlte/plugins/iCheck/icheck.min.js"></script>
    <script>
        $(function() {
            $('input').iCheck({
                checkboxClass: 'icheckbox_square-blue',
                radioClass: 'iradio_square-blue',
                increaseArea: '20%'
            });
        });
        (function() {
            var trigger = document.getElementById('loginBrandTrigger');
            var animationLayer = document.getElementById('loginBrandAnimation');
            if (!trigger || !animationLayer) return;

            var loginCard = document.querySelector('.login-box-body');
            var borderTrail = document.getElementById('loginBorderTrailPath');
            function updateLoginBorderTrail() {
                if (!loginCard || !borderTrail || !window.matchMedia('(max-width: <?php echo mobile_view_max_width(); ?>)').matches) return;

                var bounds = loginCard.getBoundingClientRect();
                var inset = 1.5;
                var radius = parseFloat(window.getComputedStyle(loginCard).borderTopLeftRadius) || 20;
                radius = Math.max(2, Math.min(radius - inset, (bounds.width - inset * 2) / 2, (bounds.height - inset * 2) / 2));
                var startX = trigger.getBoundingClientRect().right - bounds.left;
                startX = Math.max(inset + radius + 1, Math.min(bounds.width - inset - radius - 1, startX));
                var right = bounds.width - inset;
                var bottom = bounds.height - inset;
                var d = [
                    'M', startX, inset,
                    'H', right - radius,
                    'A', radius, radius, 0, 0, 1, right, inset + radius,
                    'V', bottom - radius,
                    'A', radius, radius, 0, 0, 1, right - radius, bottom,
                    'H', inset + radius,
                    'A', radius, radius, 0, 0, 1, inset, bottom - radius,
                    'V', inset + radius,
                    'A', radius, radius, 0, 0, 1, inset + radius, inset,
                    'H', startX
                ].join(' ');
                borderTrail.setAttribute('d', d);
            }

            updateLoginBorderTrail();
            window.addEventListener('resize', updateLoginBorderTrail);

            trigger.addEventListener('click', function() {
                var triggerRect = trigger.getBoundingClientRect();
                var text = document.createElement('span');
                text.className = 'login-brand-animation-text';
                text.textContent = 'Aneka Dharma Kab. Bantul';
                animationLayer.style.setProperty('--login-brand-start-x', Math.round(triggerRect.right - 8) + 'px');
                animationLayer.style.setProperty('--login-brand-top', Math.max(0, Math.round(triggerRect.top - 4)) + 'px');
                animationLayer.textContent = '';
                animationLayer.appendChild(text);
                animationLayer.classList.remove('is-active');
                trigger.classList.remove('is-animating');
                void animationLayer.offsetWidth;
                animationLayer.classList.add('is-active');
                trigger.classList.add('is-animating');

                text.addEventListener('animationend', function() {
                    animationLayer.classList.remove('is-active');
                    animationLayer.textContent = '';
                    trigger.classList.remove('is-animating');
                });
            });
        })();
        // Hapus cache lokal hasil Generate & Recalculate saat masuk halaman login
        (function() {
            try {
                var prefix = 'genProsesVerify_v1_';
                var idxKey = 'genProsesVerify_v1_index';
                var keys = [];
                try {
                    var idxRaw = localStorage.getItem(idxKey);
                    if (idxRaw) {
                        keys = JSON.parse(idxRaw) || [];
                    }
                } catch (eIdx) {}
                if (!keys.length) {
                    for (var i = localStorage.length - 1; i >= 0; i--) {
                        var k = localStorage.key(i);
                        if (k && k.indexOf(prefix) === 0) {
                            keys.push(k);
                        }
                    }
                }
                keys.forEach(function(k) {
                    try { localStorage.removeItem(k); } catch (eR) {}
                });
                localStorage.removeItem(idxKey);
            } catch (eClear) {}
        })();
    </script>
</body>

</html>