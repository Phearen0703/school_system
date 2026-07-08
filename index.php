<?php 
    include $_SERVER['DOCUMENT_ROOT']."/school_system/admin/config.php";

    $hero_section = $conn->query("SELECT * FROM hero_section WHERE id = '1' LIMIT 1")->fetch_assoc();

    $query = $conn->query("SELECT * FROM system_stats WHERE id = 1");
    $stats = $query->fetch_assoc();



?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>សាកលវិទ្យាល័យ ជើងមេឃសកល | Global Horizon University</title>
    <!-- Google Fonts for Khmer -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $url?>assets/css/style.css">
</head>
<body>

    <!-- Header -->
    <header class="header">
        <div class="container nav">
            <a href="index.html" class="logo">
                <i class="fa-solid fa-graduation-cap"></i> GHU
            </a>
            
            <nav class="nav-links">
                <a href="#home">ទំព័រដើម</a>
                <a href="academics.html">ការសិក្សា</a>
                <a href="admissions.html">ការចុះឈ្មោះ</a>
                <a href="contact.html">ទំនាក់ទំនង</a>
                <a href="login.html" class="btn btn-outline" style="padding: 0.5rem 1rem;">ចូលផ្ទាំងគ្រប់គ្រង</a>
            </nav>

            <button class="mobile-menu-btn">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container hero-content">
            <div class="hero-text animate-up">
                <h1 style="line-height: 1.5;"><?php echo $hero_section['hero_title'] ?>។</h1>
                <p><?php echo $hero_section['hero_subtitle'] ?></p>
                <div class="hero-buttons">
                    <a href="#programs" class="btn btn-primary">ស្វែងយល់ពីកម្មវិធី</a>
                    <a href="admissions.html" class="btn btn-secondary">ដាក់ពាក្យឥឡូវនេះ</a>
                </div>
            </div>
            <div class="hero-image animate-up" style="animation-delay: 0.2s;">
                <img src="<?php echo $url."assets/image/".$hero_section['image'] ?>" alt="Students on campus">
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container stats-grid">
            <div class="stat-item">
                <h3><?php echo htmlspecialchars($stats['active_students']); ?></h3>
                <p>សិស្សកំពុងសិក្សា</p>
            </div>
            <div class="stat-item">
                <h3><?php echo htmlspecialchars($stats['academic_programs']); ?></h3>
                <p>កម្មវិធីសិក្សា</p>
            </div>
            <div class="stat-item">
                <h3><?php echo htmlspecialchars($stats['employment_rate']); ?></h3>
                <p>អត្រាទទួលបានការងារ</p>
            </div>
            <div class="stat-item">
                <h3><?php echo htmlspecialchars($stats['international_partners']); ?></h3>
                <p>ដៃគូអន្តរជាតិ</p>
            </div>
        </div>
    </section>

    <!-- Featured Programs Section -->
    <section id="programs" class="programs container">
        <div class="text-center">
            <h2 class="section-title">ស្វែងយល់ពីកម្មវិធីសិក្សារបស់យើង</h2>
            <p class="section-subtitle">ជ្រើសរើសពីកម្មវិធីថ្នាក់បរិញ្ញាបត្រ អនុបណ្ឌិត និងបណ្ឌិតជាង ១២០ ដែលរៀបចំឡើងដើម្បីជំរុញចំណង់ចំណូលចិត្ត និងភាពជោគជ័យក្នុងអាជីពរបស់អ្នក។</p>
        </div>

        <div class="programs-grid">
            <!-- Program 1 -->
            <div class="program-card">
                <div class="program-img">
                    <span class="program-tag">បច្ចេកវិទ្យា</span>
                    <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Computer Science">
                </div>
                <div class="program-content">
                    <h3>បរិញ្ញាបត្រ វិទ្យាសាស្ត្រកុំព្យូទ័រ</h3>
                    <p>សិក្សាស៊ីជម្រៅលើវិស្វកម្មសូហ្វវែរ បញ្ញាសិប្បនិម្មិត (AI) និងរចនាសម្ព័ន្ធទិន្នន័យ។</p>
                    <a href="program-details.html" class="btn btn-outline" style="width: 100%;">ស្វែងយល់បន្ថែម <i class="fa-solid fa-arrow-right" style="margin-left: 8px;"></i></a>
                </div>
            </div>

            <!-- Program 2 -->
            <div class="program-card">
                <div class="program-img">
                    <span class="program-tag">ពាណិជ្ជកម្ម</span>
                    <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Business Administration">
                </div>
                <div class="program-content">
                    <h3>អនុបណ្ឌិត គ្រប់គ្រងពាណិជ្ជកម្ម</h3>
                    <p>អភិវឌ្ឍជំនាញភាពជាអ្នកដឹកនាំ និងការគិតជាយុទ្ធសាស្ត្រក្នុងបរិយាកាសអាជីវកម្មសកល។</p>
                    <a href="program-details.html" class="btn btn-outline" style="width: 100%;">ស្វែងយល់បន្ថែម <i class="fa-solid fa-arrow-right" style="margin-left: 8px;"></i></a>
                </div>
            </div>

            <!-- Program 3 -->
            <div class="program-card">
                <div class="program-img">
                    <span class="program-tag">សិល្បៈ & រចនា</span>
                    <img src="https://images.unsplash.com/photo-1513364776144-60967b0f800f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Graphic Design">
                </div>
                <div class="program-content">
                    <h3>បរិញ្ញាបត្រ រចនាអន្តរកម្ម</h3>
                    <p>រួមបញ្ចូលភាពច្នៃប្រឌិតជាមួយបច្ចេកវិទ្យាដើម្បីរចនាបទពិសោធន៍អ្នកប្រើប្រាស់ដ៏អស្ចារ្យ។</p>
                    <a href="program-details.html" class="btn btn-outline" style="width: 100%;">ស្វែងយល់បន្ថែម <i class="fa-solid fa-arrow-right" style="margin-left: 8px;"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h2><i class="fa-solid fa-graduation-cap"></i> GHU</h2>
                    <p>ពង្រឹងគំនិត ជំរុញចំណេះដឹង និងផ្លាស់ប្តូរពិភពលោកតាមរយៈការអប់រំ និងការស្រាវជ្រាវ។</p>
                </div>
                <div class="footer-links">
                    <h4>ការសិក្សា</h4>
                    <ul>
                        <li><a href="#">ថ្នាក់បរិញ្ញាបត្រ</a></li>
                        <li><a href="#">ថ្នាក់អនុបណ្ឌិត</a></li>
                        <li><a href="#">ការសិក្សាតាមអនឡាញ</a></li>
                        <li><a href="#">បណ្ណាល័យ</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>ការចុះឈ្មោះ</h4>
                    <ul>
                        <li><a href="#">របៀបដាក់ពាក្យ</a></li>
                        <li><a href="#">តម្លៃសិក្សា</a></li>
                        <li><a href="#">អាហារូបករណ៍</a></li>
                        <li><a href="#">ទស្សនកិច្ចសាលា</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>ទំនាក់ទំនង</h4>
                    <ul>
                        <li><i class="fa-solid fa-location-dot" style="margin-right:8px;"></i> ១២៣ វិថីសាកលវិទ្យាល័យ ទីក្រុង</li>
                        <li><i class="fa-solid fa-phone" style="margin-right:8px;"></i> +855 12 345 678</li>
                        <li><i class="fa-solid fa-envelope" style="margin-right:8px;"></i> info@ghu.edu.kh</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 សាកលវិទ្យាល័យ ជើងមេឃសកល។ រក្សាសិទ្ធិគ្រប់យ៉ាង។</p>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>
