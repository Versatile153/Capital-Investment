<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soccer Match Simulator</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f4f9;
            font-family: Arial, sans-serif;
        }
        .navbar {
            background-color: #333;
            color: #f9c74f;
        }
        .navbar-brand, .nav-link {
            color: #f9c74f !important;
        }
        .sidebar {
            background-color: #2c2c54;
            color: #f9c74f;
            padding: 15px;
            position: fixed;
            top: 56px;
            bottom: 0;
            overflow-y: auto;
            z-index: 1000;
            transition: width 0.3s ease;
        }
        .sidebar.sidebar-collapsed {
            width: 0;
            padding: 0;
            overflow: hidden;
        }
        .sidebar-left {
            left: 0;
            width: 250px;
        }
        .sidebar a {
            color: #f9c74f;
            text-decoration: none;
            padding: 10px 0;
            display: block;
            font-size: 1.1rem;
        }
        .sidebar a:hover {
            color: #ffd700;
        }
        .container {
            margin-top: 80px;
            transition: margin-left 0.3s ease;
        }
        .container.full-width {
            margin-left: 0;
        }
        .toggle-sidebar-btn {
            position: fixed;
            top: 60px;
            left: 10px;
            z-index: 1100;
            background-color: #f9c74f;
            color: #333;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            font-size: 1.1rem;
        }
        .match-card {
            background-color: #1b1b2f;
            color: #fff;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
            position: relative;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.15);
        }
        .btn-bet, .btn-play {
            margin-top: 10px;
            color: #f9c74f;
            border: 1px solid #f9c74f;
        }
        .btn-bet:hover, .btn-play:hover {
            color: #fff;
            background-color: #f9c74f;
        }
        .modal-header {
            background-color: #1b1b2f;
            color: #f9c74f;
        }
        @media (max-width: 768px) {
            .sidebar-left {
                display: none;
            }
            .toggle-sidebar-btn {
                top: 15px;
                left: 15px;
            }
            .container {
                margin-top: 20px;
            }
        }
        
        body {
    background-image: url('https://files.oaiusercontent.com/file-YQLIBjHzi3QSY3d4qptlO0jq?se=2024-10-28T04%3A06%3A04Z&sp=r&sv=2024-08-04&sr=b&rscc=max-age%3D604800%2C%20immutable%2C%20private&rscd=attachment%3B%20filename%3Dfc7618ec-6890-4a74-8e90-b8404f5d2543.webp&sig=7VQDMuU%2BO%2BOn4ChB10RwTKxMnDTE9ysKWL25IgmAys0%3D'); /* Replace with your image path */
    background-size: cover; /* Cover the entire area */
    background-position: center; /* Center the image */
    background-repeat: no-repeat; /* Prevent the image from repeating */
    padding: 20px; /* Add padding if needed */
    color: white; /* Change text color for better visibility against the background */
}

    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <a class="navbar-brand" href="#">Soccer Match Simulator</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item"><a class="nav-link" href="#matches">Matches</a></li>
            <li class="nav-item"><a class="nav-link" href="#history">Bet History</a></li>
            <li class="nav-item"><a class="nav-link" href="#profile">Profile</a></li>
            <li class="nav-item"><a class="nav-link" href="#settings">Settings</a></li>
        </ul>
    </div>
</nav>

<button class="toggle-sidebar-btn" onclick="toggleSidebar()">☰ Menu</button>

<div class="sidebar sidebar-left" id="sidebar">
    <h4>Menu</h4>
    <a href="#matches">Matches</a>
    <a href="#history">Bet History</a>
    <a href="#profile">Profile</a>
    <a href="#settings">Settings</a>
</div>

<div class="container" id="contentContainer">
   
    <div class="row" id="matches-grid"></div>
     <h1 class="text-center" style="color:#000060;font-weight:600;">Current Matches</h1>
</div>


<div class="modal fade" id="betModal" tabindex="-1" aria-labelledby="betModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="betModalLabel">Place Your Bet</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="bettingOptions">
                <!-- Betting options will be dynamically added here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="confirmBet()">Place Bet</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const matchesData = [
        { team1: "Chelsea", team2: "Manchester United", league: "Premier League" },
        { team1: "Barcelona", team2: "Real Madrid", league: "La Liga" },
        { team1: "Juventus", team2: "AC Milan", league: "Serie A" }
    ];

    function generateMatchCards() {
        const grid = document.getElementById("matches-grid");
        grid.innerHTML = ""; 
        matchesData.forEach((match, index) => {
            const matchCol = document.createElement("div");
            matchCol.className = "col-md-6 col-lg-4";
            matchCol.innerHTML = `
                <div class="match-card">
                    <h4>${match.team1} vs ${match.team2}</h4>
                    <p>${match.league}</p>
                    <button class="btn btn-bet" onclick="openBetModal(${index})">Place Bet</button>
                    <button class="btn btn-play" onclick="playMatch('${match.team1}', '${match.team2}')">Play</button>
                </div>
            `;
            grid.appendChild(matchCol);
        });
    }

    function openBetModal(index) {
        const match = matchesData[index];
        document.getElementById("betModalLabel").innerText = `Bet on ${match.team1} vs ${match.team2}`;
        document.getElementById("bettingOptions").innerHTML = `
            <div>
                <label><input type="radio" name="betOption" value="${match.team1}"> ${match.team1} Wins</label><br>
                <label><input type="radio" name="betOption" value="Draw"> Draw</label><br>
                <label><input type="radio" name="betOption" value="${match.team2}"> ${match.team2} Wins</label>
            </div>
        `;
        $("#betModal").modal("show");
    }

    function confirmBet() {
        const selectedBet = document.querySelector('input[name="betOption"]:checked');
        if (selectedBet) {
            alert(`Bet placed on ${selectedBet.value}`);
            $("#betModal").modal("hide");
        } else {
            alert("Please select a bet option.");
        }
    }

    function playMatch(team1, team2) {
        alert(`The match between ${team1} and ${team2} has started!`);
    }

    function toggleSidebar() {
        const sidebar = document.getElementById("sidebar");
        const contentContainer = document.getElementById("contentContainer");
        sidebar.classList.toggle("sidebar-collapsed");
        contentContainer.classList.toggle("full-width");
    }

    window.onload = generateMatchCards;
</script>
</body>
</html>
