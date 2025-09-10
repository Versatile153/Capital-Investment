@extends("layouts.app3")

@section("content")
<style>
    /* General Reset */
    /* Custom styles for FAQ section */
    #faq {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        text-align: center;
        background-color: #f8f9fa;
        color: #000060;
    }

    #faq .container {
        max-width: 800px;
    }

    #faq h1 {
        font-size: 2.5rem;
        margin-bottom: 20px;
    }

    #faq p {
        font-size: 1.1rem;
        margin-bottom: 40px;
    }

    .accordion-button {
        font-weight: bold;
        font-size: 15px;
        color: #000060;
    }

    .accordion-button:not(.collapsed) {
        background-color: #e9ecef;
        color: #000060;
    }

    .accordion-body {
        font-size: 14px;
        color: #000060;
        line-height: 1.5;
    }
</style>

<!-- FAQ Section -->
<section id="faq" class="py-5 my-5">
    <div class="container">
        <h1 class="fw-bold">Frequently Asked Questions</h1>
        <p>Your questions, answered.</p>
        <div class="accordion" id="faqAccordion">
            <!-- FAQ Item 1 -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingOne">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        What services does Capital Crest Investment offer?
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Capital Crest Investment offers financial consulting, investment strategies, and wealth management services tailored to meet client goals.
                    </div>
                </div>
            </div>

            <!-- FAQ Item 2 -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingTwo">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                        How can I invest with Capital Crest Investment?
                    </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        To invest with us, you can start by filling out an investment interest form on our website, and a consultant will contact you to guide you through the process.
                    </div>
                </div>
            </div>

            <!-- FAQ Item 3 -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                        What is the minimum amount required to start investing?
                    </button>
                </h2>
                <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        The minimum investment amount varies depending on the type of investment plan you choose. Our consultants will provide you with specific details based on your investment goals.
                    </div>
                </div>
            </div>

            <!-- FAQ Item 4 -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingFour">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                        Are the investment plans safe?
                    </button>
                </h2>
                <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Yes, all our investment plans are designed with risk management strategies to ensure the safety and growth of your investment. We prioritize transparency and security in all our transactions.
                    </div>
                </div>
            </div>

            <!-- FAQ Item 5 -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingFive">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                        How can I track my investments?
                    </button>
                </h2>
                <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        You can track your investments by logging into your account on our website. We provide real-time updates on your portfolio and the performance of your investments.
                    </div>
                </div>
            </div>

            <!-- FAQ Item 6 -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingSix">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                        How do I withdraw my earnings?
                    </button>
                </h2>
                <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Withdrawals can be requested through your account dashboard. Once approved, funds will be transferred to your designated account within 3-5 business days.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
