<?php
/**
 * HRIS - Holiday Calendar Management
 * Admin Portal - Manage Holiday Calendar
 * File: admin/pages/leave/calendar.php
 */

// Page configuration
$pageTitle = 'Holiday Calendar';
$currentPage = 'leave';
$pageCss = ['tables', 'forms', 'calendar'];
$pageJs = ['attendance'];

// Sample holiday data
$holidays = [
    [
        'id' => 1,
        'name' => 'New Year\'s Day',
        'date' => '2025-01-01',
        'type' => 'regular',
        'description' => 'Celebration of the New Year',
        'applies_to' => 'all_sites',
        'is_movable' => false,
        'created_by' => 'HR Admin',
        'created_date' => '2024-12-01'
    ],
    [
        'id' => 2,
        'name' => 'People Power Anniversary',
        'date' => '2025-02-25',
        'type' => 'regular',
        'description' => 'EDSA People Power Revolution Anniversary',
        'applies_to' => 'all_sites',
        'is_movable' => false,
        'created_by' => 'HR Admin',
        'created_date' => '2024-12-01'
    ],
    [
        'id' => 3,
        'name' => 'Maundy Thursday',
        'date' => '2025-04-17',
        'type' => 'regular',
        'description' => 'Holy Thursday',
        'applies_to' => 'all_sites',
        'is_movable' => true,
        'created_by' => 'HR Admin',
        'created_date' => '2024-12-01'
    ],
    [
        'id' => 4,
        'name' => 'Good Friday',
        'date' => '2025-04-18',
        'type' => 'regular',
        'description' => 'Good Friday',
        'applies_to' => 'all_sites',
        'is_movable' => true,
        'created_by' => 'HR Admin',
        'created_date' => '2024-12-01'
    ],
    [
        'id' => 5,
        'name' => 'Araw ng Kagitingan',
        'date' => '2025-04-09',
        'type' => 'regular',
        'description' => 'Day of Valor (Bataan Day)',
        'applies_to' => 'all_sites',
        'is_movable' => false,
        'created_by' => 'HR Admin',
        'created_date' => '2024-12-01'
    ],
    [
        'id' => 6,
        'name' => 'Labor Day',
        'date' => '2025-05-01',
        'type' => 'regular',
        'description' => 'International Labor Day',
        'applies_to' => 'all_sites',
        'is_movable' => false,
        'created_by' => 'HR Admin',
        'created_date' => '2024-12-01'
    ],
    [
        'id' => 7,
        'name' => 'Independence Day',
        'date' => '2025-06-12',
        'type' => 'regular',
        'description' => 'Philippine Independence Day',
        'applies_to' => 'all_sites',
        'is_movable' => false,
        'created_by' => 'HR Admin',
        'created_date' => '2024-12-01'
    ],
    [
        'id' => 8,
        'name' => 'National Heroes Day',
        'date' => '2025-08-25',
        'type' => 'regular',
        'description' => 'National Heroes Day (Last Monday of August)',
        'applies_to' => 'all_sites',
        'is_movable' => true,
        'created_by' => 'HR Admin',
        'created_date' => '2024-12-01'
    ],
    [
        'id' => 9,
        'name' => 'All Saints\' Day',
        'date' => '2025-11-01',
        'type' => 'regular',
        'description' => 'All Saints Day',
        'applies_to' => 'all_sites',
        'is_movable' => false,
        'created_by' => 'HR Admin',
        'created_date' => '2024-12-01'
    ],
    [
        'id' => 10,
        'name' => 'Bonifacio Day',
        'date' => '2025-11-30',
        'type' => 'regular',
        'description' => 'Andres Bonifacio Day',
        'applies_to' => 'all_sites',
        'is_movable' => false,
        'created_by' => 'HR Admin',
        'created_date' => '2024-12-01'
    ],
    [
        'id' => 11,
        'name' => 'Christmas Day',
        'date' => '2025-12-25',
        'type' => 'regular',
        'description' => 'Christmas Day',
        'applies_to' => 'all_sites',
        'is_movable' => false,
        'created_by' => 'HR Admin',
        'created_date' => '2024-12-01'
    ],
    [
        'id' => 12,
        'name' => 'Rizal Day',
        'date' => '2025-12-30',
        'type' => 'regular',
        'description' => 'Dr. Jose Rizal Day',
        'applies_to' => 'all_sites',
        'is_movable' => false,
        'created_by' => 'HR Admin',
        'created_date' => '2024-12-01'
    ],
    [
        'id' => 13,
        'name' => 'Chinese New Year',
        'date' => '2025-01-29',
        'type' => 'special',
        'description' => 'Chinese New Year (Year of the Snake)',
        'applies_to' => 'all_sites',
        'is_movable' => true,
        'created_by' => 'HR Admin',
        'created_date' => '2024-12-01'
    ],
    [
        'id' => 14,
        'name' => 'Black Saturday',
        'date' => '2025-04-19',
        'type' => 'special',
        'description' => 'Black Saturday (Optional)',
        'applies_to' => 'selected_sites',
        'is_movable' => true,
        'created_by' => 'HR Admin',
        'created_date' => '2024-12-01'
    ],
    [
        'id' => 15,
        'name' => 'Quezon City Foundation Day',
        'date' => '2025-08-19',
        'type' => 'local',
        'description' => 'Quezon City Foundation Day',
        'applies_to' => 'Wise Choice Malabon,Central Admin Office', // Sites in Metro Manila area
        'is_movable' => false,
        'created_by' => 'Site Admin',
        'created_date' => '2024-12-15'
    ]
];

