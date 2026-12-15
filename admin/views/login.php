<?php
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;650;700;750;800&display=swap" rel="stylesheet">
    <title>Masuk ke LabStock</title>

    <style>
        :root {
            font-family: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #1d1d1f;
            background: #fff;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
            --blue: #0071e3;
            --blue-hover: #0077ed;
            --text: #1d1d1f;
            --muted: #6e6e73;
            --line: #d2d2d7;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            min-height: 100%;
        }

        body {
            min-height: 100vh;
        }

        .page {
            display: grid;
            grid-template-columns: 54% 46%;
            min-height: 100vh;
        }

        /* Visual */

        .visual {
            position: relative;
            min-height: 100vh;
            overflow: hidden;
            background: #242b30;
        }

        .visual img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .visual::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                180deg,
                rgba(0, 0, 0, .02) 35%,
                rgba(0, 0, 0, .12) 55%,
                rgba(0, 0, 0, .67) 100%
            );
        }

        .visual-copy {
            position: absolute;
            z-index: 1;
            left: clamp(36px, 6vw, 100px);
            right: 45px;
            bottom: 70px;
            color: #fff;
        }

        .visual-kicker {
            margin-bottom: 30px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: rgba(255,255,255,.88);
        }

        .visual-copy h2 {
            max-width: 650px;
            margin: 0;
            font-size: clamp(38px, 5vw, 68px);
            line-height: 1.04;
            font-weight: 650;
            letter-spacing: -2.8px;
        }

        .visual-copy p {
            max-width: 440px;
            margin: 22px 0 0;
            color: rgba(255,255,255,.82);
            font-size: 16px;
            line-height: 1.65;
        }

        /* Login */

        .login-side {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 55px clamp(35px, 5vw, 90px);
            background: #fff;
        }

        .login-content {
            width: 100%;
            max-width: 530px;
        }

        .brand {
            margin-bottom: 44px;
            font-size: 36px;
            font-weight: 700;
            letter-spacing: -1.8px;
        }

        .brand span {
            color: var(--blue);
        }

        .login-card {
            padding: 38px;
            border: 1px solid #e5e5e7;
            border-radius: 19px;
            background: #fff;
            box-shadow: 0 5px 24px rgba(0,0,0,.025);
        }

        .heading {
            margin-bottom: 32px;
        }

        .heading h1 {
            margin: 0 0 12px;
            font-size: clamp(29px, 3vw, 38px);
            line-height: 1.15;
            font-weight: 650;
            letter-spacing: -1.5px;
        }

        .heading p {
            margin: 0;
            color: var(--muted);
            font-size: 17px;
            line-height: 1.65;
        }

        .field {
            margin-bottom: 23px;
        }

        .field label {
            display: block;
            margin-bottom: 11px;
            font-size: 16px;
            font-weight: 600;
        }

        .input-wrap {
            position: relative;
        }

        .field input {
            display: block;
            width: 100%;
            height: 61px;
            padding: 0 18px;
            border: 1px solid var(--line);
            border-radius: 12px;
            outline: none;
            background: #fff;
            color: var(--text);
            font: inherit;
            font-size: 17px;
            transition: border-color .18s, box-shadow .18s;
        }

        .field input::placeholder {
            color: #929299;
        }

        .field input:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 4px rgba(0,113,227,.13);
        }

        .password-input {
            padding-right: 90px !important;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 16px;
            transform: translateY(-50%);
            padding: 6px 0;
            border: 0;
            background: transparent;
            color: var(--blue);
            font: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .submit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 13px;
            width: 100%;
            min-height: 63px;
            margin-top: 26px;
            border: 0;
            border-radius: 12px;
            background: var(--blue);
            color: #fff;
            font: inherit;
            font-size: 18px;
            font-weight: 650;
            cursor: pointer;
            box-shadow: 0 5px 12px rgba(0,113,227,.15);
            transition: background .18s, transform .18s;
        }

        .submit:hover {
            background: var(--blue-hover);
        }

        .submit:active {
            transform: scale(.99);
        }

        .submit:disabled {
            opacity: .65;
            cursor: wait;
        }

        .arrow {
            font-size: 22px;
            font-weight: 400;
        }

        .security {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-top: 22px;
            padding: 17px;
            border: 1px solid #e1eee5;
            border-radius: 12px;
            background: #f5faf6;
        }

        .security-icon {
            display: grid;
            flex: 0 0 42px;
            width: 42px;
            height: 42px;
            place-items: center;
            border-radius: 11px;
            background: #e5f3e9;
            color: #248348;
            font-size: 20px;
        }

        .security strong {
            display: block;
            margin-bottom: 4px;
            color: #245b39;
            font-size: 15px;
        }

        .security p {
            margin: 0;
            color: #607568;
            font-size: 13px;
            line-height: 1.55;
        }

        .message {
            display: none;
            margin-top: 17px;
            padding: 13px 15px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.55;
        }

        .message.error {
            display: block;
            color: #b42318;
            background: #fff1f0;
        }

        .message.success {
            display: block;
            color: #176b3a;
            background: #effaf2;
        }

        .success-panel {
            display: none;
            padding: 22px;
            border: 1px solid #dcefe2;
            border-radius: 13px;
            background: #f5faf6;
        }

        .success-panel h2 {
            margin: 0 0 8px;
            font-size: 23px;
        }

        .success-panel p {
            color: var(--muted);
            line-height: 1.6;
        }

        .logout {
            padding: 11px 17px;
            border: 1px solid var(--line);
            border-radius: 9px;
            background: #fff;
            color: var(--text);
            font: inherit;
            cursor: pointer;
        }

        .footer {
            margin-top: 28px;
            color: #86868b;
            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 900px) {
            .page {
                grid-template-columns: 46% 54%;
            }

            .login-side {
                padding: 35px 25px;
            }

            .login-card {
                padding: 28px;
            }

            .brand {
                font-size: 31px;
                margin-bottom: 32px;
            }

            .heading p {
                font-size: 15px;
            }
        }

        @media (max-width: 680px) {
            .page {
                display: flex;
                flex-direction: column;
            }

            .visual {
                min-height: 260px;
                height: 260px;
            }

            .visual-copy {
                left: 25px;
                bottom: 25px;
            }

            .visual-kicker {
                margin-bottom: 12px;
                font-size: 10px;
            }

            .visual-copy h2 {
                max-width: 340px;
                font-size: 34px;
                letter-spacing: -1.4px;
            }

            .visual-copy p {
                display: none;
            }

            .login-side {
                min-height: auto;
                padding: 35px 20px 45px;
            }

            .login-content {
                max-width: 480px;
            }

            .brand {
                margin-bottom: 27px;
            }

            .login-card {
                padding: 25px 21px;
                border-radius: 15px;
            }

            .heading h1 {
                font-size: 30px;
            }

            .heading p {
                font-size: 15px;
            }

            .field input {
                height: 55px;
                font-size: 15px;
            }

            .submit {
                min-height: 56px;
                font-size: 16px;
            }
        }
    </style>
