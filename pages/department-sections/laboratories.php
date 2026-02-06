<?php
$dept_code = isset($_GET['dept']) ? strtoupper($_GET['dept']) : 'CSE';

try {
    // Get department ID
    $dept_stmt = $conn->prepare("SELECT id FROM departments WHERE code = ? LIMIT 1");
    $dept_stmt->execute([$dept_code]);
    $dept = $dept_stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($dept) {
        // Get laboratories
        $lab_stmt = $conn->prepare("
            SELECT l.*, f.name as faculty_name 
            FROM laboratories l
            LEFT JOIN faculty f ON l.incharge_faculty_id = f.id
            WHERE l.department_id = ? AND l.status = 'active' 
            ORDER BY l.display_order ASC, l.name ASC
        ");
        $lab_stmt->execute([$dept['id']]);
        $laboratories = $lab_stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $laboratories = [];
    }
} catch (PDOException $e) {
    $laboratories = [];
}
?>

<div class="content-section">
    <h2>Laboratories</h2>
    
    <p>Our department is equipped with state-of-the-art laboratories that provide hands-on experience and practical knowledge to students. Each laboratory is designed to support the curriculum and enhance learning outcomes.</p>
    
    <?php if (!empty($laboratories)): ?>
        <div class="lab-grid">
            <?php foreach ($laboratories as $lab): ?>
            <div class="lab-card">
                <?php if (!empty($lab['image_url'])): ?>
                    <img src="<?php echo htmlspecialchars($lab['image_url']); ?>" alt="<?php echo htmlspecialchars($lab['name']); ?>" class="lab-image">
                <?php else: ?>
                    <div class="lab-image" style="display: flex; align-items: center; justify-content: center; font-size: 3rem; color: white;">
                        <i class="fas fa-flask"></i>
                    </div>
                <?php endif; ?>
                <div class="lab-info">
                    <h4><?php echo htmlspecialchars($lab['name']); ?></h4>
                    
                    <?php if (!empty($lab['description'])): ?>
                        <p><?php echo htmlspecialchars(substr($lab['description'], 0, 150)); ?><?php echo strlen($lab['description']) > 150 ? '...' : ''; ?></p>
                    <?php endif; ?>
                    
                    <?php if (!empty($lab['capacity'])): ?>
                        <p><i class="fas fa-users"></i> <strong>Capacity:</strong> <?php echo $lab['capacity']; ?> students</p>
                    <?php endif; ?>
                    
                    <?php if (!empty($lab['faculty_name'])): ?>
                        <p><i class="fas fa-user-tie"></i> <strong>In-charge:</strong> <?php echo htmlspecialchars($lab['faculty_name']); ?></p>
                    <?php endif; ?>
                    
                    <?php if (!empty($lab['equipment'])): ?>
                        <details style="margin-top: 1rem;">
                            <summary style="cursor: pointer; color: #3498db; font-weight: 500;">
                                <i class="fas fa-tools"></i> View Equipment
                            </summary>
                            <div style="margin-top: 0.5rem; padding: 0.5rem; background: #f8f9fa; border-radius: 4px; font-size: 0.9rem;">
                                <?php echo nl2br(htmlspecialchars($lab['equipment'])); ?>
                            </div>
                        </details>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="info-box">
            <p><i class="fas fa-info-circle"></i> Laboratory information will be updated soon. Please check back later.</p>
        </div>
    <?php endif; ?>
    
    <h3>Laboratory Features</h3>
    <div class="resources-list">
        <div class="resource-item">
            <h4><i class="fas fa-laptop"></i> Modern Equipment</h4>
            <p>Latest hardware and software tools for practical learning.</p>
        </div>
        <div class="resource-item">
            <h4><i class="fas fa-wifi"></i> High-Speed Internet</h4>
            <p>Reliable connectivity for online resources and cloud-based tools.</p>
        </div>
        <div class="resource-item">
            <h4><i class="fas fa-shield-alt"></i> Safety Standards</h4>
            <p>All laboratories follow strict safety protocols and guidelines.</p>
        </div>
        <div class="resource-item">
            <h4><i class="fas fa-clock"></i> Extended Hours</h4>
            <p>Labs available for extended hours to support student projects.</p>
        </div>
    </div>
    
    <h3>Laboratory Guidelines</h3>
    <div class="info-box">
        <ul>
            <li>Students must follow all safety protocols while working in laboratories</li>
            <li>Proper handling of equipment and tools is mandatory</li>
            <li>Lab sessions are supervised by qualified faculty and technical staff</li>
            <li>Students should maintain lab records and submit reports on time</li>
            <li>Any damage to equipment should be reported immediately</li>
        </ul>
    </div>
</div>