$sites = [
    'all_sites' => 'All Sites',
    'AMC Nueva Ecija' => 'AMC Nueva Ecija',
    'Wise Buy Lucena' => 'Wise Buy Lucena', 
    'Wise Choice Malabon' => 'Wise Choice Malabon',
    'Bravo CAA' => 'Bravo CAA',
    'Central Admin Office' => 'Central Admin Office'
];

// Get current year and month for calendar view
$currentYear = isset($_GET['year']) ? intval($_GET['year']) : date('Y');
$currentMonth = isset($_GET['month']) ? intval($_GET['month']) : date('n');

// Filter holidays for current view
$selectedType = isset($_GET['type']) ? $_GET['type'] : 'all';
$selectedSite = isset($_GET['site']) ? $_GET['site'] : 'all_sites';

// Include header
include_once '../../shared/config/config.php';
include_once '../includes/header.php';
?>

<!-- Filter Section -->
<div class="filter-section">
    <form method="GET" class="filter-form">
        <div class="filter-group">
            <label for="year">Year:</label>
            <select id="year" name="year" class="form-control">
                <?php for($y = date('Y') - 1; $y <= date('Y') + 2; $y++): ?>
                <option value="<?php echo $y; ?>" <?php echo $y == $currentYear ? 'selected' : ''; ?>><?php echo $y; ?></option>
                <?php endfor; ?>
            </select>
        </div>
        
        <div class="filter-group">
            <label for="month">Month:</label>
            <select id="month" name="month" class="form-control">
                <option value="">All Months</option>
                <?php
                $months = [
                    1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                    5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                    9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
                ];
                foreach($months as $num => $name):
                ?>
                <option value="<?php echo $num; ?>" <?php echo $num == $currentMonth ? 'selected' : ''; ?>><?php echo $name; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="filter-group">
            <label for="type">Holiday Type:</label>
            <select id="type" name="type" class="form-control">
                <option value="all" <?php echo $selectedType == 'all' ? 'selected' : ''; ?>>All Types</option>
                <option value="regular" <?php echo $selectedType == 'regular' ? 'selected' : ''; ?>>Regular Holiday</option>
                <option value="special" <?php echo $selectedType == 'special' ? 'selected' : ''; ?>>Special Holiday</option>
                <option value="local" <?php echo $selectedType == 'local' ? 'selected' : ''; ?>>Local Holiday</option>
            </select>
        </div>
        
        <div class="filter-group">
            <label for="site">Apply to Site:</label>
            <select id="site" name="site" class="form-control">
                <?php foreach($sites as $code => $name): ?>
                <option value="<?php echo $code; ?>" <?php echo $code == $selectedSite ? 'selected' : ''; ?>><?php echo $name; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fa fa-search"></i> Filter
            </button>
            <a href="calendar.php" class="btn btn-secondary">
                <i class="fa fa-refresh"></i> Reset
            </a>
        </div>
    </form>
