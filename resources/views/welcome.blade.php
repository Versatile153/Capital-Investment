
@extends("layouts.app")

@section("content")


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Custom CSS to style the SweetAlert popup */
        .custom-popup {
            font-size: 18px; /* Increase font size */
            border-radius: 10px; /* Rounded corners */
            padding: 20px; /* Padding for the popup */
            background-color: #f0f8ff; /* Light background color */
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1); /* Shadow for the popup */
        }

        .custom-title {
            font-size: 24px; /* Larger title font */
            font-weight: bold; /* Bold title */
            color: #2c3e50; /* Dark color for the title */
        }

        .custom-content {
            font-size: 20px; /* Increase content font size */
            color: #34495e; /* Darker content text color */
        }
    </style>

    <!-- Your page content here -->

    <script>
        Swal.fire({
            icon: 'info',
            title: 'Welcome to Capital Crest Investment',
            text: 'We are glad to have you!',
            timer: 2000, // Duration in milliseconds (5 seconds)
            showConfirmButton: false, // Disable confirmation button
            toast: true, // Display as a toast
            position: 'top-right', // Position on the screen
            customClass: {
                popup: 'custom-popup',
                title: 'custom-title',
                content: 'custom-content',
            }
        });
    </script>


  <main>
    <article>

      <!-- 
        - #HERO
      -->

       <section 
    class="section hero" 
    aria-label="hero" 
    data-section 
    style="position: relative; display: flex; align-items: center; justify-content: center; min-height: 100vh; color: white; text-align: center; z-index: 1; overflow: hidden;">
    
    <video 
      autoplay 
      muted 
      loop 
      id="myVideo" 
      style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: -1;">
      <source src="https://www.shutterstock.com/shutterstock/videos/1069464211/preview/stock-footage-bitcoin-btc-coin-and-ethereum-eth-coins-are-rotating-on-bills-of-dollars-digital-coin.webm" type="video/webm">
      Your browser does not support HTML5 video.
    </video>
    
    
        <div class="container">

          <div class="hero-content">

            <h1 class="h1 hero-title" style="font-size:4rem; margin-bottom:2rem;">Invest & Grow Your Wealth with Capital Crest</h1>

<p class="">
  Capital Crest offers a secure, reliable, and efficient platform for investing in digital assets and building your financial future.
</p>


            <a style="margin-top:2rem;" href="/register" class="btn btn-primary navbar-link animated-bg" >Get started now</a>

          </div>

          <figure class="hero-banner">
            <img src="https://i.imgur.com/cQyGotp.png" width="800" height="700" alt="hero banner" class="w-100">
          </figure>

        </div>
      </section>




      <!-- 
        - #TREND
      -->

      <section class="section trend" style="margin-top:5rem;" aria-label="crypto trend" data-section>
        <div class="container">

          <div class="trend-tab">

            <ul class="tab-nav">

  <li>
    <a href="/promz" class="tab-btn active">Prommotions</a>
  </li>

  <li>
    <a href="/notification" class="tab-btn">Notifications</a>
  </li>

  <li>
    <a href="myprofile" class="tab-btn">Settings</a>
  </li>

  <li>
    <a href="/mywallets" class="tab-btn">Wallets</a>
  </li>

  <li>
    <a href="/transferwallet" class="tab-btn">Transfer</a>
  </li>

  <li>
    <a href="/investments" class="tab-btn">Investments</a>
  </li>

  <li>
    <a href="/refnonus" class="tab-btn">Affiliate</a>
  </li>

  <li>
    <a href="/invest" class="tab-btn">Invest</a>
  </li>

  <li>
    <a href="/deposit" class="tab-btn">Deposit</a>
  </li>

