// ===== BRAND / MODEL FILTERING =====

function filtreleModeller() {
    const markaSelect = document.getElementById('marka_id');
    const modelSelect = document.getElementById('model_id');
    const markaModelInput = document.getElementById('marka_model');

    if (!markaSelect || !modelSelect) {
        return;
    }

    const seciliMarkaId = markaSelect.value || '';
    let allModelOptions = Array.isArray(window._allModelOptions) ? window._allModelOptions : [];

    if (!allModelOptions.length) {
        allModelOptions = Array.from(modelSelect.options).map(option => ({
            value: option.value,
            text: option.text,
            markaId: option.dataset.markaId || '',
            motorHacmi: option.dataset.motorHacmi || ''
        }));
        window._allModelOptions = allModelOptions;
    }

    modelSelect.innerHTML = '';
    const placeholder = document.createElement('option');
    placeholder.value = '';
    placeholder.textContent = seciliMarkaId ? 'Model seçin' : 'Önce marka seçin';
    modelSelect.appendChild(placeholder);

    allModelOptions.forEach(opt => {
        if (!opt.value) {
            return;
        }
        if (seciliMarkaId && opt.markaId != seciliMarkaId) {
            return;
        }

        const option = document.createElement('option');
        option.value = opt.value;
        option.textContent = opt.text;
        option.dataset.markaId = opt.markaId || '';
        if (opt.motorHacmi) {
            option.dataset.motorHacmi = opt.motorHacmi;
        }
        modelSelect.appendChild(option);
    });

    modelSelect.value = '';
    markaModelInput.value = '';
    modelSelect.disabled = !seciliMarkaId;
}

function guncelleMarkaModel() {
    const markaSelect = document.getElementById('marka_id');
    const modelSelect = document.getElementById('model_id');
    const markaModelInput = document.getElementById('marka_model');

    const markaText = markaSelect ? markaSelect.options[markaSelect.selectedIndex]?.text : '';
    const modelOption = modelSelect.options[modelSelect.selectedIndex];

    // If a model is selected, show "Marka - Model". If only marka selected, show marka alone.
    if (modelOption && modelOption.value) {
        markaModelInput.value = markaText + ' - ' + modelOption.text;
    } else if (markaText) {
        markaModelInput.value = markaText;
    } else {
        markaModelInput.value = '';
    }
}

// ===== PART ROW (from + button) =====
function addPartRow(partId, partName, categoryName) {
    const container = document.getElementById('parts-input-rows');
    const wrapper = document.getElementById('selected-parts-inputs-container');

    // Don't add duplicates
    if (container.querySelector(`.part-input-row[data-part-id="${partId}"]`)) {
        return;
    }

    const row = document.createElement('div');
    row.className = 'part-input-row';
    row.dataset.partId = partId;
    row.style = 'display: flex; gap: 10px; align-items: center; background: rgba(255,255,255,0.02); border: 1px solid var(--border); padding: 10px 15px; border-radius: var(--radius-sm);';

    row.innerHTML = `
        <input type="hidden" name="selected_parts[]" value="${partId}">
        <div style="flex: 2;">
            <strong style="color: var(--text);">${partName}</strong><br>
            <small style="color: var(--text-muted);">${categoryName}</small>
        </div>
        <div style="flex: 1; display: flex; align-items: center; gap: 5px;">
            <input type="number" name="part_prices[${partId}]" class="part-price-field" placeholder="Fiyat" required min="1"
                style="width: 100px; padding: 6px 10px; background: rgba(0,0,0,0.2); border: 1px solid var(--border); color: var(--text); border-radius: var(--radius-sm);">
            <span style="color: var(--text-muted);">₺</span>
        </div>
        <button type="button" class="button-danger remove-part-row-btn" style="padding: 6px 12px; font-size: 0.8rem; border-radius: var(--radius-sm);">Sil</button>
    `;

    row.querySelector('.remove-part-row-btn').addEventListener('click', () => {
        row.remove();
        if (container.children.length === 0) {
            wrapper.style.display = 'none';
        }
        // Re-enable the + button for this part
        const btn = document.querySelector(`.parca-list-item[data-part-id="${partId}"] .parca-ekle-btn`);
        if (btn) {
            btn.disabled = false;
            btn.textContent = '＋';
            btn.style.opacity = '1';
        }
        guncelleSecimlerVeFiyat();
    });

    row.querySelector('.part-price-field').addEventListener('input', guncelleSecimlerVeFiyat);

    container.appendChild(row);
    wrapper.style.display = 'block';
    guncelleSecimlerVeFiyat();
}

// ===== CUSTOM JOB ROW =====
let ozelIsCounter = 0;

