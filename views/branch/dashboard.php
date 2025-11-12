<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Branch Dashboard</title>
    <link rel="stylesheet" href="/assets/css/dashboard.css">
</head>

<body>
    <div class="dashboard-container">
        <h1>Dashboard for Branch: <?= htmlspecialchars($branch->name) ?></h1>

        <div class="stats-overview">
            <div class="stat-card">
                <h2>Total Employees</h2>
                <p>12 employees</p>
            </div>
            <div class="stat-card">
                <h2>Active Projects</h2>
                <p> 2 active projects</p>
            </div>
            <div class="stat-card">
                <h2>Pending Tasks</h2>
                <p> 2 pending tasks </p>
            </div>
        </div>

        <div class="recent-activities">
            <h2>Recent Activities</h2>
            <!-- <ul>
                < ?php foreach ($branch->getRecentActivities() as $activity): ?>
                    <li>< ?= htmlspecialchars($activity->description) ?> - < ?= htmlspecialchars($activity->created_at) ?></li>
                < ?php endforeach; ?>
            </ul> -->
        </div>
    </div>

</body>
</html>