<?php
$dept_code = isset($_GET['dept']) ? strtoupper($_GET['dept']) : 'CSE';

try {
    // Get department ID
    $dept_stmt = $conn->prepare("SELECT id FROM departments WHERE code = ? LIMIT 1");
    $dept_stmt->execute([$dept_code]);
    $dept = $dept_stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($dept) {
        // Get faculty members
        $faculty_stmt = $conn->prepare("
            SELECT * FROM faculty 
            WHERE department_id = ? AND status = 'active' 
            ORDER BY is_hod DESC, display_order ASC, name ASC
        ");
        $faculty_stmt->execute([$dept['id']]);
        $faculty_members = $faculty_stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $faculty_members = [];
    }
} catch (PDOException $e) {
    $faculty_members = [];
}
?>

<div class="content-section">
    <h2>Faculty Members</h2>
    
    <p>Our department is proud to have a team of highly qualified and experienced faculty members who are dedicated to providing quality education and mentoring students.</p>
    
    <?php if (!empty($faculty_members)): ?>
        <!-- HOD Section -->
        <?php 
        $hod = array_filter($faculty_members, function($f) { return $f['is_hod'] == 1; });
        if (!empty($hod)): 
            $hod = reset($hod);
        ?>
        <div class="info-box">
            <h3><i class="fas fa-user-tie"></i> Head of Department</h3>
            <div class="faculty-grid" style="grid-template-columns: 1fr;">
                <div class="faculty-card">
                    <?php if (!empty($hod['image_url'])): ?>
                        <img src="<?php echo htmlspecialchars($hod['image_url']); ?>" alt="<?php echo htmlspecialchars($hod['name']); ?>" class="faculty-image">
                    <?php else: ?>
                        <div class="faculty-image" style="display: flex; align-items: center; justify-content: center; font-size: 4rem; color: white;">
                            <i class="fas fa-user"></i>
                        </div>
                    <?php endif; ?>
                    <div class="faculty-info">
                        <h4><?php echo htmlspecialchars($hod['name']); ?></h4>
                        <p class="designation"><?php echo htmlspecialchars($hod['designation']); ?></p>
                        <p class="qualification"><?php echo htmlspecialchars($hod['qualification']); ?></p>
                        <?php if (!empty($hod['email'])): ?>
                            <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($hod['email']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($hod['specialization'])): ?>
                            <p><strong>Specialization:</strong> <?php echo htmlspecialchars($hod['specialization']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- All Faculty Members -->
        <h3>Faculty Team</h3>
        <div class="faculty-grid">
            <?php foreach ($faculty_members as $faculty): ?>
                <?php if ($faculty['is_hod'] == 0): ?>
                <div class="faculty-card">
                    <?php if (!empty($faculty['image_url'])): ?>
                        <img src="<?php echo htmlspecialchars($faculty['image_url']); ?>" alt="<?php echo htmlspecialchars($faculty['name']); ?>" class="faculty-image">
                    <?php else: ?>
                        <div class="faculty-image" style="display: flex; align-items: center; justify-content: center; font-size: 4rem; color: white;">
                            <i class="fas fa-user"></i>
                        </div>
                    <?php endif; ?>
                    <div class="faculty-info">
                        <h4><?php echo htmlspecialchars($faculty['name']); ?></h4>
                        <p class="designation"><?php echo htmlspecialchars($faculty['designation']); ?></p>
                        <p class="qualification"><?php echo htmlspecialchars($faculty['qualification']); ?></p>
                        <?php if (!empty($faculty['email'])): ?>
                            <p style="font-size: 0.85rem;"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($faculty['email']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($faculty['experience_years'])): ?>
                            <p style="font-size: 0.85rem;"><i class="fas fa-briefcase"></i> <?php echo $faculty['experience_years']; ?> years experience</p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="info-box">
            <p><i class="fas fa-info-circle"></i> Faculty information will be updated soon. Please check back later.</p>
        </div>
    <?php endif; ?>
    
    <h3>Faculty Expertise Areas</h3>
    <div class="resources-list">
        <div class="resource-item">
            <h4><i class="fas fa-microscope"></i> Research</h4>
            <p>Active research in cutting-edge technologies and publishing in reputed journals.</p>
        </div>
        <div class="resource-item">
            <h4><i class="fas fa-chalkboard-teacher"></i> Teaching</h4>
            <p>Innovative teaching methodologies and student-centric learning approaches.</p>
        </div>
        <div class="resource-item">
            <h4><i class="fas fa-industry"></i> Industry Connect</h4>
            <p>Strong industry collaborations and consultancy projects.</p>
        </div>
        <div class="resource-item">
            <h4><i class="fas fa-certificate"></i> Certifications</h4>
            <p>Faculty with professional certifications and continuous skill development.</p>
        </div>
    </div>
</div>