function addOzelIsRow() {
    const container = document.getElementById('ozel-isler-container');
    ozelIsCounter++;
    const idx = ozelIsCounter;

    const row = document.createElement('div');
    row.className = 'ozel-is-row';
    row.dataset.idx = idx;
    row.style = 'display: flex; gap: 8px; align-items: center; background: rgba(255,255,255,0.02); border: 1px solid var(--border); padding: 10px 14px; border-radius: var(--radius-sm);';

    row.innerHTML = `
        <input type="hidden" name="selected_jobs[]" value="custom-${idx}">
        <input type="text" name="ozel_isler[${idx}][ad]" placeholder="İşlem adı" required
            class="ozel-is-ad"
            style="flex: 2; padding: 8px 12px; background: rgba(0,0,0,0.25); border: 1px solid var(--border); color: var(--text); border-radius: var(--radius-sm); font-size: 0.9rem; outline: none;">
        <input type="number" name="ozel_isler[${idx}][fiyat]" placeholder="Fiyat" required min="1"
            class="ozel-is-fiyat part-price-field"
            style="width: 100px; padding: 8px 10px; background: rgba(0,0,0,0.25); border: 1px solid var(--border); color: var(--text); border-radius: var(--radius-sm); font-size: 0.9rem; outline: none;">
        <span style="color: var(--text-muted); font-size: 0.9rem;">₺</span>
        <button type="button" class="button-danger remove-ozel-is-btn" style="padding: 6px 12px; font-size: 0.8rem; border-radius: var(--radius-sm);">Sil</button>
    `;

    row.querySelector('.remove-ozel-is-btn').addEventListener('click', () => {
        row.remove();
        guncelleSecimlerVeFiyat();
    });

    row.querySelector('.ozel-is-ad').addEventListener('input', guncelleSecimlerVeFiyat);
    row.querySelector('.ozel-is-fiyat').addEventListener('input', guncelleSecimlerVeFiyat);

    container.appendChild(row);
    row.querySelector('.ozel-is-ad').focus();
    guncelleSecimlerVeFiyat();
}

// ===== PART SEARCH FILTER =====
function initParcaArama() {
    const aramaInput = document.getElementById('parca_arama');
    if (!aramaInput) return;

    aramaInput.addEventListener('input', () => {
        const query = aramaInput.value.toLowerCase().trim();
        document.querySelectorAll('.parca-kategori-grup').forEach(grup => {
            let grupGorünür = false;
            grup.querySelectorAll('.parca-list-item').forEach(item => {
                const ad = item.dataset.partAd.toLowerCase();
                if (!query || ad.includes(query)) {
                    item.style.display = '';
                    grupGorünür = true;
                } else {
                    item.style.display = 'none';
                }
            });
            grup.style.display = grupGorünür ? '' : 'none';
        });
    });
}

