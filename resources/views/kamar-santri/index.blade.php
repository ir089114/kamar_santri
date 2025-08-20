<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Kamar Santri</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; margin: 20px; }
        h1 { text-align: center; margin-bottom: 30px; }

        .kamar-container { display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; }
        .kamar {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 10px;
            width: 220px;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .kamar h3 { text-align: center; margin-bottom: 10px; }

        .list-santri { min-height: 50px; padding: 5px; border: 1px dashed #ddd; border-radius: 5px; }
        .santri {
            padding: 6px 8px;
            border: 1px solid #aaa;
            margin-bottom: 5px;
            background: #fafafa;
            border-radius: 5px;
            cursor: grab;
            transition: background 0.2s;
        }
        .santri:hover { background: #e9f5ff; }

        .ghost { opacity: 0.4; }
        .chosen { background: #d0ebff; }
    </style>
</head>
<body>
    <h1>Manajemen Kamar Santri</h1>

    <div class="kamar-container">
        @foreach($kamars as $kamar)
            <div class="kamar" data-kamar-id="{{ $kamar->id }}">
                <h3>{{ $kamar->nama_kamar }}</h3>
                <div class="list-santri">
                    @foreach($kamar->santris as $santri)
                        <div class="santri" data-santri-id="{{ $santri->id }}">
                            {{ $santri->nama }}
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <script>
        document.querySelectorAll('.list-santri').forEach(list => {
            new Sortable(list, {
                group: 'shared',
                animation: 150,
                ghostClass: 'ghost',
                chosenClass: 'chosen',

                onAdd: function (evt) {
                    let santriId = evt.item.dataset.santriId;
                    let kamarId = evt.to.closest('.kamar').dataset.kamarId;

                    fetch("{{ route('santri.pindah.form') }}", {   // GUNAKAN route POST, bukan form GET
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            santri_id: santriId,
                            kamar_id: kamarId
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            alert("✅ " + data.message);
                        } else {
                            alert("❌ Gagal memindahkan santri!");
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        alert("⚠️ Terjadi kesalahan server");
                    });
                }
            });
        });
    </script>
</body>
</html>