</ul>

            <ul class="tab-content">

              <li>
                <div class="trend-card">

                  <div class="card-title-wrapper">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/46/Bitcoin.svg/640px-Bitcoin.svg.png" width="24" height="24" alt="bitcoin logo">

                    <a href="#" class="card-title">
                      Equity <span class="span">BTC/USD</span>
                    </a>
                  </div>

                  <data class="card-value" value="46168.95">USD 46,168.95</data>

                  <div class="card-analytics">
                    <data class="current-price" value="36641.20">36,641.20</data>

                    <div class="badge red">-0.79%</div>
                  </div>

                </div>
              </li>

              <li>
                <div class="trend-card active">

                  <div class="card-title-wrapper">
                    <img src="https://thegivingblock.com/wp-content/uploads/2021/07/Ethereum-ETH-Logo.png" width="24" height="24" alt="ethereum logo">

                    <a href="#" class="card-title">
                      Infrastructure <span class="span">ETH/USD</span>
                    </a>
                  </div>

                  <data class="card-value" value="3480.04">USD 3,480.04</data>

                  <div class="card-analytics">
                    <data class="current-price" value="36641.20">36,641.20</data>

                    <div class="badge green">+10.55%</div>
                  </div>

                </div>
              </li>

              <li>
                <div class="trend-card">

                  <div class="card-title-wrapper">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT3c8k70Yp1nJG5x8cApzT5mK57SKk8y5olWA&s" width="24" height="24" alt="tether logo">

                    <a href="#" class="card-title">
                      Retirement <span class="span">USDT/USD</span>
                    </a>
                  </div>

                  <data class="card-value" value="1.00">USD 1.00</data>

                  <div class="card-analytics">
                    <data class="current-price" value="36641.20">36,641.20</data>

                    <div class="badge red">-0.01%</div>
                  </div>

                </div>
              </li>

              <li>
                <div class="trend-card">

                  <div class="card-title-wrapper">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT3c8k70Yp1nJG5x8cApzT5mK57SKk8y5olWA&s" width="24" height="24" alt="bnb logo">

                    <a href="#" class="card-title">
                      Capital Venture <span class="span">BNB/USD</span>
                    </a>
                  </div>

                  <data class="card-value" value="443.56">USD 443.56</data>

                  <div class="card-analytics">
                    <data class="current-price" value="36641.20">36,641.20</data>

                    <div class="badge red">-1.24%</div>
                  </div>

                </div>
              </li>

            </ul>

          </div>

        </div>
      </section>



      <!-- 
        - #MARKET
      -->

      <section class="section market" aria-label="market update" data-section style="background-color:#232368;">
        <div class="container">

          <div class="title-wrapper">
            <h2 class="h2 section-title">Investment Update</h2>

            <a href="/invest" class="btn-link">See All Plans</a>
          </div>

          <div class="market-tab">

            <ul class="tab-nav">

              <li>
                <button class="tab-btn active" style="color:white;background:#ff4136;font-weight:600;border:none;">
                    <a href="/invest" class="btn btn-outline">View All</a>
                    
                    </button>
              </li>

              <li>
                <button class="tab-btn">Growth</button>
              </li>

              <li>
                <button class="tab-btn">Wealth</button>
              </li>

              <li>
                <button class="tab-btn">Energy</button>
              </li>

              <li>
                <button class="tab-btn">Real Estate</button>
              </li>

              <li>
                <button class="tab-btn">Equity</button>
              </li>

              <li>
                <button class="tab-btn">Commodities</button>
              </li>

            </ul>

            <table class="market-table">

              <thead class="table-head">

                <tr class="table-row table-title">

                  <th class="table-heading"></th>

                  <th class="table-heading" scope="col">#</th>

                  <th class="table-heading" scope="col">Plan</th>

                  <th class="table-heading" scope="col">Last ROI</th>

                  <th class="table-heading" scope="col">24h %</th>

                  <th class="table-heading" scope="col">Trade Cap</th>

                  <th class="table-heading" scope="col">Last 7 Days</th>

                  <th class="table-heading"></th>

                </tr>

              </thead>

              <tbody class="table-body">

                <tr class="table-row">

                  <td class="table-data">
                    <button class="add-to-fav" aria-label="Add to favourite" data-add-to-fav>
                      <ion-icon name="star-outline" aria-hidden="true" class="icon-outline"></ion-icon>
                      <ion-icon name="star" aria-hidden="true" class="icon-fill"></ion-icon>
                    </button>
                  </td>

                  <th class="table-data rank" scope="row">1</th>

                  <td class="table-data">
                    <div class="wrapper">
                      <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/46/Bitcoin.svg/640px-Bitcoin.svg.png" width="20" height="20" alt="Bitcoin logo" class="img">

                      <h3>
                        <a href="#" class="coin-name">Growth<span class="span">BTC</span></a>
                      </h3>
                    </div>
                  </td>

                  <td class="table-data last-price">$56,623.54</td>

                  <td class="table-data last-update green">+1.45%</td>

                  <td class="table-data market-cap">$880,423,640,582</td>

                  <td class="table-data">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS86Vg7ZYUYjajt75bm3NpEWZcHV55PSwR3Lg&s" width="100" height="40" alt="profit chart" class="chart">
                  </td>

                 <td class="table-data">
                    
                         <a href="/invest" class="btn btn-outline">Invest</a>
                   
                  </td>

                </tr>

                <tr class="table-row">

                  <td class="table-data">
                    <button class="add-to-fav" aria-label="Add to favourite" data-add-to-fav>
                      <ion-icon name="star-outline" aria-hidden="true" class="icon-outline"></ion-icon>
                      <ion-icon name="star" aria-hidden="true" class="icon-fill"></ion-icon>
                    </button>
                  </td>

                  <th class="table-data rank" scope="row">2</th>

                  <td class="table-data">
                    <div class="wrapper">
                      <img src="https://thegivingblock.com/wp-content/uploads/2021/07/Ethereum-ETH-Logo.png" width="20" height="20" alt="Ethereum logo" class="img">

                      <h3>
                        <a href="#" class="coin-name">Wealth<span class="span">ETH</span></a>
                      </h3>
                    </div>
                  </td>

                  <td class="table-data last-price">$56,623.54</td>

                  <td class="table-data last-update red">-5.12%</td>

                  <td class="table-data market-cap">$880,423,640,582</td>

                  <td class="table-data">
                    <img src="https://www.statista.com/graphic/1/806453/price-of-ethereum.jpg" width="100" height="40" alt="loss chart" class="chart">
                  </td>

                  <td class="table-data">
                    
                         <a href="/invest" class="btn btn-outline">Invest</a>
                   
                  </td>

                </tr>

                <tr class="table-row">

                  <td class="table-data">
                    <button class="add-to-fav" aria-label="Add to favourite" data-add-to-fav>
                      <ion-icon name="star-outline" aria-hidden="true" class="icon-outline"></ion-icon>
                      <ion-icon name="star" aria-hidden="true" class="icon-fill"></ion-icon>
                    </button>
                  </td>

                  <th class="table-data rank" scope="row">3</th>

                  <td class="table-data">
                    <div class="wrapper">
                      <img src="https://img.freepik.com/premium-vector/tether-crypto-coin-cryptocurrency-isometric-illustration_641602-246.jpg" width="20" height="20" alt="Tether logo" class="img">

                      <h3>
                        <a href="#" class="coin-name">Commodities <span class="span">USDT/USD</span></a>
                      </h3>
                    </div>
                  </td>

                  <td class="table-data last-price">$56,623.54</td>

                  <td class="table-data last-update green">+1.45%</td>

                  <td class="table-data market-cap">$880,423,640,582</td>

                  <td class="table-data">
                    <img src="https://s3.tradingview.com/8/8LCyObm4_mid.png" width="100" height="40" alt="profit chart" class="chart">
                  </td>

                  <td class="table-data">
                    
                         <a href="/invest" class="btn btn-outline">Invest</a>
                   
                  </td>

                </tr>

                <tr class="table-row">

                  <td class="table-data">
                    <button class="add-to-fav" aria-label="Add to favourite" data-add-to-fav>
                      <ion-icon name="star-outline" aria-hidden="true" class="icon-outline"></ion-icon>
                      <ion-icon name="star" aria-hidden="true" class="icon-fill"></ion-icon>
                    </button>
                  </td>

                  <th class="table-data rank" scope="row">4</th>

                  <td class="table-data">
                    <div class="wrapper">
                      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT3c8k70Yp1nJG5x8cApzT5mK57SKk8y5olWA&s" width="20" height="20" alt="BNB logo" class="img">

                      <h3>
                        <a href="#" class="coin-name">Real Estate <span class="span">BNB/USD</span></a>
                      </h3>
                    </div>
                  </td>

                  <td class="table-data last-price">$56,623.54</td>

                  <td class="table-data last-update red">-3.75%%</td>

                  <td class="table-data market-cap">$880,423,640,582</td>

                  <td class="table-data">
                    <img src="https://cryptopotato.com/wp-content/uploads/2021/02/bnbusd-feb1.png" width="100" height="40" alt="loss chart" class="chart">
                  </td>

                 <td class="table-data">
                    
                         <a href="/invest" class="btn btn-outline">Invest</a>
                   
                  </td>

                </tr>

                <tr class="table-row">

                  <td class="table-data">
                    <button class="add-to-fav" aria-label="Add to favourite" data-add-to-fav>
                      <ion-icon name="star-outline" aria-hidden="true" class="icon-outline"></ion-icon>
                      <ion-icon name="star" aria-hidden="true" class="icon-fill"></ion-icon>
                    </button>
                  </td>

                  <th class="table-data rank" scope="row">5</th>

                  <td class="table-data">
                    <div class="wrapper">
                      <img src="https://upload.wikimedia.org/wikipedia/en/b/b9/Solana_logo.png" width="20" height="20" alt="Solana logo" class="img">

                      <h3>
                        <a href="#" class="coin-name">Equity<span class="span">SOL</span></a>
                      </h3>
                    </div>
                  </td>

                  <td class="table-data last-price">$56,623.54</td>

                  <td class="table-data last-update green">+1.45%</td>

                  <td class="table-data market-cap">$880,423,640,582</td>

                  <td class="table-data">
                    <img src="https://preview.redd.it/solana-chart-is-purple-v0-lf85h2us3m6d1.jpg?width=1080&crop=smart&auto=webp&s=0a904c05d525100e3f80bffcf6b8856984d990aa" width="100" height="40" alt="profit chart" class="chart">
                  </td>

                  <td class="table-data">
                    
                         <a href="/invest" class="btn btn-outline">Invest</a>
                   
                  </td>

                </tr>

                <tr class="table-row">

                  <td class="table-data">
                    <button class="add-to-fav" aria-label="Add to favourite" data-add-to-fav>
                      <ion-icon name="star-outline" aria-hidden="true" class="icon-outline"></ion-icon>
                      <ion-icon name="star" aria-hidden="true" class="icon-fill"></ion-icon>
                    </button>
                  </td>

                  <th class="table-data rank" scope="row">6</th>

                  <td class="table-data">
                    <div class="wrapper">
                      <img src="https://media.licdn.com/dms/image/v2/D5612AQGe1Wb7axPhdA/article-cover_image-shrink_720_1280/article-cover_image-shrink_720_1280/0/1689834970029?e=2147483647&v=beta&t=cNQhgMfX_8muNO6onW37OyTJSA1QMr86DR9TyBbMQ9Y" width="20" height="20" alt="XRP logo" class="img">

                      <h3>
                        <a href="#" class="coin-name">Start Up <span class="span">XRP</span></a>
                      </h3>
                    </div>
                  </td>

                  <td class="table-data last-price">$56,623.54</td>

                  <td class="table-data last-update red">-2.22%</td>

                  <td class="table-data market-cap">$880,423,640,582</td>

                  <td class="table-data">
                    <img src="https://lh7-rt.googleusercontent.com/docsz/AD_4nXenss0zJwzz2f36nJAECL06CvumuCTrB-T18hy6ty3Yy6WBNTzD43SkucvJozZRMmODW6hkkZtMJMPZJqoUr2_kDhTjOxoSexQa4h_LgO6At_RZtcbzEm7phMYEOVsECiXwB03f9JYay9K_6phpSMA?key=fWMbuUC0YDw_typcnVELZ9eY" width="100" height="40" alt="loss chart" class="chart">
                  </td>

                 <td class="table-data">
                    
                         <a href="/invest" class="btn btn-outline">Invest</a>
                   
                  </td>

                </tr>

                <tr class="table-row">

                  <td class="table-data">
                    <button class="add-to-fav" aria-label="Add to favourite" data-add-to-fav>
                      <ion-icon name="star-outline" aria-hidden="true" class="icon-outline"></ion-icon>
                      <ion-icon name="star" aria-hidden="true" class="icon-fill"></ion-icon>
                    </button>
                  </td>

                  <th class="table-data rank" scope="row">7</th>

                  <td class="table-data">
                    <div class="wrapper">
                      <img src="https://img.capital.com/imgs/articles/662x308x0/shutterstock_1014831007.jpg" width="20" height="20" alt="Cardano logo" class="img">

                      <h3>
                        <a href="#" class="coin-name">Retirement <span class="span">ADA</span></a>
                      </h3>
                    </div>
                  </td>

                  <td class="table-data last-price">$56,623.54</td>

                  <td class="table-data last-update green">+0.8%</td>

                  <td class="table-data market-cap">$880,423,640,582</td>

                  <td class="table-data">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT9Sbsqk4wBLhCe__CeXrv3b7960wQVG_W0cA&s" width="100" height="40" alt="profit chart" class="chart">
                  </td>

                  <td class="table-data">
                    
                         <a href="/invest" class="btn btn-outline">Invest</a>
                   
                  </td>

                </tr>

                <tr class="table-row">

                  <td class="table-data">
                    <button class="add-to-fav" aria-label="Add to favourite" data-add-to-fav>
                      <ion-icon name="star-outline" aria-hidden="true" class="icon-outline"></ion-icon>
                      <ion-icon name="star" aria-hidden="true" class="icon-fill"></ion-icon>
                    </button>
                  </td>

                  <th class="table-data rank" scope="row">8</th>

                  <td class="table-data">
                    <div class="wrapper">
                      <img src="https://upload.wikimedia.org/wikipedia/en/0/03/Avalanche_logo_without_text.png" width="20" height="20" alt="Avalanche logo" class="img">

                      <h3>
                        <a href="#" class="coin-name">Venture <span class="span">AVAX</span></a>
                      </h3>
                    </div>
                  </td>

                  <td class="table-data last-price">$56,623.54</td>

                  <td class="table-data last-update green">+1.41%</td>

                  <td class="table-data market-cap">$880,423,640,582</td>

                  <td class="table-data">
                    <img src="https://utahavalanchecenter.org/sites/default/files/images/staff/Bruce/Elevation.png" width="100" height="40" alt="profit chart" class="chart">
                  </td>

                  <td class="table-data">
                    
                         <a href="/invest" class="btn btn-outline">Invest</a>
                   
                  </td>

                </tr>

              </tbody>

            </table>

          </div>

        </div>
      </section>






      <!-- 
        - #INSTRUCTION
      -->

    <section class="section instruction" aria-label="instruction" data-section style="background-color:#232368;">
  <div class="container">

    <h2 class="h2 section-title">How It Works</h2>

    <p class="section-text">
      Capital Crest Investment provides a streamlined process to help you achieve your financial goals with secure and high-yield investment opportunities.
    </p>

    <ul class="instruction-list">

      <li>
        <div class="instruction-card">

          <figure class="card-banner">
            <img src="https://i.imgur.com/ABjwDRt.png" width="96" height="96" loading="lazy" alt="Step 1"
              class="img">
          </figure>

          <p class="card-subtitle">Step 1</p>

          <h3 class="h3 card-title">Create an Account</h3>

          <p class="card-text">
            Sign up on Capital Crest Investment to gain access to our portfolio of secure and profitable investment options.
          </p>

        </div>
      </li>

      <li>
        <div class="instruction-card">

          <figure class="card-banner">
            <img src="https://i.imgur.com/jZE6qCq.png" width="96" height="96" loading="lazy" alt="Step 2"
              class="img">
          </figure>

          <p class="card-subtitle">Step 2</p>

          <h3 class="h3 card-title">Choose Your Investment Plan</h3>

          <p class="card-text">
            Select from a range of tailored investment plans designed to match your financial goals and risk preferences.
          </p>

        </div>
      </li>

      <li>
        <div class="instruction-card">

          <figure class="card-banner">
            <img src="https://i.imgur.com/VMJFN4k.png" width="96" height="96" loading="lazy" alt="Step 3"
              class="img">
          </figure>

          <p class="card-subtitle">Step 3</p>

          <h3 class="h3 card-title">Fund Your Account</h3>

          <p class="card-text">
            Deposit funds securely into your Capital Crest account to activate your chosen investment plan.
          </p>

        </div>
      </li>

      <li>
        <div class="instruction-card">

          <figure class="card-banner">
            <img src="https://i.imgur.com/u2MDIfX.png" width="96" height="96" loading="lazy" alt="Step 4"
              class="img">
          </figure>

          <p class="card-subtitle">Step 4</p>

          <h3 class="h3 card-title">Track Your Returns</h3>

          <p class="card-text">
            Monitor your portfolio's growth and enjoy consistent returns on your investments with peace of mind.
          </p>

        </div>
      </li>

    </ul>

  </div>
