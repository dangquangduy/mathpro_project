<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MathPro - Hệ Thống Toán THPT 10-11-12</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container navbar-container">
            <div class="navbar-brand">
                <span class="logo">
                    <i class="fas fa-square-root-alt logo-icon"></i>MathPro
                </span>
            </div>
            
            <ul class="nav-menu">
                <li class="nav-item"><a href="#" class="nav-link active">Trang chủ</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Khối 10</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Khối 11</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Khối 12</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Đề thi</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Luyện tập</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Kiến thức</a></li>
            </ul>
            
            <div class="navbar-actions">
                <a class="btn btn-secondary" href="login.html">Đăng nhập</a>

                <a class="btn btn-primary" href="login.html">Đăng ký</a>
            </div>
            <button class="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-container">
            <div class="hero-content">
                <h1 class="hero-title">Hệ thống Toán học <span>toàn diện</span> cho THPT</h1>
                <p class="hero-subtitle">
                    MathPro cung cấp giải pháp học Toán hiệu quả cho học sinh từ lớp 10 đến lớp 12 với hệ thống bài giảng, đề thi và luyện tập thông minh.
                </p>
                <div class="hero-buttons">
                    <button class="btn btn-primary btn-lg">Bắt đầu học ngay</button>
                    <button class="btn btn-secondary btn-lg">Tìm hiểu thêm</button>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div>
                            <div class="stat-number">1,200+</div>
                            <div class="stat-label">Bài giảng</div>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div>
                            <div class="stat-number">500+</div>
                            <div class="stat-label">Đề thi</div>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <div class="stat-number">50,000+</div>
                            <div class="stat-label">Học sinh</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1588072432836-e10032774350?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Học sinh học Toán" class="hero-img">
                <div class="hero-pattern"></div>
            </div>
        </div>
    </section>

    <!-- Grade Selection -->
    <section class="grade-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Chọn khối lớp của bạn</h2>
                <p class="section-subtitle">
                    MathPro cung cấp chương trình học được thiết kế riêng cho từng khối lớp, giúp học sinh nắm vững kiến thức và phát triển tư duy Toán học.
                </p>
            </div>
            
            <div class="grade-cards">
                <!-- Grade 10 -->
                <div class="grade-card grade-10">
                    <div class="grade-header">
                        <h3 class="grade-title">Khối 10</h3>
                        <p class="grade-subtitle">Nền tảng Đại số & Hình học</p>
                    </div>
                    <div class="grade-body">
                        <ul class="grade-features">
                            <li class="grade-feature">
                                <i class="fas fa-check-circle"></i>
                                <span>Chương trình Toán 10 cơ bản và nâng cao</span>
                            </li>
                            <li class="grade-feature">
                                <i class="fas fa-check-circle"></i>
                                <span>Mệnh đề, tập hợp, hàm số bậc nhất, bậc hai</span>
                            </li>
                            <li class="grade-feature">
                                <i class="fas fa-check-circle"></i>
                                <span>Hình học phẳng: Vectơ, hệ thức lượng</span>
                            </li>
                            <li class="grade-feature">
                                <i class="fas fa-check-circle"></i>
                                <span>Bất đẳng thức, phương trình, hệ phương trình</span>
                            </li>
                        </ul>
                        <button class="btn btn-primary grade-btn">Khám phá khối 10</button>
                    </div>
                </div>
                
                <!-- Grade 11 -->
                <div class="grade-card grade-11">
                    <div class="grade-header">
                        <h3 class="grade-title">Khối 11</h3>
                        <p class="grade-subtitle">Lượng giác & Đại số tổ hợp</p>
                    </div>
                    <div class="grade-body">
                        <ul class="grade-features">
                            <li class="grade-feature">
                                <i class="fas fa-check-circle"></i>
                                <span>Chương trình Toán 11 cơ bản và nâng cao</span>
                            </li>
                            <li class="grade-feature">
                                <i class="fas fa-check-circle"></i>
                                <span>Hàm số lượng giác và phương trình lượng giác</span>
                            </li>
                            <li class="grade-feature">
                                <i class="fas fa-check-circle"></i>
                                <span>Tổ hợp, xác suất, dãy số, cấp số</span>
                            </li>
                            <li class="grade-feature">
                                <i class="fas fa-check-circle"></i>
                                <span>Giới hạn, đạo hàm và ứng dụng</span>
                            </li>
                        </ul>
                        <button class="btn btn-primary grade-btn">Khám phá khối 11</button>
                    </div>
                </div>
                
                <!-- Grade 12 -->
                <div class="grade-card grade-12">
                    <div class="grade-header">
                        <h3 class="grade-title">Khối 12</h3>
                        <p class="grade-subtitle">Giải tích & Ôn thi THPTQG</p>
                        </div>
                        <div class="grade-body">
                        <ul class="grade-features">
                        <li class="grade-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Chương trình Toán 12 và ôn thi THPT Quốc gia</span>
                        </li>
                        <li class="grade-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Ứng dụng đạo hàm, khảo sát hàm số</span>
                        </li>
                        <li class="grade-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Hàm số mũ, logarit, nguyên hàm, tích phân</span>
                        </li>
                        <li class="grade-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Hình học không gian, phương pháp tọa độ</span>
                        </li>
                        </ul>
                        <button class="btn btn-primary grade-btn">Khám phá khối 12</button>
                        </div>
                        </div>
                        </div>
                        </div>
                        </section>
                        
    <!-- Features Section -->   
     <!-- Features Section -->