</head>

<body>
<main class="page">

    <section class="visual">
        <img src="/assets/lab-login.jpg"
             alt="Petugas bekerja di laboratorium">

        <div class="visual-copy">
            <div class="visual-kicker">LabStock / Laboratory System</div>
            <h2>Kelola inventaris.</h2>
            <p>
                Pengelolaan laboratorium yang lebih teratur,
                efisien, dan terintegrasi.
            </p>
        </div>
    </section>

    <section class="login-side">
        <div class="login-content">

            <div class="brand">LabStock<span>.</span></div>

            <div class="login-card">
                <div class="heading">
                    <h1>Masuk ke LabStock</h1>
                    <p>
                        Selamat datang kembali. Silakan masuk
                        untuk melanjutkan.
                    </p>
                </div>

                <form id="loginForm">
                    <div class="field">
                        <label for="identifier">Username atau email</label>
                        <input
                            id="identifier"
                            name="identifier"
                            type="text"
                            placeholder="Masukkan username atau email"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <div class="input-wrap">
                            <input
                                class="password-input"
                                id="password"
                                name="password"
                                type="password"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >
                            <button
                                class="password-toggle"
                                id="togglePassword"
                                type="button"
                            >Lihat</button>
                        </div>
                    </div>

                    <button class="submit" id="submitButton" type="submit">
                        <span>Masuk ke akun</span>
                        <span class="arrow">&#8594;</span>
                    </button>
                </form>

                <div id="message" class="message" role="status"></div>

                <div class="security">
                    <div class="security-icon" aria-hidden="true">&#10003;</div>
                    <div>
                        <strong>Akses terlindungi</strong>
                        <p>
                            Gunakan akun administrator untuk mengakses
                            inventaris laboratorium.
                        </p>
                    </div>
                </div>

                <div id="successPanel" class="success-panel">
                    <h2>Login berhasil</h2>
                    <p id="adminIdentity"></p>
                    <button class="logout" id="logoutButton" type="button">
                        Keluar
                    </button>
                </div>
            </div>

            <div class="footer">
                &copy; 2026 LabStock. All rights reserved.
            </div>
        </div>
    </section>
