<?php
session_start();
require_once "includes/dbh.inc.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CCS Sit-in Monitoring System - Login</title>
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <nav>
        <span class="nav-brand">College of Computer Studies Sit-in Monitoring System</span>
        <ul class="nav-links">
            <li><a href="#">Home</a></li>
            <li><a href="#">Login</a></li>
            <li><a href="Register.php">Register</a></li>
        </ul>
    </nav>

    <?php if (isset($_SESSION["error"])): ?>
        <script>
            alert("<?php echo $_SESSION['error']; ?>");
        </script>
        <?php unset($_SESSION["error"]); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION["success"])): ?>
        <script>
            alert("<?php echo $_SESSION['success']; ?>");
        </script>
        <?php unset($_SESSION["success"]); ?>
    <?php endif; ?>

    <div class="login-container">
        <!-- Left Side: Leaderboard -->
        <div class="leaderboard-card">
            <div class="leaderboard-header">
                <h3 class="leaderboard-title">🏆 Top Students</h3>
                <p class="leaderboard-subtitle">See who's leading</p>
            </div>
            <div class="leaderboard-content">
                <div id="leaderboardBody" class="leaderboard-list">
                    <div class="loading-state">
                        <div class="spinner"></div>
                        <p>Loading leaderboard...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="login-card">
            <div class="logo-side">
                <img class="logo" src="images/ccs_logo.png">
            </div>

            <div class="divider"></div>

            <div class="form-side">
                <h2 class="form-title">Welcome <span>Student</span></h2>

                <form action="includes/loginHandler.inc.php" method="POST">
                    <div class="field-group">
                        <label for="id">ID Number</label>
                        <input type="text" id="id" name="id">
                    </div>

                    <div class="field-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password">
                    </div>

                    <div class="options-row">
                        <label class="remember-label">
                            <input type="checkbox" name="remember"> Remember me
                        </label>
                        <a href="#" class="forgot-link">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn-primary">LOGIN</button>
                </form>
                <p class="bottom-link">
                    Don't have an account? <a href="register.php">Register</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadLoginLeaderboard();
        });

        function loadLoginLeaderboard() {
            fetch('includes/leaderboardHandler.inc.php?action=get_leaderboard&limit=10')
                .then(r => r.json())
                .then(data => {
                    if (data.success && data.leaderboard.length > 0) {
                        renderLoginLeaderboard(data.leaderboard);
                    } else {
                        document.getElementById('leaderboardBody').innerHTML = 
                            '<div class="no-data">No leaderboard data yet</div>';
                    }
                })
                .catch(err => {
                    console.error('Error loading leaderboard:', err);
                    document.getElementById('leaderboardBody').innerHTML = 
                        '<div class="no-data">Error loading leaderboard</div>';
                });
        }

        function renderLoginLeaderboard(leaderboard) {
            const tbody = document.getElementById('leaderboardBody');
            tbody.innerHTML = '';

            leaderboard.forEach((entry, index) => {
                const medalIcon = index === 0 ? '🥇' : index === 1 ? '🥈' : index === 2 ? '🥉' : '';
                const rankDisplay = medalIcon ? `${medalIcon} #${entry.rank}` : `#${entry.rank}`;
                
                const row = document.createElement('div');
                row.className = 'leaderboard-row';
                row.innerHTML = `
                    <div class="rank-display ${index < 3 ? 'top-rank' : ''}">${rankDisplay}</div>
                    <img src="images/students/${entry.profile_image || 'IMG_Default.jpg'}" 
                         alt="${entry.name}" class="leaderboard-avatar">
                    <div class="leaderboard-info">
                        <div class="student-name">${entry.name.split(' ').slice(0, 2).join(' ')}</div>
                        <div class="student-score">${entry.composite_score} pts</div>
                    </div>
                `;
                tbody.appendChild(row);
            });
        }
    </script>
</body>
</html>