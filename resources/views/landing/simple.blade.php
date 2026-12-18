<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Landing</title>
    <style>
        html, body { height: 100%; }
        body { margin: 0; font-family: Arial, Helvetica, sans-serif; background: #111820; color: #fff; }


        .page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .slider {
            flex: 1;
            position: relative;
            overflow: hidden;
        }

        .slides {
            display: flex;
            width: 400%;
            transition: transform 0.5s ease;
        }

        .slide {
            width: 25%;
            flex: 0 0 25%;
            padding: 28px 16px 18px;
            box-sizing: border-box;
        }

        .heading {
            text-align: center;
            font-weight: 700;
            font-size: 20px;
            margin-bottom: 18px;
        }

        .center-img {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin: 0 auto 14px;
        }

        .center-img img {
            width: 220px;
            max-width: 70vw;
            height: auto;
        }

        .details {
            text-align: center;
            line-height: 1.35;
            font-size: 14px;
            color: #333;
            max-width: 520px;
            margin: 0 auto;
        }

        .bottom {
            padding: 14px 16px 22px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            gap: 14px;
        }

        .dots {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: #e5e5e5;
            border: 1px solid #e5e5e5;
        }

        .dot.active {
            background: #22c55e;
            border-color: #22c55e;
        }

        .next-btn {
            width: 180px;
            max-width: 80vw;
            padding: 12px 14px;
            border: 0;
            border-radius: 10px;
            background: #111;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }

        .next-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .dl-link {
            color: #f5b70a;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
        }


        @media (max-width: 420px) {
            .heading { font-size: 18px; }
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="slider" aria-live="polite">
            <div class="slides" id="slides">
                <div class="slide">
                    <div class="heading">Welcome 1</div>
                    <div class="center-img">
                        <img src="{{ asset('images/slide1.png') }}" alt="Slide 1" onerror="this.style.display='none'" />
                    </div>
                    <div class="details">Slide 1 details here. You can change text and image files anytime.</div>
                </div>

                <div class="slide">
                    <div class="heading">Welcome 2</div>
                    <div class="center-img">
                        <img src="{{ asset('images/slide2.png') }}" alt="Slide 2" onerror="this.style.display='none'" />
                    </div>
                    <div class="details">Slide 2 details here. Keep it short and readable.</div>
                </div>

                <div class="slide">
                    <div class="heading">Welcome 3</div>
                    <div class="center-img">
                        <img src="{{ asset('images/slide3.png') }}" alt="Slide 3" onerror="this.style.display='none'" />
                    </div>
                    <div class="details">Slide 3 details here. Add your business description.</div>
                </div>

                <div class="slide">
                    <div class="heading">Welcome 4</div>
                    <div class="center-img">
                        <img src="{{ asset('images/slide4.png') }}" alt="Slide 4" onerror="this.style.display='none'" />
                    </div>
                    <div class="details">Slide 4 details here. Next will redirect to real landing.</div>
                </div>
            </div>
        </div>

        <div class="bottom">
            <div class="dots" id="dots">
                <div class="dot active"></div>
                <div class="dot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
            </div>

            <button class="next-btn" id="nextBtn" type="button">Next</button>

            <a class="dl-link" href="{{ url('/download') }}">📱 Download App (APK)</a>
        </div>

    </div>

    <script>
        (function () {
            const slidesEl = document.getElementById('slides');
            const nextBtn = document.getElementById('nextBtn');
            const dotsEl = document.getElementById('dots');
            const dots = Array.from(dotsEl.querySelectorAll('.dot'));

            let index = 0;
            const total = 4;

            function render() {
                slidesEl.style.transform = 'translateX(' + (-index * 25) + '%)';
                dots.forEach((d, i) => {
                    d.classList.toggle('active', i === index);
                });

                if (index === total - 1) {
                    nextBtn.textContent = 'Finish';
                } else {
                    nextBtn.textContent = 'Next';
                }
            }

            nextBtn.addEventListener('click', () => {
                if (index < total - 1) {
                    index++;
                    render();
                    return;
                }

                // finished: go to register page
                // This project may not have auth routes, so keep it simple
                window.location.href = '{{ url('/register') }}';

            });


            render();
        })();
    </script>
</body>
</html>

