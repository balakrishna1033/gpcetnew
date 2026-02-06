<?php
$dept_code = isset($_GET['dept']) ? strtoupper($_GET['dept']) : 'CSE';

try {
    $stmt = $conn->prepare("SELECT * FROM departments WHERE code = ? LIMIT 1");
    $stmt->execute([$dept_code]);
    $dept = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $dept = null;
}
?>

<div class="content-section">
    <h2>About the Department</h2>
    
    <p><?php echo $dept['description'] ?? 'The Department of Engineering at GPCET symbolizes the GPCET tradition of excellence as a leader in engineering education and research. The Department is also accredited by National Board of Accreditation.'; ?></p>
    
    <h3>Department Overview</h3>
    <p>The department is in a period of exciting growth and opportunity. We are dedicated to education, research and overall excellence. Our graduates capture leading appointments in various industries, as well as fuel innovation across multiple sectors.</p>
    
    <div class="info-box">
        <h3><i class="fas fa-user-tie"></i> Head of Department</h3>
        <p><strong><?php echo $dept['head_name'] ?? 'Dr. Faculty Name'; ?></strong></p>
        <p>The department is led by experienced faculty with extensive industry and academic experience.</p>
    </div>
    
    <h3>Programs Offered</h3>
    <p><?php echo $dept['programs'] ?? 'The department offers undergraduate and postgraduate programs designed to meet industry requirements and academic excellence.'; ?></p>
    
    <h3>Specializations</h3>
    <?php if (!empty($dept['specializations'])): ?>
        <p><?php echo nl2br($dept['specializations']); ?></p>
    <?php else: ?>
        <ul>
            <li>Core Engineering Fundamentals</li>
            <li>Advanced Technology Applications</li>
            <li>Research and Development</li>
            <li>Industry-Oriented Projects</li>
        </ul>
    <?php endif; ?>
    
    <h3>Facilities & Infrastructure</h3>
    <?php if (!empty($dept['facilities'])): ?>
        <p><?php echo nl2br($dept['facilities']); ?></p>
    <?php else: ?>
        <ul>
            <li>State-of-the-art laboratories</li>
            <li>Well-equipped classrooms with modern teaching aids</li>
            <li>Digital library with extensive resources</li>
            <li>Research facilities and innovation centers</li>
            <li>Industry collaboration spaces</li>
        </ul>
    <?php endif; ?>
    
    <h3>Achievements & Recognition</h3>
    <?php if (!empty($dept['achievements'])): ?>
        <div class="info-box">
            <?php echo nl2br($dept['achievements']); ?>
        </div>
    <?php else: ?>
        <ul>
            <li>NBA Accreditation for quality education</li>
            <li>Excellent placement records</li>
            <li>Research publications in reputed journals</li>
            <li>Industry partnerships and collaborations</li>
            <li>Student achievements in technical competitions</li>
        </ul>
    <?php endif; ?>
</div>