</div>

<!-- Summary Cards -->
<div class="summary-cards">
    <div class="card">
        <div class="card-icon regular">
            <i class="fa fa-calendar-day"></i>
        </div>
        <div class="card-content">
            <h3><?php echo count(array_filter($holidays, function($h) { return $h['type'] === 'regular'; })); ?></h3>
            <p>Regular Holidays</p>
            <small>Government mandated</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon special">
            <i class="fa fa-calendar-plus"></i>
        </div>
        <div class="card-content">
            <h3><?php echo count(array_filter($holidays, function($h) { return $h['type'] === 'special'; })); ?></h3>
            <p>Special Holidays</p>
            <small>Special non-working days</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon local">
            <i class="fa fa-map-marker-alt"></i>
        </div>
        <div class="card-content">
            <h3><?php echo count(array_filter($holidays, function($h) { return $h['type'] === 'local'; })); ?></h3>
            <p>Local Holidays</p>
            <small>Site-specific holidays</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon upcoming">
            <i class="fa fa-clock"></i>
        </div>
        <div class="card-content">
            <h3><?php echo count(array_filter($holidays, function($h) { return strtotime($h['date']) > time() && strtotime($h['date']) < time() + (30*24*60*60); })); ?></h3>
            <p>Upcoming</p>
            <small>Next 30 days</small>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="page-actions">
    <div class="action-left">
        <button class="btn btn-success" onclick="importGovernmentHolidays()">
            <i class="fa fa-download"></i> Import Gov't Holidays
        </button>
        <button class="btn btn-info" onclick="exportHolidayCalendar()">
            <i class="fa fa-file-excel"></i> Export Calendar
        </button>
    </div>
    <div class="action-right">
        <button class="btn btn-warning" onclick="publishHolidays()">
            <i class="fa fa-bullhorn"></i> Publish to Employees
        </button>
        <button class="btn btn-primary" onclick="showAddHoliday()">
            <i class="fa fa-plus"></i> Add Holiday
        </button>
    </div>
</div>

<!-- Calendar View Toggle -->
<div class="view-toggle">
    <div class="toggle-buttons">
        <button class="btn btn-outline active" onclick="showCalendarView()" id="calendarViewBtn">
            <i class="fa fa-calendar-alt"></i> Calendar View
        </button>
        <button class="btn btn-outline" onclick="showListView()" id="listViewBtn">
            <i class="fa fa-list"></i> List View
        </button>
    </div>
</div>

