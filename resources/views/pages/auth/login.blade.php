<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ConstructPro Sign In</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            --bg: #eef2f7;
            --panel: #ffffff;
            --panel-soft: #f8fafc;
            --ink: #16233a;
            --muted: #6b7280;
            --line: #d7dee8;
            --brand: #f97316;
            --brand-deep: #c2410c;
            --night-1: #0f172a;
            --night-2: #19243b;
            --error-bg: #fff1f2;
            --error-text: #be123c;
            font-family: 'Manrope', sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 0;
            background:
                radial-gradient(circle at top left, rgba(249, 115, 22, 0.14), transparent 28%),
                radial-gradient(circle at bottom right, rgba(59, 130, 246, 0.12), transparent 30%),
                linear-gradient(180deg, #f8fafc 0%, #edf2f7 100%);
            color: var(--ink);
            overflow: hidden;
        }

        .login-frame {
            position: relative;
            width: 100%;
            min-height: 100vh;
            margin: 0;
            border-radius: 0;
            border: 0;
            background: rgba(255, 255, 255, 0.72);
            box-shadow: none;
            overflow: hidden;
        }

        .login-shell {
            display: grid;
            grid-template-columns: minmax(0, 1.45fr) minmax(440px, 0.95fr);
            min-height: 100vh;
        }

        .login-brand-panel {
            position: relative;
            overflow: hidden;
            padding: 34px 34px 24px;
            background:
                linear-gradient(180deg, rgba(15, 23, 42, 0.18), rgba(15, 23, 42, 0.5)),
                radial-gradient(circle at top right, rgba(249, 115, 22, 0.16), transparent 24%),
                linear-gradient(180deg, var(--night-2) 0%, var(--night-1) 100%);
            color: #ffffff;
            min-height: 100vh;
        }

        .login-brand-panel::after {
            content: '';
            position: absolute;
            top: -120px;
            right: -80px;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.22), transparent 68%);
            filter: blur(10px);
            pointer-events: none;
        }

        .login-brand-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                linear-gradient(90deg, rgba(255, 255, 255, 0.035) 1px, transparent 1px),
                linear-gradient(rgba(255, 255, 255, 0.035) 1px, transparent 1px);
            background-size: 30px 30px;
            opacity: 0.35;
            transform: perspective(1200px) rotateX(72deg) translateY(46%);
            transform-origin: center bottom;
            animation: gridDrift 18s linear infinite;
        }

        .login-skyline {
            position: absolute;
            inset: 82px 24px 110px 24px;
            opacity: 0.28;
            animation: skylineFloat 7s ease-in-out infinite;
        }

        .login-brand-content {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 100%;
        }

        .login-brand-top {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .login-brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #fb923c, #f97316);
            box-shadow: 0 14px 24px rgba(249, 115, 22, 0.32);
        }

        .login-brand-icon svg {
            width: 22px;
            height: 22px;
        }

        .login-brand-copy {
            max-width: 620px;
            padding-top: 104px;
        }

        .login-brand-tag {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            padding: 9px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(248, 250, 252, 0.92);
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            backdrop-filter: blur(10px);
        }

        .login-brand-tag::before {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #fb923c;
            box-shadow: 0 0 0 6px rgba(251, 146, 60, 0.16);
        }

        .login-brand-copy h1 {
            margin: 0;
            font-size: clamp(2.15rem, 4.4vw, 3.6rem);
            line-height: 1.08;
            letter-spacing: -0.06em;
        }

        .login-brand-copy h1 span {
            color: #fb923c;
        }

        .login-brand-copy p {
            max-width: 560px;
            margin: 14px 0 0;
            color: rgba(226, 232, 240, 0.88);
            font-size: 0.96rem;
            line-height: 1.7;
        }

        .login-brand-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
        }

        .login-brand-stat {
            padding: 8px 0;
            border-radius: 16px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.03), rgba(255, 255, 255, 0.01));
        }

        .login-brand-stat strong {
            display: block;
            font-size: 1.55rem;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .login-brand-stat span {
            display: block;
            margin-top: 6px;
            color: rgba(226, 232, 240, 0.74);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .login-form-panel {
            position: relative;
            display: flex;
            align-items: stretch;
            justify-content: stretch;
            padding: 28px 24px;
            background: linear-gradient(180deg, #fdfefe 0%, #f6f8fb 100%);
            min-height: 100vh;
            overflow: hidden;
        }

        .login-form-panel::before,
        .login-form-panel::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(10px);
            pointer-events: none;
        }

        .login-form-panel::before {
            top: 80px;
            right: 60px;
            width: 180px;
            height: 180px;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.14), transparent 72%);
        }

        .login-form-panel::after {
            bottom: 70px;
            left: 40px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.1), transparent 72%);
        }

        .login-card {
            width: 100%;
            max-height: none;
            padding: 32px 36px 24px;
            border: 0;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
            backdrop-filter: none;
            position: relative;
            z-index: 1;
        }

        .login-card::before {
            content: none;
        }

        .login-card h2 {
            margin: 0;
            color: var(--ink);
            font-size: 2.55rem;
            font-weight: 700;
            letter-spacing: -0.05em;
        }

        .login-card > p {
            margin: 10px 0 22px;
            color: var(--muted);
            line-height: 1.6;
        }

        .login-top-meta {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            padding: 8px 12px;
            border-radius: 999px;
            background: #fff7ed;
            color: var(--brand-deep);
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .login-top-meta::before {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: var(--brand);
        }

        .alert {
            margin-bottom: 16px;
            padding: 13px 14px;
            border-radius: 14px;
            background: var(--error-bg);
            border: 1px solid #fecdd3;
            color: var(--error-text);
            font-size: 0.9rem;
            font-weight: 700;
        }

        form {
            display: grid;
            gap: 14px;
        }

        .field {
            display: grid;
            gap: 8px;
        }

        .field-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        label {
            color: #4b5563;
            font-size: 0.92rem;
            font-weight: 700;
        }

        .field-link {
            color: var(--brand-deep);
            font-size: 0.86rem;
            font-weight: 700;
            text-decoration: none;
        }

        .input-shell {
            position: relative;
        }

        .input-shell::after {
            content: '';
            position: absolute;
            inset: auto 12px 0 12px;
            height: 2px;
            border-radius: 999px;
            background: linear-gradient(90deg, #fb923c, #f59e0b);
            transform: scaleX(0);
            transform-origin: left center;
            transition: transform 0.22s ease;
        }

        .input-shell svg {
            position: absolute;
            top: 50%;
            left: 14px;
            width: 18px;
            height: 18px;
            color: #94a3b8;
            transform: translateY(-50%);
            pointer-events: none;
            transition: color 0.2s ease;
        }

        input {
            width: 100%;
            height: 46px;
            padding: 0 46px 0 44px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: #ffffff;
            color: var(--ink);
            font: inherit;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }

        input::placeholder {
            color: #9ca3af;
        }

        input:focus {
            outline: none;
            border-color: #fdba74;
            box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.12);
            transform: translateY(-1px);
        }

        .input-shell:focus-within svg {
            color: var(--brand);
        }

        .input-shell:focus-within::after {
            transform: scaleX(1);
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 10px;
            width: 34px;
            height: 34px;
            border: 0;
            border-radius: 10px;
            background: transparent;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transform: translateY(-50%);
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .password-toggle:hover {
            background: #f1f5f9;
            color: var(--ink);
        }

        .password-toggle svg {
            position: static;
            transform: none;
            width: 18px;
            height: 18px;
            pointer-events: auto;
        }

        .row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-top: -2px;
        }

        .check {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #6b7280;
            font-size: 0.92rem;
            font-weight: 500;
        }

        .check input {
            width: 16px;
            height: 16px;
            padding: 0;
            accent-color: var(--brand);
        }

        .submit-button {
            height: 48px;
            border: 0;
            border-radius: 12px;
            background: linear-gradient(135deg, #020617, #111827);
            color: #ffffff;
            font: inherit;
            font-size: 0.96rem;
            font-weight: 800;
            letter-spacing: -0.01em;
            cursor: pointer;
            box-shadow: 0 18px 34px rgba(15, 23, 42, 0.16);
            transition: transform 0.22s ease, box-shadow 0.22s ease, background 0.22s ease;
        }

        .submit-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 24px 40px rgba(15, 23, 42, 0.22);
            background: #111827;
        }

        .submit-button span {
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 14px;
            color: #6b7280;
            font-size: 0.92rem;
            margin: 12px 0 2px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #dbe3ee;
        }

        .social-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .social-button {
            height: 42px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: #ffffff;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .social-button:hover {
            transform: translateY(-1px);
            border-color: #c7d2fe;
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.06);
        }

        .social-dot {
            width: 18px;
            height: 18px;
            border-radius: 6px;
            background: linear-gradient(135deg, #3b82f6, #f97316);
            box-shadow: inset 0 0 0 3px #ffffff;
        }

        .helper {
            margin-top: 12px;
            text-align: center;
            color: #6b7280;
            font-size: 0.92rem;
        }

        .helper a,
        .footer-links a {
            color: var(--brand-deep);
            text-decoration: none;
            font-weight: 700;
        }

        .footer-links {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 22px;
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid rgba(215, 222, 232, 0.72);
            color: #64748b;
            font-size: 0.82rem;
            flex-wrap: wrap;
        }

        @keyframes gridDrift {
            0% { transform: perspective(1200px) rotateX(72deg) translateY(46%) translateX(0); }
            50% { transform: perspective(1200px) rotateX(72deg) translateY(45%) translateX(-10px); }
            100% { transform: perspective(1200px) rotateX(72deg) translateY(46%) translateX(0); }
        }

        @keyframes skylineFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        @media (max-width: 1160px) {
            .login-shell {
                grid-template-columns: 1fr;
            }

            .login-brand-panel {
                min-height: 44vh;
            }

            .login-brand-copy {
                padding-top: 82px;
            }

            .login-form-panel {
                min-height: 56vh;
            }
        }

        @media (max-width: 720px) {
            .login-frame {
                min-height: 100vh;
                border: 0;
                border-radius: 0;
            }

            .login-shell {
                min-height: 100vh;
            }

            .login-brand-panel,
            .login-form-panel {
                padding: 22px 18px;
            }

            .login-brand-copy {
                padding-top: 54px;
            }

            .login-card {
                width: 100%;
                padding: 20px 6px 18px;
            }

            .login-brand-stats,
            .social-row {
                grid-template-columns: 1fr;
            }

            .row {
                flex-direction: column;
                align-items: flex-start;
            }

            .footer-links {
                gap: 14px;
            }

        }
    </style>
</head>
<body>
    <main class="login-frame">
        <section class="login-shell">
            <div class="login-brand-panel">
                <svg class="login-skyline" viewBox="0 0 920 760" fill="none" aria-hidden="true">
                    <path d="M26 660V266l116-38v432" stroke="rgba(255,255,255,0.14)" stroke-width="2"/>
                    <path d="M150 660V168l98-36 94 32v496" stroke="rgba(255,255,255,0.14)" stroke-width="2"/>
                    <path d="M250 660V116l126-40 124 42v542" stroke="rgba(255,255,255,0.16)" stroke-width="2"/>
                    <path d="M390 660V182l98-30 72 26v482" stroke="rgba(255,255,255,0.14)" stroke-width="2"/>
                    <path d="M502 660V212l88-28 84 28v448" stroke="rgba(255,255,255,0.13)" stroke-width="2"/>
                    <path d="M610 660V286l70-22 62 22v374" stroke="rgba(255,255,255,0.1)" stroke-width="2"/>
                    <path d="M720 660V462l86-20v218" stroke="rgba(255,255,255,0.08)" stroke-width="2"/>
                    <path d="M50 660h810" stroke="rgba(255,255,255,0.12)" stroke-width="2"/>
                    <path d="M26 610h116M150 590h192M250 544h250M390 500h170M502 454h172M610 530h132" stroke="rgba(255,255,255,0.07)" stroke-width="2"/>
                    @for ($x = 44; $x <= 786; $x += 26)
                        <path d="M{{ $x }} 660V260" stroke="rgba(255,255,255,0.05)" stroke-width="1"/>
                    @endfor
                    @for ($y = 180; $y <= 632; $y += 28)
                        <path d="M28 {{ $y }}h788" stroke="rgba(255,255,255,0.04)" stroke-width="1"/>
                    @endfor
                </svg>

                <div class="login-brand-content">
                    <div class="login-brand-top">
                        <span class="login-brand-icon">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M6 17.5V8.7A2.7 2.7 0 0 1 8.7 6h6.6A2.7 2.7 0 0 1 18 8.7v8.8" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                <path d="M3.5 17.5h17M9 11h.01M15 11h.01M9 14.5h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span>ConstructPro</span>
                    </div>

                    <div>
                        <div class="login-brand-copy">
                            <span class="login-brand-tag">Digital Construction Workspace</span>
                            <h1>Building the future with <span>absolute precision.</span></h1>
                            <p>Manage your construction enterprise with a sharper digital workspace for site engineers, project leads, and operations teams.</p>
                        </div>

                        <div class="login-brand-stats">
                            <div class="login-brand-stat">
                                <strong>2.4k+</strong>
                                <span>Active Projects</span>
                            </div>
                            <div class="login-brand-stat">
                                <strong>99.9%</strong>
                                <span>Uptime Reliability</span>
                            </div>
                            <div class="login-brand-stat">
                                <strong>15+</strong>
                                <span>Global Regions</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="login-form-panel">
                <div class="login-card">
                    <span class="login-top-meta">Secure Dashboard Access</span>
                    <h2>Sign In</h2>
                    <p>Enter your credentials to access your dashboard.</p>

                    @if ($errors->any())
                        <div class="alert">{{ $errors->first() }}</div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}">
                        @csrf

                        <div class="field">
                            <label for="email">Email Address</label>
                            <div class="input-shell">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M4 7h16v10H4V7Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                    <path d="m5 8 7 5 7-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <input id="email" type="email" name="email" placeholder="name@company.com" value="{{ old('email') }}" required>
                            </div>
                        </div>

                        <div class="field">
                            <div class="field-head">
                                <label for="password">Password</label>
                                <a href="{{ route('signup') }}" class="field-link">Forgot password?</a>
                            </div>
                            <div class="input-shell">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="5" y="10" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.8"/>
                                    <path d="M8 10V8a4 4 0 0 1 8 0v2" stroke="currentColor" stroke-width="1.8"/>
                                </svg>
                                <input id="password" type="password" name="password" placeholder="Enter your password" required>
                                <button type="button" class="password-toggle" id="passwordToggle" aria-label="Show password">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z" stroke="currentColor" stroke-width="1.8"/>
                                        <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="row">
                            <label class="check" for="remember">
                                <input id="remember" type="checkbox" name="remember">
                                <span>Remember me</span>
                            </label>
                        </div>

                        <button type="submit" class="submit-button">
                            <span>
                                Sign In to ConstructPro
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M5 12h14M13 5l7 7-7 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </button>
                    </form>



                    <div class="helper">
                        Don't have an account?
                        <a href="{{ route('signup') }}">Signup</a>
                    </div>

                    <div class="footer-links">
                        <a href="{{ route('signup') }}">Privacy Policy</a>
                        <a href="{{ route('signup') }}">Terms of Service</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        (() => {
            const toggle = document.getElementById('passwordToggle');
            const input = document.getElementById('password');

            if (!toggle || !input) {
                return;
            }

            toggle.addEventListener('click', () => {
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                toggle.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
            });
        })();
    </script>
</body>
</html>
