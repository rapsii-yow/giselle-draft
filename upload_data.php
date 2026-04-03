<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="Dstyle.css">
    <title>CraveCast - Upload Data</title>
</head>
<body>

    <div class="sidebar">
        <a href="user_page.php" class="logo">
            <div class="logo-name"><span>Crave</span>Cast</div>
        </a>
        <ul class="side-menu">
            <li><a href="user_page.php"><i class='bx bxs-dashboard'></i>Dashboard</a></li>
            <li><a href="sales_trends.php"><i class='bx bx-store-alt'></i>Sales Trends</a></li>
            <li><a href="forecast.php"><i class='bx bx-analyse'></i>Forecast</a></li>
            <li><a href="events.php"><i class='bx bx-message-square-dots'></i>Events</a></li>
            <li class="active"><a href="upload_data.php"><i class='bx bx-cloud-upload'></i>Upload Data</a></li>
            <li><a href="users.php"><i class='bx bx-group'></i>Users</a></li>
            <li><a href="settings.php"><i class='bx bx-cog'></i>Settings</a></li>
        </ul>
        <ul class="side-menu">
            <li>
                <a href="logout.php" class="logout">
                    <i class='bx bx-log-out-circle'></i>Logout
                </a>
            </li>
        </ul>
    </div>
    <div class="content">
        <nav>
            <i class='bx bx-menu'></i>
            <form action="#" style="flex-grow: 1;"></form> 
            <a href="#" class="notif" id="notif-btn">
                <i class='bx bx-bell'></i>
                <span class="count">12</span>
            </a>
            <a href="#" class="profile">
                <img src="logo.png">
            </a>
        </nav>
        <main>
            <div class="header">
                <div class="left">
                    <h1>Data Management</h1>
                    <p style="color: var(--dark-grey);">Upload historical data and manage inventory levels</p>
                </div>
            </div>

            <div class="bottom-data">
                <div class="orders">
                    <div class="upload-container" id="drop-area">
                        <i class='bx bx-cloud-upload' style="font-size: 5rem; color: var(--primary);"></i>
                        <h3>Upload Historical Sales Data</h3>
                        <p>Drag and drop CSV or Excel files here, or click to browse</p>
                        <input type="file" id="fileElem" accept=".csv, .xlsx, .xls" hidden>
                        <button class="status process" style="border:none; cursor:pointer; padding: 12px 30px; margin-top: 15px; font-size: 14px;" onclick="document.getElementById('fileElem').click()">Select Files</button>
                        <div id="gallery" style="margin-top: 15px; font-weight: 600; color: var(--success);"></div>
                    </div>
                </div>
            </div>

            <div class="bottom-data">
                <div class="orders">
                    <div class="header">
                        <i class='bx bx-list-check'></i>
                        <h3>Required Columns</h3>
                    </div>
                    <ul class="task-list">
                        <li><p>Date (YYYY-MM-DD format)</p></li>
                        <li><p>Product ID or Name</p></li>
                        <li><p>Quantity Sold</p></li>
                        <li><p>Total Sales Amount (₱)</p></li>
                    </ul>
                </div>

                <div class="reminders">
                    <div class="header">
                        <i class='bx bx-error-circle'></i>
                        <h3>Common Errors to Avoid</h3>
                    </div>
                    <ul class="task-list">
                        <li class="not-completed">
                            <div class="task-title">
                                <i class='bx bx-x-circle'></i>
                                <p>Duplicate entries</p>
                            </div>
                        </li>
                        <li class="not-completed">
                            <div class="task-title">
                                <i class='bx bx-x-circle'></i>
                                <p>Missing required fields</p>
                            </div>
                        </li>
                        <li class="not-completed">
                            <div class="task-title">
                                <i class='bx bx-x-circle'></i>
                                <p>Invalid date formats</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </main>
    </div>

    <script src="Dindex.js"></script>
    <script>
       
        let dropArea = document.getElementById('drop-area');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults (e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => dropArea.classList.add('highlight'), false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => dropArea.classList.remove('highlight'), false);
        });

        dropArea.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            let dt = e.dataTransfer;
            let files = dt.files;
            handleFiles(files);
        }

        function handleFiles(files) {
            ([...files]).forEach(file => {
                document.getElementById('gallery').innerText = "Selected File: " + file.name;
            });
        }
    </script>
</body>
</html>