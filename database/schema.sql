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

-- Banners table for homepage slider
CREATE TABLE banners (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    subtitle VARCHAR(500),
    description TEXT,
    image_url VARCHAR(500) NOT NULL,
    button_text VARCHAR(100),
    button_url VARCHAR(500),
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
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

-- Ticker items table for news ticker
CREATE TABLE ticker_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    text VARCHAR(200) NOT NULL,
    priority INT DEFAULT 2,
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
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
-- First, let's create the user with a simple password for testing
INSERT INTO admin_users (username, email, password_hash, full_name, role) VALUES
('admin', 'admin@techengcollege.edu', 'admin123', 'System Administrator', 'super_admin');

-- Insert sample banners for homepage slider
INSERT INTO banners (title, subtitle, description, image_url, button_text, button_url, display_order, is_active) VALUES
('Welcome to TechEng College', 'Excellence in Engineering Education', 'Shaping tomorrow\'s engineers with cutting-edge technology and innovative learning methods.', 'https://images.unsplash.com/photo-1562774053-701939374585?w=1200&h=600&fit=crop', 'Learn More', '#about', 1, TRUE),
('State-of-the-Art Facilities', 'Modern Labs & Research Centers', 'Experience hands-on learning in our world-class laboratories and research facilities.', 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=1200&h=600&fit=crop', 'Explore Facilities', '#departments', 2, TRUE),
('Industry Partnerships', 'Connect with Leading Companies', 'Our strong industry partnerships provide excellent internship and placement opportunities.', 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=1200&h=600&fit=crop', 'View Partnerships', '#about', 3, TRUE),
('Join Our Community', 'Applications Now Open', 'Be part of our vibrant engineering community and start your journey to success.', 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=1200&h=600&fit=crop', 'Apply Now', '#admissions', 4, TRUE);

-- Insert sample ticker items
INSERT INTO ticker_items (text, priority, active) VALUES
('🎓 Admissions open for Academic Year 2024-25 - Apply Now!', 4, TRUE),
('🏆 GPCET students win National Level Technical Competition', 3, TRUE),
('📚 New Research Lab inaugurated in Computer Science Department', 2, TRUE),
('🌟 Placement Drive 2024 - 95% students placed in top companies', 3, TRUE),
('🔬 International Conference on Innovation & Technology - March 2024', 2, TRUE),
('📢 Industry Expert Lecture Series starts February 1st', 2, TRUE),
('🚀 Startup Incubation Center now accepting applications', 3, TRUE),
('🌱 Green Campus Initiative - Making GPCET carbon neutral by 2030', 1, TRUE);

-- Faculty table
CREATE TABLE faculty (
    id INT PRIMARY KEY AUTO_INCREMENT,
    department_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    designation VARCHAR(100) NOT NULL,
    qualification VARCHAR(255),
    specialization TEXT,
    experience_years INT DEFAULT 0,
    email VARCHAR(255),
    phone VARCHAR(20),
    image_url VARCHAR(500),
    research_interests TEXT,
    publications TEXT,
    awards TEXT,
    is_hod BOOLEAN DEFAULT FALSE,
    display_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE
);

-- Laboratories table
CREATE TABLE laboratories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    department_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    equipment TEXT,
    features TEXT,
    capacity INT DEFAULT 0,
    image_url VARCHAR(500),
    incharge_faculty_id INT,
    display_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
    FOREIGN KEY (incharge_faculty_id) REFERENCES faculty(id) ON DELETE SET NULL
);

-- Department Vision & Mission table
CREATE TABLE department_vision_mission (
    id INT PRIMARY KEY AUTO_INCREMENT,
    department_id INT NOT NULL,
    vision TEXT NOT NULL,
    mission TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE
);

-- Program Educational Objectives (PEOs) table
CREATE TABLE program_objectives (
    id INT PRIMARY KEY AUTO_INCREMENT,
    department_id INT NOT NULL,
    type ENUM('PEO', 'PO', 'PSO') NOT NULL,
    objective_number VARCHAR(10) NOT NULL,
    title VARCHAR(255),
    description TEXT NOT NULL,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE
);

-- Department Statistics table
CREATE TABLE department_stats (
    id INT PRIMARY KEY AUTO_INCREMENT,
    department_id INT NOT NULL,
    stat_name VARCHAR(100) NOT NULL,
    stat_value VARCHAR(50) NOT NULL,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE
);

-- Department Quick Links table
CREATE TABLE department_quick_links (
    id INT PRIMARY KEY AUTO_INCREMENT,
    department_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    url VARCHAR(500) NOT NULL,
    icon VARCHAR(50),
    display_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE
);

-- Insert sample faculty data
INSERT INTO faculty (department_id, name, designation, qualification, specialization, experience_years, email, image_url, research_interests, is_hod, display_order) VALUES
-- CSE Faculty
(1, 'Dr. Sarah Johnson', 'Professor & HOD', 'Ph.D. in Computer Science', 'Artificial Intelligence, Machine Learning', 15, 'sarah.johnson@gpcet.edu', 'https://images.unsplash.com/photo-1494790108755-2616c6d4e6e8?w=200&h=200&fit=crop&crop=face', 'Deep Learning, Natural Language Processing, Computer Vision', TRUE, 1),
(1, 'Dr. Michael Chen', 'Associate Professor', 'Ph.D. in Software Engineering', 'Software Engineering, Data Mining', 12, 'michael.chen@gpcet.edu', 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=200&h=200&fit=crop&crop=face', 'Software Architecture, Big Data Analytics', FALSE, 2),
(1, 'Dr. Emily Davis', 'Assistant Professor', 'Ph.D. in Computer Networks', 'Network Security, IoT', 8, 'emily.davis@gpcet.edu', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&h=200&fit=crop&crop=face', 'Cybersecurity, Internet of Things, Blockchain', FALSE, 3),

-- Mechanical Faculty
(2, 'Dr. Robert Wilson', 'Professor & HOD', 'Ph.D. in Mechanical Engineering', 'Thermal Engineering, Manufacturing', 18, 'robert.wilson@gpcet.edu', 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=200&h=200&fit=crop&crop=face', 'Heat Transfer, Advanced Manufacturing, Robotics', TRUE, 1),
(2, 'Dr. Lisa Anderson', 'Associate Professor', 'Ph.D. in Manufacturing Engineering', 'CAD/CAM, Automation', 10, 'lisa.anderson@gpcet.edu', 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=200&h=200&fit=crop&crop=face', 'Computer Aided Design, Industrial Automation', FALSE, 2),

-- EEE Faculty
(3, 'Dr. James Martinez', 'Professor & HOD', 'Ph.D. in Electrical Engineering', 'Power Systems, Renewable Energy', 16, 'james.martinez@gpcet.edu', 'https://images.unsplash.com/photo-1582750433449-648ed127bb54?w=200&h=200&fit=crop&crop=face', 'Smart Grids, Solar Energy Systems, Power Electronics', TRUE, 1),
(3, 'Dr. Priya Sharma', 'Associate Professor', 'Ph.D. in Electronics Engineering', 'Control Systems, Signal Processing', 11, 'priya.sharma@gpcet.edu', 'https://images.unsplash.com/photo-1551836022-deb4988cc6c0?w=200&h=200&fit=crop&crop=face', 'Digital Signal Processing, Control Theory', FALSE, 2);

-- Insert sample laboratory data
INSERT INTO laboratories (department_id, name, description, equipment, features, capacity, display_order) VALUES
-- CSE Labs
(1, 'Programming Laboratory', 'Equipped with latest computers and software for programming practice in C, C++, Java, Python, and other languages.', 'High-end Computers, Latest IDEs and Compilers, Network Connectivity', '40 High-end Computers,Latest IDEs and Compilers,Network Connectivity', 40, 1),
(1, 'Database Laboratory', 'Dedicated lab for database management systems with Oracle, MySQL, and MongoDB installations.', 'Database Servers, DBMS Software, Data Analytics Tools', 'Database Servers,DBMS Software,Data Analytics Tools', 35, 2),
(1, 'AI & ML Laboratory', 'State-of-the-art lab for artificial intelligence and machine learning research and projects.', 'GPU Workstations, ML Frameworks, Research Tools', 'GPU Workstations,ML Frameworks,Research Tools', 30, 3),
(1, 'Network Laboratory', 'Advanced networking lab with routers, switches, and network simulation software.', 'Cisco Equipment, Network Simulators, Security Tools', 'Cisco Equipment,Network Simulators,Security Tools', 25, 4),

-- Mechanical Labs
(2, 'Manufacturing Laboratory', 'Equipped with CNC machines, lathes, milling machines, and modern manufacturing equipment for hands-on learning.', 'CNC Machines, Conventional Machines, Measuring Instruments', 'CNC Machines,Conventional Machines,Measuring Instruments', 30, 1),
(2, 'Thermal Engineering Lab', 'Advanced laboratory for studying heat transfer, thermodynamics, and fluid mechanics with modern equipment.', 'Heat Transfer Setup, IC Engine Test Rig, Fluid Mechanics Equipment', 'Heat Transfer Setup,IC Engine Test Rig,Fluid Mechanics Equipment', 25, 2),
(2, 'CAD/CAM Laboratory', 'Modern computer lab with latest CAD/CAM software for design and manufacturing applications.', 'AutoCAD, SolidWorks, ANSYS, CATIA, High-end Workstations', 'AutoCAD SolidWorks,ANSYS CATIA,High-end Workstations', 35, 3),

-- EEE Labs
(3, 'Power Systems Laboratory', 'Advanced laboratory for studying power generation, transmission, and distribution systems with modern equipment.', 'Power System Simulator, Protection Relay Testing, Load Flow Analysis', 'Power System Simulator,Protection Relay Testing,Load Flow Analysis', 30, 1),
(3, 'Power Electronics Lab', 'State-of-the-art facility for power electronics circuits, converters, and motor drive systems.', 'DC-DC Converters, Inverter Circuits, Motor Drive Systems', 'DC-DC Converters,Inverter Circuits,Motor Drive Systems', 25, 2),
(3, 'Renewable Energy Lab', 'Modern laboratory focusing on solar, wind, and other renewable energy systems and technologies.', 'Solar PV Systems, Wind Energy Setup, Energy Storage Systems', 'Solar PV Systems,Wind Energy Setup,Energy Storage Systems', 20, 3);

-- Insert Vision & Mission data
INSERT INTO department_vision_mission (department_id, vision, mission) VALUES
(1, 'To deliver the qualitative, innovative and ethical computer science technocrats who strive for the benefit of society.', 'Nurturing the future leaders in academia, information technology, industry and entrepreneurial pursuit, through a contemporary curriculum of theory and application that develops the ability to solve problems individually and in teams.'),
(2, 'To be a center of excellence in mechanical engineering education and research, producing innovative engineers who contribute to sustainable technological advancement and societal development.', 'To provide quality education in mechanical engineering through innovative teaching methods, state-of-the-art facilities, and industry collaboration, fostering research and entrepreneurship among students and faculty.'),
(3, 'To be a leading department in electrical and electronics engineering education and research, contributing to sustainable energy solutions and technological advancement for societal benefit.', 'To provide comprehensive education in electrical and electronics engineering, foster innovation and research in power systems and renewable energy, and develop ethical engineers who contribute to sustainable development.');

-- Insert Program Objectives (PEOs)
INSERT INTO program_objectives (department_id, type, objective_number, title, description, display_order) VALUES
-- CSE PEOs
(1, 'PEO', 'PEO1', 'Professional Excellence', 'Graduates will have successful careers in computer science and engineering or related fields, and will contribute effectively in multidisciplinary teams.', 1),
(1, 'PEO', 'PEO2', 'Leadership & Communication', 'Graduates will demonstrate leadership qualities, communicate effectively, and engage in lifelong learning to adapt to changing technologies.', 2),
(1, 'PEO', 'PEO3', 'Advanced Studies & Research', 'Graduates will pursue advanced studies, research, or entrepreneurial endeavors in computer science and engineering.', 3),

-- CSE POs
(1, 'PO', 'PO1', 'Engineering Knowledge', 'Apply knowledge of mathematics, science, and engineering fundamentals to solve complex engineering problems.', 1),
(1, 'PO', 'PO2', 'Problem Analysis', 'Identify, formulate, and analyze complex engineering problems using principles of mathematics and engineering sciences.', 2),
(1, 'PO', 'PO3', 'Design/Development', 'Design solutions for complex engineering problems considering public health, safety, and cultural aspects.', 3),
(1, 'PO', 'PO4', 'Investigation', 'Conduct investigations of complex problems using research-based knowledge and methods.', 4),

-- CSE PSOs
(1, 'PSO', 'PSO1', 'Professional Skills', 'Ability to design, develop, and maintain software systems using modern programming languages and development tools.', 1),
(1, 'PSO', 'PSO2', 'Problem Solving', 'Ability to analyze complex computational problems and develop efficient algorithmic solutions.', 2);

-- Insert Department Statistics
INSERT INTO department_stats (department_id, stat_name, stat_value, display_order) VALUES
-- CSE Stats
(1, 'Faculty Members', '25+', 1),
(1, 'Research Papers', '150+', 2),
(1, 'Industry Partners', '20+', 3),
(1, 'Placement Rate', '95%', 4),

-- Mechanical Stats
(2, 'Faculty Members', '20+', 1),
(2, 'Research Papers', '120+', 2),
(2, 'Industry Partners', '15+', 3),
(2, 'Placement Rate', '92%', 4),

-- EEE Stats
(3, 'Faculty Members', '18+', 1),
(3, 'Research Papers', '100+', 2),
(3, 'Industry Partners', '12+', 3),
(3, 'Placement Rate', '90%', 4);

-- Insert Quick Links
INSERT INTO department_quick_links (department_id, title, url, icon, display_order) VALUES
-- CSE Quick Links
(1, 'Syllabus', '#syllabus', 'fas fa-book', 1),
(1, 'Time Table', '#timetable', 'fas fa-clock', 2),
(1, 'Results', '#results', 'fas fa-chart-bar', 3),
(1, 'Placements', '#placements', 'fas fa-briefcase', 4),
(1, 'Research', '#research', 'fas fa-microscope', 5),

-- Mechanical Quick Links
(2, 'Syllabus', '#syllabus', 'fas fa-book', 1),
(2, 'Time Table', '#timetable', 'fas fa-clock', 2),
(2, 'Results', '#results', 'fas fa-chart-bar', 3),
(2, 'Placements', '#placements', 'fas fa-briefcase', 4),
(2, 'Research', '#research', 'fas fa-microscope', 5),

-- EEE Quick Links
(3, 'Syllabus', '#syllabus', 'fas fa-book', 1),
(3, 'Time Table', '#timetable', 'fas fa-clock', 2),
(3, 'Results', '#results', 'fas fa-chart-bar', 3),
(3, 'Placements', '#placements', 'fas fa-briefcase', 4),
(3, 'Research', '#research', 'fas fa-microscope', 5);