</section>




      <!-- 
        - #ABOUT
      -->

     <section class="section about" aria-label="about" data-section>
  <div class="container">

    <!-- About Banner -->
<figure class="about-banner">
    <video width="748" height="436" autoplay muted loop controls class="w-100">
        <source src="{{ asset('video/VID-20250203-WA0000 (1).mp4') }}" type="video/mp4">
        Your browser does not support the video tag.
    </video>
</figure>


    <!-- About Content -->
    <div class="about-content">

      <h2 class="h2 section-title">What Is Capital Crest?</h2>

      <p class="section-text">
        Capital Crest Investment is your trusted partner in achieving financial growth and wealth preservation. 
        We provide cutting-edge investment opportunities tailored to help you reach your financial goals with 
        innovative strategies and expert guidance.
      </p>

      <!-- List of Features -->
      <ul class="section-list">

        <li class="section-item">
          <div class="title-wrapper">
            <ion-icon name="checkmark-circle" aria-hidden="true"></ion-icon>
            <h3 class="h3 list-title">Tailored Investment Plans</h3>
          </div>

          <p class="item-text">
            Choose from a variety of expertly designed plans such as Wealth Preservation, Growth Strategies, 
            Real Estate, and Green Energy Investments, tailored to suit your financial objectives.
          </p>
        </li>

        <li class="section-item">
          <div class="title-wrapper">
            <ion-icon name="checkmark-circle" aria-hidden="true"></ion-icon>
            <h3 class="h3 list-title">Expert Financial Advisory</h3>
          </div>

          <p class="item-text">
            Leverage our team of seasoned financial experts to receive actionable advice and insights that
            help maximize your returns while managing risks effectively.
          </p>
        </li>

        <li class="section-item">
          <div class="title-wrapper">
            <ion-icon name="checkmark-circle" aria-hidden="true"></ion-icon>
            <h3 class="h3 list-title">Secure & Transparent Transactions</h3>
          </div>

          <p class="item-text">
            Our platform guarantees secure, transparent, and seamless investment processes, ensuring your funds 
            are safe and easily accessible whenever you need them.
          </p>
        </li>

      </ul>

      <!-- Call-to-Action Button -->
      <a href="/invest" class="btn btn-primary navbar-link animated-bg" >Discover Our Plans</a>

    </div>

  </div>
