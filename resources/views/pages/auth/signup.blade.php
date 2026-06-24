<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Construction Software Sign Up</title>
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
            --yellow-500: #e8b420;
            --ink: #3f2a18;
            --line: rgba(124, 81, 35, 0.18);
            --error-bg: rgba(181, 53, 53, 0.1);
            --error-text: #8f1f1f;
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
            padding: 28px;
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
            margin: 14px 0 8px;
            font-size: clamp(1.7rem, 5vw, 2.35rem);
            line-height: 1.05;
            letter-spacing: -0.05em;
        }

        p {
            margin: 0 0 20px;
            color: rgba(63, 42, 24, 0.78);
            line-height: 1.6;
        }

        .alert {
            margin-bottom: 14px;
            padding: 12px 14px;
            border-radius: 14px;
            background: var(--error-bg);
            color: var(--error-text);
            font-size: 0.9rem;
            font-weight: 600;
        }

        form {
            display: grid;
            gap: 12px;
        }

        .field {
            display: grid;
            gap: 6px;
        }

        label {
            font-size: 0.9rem;
            font-weight: 700;
        }

        input {
            width: 100%;
            padding: 12px 14px;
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

        button {
            margin-top: 4px;
            border: 0;
            border-radius: 18px;
            padding: 13px 18px;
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
            margin-top: 14px;
            text-align: center;
            font-size: 0.88rem;
            color: rgba(63, 42, 24, 0.7);
        }

        a {
            color: var(--sand-700);
            text-decoration: none;
            font-weight: 700;
        }

        @media (max-width: 640px) {
            body {
                padding: 16px;
            }

            .shell {
                padding: 22px;
                border-radius: 24px;
            }
        }

    </style>
</head>
<body>
    <section class="shell">
        <span class="badge">Create Account</span>
        <h1>Sign Up</h1>
        <p>Please fill all mandatory details to create your account.</p>

        @if ($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('signup.store') }}">
            @csrf
            <div class="field">
                <label for="name">Full Name</label>
                <input id="name" type="text" name="name" placeholder="Enter your full name" value="{{ old('name') }}" required>
            </div>

            <div class="field">
                <label for="email">Email Address</label>
                <input id="email" type="email" name="email" placeholder="Enter your email" value="{{ old('email') }}" required>
            </div>

            <div class="field">
                <label for="mobile_number">Mobile Number</label>
                <input id="mobile_number" type="tel" name="mobile_number" placeholder="Enter your mobile number" value="{{ old('mobile_number') }}" required>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" placeholder="Create your password" required>
            </div>

            <button type="submit">Create Account</button>
        </form>

        <div class="note">
            Already have an account?
            <a href="{{ route('login') }}">Login here</a>
        </div>
    </section>
</body>
</html>
