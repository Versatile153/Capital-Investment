
@extends("layouts.app3")

@section("content")


  <main>
    <article>

      <!-- 
        - #HERO
      -->

<section class="" aria-label="hero" style="position: relative; display: flex; align-items: center; justify-content: center; min-height: 100vh; color: white; text-align: center; background-image: url('https://internationalfinance.com/wp-content/uploads/2022/11/ifm-six-reasons-why-invest-in-cryptocurrency.jpg'); background-size: cover; background-position: center; z-index: 1; overflow: hidden;">
    <div class="container" style="position: relative; z-index: 2; padding: 0 15px;">
        <div class="row justify-content-center align-items-center" style="height: 100vh;">
            <div class="col-12 text-center">
                <div class="hero-content">
                    <h1 class="h1 hero-title" style="font-size: 4rem; font-weight: bold; letter-spacing: 1px; text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7);">
                        Explore Our Market Trends - Capital Crest
                    </h1>
                    <p class="hero-text" style="font-size: 16px; line-height: 1.6; max-width: 600px; margin: 20px auto; text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.7);">
                        Dive into the dynamic world of digital assets and discover the insights driving today's markets. Analyze trends, make informed decisions, and stay ahead in your investment journey with Capital Crest.
                    </p>
                    <a href="/register" class="btn" style="color: white; background: #ff4136; font-weight: 600; border: none; padding: 10px 30px; font-size: 1.1rem; text-transform: uppercase; border-radius: 30px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3); transition: background-color 0.3s ease;">
                        Get Started Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>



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
	<div class="cryptohopper-web-widget" data-id="1" data-table_style="dark" data-realtime="on" data-table_length="6"></div>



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
        - #ABOUT
      -->

     

    </article>
  </main>

<div data-rw-flash="32333"></div>
 
      <script src="https://www.cryptohopper.com/widgets/js/script"></script>



@endsection