</main>

<script>
(() => {
    const form = document.getElementById('loginForm');
    const button = document.getElementById('submitButton');
    const message = document.getElementById('message');
    const successPanel = document.getElementById('successPanel');
    const identity = document.getElementById('adminIdentity');
    const password = document.getElementById('password');
    const tokenKey = 'labstock_admin_token';

    function showMessage(text, type) {
        message.textContent = text;
        message.className = 'message ' + type;
    }

    function showAuthenticated(user) {
        window.location.replace('/admin/dashboard');
    }

    async function verifySession() {
        const token = sessionStorage.getItem(tokenKey);
        if (!token) return;

        try {
            const response = await fetch('/api/v1/auth/me', {
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (
                response.ok &&
                result.success &&
                result.data.role === 'admin'
            ) {
                showAuthenticated(result.data);
            } else {
                sessionStorage.removeItem(tokenKey);
            }
        } catch (_) {
            showMessage(
                'Sesi belum dapat diverifikasi. Periksa koneksi backend.',
                'error'
            );
        }
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        button.disabled = true;
        button.querySelector('span:first-child').textContent = 'Memproses...';
        message.className = 'message';

        try {
            const response = await fetch('/api/v1/auth/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    identifier: document.getElementById('identifier').value.trim(),
                    password: password.value,
                    token_name: 'LabStock Admin Panel'
                })
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Login gagal.');
            }

            sessionStorage.setItem(tokenKey, result.data.token);

            const verifyResponse = await fetch('/api/v1/auth/me', {
                headers: {
                    'Authorization': 'Bearer ' + result.data.token,
                    'Accept': 'application/json'
                }
            });

            const verified = await verifyResponse.json();

            if (
                !verifyResponse.ok ||
                !verified.success ||
                verified.data.role !== 'admin'
            ) {
                sessionStorage.removeItem(tokenKey);
                throw new Error('Akun tidak memiliki akses administrator.');
            }

            showAuthenticated(verified.data);

        } catch (error) {
            showMessage(
                error.message || 'Terjadi kesalahan saat login.',
                'error'
            );
        } finally {
            button.disabled = false;
            button.querySelector('span:first-child').textContent = 'Masuk ke akun';
        }
    });

    document.getElementById('togglePassword').addEventListener('click', (event) => {
        const visible = password.type === 'text';
        password.type = visible ? 'password' : 'text';
        event.currentTarget.textContent = visible ? 'Lihat' : 'Sembunyikan';
    });

    document.getElementById('logoutButton').addEventListener('click', async () => {
        const token = sessionStorage.getItem(tokenKey);

        try {
            if (token) {
                await fetch('/api/v1/auth/logout', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token
                    }
                });
            }
        } finally {
            sessionStorage.removeItem(tokenKey);
            window.location.reload();
        }
    });

    verifySession();
})();
</script>
</body>
</html>