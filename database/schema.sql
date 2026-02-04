-- Engineering College Database Schema
-- Create database
CREATE DATABASE IF NOT EXISTS engineering_college;
USE engineering_college;

-- Departments table
CREATE TABLE departments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(10) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    head_name VARCHAR(255),
    faculty_count INT DEFAULT 0,
    student_count INT DEFAULT 0,
    image_url VARCHAR(500),
    facilities TEXT,
    specializations TEXT,
    achievements TEXT,
    programs TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    status ENUM('active', 'inactive') DEFAULT 'active'
);

-- News table
CREATE TABLE news (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(500) NOT NULL,
    content TEXT NOT NULL,
    excerpt VARCHAR(1000),
    category VARCHAR(100) NOT NULL,
    author VARCHAR(255),
    image_url VARCHAR(500),
    published_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
    views INT DEFAULT 0,
    featured BOOLEAN DEFAULT FALSE
);

-- Events table
CREATE TABLE events (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(500) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(100) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE,
    start_time TIME,
    end_time TIME,
    location VARCHAR(255),
    image_url VARCHAR(500),
    registration_open BOOLEAN DEFAULT TRUE,
    registration_deadline DATE,
    max_participants INT,
    current_participants INT DEFAULT 0,
    contact_email VARCHAR(255),
    contact_phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    status ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming',
    featured BOOLEAN DEFAULT FALSE
);

-- Event registrations table
CREATE TABLE event_registrations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    event_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    student_id VARCHAR(50),
    department VARCHAR(100),
    year_of_study INT,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('registered', 'confirmed', 'cancelled') DEFAULT 'registered',
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    UNIQUE KEY unique_registration (event_id, email)
);

-- Newsletter subscriptions table
CREATE TABLE newsletter_subscriptions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    name VARCHAR(255),
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'unsubscribed') DEFAULT 'active',
    verification_token VARCHAR(100),
    verified BOOLEAN DEFAULT FALSE
);

-- Contact messages table
CREATE TABLE contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(500),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    admin_notes TEXT
);

-- Admin users table
CREATE TABLE admin_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(255),
    role ENUM('super_admin', 'admin', 'editor') DEFAULT 'editor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP,
    status ENUM('active', 'inactive') DEFAULT 'active'
);