<section class="features-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Tính năng nổi bật</h2>
            <p class="section-subtitle">
                MathPro được xây dựng với những tính năng ưu việt giúp việc học Toán trở nên hiệu quả và thú vị hơn bao giờ hết.
            </p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <h3 class="feature-title">Bài giảng video chất lượng</h3>
                <p class="feature-description">
                    Hệ thống bài giảng video được biên soạn bởi giáo viên giỏi, trình bày trực quan, dễ hiểu, bám sát chương trình của Bộ GD&amp;ĐT.
                </p>
                <a href="#" class="btn btn-secondary">Xem thêm</a>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-brain"></i>
                </div>
                <h3 class="feature-title">Hệ thống luyện tập thông minh</h3>
                <p class="feature-description">
                    Công nghệ AI phân tích điểm mạnh, yếu và đề xuất bài tập phù hợp với năng lực của từng học sinh.
                </p>
                <a href="#" class="btn btn-secondary">Xem thêm</a>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <h3 class="feature-title">Ngân hàng đề thi phong phú</h3>
                <p class="feature-description">
                    Tổng hợp đề thi từ các trường THPT, đề thi thử THPTQG, đề thi học kỳ với đáp án và lời giải chi tiết.
                </p>
                <a href="#" class="btn btn-secondary">Xem thêm</a>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3 class="feature-title">Theo dõi tiến độ học tập</h3>
                <p class="feature-description">
                    Hệ thống báo cáo, thống kê chi tiết giúp học sinh và phụ huynh nắm được tiến độ học tập, điểm mạnh cần phát huy.
                </p>
                <a href="#" class="btn btn-secondary">Xem thêm</a>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-question-circle"></i>
                </div>
                <h3 class="feature-title">Giải đáp thắc mắc 24/7</h3>
                <p class="feature-description">
                    Đội ngũ giáo viên và trợ giảng luôn sẵn sàng giải đáp mọi thắc mắc của học sinh trong thời gian nhanh nhất.
                </p>
                <a href="#" class="btn btn-secondary">Xem thêm</a>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3 class="feature-title">Học mọi lúc, mọi nơi</h3>
                <p class="feature-description">
                    Tương thích với mọi thiết bị từ máy tính, tablet đến điện thoại thông minh. Học offline khi không có internet.
                </p>
                <a href="#" class="btn btn-secondary">Xem thêm</a>
            </div>
        </div>
    </div>
</section>