<!-- Calendar View -->
<div class="calendar-container" id="calendarView">
    <div class="calendar-header">
        <button class="btn btn-sm btn-outline" onclick="navigateMonth(-1)">
            <i class="fa fa-chevron-left"></i>
        </button>
        <h3 id="calendarTitle"><?php echo date('F Y', mktime(0, 0, 0, $currentMonth, 1, $currentYear)); ?></h3>
        <button class="btn btn-sm btn-outline" onclick="navigateMonth(1)">
            <i class="fa fa-chevron-right"></i>
        </button>
    </div>
    
    <div class="calendar-grid">
        <div class="calendar-day-header">Sun</div>
        <div class="calendar-day-header">Mon</div>
        <div class="calendar-day-header">Tue</div>
        <div class="calendar-day-header">Wed</div>
        <div class="calendar-day-header">Thu</div>
        <div class="calendar-day-header">Fri</div>
        <div class="calendar-day-header">Sat</div>
        
        <?php
        // Generate calendar days
        $firstDay = mktime(0, 0, 0, $currentMonth, 1, $currentYear);
        $daysInMonth = date('t', $firstDay);
        $startDay = date('w', $firstDay);
        
        // Empty cells for days before month starts
        for($i = 0; $i < $startDay; $i++) {
            echo '<div class="calendar-day empty"></div>';
        }
        
        // Days of the month
        for($day = 1; $day <= $daysInMonth; $day++) {
            $currentDate = sprintf('%04d-%02d-%02d', $currentYear, $currentMonth, $day);
            $isToday = $currentDate === date('Y-m-d');
            $dayHolidays = array_filter($holidays, function($h) use ($currentDate) {
                return $h['date'] === $currentDate;
            });
            
            $dayClass = 'calendar-day';
            if($isToday) $dayClass .= ' today';
            if(count($dayHolidays) > 0) $dayClass .= ' has-holiday';
            
            echo '<div class="' . $dayClass . '" data-date="' . $currentDate . '" onclick="showDayDetails(\'' . $currentDate . '\')">';
            echo '<div class="day-number">' . $day . '</div>';
            
            foreach($dayHolidays as $holiday) {
                $typeClass = 'holiday-' . $holiday['type'];
                echo '<div class="holiday-indicator ' . $typeClass . '" title="' . htmlspecialchars($holiday['name']) . '">';
                echo '<small>' . substr($holiday['name'], 0, 15) . (strlen($holiday['name']) > 15 ? '...' : '') . '</small>';
                echo '</div>';
            }
            
            echo '</div>';
        }
        ?>
    </div>
</div>

<!-- List View -->
<div class="table-container" id="listView" style="display: none;">
    <div class="table-header">
        <h3><i class="fa fa-calendar"></i> Holiday Calendar</h3>
        <div class="table-actions">
            <input type="text" placeholder="Search holiday..." id="searchHoliday" class="form-control search-input">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table" id="holidaysTable">
            <thead>
                <tr>
                    <th>
                        <input type="checkbox" id="selectAll">
                    </th>
                    <th>Holiday Name</th>
                    <th>Date</th>
                    <th>Day</th>
                    <th>Type</th>
                    <th>Applies To</th>
                    <th>Description</th>
                    <th>Movable</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($holidays as $holiday): ?>
                <tr data-type="<?php echo $holiday['type']; ?>">
                    <td>
                        <input type="checkbox" class="holiday-checkbox" value="<?php echo $holiday['id']; ?>">
                    </td>
                    <td>
                        <div class="holiday-name">
                            <strong><?php echo $holiday['name']; ?></strong>
                        </div>
                    </td>
                    <td>
                        <div class="holiday-date">
                            <strong><?php echo date('M j, Y', strtotime($holiday['date'])); ?></strong>
                            <?php
                            $daysFromNow = (strtotime($holiday['date']) - time()) / (24*60*60);
                            if($daysFromNow >= 0 && $daysFromNow <= 30):
                            ?>
                            <small class="text-success d-block">In <?php echo ceil($daysFromNow); ?> days</small>
                            <?php elseif($daysFromNow < 0 && $daysFromNow >= -30): ?>
                            <small class="text-muted d-block"><?php echo abs(ceil($daysFromNow)); ?> days ago</small>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <?php echo date('l', strtotime($holiday['date'])); ?>
                    </td>
                    <td>
                        <span class="holiday-type-badge type-<?php echo $holiday['type']; ?>">
                            <?php echo ucfirst($holiday['type']); ?>
                        </span>
                    </td>
                    <td>
                        <div class="applies-to">
                            <?php if($holiday['applies_to'] === 'all_sites'): ?>
                            <span class="badge badge-success">All Sites</span>
                            <?php elseif($holiday['applies_to'] === 'selected_sites'): ?>
                            <span class="badge badge-warning">Selected Sites</span>
                            <?php else: ?>
                            <span class="badge badge-info">Specific Sites</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <div class="holiday-description" title="<?php echo htmlspecialchars($holiday['description']); ?>">
                            <?php echo substr($holiday['description'], 0, 40) . (strlen($holiday['description']) > 40 ? '...' : ''); ?>
                        </div>
                    </td>
                    <td>
                        <?php if($holiday['is_movable']): ?>
                        <span class="badge badge-warning">
                            <i class="fa fa-arrows-alt"></i> Movable
                        </span>
                        <?php else: ?>
                        <span class="badge badge-secondary">Fixed</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-xs btn-primary" onclick="viewHolidayDetails(<?php echo $holiday['id']; ?>)" title="View Details">
                                <i class="fa fa-eye"></i>
                            </button>
                            <button class="btn btn-xs btn-warning" onclick="editHoliday(<?php echo $holiday['id']; ?>)" title="Edit">
                                <i class="fa fa-edit"></i>
                            </button>
                            <?php if($holiday['type'] === 'local'): ?>
                            <button class="btn btn-xs btn-danger" onclick="deleteHoliday(<?php echo $holiday['id']; ?>)" title="Delete">
                                <i class="fa fa-trash"></i>
                            </button>
                            <?php endif; ?>
                            <button class="btn btn-xs btn-info" onclick="duplicateHoliday(<?php echo $holiday['id']; ?>)" title="Duplicate">
                                <i class="fa fa-copy"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Holiday Details Modal -->
