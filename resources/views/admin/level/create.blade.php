<!DOCTYPE html>
<html>

<head>
    <title>Buat Level Baru</title>

    @if(session('error'))
        <div style="background:red;color:white;padding:10px;">
            ERROR: {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div style="background:green;color:white;padding:10px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="background:orange;color:white;padding:10px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <style>
        .box {
            border: 1px solid #ccc;
            padding: 15px;
            margin-bottom: 20px;
        }

        .word-box {
            margin-left: 20px;
        }
    </style>

    <script>
        function addLetter() {
            let index = document.querySelectorAll(".letter-box").length;

            let html = `
            <div class="letter-box box">
                <h3>Huruf ${index + 1}</h3>

                <label>Romaji:</label><br>
                <input name="letters[${index}][romaji]" required><br>

                <label>Kana:</label><br>
                <input name="letters[${index}][kana]" required><br><br>

                <label>Gambar Huruf:</label><br>
                <input type="file" name="letters[${index}][image]" required><br><br>

                <label>Audio Huruf:</label><br>
                <input type="file" name="letters[${index}][audio]" required><br><br>

                <div class="words-container"></div>

                <button type="button" onclick="addWord(${index})">Tambah Kata</button>
            </div>
        `;

            document.getElementById("letters-container").insertAdjacentHTML('beforeend', html);
        }

        function addWord(letterIndex) {
            let container = document.querySelectorAll(".letter-box")[letterIndex].querySelector(".words-container");
            let wordIndex = container.querySelectorAll(".word-box").length;

            let html = `
            <div class="word-box box">
                <h4>Kata ${wordIndex + 1}</h4>

                <label>Romaji:</label>
                <input name="letters[${letterIndex}][words][${wordIndex}][romaji]" required><br>

                <label>Kana:</label>
                <input name="letters[${letterIndex}][words][${wordIndex}][kana]" required><br>

                <label>Arti:</label>
                <input name="letters[${letterIndex}][words][${wordIndex}][meaning]" required><br><br>

                <label>Gambar Kata:</label><br>
                <input type="file" name="letters[${letterIndex}][words][${wordIndex}][image]" required><br><br>

                <label>Audio Kata:</label><br>
                <input type="file" name="letters[${letterIndex}][words][${wordIndex}][audio]" required><br><br>
            </div>
        `;

            container.insertAdjacentHTML('beforeend', html);
        }
    </script>

</head>

<body>

    <h2>Tambah Level Baru</h2>

    <form method="POST" action="/admin/level/store" enctype="multipart/form-data">
        @csrf

        <label>Nama Level:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Order Level:</label><br>
        <input type="number" name="order" required><br><br>

        <h2>Daftar Huruf</h2>
        <div id="letters-container"></div>

        <button type="button" onclick="addLetter()">Tambah Huruf</button>
        <br><br>

        <button type="submit">Simpan</button>
    </form>

</body>

</html>