</section>




      <!-- 
        - #APP
      -->
<section class="section app" aria-label="app" data-section style="background-color:#232368;">
  <div class="container">

    <!-- App Content -->
    <div class="app-content">

      <h2 class="h2 section-title">Take Control Of Your Financial Future</h2>

      <p class="section-text">
        With Capital Crest Investment, you can grow your wealth and achieve your financial goals confidently.
      </p>

      <!-- Key Features -->
      <ul class="section-list">

        <li class="section-item">
          <div class="title-wrapper">
            <ion-icon name="checkmark-circle" aria-hidden="true"></ion-icon>
            <h3 class="h3 item-title">Manage Investments Anytime, Anywhere</h3>
          </div>

          <p class="item-text">
            Track and oversee your portfolio from the convenience of your mobile device.
          </p>
        </li>

        <li class="section-item">
          <div class="title-wrapper">
            <ion-icon name="checkmark-circle" aria-hidden="true"></ion-icon>
            <h3 class="h3 item-title">Secure Access To Your Wealth</h3>
          </div>

          <p class="item-text">
            Rest easy knowing your investments are secure, and only you have access to your funds.
          </p>
        </li>

      </ul>

      <!-- App Download Links -->
      <div class="app-wrapper">
        <a href="#">
          <img src="https://i.imgur.com/CA9XxRZ.png" width="135" height="40" loading="lazy"
            alt="Get it on Google Play">
        </a>

        <a href="#">
          <img src="https://i.imgur.com/uyrzKel.png" width="120" height="40" loading="lazy"
            alt="Download on the App Store">
        </a>
      </div>

    </div>

    <!-- App Banner -->
    <div class="app-banner">
      <img src="https://i.imgur.com/y7QjEOF.png" width="618" height="526" loading="lazy" alt="Capital Crest App"
        class="w-100">

      <span class="span" style="color:white; background:#ff4136; font-weight:600; border:none;">Scan To Download</span>
    </div>

  </div>
</section>

    </article>
  </main>

<div data-rw-flash="32333"></div>
 
      <script src="https://www.cryptohopper.com/widgets/js/script"></script>



@endsection
