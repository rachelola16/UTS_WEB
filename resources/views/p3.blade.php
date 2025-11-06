<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soal Essay: Document Object Model</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background-color: #f8f9fa;
        }
        h1 {
            color: #333;
        }
        img {
            width: 150px;
            margin: 5px;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.3s;
        }
        img:hover {
            transform: scale(1.05);
        }
        #basket {
            margin-top: 20px;
            padding: 10px;
            border: 2px solid #333;
            background-color: #fff;
        }
        input[type="button"], button {
            margin: 5px;
            padding: 8px 12px;
            border: none;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="button"]:hover, button:hover {
            background-color: #0056b3;
        }
        #backBtn {
            display: inline-block;
            margin-top: 15px;
            background-color: #6c757d;
        }
        #backBtn:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body id="bd">
    <h1>Soal Essay: Document Object Model</h1>

    <div>
        <img id="img1" src="{{ asset('image/flo1.jpg') }}" alt="Bunga 1">
        <img id="img2" src="{{ asset('image/flo2.jpg') }}" alt="Bunga 2">
        <img id="img3" src="{{ asset('image/flo3.jpg') }}" alt="Bunga 3">
    </div>

    <div>
        <p id="text1">
            Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
            Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
            Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
            Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
        </p>
    </div>

    <form action="#" onsubmit="return false;">
        <input type="button" id="chtext" value="Change Text Color">
        <input type="button" id="bccol" value="Change Background Color">
    </form>

    <div id="basket">
        <p id="basketstat">The flower basket currently contains 0 flowers.</p>
    </div>

    <!-- Tombol kembali -->
    <button id="backBtn" onclick="window.location.href='{{ url('/') }}'">⬅ Kembali ke Halaman Utama</button>

    <script>
        window.onload = function() {
            const images = document.querySelectorAll("img");
            const basket = document.getElementById("basket");
            const basketStat = document.getElementById("basketstat");
            const text1 = document.getElementById("text1");
            const btnTextColor = document.getElementById("chtext");
            const btnBgColor = document.getElementById("bccol");
            const body = document.getElementById("bd");
            let flowerCount = 0;

            function updateBasketStatus() {
                basketStat.textContent = `The flower basket currently contains ${flowerCount} flower${flowerCount !== 1 ? "s" : ""}.`;
            }

            function showColorPopup(title, defaultColor, callback) {
                const overlay = document.createElement("div");
                overlay.style.position = "fixed";
                overlay.style.top = "0";
                overlay.style.left = "0";
                overlay.style.width = "100%";
                overlay.style.height = "100%";
                overlay.style.backgroundColor = "rgba(0,0,0,0.4)";
                overlay.style.display = "flex";
                overlay.style.justifyContent = "center";
                overlay.style.alignItems = "center";
                overlay.style.zIndex = "1000";

                const box = document.createElement("div");
                box.style.background = "#fff";
                box.style.padding = "20px";
                box.style.borderRadius = "10px";
                box.style.boxShadow = "0 4px 10px rgba(0,0,0,0.3)";
                box.style.textAlign = "center";
                box.style.minWidth = "300px";
                box.innerHTML = `
                    <h3 style="margin-bottom: 10px;">${title}</h3>
                    <input type="text" id="colorInput" value="${defaultColor}" style="padding: 8px; width: 80%; margin-bottom: 10px;">
                    <div>
                        <button id="okBtn" style="margin-right:10px; padding:6px 12px;">OK</button>
                        <button id="cancelBtn" style="padding:6px 12px;">Cancel</button>
                    </div>
                `;

                overlay.appendChild(box);
                document.body.appendChild(overlay);

                document.getElementById("okBtn").onclick = function() {
                    const color = document.getElementById("colorInput").value;
                    callback(color);
                    document.body.removeChild(overlay);
                };

                document.getElementById("cancelBtn").onclick = function() {
                    document.body.removeChild(overlay);
                };
            }

            images.forEach(img => {
                img.addEventListener("click", function() {
                    const clone = this.cloneNode(true);
                    clone.style.margin = "5px";
                    clone.style.cursor = "pointer";
                    clone.setAttribute("title", "Click to remove this flower");
                    clone.addEventListener("click", function() {
                        basket.removeChild(this);
                        flowerCount--;
                        updateBasketStatus();
                    });
                    basket.appendChild(clone);
                    flowerCount++;
                    updateBasketStatus();
                });
            });

            btnTextColor.addEventListener("click", function() {
                showColorPopup("Input your text color:", "red", function(color) {
                    if (color) text1.style.color = color;
                });
            });

            btnBgColor.addEventListener("click", function() {
                showColorPopup("Input your background color:", "yellow", function(color) {
                    if (color) body.style.backgroundColor = color;
                });
            });

            const info = document.createElement("p");
            info.textContent = "Click a flower to add it to the basket below.";
            body.insertBefore(info, basket);
        };
    </script>
</body>
</html>
