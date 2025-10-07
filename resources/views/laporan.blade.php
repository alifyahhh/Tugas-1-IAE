<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Hari Libur 2025</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom right, #f0f8ff, #ffffff);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }

        h1 {
            color: #0d6efd;
            font-weight: 700;
            text-align: center;
            margin-top: 40px;
        }

        /* Grid bulan */
        .month-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 20px;
            margin: 40px auto;
            max-width: 800px;
            justify-items: center;
        }

        .month-card {
            background-color: white;
            color: #0d6efd;
            border: 2px solid #cfe2ff;
            border-radius: 15px;
            width: 120px;
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        .month-card:hover {
            background-color: #0d6efd;
            color: white;
            transform: scale(1.07);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        /* Popup container */
        .popup-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(3px);
            justify-content: center;
            align-items: center;
            z-index: 999;
        }

        .popup-card {
            background: white;
            border-radius: 20px;
            padding: 25px 30px;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .holiday-item {
            background-color: #f0f8ff;
            border: 1px solid #cfe2ff;
            border-radius: 12px;
            padding: 10px 15px;
            margin: 10px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.2s ease;
        }

        .holiday-item:hover {
            background-color: #e7f1ff;
        }

        .btn-close-popup {
            border: none;
            background: none;
            color: #0d6efd;
            font-weight: 600;
            font-size: 1rem;
            float: right;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <h1>📅 Hari Libur Nasional 2025</h1>

    <div class="month-grid">
        @php
            $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        @endphp
        @foreach ($months as $bulan)
            <div class="month-card" onclick="showPopup('{{ $bulan }}')">
                {{ $bulan }}
            </div>
        @endforeach
    </div>

    <!-- Popup -->
    <div id="popup" class="popup-overlay">
        <div class="popup-card">
            <button class="btn-close-popup" onclick="closePopup()">Tutup ✖</button>
            <h4 id="popup-title" class="text-center text-primary mb-3"></h4>
            <div id="holiday-list"></div>
        </div>
    </div>

    <script>
        const data = @json($data);

        function showPopup(bulan) {
            const holidays = data.filter(item => item.bulan === bulan);
            const listContainer = document.getElementById('holiday-list');
            const popupTitle = document.getElementById('popup-title');

            popupTitle.innerText = "Hari Libur Bulan " + bulan + " 2025";
            listContainer.innerHTML = '';

            if (holidays.length === 0) {
                listContainer.innerHTML = `<p class='text-muted text-center'>Tidak ada hari libur di bulan ini.</p>`;
            } else {
                holidays.forEach(item => {
                    listContainer.innerHTML += `
                    <div class="holiday-item">
                        <span><b>${item.tanggal}</b> ${bulan}</span>
                        <span>${item.title}</span>
                    </div>`;
                });
            }

            document.getElementById('popup').style.display = 'flex';
        }

        function closePopup() {
            document.getElementById('popup').style.display = 'none';
        }
    </script>

</body>

</html>