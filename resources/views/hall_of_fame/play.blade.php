@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center">Answer the Questions</h1>
    <p class="text-center">You have 10 seconds to complete the quiz!</p>

    <form action="{{ route('hall_of_fame.submit', $game) }}" method="POST" id="quizForm">
        @csrf
        @foreach ($questions as $question)
        <div class="question">
            <h3>{{ $question->question }}</h3>
            @foreach ($question->options as $option)
            <label>
                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option }}" required>
                {{ $option }}
            </label>
            @endforeach
        </div>
        @endforeach

        <button type="submit" class="btn btn-success btn-block">Submit</button>
    </form>
</div>
<script>
    setTimeout(() => document.getElementById('quizForm').submit(), 10000);
</script>
@endsection