-- Insert sample data
INSERT INTO departments (code, name, description, head_name, faculty_count, student_count, image_url, facilities, specializations, achievements, programs) VALUES
('CSE', 'Computer Science & Engineering', 'Leading the digital revolution with cutting-edge curriculum in AI, ML, and software development.', 'Dr. Sarah Johnson', 45, 800, 'https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?w=400&h=200&fit=crop', 'Advanced Computing Lab,AI Research Center,Software Development Lab,Cybersecurity Lab', 'Artificial Intelligence,Machine Learning,Data Science,Cybersecurity,Software Engineering,Web Development', 'Top placement record in tech companies,Multiple research publications in AI,Winner of national coding competitions', 'B.Tech CSE,M.Tech CSE,PhD CSE'),
('MECH', 'Mechanical Engineering', 'Designing and manufacturing the machines that power our world.', 'Dr. Michael Chen', 38, 650, 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=400&h=200&fit=crop', 'CAD/CAM Lab,Manufacturing Workshop,Robotics Lab,Thermal Engineering Lab', 'Automotive Engineering,Robotics,Manufacturing,Thermal Engineering,Design Engineering', 'Industry partnerships with automotive giants,Patent awards for innovative designs,Excellence in manufacturing research', 'B.Tech Mechanical,M.Tech Mechanical,PhD Mechanical'),
('EEE', 'Electrical & Electronics Engineering', 'Powering the future with innovations in electronics and electrical systems.', 'Dr. Priya Sharma', 42, 720, 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=200&fit=crop', 'Power Systems Lab,Electronics Lab,Control Systems Lab,Renewable Energy Lab', 'Power Systems,Control Systems,Electronics,Renewable Energy,Smart Grids', 'Leading research in renewable energy,Smart grid implementation projects,Industry collaboration in power sector', 'B.Tech EEE,M.Tech EEE,PhD EEE'),
('CIVIL', 'Civil Engineering', 'Building sustainable infrastructure for tomorrow\'s cities.', 'Dr. Robert Wilson', 35, 580, 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=400&h=200&fit=crop', 'Structural Testing Lab,Environmental Lab,Surveying Lab,Materials Testing Lab', 'Structural Engineering,Environmental Engineering,Transportation Engineering,Geotechnical Engineering,Construction Management', 'Sustainable construction projects,Environmental impact research,Infrastructure development partnerships', 'B.Tech Civil,M.Tech Civil,PhD Civil'),
('ECE', 'Electronics & Communication Engineering', 'Connecting the world through advanced communication technologies.', 'Dr. Lisa Anderson', 40, 700, 'https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=400&h=200&fit=crop', 'VLSI Design Lab,Communication Lab,Embedded Systems Lab,Signal Processing Lab', 'VLSI Design,Embedded Systems,Signal Processing,Communication Systems,IoT', 'Cutting-edge research in 5G technology,IoT innovation projects,Industry partnerships in telecommunications', 'B.Tech ECE,M.Tech ECE,PhD ECE'),
('CHEM', 'Chemical Engineering', 'Transforming raw materials into valuable products through innovative processes.', 'Dr. James Martinez', 28, 420, 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?w=400&h=200&fit=crop', 'Process Control Lab,Chemical Analysis Lab,Pilot Plant,Environmental Lab', 'Process Engineering,Petrochemicals,Biochemical Engineering,Environmental Engineering,Materials Science', 'Green chemistry research initiatives,Industry partnerships in petrochemicals,Environmental sustainability projects', 'B.Tech Chemical,M.Tech Chemical,PhD Chemical');

INSERT INTO news (title, content, excerpt, category, author, image_url, published_date, status, featured) VALUES
('New AI Research Lab Inaugurated', 'Our college has inaugurated a state-of-the-art artificial intelligence research facility equipped with the latest GPU clusters, quantum computing simulators, and advanced machine learning frameworks. The lab will focus on cutting-edge research in deep learning, natural language processing, and computer vision. This facility represents a significant investment in our commitment to advancing AI research and education.', 'State-of-the-art artificial intelligence research facility opens with advanced computing resources.', 'research', 'Dr. Sarah Johnson', 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=400&h=200&fit=crop', '2024-01-15', 'published', TRUE),
('Students Win National Robotics Competition', 'Our robotics team "TechBots" has secured first place in the National Engineering Robotics Competition 2024, competing against 150+ teams from across the country. Their autonomous navigation robot impressed judges with its innovative design and flawless performance. The team spent months preparing for this competition, working on advanced algorithms for path planning and obstacle avoidance.', 'Our robotics team secured first place in the National Engineering Competition 2024.', 'achievement', 'Prof. Michael Chen', 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=400&h=200&fit=crop', '2024-01-10', 'published', TRUE),
('Industry Partnership with Tech Giants', 'We are excited to announce new strategic partnerships with leading technology companies including Google, Microsoft, and Amazon. These collaborations will provide our students with exclusive internship opportunities, industry mentorship, and direct placement opportunities. The partnerships also include joint research projects and access to cutting-edge technologies.', 'New collaborations with leading technology companies for internships and placements.', 'partnership', 'Dean of Engineering', 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=400&h=200&fit=crop', '2024-01-05', 'published', FALSE),
('Green Campus Initiative Launched', 'Our comprehensive sustainability program aims to make the campus carbon neutral by 2030. The initiative includes solar panel installations, rainwater harvesting systems, waste management programs, and green building certifications for all new constructions. This represents our commitment to environmental responsibility and sustainable development.', 'Comprehensive sustainability program to make our campus carbon neutral by 2030.', 'sustainability', 'Environmental Committee', 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=400&h=200&fit=crop', '2023-12-20', 'published', FALSE),
('International Student Exchange Program', 'We have launched an international student exchange program with partner universities in Germany, Japan, and Canada. This program offers our students the opportunity to study abroad for a semester and gain global exposure in their field of study. Applications are now open for the next academic year.', 'International student exchange program with partner universities launched.', 'international', 'International Relations Office', 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=400&h=200&fit=crop', '2023-12-15', 'published', FALSE),
('New Startup Incubation Center Opens', 'The college has opened a new startup incubation center to support student entrepreneurs. The facility provides mentorship, funding opportunities, and workspace for innovative startups. Already, 15 student startups have been selected for the first cohort, working on projects ranging from fintech to healthcare technology.', 'New startup incubation center opens to support student entrepreneurs.', 'innovation', 'Innovation Cell', 'https://images.unsplash.com/photo-1556761175-b413da4baf72?w=400&h=200&fit=crop', '2023-12-10', 'published', FALSE);

INSERT INTO events (title, description, category, start_date, end_date, start_time, end_time, location, registration_open, registration_deadline, max_participants, contact_email, featured) VALUES
('Annual Tech Fest 2024', 'Three-day technical festival featuring competitions, workshops, and industry talks. Join us for an exciting celebration of technology and innovation with participants from colleges across the country.', 'festival', '2024-03-15', '2024-03-17', '09:00:00', '18:00:00', 'Main Campus', TRUE, '2024-03-10', 1000, 'techfest@techengcollege.edu', TRUE),
('Industry Expert Lecture Series', 'Weekly lectures by industry experts on emerging technologies including AI, blockchain, IoT, and sustainable engineering. Each session includes interactive Q&A and networking opportunities.', 'lecture', '2024-02-01', '2024-04-30', '14:00:00', '16:00:00', 'Auditorium', TRUE, '2024-01-25', 300, 'lectures@techengcollege.edu', FALSE),
('Hackathon 2024', '48-hour coding marathon with exciting prizes and internship opportunities. Teams will work on real-world problems provided by industry partners. Mentorship and resources will be provided throughout the event.', 'competition', '2024-02-20', '2024-02-22', '18:00:00', '18:00:00', 'Computer Center', TRUE, '2024-02-15', 200, 'hackathon@techengcollege.edu', TRUE),
('Career Fair 2024', 'Meet with top recruiters and explore career opportunities. Over 50 companies will be participating, offering positions in various engineering disciplines and technology roles.', 'career', '2024-04-10', '2024-04-11', '10:00:00', '17:00:00', 'Sports Complex', FALSE, '2024-04-05', 2000, 'careers@techengcollege.edu', TRUE),
('Research Symposium 2024', 'Annual research symposium showcasing student and faculty research projects. Poster presentations, paper presentations, and keynote speeches by renowned researchers.', 'research', '2024-05-15', '2024-05-16', '09:00:00', '17:00:00', 'Conference Hall', TRUE, '2024-05-10', 500, 'research@techengcollege.edu', FALSE);

-- Create default admin user (password: admin123)
INSERT INTO admin_users (username, email, password_hash, full_name, role) VALUES
('admin', 'admin@techengcollege.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'super_admin');