<div id="holidayDetailsModal" class="modal">
    <div class="modal-content large">
        <div class="modal-header">
            <h4>Holiday Details</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <div id="holidayDetailsContent">
                <!-- Content loaded via JavaScript -->
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-warning" id="editHolidayBtn" onclick="editFromModal()">Edit Holiday</button>
            <button class="btn btn-info" onclick="checkPayrollImpact()">Check Payroll Impact</button>
            <button class="btn btn-secondary" data-modal-close>Close</button>
        </div>
    </div>
</div>

<!-- Add/Edit Holiday Modal -->
<div id="addHolidayModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h4 id="holidayModalTitle">Add Holiday</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <form id="addHolidayForm">
                <input type="hidden" id="holidayId">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="holidayName">Holiday Name: <span class="required">*</span></label>
                        <input type="text" id="holidayName" class="form-control" placeholder="Enter holiday name" required>
                    </div>
                    <div class="form-group">
                        <label for="holidayDate">Date: <span class="required">*</span></label>
                        <input type="date" id="holidayDate" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="holidayType">Holiday Type: <span class="required">*</span></label>
                        <select id="holidayType" class="form-control" required>
                            <option value="">Select type...</option>
                            <option value="regular">Regular Holiday</option>
                            <option value="special">Special Holiday</option>
                            <option value="local">Local Holiday</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="appliesTo">Applies To:</label>
                        <select id="appliesTo" class="form-control">
                            <option value="all_sites">All Sites</option>
                            <option value="selected_sites">Selected Sites</option>
                        </select>
                    </div>
                    <div class="form-group" id="siteSelectionGroup" style="display: none;">
                        <label for="selectedSites">Select Sites:</label>
                        <div class="checkbox-group">
                            <?php foreach($sites as $code => $name): ?>
                            <?php if($code !== 'all_sites'): ?>
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input site-checkbox" value="<?php echo $code; ?>" id="site_<?php echo $code; ?>">
                                <label class="form-check-label" for="site_<?php echo $code; ?>"><?php echo $name; ?></label>
                            </div>
                            <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="isMovable">Holiday Nature:</label>
                        <select id="isMovable" class="form-control">
                            <option value="0">Fixed Date</option>
                            <option value="1">Movable Date</option>
                        </select>
                    </div>
                    <div class="form-group full-width">
                        <label for="holidayDescription">Description:</label>
                        <textarea id="holidayDescription" class="form-control" rows="3" placeholder="Brief description of the holiday..."></textarea>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-primary" onclick="saveHoliday()">Save Holiday</button>
            <button class="btn btn-secondary" data-modal-close>Cancel</button>
        </div>
    </div>
