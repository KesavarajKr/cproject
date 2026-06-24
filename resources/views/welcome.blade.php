<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Construction Software') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">

        <style>
            :root {
                color-scheme: light;
                --sand-50: #fffaf0;
                --sand-100: #f7ead7;
                --sand-200: #ecd2ad;
                --sand-300: #d8b98f;
                --sand-500: #a77743;
                --sand-700: #6d4726;
                --yellow-300: #ffd95a;
                --yellow-400: #f6c637;
                --yellow-500: #e8b420;
                --ink: #3f2a18;
                --line: rgba(124, 81, 35, 0.18);
                font-family: 'Roboto', sans-serif;
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                min-height: 100vh;
                display: grid;
                place-items: center;
                padding: 24px;
                background: #ffffff;
                color: var(--ink);
            }

            .shell {
                width: min(100%, 460px);
                padding: 32px;
                border-radius: 30px;
                border: 1px solid var(--line);
                background: rgba(255, 250, 240, 0.92);
                box-shadow: 0 28px 60px rgba(109, 71, 38, 0.16);
                backdrop-filter: blur(12px);
            }

            .badge {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 8px 14px;
                border-radius: 999px;
                background: rgba(255, 217, 90, 0.24);
                color: var(--sand-700);
                font-size: 0.84rem;
                font-weight: 700;
                letter-spacing: 0.04em;
                text-transform: uppercase;
            }

            h1 {
                margin: 18px 0 10px;
                font-size: clamp(2rem, 6vw, 2.9rem);
                line-height: 1;
                letter-spacing: -0.05em;
            }

            p {
                margin: 0 0 26px;
                color: rgba(63, 42, 24, 0.78);
                line-height: 1.7;
            }

            form {
                display: grid;
                gap: 16px;
            }

            .field {
                display: grid;
                gap: 8px;
            }

            label {
                font-size: 0.95rem;
                font-weight: 700;
            }

            input {
                width: 100%;
                padding: 15px 16px;
                border: 1px solid rgba(124, 81, 35, 0.16);
                border-radius: 16px;
                background: #fffdf8;
                color: var(--ink);
                font: inherit;
                transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
            }

            input::placeholder {
                color: rgba(109, 71, 38, 0.45);
            }

            input:focus {
                outline: none;
                border-color: var(--yellow-500);
                box-shadow: 0 0 0 4px rgba(246, 198, 55, 0.18);
                transform: translateY(-1px);
            }

            .row {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                font-size: 0.94rem;
            }

            .check {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                font-weight: 600;
            }

            .check input {
                width: 18px;
                height: 18px;
                padding: 0;
                accent-color: var(--yellow-500);
            }

            a {
                color: var(--sand-700);
                text-decoration: none;
                font-weight: 700;
            }

            button {
                margin-top: 6px;
                border: 0;
                border-radius: 18px;
                padding: 16px 20px;
                background: linear-gradient(135deg, var(--yellow-300), var(--yellow-500));
                color: #4d2f08;
                font: inherit;
                font-weight: 800;
                cursor: pointer;
                box-shadow: 0 16px 28px rgba(232, 180, 32, 0.28);
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }

            button:hover {
                transform: translateY(-2px);
                box-shadow: 0 20px 34px rgba(232, 180, 32, 0.34);
            }

            .note {
                margin-top: 18px;
                text-align: center;
                font-size: 0.92rem;
                color: rgba(63, 42, 24, 0.7);
            }

            @media (max-width: 640px) {
                body {
                    padding: 16px;
                }

                .shell {
                    padding: 24px;
                    border-radius: 24px;
                }

                .row {
                    flex-direction: column;
                    align-items: flex-start;
                }
            }
        </style>
    </head>
    <body>
        <section class="shell">
            <span class="badge">Site Access</span>
            <h1>Welcome back</h1>
            <p>Sign in to manage your construction workflow with a simpler, cleaner dashboard entry.</p>

            <form>
                <div class="field">
                    <label for="email">Email Address</label>
                    <input id="email" type="email" name="email" placeholder="Enter your email">
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" placeholder="Enter your password">
                </div>

                <div class="row">
                    <label class="check" for="remember">
                        <input id="remember" type="checkbox" name="remember">
                        <span>Remember me</span>
                    </label>

                    <a href="#">Forgot password?</a>
                </div>

                <button type="submit">Sign In</button>
            </form>

            <div class="note">Minimal form layout in yellow and sandal shades.</div>
        </section>
    </body>
</html>