// ===== SUMMARY CARD UPDATE =====
function guncelleSecimlerVeFiyat() {
    const jobCheckboxes = document.querySelectorAll('.is-checkbox:checked');
    const ozelIsRows = document.querySelectorAll('.ozel-is-row');
    const partRows = document.querySelectorAll('.part-input-row');

    const seciliIslerList = document.getElementById('secili-isler-list');
    const seciliOzelList = document.getElementById('secili-ozel-list');
    const seciliParcalarList = document.getElementById('secili-parcalar-list');
    const seciliIslerContainer = document.getElementById('secili-isler-container');
    const toplamFiyatSpan = document.getElementById('toplam-fiyat');

    let toplamFiyat = 0;

    // Standard jobs
    let jobsHtml = '';
    if (jobCheckboxes.length > 0) {
        jobsHtml += '<div style="font-weight: 600; font-size: 0.95rem; color: var(--primary); margin-bottom: 8px;">Yapılacak İşlemler:</div>';
        jobCheckboxes.forEach(checkbox => {
            const ad = checkbox.dataset.ad;
            const fiyat = parseInt(checkbox.dataset.fiyat) || 0;
            const kategori = checkbox.dataset.kategori;
            jobsHtml += `
                <div class="secili-is-item">
                    <div>
                        <strong>${ad}</strong>
                        <small>Kategori: ${kategori}</small>
                    </div>
                    <div class="fiyat">${fiyat.toLocaleString('tr-TR')}₺</div>
                </div>
            `;
            toplamFiyat += fiyat;
        });
    }
    seciliIslerList.innerHTML = jobsHtml;

    // Custom jobs
    let ozelHtml = '';
    if (ozelIsRows.length > 0) {
        ozelHtml += '<div style="font-weight: 600; font-size: 0.95rem; color: #a78bfa; margin-bottom: 8px;">Özel İşlemler:</div>';
        ozelIsRows.forEach(row => {
            const adInput = row.querySelector('.ozel-is-ad');
            const fiyatInput = row.querySelector('.ozel-is-fiyat');
            const ad = adInput ? adInput.value.trim() : '';
            const fiyat = parseInt(fiyatInput ? fiyatInput.value : 0) || 0;
            if (ad) {
                ozelHtml += `
                    <div class="secili-is-item" style="border-left: 2px solid #a78bfa;">
                        <div><strong>${ad}</strong><small>Özel İşlem</small></div>
                        <div class="fiyat" style="color: #a78bfa;">${fiyat.toLocaleString('tr-TR')}₺</div>
                    </div>
                `;
                toplamFiyat += fiyat;
            }
        });
    }
    if (seciliOzelList) seciliOzelList.innerHTML = ozelHtml;

    // Parts
    let partsHtml = '';
    if (partRows.length > 0) {
        partsHtml += '<div style="font-weight: 600; font-size: 0.95rem; color: var(--secondary); margin-bottom: 8px;">Kullanılacak Parçalar:</div>';
        partRows.forEach(row => {
            const partName = row.querySelector('strong').textContent;
            const categoryName = row.querySelector('small').textContent;
            const fiyatInput = row.querySelector('.part-price-field');
            const fiyat = parseInt(fiyatInput.value) || 0;
            partsHtml += `
                <div class="secili-is-item" style="border-left: 2px solid var(--secondary);">
                    <div>
                        <strong>${partName}</strong>
                        <small>${categoryName}</small>
                    </div>
                    <div class="fiyat" style="color: var(--secondary);">${fiyat.toLocaleString('tr-TR')}₺</div>
                </div>
            `;
            toplamFiyat += fiyat;
        });
    }
    seciliParcalarList.innerHTML = partsHtml;

    // Show/hide container
    const hasAnything = jobCheckboxes.length > 0 || ozelIsRows.length > 0 || partRows.length > 0;
    seciliIslerContainer.style.display = hasAnything ? 'block' : 'none';
    toplamFiyatSpan.textContent = toplamFiyat.toLocaleString('tr-TR');
}

// ===== PAGE INIT =====
function initPage() {
    // Simple select-based brand/model handling (no autocomplete)

    const markaSelect = document.getElementById('marka_id');
    const modelSelect = document.getElementById('model_id');

    if (markaSelect && modelSelect) {
        window._allModelOptions = Array.from(modelSelect.options).map(option => ({
            value: option.value,
            text: option.text,
            markaId: option.dataset.markaId || '',
            motorHacmi: option.dataset.motorHacmi || ''
        }));

        modelSelect.disabled = !markaSelect.value;
        markaSelect.addEventListener('change', () => { filtreleModeller(); guncelleMarkaModel(); });
    }

    if (modelSelect) {
        modelSelect.addEventListener('change', () => { guncelleMarkaModel(); });
    }

    // Standard job checkboxes
    document.querySelectorAll('.is-checkbox').forEach(cb => {
        cb.addEventListener('change', guncelleSecimlerVeFiyat);
    });

    // Custom job button
    const ozelIsBtn = document.getElementById('ozel-is-ekle-btn');
    if (ozelIsBtn) {
        ozelIsBtn.addEventListener('click', addOzelIsRow);
    }

    // Part + buttons (event delegation on list container)
    const parcaListesi = document.getElementById('parca-kategori-listesi');
    if (parcaListesi) {
        const parcaListContainer = document.getElementById('parca-kategori-listesi');

        parcaListesi.addEventListener('click', (e) => {
            const header = e.target.closest('.parca-kategori-baslik');
            if (header) {
                const group = header.closest('.parca-kategori-grup');
                if (!group) return;
                group.classList.toggle('expanded');
                return;
            }

            const item = e.target.closest('.parca-list-item');
            if (!item) return;

            const partId = item.dataset.partId;
            const partName = item.dataset.partAd;
            const categoryName = item.dataset.kategoriAd;

            const container = document.getElementById('parts-input-rows');
            if (container.querySelector(`.part-input-row[data-part-id="${partId}"]`)) {
                item.classList.add('part-already-added');
                setTimeout(() => { item.classList.remove('part-already-added'); }, 1200);
                return;
            }

            addPartRow(partId, partName, categoryName);
            item.classList.add('part-selected');
            const btn = item.querySelector('.parca-ekle-btn');
            if (btn) {
                btn.textContent = '✓';
                btn.disabled = true;
                btn.style.opacity = '0.5';
            }
        });
    }

    // Part search
    initParcaArama();

    filtreleModeller();
    guncelleSecimlerVeFiyat();
}

window.addEventListener('DOMContentLoaded', initPage);