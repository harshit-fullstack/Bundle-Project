<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Infographic</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .bundle-container{
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #f0f8ff 0%, #e6f7ff 50%, #fff5f5 100%);
            /* background-image:
                radial-gradient(circle at 25% 25%, rgba(0,255,136,0.1) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(255,102,0,0.1) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(0,102,204,0.1) 0%, transparent 50%),
                linear-gradient(rgba(255,255,255,0.3) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.3) 1px, transparent 1px);
            background-size: 200px 200px, 200px 200px, 200px 200px, 60px 60px, 60px 60px; */
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
            position: relative;
        }

        .bundle-container {
            display: grid;
            grid-template-columns: repeat(3, 320px);
            gap: 40px;
            position: relative;
        }

        .bundle-card {
            background: linear-gradient(145deg, #ffffff 0%, #dfdede 100%);
            border-radius: 20px;
            box-shadow:
                0 8px 20px rgba(0, 0, 0, 0.08),
                0 4px 8px rgba(0, 0, 0, 0.04),
                inset 0 1px 0 rgba(255, 255, 255, 0.8);
            overflow: visible;
            position: relative;
            height: 450px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            transform: translateY(0);
        }

        .bundle-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow:
                0 20px 40px rgba(0, 0, 0, 0.15),
                0 10px 20px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.9),
                0 0 20px rgba(27, 27, 27, 0.4);
            animation: bundle-pulse 2s infinite;
        }

        @keyframes bundle-pulse {
            0% {
                box-shadow:
                    0 20px 40px rgba(0, 0, 0, 0.15),
                    0 10px 20px rgba(0, 0, 0, 0.1),
                    inset 0 1px 0 rgba(255, 255, 255, 0.9),
                    0 0 20px rgba(27, 27, 27, 0.4);
            }

            50% {
                box-shadow:
                    0 20px 40px rgba(0, 0, 0, 0.15),
                    0 10px 20px rgba(0, 0, 0, 0.1),
                    inset 0 1px 0 rgba(255, 255, 255, 0.9),
                    0 0 30px rgba(27, 27, 27, 0.6);
            }

            100% {
                box-shadow:
                    0 20px 40px rgba(0, 0, 0, 0.15),
                    0 10px 20px rgba(0, 0, 0, 0.1),
                    inset 0 1px 0 rgba(255, 255, 255, 0.9),
                    0 0 20px rgba(27, 27, 27, 0.4);
            }
        }

        .bundle-card-header {
            color: white;
            margin-top: -15px;
            padding: 80px 20px 60px;
            text-align: center;
            position: absolute;
            top: -65px;
            left: 20px;
            right: 20px;
            border-radius: 15px 15px 0 0 ;
            /* border-radius: 15px; */
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
            z-index: -1;
        }

        .bundle-card-alpha .bundle-card-header {
            background-image: url('Bundle.jpg');
            background-size: cover;
            background-position: center;
        }

        .bundle-card-beta .bundle-card-header {
            background-image: url('Bundle.jpg');
            background-size: cover;
            background-position: center;
        }

        .bundle-card-gamma .bundle-card-header {
            background-image: url('Bundle.jpg');
            background-size: cover;
            background-position: center;
        }


        @keyframes bundle-countUp {
            0% {
                opacity: 0;
                transform: scale(0.5);
            }

            50% {
                opacity: 1;
                transform: scale(1.1);
            }

            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        .bundle-card:nth-child(1) .bundle-card-number {
            animation-delay: 0.5s;
        }

        .bundle-card:nth-child(2) .bundle-card-number {
            animation-delay: 1s;
        }

        .bundle-card:nth-child(3) .bundle-card-number {
            animation-delay: 1.5s;
        }


        .bundle-card-body-alpha {
            padding: 70px 25px 25px;
            text-align: center;
            background: #be865241;
            border-radius: 15px;
            margin: 10px;
            margin-top: 60px;
            height: calc(97% - 60px);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .bundle-card-body-beta {
            padding: 70px 25px 25px;
            text-align: center;
            background: #be865241;
            border-radius: 15px;
            margin: 10px;
            margin-top: 60px;
            height: calc(97% - 60px);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);

        }

        .bundle-card-body-gamma {
            padding: 70px 25px 25px;
            text-align: center;
            background: #be865241;
            border-radius: 15px;
            margin: 10px;
            margin-top: 60px;
            height: calc(97% - 60px);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);


        }

        .bundle-card-content {
            flex: 1;
            margin-top: -55px;
        }



        .bundle-card-subtitle {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 12px;
            /* text-transform: uppercase; */
            letter-spacing: 0.5px;
        }

        .bundle-card-alpha .bundle-card-subtitle {
            background-color: #000;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .bundle-card-beta .bundle-card-subtitle {
            background-color: #000;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .bundle-card-gamma .bundle-card-subtitle {
            background-color: #000;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }



        .bundle-card-text {
            font-size: 12px;
            color: #888;
            line-height: 1.5;
            margin-bottom: 15px;
        }

        .bundle-card-text ul {
            list-style: none;
            padding: 0;
            font-size: 16px;
            text-align: left;
        }

        .bundle-card-text li {
            margin-bottom: 12px;
            display: flex;
            color: #000;
            align-items: center;
            animation: bundle-staggerFadeIn 0.8s ease-out;
            animation-fill-mode: both;
        }

        .bundle-card-alpha .bundle-card-text li:nth-child(1) {
            animation-delay: 0.7s;
        }

        .bundle-card-alpha .bundle-card-text li:nth-child(2) {
            animation-delay: 0.8s;
        }

        .bundle-card-alpha .bundle-card-text li:nth-child(3) {
            animation-delay: 0.9s;
        }

        .bundle-card-alpha .bundle-card-text li:nth-child(4) {
            animation-delay: 1.0s;
        }

        .bundle-card-alpha .bundle-card-text li:nth-child(5) {
            animation-delay: 1.1s;
        }

        .bundle-card-alpha .bundle-card-text li:nth-child(6) {
            animation-delay: 1.2s;
        }

        .bundle-card-beta .bundle-card-text li:nth-child(1) {
            animation-delay: 1.2s;
        }

        .bundle-card-beta .bundle-card-text li:nth-child(2) {
            animation-delay: 1.3s;
        }

        .bundle-card-beta .bundle-card-text li:nth-child(3) {
            animation-delay: 1.4s;
        }

        .bundle-card-beta .bundle-card-text li:nth-child(4) {
            animation-delay: 1.5s;
        }

        .bundle-card-beta .bundle-card-text li:nth-child(5) {
            animation-delay: 1.6s;
        }

        .bundle-card-beta .bundle-card-text li:nth-child(6) {
            animation-delay: 1.7s;
        }

        .bundle-card-gamma .bundle-card-text li:nth-child(1) {
            animation-delay: 1.7s;
        }

        .bundle-card-gamma .bundle-card-text li:nth-child(2) {
            animation-delay: 1.8s;
        }

        .bundle-card-gamma .bundle-card-text li:nth-child(3) {
            animation-delay: 1.9s;
        }

        .bundle-card-gamma .bundle-card-text li:nth-child(4) {
            animation-delay: 2.0s;
        }

        .bundle-card-gamma .bundle-card-text li:nth-child(5) {
            animation-delay: 2.1s;
        }

        .bundle-card-gamma .bundle-card-text li:nth-child(6) {
            animation-delay: 2.2s;
        }

        @keyframes bundle-staggerFadeIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .bundle-card-text li i {
            margin-right: 8px;
            /* background: rgba(255, 255, 255, 0.2); */
            border-radius: 50%;
            padding: 6px;
            width: 16px;
            height: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .bundle-card-alpha .bundle-card-text li i {
            color: #2c2d3a;
            ;
        }

        .bundle-card-beta .bundle-card-text li i {
            color: #ffab40;
        }

        .bundle-card-gamma .bundle-card-text li i {
            color: #00b0ff;
        }

        .bundle-card-icon {
            font-size: 32px;
            padding: 15px;
            transition: transform 0.3s ease;
        }

        .bundle-card:hover .bundle-card-icon {
            transform: rotate(360deg);
        }

        .bundle-card-alpha .bundle-card-icon {
            color: #5ec95e;
        }

        .bundle-card-beta .bundle-card-icon {
            color: #ffab40;
        }

        .bundle-card-gamma .bundle-card-icon {
            color: #00b0ff;
        }

        .bundle-button-group {
            display: flex;
            justify-content: space-around;
            gap: 10px;
            margin-top: -6px;
        }

        .bundle-read-more-btn {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            width: 120px;
            border: none;
            padding: 12px 7px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .bundle-read-more-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .bundle-learn-more-btn {
            background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
            color: white;
            width: 120px;
            border: none;
            padding: 12px 7px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .bundle-learn-more-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }


        .bundle-badge {
            padding: 10px 18px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .bundle-badge-yellow {
            background-color: #ffd740;
            color: #333;
            border-radius: 5px 0 0 5px;
        }

        .bundle-badge-dark {
            background-color: #2c2c2c;
            color: white;
            border-radius: 0 5px 5px 0;
        }

        @media (max-width: 1024px) and (min-width: 769px) {
            .bundle-container {
                grid-template-columns: repeat(2, 280px);
                gap: 80px;
            }
        }

        @media (max-width: 768px) {
            .bundle-container {
                grid-template-columns: 1fr;
                gap: 100px;
                max-width: 320px;
            }

        }
    </style>
</head>

<body>
    <div class="bundle-container">
        <div class="bundle-card bundle-card-alpha">
            <div class="bundle-card-header">
            </div>
            <div class="bundle-card-body-alpha">
                <div class="bundle-card-content">
                    <div class="bundle-card-subtitle">Alpha</div>
                    <div class="bundle-card-text">
                        <ul>
                            <li><i class="fas fa-bullseye"></i> Targeted marketing strategies</li>
                            <li><i class="fas fa-user-friends"></i> Personalized outreach</li>
                            <li><i class="fas fa-chart-pie"></i> Data-driven insights</li>
                            <li><i class="fas fa-users"></i> Customer segmentation</li>
                            <li><i class="fas fa-calculator"></i> ROI tracking</li>
                            <li><i class="fas fa-envelope"></i> Email campaigns</li>
                        </ul>
                    </div>
                </div>
                <div class="bundle-button-group">
                    <button class="bundle-read-more-btn">Learn More</button>
                    <button class="bundle-learn-more-btn">Buy Now</button>
                </div>
            </div>
        </div>

        <div class="bundle-card bundle-card-beta">
            <div class="bundle-card-header">
            </div>
            <div class="bundle-card-body-beta">
                <div class="bundle-card-content">
                    <div class="bundle-card-subtitle">Beta</div>
                    <div class="bundle-card-text">
                        <ul>
                            <li><i class="fas fa-tasks"></i> Streamline processes</li>
                            <li><i class="fas fa-chart-line"></i> Optimize workflows</li>
                            <li><i class="fas fa-robot"></i> Automation tools</li>
                            <li><i class="fas fa-tachometer-alt"></i> Performance metrics</li>
                            <li><i class="fas fa-award"></i> Quality assurance</li>
                            <li><i class="fas fa-sync-alt"></i> Continuous improvement</li>
                        </ul>
                    </div>
                </div>
                <div class="bundle-button-group">
                    <button class="bundle-read-more-btn">Learn More</button>
                    <button class="bundle-learn-more-btn">Buy Now</button>
                </div>
            </div>
        </div>

        <div class="bundle-card bundle-card-gamma">
            <div class="bundle-card-header">
            </div>
            <div class="bundle-card-body-gamma">
                <div class="bundle-card-content">
                    <div class="bundle-card-subtitle">Gamma</div>
                    <div class="bundle-card-text">
                        <ul>
                            <li><i class="fas fa-chart-bar"></i> Implement proven sales</li>
                            <li><i class="fas fa-dollar-sign"></i> Leverage data analytics</li>
                            <li><i class="fas fa-magnet"></i> Lead generation</li>
                            <li><i class="fas fa-funnel-dollar"></i> Conversion optimization</li>
                            <li><i class="fas fa-search"></i> Market research</li>
                            <li><i class="fas fa-search"></i> Market research</li>
                        </ul>
                    </div>
                </div>
                <div class="bundle-button-group">
                    <button class="bundle-read-more-btn">Learn More</button>
                    <button class="bundle-learn-more-btn">Buy Now</button>
                </div>
            </div>
        </div>


    </div>

</body>

</html>