<!-- Exam Section -->
<section class="exam-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Đề thi mới nhất</h2>
            <p class="section-subtitle">
                Thử sức với các đề thi mới nhất được cập nhật thường xuyên từ các trường THPT hàng đầu trên cả nước.
            </p>
        </div>
        
        <div class="exam-tabs">
            <div class="exam-tab active">Tất cả</div>
            <div class="exam-tab">Khối 10</div>
            <div class="exam-tab">Khối 11</div>
            <div class="exam-tab">Khối 12</div>
            <div class="exam-tab">THPTQG</div>
            <div class="exam-tab">Học kỳ</div>
        </div>
        
        <div class="exam-grid">
            <!-- Exam 1 -->
            <div class="exam-card">
                <div class="exam-card-header">
                    <span>Đề kiểm tra giữa kỳ 1</span>
                    <span class="exam-grade">Lớp 10</span>
                </div>
                <div class="exam-card-body">
                    <h4 class="exam-title">Đề thi giữa kỳ 1 Toán 10 - THPT Chuyên Hà Nội</h4>
                    <div class="exam-meta">
                        <div class="exam-meta-item">
                            <i class="far fa-calendar-alt"></i>
                            <span>Cập nhật: 15/10/2023</span>
                        </div>
                        <div class="exam-meta-item">
                            <i class="far fa-clock"></i>
                            <span>Thời gian: 90 phút</span>
                        </div>
                        <div class="exam-meta-item">
                            <i class="fas fa-question-circle"></i>
                            <span>40 câu hỏi</span>
                        </div>
                    </div>
                </div>
                <div class="exam-card-footer">
                    <div class="exam-stats">
                        <i class="fas fa-users"></i>
                        <span>1,245 lượt làm</span>
                    </div>
                    <button class="btn btn-accent">Làm đề ngay</button>
                </div>
            </div>
            
            <!-- Exam 2 -->
            <div class="exam-card">
                <div class="exam-card-header">
                    <span>Đề thi thử THPTQG</span>
                    <span class="exam-grade">Lớp 12</span>
                </div>
                <div class="exam-card-body">
                    <h4 class="exam-title">Đề thi thử THPTQG 2024 - Sở GD&amp;ĐT Hà Nội</h4>
                    <div class="exam-meta">
                        <div class="exam-meta-item">
                            <i class="far fa-calendar-alt"></i>
                            <span>Cập nhật: 05/11/2023</span>
                        </div>
                        <div class="exam-meta-item">
                            <i class="far fa-clock"></i>
                            <span>Thời gian: 90 phút</span>
                        </div>
                        <div class="exam-meta-item">
                            <i class="fas fa-question-circle"></i>
                            <span>50 câu hỏi</span>
                        </div>
                    </div>
                </div>
                <div class="exam-card-footer">
                    <div class="exam-stats">
                        <i class="fas fa-users"></i>
                        <span>3,567 lượt làm</span>
                    </div>
                    <button class="btn btn-accent">Làm đề ngay</button>
                </div>
            </div>
            
            <!-- Exam 3 -->
            <div class="exam-card">
                <div class="exam-card-header">
                    <span>Đề kiểm tra học kỳ</span>
                    <span class="exam-grade">Lớp 11</span>
                </div>
                <div class="exam-card-body">
                    <h4 class="exam-title">Đề thi học kỳ 1 Toán 11 - THPT Chu Văn An</h4>
                    <div class="exam-meta">
                        <div class="exam-meta-item">
                            <i class="far fa-calendar-alt"></i>
                            <span>Cập nhật: 20/12/2023</span>
                        </div>
                        <div class="exam-meta-item">
                            <i class="far fa-clock"></i>
                            <span>Thời gian: 60 phút</span>
                        </div>
                        <div class="exam-meta-item">
                            <i class="fas fa-question-circle"></i>
                            <span>30 câu hỏi</span>
                        </div>
                    </div>
                </div>
                <div class="exam-card-footer">
                    <div class="exam-stats">
                        <i class="fas fa-users"></i>
                        <span>892 lượt làm</span>
                    </div>
                    <button class="btn btn-accent">Làm đề ngay</button>
                </div>
            </div>
            
            <!-- Exam 4 -->
            <div class="exam-card">
                <div class="exam-card-header">
                    <span>Đề kiểm tra 1 tiết</span>
                    <span class="exam-grade">Lớp 12</span>
                </div>
                <div class="exam-card-body">
                    <h4 class="exam-title">Đề kiểm tra chương 1 Giải tích 12</h4>
                    <div class="exam-meta">
                        <div class="exam-meta-item">
                            <i class="far fa-calendar-alt"></i>
                            <span>Cập nhật: 10/10/2023</span>
                        </div>
                        <div class="exam-meta-item">
                            <i class="far fa-clock"></i>
                            <span>Thời gian: 45 phút</span>
                        </div>
                        <div class="exam-meta-item">
                            <i class="fas fa-question-circle"></i>
                            <span>25 câu hỏi</span>
                        </div>
                    </div>
                </div>
                <div class="exam-card-footer">
                    <div class="exam-stats">
                        <i class="fas fa-users"></i>
                        <span>1,754 lượt làm</span>
                    </div>
                    <button class="btn btn-accent">Làm đề ngay</button>
                </div>
            </div>
        </div>
        
        <div class="text-center" style="margin-top: 3rem;">
            <button class="btn btn-primary btn-lg">Xem tất cả đề thi</button>
        </div>
    </div>
