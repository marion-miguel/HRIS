<?php
/**
 * Performance Goals & KPIs - Employee View
 * 
 * This file provides a view for employees to track their KPIs, goals,
 * and performance metrics.
 * 
 * PHP version 7.4+
 * 
 * @category   Performance
 * @package    HRIS
 * @author     HRIS Team
 * @version    1.0.0
 */

$pageTitle = "My Goals & KPIs";
$pageCss = ["tables", "forms", "performance"];
$pageJs = ["performance", "charts"];
include_once "../includes/header.php";

// Get employee ID from the session
$employeeId = $_SESSION['employee_id'] ?? 0;

// Using relative path import
include_once "../../shared/helpers/functions.php";
include_once "../../shared/helpers/date-helper.php";

// Get current period
$currentYear = date('Y');
$currentQuarter = ceil(date('n') / 3);
$currentPeriod = "$currentYear Q$currentQuarter";

// Check if a different period is requested
$selectedPeriod = $_GET['period'] ?? $currentPeriod;

// Mock data for demonstration - in production, this would come from the database
$periods = ["2025 Q1", "2025 Q2", "2024 Q4", "2024 Q3"];

$kpiData = [
    "2025 Q2" => [
        'status' => 'In Progress',
        'start_date' => '2025-04-01',
        'end_date' => '2025-06-30',
        'overall_completion' => 45,
        'last_updated' => '2025-04-15',
        'categories' => [
            [
                'name' => 'Sales Performance',
                'weight' => 40,
                'kpis' => [
                    [
                        'id' => 1,
                        'name' => 'Monthly Sales Target',
                        'description' => 'Achieve monthly sales target of ₱500,000',
                        'target' => '₱500,000',
                        'actual' => '₱225,000',
                        'unit' => 'PHP',
                        'completion' => 45,
                        'status' => 'In Progress',
                        'tracking' => [
                            'Apr' => 45,
                            'May' => 0,
                            'Jun' => 0
                        ]
                    ],
                    [
                        'id' => 2,
                        'name' => 'New Client Acquisition',
                        'description' => 'Acquire 15 new clients by the end of the quarter',
                        'target' => 15,
                        'actual' => 6,
                        'unit' => 'clients',
                        'completion' => 40,
                        'status' => 'In Progress',
                        'tracking' => [
                            'Apr' => 40,
                            'May' => 0,
                            'Jun' => 0
                        ]
                    ]
                ]
            ],
            [
                'name' => 'Customer Service',
                'weight' => 30,
                'kpis' => [
                    [
                        'id' => 3,
                        'name' => 'Customer Satisfaction',
                        'description' => 'Maintain customer satisfaction rating of at least 4.5/5.0',
                        'target' => 4.5,
                        'actual' => 4.7,
                        'unit' => 'rating',
                        'completion' => 100,
                        'status' => 'On Track',
                        'tracking' => [
                            'Apr' => 100,
                            'May' => 0,
                            'Jun' => 0
                        ]
                    ],
                    [
                        'id' => 4,
                        'name' => 'Response Time',
                        'description' => 'Respond to all customer inquiries within 4 hours',
                        'target' => 4,
                        'actual' => 3.5,
                        'unit' => 'hours',
                        'completion' => 100,
                        'status' => 'On Track',
                        'tracking' => [
                            'Apr' => 100,
                            'May' => 0,
                            'Jun' => 0
                        ]
                    ]
                ]
            ],
            [
                'name' => 'Professional Development',
                'weight' => 30,
                'kpis' => [
                    [
                        'id' => 5,
                        'name' => 'Sales Certification',
                        'description' => 'Complete advanced sales certification program',
                        'target' => 100,
                        'actual' => 25,
                        'unit' => '%',
                        'completion' => 25,
                        'status' => 'Behind Schedule',
                        'tracking' => [
                            'Apr' => 25,
                            'May' => 0,
                            'Jun' => 0
                        ]
                    ],
                    [
                        'id' => 6,
                        'name' => 'Training Hours',
                        'description' => 'Complete 20 hours of professional development training',
                        'target' => 20,
                        'actual' => 5,
                        'unit' => 'hours',
                        'completion' => 25,
                        'status' => 'On Track',
                        'tracking' => [
                            'Apr' => 25,
                            'May' => 0,
                            'Jun' => 0
                        ]
                    ]
                ]
            ]
        ]
    ],
    "2025 Q1" => [
        'status' => 'Completed',
        'start_date' => '2025-01-01',
        'end_date' => '2025-03-31',
        'overall_completion' => 92,
        'last_updated' => '2025-04-05',
        'categories' => [
            [
                'name' => 'Sales Performance',
                'weight' => 40,
                'kpis' => [
                    [
                        'id' => 7,
                        'name' => 'Monthly Sales Target',
                        'description' => 'Achieve monthly sales target of ₱450,000',
                        'target' => '₱450,000',
                        'actual' => '₱475,000',
                        'unit' => 'PHP',
                        'completion' => 100,
                        'status' => 'Completed',
                        'tracking' => [
                            'Jan' => 80,
                            'Feb' => 95,
                            'Mar' => 100
                        ]
                    ],
                    [
                        'id' => 8,
                        'name' => 'New Client Acquisition',
                        'description' => 'Acquire 12 new clients by the end of the quarter',
                        'target' => 12,
                        'actual' => 10,
                        'unit' => 'clients',
                        'completion' => 83,
                        'status' => 'Completed',
                        'tracking' => [
                            'Jan' => 25,
                            'Feb' => 58,
                            'Mar' => 83
                        ]
                    ]
                ]
            ],
            [
                'name' => 'Customer Service',
                'weight' => 30,
                'kpis' => [
                    [
                        'id' => 9,
                        'name' => 'Customer Satisfaction',
                        'description' => 'Maintain customer satisfaction rating of at least 4.5/5.0',
                        'target' => 4.5,
                        'actual' => 4.6,
                        'unit' => 'rating',
                        'completion' => 100,
                        'status' => 'Completed',
                        'tracking' => [
                            'Jan' => 98,
                            'Feb' => 100,
                            'Mar' => 100
                        ]
                    ]
                ]
            ],
            [
                'name' => 'Professional Development',
                'weight' => 30,
                'kpis' => [
                    [
                        'id' => 10,
                        'name' => 'Training Hours',
                        'description' => 'Complete 15 hours of professional development training',
                        'target' => 15,
                        'actual' => 12,
                        'unit' => 'hours',
                        'completion' => 80,
                        'status' => 'Completed',
                        'tracking' => [
                            'Jan' => 20,
                            'Feb' => 40,
                            'Mar' => 80
                        ]
                    ]
                ]
            ]
        ]
    ]
];

