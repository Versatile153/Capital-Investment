@extends('layouts.app1')

@section('content')
<style>
    .sport-section {
        margin-top: 20px;
        padding: 20px;
        background-color: #f8f9fa;
        border-radius: 8px;
    }

    .card {
        border: 1px solid #ddd;
        transition: all 0.3s ease-in-out;
    }

    .card:hover {
        transform: scale(1.02);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .card-title {
        font-weight: bold;
    }

    .btn-success {
        background: linear-gradient(to right, #28a745, #218838);
        border: none;
    }

    .btn-success:hover {
        background: linear-gradient(to right, #218838, #28a745);
    }

    .bet-slip {
        margin-top: 30px;
        background-color: #f1f1f1;
        padding: 20px;
        border-radius: 8px;
    }

    .bet-slip ul {
        list-style-type: none;
        padding-left: 0;
    }

    .bet-slip li {
        margin-bottom: 10px;
        font-weight: bold;
    }

    .bet-slip .btn {
        margin-top: 10px;
    }

    .alert {
        display: none;
    }
</style>

<div class="container py-4">
    <h2 class="text-center text-success mb-4">Virtual Sports Betting</h2>

    <div class="row">
        @foreach($sports as $sport)
            <div class="sport-section mb-5">
                <h3 class="text-primary border-bottom pb-2">{{ $sport->name }}</h3>

                @if($sport->matchBets && $sport->matchBets->count() > 0)
                    <div class="row">
                        @foreach($sport->matchBets as $match)
                            <div class="col-md-6 mb-4">
                                <div class="card shadow-sm">
                                    <div class="card-body">
                                        <h5 class="card-title text-center">{{ $match->team_1 }} <span class="text-danger">vs</span> {{ $match->team_2 }}</h5>
                                        <p class="text-muted text-center">Match Time: {{ $match->match_time }}</p>

                                        <form action="{{ route('betting.place') }}" method="POST" id="bet-form-{{ $match->id }}">
                                            @csrf
                                            <input type="hidden" name="match_id" value="{{ $match->id }}">
                                            <input type="hidden" name="odds" value="{{ $match->odds?->home_win_odds ?? 0 }}">

                                            <div class="form-group">
                                                <label for="bet_type" class="form-label">Bet Type:</label>
                                                <select name="bet_type" id="bet_type" class="form-control">
                                                    <option value="home_win">Home Win (Odds: {{ $match->odds?->home_win_odds ?? 'N/A' }})</option>
                                                    <option value="away_win">Away Win (Odds: {{ $match->odds?->away_win_odds ?? 'N/A' }})</option>
                                                    <option value="draw">Draw (Odds: {{ $match->odds?->draw_odds ?? 'N/A' }})</option>
                                                </select>
                                            </div>

                                            <div class="form-group mt-2">
                                                <label for="amount" class="form-label">Bet Amount:</label>
                                                <input type="number" name="amount" id="amount-{{ $match->id }}" class="form-control" required placeholder="Enter bet amount">
                                            </div>

                                            <button type="button" class="btn btn-success btn-block mt-3 add-to-slip" data-match-id="{{ $match->id }}" disabled>Add to Slip</button>
                                            <div class="alert alert-warning mt-2" id="amount-warning-{{ $match->id }}" role="alert" style="display: none;">
                                                Please enter a stake amount before adding to the slip.
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-warning">No matches available for this sport.</p>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Bet Slip Section -->
    <div class="bet-slip">
        <h4>Your Bet Slip</h4>
        <ul id="bet-slip-list">
            <!-- Selected bets will appear here -->
        </ul>
        <button type="button" class="btn btn-success" id="place-bet-btn" disabled>Place Bet</button>
    </div>

</div>

<script>
    // JavaScript for toggling 'Add to Slip' button and managing bet slip
    let selectedBets = [];

    // Function to update the bet slip
    function updateBetSlip() {
        const betSlipList = document.getElementById('bet-slip-list');
        betSlipList.innerHTML = '';

        selectedBets.forEach((bet, index) => {
            const listItem = document.createElement('li');
            listItem.textContent = bet;

            // Add remove button for each selected bet
            const removeButton = document.createElement('button');
            removeButton.textContent = 'Remove';
            removeButton.classList.add('btn', 'btn-danger', 'btn-sm', 'ml-3');
            removeButton.onclick = () => {
                selectedBets.splice(index, 1);
                updateBetSlip();
                toggleAddToSlipButton(bet, 'Add to Slip');
            };
            listItem.appendChild(removeButton);
            betSlipList.appendChild(listItem);
        });

        // Enable/Disable the 'Place Bet' button based on bet slip content
        document.getElementById('place-bet-btn').disabled = selectedBets.length === 0;
    }

    // Function to toggle the 'Add to Slip' button text and check the stake amount
    function toggleAddToSlipButton(matchText, matchId) {
        const amountInput = document.getElementById('amount-' + matchId);
        const addToSlipButton = document.querySelector('.add-to-slip[data-match-id="' + matchId + '"]');
        const warningMessage = document.getElementById('amount-warning-' + matchId);

        if (amountInput.value.trim() === '') {
            // Disable button and show warning
            addToSlipButton.disabled = true;
            warningMessage.style.display = 'block';
        } else {
            // Enable button and hide warning
            addToSlipButton.disabled = false;
            warningMessage.style.display = 'none';
        }
    }

    // Function to handle the button click to add/remove match from bet slip
    document.querySelectorAll('.add-to-slip').forEach(button => {
        button.addEventListener('click', function() {
            const matchId = this.getAttribute('data-match-id');
            const matchText = this.closest('.card-body').querySelector('.card-title').textContent;
            const amountInput = document.getElementById('amount-' + matchId);

            // Check if the bet amount is entered
            if (amountInput.value.trim() === '') {
                return; // Do not add to slip if amount is not entered
            }

            // Add or remove the bet from the slip
            if (selectedBets.includes(matchText)) {
                selectedBets = selectedBets.filter(bet => bet !== matchText);
                this.textContent = 'Add to Slip';
            } else {
                selectedBets.push(matchText);
                this.textContent = 'Game Added';
            }

            // Update bet slip
            updateBetSlip();
        });
    });

    // Add event listeners to the amount fields to validate the bet before adding to slip
    document.querySelectorAll('input[type="number"]').forEach(input => {
        input.addEventListener('input', function() {
            const matchId = this.id.split('-')[1];
            toggleAddToSlipButton(null, matchId);
        });
    });
</script>

@endsection
