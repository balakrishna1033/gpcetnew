<?php
$dept_code = isset($_GET['dept']) ? strtoupper($_GET['dept']) : 'CSE';

try {
    // Get department ID
    $dept_stmt = $conn->prepare("SELECT id FROM departments WHERE code = ? LIMIT 1");
    $dept_stmt->execute([$dept_code]);
    $dept = $dept_stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($dept) {
        // Get recent events (you can add department filter if needed)
        $events_stmt = $conn->prepare("
            SELECT * FROM events 
            WHERE status != 'cancelled' 
            ORDER BY start_date DESC 
            LIMIT 10
        ");
        $events_stmt->execute();
        $events = $events_stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $events = [];
    }
} catch (PDOException $e) {
    $events = [];
}
?>

<div class="content-section">
    <h2>Department Events</h2>
    
    <p>Our department regularly organizes various events, workshops, seminars, and technical competitions to enhance student learning and provide exposure to latest technologies and industry trends.</p>
    
    <?php if (!empty($events)): ?>
        <div class="events-timeline">
            <?php foreach ($events as $event): ?>
            <div class="event-item">
                <h4><?php echo htmlspecialchars($event['title']); ?></h4>
                <p class="event-date">
                    <i class="fas fa-calendar"></i> 
                    <?php echo date('F j, Y', strtotime($event['start_date'])); ?>
                    <?php if (!empty($event['start_time'])): ?>
                        at <?php echo date('g:i A', strtotime($event['start_time'])); ?>
                    <?php endif; ?>
                </p>
                <?php if (!empty($event['location'])): ?>
                    <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['location']); ?></p>
                <?php endif; ?>
                <p class="event-description"><?php echo htmlspecialchars($event['description']); ?></p>
                <?php if ($event['registration_open']): ?>
                    <p style="color: #27ae60; font-weight: 500;">
                        <i class="fas fa-check-circle"></i> Registration Open
                    </p>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="info-box">
            <p><i class="fas fa-info-circle"></i> Event information will be updated soon. Please check back later.</p>
        </div>
    <?php endif; ?>
    
    <h3>Types of Events</h3>
    <div class="resources-list">
        <div class="resource-item">
            <h4><i class="fas fa-laptop-code"></i> Technical Workshops</h4>
            <p>Hands-on workshops on latest technologies and tools.</p>
        </div>
        <div class="resource-item">
            <h4><i class="fas fa-users"></i> Guest Lectures</h4>
            <p>Expert talks by industry professionals and academicians.</p>
        </div>
        <div class="resource-item">
            <h4><i class="fas fa-trophy"></i> Competitions</h4>
            <p>Technical competitions and hackathons for students.</p>
        </div>
        <div class="resource-item">
            <h4><i class="fas fa-graduation-cap"></i> Seminars</h4>
            <p>Academic seminars on research and emerging technologies.</p>
        </div>
        <div class="resource-item">
            <h4><i class="fas fa-industry"></i> Industry Visits</h4>
            <p>Visits to leading companies and research organizations.</p>
        </div>
        <div class="resource-item">
            <h4><i class="fas fa-certificate"></i> Certification Programs</h4>
            <p>Professional certification courses and training programs.</p>
        </div>
    </div>
    
    <h3>Annual Technical Fest</h3>
    <div class="info-box">
        <h4>Department Technical Festival</h4>
        <p>Our department organizes an annual technical festival featuring:</p>
        <ul>
            <li>Project exhibitions and demonstrations</li>
            <li>Technical paper presentations</li>
            <li>Coding competitions and hackathons</li>
            <li>Quiz competitions and technical games</li>
            <li>Industry expert sessions</li>
            <li>Innovation showcases</li>
        </ul>
    </div>
    
    <h3>Student Participation</h3>
    <p>Students are encouraged to actively participate in all department events. Benefits include:</p>
    <ul>
        <li>Exposure to latest technologies and industry trends</li>
        <li>Networking opportunities with professionals</li>
        <li>Skill development and hands-on experience</li>
        <li>Certificates of participation and achievement</li>
        <li>Enhancement of resume and career prospects</li>
    </ul>
</div>