// Get the data for the selected period
$periodData = $kpiData[$selectedPeriod] ?? null;

// Helper function to generate progress bar
function generateProgressBar($percentage, $status = null) {
    $statusClass = '';
    if ($status !== null) {
        $statusClass = 'status-' . strtolower(str_replace(' ', '-', $status));
    } else {
        // Determine status based on percentage
        if ($percentage >= 90) {
            $statusClass = 'status-completed';
        } elseif ($percentage >= 60) {
            $statusClass = 'status-on-track';
        } elseif ($percentage >= 40) {
            $statusClass = 'status-in-progress';
        } else {
            $statusClass = 'status-behind-schedule';
        }
    }
    
    return '
    <div class="progress-container">
        <div class="progress-bar ' . $statusClass . '" style="width: ' . $percentage . '%;">
            <span class="progress-text">' . $percentage . '%</span>
        </div>
    </div>';
}

// Helper function to get status class
function getStatusClass($status) {
    return 'status-' . strtolower(str_replace(' ', '-', $status));
}
?>

<!-- Main content container -->
<div class="content-container">
    <div class="page-header">
        <h1>My Goals & KPIs</h1>
        <p>Track your performance metrics and goals</p>
    </div>
    
    <!-- Period selector -->
    <div class="period-selector">
        <form method="get" action="employee/pages/performance/goals.php" class="inline-form">
            <div class="form-group">
                <label for="period">Select Period:</label>
                <select name="period" id="period" class="form-control" onchange="this.form.submit()">
                    <?php foreach ($periods as $period): ?>
                        <option value="<?php echo $period; ?>" <?php echo ($period === $selectedPeriod) ? 'selected' : ''; ?>>
                            <?php echo $period; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>
    </div>
    
    <?php if ($periodData === null): ?>
        <!-- No data available -->
        <div class="card full-width">
            <div class="card-body">
                <div class="empty-state">
                    <i class="fa fa-chart-line"></i>
                    <p>No KPI data available for the selected period.</p>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Period overview -->
        <div class="card full-width">
            <div class="card-header">
                <h2><?php echo $selectedPeriod; ?> KPIs Overview</h2>
                <div class="card-header-actions">
                    <span class="period-status <?php echo getStatusClass($periodData['status']); ?>">
                        <?php echo $periodData['status']; ?>
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="period-meta">
                    <div class="meta-item">
                        <label>Period:</label>
                        <span><?php echo formatDate($periodData['start_date']); ?> to <?php echo formatDate($periodData['end_date']); ?></span>
                    </div>
                    <div class="meta-item">
                        <label>Last Updated:</label>
                        <span><?php echo formatDate($periodData['last_updated']); ?></span>
                    </div>
                </div>
                
                <div class="overall-progress">
                    <h3>Overall Completion</h3>
                    <?php echo generateProgressBar($periodData['overall_completion']); ?>
                </div>
                
                <div id="kpi-summary-chart" class="chart-container" 
                     data-categories="<?php echo htmlspecialchars(json_encode(array_map(function($cat) { return $cat['name']; }, $periodData['categories']))); ?>"
                     data-weights="<?php echo htmlspecialchars(json_encode(array_map(function($cat) { return $cat['weight']; }, $periodData['categories']))); ?>">
                    <!-- Chart will be rendered by JavaScript -->
                </div>
            </div>
        </div>
        
        <!-- KPI categories -->
        <?php foreach ($periodData['categories'] as $category): ?>
            <div class="card full-width">
                <div class="card-header">
                    <h2><?php echo $category['name']; ?></h2>
                    <div class="card-header-actions">
                        <span class="weight-badge">Weight: <?php echo $category['weight']; ?>%</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="kpi-list">
                        <?php foreach ($category['kpis'] as $kpi): ?>
                            <div class="kpi-item">
                                <div class="kpi-header">
                                    <div class="kpi-title">
                                        <h3><?php echo $kpi['name']; ?></h3>
                                        <span class="kpi-status <?php echo getStatusClass($kpi['status']); ?>">
                                            <?php echo $kpi['status']; ?>
                                        </span>
                                    </div>
                                    <div class="kpi-description">
                                        <p><?php echo $kpi['description']; ?></p>
                                    </div>
                                </div>
                                
                                <div class="kpi-metrics">
                                    <div class="metric-group">
                                        <div class="metric">
                                            <label>Target:</label>
                                            <span><?php echo $kpi['target']; ?> <?php echo $kpi['unit']; ?></span>
                                        </div>
                                        <div class="metric">
                                            <label>Actual:</label>
                                            <span><?php echo $kpi['actual']; ?> <?php echo $kpi['unit']; ?></span>
                                        </div>
                                    </div>
                                    
                                    <div class="kpi-progress">
                                        <?php echo generateProgressBar($kpi['completion'], $kpi['status']); ?>
                                    </div>
                                </div>
                                
                                <?php if (!empty($kpi['tracking'])): ?>
                                    <div class="kpi-tracking">
                                        <h4>Monthly Progress</h4>
                                        <div class="tracking-bars">
                                            <?php foreach ($kpi['tracking'] as $month => $value): ?>
                                                <div class="tracking-bar-item">
                                                    <label><?php echo $month; ?></label>
                                                    <div class="mini-progress">
                                                        <div class="mini-progress-bar" style="width: <?php echo $value; ?>%"></div>
                                                    </div>
                                                    <span><?php echo $value; ?>%</span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        
        <!-- Development Plan section if this is the current period -->
        <?php if ($selectedPeriod === $currentPeriod): ?>
            <div class="card full-width">
                <div class="card-header">
                    <h2>Development Plan</h2>
                </div>
                <div class="card-body">
                    <div class="development-plan">
                        <div class="plan-section">
                            <h3>Career Goals</h3>
                            <ul class="goal-list">
                                <li>Complete advanced sales certification by end of Q2 2025</li>
                                <li>Develop team leadership skills through mentoring junior staff</li>
                                <li>Improve project management capabilities through training</li>
                            </ul>
                        </div>
                        
                        <div class="plan-section">
                            <h3>Training Opportunities</h3>
                            <div class="training-list">
                                <div class="training-item">
                                    <div class="training-info">
                                        <h4>Advanced Sales Techniques Workshop</h4>
                                        <p>Online course with certification - 10 hours</p>
                                    </div>
                                    <div class="training-status">
                                        <span class="status-in-progress">In Progress</span>
                                    </div>
                                </div>
                                
                                <div class="training-item">
                                    <div class="training-info">
                                        <h4>Leadership Development Program</h4>
                                        <p>In-person training sessions - 15 hours</p>
                                    </div>
                                    <div class="training-status">
                                        <span class="status-scheduled">Scheduled</span>
                                    </div>
                                </div>
                                
                                <div class="training-item">
                                    <div class="training-info">
                                        <h4>Project Management Essentials</h4>
                                        <p>Self-paced online course - 8 hours</p>
                                    </div>
                                    <div class="training-status">
                                        <span class="status-not-started">Not Started</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">
        <h3>My Goals</h3>
    </div>
    <div class="card-body">
        <ul>
            <li>Complete HRIS training by June</li>
            <li>Improve attendance to 98%</li>
        </ul>
    </div>
</div>

<?php
// Include the footer
include_once "../includes/footer.php";
?>