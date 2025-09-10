@extends("layouts.app3")

@section("content")

<style>
    /* Forum Styles */
#community-forum h2, #community-forum h5 {
    font-weight: bold;
}

.chat-room {
    max-height: 300px;
    overflow-y: auto;
    /*background-color: #f9;*/
    border-radius: 5px;
    padding: 15px;
    border: 1px solid #ddd;
}

.forum-posts .forum-post {
    margin-bottom: 1rem;
}

.forum-posts .forum-post h6 {
    color: #333;
    font-size: 1.1rem;
    font-weight: bold;
}

.forum-posts .forum-post p {
    font-size: 14px;
    color: #555;
}

</style>

<div class="container mt-5">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-4 shadow-sm" role="alert" style="border-left: 5px solid #000060; background-color: #f0f9ff;">
            <strong style="color: #000060;">Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const alert = document.querySelector('.alert');
        if (alert) {
            setTimeout(() => {
                alert.classList.remove('show');
                alert.classList.add('fade');
                alert.addEventListener('transitionend', () => alert.remove());
            }, 5000); // 5 seconds
        }
    });
</script>


<section id="community-forum" class="py-5 bg-light">
    <div class="container">
        <!-- Page Header -->
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color:#000060;">Community Forum</h2>
            <p class="" style="font-size: 14px; color: #000060;">Join the conversation! Share tips, strategies, and your Investment stories with other players.</p>
        </div>

        <!-- Forum Content -->
        <div class="row">
            <!-- Discussion Topics Sidebar -->
            <div class="col-lg-3 mb-4">
                <h5 class="" style="color:#000060;">Discussion Topics</h5>
                <ul class="list-group"style="font-size: 15px; color: #000060;">
                    <li class="list-group-item"><a style="font-size: 15px; color: #000060;" href="#" class=" text-decoration-none">General Discussion</a></li>
                    <li class="list-group-item"><a style="font-size: 15px; color: #000060;" href="#" class=" text-decoration-none">Investment Tips & Tricks</a></li>
                    <li class="list-group-item"><a style="font-size: 15px; color: #000060;" href="#" class=" text-decoration-none">Investment Updates</a></li>
                    <li class="list-group-item"><a style="font-size: 15px; color: #000060;" href="#" class=" text-decoration-none">Feature Requests</a></li>
                    <li class="list-group-item"><a style="font-size: 15px; color: #000060;" href="#" class=" text-decoration-none">Off-Topic Chat</a></li>
                </ul>
            </div>
            

            <!-- Main Forum Section -->
            <div class="col-lg-9">
                <!-- Chat Room -->
                <div class="bg-white p-4 rounded shadow-sm mb-4">
                    <h5 class="text" style=" color: #000060;">Live Chat Room</h5>
                    <div class="chat-room mt-3" style="height: 300px; overflow-y: auto; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                        <!-- Sample Messages -->
                        <div class="d-flex mb-3">
                            <div class="me-3">
                                <img src="https://i.imgur.com/FDfDZnH.png" alt="User Avatar" class="rounded-circle" style="width: 40px;">
                            </div>
                            <div>
                                <strong class="d-block">Player123</strong>
                                <p class="mb-0">Just won big on the spin Investment! 😎</p>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <div class="me-3">
                                <img src="https://i.imgur.com/5QKtpL7.png" alt="User Avatar" class="rounded-circle" style="width: 40px;">
                            </div>
                            <div>
                                <strong class="d-block">LuckyStar</strong>
                                <p class="mb-0">Any tips for the jackpot level? 🤞</p>
                            </div>
                        </div>
                        <!-- End of Sample Messages -->
                    </div>
                    <div class="input-group mt-3">
                      <form method="POST" action="{{ route('community.chat.store') }}" class="mt-3">
        @csrf
        <div class="input-group">
            <input type="text" name="message" class="form-control" placeholder="Type a message..." required>
            <button type="submit" class="btn btn" style="background:#ff4136;color:#fff;">Send</button>
        </div>
    </form>
                    </div>
                </div>

                <!-- Forum Posts -->
                <!-- Forum Posts -->
<div class="forum-posts bg-white p-4 rounded shadow-sm">
    <h5 class="text" style=" color: #000060;">Recent Forum Posts</h5>
    
    @foreach ($messages as $message)
        <div class="forum-post mt-3 border-bottom pb-3 mb-3">
            <h6 class="" style="font-size: 15px; color: #000060;">{{ $message->message }}</h6>
            <p class="" style="font-size: 14px; color: #000060;">Posted by <strong>{{ $message->player_name }}</strong> • {{ $message->created_at->diffForHumans() }}</p>
        </div>
    @endforeach
</div>

            </div>
        </div>
    </div>
</section>


@endsection