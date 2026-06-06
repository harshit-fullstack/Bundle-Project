<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Culture of Internet </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: auto;

        }

        .about-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
            margin-bottom: 1rem;
        }

        .about-content h2 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            color: #1F2937;
            margin-top: 2rem;
        }

        .about-content p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #000000ff;
            margin-bottom: 1.5rem;
        }

        .stats-section {
            /* background: #F9FAFB; */
            padding: 2rem 0;
            margin: 5rem 0;
            border-radius: 20px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
        }

        .stat-item {
            text-align: center;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(190, 133, 82, 0.1) 0%, rgba(0, 0, 0, 0.05) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .stat-item:hover::before {
            opacity: 1;
        }

        .stat-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            background: linear-gradient(to right, #000000 0, #be8652 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
            transition: transform 0.3s ease;
        }

        .stat-item:hover .stat-number {
            transform: scale(1.1);
        }

        .stat-label {
            font-size: 1.2rem;
            font-weight: 600;
            color: #1F2937;
            margin-bottom: 1rem;
            transition: color 0.3s ease;
        }

        .stat-item:hover .stat-label {
            color: #be8652;
        }

        .stat-item p {
            color: #6B7280;
            transition: color 0.3s ease;
        }

        .stat-item:hover p {
            color: #374151;
        }

        .values-section {
            margin: 5rem 0;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        

        .value-card {
            background: linear-gradient(135deg, rgba(190, 133, 82, 0.1) 0%, rgba(0, 0, 0, 0.05) 100%);
            padding: 1.2rem;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            border: 1px solid black;
        }

        .value-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(190, 133, 82, 0.2), transparent);
            transition: left 0.5s;
        }

        .value-card:hover::before {
            left: 100%;
        }

        .value-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .value-card:hover .value-icon {
            transform: scale(1.1) rotate(5deg);
            color: #be8652;
        }

        .value-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            transition: transform 0.3s ease, color 0.3s ease;
        }

        .value-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .value-card h3 {
            margin-bottom: 1rem;
            color: #1F2937;
        }

        .member-avatar {
            width: 100px;
            height: 100px;
            margin: 0 auto 1rem;
            border-radius: 50%;
            background: linear-gradient(to right, #000000 0, #be8652 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .avatar-placeholder {
            color: white;
            font-size: 2rem;
            font-weight: 700;
        }

        .member-role {
            color: #3B82F6;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .time-line-section {
            margin: 1rem 0;
        }

        .time-line {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }

        .time-line::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(to right, #000000 0, #be8652 100%);
            transform: translateX(-50%);
        }

        .time-line-item {
            position: relative;
            margin-bottom: 0rem;
            display: flex;
            align-items: center;
        }

        .time-line-item:nth-child(odd) {
            flex-direction: row;
        }

        .time-line-item:nth-child(even) {
            flex-direction: row-reverse;
        }

        .time-line-date {
            background: linear-gradient(to right, #000000 0, #be8652 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2;
        }

        .time-line-content {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            width: 60%;
            margin-top: 2rem;
            border: 2px solid black;
            margin-left: -9rem;
            margin-right: -9rem;
        }

        .time-line-item:nth-child(odd) .time-line-content {
            margin-right: auto;
        }

        .time-line-item:nth-child(even) .time-line-content {
            margin-left: auto;
        }

        .cta-section {
            background: linear-gradient(135deg, #000000 0%, #be8652 50%, #000000 100%);
            background-size: 200% 200%;
            animation: gradientShift 4s ease infinite;
            color: white;
            padding: 4rem 2rem;
            border-radius: 25px;
            text-align: center;
            margin: 5rem 0;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="10" cy="50" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="90" cy="30" r="0.5" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.1;
            pointer-events: none;
        }

        .cta-content h2 {
            font-size: 2.2rem;
            margin-bottom: 1rem;
        }

        .cta-content p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        @media (max-width: 768px) {
            .about-section {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.5rem;
            }

            .stat-item {
                font-size: 0.9rem;
            }

            .stat-number {
                font-size: 2rem;
            }

            .stat-label {
                font-size: 1rem;
            }

            .time-line::before {
                left: 20px;
            }

            .time-line-item {
                flex-direction: column !important;
                align-items: flex-start;
                padding-left: 50px;
            }

            .time-line-date {
                left: 20px;
                transform: translateX(-50%);
            }

            .time-line-content {
                width: 100%;
                margin: 2rem 0 0 0 !important;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }

            .values-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .value-card {
                padding: 1rem;
            }

            .value-icon {
                font-size: 2rem;
            }

            .value-card h3 {
                font-size: 1.5rem;
            }

            .value-card p {
                font-size: 0.9rem;
            }
        }


        /* add from styles.css */

        .page-header {
            background: linear-gradient(to right, #000000 0, #be8652 100%);
            color: white;
            padding: 8rem 0 4rem;
            text-align: center;
        }


        .btn-primary {
            background-image: linear-gradient(90deg, #EBBE81, #000000);
            background-size: 200% 200%;
            box-shadow: 0 0px 8px 0 black;
            color: white;
            animation: gradientShift 3s ease infinite;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-family: inherit;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .btn-primary:hover {
            background-image: linear-gradient(120deg, #EBBE81, #000000);
            background-size: 200% 200%;
            color: #ffffffff;
            transform: translateY(-2px);
            box-shadow: 0 5px 8px 0 black;
        }

        .btn-outline {
            background-image: linear-gradient(90deg, #EBBE81, #000000);
            background-size: 200% 200%;
            box-shadow: 0 0px 8px 0 black;
            color: white;
            animation: gradientShift 3s ease infinite;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-family: inherit;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .btn-outline:hover {
            background-image: linear-gradient(120deg, #EBBE81, #000000);
            background-size: 200% 200%;
            color: #ffffffff;
            transform: translateY(-2px);
            box-shadow: 0 5px 8px 0 black;
        }

        /* Mentors Section  */
        /* Typography */
        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-weight: 600;
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        h1 {
            font-size: 3rem;
        }

        h2 {
            font-size: 2.5rem;
        }

        h3 {
            font-size: 1.8rem;
        }

        h4 {
            font-size: 1.4rem;
        }

        p {
            margin-bottom: 1rem;
            line-height: 1.8;
        }

        /* Section Styles */
        section {
            padding: 60px 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-header h2 {
            margin-bottom: 1rem;
            color: #333;
        }

        .section-header p {
            font-size: 1.1rem;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Mentors Section */
        .mentors {
            background: white;
            padding-top: 25px;
        }

        .ment-slider {
            position: relative;
        }

        .ment-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 4rem;
        }

        .ment-card-1,
        .ment-card-2,
        .ment-card-3 {
            background: #f8f9fa;
            border-radius: 20px;
            padding: 1.2rem;
            text-align: center;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .ment-card-1:hover,
        .ment-card-2:hover,
        .ment-card-3:hover {
            transform: translateY(-10px);
            border-color: #be8652;
            background: white;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
        }

        .ment-image-1,
        .ment-image-2,
        .ment-image-3 {
            position: relative;
            display: inline-block;
            margin-bottom: 1.5rem;
        }

        .ment-image-1 img,
        .ment-image-2 img,
        .ment-image-3 img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .ment-card-1:hover .ment-image-1 img,
        .ment-card-2:hover .ment-image-2 img,
        .ment-card-3:hover .ment-image-3 img {
            transform: scale(1.05);
        }

        .ment-badge-1,
        .ment-badge-2,
        .ment-badge-3 {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 30px;
            height: 30px;
            background: #be8652;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .ment-info-1 h3,
        .ment-info-2 h3,
        .ment-info-3 h3 {
            color: #333;
            margin-bottom: 0.5rem;
        }

        .ment-role-1,
        .ment-role-2,
        .ment-role-3 {
            color: #be8652;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .ment-experience-1,
        .ment-experience-2,
        .ment-experience-3 {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }

        .ment-company-1,
        .ment-company-2,
        .ment-company-3 {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .ment-specialties-1,
        .ment-specialties-2,
        .ment-specialties-3 {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .ment-specialties-1 span,
        .ment-specialties-2 span,
        .ment-specialties-3 span {
            background: #f0e6dd;
            color: #be8652;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .mentor-cta {
            background: #f8f9fa;
            padding: 3rem;
            border-radius: 20px;
            text-align: center;
        }

        .mentor-cta h3 {
            color: #333;
            margin-bottom: 1rem;
        }

        .mentor-cta p {
            color: #666;
            margin-bottom: 2rem;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.6s ease forwards;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 0 15px;
                max-width: 100%;
            }

            .ment-cards {
                display: flex;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                gap: 1rem;
                padding: 0 1rem;
                scrollbar-width: none;
                -ms-overflow-style: none;
            }

            .ment-cards::-webkit-scrollbar {
                display: none;
            }

            .ment-card-1,
            .ment-card-2,
            .ment-card-3 {
                flex-shrink: 0;
                width: 280px;
                scroll-snap-align: start;
            }

            .mentor-slider-btn {
                display: block !important;
                position: absolute;
                top: 50%;
                transform: translateY(-50%);
                background: white;
                border: none;
                width: 40px;
                height: 40px;
                border-radius: 50%;
                cursor: pointer;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                transition: all 0.3s ease;
                z-index: 10;
            }

            .mentor-slider-btn:hover {
                background: #be8652;
                color: white;
                transform: translateY(-50%) scale(1.1);
            }

            .mentor-prev-btn {
                left: -20px;
            }

            .mentor-next-btn {
                right: -20px;
            }

            .ment-slider-dots {
                display: flex;
                justify-content: center;
                gap: 0.5rem;
                margin-top: 2rem;
            }

            .ment-dot-1,
            .ment-dot-2,
            .ment-dot-3 {
                width: 10px;
                height: 10px;
                border-radius: 50%;
                background: #ccc;
                cursor: pointer;
                transition: all 0.3s ease;
            }

            .ment-dot-1.active,
            .ment-dot-2.active,
            .ment-dot-3.active {
                background: #be8652;
                transform: scale(1.2);
            }

            h1 {
                font-size: 2rem;
            }

            h2 {
                font-size: 2rem;
            }

            h3 {
                font-size: 1.5rem;
            }

            section {
                padding: 0px 0;
            }
        }

        /* Our Mission Section  */
        .our-story-story-section {
            min-height: 60vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 0px;
            /* background: linear-gradient(135deg, #f5f7fa 0%, #ffffff 100%); */
        }

        .our-story-container {
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
        }

        .our-story-content-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            animation: fadeIn 1s ease-out;
        }

        .our-story-text-content {
            padding: 20px;
            animation: slideInLeft 0.8s ease-out;
        }

        .our-story-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 24px;
            position: relative;
            display: inline-block;
        }

        .title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 3px;
            background: #be8652;
            border-radius: 2px;
            animation: expandWidth 0.6s ease-out 0.3s both;
        }

        .our-story-description {
            font-size: 1.05rem;
            line-height: 1.8;
            color: #000;
            margin-bottom: 32px;
            text-align: justify;
            opacity: 0;
            animation: fadeInUp 0.8s ease-out 0.3s forwards;
        }

        .our-story-cta-button {
            background: #be8652;
            color: white;
            border: none;
            padding: 14px 32px;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(190, 134, 82, 0.3);
            opacity: 0;
            animation: fadeInUp 0.8s ease-out 0.5s forwards;
            position: relative;
            overflow: hidden;
        }

        .cta-button::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .cta-button:hover::before {
            width: 300px;
            height: 300px;
        }

        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(190, 134, 82, 0.4);
        }

        .cta-button:active {
            transform: translateY(0);
        }

        .our-story-image-gallery {
            display: flex;
            gap: 8px;
            align-items: flex-start;
            justify-content: center;
            perspective: 1000px;
            animation: slideInRight 0.8s ease-out;
        }

        .our-story-image-card {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            opacity: 0;
        }

        .our-story-image-card.our-story-image-1 {
            width: 140px;
            height: 280px;
            animation: fadeInScale 0.6s ease-out 0.4s forwards;
        }

        .our-story-image-card.our-story-image-2 {
            width: 140px;
            height: 240px;
            margin-top: 40px;
            animation: fadeInScale 0.6s ease-out 0.6s forwards;
        }

        .our-story-image-card.our-story-image-3 {
            width: 140px;
            height: 200px;
            margin-top: 80px;
            animation: fadeInScale 0.6s ease-out 0.8s forwards;
        }

        .image-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, transparent 0%, rgba(0, 0, 0, 0.1) 100%);
            z-index: 1;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .image-card:hover::before {
            opacity: 1;
        }

        .image-card:hover {
            transform: translateY(-8px) scale(1.03);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
        }

        .image-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.4s ease;
        }

        .image-card:hover img {
            transform: scale(1.1);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.8);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes expandWidth {
            from {
                width: 0;
            }

            to {
                width: 60px;
            }
        }

        @media (max-width: 968px) {
            .our-story-content-wrapper {
                grid-template-columns: 1fr;
                gap: 0px;
            }

            .our-story-image-gallery {
                justify-content: center;
            }

            .our-story-title {
                font-size: 2rem;
            }

            .our-story-description {
                font-size: 1rem;
            }
        }

        @media (max-width: 576px) {
            .our-story-story-section {
                padding: 28px 0px;
            }

            .our-story-title {
                font-size: 1.75rem;
            }

            .our-story-image-card.our-story-image-1,
            .our-story-image-card.our-story-image-2,
            .our-story-image-card.our-story-image-3 {
                width: 110px;
            }

            .our-story-image-card.our-story-image-1 {
                height: 220px;
            }

            .our-story-image-card.our-story-image-2 {
                height: 190px;
                margin-top: 30px;
            }

            .our-story-image-card.our-story-image-3 {
                height: 160px;
                margin-top: 60px;
            }
        }
    </style>

</head>

<body>
    <!-- Header Section  -->
    <?php
    $CURRENT_PAGE = 'index';
    include('includes/header.php');
    ?>
    <!-- Page Header -->
    <header class="page-header">
        <div class="container">
            <h1>About Culture of Internet </h1>
            <p style="font-size: 1.2rem;">Culture of Internet is a modern learning platform dedicated to shaping the
                next generation of digital professionals. Founded with a vision to bridge the gap between traditional
                education and real-world industry needs, we focus on practical, skill-based learning that creates real
                career opportunities.</p>
        </div>
    </header>

    <!-- About Content -->
    <section class="page-content">
        <div class="container">
            <!-- Mission Section -->
            <div class="about-section">
                <div class="about-content">
                    <h2>Our Mission</h2>
                    <p>Our mission is to empower individuals with practical digital skills that create real career
                        opportunities.
                        We aim to bridge the gap between learning and industry by providing hands-on training,
                        real-world projects, and continuous mentorship—so our learners are prepared not just to
                        understand the digital world, but to succeed in it.</p>

                    <p>We believe talent exists everywhere, but opportunities do not.
                        Our mission is to unlock potential through practical digital education and guide learners toward
                        meaningful careers in the online world.</p>
                </div>
                <div class="about-image">
                    <div
                        style="    background: linear-gradient(to right, #000000 0, #be8652 100%); height: 300px; border-radius: 15px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2rem;">
                        Our Vision in Action
                    </div>
                </div>
            </div>

            <!-- Our Mission Section  -->
            <section class="our-story-story-section">
                <div class="our-story-container">
                    <div class="our-story-content-wrapper">
                        <div class="our-story-text-content">
                            <h1 class="our-story-title">Our Story</h1>
                            <p class="our-story-description">
                                "Born out of a love for fresh, local produce, Agri Lane Markets Co. connects smallholder
                                farmers directly to consumers and businesses. We believe in transparent food chains,
                                empowering local communities, and providing healthy, sustainable foods that nourish
                                lives."
                            </p>
                            <button class="our-story-cta-button">Discover Our Journey</button>
                        </div>
                        <div class="our-story-image-gallery">
                            <div class="our-story-image-card our-story-image-1">
                                <img src="https://images.pexels.com/photos/2383010/pexels-photo-2383010.jpeg?auto=compress&cs=tinysrgb&w=400"
                                    alt="Farmer portrait">
                            </div>
                            <div class="our-story-image-card our-story-image-2">
                                <img src="https://images.pexels.com/photos/2382894/pexels-photo-2382894.jpeg?auto=compress&cs=tinysrgb&w=400"
                                    alt="Fresh produce">
                            </div>
                            <div class="our-story-image-card our-story-image-3">
                                <img src="https://images.pexels.com/photos/2382681/pexels-photo-2382681.jpeg?auto=compress&cs=tinysrgb&w=400"
                                    alt="Farming community">
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Stats Section -->
            <div class="stats-section">
                <h2 style="text-align: center; margin-bottom: 3rem; color: #000; font-size: 2rem; ">Our Impact</h2>
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-number">10,000+</div>
                        <div class="stat-label">Active Students</div>
                        <p style="color: #000000;">Successfully trained 1,000+ learners in industry-relevant digital skills</p>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">100+</div>
                        <div class="stat-label">Expert Courses</div>
                        <p style="color: #000000;">A comprehensive curriculum covering multiple industry domains</p>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">50+</div>
                        <div class="stat-label">Industry Experts</div>
                        <p style="color: #000000;">Instructors with extensive real-world industry experience</p>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">95%</div>
                        <div class="stat-label">Success Rate</div>
                        <p style="color: #000000;">Students who complete courses and achieve their goals</p>
                    </div>
                </div>
            </div>

            <!-- Values Section -->
            <div class="values-section">
                <h2 style="text-align: center; margin-bottom: 3rem; color: #000; font-size: 2rem;">Our Values</h2>
                <div class="values-grid">
                    <div class="value-card">
                        <div class="value-icon"><i class="fas fa-bullseye"></i></div>
                        <h3>Practical Learning First</h3>
                        <p style="color: #000000;">We prioritize hands-on learning that helps learners build confidence by working with real
                            tools and real-world projects.</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon"><i class="fas fa-rocket"></i></div>
                        <h3>Learner-Centered Growth</h3>
                        <p style="color: #000000;">Every learner’s journey is unique, and our programs are designed to support growth at every
                            stage.</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon"><i class="fas fa-handshake"></i></div>
                        <h3>Integrity & Trust</h3>
                        <p style="color: #000000;">We are committed to honest guidance, transparent learning paths, and delivering real
                            value—earning trust through results.</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon"><i class="fas fa-lightbulb"></i></div>
                        <h3>Innovation & Adaptability</h3>
                        <p style="color: #000000;">We regularly update our curriculum to keep pace with industry trends and emerging
                            technologies.</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon"><i class="fas fa-globe"></i></div>
                        <h3>Accessibility & Inclusion</h3>
                        <p style="color: #000000;">We make digital education accessible, empowering learners from all backgrounds to succeed.
                        </p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon"><i class="fas fa-star"></i></div>
                        <h3>Excellence in Execution</h3>
                        <p style="color: #000000;">From course content to mentorship, we maintain high standards to ensure impactful learning
                            experiences.</p>
                    </div>
                </div>
            </div>

            <!-- Mentors Section -->
            <section id="mentors" class="mentors">
                <div class="container">
                    <div class="section-header">
                        <h2>Meet Your Expert Mentors</h2>
                        <p>Our mentors combine experience with hands-on teaching to help you develop skills that truly
                            matter.</p>
                    </div>

                    <div class="ment-slider">
                        <div class="ment-cards">
                            <div class="ment-card-1">
                                <div class="ment-image-1">
                                    <img src="https://images.pexels.com/photos/1043471/pexels-photo-1043471.jpeg?auto=compress&cs=tinysrgb&w=300&h=300&fit=crop"
                                        alt="Suraj Singh">
                                    <div class="ment-badge-1">
                                        <i class="fas fa-award"></i>
                                    </div>
                                </div>
                                <div class="ment-info-1">
                                    <h3>Suraj Singh</h3>
                                    <p class="ment-role-1">Digital Marketing Expert</p>
                                    <p class="ment-experience-1">8+ Years Experience</p>
                                    <p class="ment-company-1">Ex-Google, Meta</p>
                                    <div class="ment-specialties-1">
                                        <span>SEO</span>
                                        <span>SEM</span>
                                        <span>Social Media Marketing</span>
                                    </div>
                                </div>
                            </div>

                            <div class="ment-card-2">
                                <div class="ment-image-2">
                                    <img src="https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=300&h=300&fit=crop"
                                        alt="Jane Smith">
                                    <div class="ment-badge-2">
                                        <i class="fas fa-award"></i>
                                    </div>
                                </div>
                                <div class="ment-info-2">
                                    <h3>Jane Smith</h3>
                                    <p class="ment-role-2">Full Stack Developer</p>
                                    <p class="ment-experience-2">10+ Years Experience</p>
                                    <p class="ment-company-2">Ex-Amazon, Microsoft</p>
                                    <div class="ment-specialties-2">
                                        <span>React</span>
                                        <span>Node.js</span>
                                        <span>Cloud Architecture</span>
                                    </div>
                                </div>
                            </div>

                            <div class="ment-card-3">
                                <div class="ment-image-3">
                                    <img src="https://images.pexels.com/photos/1239291/pexels-photo-1239291.jpeg?auto=compress&cs=tinysrgb&w=300&h=300&fit=crop"
                                        alt="Geeta Verma">
                                    <div class="ment-badge-3">
                                        <i class="fas fa-award"></i>
                                    </div>
                                </div>
                                <div class="ment-info-3">
                                    <h3>Geeta Verma</h3>
                                    <p class="ment-role-3">Data Science Mentor</p>
                                    <p class="ment-experience-3">12+ Years Experience</p>
                                    <p class="ment-company-3">Ex-IBM, Oracle</p>
                                    <div class="ment-specialties-3">
                                        <span>Machine Learning</span>
                                        <span>AI</span>
                                        <span>Analytics</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="ment-slider-dots" id="mentor-slider-dots" style="display: none;">
                            <span class="ment-dot-1 active" data-slide="0"></span>
                            <span class="ment-dot-2" data-slide="1"></span>
                            <span class="ment-dot-3" data-slide="2"></span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- time-line Section -->
            <div class="time-line-section">
                <h2 style="text-align: center; margin-bottom: 3rem; color: #000000; font-size:2rem; ">Our Journey</h2>
                <div class="time-line">
                    <div class="time-line-item">
                        <div class="time-line-date">2021</div>
                        <div class="time-line-content">
                            <h3>The Beginning</h3>
                            <p style="color: #000000;" >In 2021, Culture of Internet began its journey with offline classrooms, dedicated to
                                hands-on digital education and real-world learning.</p>
                        </div>
                    </div>
                    <div class="time-line-item">
                        <div class="time-line-date">2022</div>
                        <div class="time-line-content">
                            <h3>First 1,000 Students</h3>
                            <p style="color: #000000;">By 2022, Culture of Internet achieved a key milestone of 1,000 active students in its
                                first year.</p>
                        </div>
                    </div>
                    <div class="time-line-item">
                        <div class="time-line-date">2023</div>
                        <div class="time-line-content">
                            <h3>Learning, Upgraded</h3>
                            <p style="color: #000000;">Strengthened our curriculum with advanced courses and practical learning modules.</p>
                        </div>
                    </div>
                    <div class="time-line-item">
                        <div class="time-line-date">2024</div>
                        <div class="time-line-content">
                            <h3>Community & Collaboration</h3>
                            <p style="color: #000000;">Built a strong learning community and collaborated with experienced industry
                                professionals.</p>
                        </div>
                    </div>
                    <div class="time-line-item">
                        <div class="time-line-date">2025</div>
                        <div class="time-line-content">
                            <h3>10K+ Students</h3>
                            <p style="color: #000000;">Celebrating over 10,000 active learners and launching advanced features like AI-powered
                                learning paths.</p>
                        </div>
                    </div>


                    <div class="time-line-item">
                        <div class="time-line-date">2026</div>
                        <div class="time-line-content">
                            <h3>Online Learning Launch</h3>
                            <p style="color: #000000;">In 2026, we introduced our online courses, making learning more flexible and accessible.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="cta-section">
                <div class="cta-content">
                    <h2>Join Our Mission</h2>
                    <p>At Culture of Internet, we’re building more than just courses—we’re shaping confident digital professionals ready for the real world. Our mission is to make practical, industry-relevant education accessible to learners at every stage of their journey.
                    </p>
                    <div class="cta-buttons">
                        <a href="signup" class="btn-primary">Start Learning Today</a>
                        <a href="contact" class="btn-outline">Get in Touch</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Footer Section -->
    <?php include('includes\footer.php') ?>


</body>


<script>
    // Mentor Slider 
    class MentorSlider {
        constructor() {
            this.currentSlide = 0;
            this.slides = document.querySelectorAll('.ment-card-1, .ment-card-2, .ment-card-3');
            this.dots = document.querySelectorAll('.ment-dot-1, .ment-dot-2, .ment-dot-3');
            this.prevBtn = document.getElementById('mentor-prev-btn');
            this.nextBtn = document.getElementById('mentor-next-btn');
            this.sliderContainer = document.querySelector('.ment-cards');
            this.autoSlideInterval = null;

            this.init();
        }

        init() {
            // Check if we're on mobile
            if (window.innerWidth <= 768) {
                this.showMobileControls();
                this.addEventListeners();
                this.startAutoSlide();
                this.addTouchSupport();
            }

            // Re-check on window resize
            window.addEventListener('resize', () => {
                if (window.innerWidth <= 768) {
                    this.showMobileControls();
                    if (!this.autoSlideInterval) {
                        this.startAutoSlide();
                    }
                } else {
                    this.hideMobileControls();
                    this.stopAutoSlide();
                }
            });
        }

        showMobileControls() {
            this.prevBtn.style.display = 'block';
            this.nextBtn.style.display = 'block';
            document.getElementById('ment-slider-dots').style.display = 'flex';
        }

        hideMobileControls() {
            this.prevBtn.style.display = 'none';
            this.nextBtn.style.display = 'none';
            document.getElementById('ment-slider-dots').style.display = 'none';
        }

        addEventListeners() {
            this.prevBtn.addEventListener('click', () => this.prevSlide());
            this.nextBtn.addEventListener('click', () => this.nextSlide());

            this.dots.forEach((dot, index) => {
                dot.addEventListener('click', () => this.goToSlide(index));
            });

            // Pause auto-slide on hover
            const slider = document.querySelector('.ment-slider');
            slider.addEventListener('mouseenter', () => this.stopAutoSlide());
            slider.addEventListener('mouseleave', () => this.startAutoSlide());
        }

        addTouchSupport() {
            let startX = 0;
            let endX = 0;

            this.sliderContainer.addEventListener('touchstart', (e) => {
                startX = e.touches[0].clientX;
            });

            this.sliderContainer.addEventListener('touchend', (e) => {
                endX = e.changedTouches[0].clientX;
                this.handleSwipe(startX, endX);
            });
        }

        handleSwipe(startX, endX) {
            const diff = startX - endX;
            const threshold = 50;

            if (Math.abs(diff) > threshold) {
                if (diff > 0) {
                    this.nextSlide();
                } else {
                    this.prevSlide();
                }
            }
        }

        showSlide(index) {
            const cardWidth = 280 + 16; // card width + gap
            const scrollPosition = index * cardWidth;

            this.sliderContainer.scrollTo({
                left: scrollPosition,
                behavior: 'smooth'
            });

            // Update dots
            this.dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === index);
            });

            this.currentSlide = index;
        }

        nextSlide() {
            const nextIndex = (this.currentSlide + 1) % this.slides.length;
            this.showSlide(nextIndex);
        }

        prevSlide() {
            const prevIndex = (this.currentSlide - 1 + this.slides.length) % this.slides.length;
            this.showSlide(prevIndex);
        }

        goToSlide(index) {
            this.showSlide(index);
        }

        startAutoSlide() {
            if (window.innerWidth <= 768) {
                this.autoSlideInterval = setInterval(() => {
                    this.nextSlide();
                }, 4000); // Change slide every 4 seconds
            }
        }

        stopAutoSlide() {
            if (this.autoSlideInterval) {
                clearInterval(this.autoSlideInterval);
                this.autoSlideInterval = null;
            }
        }
    }

    // Initialize mentor slider when DOM is loaded
    document.addEventListener('DOMContentLoaded', () => {
        new MentorSlider();
    });

    // Scroll reveal animation
    const revealElements = document.querySelectorAll('.ment-card-1, .ment-card-2, .ment-card-3');

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in-up');
                revealObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    revealElements.forEach(element => {
        revealObserver.observe(element);
    });

    /* Our Mission Section  */
    document.addEventListener('DOMContentLoaded', () => {
        const button = document.querySelector('.our-story-cta-button');
        const imageCards = document.querySelectorAll('.our-story-image-card');

        button.addEventListener('click', () => {
            const ripple = document.createElement('span');
            ripple.style.cssText = `
      position: absolute;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.6);
      width: 100px;
      height: 100px;
      margin-left: -50px;
      margin-top: -50px;
      animation: ripple 0.6s ease-out;
      pointer-events: none;
    `;

            const style = document.createElement('style');
            style.textContent = `
      @keyframes ripple {
        from {
          opacity: 1;
          transform: scale(0);
        }
        to {
          opacity: 0;
          transform: scale(2);
        }
      }
    `;

            if (!document.querySelector('style[data-ripple]')) {
                style.setAttribute('data-ripple', 'true');
                document.head.appendChild(style);
            }

            button.appendChild(ripple);

            setTimeout(() => {
                ripple.remove();
            }, 600);
        });

        imageCards.forEach((card, index) => {
            card.addEventListener('mouseenter', () => {
                imageCards.forEach((otherCard, otherIndex) => {
                    if (otherIndex !== index) {
                        otherCard.style.filter = 'brightness(0.7)';
                    }
                });
            });

            card.addEventListener('mouseleave', () => {
                imageCards.forEach((otherCard) => {
                    otherCard.style.filter = 'brightness(1)';
                });
            });
        });

        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationPlayState = 'running';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.our-story-text-content, .our-story-image-gallery').forEach(el => {
            observer.observe(el);
        });
    });

    // Values section scroll animation
    const valueCards = document.querySelectorAll('.value-card');

    const valueObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.classList.add('fade-in-up');
                    entry.target.style.animationDelay = `${index * 0.1}s`;
                }, index * 100);
                valueObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    valueCards.forEach(card => {
        valueObserver.observe(card);
    });

    // Stats section scroll animation
    const statItems = document.querySelectorAll('.stat-item');

    const statObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.classList.add('fade-in-up');
                    entry.target.style.animationDelay = `${index * 0.1}s`;
                }, index * 100);
                statObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    statItems.forEach(item => {
        statObserver.observe(item);
    });

    // time-line section scroll animation
    const time - lineItems = document.querySelectorAll('.time-line-item');

    const time - lineObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.classList.add('fade-in-up');
                    entry.target.style.animationDelay = `${index * 0.2}s`;
                }, index * 200);
                time - lineObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    time - lineItems.forEach(item => {
        time - lineObserver.observe(item);
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
</script>


</html>