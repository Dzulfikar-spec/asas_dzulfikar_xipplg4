
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | SI Pelanggaran Siswa</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background: linear-gradient(135deg, #1e3a8a, #2563eb, #bfdbfe);
        }

        .login-container {
            width: 420px;
            max-width: 100%;
            background: #ffffff;
            padding: 40px 35px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(15, 23, 42, 0.2);
        }

        .login-logo {
            width: 85px;
            height: 85px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #dbeafe;
            border-radius: 50%;
            font-size: 45px;
        }

        h1 {
            text-align: center;
            color: #1e3a8a;
            font-size: 25px;
            margin-bottom: 10px;
        }

        .login-subtitle {
            text-align: center;
            color: #64748b;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .login-input {
            margin-bottom: 20px;
        }

        .login-input label {
            display: block;
            color: #1e293b;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .login-input input {
            width: 100%;
            padding: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            background: #f8fafc;
        }

        .login-input input:focus {
            border-color: #2563eb;
            background: #ffffff;
            box-shadow: 0 0 0 3px #dbeafe;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 65px;
        }

        .show-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #2563eb;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #2563eb;
            color: white;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            transition: .3s;
        }

        .login-button:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        .error-message {
            background: #fee2e2;
            color: #b91c1c;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .success-message {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .login-footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 25px;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 30px 22px;
            }

            h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="login-logo">🏫</div>

        <h1>SI Pelanggaran Siswa</h1>

        <p class="login-subtitle">
            Silakan masuk ke akun Anda
        </p>

        
        <?php if($errors->any()): ?>
            <div class="error-message">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div><?php echo e($error); ?></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>

        
        <?php if(session('success')): ?>
            <div class="success-message">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        
        <form action="<?php echo e(route('login.proses')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div class="login-input">
                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
                    value="<?php echo e(old('email')); ?>"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="login-input">
                <label for="password">Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="show-password"
                        onclick="togglePassword()"
                        id="toggleButton"
                    >
                        LIHAT
                    </button>
                </div>
            </div>

            <button type="submit" class="login-button">
                MASUK
            </button>

        </form>

        <div class="login-footer">
            © 2026 SI Pelanggaran Siswa
            <br>
            Sistem Informasi Pelanggaran Siswa
        </div>

    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const button = document.getElementById('toggleButton');

            if (password.type === 'password') {
                password.type = 'text';
                button.textContent = 'TUTUP';
            } else {
                password.type = 'password';
                button.textContent = 'LIHAT';
            }
        }
    </script>

</body>
</html>
<?php /**PATH C:\laragon\www\Ujian_Laravel\resources\views/Auth/login.blade.php ENDPATH**/ ?>