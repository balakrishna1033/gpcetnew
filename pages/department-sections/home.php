<?php
// Fetch department data from database
$dept_code = isset($_GET['dept']) ? strtoupper($_GET['dept']) : 'CSE';

try {
    $stmt = $conn->prepare("SELECT * FROM departments WHERE code = ? LIMIT 1");
    $stmt->execute([$dept_code]);
    $dept = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Get faculty count
    $faculty_stmt = $conn->prepare("SELECT COUNT(*) as count FROM faculty WHERE department_id = ? AND status = 'active'");
    $faculty_stmt->execute([$dept['id'] ?? 0]);
    $faculty_count = $faculty_stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Get lab count
    $lab_stmt = $conn->prepare("SELECT COUNT(*) as count FROM laboratories WHERE department_id = ? AND status = 'active'");
    $lab_stmt->execute([$dept['id'] ?? 0]);
    $lab_count = $lab_stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
} catch (PDOException $e) {
    $dept = null;
}
?>

<div class="content-section">
    <h2>Welcome to <?php echo $dept['name'] ?? 'Department'; ?></h2>
    
    <!-- Statistics Cards -->
    <div class="stats-cards">
        <div class="stat-card">
            <h3><?php echo $dept['student_count'] ?? '0'; ?></h3>
            <p>Students</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $faculty_count ?? '0'; ?></h3>
            <p>Faculty Members</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $lab_count ?? '0'; ?></h3>
            <p>Laboratories</p>
        </div>
        <div class="stat-card">
            <h3>A+</h3>
            <p>NAAC Grade</p>
        </div>
    </div>
    
    <!-- About Section -->
    <div class="info-box">
        <h3><i class="fas fa-info-circle"></i> About the Department</h3>
        <p><?php echo $dept['description'] ?? 'The department is dedicated to providing quality education and fostering innovation in engineering.'; ?></p>
    </div>
    
    <!-- Quick Links -->
    <h3>Quick Information</h3>
    <div class="resources-list">
        <div class="resource-item">
            <h4><i class="fas fa-user-tie"></i> Head of Department</h4>
            <p><?php echo $dept['head_name'] ?? 'Dr. Faculty Name'; ?></p>
        </div>
        <div class="resource-item">
            <h4><i class="fas fa-graduation-cap"></i> Programs Offered</h4>
            <p><?php echo $dept['programs'] ?? 'B.Tech, M.Tech'; ?></p>
        </div>
        <div class="resource-item">
            <h4><i class="fas fa-award"></i> Accreditation</h4>
            <p>NBA Accredited</p>
        </div>
        <div class="resource-item">
            <h4><i class="fas fa-calendar-check"></i> Established</h4>
            <p>2007</p>
        </div>
    </div>
    
    <!-- Facilities -->
    <?php if (!empty($dept['facilities'])): ?>
    <h3>Facilities</h3>
    <div class="info-box">
        <?php echo nl2br($dept['facilities']); ?>
    </div>
    <?php endif; ?>
    
    <!-- Achievements -->
    <?php if (!empty($dept['achievements'])): ?>
    <h3>Recent Achievements</h3>
    <div class="info-box">
        <?php echo nl2br($dept['achievements']); ?>
    </div>
    <?php endif; ?>
</div>