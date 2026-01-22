<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daxil ol - Digital Ecology</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif !important;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(to bottom right, #f8fafc, #eff6ff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            position: relative;
            overflow: hidden;
        }

        .header-logos {
            position: absolute;
            top: 2rem;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 2rem;
            z-index: 20;
        }

        .header-logos img {
            height: 5.5rem;
        }

        .divider {
            width: 1px;
            height: 4rem;
            background-color: #d1d5db;
        }

        .decorative {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
        }

        .dec1 {
            left: 8rem;
            top: 33%;
            width: 12rem;
            height: 12rem;
            background-color: #34d399;
            opacity: 0.2;
        }

        .dec2 {
            left: 8rem;
            bottom: 8rem;
            width: 16rem;
            height: 16rem;
            background-color: #a78bfa;
            opacity: 0.2;
        }

        .dec3 {
            right: 8rem;
            top: 50%;
            width: 16rem;
            height: 16rem;
            background-color: #2563eb;
            opacity: 0.2;
        }

        .dec4 {
            right: 8rem;
            bottom: 8rem;
            width: 8rem;
            height: 8rem;
            background-color: #60a5fa;
            opacity: 0.3;
            filter: blur(60px);
        }

        .login-card {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            padding: 2.5rem;
            width: 100%;
            max-width: 28rem;
            position: relative;
            z-index: 10;
            border: 1px solid rgba(209, 213, 219, 0.5);
            backdrop-filter: blur(10px);
        }

        .logo-container {
            display: flex;
            justify-content: center;
            margin-bottom: 4rem;
        }

        .logo-container img {
            height: 2.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.75rem;
            font-size: 1rem;
            transition: all 0.3s;
            outline: none;
        }

        .form-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .submit-button {
            width: 100%;
            background: linear-gradient(to right, #2563eb, #1d4ed8);
            color: white;
            font-weight: 600;
            padding: 1rem 1.5rem;
            border-radius: 9999px;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            font-size: 1.125rem;
            margin-top: 1rem;
        }

        .submit-button:hover {
            background: linear-gradient(to right, #1d4ed8, #1e40af);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            transform: translateY(-1px);
        }

        .background-svg {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            z-index: 1;
        }

        @media (max-width: 640px) {
            .header-logos img {
                height: 4rem;
            }

            .login-card {
                padding: 2rem;
            }

            .decorative {
                display: none;
            }
        }
    </style>
</head>
<body>

<!-- Header Logos -->
<div class="header-logos">
    <img src="/images/ministry.svg" alt="Digital Ecology">
    <div class="divider"></div>
    <img src="/images/digital-ecology.svg" alt="Ekologiya Nazirliyi">
</div>

<!-- Decorative Elements -->
<div class="decorative dec1"></div>
<div class="decorative dec2"></div>
<div class="decorative dec3"></div>
<div class="decorative dec4"></div>

<!-- Login Card -->
<div class="login-card">
    <!-- MyEco Logo -->
    <div class="logo-container">
        <h1 style="font-size: 2rem; font-weight: 600; color: #2563eb; letter-spacing: -0.025em;">EcoMonitoring</h1>
    </div>

    <!-- Login Form -->
    <form action="/login" method="POST">
        @csrf
        <div class="form-group">
            <label for="fin" class="form-label">FIN</label>
            <input type="text" id="fin" name="fin" class="form-input" placeholder="FIN kodunuzu daxil edin" value="{{ old('fin') }}" required>
            @error('fin')
                <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Şifrə</label>
            <input type="password" id="password" name="password" class="form-input" placeholder="Şifrənizi daxil edin" required>
        </div>

        <button type="submit" class="submit-button">Daxil ol</button>
    </form>
</div>

<div class="background-svg">
    <svg width="1076" height="349" viewBox="0 0 1076 349" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0_207_190)"><path d="M71.6667 175.297H444.333C483.914 175.297 516 207.404 516 247.009C516 286.615 483.914 318.721 444.333 318.721H71.6667C32.0863 318.721 0 286.615 0 247.009C0 207.404 32.0863 175.297 71.6667 175.297Z" fill="url(#paint0_linear_207_190)"></path><mask id="mask0_207_190" maskType="luminance" maskUnits="userSpaceOnUse" x="656" y="31" width="421" height="145"><path d="M656 31.8721H1004.78C1044.36 31.8721 1076.44 63.9788 1076.44 103.584C1076.44 143.19 1044.36 175.297 1004.78 175.297H656V31.8721Z" fill="white"></path></mask><g mask="url(#mask0_207_190)"><path d="M656 31.8721H1004.78C1044.36 31.8721 1076.44 63.9788 1076.44 103.584C1076.44 143.19 1044.36 175.297 1004.78 175.297H656V31.8721Z" fill="url(#paint1_linear_207_190)" fill-opacity="0.32"></path><path id="blue" d="M1003.98 175.297C1043.56 175.297 1075.65 143.19 1075.65 103.584C1075.65 63.9788 1043.56 31.8721 1003.98 31.8721C964.401 31.8721 932.314 63.9788 932.314 103.584C932.314 143.19 964.401 175.297 1003.98 175.297Z" fill="url(#paint2_linear_207_190)"></path><path d="M1003.88 127.126C1017.26 127.126 1028.1 116.278 1028.1 102.895C1028.1 89.5127 1017.26 78.6641 1003.88 78.6641C990.508 78.6641 979.667 89.5127 979.667 102.895C979.667 116.278 990.508 127.126 1003.88 127.126Z" fill="#FCFCFC"></path><path id="inside_blue" fill-rule="evenodd" clip-rule="evenodd" d="M1003.89 86.7997C1009.58 86.7997 1014.21 91.4371 1014.21 97.139C1014.21 100.399 1012.71 103.409 1010.15 105.359L1012.56 117.411C1012.64 117.798 1012.54 118.201 1012.28 118.507C1012.04 118.812 1011.66 118.991 1011.27 118.991H996.494C996.099 118.991 995.722 118.812 995.47 118.507C995.227 118.201 995.119 117.798 995.199 117.411L997.616 105.359C995.055 103.409 993.547 100.399 993.547 97.139C993.549 91.4371 998.183 86.7997 1003.89 86.7997ZM1003.89 132.406C1020.14 132.406 1033.37 119.167 1033.37 102.897C1033.37 86.6236 1020.14 73.3841 1003.89 73.3841C987.62 73.3841 974.391 86.6236 974.391 102.897C974.391 119.167 987.62 132.406 1003.89 132.406Z" fill="white"></path><path fill-rule="evenodd" clip-rule="evenodd" d="M996.108 97.1279C996.108 99.8163 997.471 102.277 999.742 103.714C999.972 103.858 1000.15 104.067 1000.26 104.316C1000.37 104.564 1000.4 104.84 1000.34 105.106L998.046 116.552H1009.73L1007.44 105.106C1007.33 104.562 1007.56 104.011 1008.04 103.714C1010.31 102.277 1011.67 99.8163 1011.67 97.1279C1011.67 92.8355 1008.18 89.3439 1003.9 89.3439C999.598 89.3439 996.108 92.8355 996.108 97.1279Z" fill="#00256B"></path></g><path id="purple" d="M71.6667 318.721C111.247 318.721 143.333 286.615 143.333 247.009C143.333 207.404 111.247 175.297 71.6667 175.297C32.0863 175.297 0 207.404 0 247.009C0 286.615 32.0863 318.721 71.6667 318.721Z" fill="url(#paint3_linear_207_190)"></path><path id="inside_purple" d="M71.6665 276.605C88.0013 276.605 101.243 263.354 101.243 247.009C101.243 230.664 88.0013 217.414 71.6665 217.414C55.3317 217.414 42.0898 230.664 42.0898 247.009C42.0898 263.354 55.3317 276.605 71.6665 276.605Z" fill="#FCFCFC"></path><path d="M82.6564 243.433L80.547 241.322L82.3235 239.545L83.2679 240.49C83.5291 240.751 83.8834 240.898 84.2521 240.898C84.6208 240.898 84.9752 240.751 85.2364 240.49L86.6179 239.107C86.8783 238.847 87.0248 238.492 87.0248 238.123C87.0248 237.753 86.8783 237.4 86.6179 237.138L85.6735 236.193L85.9451 235.922C86.0621 235.804 86.1553 235.665 86.219 235.511C86.2827 235.358 86.3153 235.194 86.3153 235.028C86.3153 234.862 86.2827 234.698 86.219 234.544C86.1553 234.391 86.0621 234.251 85.9451 234.134L83.8763 232.063C83.7584 231.946 83.6191 231.853 83.4662 231.789C83.3125 231.726 83.1485 231.694 82.9828 231.694C82.8164 231.694 82.6524 231.726 82.4995 231.789C82.3458 231.853 82.2064 231.946 82.0894 232.063L67.1715 246.992C64.0899 245.536 60.2695 246.157 57.8097 248.845C55.0162 251.897 55.0367 256.725 57.8549 259.754C60.9765 263.109 66.2248 263.18 69.4369 259.967C71.9007 257.501 72.4334 253.83 71.0269 250.85L77.1978 244.674L79.307 246.784C79.568 247.046 79.9219 247.192 80.2906 247.192C80.66 247.192 81.0136 247.046 81.2748 246.784L82.6564 245.402C82.9175 245.141 83.0641 244.787 83.0641 244.418C83.0641 244.048 82.9175 243.694 82.6564 243.433ZM66.0001 256.528C64.7579 257.77 62.7388 257.77 61.497 256.528C60.2552 255.285 60.2551 253.265 61.497 252.022C62.7388 250.779 64.7578 250.779 66.0001 252.022C67.2422 253.264 67.242 255.285 66.0001 256.528Z" fill="#592866" stroke="#E3E3E3" stroke-width="1.3"></path><path d="M31.8519 0H195.093C212.684 0 226.944 14.2696 226.944 31.8721C226.944 49.4746 212.684 63.7443 195.093 63.7443H31.8519C14.2606 63.7443 1.52588e-05 49.4746 1.52588e-05 31.8721C1.52588e-05 14.2696 14.2606 0 31.8519 0Z" fill="url(#paint4_linear_207_190)" fill-opacity="0.36"></path><mask id="mask1_207_190" maskType="luminance" maskUnits="userSpaceOnUse" x="849" y="285" width="227" height="64"><path d="M1044.09 285.256H880.852C863.261 285.256 849 299.525 849 317.128C849 334.73 863.261 349 880.852 349H1044.09C1061.68 349 1075.94 334.73 1075.94 317.128C1075.94 299.525 1061.68 285.256 1044.09 285.256Z" fill="white"></path></mask><g mask="url(#mask1_207_190)"><path d="M1044.09 285.256H880.852C863.261 285.256 849 299.525 849 317.128C849 334.73 863.261 349 880.852 349H1044.09C1061.68 349 1075.94 334.73 1075.94 317.128C1075.94 299.525 1061.68 285.256 1044.09 285.256Z" fill="url(#paint5_linear_207_190)" fill-opacity="0.36"></path><path d="M1044.09 349C1061.68 349 1075.94 334.73 1075.94 317.128C1075.94 299.525 1061.68 285.256 1044.09 285.256C1026.5 285.256 1012.24 299.525 1012.24 317.128C1012.24 334.73 1026.5 349 1044.09 349Z" fill="#5A9BF8"></path></g><path d="M31.8519 63.7443C49.4431 63.7443 63.7037 49.4746 63.7037 31.8721C63.7037 14.2696 49.4431 0 31.8519 0C14.2606 0 0 14.2696 0 31.8721C0 49.4746 14.2606 63.7443 31.8519 63.7443Z" fill="#36BA98"></path></g><defs><linearGradient id="paint0_linear_207_190" x1="423.63" y1="247.009" x2="0" y2="247.009" gradientUnits="userSpaceOnUse"><stop stop-color="#B560CD" stop-opacity="0"></stop><stop offset="0.516432" stop-color="#B560CD" stop-opacity="0.4"></stop><stop offset="1" stop-color="#B560CD"></stop></linearGradient><linearGradient id="paint1_linear_207_190" x1="1072.4" y1="98.908" x2="656" y2="98.5339" gradientUnits="userSpaceOnUse"><stop stop-color="#3B76F0"></stop><stop offset="0.5" stop-color="#3B76F0"></stop><stop offset="1" stop-color="#3B76F0" stop-opacity="0"></stop></linearGradient><linearGradient id="paint2_linear_207_190" x1="1003.98" y1="31.8721" x2="1003.98" y2="175.297" gradientUnits="userSpaceOnUse"><stop stop-color="#0062F5"></stop><stop offset="1" stop-color="#003D99"></stop></linearGradient><linearGradient id="paint3_linear_207_190" x1="38.6202" y1="184.062" x2="111.995" y2="314.424" gradientUnits="userSpaceOnUse"><stop stop-color="#B560CD"></stop><stop offset="1" stop-color="#9838B2"></stop></linearGradient><linearGradient id="paint4_linear_207_190" x1="199.452" y1="31.8721" x2="57.7315" y2="31.8721" gradientUnits="userSpaceOnUse"><stop stop-color="#2C967B" stop-opacity="0"></stop><stop offset="0.370883" stop-color="#2C967B" stop-opacity="0.6"></stop><stop offset="0.820086" stop-color="#2C967B"></stop></linearGradient><linearGradient id="paint5_linear_207_190" x1="876.492" y1="317.128" x2="1018.21" y2="317.128" gradientUnits="userSpaceOnUse"><stop stop-color="#5A9BF8" stop-opacity="0"></stop><stop offset="0.370883" stop-color="#5A9BF8" stop-opacity="0.6"></stop><stop offset="0.820086" stop-color="#5A9BF8"></stop></linearGradient><clipPath id="clip0_207_190"><rect width="1076" height="349" fill="white"></rect></clipPath></defs></svg>
</div>

</body>
</html>
