<?php
session_start();

// Database connection
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'krijoweb_db';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Lidhja me databazën dështoi: " . $conn->connect_error);
}

// Handle Order Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_order'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $package = $conn->real_escape_string($_POST['package']);
    $project_type = $conn->real_escape_string($_POST['project_type']);
    $message = $conn->real_escape_string($_POST['message']);
    $deadline = !empty($_POST['deadline']) ? $_POST['deadline'] : NULL;
    
    $sql = "INSERT INTO orders (name, email, phone, package, project_type, message, deadline) 
            VALUES ('$name', '$email', '$phone', '$package', '$project_type', '$message', '$deadline')";
    
    if ($conn->query($sql)) {
        $_SESSION['message'] = "Porosia u dërgua me sukses!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Gabim gjatë dërgimit!";
        $_SESSION['message_type'] = "error";
    }
    header("Location: index.php");
    exit();
}

// Handle Contact Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_contact'])) {
    $name = $conn->real_escape_string($_POST['contact_name']);
    $email = $conn->real_escape_string($_POST['contact_email']);
    $message = $conn->real_escape_string($_POST['contact_message']);
    
    $sql = "INSERT INTO contacts (name, email, message) VALUES ('$name', '$email', '$message')";
    
    if ($conn->query($sql)) {
        $_SESSION['message'] = "Mesazhi u dërgua me sukses!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Gabim gjatë dërgimit!";
        $_SESSION['message_type'] = "error";
    }
    header("Location: index.php");
    exit();
}

// Get night mode preference from cookie
$night_mode = isset($_COOKIE['night_mode']) && $_COOKIE['night_mode'] == 'enabled';
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="KrijoWeb.tech - Zhvillim profesional i faqeve web">
    <title>KrijoWeb | Zhvillim Profesional Web</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="./css/style.css">
