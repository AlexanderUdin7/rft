<!DOCTYPE html>
<html>
<head>
    <title>Carian Subjek</title>
    <style>
        body {
            margin: 0 auto;
            font-family: sans-serif;
            background: url('https://img.magnific.com/free-vector/vector-floral-design-background_779267-2852.jpg?semt=ais_hybrid&w=740&q=80');
        }
        h2 {
            margin: 0 auto;
            text-align: center;
            padding: 20px;
            background-color: #32ADD4;
            color: white;
            z-index: 100;
            top: 0;
            position: sticky;
            box-shadow: 1px 1px 3px #010202;
        }
        #formId {
            margin: 20px auto;
            text-align:center;
            color: white;
        }
        #hasilPaparan {
            display: block;
            margin: 10px auto;
            background-color: #32ADD4;
            color: #000000;
            padding: 25px;
            width: 60%;
            border-radius: 10px;
            text-align: center;
            box-shadow: 1px 1px 3px #010202;
            transition: transform 0.9s ease;
            transform: scaleY(99%);

        }
        #hasilPaparan:hover {
            transform: scaleY(100%);
            background-color: #2d99b9;
        }
        input {
            width: 210px;
            height: 25px;
            border-radius: 3px;
            border: 1px solid gray;
            padding: 10;
        }
        button {
            background-color: #c7dbe0;
            height: 30px;
            border: 1px solid gray;
        }
        button:hover {
            background-color: #a6c2c9;
            height: 30px;
            cursor:pointer;
        }

    </style>
</head>
<body>
    <h2>Carian Subjek DIPA</h2>
    <form id="formId">
        <label>Masukkan kod/Nama modul/Semester:</label>
        <br>
        <input type="text" id="cari" name="cari" placeholder="   Kod/Modul/Semester">
      <button type="submit">Carian</button>
      <!-- <div>Contoh: Semester 3</div> -->
    </form>

        <div id="hasilPaparan" style=";"><i>Contoh: Semester 1<i><br></div>

    <script>
        document.getElementById('formId').addEventListener('submit', function(e) {
            e.preventDefault(); 

            const cari = document.getElementById('cari').value;

            fetch('http://elite2b.com/kelasapi/endpointamali.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'cari=' + encodeURIComponent(cari)
            })
            .then(response => response.json())
            .then(data => {
                const hasilPap = document.getElementById('hasilPaparan');
                hasilPap.innerHTML = ''; 

                if (data.status === 'success' && Array.isArray(data.data)) {
                    const total = data.data.length;
                    hasilPap.innerHTML += `<strong>Jumlah yang Ditemui:</strong> ${total}<br><br>`;

                    if (total > 0) {
                        data.data.forEach(item => {
                            hasilPap.innerHTML += `Modul ${item.id} : ${item.modul}<br>
                            Kod: ${item.kod}<br>
							Sem: ${item.sem}<br><hr>`;
                        });
                    } else {
                        hasilPap.innerHTML += 'Tiada data yang sepadan ditemui.';
                    }
                } else {
                    hasilPap.textContent = 'Tiada data ditemui atau ralat daripada API.';
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                document.getElementById('hasilPaparan').textContent = 'Gagal untuk fetch data.';
            });
        });
    </script>
</body>
</html>
