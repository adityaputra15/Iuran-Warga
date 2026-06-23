<?php
// includes/login.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RT 09 RW 01 Petukangan Utara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-bg-particles" id="loginParticles"></div>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-logo">
                <i class="fas fa-landmark"></i>
            </div>
            <h1 class="font-display">RT 09 RW 01</h1>
            <p class="login-subtitle">Petukangan Utara — Sistem Informasi Warga</p>

            <?php if (isset($flash)): ?>
                <div class="login-error"><?= e($flash['msg']) ?></div>
            <?php endif; ?>

            <form method="POST" action="index.php" autocomplete="off">
                <input type="hidden" name="login" value="1">
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-input" placeholder="Masukkan username" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-input" placeholder="Masukkan password" required autocomplete="new-password">
                </div>
                <button type="submit" class="btn btn-primary btn-full">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>
            </form>
        </div>
    </div>
    <script>
        (function(){
            var c = document.getElementById('loginParticles');
            for(var i=0;i<20;i++){
                var p = document.createElement('div');
                p.className = 'particle';
                p.style.left = Math.random()*100+'%';
                p.style.bottom = '-10px';
                p.style.animationDuration = (6+Math.random()*8)+'s';
                p.style.animationDelay = Math.random()*10+'s';
                p.style.width = (2+Math.random()*3)+'px';
                p.style.height = p.style.width;
                c.appendChild(p);
            }
        })();
    </script>
</body>
</html>