</div>

<!-- Day Details Modal -->
<div id="dayDetailsModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h4>Day Details</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <div id="dayDetailsContent">
                <!-- Content loaded via JavaScript -->
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-primary" onclick="addHolidayToDay()">Add Holiday</button>
            <button class="btn btn-secondary" data-modal-close>Close</button>
        </div>
    </div>
</div>

<script>
// Holiday data for JavaScript operations
const holidayData = <?php echo json_encode($holidays); ?>;
const sitesData = <?php echo json_encode($sites); ?>;
let currentViewYear = <?php echo $currentYear; ?>;
let currentViewMonth = <?php echo $currentMonth; ?>;

function showCalendarView() {
    document.getElementById('calendarView').style.display = 'block';
    document.getElementById('listView').style.display = 'none';
    document.getElementById('calendarViewBtn').classList.add('active');
    document.getElementById('listViewBtn').classList.remove('active');
}

function showListView() {
    document.getElementById('calendarView').style.display = 'none';
    document.getElementById('listView').style.display = 'block';
    document.getElementById('listViewBtn').classList.add('active');
    document.getElementById('calendarViewBtn').classList.remove('active');
}

function navigateMonth(direction) {
    currentViewMonth += direction;
    if (currentViewMonth < 1) {
        currentViewMonth = 12;
        currentViewYear--;
    } else if (currentViewMonth > 12) {
        currentViewMonth = 1;
        currentViewYear++;
    }
    
    // Update URL and reload calendar
    const url = new URL(window.location);
    url.searchParams.set('year', currentViewYear);
    url.searchParams.set('month', currentViewMonth);
    window.location.href = url.toString();
}

function showDayDetails(date) {
    const dayHolidays = holidayData.filter(h => h.date === date);
    const dayName = new Date(date).toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
    
    let content = `<div class="day-details">
        <h5>${dayName}</h5>`;
    
    if (dayHolidays.length > 0) {
        content += '<div class="day-holidays">';
        dayHolidays.forEach(holiday => {
            content += `
                <div class="holiday-item">
                    <div class="holiday-header">
                        <strong>${holiday.name}</strong>
                        <span class="holiday-type-badge type-${holiday.type}">${holiday.type}</span>
                    </div>
                    <p>${holiday.description}</p>
                    <small class="text-muted">Applies to: ${holiday.applies_to === 'all_sites' ? 'All Sites' : 'Selected Sites'}</small>
                </div>
            `;
        });
        content += '</div>';
    } else {
        content += '<p class="text-muted">No holidays on this date.</p>';
    }
    
    content += '</div>';
    
    document.getElementById('dayDetailsContent').innerHTML = content;
    document.getElementById('dayDetailsModal').style.display = 'block';
    document.getElementById('dayDetailsModal').dataset.date = date;
}

function showAddHoliday() {
    document.getElementById('addHolidayModal').style.display = 'block';
    document.getElementById('holidayModalTitle').textContent = 'Add Holiday';
    document.getElementById('addHolidayForm').reset();
    document.getElementById('holidayId').value = '';
    
    // Set default date to today
    document.getElementById('holidayDate').value = new Date().toISOString().split('T')[0];
}