</head>
<body class="<?php echo $night_mode ? 'night-mode' : ''; ?>">
    <?php if(isset($_SESSION['message'])): ?>
    <div class="notification-bar">
        <div class="notification" style="background: <?php echo $_SESSION['message_type'] == 'success' ? '#10b981' : '#ef4444'; ?>;">
            <i class="fas <?php echo $_SESSION['message_type'] == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
            <?php echo $_SESSION['message']; unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
        </div>
    </div>
    <script>setTimeout(function(){ var n = document.querySelector('.notification-bar'); if(n) n.remove(); }, 5000);</script>
    <?php endif; ?>

    <!-- Night Mode Toggle -->
    <button class="night-mode-toggle" onclick="toggleNightMode()">
        <i class="fas fa-moon"></i>
    </button>

    <!-- Chatbot Widget -->
    <div class="chatbot-widget">
        <div class="chatbot-toggle" onclick="toggleChatbot()">
            <i class="fas fa-comment-dots"></i>
        </div>
        <div class="chatbot-container" id="chatbotContainer">
            <div class="chatbot-header">
                <h3><i class="fas fa-robot"></i> Asistenti Virtual</h3>
                <select class="lang-select" id="langSelect" onchange="changeLanguage()">
                    <option value="sq">🇦🇱 Shqip</option>
                    <option value="en">🇬🇧 English</option>
                </select>
                <button class="close-chat" onclick="toggleChatbot()"><i class="fas fa-times"></i></button>
            </div>
            <div class="chatbot-messages" id="chatMessages">
                <div class="message bot-message" id="welcomeMsg">Përshëndetje! 👋 Si mund t'ju ndihmoj sot?</div>
            </div>
            <div class="quick-buttons">
                <button class="quick-btn" onclick="sendQuickMessage('cmimet')">💰 Çmimet</button>
                <button class="quick-btn" onclick="sendQuickMessage('shefbimet')">💻 Shërbimet</button>
                <button class="quick-btn" onclick="sendQuickMessage('kontakt')">📞 Kontakt</button>
                <button class="quick-btn" onclick="sendQuickMessage('porosit')">📦 Porosit</button>
                <button class="quick-btn" onclick="sendQuickMessage('afati')">⏰ Afati</button>
                <button class="quick-btn" onclick="sendQuickMessage('pagesa')">💳 Pagesa</button>
                <button class="quick-btn" onclick="sendQuickMessage('portfolio')">🖼️ Portfolio</button>
            </div>
            <div class="chatbot-footer">
                <input type="text" id="chatInput" placeholder="Shkruani mesazhin..." onkeypress="if(event.key==='Enter') sendMessage()">
                <button onclick="sendMessage()"><i class="fas fa-paper-plane"></i></button>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="header">
        <nav class="navbar">
            <div class="logo"><a href="#home">Krijo<span style="color:#8b5cf6;">Web</span></a></div>
            <ul class="nav-menu">
                <li><a href="#home">Kryefaqja</a></li>
                <li><a href="#services">Shërbimet</a></li>
                <li><a href="#packages">Pakot</a></li>
                <li><a href="#portfolio">Projektet</a></li>
                <li><a href="#order">Porosit</a></li>
                <li><a href="#contact">Kontakt</a></li>
            </ul>
            <div class="hamburger"><span></span><span></span><span></span></div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Krijo <span style="color:#ffd700;">Web</span> Profesional</h1>
            <p>Zhvillim faqesh web moderne, responsive dhe të optimizuara për biznesin tuaj</p>
            <div class="hero-buttons">
                <a href="#order" class="btn btn-primary">Porosit Tani</a>
                <a href="#portfolio" class="btn btn-secondary">Shiko Projektet</a>
            </div>
        </div>
        <div class="hero-stats">
            <div class="stat"><h3>24/7</h3><p>Support</p></div>
        </div>
    </section>

    <!-- Services -->
    <section id="services" class="services">
        <div class="container">
            <h2 class="section-title">Shërbimet Tona</h2>
            <p class="section-subtitle">Çfarë ofrojmë për ju</p>
            <div class="services-grid">
                <div class="service-card"><i class="fas fa-code"></i><h3>Web Development</h3><p>Faqe web të personalizuara</p></div>
                <div class="service-card"><i class="fas fa-mobile-alt"></i><h3>Responsive Design</h3><p>Faqe për të gjitha pajisjet</p></div>
                <div class="service-card"><i class="fas fa-database"></i><h3>Database Integration</h3><p>Integrim me MySQL</p></div>
                <div class="service-card"><i class="fas fa-shopping-cart"></i><h3>E-Commerce</h3><p>Dyqane online</p></div>
                <div class="service-card"><i class="fas fa-chart-line"></i><h3>SEO Optimization</h3><p>Optimizim për Google</p></div>
                <div class="service-card"><i class="fas fa-headset"></i><h3>24/7 Support</h3><p>Mbështetje të vazhdueshme</p></div>
            </div>
        </div>
    </section>

    <!-- Packages -->
    <section id="packages" class="packages">
        <div class="container">
            <h2 class="section-title">Pakot e Çmimeve</h2>
            <p class="section-subtitle">Zgjidh pakon që i përshtatet nevojave tuaja</p>
            <div class="packages-grid">
                <div class="package-card">
                    <div class="package-header"><h3>Basic</h3><div class="price">€100</div><small>Një herë</small></div>
                    <ul class="package-features">
                        <li><i class="fas fa-check"></i> 3-5 faqe</li>
                        <li><i class="fas fa-check"></i> Responsive Design</li>
                        <li><i class="fas fa-check"></i> Kontakt Form</li>
                        <li><i class="fas fa-times"></i> Database</li>
                        <li><i class="fas fa-times"></i> E-Commerce</li>
                    </ul>
                    <a href="#order" class="btn-package" data-package="Basic">Porosit Tani</a>
                </div>
                <div class="package-card popular">
                    <div class="popular-badge">🔥 Më i Popullarizuar</div>
                    <div class="package-header"><h3>Professional</h3><div class="price">€200</div><small>Një herë</small></div>
                    <ul class="package-features">
                        <li><i class="fas fa-check"></i> 8-12 faqe</li>
                        <li><i class="fas fa-check"></i> Responsive Design</li>
                        <li><i class="fas fa-check"></i> Database Integration</li>
                        <li><i class="fas fa-check"></i> SEO Advanced</li>
                        <li><i class="fas fa-times"></i> E-Commerce</li>
                    </ul>
                    <a href="#order" class="btn-package" data-package="Professional">Porosit Tani</a>
                </div>
                <div class="package-card">
                    <div class="package-header"><h3>Enterprise</h3><div class="price">€350+</div><small>Nisja</small></div>
                    <ul class="package-features">
                        <li><i class="fas fa-check"></i> Unlimited faqe</li>
                        <li><i class="fas fa-check"></i> Full Custom Design</li>
                        <li><i class="fas fa-check"></i> E-Commerce</li>
                        <li><i class="fas fa-check"></i> 24/7 Support</li>
                        <li><i class="fas fa-check"></i> Custom Features</li>
                    </ul>
                    <a href="#order" class="btn-package" data-package="Enterprise">Porosit Tani</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Order Form -->
    <section id="order" class="order">
        <div class="container">
            <h2 class="section-title">Porosit Projektin Tënd</h2>
            <p class="section-subtitle">Plotëso formularin dhe ne do të kthehemi përgjigje brenda 24 orëve</p>
            <form method="POST" class="order-form">
                <div class="form-group"><label>Emri i plotë</label><input type="text" name="name" required placeholder="Shkruani emrin tuaj"></div>
                <div class="form-group"><label>Email</label><input type="email" name="email" required placeholder="example@email.com"></div>
                <div class="form-group"><label>Telefoni</label><input type="tel" name="phone" required placeholder="+383 XX XXX XXX"></div>
                <div class="form-group">
                    <label>Pako e zgjedhur</label>
                    <select name="package" id="packageSelect" required>
                        <option value="Basic">Basic - €100</option>
                        <option value="Professional">Professional - €200</option>
                        <option value="Enterprise">Enterprise - €350+</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Lloji i projektit</label>
                    <select name="project_type" required>
                        <option value="Corporate">Faqe Korporative</option>
                        <option value="Ecommerce">Dyqan Online</option>
                        <option value="Portfolio">Portfolio Personal</option>
                        <option value="Blog">Blog</option>
                        <option value="Custom">Custom / Tjera</option>
                    </select>
                </div>
                <div class="form-group"><label>Përshkrimi i projektit</label><textarea name="message" rows="5" required placeholder="Përshkruani projektin tuaj në detaje..."></textarea></div>
                <div class="form-group"><label>Afati i dëshiruar (opsional)</label><input type="date" name="deadline"></div>
                <button type="submit" name="submit_order" class="btn btn-primary" style="width:100%">Dërgo Porosinë</button>
            </form>
        </div>
    </section>

    <!-- Portfolio -->
    <section id="portfolio" class="portfolio">
        <div class="container">
            <h2 class="section-title">Portfolio</h2>
            <p class="section-subtitle">Disa nga projektet tona të fundit</p>
            <div class="portfolio-grid">
                <div class="portfolio-item">
                    <div class="portfolio-image"><img src="./img/studio (3).png" alt="QR Code Platform"></div>
                    <div class="portfolio-overlay"><a href="https://cozy-cucurucho-f08c7c.netlify.app/" target="_blank" class="portfolio-btn">Shiko Projektin</a></div>
                    <div class="portfolio-info"><h3>QR-CODE Platform</h3><p>Platformë për krijimin e kodeve QR</p></div>
                </div>
                <div class="portfolio-item">
                    <div class="portfolio-image"><img src="./img/ChatGPT Image May 3, 2026, 06_37_36 PM.png" alt="Namaz Platform"></div>
                    <div class="portfolio-overlay"><a href="https://shikonamazin.netlify.app/" target="_blank" class="portfolio-btn">Shiko Projektin</a></div>
                    <div class="portfolio-info"><h3>Namaz Platform</h3><p>Faqe profesionale për namazin</p></div>
                </div>
                <div class="portfolio-item">
                    <div class="portfolio-image"><img src="./img/studio (1).png" alt="Amari Studio"></div>
                    <div class="portfolio-overlay"><a href="https://amar1photography.netlify.app/" target="_blank" class="portfolio-btn">Shiko Projektin</a></div>
                    <div class="portfolio-info"><h3>Amari Studio</h3><p>Website për fotografi</p></div>
                </div>
                <div class="portfolio-item">
                    <div class="portfolio-image"><img src="./img/studio (2).png" alt="Amari Bishi"></div>
                    <div class="portfolio-overlay"><a href="https://amaribishi.netlify.app/" target="_blank" class="portfolio-btn">Shiko Projektin</a></div>
                    <div class="portfolio-info"><h3>Amari Bishi</h3><p>Portfolio Personal</p></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title">Kontakti</h2>
            <p class="section-subtitle">Na shkruani për çdo pyetje, ne jemi këtu për ju</p>
            
            <div class="contact-wrapper">
                <!-- Contact Info Cards -->
                <div class="contact-info-cards">
                    <div class="info-card">
                        <div class="info-icon"><i class="fas fa-envelope"></i></div>
                        <div class="info-content">
                            <h4>Email</h4>
                            <p>info@krijoweb.com</p>
                            <a href="mailto:info@krijoweb.com" class="info-link">Dërgo email <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="info-card">
                        <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                        <div class="info-content">
                            <h4>Telefoni</h4>
                            <p>+383 XX XXX XXX</p>
                            <a href="tel:+383XXXXXXXXX" class="info-link">Na thirrni <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="info-card">
                        <div class="info-icon"><i class="fab fa-whatsapp"></i></div>
                        <div class="info-content">
                            <h4>WhatsApp</h4>
                            <p>+383 XX XXX XXX</p>
                            <a href="https://wa.me/383XXXXXXXXX" class="info-link">Dërgo mesazh <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="info-card">
                        <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="info-content">
                            <h4>Adresa</h4>
                            <p>Prishtinë, Kosovë</p>
                            <a href="#" class="info-link">Shiko mapën <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Form & Working Hours -->
                <div class="contact-main">
                    <div class="contact-form-container">
                        <div class="form-header">
                            <h3><i class="fas fa-paper-plane"></i> Na dërgoni një mesazh</h3>
                            <p>Plotësoni formularin dhe ne do t'ju përgjigjemi sa më shpejt</p>
                        </div>
                        <form method="POST" class="contact-form-new">
                            <div class="form-row">
                                <div class="form-group">
                                    <label><i class="fas fa-user"></i> Emri juaj</label>
                                    <input type="text" name="contact_name" required placeholder="Shkruani emrin tuaj">
                                </div>
                                <div class="form-group">
                                    <label><i class="fas fa-envelope"></i> Email</label>
                                    <input type="email" name="contact_email" required placeholder="email@example.com">
                                </div>
                            </div>
                            <div class="form-group full-width">
                                <label><i class="fas fa-comment"></i> Mesazhi</label>
                                <textarea name="contact_message" rows="5" required placeholder="Përshkruani pyetjen ose kërkesën tuaj..."></textarea>
                            </div>
                            <button type="submit" name="submit_contact" class="btn-submit">
                                <span>Dërgo Mesazhin</span>
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </form>
                    </div>
                    
                    <div class="working-hours">
                        <h3><i class="fas fa-clock"></i> Orari i punës </h3>
                        <div class="hours-list">
                            <div class="hour-item"><span class="day">E Hënë - E Premte</span><span class="time">09:00 - 17:00</span></div>
                            <div class="hour-item"><span class="day">E Shtunë</span><span class="time">09:00 - 13:00</span></div>
                            <div class="hour-item"><span class="day">E Dielë</span><span class="time">Mbyllur</span></div>
                        </div>
                        <div class="response-time"><i class="fas fa-clock"></i><span>Përgjigjemi brenda 24 orëve</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo"><h3>Krijo<span class="highlight">Web</span>.tech</h3><p>Krijime profesionale web</p></div>
                <div class="footer-links"><h4>Linqe të shpejta</h4><ul><li><a href="#home">Kryefaqja</a></li><li><a href="#services">Shërbimet</a></li><li><a href="#packages">Pakot</a></li><li><a href="#order">Porosit</a></li></ul></div>
                <div class="footer-social"><h4>Rrjetet sociale</h4><div class="social-icons"><a href="#"><i class="fab fa-facebook-f"></i></a><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-linkedin-in"></i></a><a href="#"><i class="fab fa-github"></i></a></div></div>
            </div>
            <div class="footer-bottom"><p>&copy; <?php echo date('Y'); ?> KrijoWeb.tech - Të gjitha të drejtat e rezervuara</p></div>
        </div>
    </footer>

    <script>
        // Mobile menu
        const hamburger = document.querySelector('.hamburger');
        const navMenu = document.querySelector('.nav-menu');
        if(hamburger) {
            hamburger.addEventListener('click', () => {
                hamburger.classList.toggle('active');
                navMenu.classList.toggle('active');
            });
        }
        document.querySelectorAll('.nav-menu a').forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                navMenu.classList.remove('active');
            });
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if(target) target.scrollIntoView({ behavior: 'smooth' });
            });
        });

        // Package selection
        document.querySelectorAll('.btn-package').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const packageName = this.getAttribute('data-package');
                if(packageName) document.getElementById('packageSelect').value = packageName;
                document.getElementById('order').scrollIntoView({ behavior: 'smooth' });
            });
        });

        // Night mode
        function toggleNightMode() {
            const body = document.body;
            const btnIcon = document.querySelector('.night-mode-toggle i');
            if(body.classList.contains('night-mode')) {
                body.classList.remove('night-mode');
                document.cookie = "night_mode=disabled; path=/";
                btnIcon.className = 'fas fa-moon';
            } else {
                body.classList.add('night-mode');
                document.cookie = "night_mode=enabled; path=/";
                btnIcon.className = 'fas fa-sun';
            }
        }
        if(document.body.classList.contains('night-mode')) {
            document.querySelector('.night-mode-toggle i').className = 'fas fa-sun';
        }

        // Chatbot translations
        const translations = {
            sq: {
                welcome: "Përshëndetje! 👋 Si mund t'ju ndihmoj sot?",
                prices: "💰 Çmimet tona janë:\n• Paketa Basic: €100\n• Paketa Professional: €200\n• Paketa Enterprise: €350+\n\nÇmimet përfshijnë dizajn dhe zhvillim të plotë!",
                services: "💻 Ne ofrojmë këto shërbime:\n• Web Development\n• Responsive Design\n• Database Integration\n• E-Commerce\n• SEO Optimization\n• 24/7 Support",
                contact: "📞 Na kontaktoni në:\n• Email: info@krijoweb.com\n• Telefon: +383 XX XXX XXX\n• WhatsApp: +383 XX XXX XXX\n\nOse plotësoni formularin e kontaktit!",
                order: "📦 Për të porositur, plotësoni formularin në seksionin 'Porosit'. Ne ju përgjigjemi brenda 24 orëve!",
                deadline: "⏰ Afati standard është 7-14 ditë pune, por mund të biem dakord për afate më të shpejta.",
                payment: "💳 Pagesa mund të bëhet me transfertë bankare, PayPal ose para në dorë. Kërkohet 30% paradhënie.",
                portfolio: "🖼️ Shikoni projektet tona në seksionin 'Projektet'!",
                default: "Faleminderit për mesazhin! 🎉 Ekipi ynë do t'ju përgjigjet sa më shpejt."
            },
            en: {
                welcome: "Hello! 👋 How can I help you today?",
                prices: "💰 Our prices:\n• Basic Package: €100\n• Professional Package: €200\n• Enterprise Package: €350+\n\nPrices include full design and development!",
                services: "💻 We offer:\n• Web Development\n• Responsive Design\n• Database Integration\n• E-Commerce\n• SEO Optimization\n• 24/7 Support",
                contact: "📞 Contact us:\n• Email: info@krijoweb.com\n• Phone: +383 XX XXX XXX\n• WhatsApp: +383 XX XXX XXX",
                order: "📦 To place an order, fill out the form in the 'Order' section. We'll respond within 24 hours!",
                deadline: "⏰ Standard deadline is 7-14 business days.",
                payment: "💳 Payment via bank transfer, PayPal, or cash. 30% advance required.",
                portfolio: "🖼️ View our projects in the 'Projects' section!",
                default: "Thank you for your message! 🎉 Our team will respond shortly."
            }
        };

        let currentLang = 'sq';

        function changeLanguage() {
            const select = document.getElementById('langSelect');
            currentLang = select.value;
            const welcomeMsg = document.getElementById('welcomeMsg');
            if(welcomeMsg) welcomeMsg.textContent = translations[currentLang].welcome;
        }

        function toggleChatbot() {
            const container = document.getElementById('chatbotContainer');
            container.classList.toggle('active');
        }

        function sendQuickMessage(type) {
            let response = '';
            switch(type) {
                case 'cmimet': response = translations[currentLang].prices; break;
                case 'shefbimet': response = translations[currentLang].services; break;
                case 'kontakt': response = translations[currentLang].contact; break;
                case 'porosit': response = translations[currentLang].order; break;
                case 'afati': response = translations[currentLang].deadline; break;
                case 'pagesa': response = translations[currentLang].payment; break;
                case 'portfolio': response = translations[currentLang].portfolio; break;
                default: response = translations[currentLang].default;
            }
            addMessage(response, 'bot');
        }

        function sendMessage() {
            const input = document.getElementById('chatInput');
            const message = input.value.trim();
            if(message === '') return;
            addMessage(message, 'user');
            input.value = '';
            setTimeout(() => {
                let response = translations[currentLang].default;
                const msg = message.toLowerCase();
                if(msg.includes('çmim') || msg.includes('price')) response = translations[currentLang].prices;
                else if(msg.includes('shërbim') || msg.includes('service')) response = translations[currentLang].services;
                else if(msg.includes('kontakt')) response = translations[currentLang].contact;
                else if(msg.includes('porosit')) response = translations[currentLang].order;
                else if(msg.includes('afat')) response = translations[currentLang].deadline;
                else if(msg.includes('pages')) response = translations[currentLang].payment;
                else if(msg.includes('portfolio')) response = translations[currentLang].portfolio;
                addMessage(response, 'bot');
            }, 500);
        }

        function addMessage(text, sender) {
            const messagesDiv = document.getElementById('chatMessages');
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${sender === 'bot' ? 'bot-message' : 'user-message'}`;
            messageDiv.textContent = text;
            messagesDiv.appendChild(messageDiv);
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        }

        document.addEventListener('click', function(event) {
            const container = document.getElementById('chatbotContainer');
            const toggle = document.querySelector('.chatbot-toggle');
            if(container && container.classList.contains('active') && !container.contains(event.target) && !toggle.contains(event.target)) {
                container.classList.remove('active');
            }
        });
    </script>
</body>
</html>