@extends('layouts.publik')

@section('title', 'Konsultasi | Sistem Pakar Penyakit Tanaman')

@section('content')
    <div class="page-header-banner">
        <div>
            <a href="{{ route('beranda') }}" class="back-pill" aria-label="Kembali ke beranda">
                <x-icon name="arrow-left" :size="16" /> Kembali ke Beranda
            </a>
            <h1>Konsultasi</h1>
            <p>Pilih gejala yang sesuai dengan kondisi tanaman anda</p>
        </div>
        <div class="consult-step-chips">
            <span class="step-chip active">1. Centang Gejala (Min. 2)</span>
            <span class="step-chip">2. Pilih Tingkat Keyakinan</span>
            <span class="step-chip">3. Proses Diagnosa</span>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert-error" role="alert">
            <strong>Periksa kembali pilihan Anda:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $oldGejala = collect(old('gejala', []))
            ->map(fn ($id) => (int) $id)
            ->all();
        $oldCf = is_array(old('cf')) ? old('cf') : [];

        // Bila form dikirim hanya dengan cf[id] => val tanpa gejala[], tetap pulihkan centangnya
        if ($oldGejala === [] && $oldCf !== []) {
            $oldGejala = array_map('intval', array_keys($oldCf));
        }

        $levelLabels = collect($levels)
            ->mapWithKeys(fn (array $item) => [number_format((float) $item['value'], 1, '.', '') => $item['label']])
            ->all();
    @endphp

    <form id="form-konsultasi" method="POST" action="{{ route('konsultasi.store') }}">
        @csrf

        @if ($showNamaPetani)
            <div class="card" style="margin-bottom: 16px;">
                <label for="nama_petani" style="display:block; font-weight:700; font-size:12px; margin-bottom:6px;">
                    Nama Anda (opsional)
                </label>
                <input type="text" id="nama_petani" name="nama_petani" value="{{ old('nama_petani') }}"
                       maxlength="100" placeholder="Masukkan nama Anda"
                       style="width:100%; max-width:360px; height:36px; padding:0 12px; border:2px solid #000; border-radius:8px; font:inherit;">
            </div>
        @endif

        <div class="konsultasi-grid">
            <div class="table-wrap">
                <table class="data" id="tabel-gejala">
                    <thead>
                        <tr>
                            <th style="width: 44px;">No</th>
                            <th style="width: 66px;">Kode</th>
                            <th style="width: 78px;">Foto</th>
                            <th>Gejala</th>
                            <th style="width: 64px;">Pilih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($gejala as $g)
                            @php
                                $isChecked = in_array((int) $g->id, $oldGejala, true);
                                $rawVal = $oldCf[$g->id] ?? $oldCf[(string) $g->id] ?? '';
                                $formattedVal = ($rawVal !== '' && is_numeric($rawVal))
                                    ? number_format((float) $rawVal, 1, '.', '')
                                    : '';
                                $currentLabel = $formattedVal !== '' ? ($levelLabels[$formattedVal] ?? null) : null;
                                $fotoUrl = $g->foto_url;
                            @endphp
                            <tr class="row-gejala @if($isChecked) is-checked @endif"
                                data-id="{{ $g->id }}"
                                data-kode="{{ $g->kode }}"
                                data-nama="{{ $g->nama }}">
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $g->kode }}</strong></td>
                                <td class="foto-cell">
                                    @if ($fotoUrl)
                                        <button type="button"
                                                class="gejala-thumb-btn"
                                                title="Perbesar foto {{ $g->kode }} - {{ $g->nama }}"
                                                data-preview-src="{{ $fotoUrl }}"
                                                data-preview-title="{{ $g->kode }} — {{ $g->nama }}"
                                                data-preview-desc="{{ $g->pertanyaan ?? '' }}">
                                            <img src="{{ $fotoUrl }}" alt="Foto gejala {{ $g->kode }}: {{ $g->nama }}" loading="lazy">
                                        </button>
                                    @else
                                        <span class="muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="gejala-title">{{ $g->nama }}</div>
                                    @if ($g->pertanyaan)
                                        <div class="gejala-sub">{{ $g->pertanyaan }}</div>
                                    @endif
                                    <span class="level-pill @if(!$currentLabel) is-empty @endif"
                                          id="pill-{{ $g->id }}"
                                          style="{{ $isChecked ? '' : 'display:none;' }}">
                                        {{ $currentLabel ?? 'Belum pilih keyakinan' }}
                                    </span>
                                </td>
                                <td class="check-cell">
                                    <input type="checkbox"
                                           class="gejala-checkbox"
                                           name="gejala[]"
                                           value="{{ $g->id }}"
                                           id="chk-{{ $g->id }}"
                                           aria-label="Pilih gejala {{ $g->kode }} {{ $g->nama }}"
                                           @checked($isChecked)>
                                    <input type="hidden"
                                           name="cf[{{ $g->id }}]"
                                           id="cf-{{ $g->id }}"
                                           value="{{ $isChecked ? $formattedVal : '' }}"
                                           @if(!$isChecked) disabled @endif>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="muted">Belum ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <aside class="panel-keyakinan" aria-labelledby="judul-panel-keyakinan">
                <h2 id="judul-panel-keyakinan">Tingkat Keyakinan</h2>
                <p class="subtitle">Pilih Tingkat Keyakinan Anda untuk Gejala yang dipilih</p>

                <div class="panel-active-badge" id="active-gejala-info">
                    Centang salah satu gejala pada tabel di samping terlebih dahulu.
                </div>

                <div class="radio-list is-disabled" id="radio-group-keyakinan" role="radiogroup" aria-label="Tingkat Keyakinan">
                    @foreach ($levels as $lvl)
                        @php
                            $valStr = number_format((float) $lvl['value'], 1, '.', '');
                        @endphp
                        <label class="radio-item">
                            <input type="radio"
                                   name="_panel_keyakinan"
                                   value="{{ $valStr }}"
                                   data-label="{{ $lvl['label'] }}">
                            <span>{{ $lvl['label'] }}</span>
                        </label>
                    @endforeach
                    <label class="radio-item">
                        <input type="radio"
                               name="_panel_keyakinan"
                               value="0.0"
                               data-label="Tidak Yakin">
                        <span>Tidak Yakin</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-block" id="btn-proses-diagnosa">
                    Proses Diagnosa
                </button>
            </aside>
        </div>
    </form>

    {{-- Toast Stack untuk Validasi Cepat di Halaman Konsultasi --}}
    <div class="toast-stack" id="public-toast-stack" aria-live="polite"></div>

    {{-- Modal Lightbox Perbesar Foto Gejala --}}
    <div class="lightbox-overlay" id="foto-lightbox" role="dialog" aria-modal="true" aria-labelledby="lightbox-title">
        <div class="lightbox-card">
            <div class="lightbox-head">
                <strong id="lightbox-title">Pratinjau Gejala</strong>
                <button type="button" class="drawer-close-btn" id="lightbox-close" aria-label="Tutup">&times;</button>
            </div>
            <img id="lightbox-img" src="" alt="">
            <p id="lightbox-desc" class="lightbox-desc"></p>
        </div>
    </div>

    <script>
        (function () {
            const rows = Array.from(document.querySelectorAll('tr.row-gejala'));
            const radioGroup = document.getElementById('radio-group-keyakinan');
            const radios = Array.from(radioGroup.querySelectorAll('input[type="radio"]'));
            const activeInfo = document.getElementById('active-gejala-info');
            const form = document.getElementById('form-konsultasi');
            const submitBtn = document.getElementById('btn-proses-diagnosa');

            let activeId = null;

            function getRowById(id) {
                return rows.find(r => r.dataset.id === String(id)) || null;
            }

            function setActiveRow(id) {
                activeId = id ? String(id) : null;

                rows.forEach(r => {
                    r.classList.toggle('is-active', r.dataset.id === activeId);
                });

                const row = activeId ? getRowById(activeId) : null;
                if (!row) {
                    radioGroup.classList.add('is-disabled');
                    activeInfo.textContent = 'Centang salah satu gejala pada tabel di samping terlebih dahulu.';
                    radios.forEach(radio => { radio.checked = false; });
                    return;
                }

                const kode = row.dataset.kode;
                const nama = row.dataset.nama;
                const hiddenInput = document.getElementById('cf-' + activeId);
                const currentVal = hiddenInput ? hiddenInput.value : '';

                radioGroup.classList.remove('is-disabled');
                activeInfo.textContent = kode + ' — ' + nama;

                radios.forEach(radio => {
                    radio.checked = (currentVal !== '' && radio.value === currentVal);
                });
            }

            function updateRowVisual(id) {
                const row = getRowById(id);
                if (!row) return;

                const checkbox = document.getElementById('chk-' + id);
                const hidden = document.getElementById('cf-' + id);
                const pill = document.getElementById('pill-' + id);

                if (checkbox.checked) {
                    row.classList.add('is-checked');
                    hidden.disabled = false;
                    pill.style.display = 'inline-block';

                    const matchedRadio = radios.find(r => r.value === hidden.value && r.value !== '0.0');
                    if (matchedRadio) {
                        pill.textContent = matchedRadio.dataset.label;
                        pill.classList.remove('is-empty');
                    } else {
                        pill.textContent = 'Belum pilih keyakinan';
                        pill.classList.add('is-empty');
                    }
                } else {
                    row.classList.remove('is-checked');
                    hidden.value = '';
                    hidden.disabled = true;
                    pill.style.display = 'none';
                }
            }

            function pickNextActiveRow() {
                const checkedRow = rows.find(r => {
                    const chk = document.getElementById('chk-' + r.dataset.id);
                    return chk && chk.checked;
                });
                setActiveRow(checkedRow ? checkedRow.dataset.id : null);
            }

            rows.forEach(row => {
                const id = row.dataset.id;
                const checkbox = document.getElementById('chk-' + id);

                checkbox.addEventListener('change', function (e) {
                    e.stopPropagation();
                    updateRowVisual(id);

                    if (checkbox.checked) {
                        setActiveRow(id);
                    } else if (activeId === String(id)) {
                        pickNextActiveRow();
                    }
                });

                row.addEventListener('click', function (e) {
                    if (e.target === checkbox || e.target.closest('.gejala-thumb-btn')) return;

                    if (!checkbox.checked) {
                        checkbox.checked = true;
                        updateRowVisual(id);
                    }
                    setActiveRow(id);
                });
            });

            // Lightbox Preview Foto Gejala
            const lightbox = document.getElementById('foto-lightbox');
            const lightboxImg = document.getElementById('lightbox-img');
            const lightboxTitle = document.getElementById('lightbox-title');
            const lightboxDesc = document.getElementById('lightbox-desc');
            const lightboxClose = document.getElementById('lightbox-close');

            document.querySelectorAll('.gejala-thumb-btn').forEach(btn => {
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    lightboxImg.src = btn.dataset.previewSrc;
                    lightboxImg.alt = btn.dataset.previewTitle;
                    lightboxTitle.textContent = btn.dataset.previewTitle;
                    lightboxDesc.textContent = btn.dataset.previewDesc || '';
                    lightbox.classList.add('open');
                });
            });

            function closeLightbox() {
                lightbox.classList.remove('open');
            }
            if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
            if (lightbox) {
                lightbox.addEventListener('click', function (e) {
                    if (e.target === lightbox) closeLightbox();
                });
            }
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && lightbox && lightbox.classList.contains('open')) closeLightbox();
            });

            radios.forEach(radio => {
                radio.addEventListener('change', function () {
                    if (!activeId) return;

                    const checkbox = document.getElementById('chk-' + activeId);
                    const hidden = document.getElementById('cf-' + activeId);

                    // Keputusan D3: jika memilih "Tidak Yakin" (0.0), batalkan centang gejala otomatis
                    if (radio.value === '0.0') {
                        checkbox.checked = false;
                        updateRowVisual(activeId);
                        pickNextActiveRow();
                        return;
                    }

                    hidden.value = radio.value;
                    updateRowVisual(activeId);
                });
            });

            const minSymptoms = {{ (int) ($minSymptoms ?? 2) }};
            const toastStack = document.getElementById('public-toast-stack');

            function showToast(title, message, type = 'warning') {
                if (!toastStack) return;
                const iconChar = type === 'error' ? '!' : (type === 'success' ? '✓' : '⚠');
                const item = document.createElement('div');
                item.className = 'toast-item toast-' + type;
                item.setAttribute('role', 'alert');
                item.innerHTML =
                    '<div class="toast-icon" aria-hidden="true">' + iconChar + '</div>' +
                    '<div class="toast-body"><strong>' + title + '</strong><span>' + message + '</span></div>' +
                    '<button type="button" class="toast-close" aria-label="Tutup">&times;</button>' +
                    '<div class="toast-bar"></div>';

                const dismiss = () => {
                    item.classList.add('is-hiding');
                    setTimeout(() => item.remove(), 260);
                };
                item.querySelector('.toast-close').addEventListener('click', dismiss);
                toastStack.appendChild(item);
                setTimeout(dismiss, 4500);
            }

            form.addEventListener('submit', function (e) {
                const checkedRows = rows.filter(r => {
                    const chk = document.getElementById('chk-' + r.dataset.id);
                    return chk && chk.checked;
                });

                if (checkedRows.length < minSymptoms) {
                    e.preventDefault();
                    showToast(
                        'Gejala Belum Cukup',
                        'Pilih minimal ' + minSymptoms + ' gejala yang sesuai dengan kondisi daun tanaman Anda.',
                        'error'
                    );
                    return;
                }

                const missingRow = checkedRows.find(r => {
                    const hidden = document.getElementById('cf-' + r.dataset.id);
                    return !hidden || hidden.value === '' || hidden.value === '0.0';
                });

                if (missingRow) {
                    e.preventDefault();
                    setActiveRow(missingRow.dataset.id);
                    missingRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    showToast(
                        'Tingkat Keyakinan Belum Dipilih',
                        'Tentukan tingkat keyakinan pada panel kanan untuk gejala ' + missingRow.dataset.kode + ' (' + missingRow.dataset.nama + ').',
                        'warning'
                    );
                    return;
                }

                submitBtn.disabled = true;
                submitBtn.textContent = 'Memproses...';
            });

            // Inisialisasi baris aktif jika ada old input
            pickNextActiveRow();
        })();
    </script>
@endsection