function viewHolidayDetails(holidayId) {
    const holiday = holidayData.find(h => h.id == holidayId);
    if (!holiday) return;
    
    const content = `
        <div class="holiday-details">
            <div class="detail-section">
                <h5>Holiday Information</h5>
                <div class="detail-grid">
                    <div class="detail-item">
                        <label>Name:</label>
                        <span>${holiday.name}</span>
                    </div>
                    <div class="detail-item">
                        <label>Date:</label>
                        <span>${new Date(holiday.date).toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}</span>
                    </div>
                    <div class="detail-item">
                        <label>Type:</label>
                        <span class="holiday-type-badge type-${holiday.type}">${holiday.type}</span>
                    </div>
                    <div class="detail-item">
                        <label>Applies To:</label>
                        <span>${holiday.applies_to === 'all_sites' ? 'All Sites' : 'Selected Sites'}</span>
                    </div>
                    <div class="detail-item">
                        <label>Nature:</label>
                        <span>${holiday.is_movable ? 'Movable Date' : 'Fixed Date'}</span>
                    </div>
                </div>
            </div>
            
            <div class="detail-section">
                <h5>Description</h5>
                <p>${holiday.description}</p>
            </div>
            
            <div class="detail-section">
                <h5>Administrative Details</h5>
                <div class="detail-grid">
                    <div class="detail-item">
                        <label>Created By:</label>
                        <span>${holiday.created_by}</span>
                    </div>
                    <div class="detail-item">
                        <label>Created Date:</label>
                        <span>${new Date(holiday.created_date).toLocaleDateString()}</span>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('holidayDetailsContent').innerHTML = content;
    document.getElementById('holidayDetailsModal').style.display = 'block';
    document.getElementById('holidayDetailsModal').dataset.holidayId = holidayId;
}

function editHoliday(holidayId) {
    const holiday = holidayData.find(h => h.id == holidayId);
    if (!holiday) return;
    
    document.getElementById('addHolidayModal').style.display = 'block';
    document.getElementById('holidayModalTitle').textContent = 'Edit Holiday';
    document.getElementById('holidayId').value = holidayId;
    document.getElementById('holidayName').value = holiday.name;
    document.getElementById('holidayDate').value = holiday.date;
    document.getElementById('holidayType').value = holiday.type;
    document.getElementById('appliesTo').value = holiday.applies_to;
    document.getElementById('isMovable').value = holiday.is_movable ? '1' : '0';
    document.getElementById('holidayDescription').value = holiday.description;
    
    // Handle site selection if applicable
    if (holiday.applies_to === 'selected_sites') {
        document.getElementById('siteSelectionGroup').style.display = 'block';
        const selectedSites = holiday.applies_to.split(',');
        document.querySelectorAll('.site-checkbox').forEach(cb => {
            cb.checked = selectedSites.includes(cb.value);
        });
    }
}

function editFromModal() {
    const holidayId = document.getElementById('holidayDetailsModal').dataset.holidayId;
    document.getElementById('holidayDetailsModal').style.display = 'none';
    editHoliday(holidayId);
}

function saveHoliday() {
    if (!document.getElementById('addHolidayForm').checkValidity()) {
        alert('Please fill in all required fields');
        return;
    }
    
    const holidayId = document.getElementById('holidayId').value;
    const action = holidayId ? 'updated' : 'created';
    const appliesTo = document.getElementById('appliesTo').value;
    
    // Validate site selection if needed
    if (appliesTo === 'selected_sites') {
        const selectedSites = Array.from(document.querySelectorAll('.site-checkbox:checked')).map(cb => cb.value);
        if (selectedSites.length === 0) {
            alert('Please select at least one site');
            return;
        }
    }
    
    if (confirm('Save holiday?')) {
        alert('Holiday ' + action + ' successfully!');
        document.getElementById('addHolidayModal').style.display = 'none';
        location.reload();
    }
}

function deleteHoliday(holidayId) {
    const holiday = holidayData.find(h => h.id == holidayId);
    if (confirm(`Delete holiday "${holiday.name}"?\n\nThis action cannot be undone.`)) {
        alert('Holiday deleted successfully!');
        location.reload();
    }
}

function duplicateHoliday(holidayId) {
    const holiday = holidayData.find(h => h.id == holidayId);
    if (!holiday) return;
    
    document.getElementById('addHolidayModal').style.display = 'block';
    document.getElementById('holidayModalTitle').textContent = 'Duplicate Holiday';
    document.getElementById('holidayId').value = '';
    document.getElementById('holidayName').value = holiday.name + ' (Copy)';
    document.getElementById('holidayDate').value = '';
    document.getElementById('holidayType').value = holiday.type;
    document.getElementById('appliesTo').value = holiday.applies_to;
    document.getElementById('isMovable').value = holiday.is_movable ? '1' : '0';
    document.getElementById('holidayDescription').value = holiday.description;
}

function addHolidayToDay() {
    const date = document.getElementById('dayDetailsModal').dataset.date;
    document.getElementById('dayDetailsModal').style.display = 'none';
    
    showAddHoliday();
    document.getElementById('holidayDate').value = date;
}

function importGovernmentHolidays() {
    if (confirm('Import official government holidays for the current year?\n\nThis will add/update government-declared holidays.')) {
        alert('Government holidays imported successfully!');
        location.reload();
    }
}

function exportHolidayCalendar() {
    const year = document.getElementById('year').value;
    alert('Exporting holiday calendar for ' + year + '...');
    // Implementation for Excel/PDF export
}

function publishHolidays() {
    if (confirm('Publish current holiday calendar to all employees?\n\nThis will notify all employees via email and portal notifications.')) {
        alert('Holiday calendar published successfully!');
    }
}

function checkPayrollImpact() {
    const holidayId = document.getElementById('holidayDetailsModal').dataset.holidayId;
    alert('Checking payroll impact for holiday ID: ' + holidayId);
    // Implementation for payroll impact analysis
}

// Handle applies to selection
document.getElementById('appliesTo').addEventListener('change', function() {
    const siteSelectionGroup = document.getElementById('siteSelectionGroup');
    if (this.value === 'selected_sites') {
        siteSelectionGroup.style.display = 'block';
    } else {
        siteSelectionGroup.style.display = 'none';
        // Uncheck all site checkboxes
        document.querySelectorAll('.site-checkbox').forEach(cb => cb.checked = false);
    }
});

// Search functionality
document.getElementById('searchHoliday').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#holidaysTable tbody tr');
    
    rows.forEach(row => {
        const holidayName = row.cells[1].textContent.toLowerCase();
        const description = row.cells[6].textContent.toLowerCase();
        const type = row.cells[4].textContent.toLowerCase();
        
        if (holidayName.includes(searchTerm) || description.includes(searchTerm) || type.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

// Select all functionality
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.holiday-checkbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
});

// Modal close functionality
document.querySelectorAll('.modal-close, [data-modal-close]').forEach(element => {
    element.addEventListener('click', function() {
        document.querySelectorAll('.modal').forEach(modal => {
            modal.style.display = 'none';
        });
    });
});

// Auto-submit filter form on change
document.querySelectorAll('.filter-form select').forEach(select => {
    select.addEventListener('change', function() {
        document.querySelector('.filter-form').submit();
    });
});

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    // Highlight today in calendar
    const today = new Date().toISOString().split('T')[0];
    const todayCell = document.querySelector(`[data-date="${today}"]`);
    if (todayCell) {
        todayCell.classList.add('today');
    }
    
    // Set up calendar tooltips
    document.querySelectorAll('.holiday-indicator').forEach(indicator => {
        indicator.addEventListener('mouseenter', function() {
            const tooltip = this.getAttribute('title');
            // Simple tooltip implementation could be added here
        });
    });
});
</script>

<?php include_once '../includes/footer.php'; ?>