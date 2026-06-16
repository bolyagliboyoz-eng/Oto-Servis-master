const openCategoryPicker = document.getElementById('openCategoryPicker');
    const kategoriOverlay = document.getElementById('kategoriOverlay');
    const closePicker = document.getElementById('closePicker');
    const pickerCategoryList = document.getElementById('pickerCategoryList');
    const pickerIslerList = document.getElementById('pickerIslerList');
    const selectedWork = document.getElementById('selectedWork');

    kategoriOverlay.hidden = true;

    openCategoryPicker.addEventListener('click', () => {
        kategoriOverlay.hidden = false;
        pickerIslerList.hidden = true;
    });

    if (closePicker) {
        closePicker.addEventListener('click', () => {
            kategoriOverlay.hidden = true;
        });
    }

    const selectedJobs = new Map();
    const selectedJobsInputs = document.getElementById('selectedJobsInputs');

    function renderSelectedJobs() {
        if (selectedJobs.size === 0) {
            selectedWork.innerHTML = `
                <div class="card placeholder-card">
                    <h3>Henüz iş seçilmedi</h3>
                    <h5>İş eklemek için butona tıklayın</h5>
                </div>
            `;
            selectedJobsInputs.innerHTML = '';
            return;
        }

        let html = '';
        let inputs = '';
        selectedJobs.forEach((job, id) => {
            html += `
                <div class="card selected-card" data-id="${id}">
                    <div>
                        <h3>${job.ad}</h3>
                        <p>Kategori: ${job.kategori}</p>
                        <p>Fiyat: ${job.fiyat} ₺</p>
                    </div>
                    <button type="button" class="silbtn remove-job" data-id="${id}">Sil</button>
                </div>
            `;
            inputs += `<input type="hidden" name="selected_jobs[]" value="${id}">`;
        });

        selectedWork.innerHTML = html;
        selectedJobsInputs.innerHTML = inputs;
    }

    renderSelectedJobs();

    pickerCategoryList.querySelectorAll('.kategori-card').forEach(card => {
        card.addEventListener('click', async () => {
            const kategoriId = card.getAttribute('data-id');
            const kategoriAdi = card.textContent.trim();

            try {
                const response = await fetch(`musteri.php?kategori_id=${kategoriId}&ajax=1`);
                const isler = await response.json();

                let html = `
                    <div class="isler-header">
                        <h2>${kategoriAdi}</h2>
                        <p>${isler.length} işlem bulundu</p>
                    </div>
                    <div class="isler-grid">
                `;

                if (isler.length > 0) {
                    isler.forEach(is => {
                        html += `
                            <div class="kategori-card is-card" data-id="${is.id}" data-kategori="${kategoriAdi}" data-isad="${is.ad}" data-fiyat="${is.fiyat}">
                                <h3>${is.ad}</h3>
                                <p class="fiyat">${is.fiyat} ₺</p>
                            </div>
                        `;
                    });
                } else {
                    html += '<div class="kategori-card is-card"><h3>Bu kategoride işlem bulunamadı</h3></div>';
                }

                html += '</div>';
                pickerIslerList.innerHTML = html;
                pickerIslerList.hidden = false;
            } catch (error) {
                console.error('Hata:', error);
                pickerIslerList.innerHTML = '<div class="kategori-card is-card"><h3>Hata oluştu</h3></div>';
                pickerIslerList.hidden = false;
            }
        });
    });

    pickerIslerList.addEventListener('click', (event) => {
        const card = event.target.closest('.kategori-card.is-card');
        if (!card) return;
        const id = card.dataset.id;
        const kategori = card.dataset.kategori;
        const isAd = card.dataset.isad;
        const fiyat = card.dataset.fiyat;

        if (!selectedJobs.has(id)) {
            selectedJobs.set(id, { kategori, ad: isAd, fiyat });
        }

        renderSelectedJobs();
        kategoriOverlay.hidden = true;
    });

    selectedWork.addEventListener('click', (event) => {
        const removeButton = event.target.closest('.remove-job');
        if (!removeButton) return;
        const id = removeButton.dataset.id;
        selectedJobs.delete(id);
        renderSelectedJobs();
    });