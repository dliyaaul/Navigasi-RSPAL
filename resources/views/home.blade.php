<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maps RSPAL dr. Ramelan</title>
    <link rel="shortcut icon" href="{{ asset('storage/image/logo-rspal.png') }}" type="image/x-icon">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-blue: #007BFF;
            --dark-blue: #0056b3;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #ffffff;
        }

        .banner {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
            color: white;
            padding: 3rem 0;
        }

        .banner img {
            border-radius: 50%;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .search-container {
            max-width: 600px;
            margin: -30px auto 2rem;
            position: relative;
            z-index: 10;
        }

        .search-input {
            padding-left: 45px;
            border-radius: 50px;
            border: 2px solid #e9ecef;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .search-input:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
        }

        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 5;
        }

        .search-clear {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
            z-index: 5;
        }

        .suggestions-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #dee2e6;
            border-top: none;
            border-radius: 0 0 0.375rem 0.375rem;
            max-height: 300px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .suggestion-item {
            padding: 0.75rem 1rem;
            cursor: pointer;
            border-bottom: 1px solid #f1f1f1;
            transition: background-color 0.2s;
        }

        .suggestion-item:hover {
            background-color: #f8f9fa;
        }

        .suggestion-item:last-child {
            border-bottom: none;
        }

        /* Accordion Styles dengan Animasi Shimmer */
        .accordion-button {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .accordion-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
            z-index: 1;
        }

        .accordion-button:not(.collapsed) {
            background-color: var(--primary-blue);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.15);
        }

        .accordion-button:not(.collapsed)::before {
            left: 100%;
        }

        .accordion-button:hover:not(.collapsed) {
            background-color: var(--dark-blue);
        }

        .accordion-button:focus {
            box-shadow: none;
            border-color: rgba(0, 0, 0, 0.125);
        }

        .accordion-button:hover {
            background-color: #f8f9fa;
        }

        .accordion-button:hover::before {
            left: 100%;
        }

        /* Animasi untuk accordion item */
        .accordion-item {
            border: none;
            margin-bottom: 1rem;
            border-radius: 0.5rem !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .accordion-item:hover {
            box-shadow: 0 4px 16px rgba(0, 123, 255, 0.12);
            transform: translateY(-2px);
            border-color: var(--primary-blue);
        }

        .room-item {
            padding: 1rem;
            border-bottom: 1px solid #e9ecef;
            text-decoration: none;
            color: inherit;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.2s ease;
            position: relative;
            overflow: hidden;
        }

        /* Tambahkan efek shimmer ke room item */
        .room-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 123, 255, 0.1), transparent);
            transition: left 0.4s ease;
            z-index: 0;
        }

        .room-item:hover {
            background-color: #f8f9fa;
            transform: translateX(5px);
        }

        .room-item:hover::before {
            left: 100%;
        }

        .room-item:last-child {
            border-bottom: none;
        }

        /* Pastikan teks di atas efek shimmer */
        .room-item>* {
            position: relative;
            z-index: 1;
        }

        .highlight {
            background-color: #fff3cd !important;
            transition: background-color 2s;
        }

        footer {
            background-color: #212529;
            color: white;
            padding: 2rem 0;
            margin-top: 3rem;
        }

        /* Animasi untuk accordion collapse */
        .accordion-collapse {
            transition: all 0.4s ease;
        }

        /* Efek ripple untuk accordion button */
        .accordion-button::after {
            transition: transform 0.3s ease;
        }

        .accordion-button:not(.collapsed)::after {
            transform: rotate(180deg);
        }
    </style>
</head>

