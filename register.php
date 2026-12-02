<?php
    // Conneting to DB
    $conn =  mysqli_connect("localhost","root","","CRUD_DB");
    if(!$conn){
        echo "Error";
    }
    // Getting Date for Form
    $name = $_POST["name"];    
    $email = $_POST["email"];    
    $password = $_POST["password"];    
    $phone = $_POST["phone"];    
    $country = $_POST["country"];    
    $terms = $_POST["terms"];    
    // Writing SQL Qurrey
    $qurrey = "INSERT INTO `users`(`name`, `email`, `password`, `phone`, `country`, `terms`) VALUES ('$name','$email','$password','$phone','$country','$terms')";
    // Running Qurry in the DB
    $run = mysqli_query($conn,$qurrey);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register · UserHub</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(145deg, #f0f4ff 0%, #e8eeff 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1.5rem 1rem;
        }

        .app-wrapper {
            max-width: 1200px;
            width: 100%;
        }

        .navbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            background: white;
            border-radius: 2.5rem;
            padding: 0.65rem 2rem;
            margin-bottom: 2.5rem;
            box-shadow: 0 8px 24px rgba(0, 30, 80, 0.08);
        }

        .nav-brand {
            font-weight: 600;
            font-size: 1.25rem;
            background: linear-gradient(135deg, #1e4bd2, #3a7bd5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
            list-style: none;
        }

        .nav-links a {
            display: inline-block;
            padding: 0.6rem 1.2rem;
            border-radius: 2rem;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            color: #1f2a4a;
            transition: background 0.2s, color 0.2s;
        }

        .nav-links a:hover {
            background: #eef2fc;
            color: #0b1e4a;
        }

        .nav-links a.active {
            background: linear-gradient(135deg, #1e4bd2, #3a7bd5);
            color: white;
            box-shadow: 0 4px 10px rgba(30, 75, 210, 0.3);
        }

        .card {
            background: white;
            border-radius: 2rem;
            padding: 2.5rem 2.2rem;
            box-shadow: 0 20px 40px -12px rgba(0, 20, 60, 0.15);
            width: 100%;
            max-width: 620px;
            margin: 0 auto;
        }

        .card h2 {
            font-size: 1.9rem;
            font-weight: 600;
            margin-bottom: 0.4rem;
            color: #0b1e4a;
        }

        .card .subhead {
            color: #5a6a85;
            margin-bottom: 2rem;
            font-size: 0.95rem;
            border-left: 4px solid #3a7bd5;
            padding-left: 1rem;
        }

        .form-group {
            margin-bottom: 1.4rem;
        }

        label {
            display: block;
            font-weight: 500;
            font-size: 0.9rem;
            margin-bottom: 0.45rem;
            color: #1a2b4e;
        }

        input,
        select {
            width: 100%;
            padding: 0.85rem 1.2rem;
            border: 1.5px solid #dce3f0;
            border-radius: 1.2rem;
            font-size: 1rem;
            background: #fafcff;
            transition: border 0.2s, box-shadow 0.2s;
            outline: none;
            color: #0b1e4a;
        }

        input:focus,
        select:focus {
            border-color: #3a7bd5;
            box-shadow: 0 0 0 4px rgba(58, 123, 213, 0.15);
            background: white;
        }

        input::placeholder {
            color: #9aabca;
        }

        .checkbox-row {
            display: flex;
            align-items: flex-start;
            gap: 0.8rem;
            margin: 1.8rem 0;
        }

        .checkbox-row input[type="checkbox"] {
            width: 1.3rem;
            height: 1.3rem;
            margin-top: 0.2rem;
            accent-color: #1e4bd2;
            cursor: pointer;
            flex-shrink: 0;
        }

        .checkbox-row label {
            margin-bottom: 0;
            font-weight: 400;
            font-size: 0.95rem;
            color: #2c3e66;
        }

        .checkbox-row label a {
            color: #1e4bd2;
            text-decoration: none;
            font-weight: 500;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.9rem 2rem;
            border: none;
            border-radius: 2.5rem;
            font-weight: 600;
            font-size: 1rem;
            background: linear-gradient(135deg, #1e4bd2, #3a7bd5);
            color: white;
            cursor: pointer;
            text-decoration: none;
            width: 100%;
            box-shadow: 0 8px 16px -6px rgba(30, 75, 210, 0.4);
            transition: transform 0.15s, box-shadow 0.2s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -8px rgba(30, 75, 210, 0.5);
        }

        .message {
            padding: 1rem 1.4rem;
            border-radius: 1.2rem;
            margin-bottom: 1.8rem;
            font-size: 0.95rem;
            font-weight: 500;
            border-left: 5px solid;
        }

        .message.success {
            background: #e6f7ec;
            color: #0d6832;
            border-left-color: #1e8e4b;
        }

        .message.error {
            background: #ffeaea;
            color: #a12323;
            border-left-color: #d13a3a;
        }

        @media (max-width: 640px) {
            body {
                padding: 1rem 0.8rem;
            }

            .navbar {
                flex-direction: column;
                gap: 0.8rem;
                padding: 1rem 1.2rem;
            }

            .nav-links {
                justify-content: center;
            }

            .nav-links a {
                padding: 0.5rem 0.9rem;
                font-size: 0.85rem;
            }

            .card {
                padding: 1.8rem 1.3rem;
            }

            .card h2 {
                font-size: 1.6rem;
            }
        }
    </style>
</head>
<body>
    <div class="app-wrapper">
        <nav class="navbar">
            <span class="nav-brand">✦ UserHub</span>
            <ul class="nav-links">
                <li><a href="#" class="active">Register</a></li>
                <li><a href="#">Login</a></li>
                <li><a href="#">My Account</a></li>
                <li><a href="admin.php">Admin Area</a></li>
                <li><a href="#">Logout</a></li>
            </ul>
        </nav>

        <div class="card">
            <h2>Create account</h2>
            <p class="subhead">Join us — it’s quick and secure.</p>

            <!-- PHP message placeholder: echo <div class="message success">...</div> -->
            <!-- PHP message placeholder: echo <div class="message error">...</div> -->

            <form method="POST" action="register.php">
                <div class="form-group">
                    <label for="reg-name">Full Name</label>
                    <input type="text" id="reg-name" name="name" placeholder="John Doe">
                </div>
                <div class="form-group">
                    <label for="reg-email">Email address</label>
                    <input type="email" id="reg-email" name="email" placeholder="john@example.com">
                </div>
                <div class="form-group">
                    <label for="reg-password">Password</label>
                    <input type="password" id="reg-password" name="password" placeholder="••••••••">
                </div>
                <div class="form-group">
                    <label for="reg-phone">Phone number</label>
                    <input type="tel" id="reg-phone" name="phone" placeholder="+1 555 123 4567">
                </div>
                <div class="form-group">
                    <label for="reg-country">Country</label>
                    <select id="reg-country" name="country">
                        <option value="">— Select your country —</option>
                        <option value="US">United States</option>
                        <option value="CA">Canada</option>
                        <option value="GB">United Kingdom</option>
                        <option value="AU">Australia</option>
                        <option value="DE">Germany</option>
                        <option value="FR">France</option>
                        <option value="IT">Italy</option>
                        <option value="ES">Spain</option>
                        <option value="NL">Netherlands</option>
                        <option value="SE">Sweden</option>
                        <option value="NO">Norway</option>
                        <option value="DK">Denmark</option>
                        <option value="FI">Finland</option>
                        <option value="CH">Switzerland</option>
                        <option value="AT">Austria</option>
                        <option value="BE">Belgium</option>
                        <option value="IE">Ireland</option>
                        <option value="PT">Portugal</option>
                        <option value="PL">Poland</option>
                        <option value="CZ">Czech Republic</option>
                        <option value="GR">Greece</option>
                        <option value="TR">Turkey</option>
                        <option value="JP">Japan</option>
                        <option value="KR">South Korea</option>
                        <option value="CN">China</option>
                        <option value="IN">India</option>
                        <option value="BR">Brazil</option>
                        <option value="MX">Mexico</option>
                        <option value="AR">Argentina</option>
                        <option value="ZA">South Africa</option>
                        <option value="NG">Nigeria</option>
                        <option value="EG">Egypt</option>
                        <option value="SA">Saudi Arabia</option>
                        <option value="AE">United Arab Emirates</option>
                        <option value="SG">Singapore</option>
                        <option value="MY">Malaysia</option>
                        <option value="NZ">New Zealand</option>
                        <option value="RU">Russia</option>
                        <option value="UA">Ukraine</option>
                        <option value="RO">Romania</option>
                        <option value="HU">Hungary</option>
                        <option value="IL">Israel</option>
                    </select>
                </div>
                <div class="checkbox-row">
                    <input type="checkbox" id="reg-terms" name="terms" value="1">
                    <label for="reg-terms">I agree to the <a href="#">Terms &amp; Conditions</a></label>
                </div>
                <button type="submit" class="btn">Register</button>
            </form>

            <p style="margin-top:1.6rem; text-align:center; color:#5a6a85; font-size:0.95rem;">
                Already have an account? <a href="login.php" style="color:#1e4bd2; font-weight:600; text-decoration:none;">Log in</a>
            </p>
        </div>
    </div>
</body>

</html>