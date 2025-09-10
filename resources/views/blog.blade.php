@extends("layouts.app3")

@section("content")

<style>
    .blog-header {
        background: linear-gradient(to right, #000060, #001a99);
        color: white;
        padding: 50px 0;
        text-align: center;
    }

    .blog-header h1 {
        font-size: 2.5rem;
        margin: 0;
    }

    .blog-header p {
        font-size: 1.2rem;
        margin: 10px 0 0;
    }

    .blog-post {
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        overflow: hidden;
        transition: transform 0.3s;
    }

    .blog-post:hover {
        transform: translateY(-10px);
    }

    .blog-post img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .blog-post .content {
        padding: 15px;
    }

    .blog-post .content h3 {
        font-size: 1.5rem;
        color: #001a99;
    }

    .blog-post .content p {
        color: #555;
        font-size: 16px;
    }

    .btn-read-more {
        background: #ff4136;
        color: white;
        border: none;
        font-size: 16px;
        padding: 10px 20px;
        border-radius: 0;
        transition: background 0.3s;
    }

    .btn-read-more:hover {
        background: #cc372d;
    }

    .pagination .page-link {
        background: #ff4136;
        color: white;
        border: none;
        font-size: 16px;
        margin: 0 5px;
        padding: 10px 15px;
        border-radius: 0;
    }

    .pagination .page-link:hover {
        background: #cc372d;
    }

    .pagination .page-item.active .page-link {
        background: #ff4136;
        border-color: #ff4136;
    }
</style>

<header class="blog-header py-5">
    <div class="container mt-5 pt-5">
        <h1 class="mt-5 pt-5">Welcome to Capital Crest Investment Blog</h1>
        <p>Stay updated with the latest insights, news, and trends in investment.</p>
    </div>
</header>




<div class="tradingview-widget-container mb-1-5m" style="position: sticky; top:0;">
                <div class="tradingview-widget-container__widget"></div>
                <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js" async>
                    {
                        "symbols": [
                            {
                                "proName": "OANDA:SPX500USD",
                                "title": "S&P 500"
                            },
                            {
                                "proName": "OANDA:NAS100USD",
                                "title": "Nasdaq 100"
                            },
                            {
                                "proName": "FX_IDC:EURUSD",
                                "title": "EUR/USD"
                            },
                            {
                                "proName": "BITSTAMP:BTCUSD",
                                "title": "BTC/USD"
                            },
                            {
                                "proName": "BITSTAMP:ETHUSD",
                                "title": "ETH/USD"
                            }
                        ],
                        "colorTheme": "light",
                        "isTransparent": false,
                        "displayMode": "regular",
                        "locale": "en"
                    }
                </script>
            </div>
            
<main class="py-5">
    <div class="container">
        <div class="row gy-4">
            <!-- Blog Post 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="blog-post">
                    <img src="https://blog.bake.io/content/images/size/w1000/2022/10/Crypto-Investment-Strategies-_-blog-cover.png" alt="Blog Post 1">
                    <div class="content">
                        <h3>Understanding Blockchain Investments</h3>
                        <p>Learn the basics of blockchain technology and how it shapes the future of finance.</p>
                        <button class="btn btn-read-more">Read More</button>
                    </div>
                </div>
            </div>
            <!-- Blog Post 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="blog-post">
                    <img src="https://101blockchains.com/wp-content/uploads/2024/04/Cryptocurrency-Investment-Strategies-702x336.png" alt="Blog Post 2">
                    <div class="content">
                        <h3>Top 10 Investment Strategies</h3>
                        <p>Discover proven strategies to grow your wealth in diverse markets.</p>
                        <button class="btn btn-read-more">Read More</button>
                    </div>
                </div>
            </div>
            <!-- Blog Post 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="blog-post">
                    <img src="https://101blockchains.com/wp-content/uploads/2022/03/crypto-token-702x336.png" alt="Blog Post 3">
                    <div class="content">
                        <h3>The Rise of NFTs in Finance</h3>
                        <p>Explore how non-fungible tokens are transforming the financial landscape.</p>
                        <button class="btn btn-read-more">Read More</button>
                    </div>
                </div>
            </div>
            <!-- Blog Post 4 -->
            <div class="col-md-6 col-lg-4">
                <div class="blog-post">
                    <img src="https://101blockchains.com/wp-content/uploads/2022/04/crypto-passive-income-300x145.png" alt="Blog Post 4">
                    <div class="content">
                        <h3>Introduction to Stock Market Basics</h3>
                        <p>Get familiar with the stock market and its key components.</p>
                        <button class="btn btn-read-more">Read More</button>
                    </div>
                </div>
            </div>
            <!-- Blog Post 5 -->
            <div class="col-md-6 col-lg-4">
                <div class="blog-post">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRrPnIMt5m3VizF7HM8hGJ_n19abU3PoC_5bUHdvqNvLXHSwCKMJ67wBqPjq_983c1z6D0&usqp=CAU" alt="Blog Post 5">
                    <div class="content">
                        <h3>Cryptocurrency: The Future of Money</h3>
                        <p>Discover how cryptocurrency is changing the financial world.</p>
                        <button class="btn btn-read-more">Read More</button>
                    </div>
                </div>
            </div>
            <!-- Blog Post 6 -->
            <div class="col-md-6 col-lg-4">
                <div class="blog-post">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRSYX18vRcJjrbZXw4Aw7Q6TjQ5-NnL5eSyiQ&s" alt="Blog Post 6">
                    <div class="content">
                        <h3>Investment Risks and How to Mitigate Them</h3>
                        <p>Understand the risks involved in investing and ways to protect yourself.</p>
                        <button class="btn btn-read-more">Read More</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <nav aria-label="Blog Pagination">
            <ul class="pagination">
                <li class="page-item"><a class="page-link" href="?page=1">Previous</a></li>
                <li class="page-item"><a class="page-link" href="?page=1">1</a></li>
                <li class="page-item"><a class="page-link" href="?page=2">2</a></li>
                <li class="page-item"><a class="page-link" href="?page=3">3</a></li>
                <li class="page-item"><a class="page-link" href="?page=2">Next</a></li>
            </ul>
        </nav>
    </div>
</main>

@endsection
