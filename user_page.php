<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="Dstyle.css">
    <title>CraveCast - Dashboard</title>
</head>
<body>

    <div class="sidebar">
        <a href="user_page.php" class="logo">
            <div class="logo-name"><span>Crave</span>Cast</div>
        </a>
        <ul class="side-menu">
            <li class="active"><a href="user_page.php"><i class='bx bxs-dashboard'></i>Dashboard</a></li>
            <li><a href="sales_trends.php"><i class='bx bx-store-alt'></i>Sales Trends</a></li>
            <li><a href="forecast.php"><i class='bx bx-analyse'></i>Forecast</a></li>
            <li><a href="events.php"><i class='bx bx-message-square-dots'></i>Events</a></li>
            <li><a href="upload_data.php"><i class='bx bx-cloud-upload'></i>Upload Data</a></li>
            <li><a href="users.php"><i class='bx bx-group'></i>Users</a></li>
            <li><a href="settings.php"><i class='bx bx-cog'></i>Settings</a></li>
        </ul>
        <ul class="side-menu">
            <li>
                <a href="logout.php" class="logout">
                    <i class='bx bx-log-out-circle'></i>
                    Logout
                </a>
            </li>
        </ul>
    </div>
    <div class="content">
        <nav>
            <i class='bx bx-menu'></i>
            <form action="#" style="flex-grow: 1;"></form> <a href="#" class="notif" id="notif-btn">
                <i class='bx bx-bell'></i>
                <span class="count">12</span>
            </a>
            
            <a href="#" class="profile">
                <img src="logo.png">
            </a>
        </nav>
        <main>
            <div class="header">
                <h1>Dashboard</h1>
            </div>

            <ul class="insights">
                <li>
                    <i class='bx bx-calendar-check'></i>
                    <span class="info">
                        <h3>200</h3>
                        <p>Daily Product Sold</p>
                    </span>
                </li>
                <li><i class='bx bx-show-alt'></i>
                    <span class="info">
                        <h3>150</h3>
                        <p>New Customers</p>
                    </span>
                </li>
                <li><i class='bx bx-line-chart'></i>
                    <span class="info">
                        <h3>1400</h3>
                        <p>Weekly Total Sales</p>
                    </span>
                </li>
                <li><i class='bx bx-dollar-circle'></i>
                    <span class="info">
                        <h3>3300</h3>
                        <p>Daily Total Sales</p>
                    </span>
                </li>
            </ul>

            <div class="bottom-data">
                <div class="orders">
                    <div class="header">
                        <i class='bx bx-analyse'></i>
                        <h3>Weather Forecast</h3>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Condition</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><p>Sunny</p></td>
                                <td>14-08-2023</td>
                                <td><span class="status completed">Completed</span></td>
                            </tr>
                            <tr>
                                <td><p>Rainy</p></td>
                                <td>14-08-2023</td>
                                <td><span class="status pending">Pending</span></td>
                            </tr>
                            <tr>
                                <td><p>Cloudy</p></td>
                                <td>14-08-2023</td>
                                <td><span class="status process">Processing</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="reminders">
                    <div class="header">
                        <i class='bx bx-note'></i>
                        <h3>Reminders</h3>
                    </div>
                    <ul class="task-list">
                        <li class="completed">
                            <div class="task-title">
                                <i class='bx bx-check-circle'></i>
                                <p>Restock Ice</p>
                            </div>
                            <i class='bx bx-dots-vertical-rounded'></i>
                        </li>
                        <li class="completed">
                            <div class="task-title">
                                <i class='bx bx-check-circle'></i>
                                <p>Restock Pearl</p>
                            </div>
                            <i class='bx bx-dots-vertical-rounded'></i>
                        </li>
                        <li class="not-completed">
                            <div class="task-title">
                                <i class='bx bx-x-circle'></i>
                                <p>Restock Matcha Flavor</p>
                            </div>
                            <i class='bx bx-dots-vertical-rounded'></i>
                        </li>
                    </ul>
                </div>
            </div>
        </main>
    </div>

    <script src="Dindex.js"></script>
</body>
</html>