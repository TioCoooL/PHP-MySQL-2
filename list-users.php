<?php
    session_start();
    if (!isset($_SESSION['userid'])) {
        header("Location: login.php");
        exit();
    }
    echo "Hi, " . $_SESSION['userid'];
?>

<!DOCTYPE HTML>
<html>
    <head>
        <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
    </head>
    <body class="w3-light-grey">
        <div class="w3-sidebar w3-bar-block w3-card" style="width:250px;">
            <a href="list-users.php" class="w3-bar-item w3-button w3-padding-16 w3-blue">Users</a>
            
            <div class="w3-dropdown-click">
                <button class="w3-button" onclick="drop('demo2')">
                    Link 2 <i class="fa fa-caret-down"></i>
                </button>
                <div id="demo2" class="w3-dropdown-content w3-bar-block w3-card-4">
                    <a href="#" class="w3-bar-item w3-button">Link Acc - 1</a>
                    <a href="#" class="w3-bar-item w3-button">Link Acc - 2</a>
                </div>
            </div>

            <div class="w3-dropdown-click">
                <button class="w3-button" onclick="drop('demo3')">
                    Link 3 <i class="fa fa-caret-down"></i>
                </button>
                <div id="demo3" class="w3-dropdown-content w3-bar-block w3-card-4">
                    <a href="#" class="w3-bar-item w3-button">Link Acc - 1</a>
                    <a href="#" class="w3-bar-item w3-button">Link Acc - 2</a>
                </div>
            </div>

            <a href="#" class="w3-bar-item w3-button w3-padding-16">Link 4</a>
            
            <a href="logout.php" class="w3-bar-item w3-button w3-padding-16 w3-hover-red w3-bottom-aligned" style="width: 250px; background-color: #b22222; color: white;">
                <i class="glyphicon glyphicon-log-out w3-margin-right"></i> Logout
            </a>
        </div>

        <div class="w3-container" style="margin-left:250px">
            <?php
                $servername = "localhost";
                $username = "root";
                $password = "";
                $dbname = "codelab";


                $conn = mysqli_connect($servername, $username, $password, $dbname);

                if (!$conn) {
                    die("Connection failed: " . mysqli_connect_error());
                }

                $sql_count = "SELECT COUNT(*) as total FROM users";
                $res_count = mysqli_query($conn, $sql_count);
                $row_count = mysqli_fetch_assoc($res_count);
                $total_rows = $row_count['total'];

                $item_per_page = 2;
                $total_page = ceil($total_rows / $item_per_page);
                $current_page = isset($_GET['page']) ? $_GET['page'] : 1;
                $offset = ($current_page - 1) * $item_per_page;
                
                $sql = "SELECT userid, passcode, avatar FROM users LIMIT $offset, $item_per_page";
                $result = mysqli_query($conn, $sql);
                echo '<input class="w3-input w3-border w3-padding w3-margin" style="width: 50%" type="text" placeholder="Search for UserID" id="myInput" onkeyup="myFunction()"><br>';

                echo '<div class="w3-container" style="width: 70%">';
                echo '<table class="w3-table-all w3-hoverable" id="myTable">';
                echo '<tr class="w3-blue">';
                echo '<th>No.</th>';
                echo '<th>Avatar</th>';
                echo '<th>User ID</th>';
                echo '<th>Passcode</th>';
                echo '<th>Actions</th>';
                echo '</tr>';


                if (mysqli_num_rows($result) > 0) {
                    $y = $offset + 1; 
                    
                    while($row = mysqli_fetch_assoc($result)) {
                        
                        $avatar_url = "https://www.w3schools.com/w3css/" . $row['avatar'];
                        
                        echo '<tr class="w3-hover-blue">';
                        echo "<td>$y</td>";
                        echo "<td><img src='$avatar_url' alt='Avatar' class='w3-circle' style='width:50px; height:50px;'></td>";
                        
                        echo "<td>" . $row['userid'] . "</td>";

                        echo "<td>" . $row['passcode'] . "</td>";

                        echo '<td>';
                        echo '<a href="user-profile.php?id=' . $row['userid'] . '" class="glyphicon glyphicon-folder-open" style="margin-right: 15px;"></a>';
                        echo '<a href="users-form-update.php?userid=' . $row['userid'] . '" class="glyphicon glyphicon-pencil" style="margin-right: 15px;"></a>';
                        echo '<a href="users-delete.php?userid=' . $row['userid'] . '" class="glyphicon glyphicon-trash"></a>';
                        echo '</td>';
                        echo '</tr>';    
                        
                        $y++; 
                    }
                } else {
                    echo '<tr><td colspan="5">No records found.</td></tr>';
                }
                echo '</table>';

                echo '<div class="w3-container w3-margin-top">';
                for ($i = 1; $i <= $total_page; $i++) {
                    if ($i == $current_page) {
                        echo '<a href="?page=' . $i . '" class="w3-button w3-blue w3-margin">' . $i . '</a>';
                    } else {
                        echo '<a href="?page=' . $i . '" class="w3-button w3-light-grey w3-margin">' . $i . '</a>';
                    }
                }
                echo '</div>';
                
                
                mysqli_close($conn);
                echo '</div>';
            ?>
            <br>
            <a href="users-form-add.php" class="w3-button w3-green w3-round w3-margin"><b>Add User</b></a>
            <br>
            <a href="logout.php" class="w3-button w3-red w3-round w3-margin"><b>Logout</b></a>
        </div>
        <script>
            function myFunction() {
                var input, filter, table, tr, td, i;
                input = document.getElementById("myInput");
                filter = input.value.toUpperCase();
                table = document.getElementById("myTable");
                tr = table.getElementsByTagName("tr");
                for (i = 0; i < tr.length; i++) {
                    td = tr[i].getElementsByTagName("td")[2];
                    if (td) {
                        txtValue = td.textContent || td.innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            tr[i].style.display = "";
                        } else {
                            tr[i].style.display = "none";
                        }
                    }
                }
            }

            function drop(id) {
                var x = document.getElementById(id);
                if (x.className.indexOf("w3-show") == -1) {
                    x.className += " w3-show";
                } else { 
                    x.className = x.className.replace(" w3-show", "");
                }
            }
        </script>
    </body>
</html>