</section>

<!-- Methodology Section -->
<section class="methodology-section">
    <div class="container methodology-container">
        <div class="methodology-content">
            <h2 class="section-title">Phương pháp học hiệu quả</h2>
            <p>
                MathPro áp dụng phương pháp học tập hiện đại, khoa học giúp học sinh tiếp thu kiến thức nhanh chóng và ghi nhớ lâu dài.
            </p>
            
            <ul class="methodology-steps">
                <li class="methodology-step">
                    <div>
                        <h4 class="step-title">Học qua video bài giảng</h4>
                        <p class="step-description">
                            Tiếp cận kiến thức qua các video bài giảng sinh động, trực quan với giáo viên giỏi, nhiều kinh nghiệm.
                        </p>
                    </div>
                </li>
                <li class="methodology-step">
                    <div>
                        <h4 class="step-title">Luyện tập thông minh</h4>
                        <p class="step-description">
                            Hệ thống bài tập được phân loại theo từng dạng, mức độ giúp học sinh nắm vững từng phần kiến thức.
                        </p>
                    </div>
                </li>
                <li class="methodology-step">
                    <div>
                        <h4 class="step-title">Kiểm tra đánh giá</h4>
                        <p class="step-description">
                            Thường xuyên làm các bài kiểm tra để đánh giá năng lực và phát hiện kịp thời những phần còn yếu.
                        </p>
                    </div>
                </li>
                <li class="methodology-step">
                    <div>
                        <h4 class="step-title">Cải thiện điểm yếu</h4>
                        <p class="step-description">
                            Dựa trên kết quả đánh giá, hệ thống sẽ đề xuất lộ trình học tập phù hợp để cải thiện các điểm yếu.
                        </p>
                    </div>
                </li>
            </ul>
            
            <button class="btn btn-primary">Tìm hiểu thêm</button>
        </div>
        
        <div class="methodology-image">
            <div class="methodology-badge">
                <i class="fas fa-award"></i> Hiệu quả đã được kiểm chứng
            </div>
            <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Phương pháp học tập" class="methodology-img">
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Học sinh nói gì về MathPro</h2>
            <p class="section-subtitle">
                Hàng ngàn học sinh trên khắp cả nước đã cải thiện điểm số môn Toán và đạt thành tích cao trong học tập.
            </p>
        </div>
        
        <div class="testimonials-slider">
            <!-- Testimonial 1 -->
            <div class="testimonial-card">
                <p class="testimonial-text">
                    MathPro đã giúp mình từ một học sinh yếu Toán trở thành một trong những học sinh giỏi Toán của lớp. Các bài giảng rất dễ hiểu và hệ thống bài tập phong phú.
                </p>
                <div class="testimonial-author">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Nguyễn Văn A" class="testimonial-avatar">
                    <div class="author-info">
                        <h4>Nguyễn Văn A</h4>
                        <p>Học sinh lớp 12 - THPT Chuyên Lê Hồng Phong</p>
                    </div>
                </div>
            </div>
            
            <!-- Testimonial 2 -->
            <div class="testimonial-card">
                <p class="testimonial-text">
                    Mình đã đạt 9 điểm môn Toán trong kỳ thi THPTQG nhờ vào lộ trình ôn tập khoa học của MathPro. Đặc biệt là ngân hàng đề thi phong phú giúp mình làm quen với mọi dạng bài.
                </p>
                <div class="testimonial-author">
                    <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Trần Thị B" class="testimonial-avatar">
                    <div class="author-info">
                        <h4>Trần Thị B</h4>
                        <p>Thủ khoa ĐH Bách Khoa Hà Nội</p>
                    </div>
                </div>
            </div>
            
            <!-- Testimonial 3 -->
            <div class="testimonial-card">
                <p class="testimonial-text">
                    Các thầy cô trên MathPro giảng bài rất nhiệt tình và dễ hiểu. Mình thích nhất là tính năng hỏi đáp 24/7, mọi thắc mắc đều được giải đáp nhanh chóng và chi tiết.
                </p>
                <div class="testimonial-author">
                    <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Lê Văn C" class="testimonial-avatar">
                    <div class="author-info">
                        <h4>Lê Văn C</h4>
                        <p>Học sinh lớp 11 - THPT Kim Liên</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="cta-pattern"></div>
    <div class="container">
        <h2 class="cta-title">Sẵn sàng cải thiện môn Toán?</h2>
        <p class="cta-description">
            Đăng ký ngay hôm nay để trải nghiệm hệ thống học Toán toàn diện nhất dành cho học sinh THPT. MathPro cam kết giúp bạn tiến bộ chỉ sau 1 tháng học tập.
        </p>
        <div class="cta-buttons">
            <button class="btn btn-primary btn-lg">Đăng ký ngay</button>
            <button class="btn btn-cta-secondary btn-lg">Liên hệ tư vấn</button>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="#" class="footer-logo">
                    <i class="fas fa-square-root-alt footer-logo-icon"></i>MathPro
                </a>
                <p class="footer-description">
                    Hệ thống học Toán trực tuyến hàng đầu dành cho học sinh THPT từ lớp 10 đến lớp 12 với phương pháp giảng dạy hiện đại, hiệu quả.
                </p>
                <div class="footer-social">
                    <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-tiktok"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            
            <div class="footer-links-col">
                <h3 class="footer-title">Về MathPro</h3>
                <ul class="footer-links">
                    <li class="footer-link"><a href="#">Giới thiệu</a></li>
                    <li class="footer-link"><a href="#">Đội ngũ giáo viên</a></li>
                    <li class="footer-link"><a href="#">Phương pháp giảng dạy</a></li>
                    <li class="footer-link"><a href="#">Cam kết chất lượng</a></li>
                    <li class="footer-link"><a href="#">Tuyển dụng</a></li>
                </ul>
            </div>
            
            <div class="footer-links-col">
                <h3 class="footer-title">Khóa học</h3>
                <ul class="footer-links">
                    <li class="footer-link"><a href="#">Toán lớp 10</a></li>
                    <li class="footer-link"><a href="#">Toán lớp 11</a></li>
                    <li class="footer-link"><a href="#">Toán lớp 12</a></li>
                    <li class="footer-link"><a href="#">Luyện thi THPTQG</a></li>
                    <li class="footer-link"><a href="#">Luyện thi học sinh giỏi</a></li>
                </ul>
            </div>
            
            <div class="footer-links-col">
                <h3 class="footer-title">Hỗ trợ</h3>
                <ul class="footer-links">
                    <li class="footer-link"><a href="#">Câu hỏi thường gặp</a></li>
                    <li class="footer-link"><a href="#">Hướng dẫn thanh toán</a></li>
                    <li class="footer-link"><a href="#">Chính sách bảo mật</a></li>
                    <li class="footer-link"><a href="#">Điều khoản sử dụng</a></li>
                    <li class="footer-link"><a href="#">Liên hệ hỗ trợ</a></li>
                </ul>
            </div>
            
            <div class="footer-contact-col">
                <h3 class="footer-title">Liên hệ</h3>
                <div class="footer-contact">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt contact-icon"></i>
                        <span>Tòa nhà MathPro, 123 Đường Giải Phóng, Hà Nội</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone-alt contact-icon"></i>
                        <span>1900 1234 (8:00 - 22:00)</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope contact-icon"></i>
                        <span>support@mathpro.edu.vn</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2023 MathPro. Bản quyền thuộc về Công ty Cổ phần Giáo dục MathPro.</p>
        </div>
    </div>
</footer>

<!-- Floating Action Button -->
<div class="fab">
    <i class="fas fa-comment-dots"></i>
</div>

<script>
    // Simple script for tab switching
    document.addEventListener('DOMContentLoaded', function() {
        const tabs = document.querySelectorAll('.exam-tab');
        
        tabs.forEach(tab => {
            tab.addEventListener('click', function() {
                tabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
        });
        
        // Mobile menu toggle would go here
        const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
        const navMenu = document.querySelector('.nav-menu');
        
        mobileMenuBtn.addEventListener('click', function() {
            navMenu.style.display = navMenu.style.display === 'flex' ? 'none' : 'flex';
        });
    });
</script>  