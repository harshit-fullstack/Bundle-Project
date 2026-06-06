<?php
session_start();
require 'db.php';

// Fetch course prices
$proPrice = 29; // default
$premiumPrice = 59; // default

try {
    $stmt = $db->prepare("SELECT id, price FROM courses WHERE id IN (1,2)");
    $stmt->execute();
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($courses as $course) {
        if ($course['id'] == 1) {
            $proPrice = $course['price'];
        } elseif ($course['id'] == 2) {
            $premiumPrice = $course['price'];
        }
    }
} catch (Exception $e) {
    // Use default prices if db error
    error_log("Database error fetching course prices in pricing.php: " . $e->getMessage());
}

// Check if user is logged in and purchased courses
$loggedIn = isLoggedIn();
$proPurchased = false;
$premiumPurchased = false;

if ($loggedIn) {
    $userId = getCurrentUserId();
    try {
        $stmt = $db->prepare("SELECT course_id FROM purchases WHERE user_id = ? AND status = 'completed'");
        $stmt->execute([$userId]);
        $purchasedCourses = $stmt->fetchAll(PDO::FETCH_COLUMN);

        if (in_array(1, $purchasedCourses)) {
            $proPurchased = true;
        }
        if (in_array(2, $purchasedCourses)) {
            $premiumPurchased = true;
        }
    } catch (Exception $e) {
        // Handle database error silently or log it
        error_log("Database error in pricing.php: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pricing - EduPlatform</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <h2>EduPlatform</h2>
            </div>
            <div class="nav-menu">
                <a href="index.php" class="nav-link">Home</a>
                <a href="courses.php" class="nav-link">Courses</a>
                <a href="about.php" class="nav-link">About</a>
                <a href="pricing.php" class="nav-link active">Pricing</a>
                <a href="affiliate.php" class="nav-link">Affiliate</a>
                <a href="contact.php" class="nav-link">Contact</a>
                <?php if ($loggedIn): ?>
                    <a href="user-dashboard/dashboard.php" class="btn btn-primary">Dashboard</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline">Login</a>
                    <a href="signup.php" class="btn btn-primary">Sign Up</a>
                <?php endif; ?>
            </div>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <header class="page-header">
        <div class="container">
            <h1>Choose Your Learning Plan</h1>
            <p>Flexible pricing options to fit your learning goals and budget</p>
            
            <!-- Billing Toggle -->
            <div class="billing-toggle">
                <span id="monthlyLabel" class="active">Monthly</span>
                <div class="toggle-switch" id="billingToggle">
                    <div class="toggle-slider"></div>
                </div>
                <span id="yearlyLabel">Yearly</span>
                <div class="savings-badge">Save 20%</div>
            </div>
        </div>
    </header>

    <!-- Pricing Plans -->
    <section class="page-content">
        <div class="container">
            <div class="pricing-grid">
                <!-- Free Plan -->
                <div class="pricing-card">
                    <div class="plan-header">
                        <h3>Free</h3>
                        <div class="plan-price">
                            <span class="currency">$</span>
                            <span class="amount">0</span>
                            <span class="period">/month</span>
                        </div>
                        <p>Perfect for getting started</p>
                    </div>
                    
                    <div class="plan-features">
                        <div class="feature">✓ Access to free courses</div>
                        <div class="feature">✓ Basic community access</div>
                        <div class="feature">✓ Course completion certificates</div>
                        <div class="feature">✓ Mobile app access</div>
                        <div class="feature disabled">✗ Premium courses</div>
                        <div class="feature disabled">✗ 1-on-1 mentorship</div>
                        <div class="feature disabled">✗ Priority support</div>
                        <div class="feature disabled">✗ Affiliate program</div>
                    </div>
                    
                    <button class="btn btn-outline plan-button" onclick="window.location.href='signup.php'">Get Started Free</button>
                </div>

                <!-- Pro Plan -->
                <div class="pricing-card popular">
                    <div class="popular-badge">Most Popular</div>
                    <div class="plan-header">
                        <h3>Pro</h3>
                        <div class="plan-price">
                            <span class="currency">₹</span>
                            <span class="amount" data-monthly="<?php echo $proPrice; ?>" data-yearly="<?php echo round($proPrice * 0.8); ?>"><?php echo $proPrice; ?></span>
                            <span class="period">/month</span>
                        </div>
                        <p>Ideal for serious learners</p>
                    </div>
                    
                    <div class="plan-features">
                        <div class="feature">✓ All free features</div>
                        <div class="feature">✓ Access to all premium courses</div>
                        <div class="feature">✓ Downloadable resources</div>
                        <div class="feature">✓ Advanced progress tracking</div>
                        <div class="feature">✓ Community forums</div>
                        <div class="feature">✓ Basic affiliate program</div>
                        <div class="feature disabled">✗ 1-on-1 mentorship</div>
                        <div class="feature disabled">✗ Priority support</div>
                    </div>
                    
                    <?php if ($proPurchased): ?>
                        <a href="user-dashboard/my-courses.php" class="btn btn-primary plan-button">View in My Courses</a>
                    <?php elseif ($loggedIn): ?>
                        <form method="post" action="/bundle/purchase-handler.php" style="display:inline;">
                            <input type="hidden" name="course_id" value="1">
                            <input type="hidden" name="price" value="<?php echo $proPrice; ?>">
                            <button type="submit" class="btn btn-primary plan-button">Start Pro Plan</button>
                        </form>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary plan-button">Start Pro Plan</a>
                    <?php endif; ?>
                </div>

                <!-- Premium Plan -->
                <div class="pricing-card">
                    <div class="plan-header">
                        <h3>Premium</h3>
                        <div class="plan-price">
                            <span class="currency">₹</span>
                            <span class="amount" data-monthly="<?php echo $premiumPrice; ?>" data-yearly="<?php echo round($premiumPrice * 0.8); ?>"><?php echo $premiumPrice; ?></span>
                            <span class="period">/month</span>
                        </div>
                        <p>For professionals and entrepreneurs</p>
                    </div>
                    
                    <div class="plan-features">
                        <div class="feature">✓ All Pro features</div>
                        <div class="feature">✓ 1-on-1 monthly mentorship</div>
                        <div class="feature">✓ Priority support</div>
                        <div class="feature">✓ Advanced affiliate program</div>
                        <div class="feature">✓ Custom learning paths</div>
                        <div class="feature">✓ Industry expert access</div>
                        <div class="feature">✓ Career guidance sessions</div>
                        <div class="feature">✓ LinkedIn certificate integration</div>
                    </div>
                    
                    <?php if ($premiumPurchased): ?>
                        <a href="user-dashboard/my-courses.php" class="btn btn-primary plan-button">View in My Courses</a>
                    <?php elseif ($loggedIn): ?>
                        <form method="post" action="/bundle/purchase-handler.php" style="display:inline;">
                            <input type="hidden" name="course_id" value="2">
                            <input type="hidden" name="price" value="<?php echo $premiumPrice; ?>">
                            <button type="submit" class="btn btn-primary plan-button">Start Premium</button>
                        </form>
                    <?php else: ?>
                        <a href="login-Sign-Up1.php" class="btn btn-primary plan-button">Start Premium</a>
                    <?php endif; ?>
                </div>

                <!-- Enterprise Plan -->
                <div class="pricing-card">
                    <div class="plan-header">
                        <h3>Enterprise</h3>
                        <div class="plan-price">
                            <span class="currency">$</span>
                            <span class="amount">99</span>
                            <span class="period">/user/month</span>
                        </div>
                        <p>For teams and organizations</p>
                    </div>
                    
                    <div class="plan-features">
                        <div class="feature">✓ All Premium features</div>
                        <div class="feature">✓ Team management dashboard</div>
                        <div class="feature">✓ Custom branding</div>
                        <div class="feature">✓ Advanced analytics</div>
                        <div class="feature">✓ API access</div>
                        <div class="feature">✓ Dedicated account manager</div>
                        <div class="feature">✓ Custom integrations</div>
                        <div class="feature">✓ SLA guarantee</div>
                    </div>
                    
                    <button class="btn btn-outline plan-button">Contact Sales</button>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="faq-section">
                <h2>Frequently Asked Questions</h2>
                <div class="faq-grid">
                    <div class="faq-item">
                        <h4>Can I change plans anytime?</h4>
                        <p>Yes, you can upgrade or downgrade your plan at any time. Changes will be reflected in your next billing cycle.</p>
                    </div>
                    <div class="faq-item">
                        <h4>Is there a free trial?</h4>
                        <p>Yes, all paid plans come with a 14-day free trial. No credit card required to start.</p>
                    </div>
                    <div class="faq-item">
                        <h4>What payment methods do you accept?</h4>
                        <p>We accept all major credit cards, PayPal, and bank transfers for enterprise plans.</p>
                    </div>
                    <div class="faq-item">
                        <h4>Do you offer student discounts?</h4>
                        <p>Yes, we offer 50% discount for students with valid student ID verification.</p>
                    </div>
                    <div class="faq-item">
                        <h4>Can I cancel anytime?</h4>
                        <p>Absolutely. You can cancel your subscription at any time and continue using the service until the end of your billing period.</p>
                    </div>
                    <div class="faq-item">
                        <h4>Do certificates cost extra?</h4>
                        <p>No, course completion certificates are included in all plans, even the free plan.</p>
                    </div>
                </div>
            </div>

            <!-- Money Back Guarantee -->
            <div class="guarantee-section">
                <div class="guarantee-content">
                    <div class="guarantee-icon">🛡️</div>
                    <h3>30-Day Money Back Guarantee</h3>
                    <p>Not satisfied with your plan? Get a full refund within 30 days of purchase, no questions asked.</p>
                </div>
            </div>

            <!-- Feature Comparison -->
            <div class="comparison-section">
                <h2>Feature Comparison</h2>
                <div class="comparison-table-container">
                    <table class="comparison-table">
                        <thead>
                            <tr>
                                <th>Features</th>
                                <th>Free</th>
                                <th>Pro</th>
                                <th>Premium</th>
                                <th>Enterprise</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Free Courses</td>
                                <td>✓</td>
                                <td>✓</td>
                                <td>✓</td>
                                <td>✓</td>
                            </tr>
                            <tr>
                                <td>Premium Courses</td>
                                <td>✗</td>
                                <td>✓</td>
                                <td>✓</td>
                                <td>✓</td>
                            </tr>
                            <tr>
                                <td>Certificates</td>
                                <td>Basic</td>
                                <td>Enhanced</td>
                                <td>Professional</td>
                                <td>Custom</td>
                            </tr>
                            <tr>
                                <td>Community Access</td>
                                <td>Basic</td>
                                <td>Full</td>
                                <td>VIP</td>
                                <td>Private</td>
                            </tr>
                            <tr>
                                <td>Mentorship</td>
                                <td>✗</td>
                                <td>✗</td>
                                <td>1hr/month</td>
                                <td>Unlimited</td>
                            </tr>
                            <tr>
                                <td>Priority Support</td>
                                <td>✗</td>
                                <td>✗</td>
                                <td>✓</td>
                                <td>✓</td>
                            </tr>
                            <tr>
                                <td>Affiliate Program</td>
                                <td>✗</td>
                                <td>Basic</td>
                                <td>Advanced</td>
                                <td>White-label</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>EduPlatform</h3>
                    <p>Empowering learners worldwide with quality education and earning opportunities.</p>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <a href="courses.php">Courses</a>
                    <a href="about.php">About Us</a>
                    <a href="pricing.php">Pricing</a>
                    <a href="affiliate.php">Affiliate Program</a>
                </div>
                <div class="footer-section">
                    <h4>Support</h4>
                    <a href="contact.php">Contact Us</a>
                    <a href="privacy.php">Privacy Policy</a>
                    <a href="terms.php">Terms & Conditions</a>
                </div>
                <div class="footer-section">
                    <h4>Connect</h4>
                    <p>Follow us on social media</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 EduPlatform. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const billingToggle = document.getElementById('billingToggle');
            const monthlyLabel = document.getElementById('monthlyLabel');
            const yearlyLabel = document.getElementById('yearlyLabel');
            const amounts = document.querySelectorAll('.amount[data-monthly]');
            let isYearly = false;

            billingToggle.addEventListener('click', function() {
                isYearly = !isYearly;
                billingToggle.classList.toggle('active');
                
                if (isYearly) {
                    monthlyLabel.classList.remove('active');
                    yearlyLabel.classList.add('active');
                    amounts.forEach(amount => {
                        amount.textContent = amount.dataset.yearly;
                    });
                } else {
                    monthlyLabel.classList.add('active');
                    yearlyLabel.classList.remove('active');
                    amounts.forEach(amount => {
                        amount.textContent = amount.dataset.monthly;
                    });
                }
            });

            // Plan selection - only for button elements (Free, Enterprise)
            const planButtons = document.querySelectorAll('button.plan-button');
            planButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault(); // Prevent default

                    const planName = this.closest('.pricing-card').querySelector('h3').textContent;
                    const amount = this.closest('.pricing-card').querySelector('.amount').textContent;

                    if (planName === 'Free') {
                        window.location.href = 'signup';
                    } else if (planName === 'Enterprise') {
                        window.location.href = 'contact?plan=enterprise';
                    } else {
                        // Assume course_id based on plan
                        let courseId = 1; // Default
                        if (planName === 'Pro') courseId = 1;
                        else if (planName === 'Premium') courseId = 2;

                        // Redirect to payment
                        window.location.href = `payment.php?course_id=${courseId}&price=${amount}`;
                    }
                });
            });
        });
    </script>

    <style>
        .billing-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            margin-top: 2rem;
            position: relative;
        }

        .billing-toggle span {
            font-weight: 600;
            color: rgba(255,255,255,0.7);
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .billing-toggle span.active {
            color: white;
        }

        .toggle-switch {
            width: 60px;
            height: 30px;
            background: rgba(255,255,255,0.3);
            border-radius: 15px;
            position: relative;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .toggle-slider {
            width: 26px;
            height: 26px;
            background: white;
            border-radius: 50%;
            position: absolute;
            top: 2px;
            left: 2px;
            transition: transform 0.3s ease;
        }

        .toggle-switch.active .toggle-slider {
            transform: translateX(30px);
        }

        .savings-badge {
            background: #10B981;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            position: absolute;
            right: -60px;
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 5rem;
        }

        .pricing-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            position: relative;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .pricing-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .pricing-card.popular {
            border: 3px solid #3B82F6;
            transform: scale(1.05);
        }

        .pricing-card.popular:hover {
            transform: scale(1.05) translateY(-10px);
        }

        .popular-badge {
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, #3B82F6, #8B5CF6);
            color: white;
            padding: 0.5rem 2rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .plan-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .plan-header h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #1F2937;
        }

        .plan-price {
            display: flex;
            align-items: baseline;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .currency {
            font-size: 1.5rem;
            color: #6B7280;
        }

        .amount {
            font-size: 3rem;
            font-weight: 700;
            color: #1F2937;
        }

        .period {
            font-size: 1rem;
            color: #6B7280;
        }

        .plan-header p {
            color: #6B7280;
        }

        .plan-features {
            margin-bottom: 2rem;
        }

        .feature {
            padding: 0.75rem 0;
            border-bottom: 1px solid #F3F4F6;
            color: #1F2937;
        }

        .feature:last-child {
            border-bottom: none;
        }

        .feature.disabled {
            color: #9CA3AF;
        }

        .plan-button {
            width: 100%;
            padding: 1rem;
            font-weight: 600;
        }

        .faq-section {
            margin: 5rem 0;
        }

        .faq-section h2 {
            text-align: center;
            margin-bottom: 3rem;
            font-size: 2.5rem;
        }

        .faq-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .faq-item {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .faq-item h4 {
            margin-bottom: 1rem;
            color: #1F2937;
        }

        .faq-item p {
            color: #6B7280;
            line-height: 1.6;
        }

        .guarantee-section {
            background: linear-gradient(135deg, #10B981, #059669);
            color: white;
            padding: 3rem;
            border-radius: 20px;
            text-align: center;
            margin: 3rem 0;
        }

        .guarantee-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .guarantee-content h3 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .comparison-section {
            margin: 5rem 0;
        }

        .comparison-section h2 {
            text-align: center;
            margin-bottom: 3rem;
            font-size: 2.5rem;
        }

        .comparison-table-container {
            overflow-x: auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .comparison-table {
            width: 100%;
            border-collapse: collapse;
        }

        .comparison-table th,
        .comparison-table td {
            padding: 1rem;
            text-align: center;
            border-bottom: 1px solid #E5E7EB;
        }

        .comparison-table th {
            background: #F9FAFB;
            font-weight: 700;
            color: #1F2937;
        }

        .comparison-table td:first-child {
            text-align: left;
            font-weight: 600;
        }

        .comparison-table tr:hover {
            background: #F9FAFB;
        }

        @media (max-width: 768px) {
            .savings-badge {
                position: static;
                margin-left: 1rem;
            }
            
            .pricing-card.popular {
                transform: none;
            }
            
            .pricing-card.popular:hover {
                transform: translateY(-10px);
            }
        }
    </style>
</body>
</html>