<body>
    <!-- Banner -->
    <section class="banner">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-2 text-center">
                    <img src="{{ asset('storage/image/logo-rspal.png') }}" alt="Logo RSPAL dr. Ramelan" height="120"
                        width="120">
                </div>
                <div class="col-md-10">
                    <h1 class="display-5 fw-light">Selamat datang di RSPAL dr. Ramelan</h1>
                    <p class="lead">Pilih rute terdekat untuk navigasi mudah ke fasilitas kami.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Search Section -->
    <section class="search-section">
        <div class="container">
            <div class="search-container">
                <div class="position-relative">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" id="searchInput" class="form-control form-control-lg search-input"
                        placeholder="Cari nama ruangan atau kategori..." autocomplete="off">
                    <button type="button" class="search-clear" id="clearBtn" style="display: none;">
                        <i class="bi bi-x-circle"></i>
                    </button>
                    <div class="suggestions-dropdown" id="suggestionsDropdown"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Routes Section -->
    <section class="routes-section py-4">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="categoriesAccordion">
                        @forelse ($categories as $category)
                            <div class="accordion-item mb-3" data-category-name="{{ $category->name }}">
                                <h2 class="accordion-header" id="heading{{ $category->id }}">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse{{ $category->id }}" aria-expanded="false"
                                        aria-controls="collapse{{ $category->id }}">
                                        <i class="bi bi-layers me-2"></i>
                                        {{ $category->name }}
                                    </button>
                                </h2>
                                <div id="collapse{{ $category->id }}" class="accordion-collapse collapse"
                                    aria-labelledby="heading{{ $category->id }}" data-bs-parent="#categoriesAccordion">
                                    <div class="accordion-body p-0">
                                        @if ($category->rooms->isEmpty())
                                            <div class="p-3 text-muted text-center">Belum ada ruangan di kategori ini.
                                            </div>
                                        @else
                                            @foreach ($category->rooms as $room)
                                                <a href="{{ $room->maps_url }}" target="_blank" class="room-item"
                                                    data-room-name="{{ $room->name }}">
                                                    <div>
                                                        <div class="fw-semibold">{{ $room->name }}</div>
                                                        <small
                                                            class="text-muted">{{ $room->address ?? 'Lihat lokasi di peta' }}</small>
                                                    </div>
                                                    <span class="text-primary">
                                                        <i class="bi bi-map me-1"></i> Buka Peta
                                                    </span>
                                                </a>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="alert alert-info text-center">Belum ada data ruangan yang tersedia.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container text-center">
            <p>&copy; 2025 RSPAL dr. Ramelan. Semua hak dilindungi.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const clearBtn = document.getElementById('clearBtn');
            const suggestionsDropdown = document.getElementById('suggestionsDropdown');

            // Data dari Laravel
            const allRooms = @json($rooms);

            // Event listener untuk tombol clear
            clearBtn.addEventListener('click', function() {
                searchInput.value = '';
                clearBtn.style.display = 'none';
                suggestionsDropdown.style.display = 'none';
                searchInput.focus();
            });

            // Event listener untuk input search
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                suggestionsDropdown.innerHTML = '';

                // Tampilkan/sembunyikan tombol clear
                clearBtn.style.display = searchTerm ? 'block' : 'none';

                if (searchTerm.length < 1) {
                    suggestionsDropdown.style.display = 'none';
                    return;
                }

                // Filter rooms berdasarkan search term
                const filteredRooms = allRooms.filter(room =>
                    room.name.toLowerCase().includes(searchTerm)
                );

                if (filteredRooms.length > 0) {
                    filteredRooms.forEach(room => {
                        const item = document.createElement('div');
                        item.classList.add('suggestion-item');
                        item.innerHTML = `
                            <div class="d-flex align-items-center">
                                <i class="bi bi-hospital me-2 text-primary"></i>
                                <div>
                                    <div class="fw-semibold">${room.name}</div>
                                    <small class="text-muted">${room.category ? room.category.name : 'Tidak ada kategori'}</small>
                                </div>
                            </div>
                        `;

                        // Event listener untuk klik pada suggestion
                        item.addEventListener('click', () => {
                            searchInput.value = room.name;
                            suggestionsDropdown.style.display = 'none';
                            clearBtn.style.display = 'block';

                            // Cari kategori dari room yang dipilih
                            const categoryName = room.category ? room.category.name : null;
                            if (!categoryName) return;

                            // Temukan accordion item yang sesuai
                            const targetAccordion = document.querySelector(
                                `[data-category-name="${categoryName}"]`);
                            if (!targetAccordion) return;

                            // Dapatkan button dan collapse element
                            const accordionButton = targetAccordion.querySelector(
                                '.accordion-button');
                            const collapseElement = targetAccordion.querySelector(
                                '.accordion-collapse');

                            // Tutup semua accordion terlebih dahulu
                            const allAccordions = document.querySelectorAll(
                                '.accordion-collapse');
                            allAccordions.forEach(item => {
                                const instance = bootstrap.Collapse.getInstance(
                                    item);
                                if (instance) instance.hide();
                            });

                            // Buka accordion yang dipilih
                            const collapseInstance = new bootstrap.Collapse(
                                collapseElement, {
                                    show: true
                                });

                            // Scroll ke room yang dipilih setelah accordion terbuka
                            collapseElement.addEventListener('shown.bs.collapse',
                                function() {
                                    const targetRoom = targetAccordion.querySelector(
                                        `[data-room-name="${room.name}"]`);
                                    if (targetRoom) {
                                        targetRoom.scrollIntoView({
                                            behavior: 'smooth',
                                            block: 'center'
                                        });

                                        // Tambahkan efek highlight
                                        targetRoom.classList.add('highlight');
                                        setTimeout(() => {
                                            targetRoom.classList.remove(
                                                'highlight');
                                        }, 2000);
                                    }
                                }, {
                                    once: true
                                });
                        });

                        suggestionsDropdown.appendChild(item);
                    });
                    suggestionsDropdown.style.display = 'block';
                } else {
                    suggestionsDropdown.style.display = 'none';
                }
            });

            // Sembunyikan dropdown saat klik di luar
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.search-container')) {
                    suggestionsDropdown.style.display = 'none';
                }
            });
        });
    </script>
</body>

</html>
