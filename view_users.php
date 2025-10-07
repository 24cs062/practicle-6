<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Users</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .btn {
            display: inline-block;
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .btn:hover {
            background-color: #45a049;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .no-data {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 40px;
        }
        .password-hidden {
            color: #999;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Registered Users</h1>
        <a href="index.html" class="btn">Register New User</a>
        
        <?php
        $data_file = 'user_data.php';
        
        if (file_exists($data_file)) {
            include $data_file;
            
            if (!empty($users)) {
                echo '<table>';
                echo '<tr>';
                echo '<th>First Name</th>';
                echo '<th>Last Name</th>';
                echo '<th>Email</th>';
                echo '<th>Phone</th>';
                echo '<th>Registration Date</th>';
                echo '<th>IP Address</th>';
                echo '</tr>';
                
                foreach ($users as $user) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($user['firstname']) . '</td>';
                    echo '<td>' . htmlspecialchars($user['lastname']) . '</td>';
                    echo '<td>' . htmlspecialchars($user['email']) . '</td>';
                    echo '<td>' . htmlspecialchars($user['phone'] ?: 'Not provided') . '</td>';
                    echo '<td>' . htmlspecialchars($user['registration_date']) . '</td>';
                    echo '<td>' . htmlspecialchars($user['ip_address']) . '</td>';
                    echo '</tr>';
                }
                
                echo '</table>';
                echo '<p><strong>Total Users:</strong> ' . count($users) . '</p>';
            } else {
                echo '<div class="no-data">No users registered yet.</div>';
            }
        } else {
            echo '<div class="no-data">No user data file found. No users registered yet.</div>';
        }
        ?>
    </div>
</body>
</html>
